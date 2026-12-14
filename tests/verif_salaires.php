<?php
// Vérifie que les anciens salaires restent corrects après modification des pourcentages / minimums.
// Travaille sur une COPIE de la base :  php tests/verif_salaires.php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

$tmp = sys_get_temp_dir() . '/verif_' . getmypid() . '.sqlite';
copy(__DIR__ . '/../database/app.sqlite', $tmp);
$pdo = new PDO('sqlite:' . $tmp, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$m = new App\Models\SalaireModel($pdo);

$fail = 0;
$check = function (bool $ok, string $msg) use (&$fail) { echo ($ok ? "  OK   " : "  ECHEC ") . $msg . "\n"; if (!$ok) $fail++; };

// Recalcul indépendant en PHP, avec le paramètre en vigueur à chaque jour
$independant = function () use ($pdo) {
    $out = [];
    $rows = $pdo->query("SELECT a.jour, a.moto_id, a.livreur_id, SUM(t.recette) v FROM affectation a
                         JOIN tournee t ON t.affectation_id = a.id GROUP BY a.id")->fetchAll();
    foreach ($rows as $r) {
        $tx = $pdo->prepare('SELECT * FROM taux_salaire WHERE date_effet <= ? ORDER BY date_effet DESC LIMIT 1');
        $tx->execute([$r['jour']]); $tx = $tx->fetch();
        $mn = $pdo->prepare('SELECT montant FROM versement_minimum WHERE moto_id = ? AND date_effet <= ? ORDER BY date_effet DESC LIMIT 1');
        $mn->execute([$r['moto_id'], $r['jour']]); $mn = (int) $mn->fetchColumn();
        $taux = $r['v'] >= $mn ? $tx['taux_haut'] : $tx['taux_bas'];
        $out[$r['jour'] . '|' . $r['livreur_id']] = (int) round($r['v'] * $taux / 100);
    }
    return $out;
};
$sql = function () use ($m, $pdo) {
    $out = [];
    foreach ($m->journaliers('0000-01-01', '9999-12-31') as $r) { $out[$r['jour'] . '|' . $r['livreur'] . '|' . $r['moto']] = $r['salaire']; }
    return $out;
};

echo "1) Avant modification\n";
$avant = $sql();
$ind = $independant();
$check(array_sum($avant) === array_sum($ind) && count($avant) === count($ind),
       'SQL = recalcul PHP indépendant (' . count($avant) . ' salaires, total ' . ar(array_sum($avant)) . ' Ar)');

echo "2) Modification des pourcentages (40 % / 15 %) et du minimum de la moto 1, effectifs le 2026-12-20\n";
$check($m->ajouterTaux('2026-12-20', '40', '15') === [], 'nouveaux taux enregistrés');
$check($m->ajouterMinimum(1, '2026-12-20', '150000') === [], 'nouveau minimum enregistré');
$apres = $sql();
$check($avant === $apres, 'tous les anciens salaires sont IDENTIQUES après la modification');

echo "3) Un jour postérieur utilise bien les nouvelles valeurs\n";
$pdo->exec("INSERT INTO affectation(jour,moto_id,livreur_id) VALUES('2026-12-21',1,1)");
$pdo->exec("INSERT INTO tournee(affectation_id,depot_id,zone_id,debut,fin,recette,carburant)
            VALUES(last_insert_rowid(),1,1,'2026-12-21 08:00','2026-12-21 09:00',100000,2000)");
$new = $m->journaliers('2026-12-21', '2026-12-21')[0];
$check((float) $new['taux'] === 15.0 && $new['salaire'] === 15000,
       "versement 100 000 < minimum {$new['minimum']} -> taux {$new['taux']} % -> salaire {$new['salaire']} Ar (attendu 15 000)");
$check($independant()['2026-12-21|1'] === 15000, 'recalcul indépendant concordant');

unlink($tmp);
echo $fail ? "\n$fail ÉCHEC(S)\n" : "\nTout est correct.\n";
exit($fail ? 1 : 0);

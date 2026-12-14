<?php ob_start(); $qs = http_build_query(array_filter(['du' => $du, 'au' => $au])); ?>
<h1>Tournées les plus rentables par jour</h1>
<?= filtre_periode($du, $au, $toutes ? '<input type="hidden" name="toutes" value="1">' : '') ?>
<p><?= $toutes
    ? '<a href="?' . e($qs) . '">Afficher seulement la meilleure de chaque jour</a>'
    : '<a href="?toutes=1' . ($qs ? '&amp;' . e($qs) : '') . '">Afficher le classement complet de chaque jour</a>' ?></p>
<div class="card">
<table>
<tr><th>Jour</th><th class="n">Rang</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Horaire</th>
    <th class="n">Km A/R</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php $prev = null; foreach ($rows as $r): ?>
<tr class="<?= $r['rang'] == 1 ? 'top' : '' ?>"><td><?= $r['jour'] !== $prev ? e(jour_fr($r['jour'])) : '' ?></td>
    <td class="n"><?= $r['rang'] == 1 ? '🏆 1' : $r['rang'] ?></td><td><?= e($r['immatriculation']) ?></td><td><?= e($r['livreur']) ?></td>
    <td><?= e($r['depot']) ?> → <?= e($r['zone']) ?></td><td><?= e(substr($r['debut'], 11)) ?>–<?= e(substr($r['fin'], 11)) ?></td>
    <td class="n"><?= nb($r['km']) ?></td><td class="n"><?= ar($r['recette']) ?></td><td class="n"><?= ar($r['carburant']) ?></td>
    <td class="n"><strong><?= ar($r['benefice']) ?></strong></td></tr>
<?php $prev = $r['jour']; endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="10">Aucune donnée.</td></tr><?php endif; ?>
</table>
<p class="note">Rentabilité = recette − carburant. En cas d'égalité, toutes les tournées ex æquo sont affichées.</p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

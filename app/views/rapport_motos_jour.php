<?php ob_start();
$tot = ['km' => 0, 'recette' => 0, 'carburant' => 0, 'benefice' => 0];
foreach ($rows as $r) foreach ($tot as $k => $_) $tot[$k] += $r[$k];
?>
<h1>Liste par jour des motos et du livreur</h1>
<?= filtre_periode($du, $au) ?>
<div class="card">
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th class="n">Tournées</th><th class="n">Kilomètres effectués</th>
    <th class="n">Montant recette</th><th class="n">Montant carburant</th><th class="n">Bénéfice</th></tr>
<?php $prev = null; foreach ($rows as $r): ?>
<tr><td><?= $r['jour'] !== $prev ? e(jour_fr($r['jour'])) : '' ?></td><td><?= e($r['moto']) ?></td><td><?= e($r['livreur']) ?></td>
    <td class="n"><?= $r['nb_tournees'] ?></td><td class="n"><?= nb($r['km']) ?></td>
    <td class="n"><?= ar($r['recette']) ?></td><td class="n"><?= ar($r['carburant']) ?></td><td class="n"><?= ar($r['benefice']) ?></td></tr>
<?php $prev = $r['jour']; endforeach; ?>
<?php if ($rows): ?>
<tr class="total"><td colspan="4">Total</td><td class="n"><?= nb($tot['km']) ?></td><td class="n"><?= ar($tot['recette']) ?></td>
    <td class="n"><?= ar($tot['carburant']) ?></td><td class="n"><?= ar($tot['benefice']) ?></td></tr>
<?php else: ?><tr><td colspan="8">Aucune donnée.</td></tr><?php endif; ?>
</table>
<p class="note">Kilomètres = aller + retour (2 × distance dépôt → zone). Bénéfice = recette − carburant.</p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

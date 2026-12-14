<?php ob_start(); $t = ['recette' => 0, 'carburant' => 0, 'benefice' => 0]; foreach ($rows as $r) foreach ($t as $k => $_) $t[$k] += $r[$k]; ?>
<h1>Total du bénéfice par jour</h1>
<?= filtre_periode($du, $au) ?>
<div class="card">
<table>
<tr><th>Jour</th><th class="n">Tournées</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e(jour_fr($r['jour'])) ?></td><td class="n"><?= $r['nb_tournees'] ?></td><td class="n"><?= ar($r['recette']) ?></td>
    <td class="n"><?= ar($r['carburant']) ?></td><td class="n"><strong><?= ar($r['benefice']) ?></strong></td></tr>
<?php endforeach; ?>
<?php if ($rows): ?><tr class="total"><td colspan="2">Total</td><td class="n"><?= ar($t['recette']) ?></td><td class="n"><?= ar($t['carburant']) ?></td><td class="n"><?= ar($t['benefice']) ?></td></tr>
<?php else: ?><tr><td colspan="5">Aucune donnée.</td></tr><?php endif; ?>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

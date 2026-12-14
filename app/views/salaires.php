<?php ob_start(); $tot = array_sum(array_column($rows, 'salaire')); ?>
<h1>Salaire journalier des livreurs</h1>
<?= filtre_periode($du, $au) ?>
<div class="card">
<table>
<tr><th>Jour</th><th>Livreur</th><th>Moto</th><th class="n">Versement</th><th class="n">Minimum</th><th class="n">Taux appliqué</th><th class="n">Salaire</th></tr>
<?php $prev = null; foreach ($rows as $r): ?>
<tr><td><?= $r['jour'] !== $prev ? e(jour_fr($r['jour'])) : '' ?></td><td><?= e($r['livreur']) ?></td><td><?= e($r['moto']) ?></td>
    <td class="n"><?= ar($r['versement']) ?></td><td class="n"><?= ar($r['minimum']) ?></td>
    <td class="n"><?= nb($r['taux']) ?> %</td><td class="n"><strong><?= ar($r['salaire']) ?></strong></td></tr>
<?php $prev = $r['jour']; endforeach; ?>
<?php if ($rows): ?><tr class="total"><td colspan="6">Total</td><td class="n"><?= ar($tot) ?></td></tr>
<?php else: ?><tr><td colspan="7">Aucune donnée.</td></tr><?php endif; ?>
</table>
<p class="note">Versement = total des recettes de la moto pour la journée. Taux haut si versement ≥ minimum de la moto, sinon taux bas.
Taux et minimums sont ceux en vigueur <em>le jour concerné</em> (voir <a href="/parametres">Paramètres</a>).</p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

<?php ob_start(); $parMois = []; foreach ($rows as $r) $parMois[$r['mois']][] = $r; ?>
<h1>Taux de pannes par mois</h1>
<p class="note" style="margin-top:-.6rem">Taux = jours de panne du mois ÷ <?= $jours ?> jours de travail attendus × 100 (plafonné à 100 %).</p>
<?php foreach ($parMois as $mois => $lignes): ?>
<div class="card">
<h2 style="margin-top:0"><?= e($mois) ?></h2>
<table>
<tr><th>Moto</th><th class="n">Jours de panne</th><th class="n">Taux de pannes</th><th style="width:40%"></th></tr>
<?php foreach ($lignes as $r): ?>
<tr><td><?= e($r['moto']) ?></td><td class="n"><?= $r['jours_panne'] ?></td><td class="n"><strong><?= nb($r['taux']) ?> %</strong></td>
    <td><span class="bar" style="width:<?= (float) $r['taux'] ?>%"></span></td></tr>
<?php endforeach; ?>
</table>
</div>
<?php endforeach; ?>
<?php if (!$parMois): ?><div class="card">Aucune panne enregistrée.</div><?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

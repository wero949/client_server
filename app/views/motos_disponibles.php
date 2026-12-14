<?php ob_start(); ?>
<h1>Motos disponibles</h1>
<form method="get" class="filtre"><label>À la date <input type="date" name="date" value="<?= e($date) ?>"></label><button>Afficher</button></form>
<div class="card">
<p style="margin-top:0"><strong><?= count($rows) ?></strong> moto(s) disponible(s) le <?= e(jour_fr($date)) ?> (aucune panne ne couvre cette date).</p>
<table>
<tr><th>Moto</th><th>Modèle</th><th>Déjà affectée à</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['immatriculation']) ?></td><td><?= e($r['modele']) ?></td><td><?= e($r['affectee_a'] ?? '—') ?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="3">Aucune moto disponible.</td></tr><?php endif; ?>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

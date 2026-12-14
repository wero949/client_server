<?php ob_start(); ?>
<h1>Coopérative de livraison à moto</h1>
<div class="card">
<p><strong>Projet Flight MVC prêt.</strong></p>
<p>Connexion à la base : <strong class="<?= $dbok ? 'pos' : 'neg' ?>"><?= e($dbinfo) ?></strong></p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

<?php ob_start(); ?>
<div class="card" style="max-width:380px;margin:2rem auto">
<h1>Connexion</h1>
<?php if (!empty($error)): ?><p class="neg"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/login">
  <p><label>Utilisateur<br><input name="login" required autofocus></label></p>
  <p><label>Mot de passe<br><input type="password" name="password" required></label></p>
  <button>Se connecter</button>
</form>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

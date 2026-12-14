<?php ob_start(); ?>
<h1>Pannes</h1>
<div class="card">
<h2 style="margin-top:0">Déclarer une période de panne</h2>
<form method="post" action="/pannes" class="grid">
  <label>Moto <select name="moto_id" required><option value="">—</option>
    <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= e($m['immatriculation']) ?></option><?php endforeach; ?></select></label>
  <label>Du (inclus) <input type="date" name="date_debut" required></label>
  <label>Au (inclus) <input type="date" name="date_fin" required></label>
  <label>Motif <input name="motif" maxlength="120"></label>
  <div><button>Enregistrer</button></div>
</form>
</div>
<div class="card">
<table>
<tr><th>Moto</th><th>Du</th><th>Au</th><th class="n">Jours</th><th>Motif</th></tr>
<?php foreach ($pannes as $p): $j = (strtotime($p['date_fin']) - strtotime($p['date_debut'])) / 86400 + 1; ?>
<tr><td><?= e($p['immatriculation']) ?></td><td><?= e(jour_fr($p['date_debut'])) ?></td><td><?= e(jour_fr($p['date_fin'])) ?></td>
    <td class="n"><?= (int) $j ?></td><td><?= e($p['motif']) ?></td></tr>
<?php endforeach; ?>
<?php if (!$pannes): ?><tr><td colspan="5">Aucune panne.</td></tr><?php endif; ?>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

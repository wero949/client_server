<?php ob_start(); $today = date('Y-m-d'); ?>
<h1>Paramètres de salaire</h1>
<p class="note" style="margin-top:-.6rem">Une modification ajoute une nouvelle ligne avec sa <strong>date d'effet</strong> : les salaires des jours antérieurs restent calculés avec les anciennes valeurs.</p>

<div class="card">
<h2 style="margin-top:0">Pourcentages du salaire</h2>
<form method="post" action="/parametres/taux" class="grid">
  <label>À partir du <input type="date" name="date_effet" value="<?= $today ?>" required></label>
  <label>Taux si versement ≥ minimum (%) <input type="number" step="0.01" min="0" max="100" name="taux_haut" value="25" required></label>
  <label>Taux si versement &lt; minimum (%) <input type="number" step="0.01" min="0" max="100" name="taux_bas" value="8" required></label>
  <div><button>Enregistrer</button></div>
</form>
<table style="margin-top:1rem">
<tr><th>En vigueur depuis</th><th class="n">Taux haut</th><th class="n">Taux bas</th></tr>
<?php foreach ($taux as $t): ?><tr><td><?= e(jour_fr($t['date_effet'])) ?></td><td class="n"><?= nb($t['taux_haut'], 2) ?> %</td><td class="n"><?= nb($t['taux_bas'], 2) ?> %</td></tr><?php endforeach; ?>
</table>
</div>

<div class="card">
<h2 style="margin-top:0">Versement minimum par moto</h2>
<form method="post" action="/parametres/minimum" class="grid">
  <label>Moto <select name="moto_id" required><option value="">—</option>
    <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= e($m['immatriculation']) ?></option><?php endforeach; ?></select></label>
  <label>À partir du <input type="date" name="date_effet" value="<?= $today ?>" required></label>
  <label>Montant (Ar) <input type="number" min="0" step="1" name="montant" required></label>
  <div><button>Enregistrer</button></div>
</form>
<table style="margin-top:1rem">
<tr><th>Moto</th><th>En vigueur depuis</th><th class="n">Minimum</th></tr>
<?php foreach ($minimums as $m): ?><tr><td><?= e($m['immatriculation']) ?></td><td><?= e(jour_fr($m['date_effet'])) ?></td><td class="n"><?= ar($m['montant']) ?></td></tr><?php endforeach; ?>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

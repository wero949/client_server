<?php ob_start(); $o = $old ?? []; $v = fn($k) => e($o[$k] ?? ''); ?>
<h1>Tournées</h1>
<div class="card">
<h2 style="margin-top:0">Nouvelle tournée</h2>
<form method="post" action="/tournees" class="grid">
  <label>Moto
    <select name="moto_id" required><option value="">—</option>
    <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>" <?= ($o['moto_id'] ?? '') == $m['id'] ? 'selected' : '' ?>><?= e($m['immatriculation']) ?></option><?php endforeach; ?>
    </select></label>
  <label>Livreur
    <select name="livreur_id" required><option value="">—</option>
    <?php foreach ($livreurs as $l): ?><option value="<?= $l['id'] ?>" <?= ($o['livreur_id'] ?? '') == $l['id'] ? 'selected' : '' ?>><?= e($l['prenom'] . ' ' . $l['nom']) ?></option><?php endforeach; ?>
    </select></label>
  <label>Dépôt de départ
    <select name="depot_id" id="depot" required><option value="">—</option>
    <?php foreach ($depots as $d): ?><option value="<?= $d['id'] ?>" <?= ($o['depot_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= e($d['nom']) ?></option><?php endforeach; ?>
    </select></label>
  <label>Zone de livraison
    <select name="zone_id" id="zone" required><option value="">—</option>
    <?php foreach ($zones as $z): ?><option value="<?= $z['id'] ?>" <?= ($o['zone_id'] ?? '') == $z['id'] ? 'selected' : '' ?>><?= e($z['nom']) ?></option><?php endforeach; ?>
    </select></label>
  <label>Début <input type="datetime-local" name="debut" value="<?= $v('debut') ?>" required></label>
  <label>Fin <input type="datetime-local" name="fin" value="<?= $v('fin') ?>" required></label>
  <label>Recette (Ar) <input type="number" min="0" step="1" name="recette" value="<?= $v('recette') ?>" required></label>
  <label>Carburant (Ar) <input type="number" min="0" step="1" name="carburant" value="<?= $v('carburant') ?>" required></label>
  <div><button>Enregistrer</button></div>
</form>
<p class="note" id="dist">Distance connue : choisir un dépôt et une zone.</p>
</div>
<script>
const D = <?= json_encode($distances) ?>;
const f = () => {
  const k = document.getElementById('depot').value + '-' + document.getElementById('zone').value;
  document.getElementById('dist').textContent = D[k]
    ? 'Distance aller : ' + D[k] + ' km — tournée aller-retour : ' + (2 * D[k]) + ' km.'
    : 'Distance connue : choisir un dépôt et une zone.';
};
document.getElementById('depot').onchange = document.getElementById('zone').onchange = f; f();
</script>

<?= filtre_periode($du, $au) ?>
<div class="card">
<table>
<tr><th>#</th><th>Jour</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Début</th><th>Fin</th>
    <th class="n">Km A/R</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php foreach ($tournees as $t): ?>
<tr><td><?= $t['id'] ?></td><td><?= e(jour_fr($t['jour'])) ?></td><td><?= e($t['immatriculation']) ?></td>
    <td><?= e($t['livreur']) ?></td><td><?= e($t['depot']) ?> → <?= e($t['zone']) ?></td>
    <td><?= e(substr($t['debut'], 11)) ?></td><td><?= e(substr($t['fin'], 11)) ?></td>
    <td class="n"><?= nb($t['km']) ?></td><td class="n"><?= ar($t['recette']) ?></td>
    <td class="n"><?= ar($t['carburant']) ?></td><td class="n pos"><?= ar($t['benefice']) ?></td></tr>
<?php endforeach; ?>
<?php if (!$tournees): ?><tr><td colspan="11">Aucune tournée.</td></tr><?php endif; ?>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

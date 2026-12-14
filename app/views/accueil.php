<?php ob_start(); ?>
<h1>Coopérative de livraison à moto</h1>
<div class="card">
<p>Connexion à la base : <strong class="<?= $dbok ? 'pos' : 'neg' ?>"><?= e($dbinfo) ?></strong></p>
<table>
<tr><th>Page</th><th>Route</th><th>Demande du sujet</th></tr>
<?php foreach ([
  ['Tournées (saisie + liste)', '/tournees', 'Saisie : début, fin, recette, carburant'],
  ['Motos et livreurs par jour', '/rapports/motos-par-jour', 'Requête 1 (km, recette, carburant)'],
  ['Bénéfice par moto', '/rapports/benefice-moto', 'Requête 2'],
  ['Bénéfice par jour', '/rapports/benefice-jour', 'Requête 3'],
  ['Tournées les plus rentables', '/rapports/rentables', 'Requête 4'],
  ['Pannes (saisie)', '/pannes', 'Périodes de panne'],
  ['Motos disponibles', '/pannes/disponibles', 'Pannes 1'],
  ['Taux de pannes', '/pannes/taux', 'Pannes 2'],
  ['Salaires', '/salaires', 'Salaire 1'],
  ['Paramètres de salaire', '/parametres', 'Pourcentages et versement minimum'],
] as [$lib, $url, $dem]): ?>
<tr><td><a href="<?= $url ?>"><?= e($lib) ?></a></td><td><code><?= e($url) ?></code></td><td><?= e($dem) ?></td></tr>
<?php endforeach; ?>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

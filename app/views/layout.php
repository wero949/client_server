<?php
$titre = $titre ?? 'Coopérative moto';
$actif = $actif ?? '';
$menu = [
  'Saisie' => [['tournees', '/tournees', 'Tournées'], ['pannes', '/pannes', 'Pannes']],
  'Rapports' => [['motos-jour', '/rapports/motos-par-jour', 'Motos par jour'], ['benef-moto', '/rapports/benefice-moto', 'Bénéfice / moto'], ['benef-jour', '/rapports/benefice-jour', 'Bénéfice / jour'], ['rentables', '/rapports/rentables', 'Tournées rentables']],
  'Pannes' => [['dispo', '/pannes/disponibles', 'Motos disponibles'], ['taux', '/pannes/taux', 'Taux de pannes']],
  'Salaires' => [['salaires', '/salaires', 'Salaires'], ['parametres', '/parametres', 'Paramètres']],
];
$ok = $_SESSION['ok'] ?? null;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['ok'], $_SESSION['errors']);
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titre) ?> – Coopérative moto</title>
<style>
:root{--c:#222E76;--bg:#f5f6fa;--line:#dde0ea}
*{box-sizing:border-box}
body{font-family:system-ui,sans-serif;margin:0;background:var(--bg);color:#222}
header{background:var(--c);color:#fff;padding:.6rem 1rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem}
header a{color:#fff}
nav{background:#fff;border-bottom:1px solid var(--line);padding:.4rem 1rem;display:flex;flex-wrap:wrap;gap:.2rem 1.4rem}
nav .grp{display:flex;align-items:center;gap:.2rem}
nav .grp b{font-size:.7rem;text-transform:uppercase;color:#777;margin-right:.3rem}
nav a{padding:.3rem .6rem;border-radius:6px;text-decoration:none;color:var(--c);font-size:.92rem}
nav a.on{background:var(--c);color:#fff}
main{max-width:1100px;margin:1.2rem auto;padding:0 1rem}
h1{font-size:1.4rem;margin:.2rem 0 1rem}h2{font-size:1.1rem;margin:1.6rem 0 .6rem}
.card{background:#fff;border:1px solid var(--line);border-radius:8px;padding:1rem;margin-bottom:1rem;overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.92rem}
th,td{padding:.45rem .6rem;border-bottom:1px solid var(--line);text-align:left;white-space:nowrap}
th{background:var(--c);color:#fff;font-weight:600}
td.n,th.n{text-align:right;font-variant-numeric:tabular-nums}
tr.total td{font-weight:700;background:#eef0f8}
tr.top td{background:#fff8e1}
.pos{color:#0a7a3d}.neg{color:#b00020}
.msg{padding:.6rem .9rem;border-radius:6px;margin-bottom:1rem}
.msg.ok{background:#e6f6ec;border:1px solid #9bd5b0}.msg.err{background:#fdeaea;border:1px solid #e3a1a1}
.msg ul{margin:0;padding-left:1.2rem}
form.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:.8rem;align-items:end}
label{font-size:.85rem;display:block}
input,select{width:100%;padding:.45rem;border:1px solid #bbb;border-radius:6px;font:inherit;margin-top:.2rem}
button{background:var(--c);color:#fff;border:0;border-radius:6px;padding:.55rem 1rem;font:inherit;cursor:pointer}
.filtre{display:flex;flex-wrap:wrap;gap:.6rem;align-items:end;margin-bottom:1rem}
.filtre label{display:inline-block}.filtre input{width:auto}
.note{color:#666;font-size:.85rem;margin:.4rem 0 0}
.bar{display:inline-block;height:.7rem;background:#c0392b;border-radius:3px;vertical-align:middle}
</style>
</head>
<body>
<header>
  <strong>🏍 Coopérative de livraison – Antananarivo</strong>
  <?php if (!empty($_SESSION['user'])): ?>
  <span><?= e($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></span>
  <?php endif; ?>
</header>
<?php if (!empty($_SESSION['user']) && $menu): ?>
<nav>
<?php foreach ($menu as $grp => $items): ?>
  <div class="grp"><b><?= e($grp) ?></b>
  <?php foreach ($items as [$k, $url, $lib]): ?>
    <a href="<?= $url ?>" class="<?= $actif === $k ? 'on' : '' ?>"><?= e($lib) ?></a>
  <?php endforeach; ?>
  </div>
<?php endforeach; ?>
</nav>
<?php endif; ?>
<main>
<?php if ($ok): ?><div class="msg ok"><?= e($ok) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="msg err"><ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?= $content ?>
</main>
</body>
</html>

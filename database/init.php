<?php
// Crée la base SQLite (schéma + données de test) :  php database/init.php
$file = __DIR__ . '/app.sqlite';
if (file_exists($file)) { unlink($file); }

$pdo = new PDO('sqlite:' . $file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/create_tables.sql'));
// Les données de test (partie 2) sont chargées si le fichier existe
if (file_exists(__DIR__ . '/insert_data.sql')) {
    $pdo->exec(file_get_contents(__DIR__ . '/insert_data.sql'));
}

$n = fn(string $t) => $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
echo "Base créée : database/app.sqlite\n";
echo sprintf("  %d motos, %d livreurs, %d affectations, %d tournées, %d pannes\n",
    $n('moto'), $n('livreur'), $n('affectation'), $n('tournee'), $n('panne'));

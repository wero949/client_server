<?php
namespace App\Controllers;

use Flight;

class AccueilController extends BaseController
{
    public function index(): void
    {
        // Test de la connexion à la base (partie 0)
        try {
            $v = Flight::db()->query('SELECT sqlite_version()')->fetchColumn();
            $ok = true; $info = 'OK (SQLite ' . $v . ')';
        } catch (\Throwable $e) {
            $ok = false; $info = 'ERREUR : ' . $e->getMessage();
        }
        $this->page('accueil', 'Accueil', '', ['dbok' => $ok, 'dbinfo' => $info]);
    }
}

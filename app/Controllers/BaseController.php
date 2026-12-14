<?php
namespace App\Controllers;

use Flight;

abstract class BaseController
{
    /** Période du/au lue dans l'URL (vide = tout). Retourne [du, au, duBrut, auBrut]. */
    protected function periode(): array
    {
        $q = Flight::request()->query;
        $ok = fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $d) ? (string) $d : '';
        $du = $ok($q->du);
        $au = $ok($q->au);
        return [$du ?: '0000-01-01', $au ?: '9999-12-31', $du, $au];
    }

    protected function flash(array $errors, string $ok): void
    {
        if ($errors) { $_SESSION['errors'] = $errors; } else { $_SESSION['ok'] = $ok; }
    }

    protected function page(string $view, string $titre, string $actif, array $data = []): void
    {
        Flight::render($view, $data + ['titre' => $titre, 'actif' => $actif]);
    }
}

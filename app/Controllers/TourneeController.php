<?php
namespace App\Controllers;

use App\Models\RefModel;
use App\Models\TourneeModel;
use Flight;

class TourneeController extends BaseController
{
    public function index(): void
    {
        [$du, $au, $duRaw, $auRaw] = $this->periode();
        $ref = new RefModel(Flight::db());
        $this->page('tournees', 'Tournées', 'tournees', [
            'tournees' => (new TourneeModel(Flight::db()))->findAll($du, $au),
            'motos' => $ref->motos(), 'livreurs' => $ref->livreurs(),
            'depots' => $ref->depots(), 'zones' => $ref->zones(), 'distances' => $ref->distances(),
            'du' => $duRaw, 'au' => $auRaw,
            'old' => $_SESSION['old'] ?? [],
        ]);
        unset($_SESSION['old']);
    }

    public function store(): void
    {
        $in = Flight::request()->data->getData();
        $errors = (new TourneeModel(Flight::db()))->create($in);
        $this->flash($errors, 'Tournée enregistrée.');
        if ($errors) { $_SESSION['old'] = $in; }
        Flight::redirect('/tournees');
    }
}

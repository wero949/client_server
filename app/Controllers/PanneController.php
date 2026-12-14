<?php
namespace App\Controllers;

use App\Models\PanneModel;
use App\Models\RefModel;
use Flight;

class PanneController extends BaseController
{
    private function model(): PanneModel { return new PanneModel(Flight::db()); }

    public function index(): void
    {
        $this->page('pannes', 'Pannes', 'pannes', [
            'pannes' => $this->model()->findAll(),
            'motos' => (new RefModel(Flight::db()))->motos(),
        ]);
    }

    public function store(): void
    {
        $d = Flight::request()->data;
        $errors = $this->model()->create((int) $d->moto_id, (string) $d->date_debut, (string) $d->date_fin, (string) $d->motif);
        $this->flash($errors, 'Panne enregistrée.');
        Flight::redirect('/pannes');
    }

    public function disponibles(): void
    {
        $date = (string) Flight::request()->query->date;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $date = date('Y-m-d'); }
        $this->page('motos_disponibles', 'Motos disponibles', 'dispo',
            ['rows' => $this->model()->disponibles($date), 'date' => $date]);
    }

    public function taux(): void
    {
        $this->page('taux_pannes', 'Taux de pannes', 'taux',
            ['rows' => $this->model()->tauxMensuels(), 'jours' => PanneModel::JOURS_TRAVAIL_MOIS]);
    }
}

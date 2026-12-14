<?php
namespace App\Controllers;

use App\Models\RefModel;
use App\Models\SalaireModel;
use Flight;

class SalaireController extends BaseController
{
    private function model(): SalaireModel { return new SalaireModel(Flight::db()); }

    public function index(): void
    {
        [$du, $au, $d, $a] = $this->periode();
        $this->page('salaires', 'Salaires journaliers', 'salaires',
            ['rows' => $this->model()->journaliers($du, $au), 'du' => $d, 'au' => $a]);
    }

    public function parametres(): void
    {
        $m = $this->model();
        $this->page('parametres', 'Paramètres de salaire', 'parametres', [
            'taux' => $m->tauxHistorique(), 'minimums' => $m->minimumsHistorique(),
            'motos' => (new RefModel(Flight::db()))->motos(),
        ]);
    }

    public function storeTaux(): void
    {
        $d = Flight::request()->data;
        $errors = $this->model()->ajouterTaux((string) $d->date_effet, (string) $d->taux_haut, (string) $d->taux_bas);
        $this->flash($errors, 'Nouveaux taux enregistrés (les jours antérieurs ne changent pas).');
        Flight::redirect('/parametres');
    }

    public function storeMinimum(): void
    {
        $d = Flight::request()->data;
        $errors = $this->model()->ajouterMinimum((int) $d->moto_id, (string) $d->date_effet, (string) $d->montant);
        $this->flash($errors, 'Versement minimum enregistré (les jours antérieurs ne changent pas).');
        Flight::redirect('/parametres');
    }
}

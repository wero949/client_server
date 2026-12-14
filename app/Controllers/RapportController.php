<?php
namespace App\Controllers;

use App\Models\RapportModel;
use Flight;

class RapportController extends BaseController
{
    private function model(): RapportModel { return new RapportModel(Flight::db()); }

    public function motosParJour(): void
    {
        [$du, $au, $d, $a] = $this->periode();
        $this->page('rapport_motos_jour', 'Motos et livreurs par jour', 'motos-jour',
            ['rows' => $this->model()->motosParJour($du, $au), 'du' => $d, 'au' => $a]);
    }

    public function beneficeMoto(): void
    {
        [$du, $au, $d, $a] = $this->periode();
        $this->page('rapport_benefice_moto', 'Bénéfice par moto', 'benef-moto',
            ['rows' => $this->model()->beneficeParMoto($du, $au), 'du' => $d, 'au' => $a]);
    }

    public function beneficeJour(): void
    {
        [$du, $au, $d, $a] = $this->periode();
        $this->page('rapport_benefice_jour', 'Bénéfice par jour', 'benef-jour',
            ['rows' => $this->model()->beneficeParJour($du, $au), 'du' => $d, 'au' => $a]);
    }

    public function rentables(): void
    {
        [$du, $au, $d, $a] = $this->periode();
        $toutes = (string) Flight::request()->query->toutes === '1';
        $this->page('rapport_rentables', 'Tournées les plus rentables', 'rentables',
            ['rows' => $this->model()->rentables($du, $au, $toutes), 'du' => $d, 'au' => $a, 'toutes' => $toutes]);
    }
}

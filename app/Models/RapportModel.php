<?php
namespace App\Models;

use PDO;

/** Rapports 1 à 4 : tout le SQL est ici (voir aussi database/requetes.sql). */
class RapportModel
{
    public function __construct(private PDO $db) {}

    private function run(string $sql, string $du, string $au): array
    {
        $st = $this->db->prepare($sql);
        $st->execute([':du' => $du, ':au' => $au]);
        return $st->fetchAll();
    }

    /** 1. Par jour : moto, livreur, km effectués, recette, carburant (+ bénéfice). */
    public function motosParJour(string $du, string $au): array
    {
        return $this->run(
            'SELECT jour, immatriculation AS moto, livreur,
                    COUNT(*) AS nb_tournees, SUM(km) AS km,
                    SUM(recette) AS recette, SUM(carburant) AS carburant, SUM(benefice) AS benefice
             FROM v_tournee
             WHERE jour BETWEEN :du AND :au
             GROUP BY affectation_id
             ORDER BY jour, immatriculation', $du, $au);
    }

    /** 2. Total du bénéfice par moto. */
    public function beneficeParMoto(string $du, string $au): array
    {
        return $this->run(
            'SELECT m.immatriculation AS moto, COUNT(v.id) AS nb_tournees,
                    COALESCE(SUM(v.recette),0) AS recette,
                    COALESCE(SUM(v.carburant),0) AS carburant,
                    COALESCE(SUM(v.benefice),0) AS benefice
             FROM moto m
             LEFT JOIN v_tournee v ON v.moto_id = m.id AND v.jour BETWEEN :du AND :au
             GROUP BY m.id
             ORDER BY benefice DESC', $du, $au);
    }

    /** 3. Total du bénéfice par jour. */
    public function beneficeParJour(string $du, string $au): array
    {
        return $this->run(
            'SELECT jour, COUNT(*) AS nb_tournees, SUM(recette) AS recette,
                    SUM(carburant) AS carburant, SUM(benefice) AS benefice
             FROM v_tournee
             WHERE jour BETWEEN :du AND :au
             GROUP BY jour ORDER BY jour', $du, $au);
    }

    /** 4. Tournée(s) la/les plus rentable(s) de chaque jour (ex æquo conservés). $toutes = classement complet. */
    public function rentables(string $du, string $au, bool $toutes = false): array
    {
        return $this->run(
            'SELECT * FROM (
                SELECT v.*, RANK() OVER (PARTITION BY jour ORDER BY benefice DESC) AS rang
                FROM v_tournee v
                WHERE jour BETWEEN :du AND :au
             ) ' . ($toutes ? '' : 'WHERE rang = 1 ') . 'ORDER BY jour, rang, debut', $du, $au);
    }
}

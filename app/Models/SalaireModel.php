<?php
namespace App\Models;

use PDO;

/**
 * Salaires des livreurs.
 * Les taux (25 % / 8 %) et les versements minimums sont HISTORISÉS : modifier un paramètre
 * ajoute une ligne avec une date d'effet, sans toucher aux lignes précédentes. Le salaire
 * d'un jour utilise le paramètre en vigueur CE jour-là, donc les anciens salaires restent exacts.
 */
class SalaireModel
{
    public function __construct(private PDO $db) {}

    /** 7. Salaire journalier de chaque livreur. */
    public function journaliers(string $du, string $au): array
    {
        $st = $this->db->prepare(
            "SELECT x.jour, l.prenom || ' ' || l.nom AS livreur, m.immatriculation AS moto,
                    x.versement, x.minimum,
                    CASE WHEN x.versement >= x.minimum THEN x.taux_haut ELSE x.taux_bas END AS taux,
                    CAST(ROUND(x.versement *
                        CASE WHEN x.versement >= x.minimum THEN x.taux_haut ELSE x.taux_bas END / 100.0)
                        AS INTEGER) AS salaire
             FROM (
                SELECT a.id, a.jour, a.moto_id, a.livreur_id, SUM(t.recette) AS versement,
                       COALESCE((SELECT vm.montant FROM versement_minimum vm
                                 WHERE vm.moto_id = a.moto_id AND vm.date_effet <= a.jour
                                 ORDER BY vm.date_effet DESC LIMIT 1), 0) AS minimum,
                       (SELECT ts.taux_haut FROM taux_salaire ts WHERE ts.date_effet <= a.jour
                        ORDER BY ts.date_effet DESC LIMIT 1) AS taux_haut,
                       (SELECT ts.taux_bas FROM taux_salaire ts WHERE ts.date_effet <= a.jour
                        ORDER BY ts.date_effet DESC LIMIT 1) AS taux_bas
                FROM affectation a
                JOIN tournee t ON t.affectation_id = a.id
                WHERE a.jour BETWEEN :du AND :au
                GROUP BY a.id
             ) x
             JOIN livreur l ON l.id = x.livreur_id
             JOIN moto m ON m.id = x.moto_id
             ORDER BY x.jour, livreur");
        $st->execute([':du' => $du, ':au' => $au]);
        return $st->fetchAll();
    }

    public function tauxHistorique(): array
    {
        return $this->db->query('SELECT * FROM taux_salaire ORDER BY date_effet DESC')->fetchAll();
    }

    public function minimumsHistorique(): array
    {
        return $this->db->query(
            'SELECT vm.*, m.immatriculation FROM versement_minimum vm
             JOIN moto m ON m.id = vm.moto_id
             ORDER BY m.immatriculation, vm.date_effet DESC')->fetchAll();
    }

    /** Nouveau couple de taux applicable à partir de $dateEffet. Retourne les erreurs. */
    public function ajouterTaux(string $dateEffet, string $haut, string $bas): array
    {
        if (!$this->dateOk($dateEffet)) return ["Date d'effet invalide."];
        if (!is_numeric($haut) || !is_numeric($bas) || $haut < 0 || $haut > 100 || $bas < 0 || $bas > 100) {
            return ['Les taux doivent être des nombres entre 0 et 100.'];
        }
        $this->db->prepare(
            'INSERT INTO taux_salaire(date_effet, taux_haut, taux_bas) VALUES (?,?,?)
             ON CONFLICT(date_effet) DO UPDATE SET taux_haut = excluded.taux_haut, taux_bas = excluded.taux_bas')
            ->execute([$dateEffet, (float) $haut, (float) $bas]);
        return [];
    }

    /** Nouveau versement minimum d'une moto à partir de $dateEffet. Retourne les erreurs. */
    public function ajouterMinimum(int $motoId, string $dateEffet, string $montant): array
    {
        if (!$this->dateOk($dateEffet)) return ["Date d'effet invalide."];
        if (!preg_match('/^\d+$/', trim($montant))) return ['Le montant doit être un entier positif ou nul.'];
        $st = $this->db->prepare('SELECT 1 FROM moto WHERE id = ?');
        $st->execute([$motoId]);
        if (!$st->fetchColumn()) return ['Moto inconnue.'];
        $this->db->prepare(
            'INSERT INTO versement_minimum(moto_id, date_effet, montant) VALUES (?,?,?)
             ON CONFLICT(moto_id, date_effet) DO UPDATE SET montant = excluded.montant')
            ->execute([$motoId, $dateEffet, (int) $montant]);
        return [];
    }

    private function dateOk(string $d): bool
    {
        $x = \DateTime::createFromFormat('Y-m-d', $d);
        return $x && $x->format('Y-m-d') === $d;
    }
}

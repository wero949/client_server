<?php
namespace App\Models;

use PDO;

class PanneModel
{
    public const JOURS_TRAVAIL_MOIS = 25;

    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT p.*, m.immatriculation FROM panne p JOIN moto m ON m.id = p.moto_id
             ORDER BY p.date_debut DESC')->fetchAll();
    }

    /** Retourne les erreurs (vide = succès). Dates "YYYY-MM-DD", bornes incluses. */
    public function create(int $motoId, string $debut, string $fin, string $motif): array
    {
        $ok = fn(string $d) => ($x = \DateTime::createFromFormat('Y-m-d', $d)) && $x->format('Y-m-d') === $d;
        if (!$ok($debut) || !$ok($fin)) return ['Dates invalides.'];
        if ($fin < $debut) return ['La date de fin doit être postérieure ou égale au début.'];
        $st = $this->db->prepare('SELECT 1 FROM moto WHERE id = ?');
        $st->execute([$motoId]);
        if (!$st->fetchColumn()) return ['Moto inconnue.'];

        // Pas de chevauchement de deux pannes de la même moto (sinon jours comptés deux fois)
        $st = $this->db->prepare(
            'SELECT 1 FROM panne WHERE moto_id = ? AND date_debut <= ? AND date_fin >= ?');
        $st->execute([$motoId, $fin, $debut]);
        if ($st->fetchColumn()) return ['Cette moto a déjà une panne enregistrée qui chevauche cette période.'];

        $this->db->prepare('INSERT INTO panne(moto_id, date_debut, date_fin, motif) VALUES (?,?,?,?)')
                 ->execute([$motoId, $debut, $fin, trim($motif) ?: null]);
        return [];
    }

    /** 5. Motos disponibles (sans panne) à une date, avec le livreur éventuellement déjà affecté. */
    public function disponibles(string $date): array
    {
        $st = $this->db->prepare(
            "SELECT m.id, m.immatriculation, m.modele,
                    (SELECT l.prenom || ' ' || l.nom FROM affectation a
                     JOIN livreur l ON l.id = a.livreur_id
                     WHERE a.moto_id = m.id AND a.jour = :d) AS affectee_a
             FROM moto m
             WHERE NOT EXISTS (SELECT 1 FROM panne p
                               WHERE p.moto_id = m.id AND :d BETWEEN p.date_debut AND p.date_fin)
             ORDER BY m.immatriculation");
        $st->execute([':d' => $date]);
        return $st->fetchAll();
    }

    /**
     * 6. Taux de pannes par mois et par moto (%), sur la base de 25 jours de travail / mois.
     * Jours de panne d'un mois = recouvrement (bornes incluses) de chaque panne avec ce mois.
     */
    public function tauxMensuels(): array
    {
        $recouvrement = "MAX(0, julianday(MIN(p.date_fin, date(mo.debut, '+1 month', '-1 day')))
                              - julianday(MAX(p.date_debut, mo.debut)) + 1)";
        $j = self::JOURS_TRAVAIL_MOIS;
        return $this->db->query(
            "WITH RECURSIVE mois(debut) AS (
                SELECT date(MIN(date_debut), 'start of month') FROM panne
                UNION ALL
                SELECT date(debut, '+1 month') FROM mois
                WHERE debut < (SELECT date(MAX(date_fin), 'start of month') FROM panne)
             )
             SELECT strftime('%Y-%m', mo.debut) AS mois, m.immatriculation AS moto,
                    CAST(COALESCE(SUM($recouvrement), 0) AS INTEGER) AS jours_panne,
                    MIN(100.0, ROUND(COALESCE(SUM($recouvrement), 0) * 100.0 / $j, 1)) AS taux
             FROM mois mo
             CROSS JOIN moto m
             LEFT JOIN panne p ON p.moto_id = m.id
                              AND p.date_debut <= date(mo.debut, '+1 month', '-1 day')
                              AND p.date_fin   >= mo.debut
             GROUP BY mo.debut, m.id
             ORDER BY mo.debut, m.immatriculation")->fetchAll();
    }
}

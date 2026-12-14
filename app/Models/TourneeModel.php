<?php
namespace App\Models;

use PDO;

/** Saisie et liste des tournées. */
class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(string $du, string $au): array
    {
        $st = $this->db->prepare(
            'SELECT * FROM v_tournee WHERE jour BETWEEN :du AND :au ORDER BY debut DESC');
        $st->execute([':du' => $du, ':au' => $au]);
        return $st->fetchAll();
    }

    /**
     * Enregistre une tournée. Retourne la liste des erreurs (vide = succès).
     * $in : moto_id, livreur_id, depot_id, zone_id, debut, fin, recette, carburant
     * debut / fin au format "YYYY-MM-DD HH:MM" (ou "YYYY-MM-DDTHH:MM").
     */
    public function create(array $in): array
    {
        $err = [];
        $debut = $this->dt($in['debut'] ?? '');
        $fin   = $this->dt($in['fin'] ?? '');
        $moto  = (int) ($in['moto_id'] ?? 0);
        $liv   = (int) ($in['livreur_id'] ?? 0);
        $depot = (int) ($in['depot_id'] ?? 0);
        $zone  = (int) ($in['zone_id'] ?? 0);

        if (!$debut) $err[] = 'Date/heure de début invalide.';
        if (!$fin)   $err[] = 'Date/heure de fin invalide.';
        if ($debut && $fin && $fin <= $debut) $err[] = 'La fin doit être postérieure au début.';

        foreach (['recette' => 'La recette', 'carburant' => 'Le carburant'] as $k => $lib) {
            if (!isset($in[$k]) || !preg_match('/^\d+$/', trim((string) $in[$k]))) {
                $err[] = "$lib doit être un montant entier positif ou nul (Ar).";
            }
        }
        if (!$this->exists('moto', $moto))       $err[] = 'Moto inconnue.';
        if (!$this->exists('livreur', $liv))     $err[] = 'Livreur inconnu.';
        $st = $this->db->prepare('SELECT 1 FROM distance WHERE depot_id = ? AND zone_id = ?');
        $st->execute([$depot, $zone]);
        if (!$st->fetchColumn()) $err[] = 'Aucune distance connue pour ce dépôt et cette zone.';
        if ($err) return $err;

        $jour = substr($debut, 0, 10);   // le jour de la tournée = jour du départ

        // Moto en panne ce jour-là ?
        $st = $this->db->prepare(
            'SELECT 1 FROM panne WHERE moto_id = ? AND ? BETWEEN date_debut AND date_fin');
        $st->execute([$moto, $jour]);
        if ($st->fetchColumn()) return ["Cette moto est en panne le $jour."];

        $this->db->beginTransaction();
        try {
            // Affectation du jour : une moto = un livreur, un livreur = une moto, pour la journée.
            $st = $this->db->prepare('SELECT id, livreur_id FROM affectation WHERE jour = ? AND moto_id = ?');
            $st->execute([$jour, $moto]);
            $a = $st->fetch();
            if ($a && (int) $a['livreur_id'] !== $liv) {
                throw new \DomainException("Cette moto est déjà affectée à un autre livreur le $jour (pas de changement en cours de journée).");
            }
            if (!$a) {
                $st = $this->db->prepare('SELECT 1 FROM affectation WHERE jour = ? AND livreur_id = ?');
                $st->execute([$jour, $liv]);
                if ($st->fetchColumn()) {
                    throw new \DomainException("Ce livreur utilise déjà une autre moto le $jour (pas de changement en cours de journée).");
                }
                $this->db->prepare('INSERT INTO affectation(jour, moto_id, livreur_id) VALUES (?,?,?)')
                         ->execute([$jour, $moto, $liv]);
                $affId = (int) $this->db->lastInsertId();
            } else {
                $affId = (int) $a['id'];
            }

            // Pas de chevauchement avec une autre tournée du même livreur/moto
            $st = $this->db->prepare(
                'SELECT 1 FROM tournee WHERE affectation_id = ? AND debut < ? AND fin > ?');
            $st->execute([$affId, $fin, $debut]);
            if ($st->fetchColumn()) {
                throw new \DomainException('Cette tournée chevauche une autre tournée de la même moto ce jour-là.');
            }

            $this->db->prepare(
                'INSERT INTO tournee(affectation_id, depot_id, zone_id, debut, fin, recette, carburant)
                 VALUES (?,?,?,?,?,?,?)')
                ->execute([$affId, $depot, $zone, $debut, $fin, (int) $in['recette'], (int) $in['carburant']]);
            $this->db->commit();
        } catch (\DomainException $e) {
            $this->db->rollBack();
            return [$e->getMessage()];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        return [];
    }

    private function exists(string $table, int $id): bool
    {
        $st = $this->db->prepare("SELECT 1 FROM $table WHERE id = ?");   // $table : valeur interne fixe
        $st->execute([$id]);
        return (bool) $st->fetchColumn();
    }

    /** Normalise "2026-12-01T07:30" / "2026-12-01 07:30" -> "2026-12-01 07:30", sinon null. */
    private function dt(string $s): ?string
    {
        $s = str_replace('T', ' ', trim($s));
        $d = \DateTime::createFromFormat('Y-m-d H:i', $s);
        return ($d && $d->format('Y-m-d H:i') === $s) ? $s : null;
    }
}

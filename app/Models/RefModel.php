<?php
namespace App\Models;

use PDO;

/** Référentiels : motos, livreurs, dépôts, zones, distances. */
class RefModel
{
    public function __construct(private PDO $db) {}

    public function motos(): array
    {
        return $this->db->query('SELECT * FROM moto ORDER BY immatriculation')->fetchAll();
    }

    public function livreurs(): array
    {
        return $this->db->query('SELECT * FROM livreur ORDER BY nom, prenom')->fetchAll();
    }

    public function depots(): array
    {
        return $this->db->query('SELECT * FROM depot ORDER BY nom')->fetchAll();
    }

    public function zones(): array
    {
        return $this->db->query('SELECT * FROM zone ORDER BY nom')->fetchAll();
    }

    /** Distances aller (km) indexées "depotId-zoneId" – utile pour l'aperçu du formulaire. */
    public function distances(): array
    {
        $out = [];
        foreach ($this->db->query('SELECT depot_id, zone_id, distance_km FROM distance') as $r) {
            $out[$r['depot_id'] . '-' . $r['zone_id']] = (float) $r['distance_km'];
        }
        return $out;
    }
}

-- ============================================================
--  Coopérative de livraison à moto – Antananarivo
--  Schéma SQLite  (montants en Ariary, entiers)
-- ============================================================
PRAGMA foreign_keys = ON;

DROP VIEW  IF EXISTS v_tournee;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS affectation;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS versement_minimum;
DROP TABLE IF EXISTS taux_salaire;
DROP TABLE IF EXISTS distance;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

-- ---------- Référentiels -----------------------------------
CREATE TABLE moto (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE,
    modele          TEXT
);

CREATE TABLE livreur (
    id     INTEGER PRIMARY KEY AUTOINCREMENT,
    nom    TEXT NOT NULL,
    prenom TEXT NOT NULL
);

CREATE TABLE depot (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE zone (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

-- Distance connue à l'avance : dépôt de départ -> zone de livraison (ALLER, en km).
-- Le RETOUR au dépôt est supposé identique : km parcourus = 2 x distance_km.
CREATE TABLE distance (
    depot_id    INTEGER NOT NULL REFERENCES depot(id),
    zone_id     INTEGER NOT NULL REFERENCES zone(id),
    distance_km REAL    NOT NULL CHECK (distance_km > 0),
    PRIMARY KEY (depot_id, zone_id)
);

-- ---------- Affectation journalière ------------------------
-- Un livreur peut changer de moto d'un jour à l'autre, jamais en cours de journée :
-- une moto = un seul livreur par jour, et un livreur = une seule moto par jour.
CREATE TABLE affectation (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    jour       TEXT    NOT NULL,                       -- YYYY-MM-DD
    moto_id    INTEGER NOT NULL REFERENCES moto(id),
    livreur_id INTEGER NOT NULL REFERENCES livreur(id),
    UNIQUE (jour, moto_id),
    UNIQUE (jour, livreur_id)
);

-- ---------- Tournée (saisie principale) --------------------
-- Une tournée = ALLER dépôt -> zone puis RETOUR au dépôt.
CREATE TABLE tournee (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    affectation_id INTEGER NOT NULL REFERENCES affectation(id) ON DELETE CASCADE,
    depot_id       INTEGER NOT NULL,
    zone_id        INTEGER NOT NULL,
    debut          TEXT    NOT NULL,                   -- YYYY-MM-DD HH:MM
    fin            TEXT    NOT NULL,                   -- YYYY-MM-DD HH:MM
    recette        INTEGER NOT NULL CHECK (recette  >= 0),   -- frais de livraison encaissés
    carburant      INTEGER NOT NULL CHECK (carburant >= 0),  -- montant du carburant
    CHECK (fin > debut),
    FOREIGN KEY (depot_id, zone_id) REFERENCES distance(depot_id, zone_id)
);
CREATE INDEX idx_tournee_aff ON tournee(affectation_id);

-- ---------- Pannes -----------------------------------------
-- Période (bornes incluses) pendant laquelle une moto est en panne.
CREATE TABLE panne (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id    INTEGER NOT NULL REFERENCES moto(id),
    date_debut TEXT    NOT NULL,                       -- YYYY-MM-DD
    date_fin   TEXT    NOT NULL,                       -- YYYY-MM-DD
    motif      TEXT,
    CHECK (date_fin >= date_debut)
);
CREATE INDEX idx_panne_moto ON panne(moto_id, date_debut);

-- ---------- Paramètres de salaire HISTORISÉS ---------------
-- Chaque modification = une NOUVELLE ligne avec une date d'effet ;
-- on ne modifie jamais l'ancienne. Le salaire d'un jour J utilise la
-- ligne la plus récente dont date_effet <= J : les anciens salaires
-- restent donc inchangés après une modification.
CREATE TABLE taux_salaire (
    date_effet TEXT PRIMARY KEY,                       -- YYYY-MM-DD
    taux_haut  REAL NOT NULL CHECK (taux_haut BETWEEN 0 AND 100),  -- versement >= minimum (25 %)
    taux_bas   REAL NOT NULL CHECK (taux_bas  BETWEEN 0 AND 100)   -- versement <  minimum (8 %)
);

-- Versement minimum par moto, également historisé.
CREATE TABLE versement_minimum (
    moto_id    INTEGER NOT NULL REFERENCES moto(id),
    date_effet TEXT    NOT NULL,
    montant    INTEGER NOT NULL CHECK (montant >= 0),
    PRIMARY KEY (moto_id, date_effet)
);

-- ---------- Vue pratique : une ligne par tournée -----------
CREATE VIEW v_tournee AS
SELECT  t.id,
        t.affectation_id,
        a.jour,
        a.moto_id,
        m.immatriculation,
        a.livreur_id,
        l.prenom || ' ' || l.nom         AS livreur,
        t.depot_id,
        d.nom                            AS depot,
        t.zone_id,
        z.nom                            AS zone,
        t.debut,
        t.fin,
        di.distance_km                   AS distance_aller,
        2 * di.distance_km               AS km,          -- aller + retour
        t.recette,
        t.carburant,
        t.recette - t.carburant          AS benefice
FROM    tournee t
JOIN    affectation a ON a.id = t.affectation_id
JOIN    moto        m ON m.id = a.moto_id
JOIN    livreur     l ON l.id = a.livreur_id
JOIN    depot       d ON d.id = t.depot_id
JOIN    zone        z ON z.id = t.zone_id
JOIN    distance   di ON di.depot_id = t.depot_id AND di.zone_id = t.zone_id;

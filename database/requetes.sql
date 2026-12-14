-- ============================================================
--  Requêtes SQL demandées (SQLite)  –  paramètres nommés :xxx
--  Bénéfice = recette - carburant
--  Km effectués d'une tournée = 2 x distance(dépôt, zone)  (aller + retour)
--  Ces mêmes requêtes sont utilisées dans app/Models/RapportModel.php etc.
-- ============================================================

-- 1. Liste par jour des motos et du livreur correspondant
--    (+ kilomètres effectués, montant recette, montant carburant)
SELECT  jour, immatriculation AS moto, livreur,
        COUNT(*)       AS nb_tournees,
        SUM(km)        AS km_effectues,
        SUM(recette)   AS montant_recette,
        SUM(carburant) AS montant_carburant
FROM    v_tournee
GROUP BY affectation_id
ORDER BY jour, immatriculation;

-- 2. Total du montant bénéfice par moto
SELECT  m.immatriculation AS moto,
        COALESCE(SUM(v.recette),0)   AS recette,
        COALESCE(SUM(v.carburant),0) AS carburant,
        COALESCE(SUM(v.benefice),0)  AS benefice
FROM    moto m
LEFT JOIN v_tournee v ON v.moto_id = m.id
GROUP BY m.id
ORDER BY benefice DESC;

-- 3. Total du montant bénéfice par jour
SELECT  jour,
        SUM(recette)   AS recette,
        SUM(carburant) AS carburant,
        SUM(benefice)  AS benefice
FROM    v_tournee
GROUP BY jour
ORDER BY jour;

-- 4. Tournées les plus rentables par jour (ex æquo conservés)
SELECT  jour, id AS tournee, immatriculation AS moto, livreur,
        depot, zone, debut, fin, km, recette, carburant, benefice
FROM (
    SELECT v.*, RANK() OVER (PARTITION BY jour ORDER BY benefice DESC) AS rang
    FROM   v_tournee v
)
WHERE rang = 1
ORDER BY jour;

-- ------------------------------------------------------------
--  PANNES (numérotation du sujet : Pannes 1, Pannes 2)
-- ------------------------------------------------------------

-- PANNES 1. Motos disponibles à une date donnée (aucune panne ne couvre la date)
SELECT  m.id, m.immatriculation, m.modele
FROM    moto m
WHERE   NOT EXISTS (
            SELECT 1 FROM panne p
            WHERE  p.moto_id = m.id
              AND  :date BETWEEN p.date_debut AND p.date_fin)
ORDER BY m.immatriculation;

-- PANNES 2. Taux de pannes par mois et par moto, en % (une moto doit travailler 25 j/mois)
--    jours de panne du mois = recouvrement de chaque panne avec le mois (bornes incluses).
--    Plafonné à 100 %.
WITH RECURSIVE mois(debut) AS (
    SELECT date(MIN(date_debut), 'start of month') FROM panne
    UNION ALL
    SELECT date(debut, '+1 month') FROM mois
    WHERE  debut < (SELECT date(MAX(date_fin), 'start of month') FROM panne)
)
SELECT  strftime('%Y-%m', mo.debut) AS mois,
        m.immatriculation           AS moto,
        COALESCE(SUM(
            MAX(0, julianday(MIN(p.date_fin, date(mo.debut, '+1 month', '-1 day')))
                 - julianday(MAX(p.date_debut, mo.debut)) + 1)
        ), 0)                       AS jours_panne,
        MIN(100.0, ROUND(COALESCE(SUM(
            MAX(0, julianday(MIN(p.date_fin, date(mo.debut, '+1 month', '-1 day')))
                 - julianday(MAX(p.date_debut, mo.debut)) + 1)
        ), 0) * 100.0 / 25, 1))     AS taux_panne_pct
FROM    mois mo
CROSS JOIN moto m
LEFT JOIN  panne p ON p.moto_id = m.id
                  AND p.date_debut <= date(mo.debut, '+1 month', '-1 day')
                  AND p.date_fin   >= mo.debut
GROUP BY mo.debut, m.id
ORDER BY mo.debut, m.immatriculation;

-- ------------------------------------------------------------
--  SALAIRE (Salaire 1)
-- ------------------------------------------------------------

-- SALAIRE 1. Salaire journalier de chaque livreur
--    versement  = total des recettes de la moto pour la journée
--    taux       = taux_haut si versement >= versement minimum de la moto, sinon taux_bas
--    Les paramètres (taux, minimum) sont ceux EN VIGUEUR le jour concerné
--    (ligne la plus récente dont date_effet <= jour) -> historique préservé.
SELECT  x.jour,
        l.prenom || ' ' || l.nom AS livreur,
        m.immatriculation        AS moto,
        x.versement,
        x.minimum,
        CASE WHEN x.versement >= x.minimum THEN x.taux_haut ELSE x.taux_bas END AS taux_pct,
        CAST(ROUND(x.versement *
            CASE WHEN x.versement >= x.minimum THEN x.taux_haut ELSE x.taux_bas END / 100.0) AS INTEGER) AS salaire
FROM (
    SELECT  a.id, a.jour, a.moto_id, a.livreur_id,
            SUM(t.recette) AS versement,
            COALESCE((SELECT vm.montant FROM versement_minimum vm
                      WHERE vm.moto_id = a.moto_id AND vm.date_effet <= a.jour
                      ORDER BY vm.date_effet DESC LIMIT 1), 0) AS minimum,
            (SELECT ts.taux_haut FROM taux_salaire ts WHERE ts.date_effet <= a.jour
             ORDER BY ts.date_effet DESC LIMIT 1) AS taux_haut,
            (SELECT ts.taux_bas  FROM taux_salaire ts WHERE ts.date_effet <= a.jour
             ORDER BY ts.date_effet DESC LIMIT 1) AS taux_bas
    FROM    affectation a
    JOIN    tournee t ON t.affectation_id = a.id
    GROUP BY a.id
) x
JOIN livreur l ON l.id = x.livreur_id
JOIN moto    m ON m.id = x.moto_id
ORDER BY x.jour, livreur;

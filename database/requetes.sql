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

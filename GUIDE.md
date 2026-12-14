# Guide pas à pas — ce qu'il faut faire et les réponses, selon le TODO

Légende : 🧑 = **à faire par vous** · ✅ = déjà fourni dans le projet (à comprendre, tester, puis publier) · 🧪 = comment vérifier.
Pour chaque partie : faites le travail → cochez les cases dans `TODO.md` (colonnes **Qui** et **Statut**) → `git add` / `git commit` / `git push` (voir les « Push » numérotés).

---

## Partie 0 — Préparation (Push 1)

🧑 **Créer le dépôt Git** : GitHub → *New repository* (sans README) → *Settings → Collaborators* : ajoutez votre camarade **et l'enseignant**. Copiez le lien du dépôt.

🧑 **Relier le dossier** (dans `flight-sqlite-demo/`) :
```
git init && git branch -M main
git remote add origin <lien>
```
✅ Projet Flight MVC : `composer install`, puis `php database/init.php`, puis `php -S localhost:8000 -t public public/index.php` → ouvrir `localhost:8000` (connexion `a` / `a`).
✅ Structure MVC : `app/Controllers`, `app/Models`, `app/views`, `app/config`.
✅ Connexion base : `app/config/config.php` (DSN `sqlite:database/app.sqlite`) ; réglage `PRAGMA foreign_keys = ON` dans `public/index.php`.
🧑 **Répartir les tâches** : ex. étudiant 1 = base + requêtes (parties 1, 2, 4, 5-SQL) ; étudiant 2 = application web + salaires (parties 3, 6, 7). Notez-le dans le README et la colonne « Qui ».
🧑 **Lire le sujet** et noter vos questions pour l'enseignant.

---

## Partie 1 — Conception de la base (Push 2)

**Raisonnement à savoir expliquer**
- Une tournée = un ALLER dépôt→zone puis RETOUR. La distance est connue d'avance → table `distance(depot, zone, km)`. Km effectués = **2 × distance**.
- « Un livreur change de moto d'un jour à l'autre, pas en cours de journée » → table `affectation(jour, moto, livreur)` avec `UNIQUE(jour, moto)` et `UNIQUE(jour, livreur)`. Les tournées se rattachent à l'affectation du jour.
- Salaire modifiable sans fausser le passé → paramètres **historisés** (`taux_salaire`, `versement_minimum`, chacun avec `date_effet`).

✅ Réponses : `database/create_tables.sql` (tables + vue `v_tournee`), `docs/schema.png` (MCD), `docs/MLD.md` (MLD + règles).
🧑 Relisez le MLD, soyez capables de dessiner le schéma sans le regarder.
🧪 `php database/init.php` doit afficher « Base créée ».

---

## Partie 2 — Jeu de données (Push 3)

✅ `database/insert_data.sql` : 5 motos, 5 livreurs, 2 dépôts, 7 zones (Analakely, Ivandry, …) avec 14 distances, **442 tournées du 02/11 au 07/12/2026**, pannes dont **moto 9012 TBC du 26/11 au 02/12 (à cheval sur 2 mois)**, taux 25 %/8 % puis 30 %/10 % depuis le 04/12.
🧪 Les 5 livreurs ont changé de moto selon les jours (cas particulier demandé) :
```
SELECT livreur_id, COUNT(DISTINCT moto_id) FROM affectation GROUP BY livreur_id;
```

---

## Partie 3 — Saisie des tournées (Push 4)

✅ Page `/tournees` : champs début, fin, recette, carburant (+ moto, livreur, dépôt, zone). Fichiers : `TourneeController`, `TourneeModel::create`, `views/tournees.php`.

**Contrôles implémentés** (dans `TourneeModel::create`) : fin > début ; montants entiers ≥ 0 ; moto non en panne ce jour ; **moto déjà affectée à un autre livreur ce jour → refus** ; **livreur déjà sur une autre moto ce jour → refus** ; pas de chevauchement de deux tournées de la même moto.
🧪 Essayez : même moto avec deux livreurs le même jour → message d'erreur ; fin avant début → message d'erreur.

---

## Partie 4 — Requêtes bénéfices (Push 4) — livrable `requetes.sql`

Bénéfice = recette − carburant. La vue `v_tournee` fournit déjà `km` (aller+retour) et `benefice`.

**Requête 1 (+ 1.a km, 1.b recette, 1.c carburant)**
```sql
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
```
**Requête 2**
```sql
-- 2. Total du montant bénéfice par moto
SELECT  m.immatriculation AS moto,
        COALESCE(SUM(v.recette),0)   AS recette,
        COALESCE(SUM(v.carburant),0) AS carburant,
        COALESCE(SUM(v.benefice),0)  AS benefice
FROM    moto m
LEFT JOIN v_tournee v ON v.moto_id = m.id
GROUP BY m.id
ORDER BY benefice DESC;
```
**Requête 3**
```sql
-- 3. Total du montant bénéfice par jour
SELECT  jour,
        SUM(recette)   AS recette,
        SUM(carburant) AS carburant,
        SUM(benefice)  AS benefice
FROM    v_tournee
GROUP BY jour
ORDER BY jour;
```
**Requête 4** (`RANK()` garde les ex æquo ; `rang = 1` = la plus rentable de chaque jour)
```sql
-- 4. Tournées les plus rentables par jour (ex æquo conservés)
SELECT  jour, id AS tournee, immatriculation AS moto, livreur,
        depot, zone, debut, fin, km, recette, carburant, benefice
FROM (
    SELECT v.*, RANK() OVER (PARTITION BY jour ORDER BY benefice DESC) AS rang
    FROM   v_tournee v
)
WHERE rang = 1
ORDER BY jour;
```
🧑 Soyez capables d'expliquer : `GROUP BY affectation_id` (1 ligne = 1 moto + 1 livreur par jour), `LEFT JOIN` (motos sans tournée apparaissent à 0), `RANK() OVER (PARTITION BY jour …)`.
Pages : `/rapports/motos-par-jour`, `/rapports/benefice-moto`, `/rapports/benefice-jour`, `/rapports/rentables`.

---

## Partie 5 — Pannes (Push 5)

✅ Saisie : `/pannes` (refuse deux pannes qui se chevauchent pour la même moto).

**Question 1 — motos disponibles à une date**
```sql
-- PANNES 1. Motos disponibles à une date donnée (aucune panne ne couvre la date)
SELECT  m.id, m.immatriculation, m.modele
FROM    moto m
WHERE   NOT EXISTS (
            SELECT 1 FROM panne p
            WHERE  p.moto_id = m.id
              AND  :date BETWEEN p.date_debut AND p.date_fin)
ORDER BY m.immatriculation;
```
**Question 2 — taux de pannes par mois (base 25 j/mois)**
```sql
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
```
Principe : pour chaque mois, jours de panne = recouvrement de la panne avec le mois = `min(fin, fin du mois) − max(début, début du mois) + 1` ; taux = jours / 25 × 100 (plafonné à 100 %).

🧑 **Vérification à la main (case du TODO)** — moto 9012 TBC, panne 26/11 → 02/12 :
- Novembre : du 26 au 30 = **5 jours** → 5 / 25 = **20 %**
- Décembre : du 01 au 02 = **2 jours** → 2 / 25 = **8 %**
Comparez avec `/pannes/taux` (doit afficher 20 % puis 8 %).

---

## Partie 6 — Salaire des livreurs (Push 6)

**Règle** : versement du jour = total des recettes de la moto ce jour-là. Salaire = **25 %** du versement si versement ≥ minimum de la moto, sinon **8 %**.
**Modifiable + anciens salaires intacts** : chaque modification **ajoute une ligne** avec une `date_effet` ; le salaire d'un jour J utilise la ligne la plus récente avec `date_effet ≤ J`. (C'est l'« indice de conception » du TODO : historique avec date d'application.)

**Requête — salaire journalier**
```sql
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
```
✅ Saisies : `/parametres` (nouveaux pourcentages et versement minimum par moto, avec date d'effet). Affichage : `/salaires`.
🧪 Vérification demandée par le TODO : `php tests/verif_salaires.php` → doit afficher « Tout est correct ». À la main : notez le salaire d'un jour passé dans `/salaires`, ajoutez un nouveau taux dans `/parametres` avec la date d'aujourd'hui, revenez sur `/salaires` : la ligne passée n'a pas changé.

---

## Partie 7 — Application web (Push 7)

✅ Routes (`app/config/routes.php`) :

| Route | Page |
|---|---|
| `GET/POST /tournees` | saisie + liste des tournées |
| `GET /rapports/motos-par-jour` | requête 1 |
| `GET /rapports/benefice-moto` | requête 2 |
| `GET /rapports/benefice-jour` | requête 3 |
| `GET /rapports/rentables` | requête 4 |
| `GET/POST /pannes` | saisie des pannes |
| `GET /pannes/disponibles?date=` | motos disponibles |
| `GET /pannes/taux` | taux de pannes |
| `GET /salaires` | salaire journalier |
| `GET /parametres`, `POST /parametres/taux`, `POST /parametres/minimum` | paramétrage |

Menu de navigation : `views/layout.php`. Architecture : route → Contrôleur → Modèle (tout le SQL) → Vue.
🧑 Parcourez toutes les pages une fois avant de pousser.

---

## Partie 8 — Finalisation (Push 8)

🧑 Test de bout en bout : base neuve (`php database/init.php`), puis chaque page + une saisie valide + une saisie refusée.
🧑 Dépôt propre : `database/create_tables.sql`, `database/insert_data.sql`, `database/requetes.sql`, `docs/schema.png`, `README.md`.
🧑 **README** : installation (`composer install`, `php database/init.php`, lancer le serveur), identifiants de test (`a` / `a`), **répartition du travail** (section à compléter).
🧑 **TODO.md** : remplir identification (noms, numéros, users Git, lien du dépôt), colonne **Qui**, tableau d'avancement, journal de bord.
🧑 Dernier `git push` + `git push --tags` avant l'heure limite.
🧑 **Entraînement oral** : chacun doit expliquer chaque requête. Questions probables : pourquoi `affectation` ? pourquoi des paramètres historisés ? comment calcule-t-on les jours de panne d'un mois ? pourquoi `LEFT JOIN` ? que fait `RANK()` ?

---

## Remarque SGBD
Le TODO cite MySQL/PostgreSQL ; ce projet est en **SQLite** (énoncé : « PHP Flight MVC – SQLite »). Indiquez-le dans le TODO (fait). En cas d'exigence MySQL/PostgreSQL : adapter les types/auto-incréments de `create_tables.sql` et les fonctions de dates (`julianday`, `strftime`, `date(...,'+1 month')`, `ON CONFLICT`).

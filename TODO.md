# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, SQLite (voir remarque dans « Identification »)

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ                             | Valeur                                                                                                                                                                          |
| --------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Étudiant 1 : nom, prénom          | Randriamiharinjara sanda                                                                                                                                                        |
| Étudiant 1 : numéro étudiant      | 004730                                                                                                                                                                          |
| Étudiant 1 : user Git             | wero949                                                                                                                                                                         |
| Étudiant 2 : nom, prénom          | ANDRIAMANALINA Solofonirina Fitahianaonir                                                                                                                                       |
| Étudiant 2 : numéro étudiant      | 005022                                                                                                                                                                          |
| Étudiant 2 : user Git             | Fitahiana-Solofonirina                                                                                                                                                          |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite (imposé par le projet Flight fourni et l'énoncé « PHP Flight MVC – SQLite ») ; SQL standard, portable vers MySQL/PostgreSQL moyennant quelques adaptations (voir README) |
| Lien du dépôt Git                 |                                                                                                                                                                                 |
| Date de dernière mise à jour      | 2026-12-14                                                                                                                                                                      |

## Avancement global

| Partie                                 | Progression (cases cochées / total) |
| -------------------------------------- | ----------------------------------- |
| 0. Préparation                         | 4 / 6                               |
| 1. Conception de la base               | 8 / 8                               |
| 2. Jeu de données de test              | 6 / 6                               |
| 3. Saisie des tournées                 | 5 / 5                               |
| 4. Requêtes : bénéfices et rentabilité | 7 / 7                               |
| 5. Pannes et disponibilité             | 5 / 5                               |
| 6. Salaire des livreurs                | 7 / 7                               |
| 7. Application web (Flight MVC)        | 7 / 7                               |
| 8. Finalisation                        | 2 / 5                               |

---

## 0. Préparation

| ✔   | Tâche                                                                      | Qui | Statut  | Remarque                                                   |
| --- | -------------------------------------------------------------------------- | --- | ------- | ---------------------------------------------------------- |
| [x] | Dépôt Git créé et partagé avec l'enseignant                                |     | Fait    | dépôt créé et premier push                                 |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée |     | Fait    | `vendor/` fourni ; `/` redirige vers `/tournees`           |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`)        |     | Fait    | `app/Controllers`, `app/Models`, `app/views`, `app/config` |
| [x] | Connexion à la base configurée et testée                                   |     | Fait    | `app/config/config.php` + `php database/init.php`          |
| [ ] | Répartition des tâches entre les deux membres du binôme                    |     | À faire | À faire par le binôme                                      |
| [ ] | Lecture complète du sujet et liste des questions au besoin                 |     | À faire | À faire par le binôme                                      |

## 1. Conception de la base de données

| ✔   | Tâche                                                                                              | Qui | Statut | Remarque                                                       |
| --- | -------------------------------------------------------------------------------------------------- | --- | ------ | -------------------------------------------------------------- |
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) |     | Fait   | `docs/MLD.md`                                                  |
| [x] | Modèle conceptuel de données (MCD) dessiné                                                         |     | Fait   | `docs/schema.png` (source `docs/schema.mmd`)                   |
| [x] | Modèle logique de données (MLD) rédigé                                                             |     | Fait   | `docs/MLD.md`                                                  |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison                                  |     | Fait   | `moto`, `livreur`, `depot`, `zone`                             |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison)                             |     | Fait   | table `distance` ; km effectués = 2 × distance (A/R)           |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone                    |     | Fait   | moto + livreur via `affectation` (1 moto = 1 livreur par jour) |
| [x] | Table des pannes de moto (date de début, date de fin)                                              |     | Fait   | table `panne`                                                  |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés)          |     | Fait   | `versement_minimum`, `taux_salaire` avec `date_effet`          |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt → `docs/schema.png`, `database/create_tables.sql`.

## 2. Jeu de données de test

| ✔   | Tâche                                                                         | Qui | Statut | Remarque                                        |
| --- | ----------------------------------------------------------------------------- | --- | ------ | ----------------------------------------------- |
| [x] | Script `insert_data.sql` créé                                                 |     | Fait   | `database/insert_data.sql`                      |
| [x] | Au moins 4 motos et 4 livreurs                                                |     | Fait   | 5 motos, 5 livreurs                             |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances         |     | Fait   | 2 dépôts, 7 zones, 14 distances                 |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour      |     | Fait   | 442 tournées du 02/11 au 07/12/2026             |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents |     | Fait   | les 5 livreurs changent de moto selon les jours |
| [x] | Pannes insérées, dont une qui chevauche deux mois                             |     | Fait   | moto 9012 TBC : 26/11 → 02/12                   |

## 3. Saisie des tournées

| ✔   | Tâche                                                                                               | Qui | Statut | Remarque                                                             |
| --- | --------------------------------------------------------------------------------------------------- | --- | ------ | -------------------------------------------------------------------- |
| [x] | Formulaire de saisie : date et heure de début                                                       |     | Fait   | `/tournees`                                                          |
| [x] | Formulaire de saisie : date et heure de fin                                                         |     | Fait   |                                                                      |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés)                         |     | Fait   |                                                                      |
| [x] | Formulaire de saisie : montant du carburant                                                         |     | Fait   |                                                                      |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début |     | Fait   | `TourneeModel::create` ; refuse aussi chevauchement et moto en panne |

## 4. Requêtes : bénéfices et rentabilité

| ✔   | Tâche                                                                      | Qui | Statut | Remarque                                               |
| --- | -------------------------------------------------------------------------- | --- | ------ | ------------------------------------------------------ |
| [x] | 1. Liste par jour des motos et du livreur correspondant                    |     | Fait   | `requetes.sql` n°1                                     |
| [x] | 1.a Colonne « kilomètres effectués »                                       |     | Fait   |                                                        |
| [x] | 1.b Colonne « montant recette »                                            |     | Fait   |                                                        |
| [x] | 1.c Colonne « montant carburant »                                          |     | Fait   |                                                        |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant |     | Fait   |                                                        |
| [x] | 3. Total du montant bénéfice par jour                                      |     | Fait   |                                                        |
| [x] | 4. Tournées les plus rentables par jour                                    |     | Fait   | `RANK() OVER (PARTITION BY jour …)`, ex æquo conservés |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet → `database/requetes.sql`.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto |  | Fait | `/pannes` ; refuse les périodes qui se chevauchent |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) |  | Fait | `/pannes/disponibles` |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) |  | Fait | `/pannes/taux` ; plafonné à 100 % |
| [x] | Cas testé : panne à cheval sur deux mois |  | Fait | 9012 TBC : nov. 5 j → 20 % ; déc. 2 j → 8 % |
| [x] | Résultats vérifiés à la main sur un exemple |  | Fait | 26→30/11 = 5 j (5/25 = 20 %), 01→02/12 = 2 j (2/25 = 8 %) |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie du versement minimum par moto |  | Fait | `/parametres` |
| [x] | Versement du jour = total des recettes de la moto pour la journée |  | Fait |  |
| [x] | Règle : 25 % du versement si versement ≥ minimum |  | Fait |  |
| [x] | Règle : 8 % du versement si versement < minimum |  | Fait |  |
| [x] | Pourcentages (25 % et 8 %) modifiables depuis l'application |  | Fait | `/parametres` |
| [x] | Affichage du salaire journalier de chaque livreur |  | Fait | `/salaires` |
| [x] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés |  | Fait | historisation par `date_effet` ; `php tests/verif_salaires.php` |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul. → choix retenu : historique avec date d'application.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Routes définies et documentées |  | Fait | `app/config/routes.php` + tableau dans `README.md` |
| [x] | Page liste journalière motos / livreurs (requête 1) |  | Fait | `/rapports/motos-par-jour` |
| [x] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) |  | Fait | `/rapports/benefice-moto`, `/rapports/benefice-jour` |
| [x] | Page des tournées les plus rentables par jour (requête 4) |  | Fait | `/rapports/rentables` |
| [x] | Pages pannes : saisie, motos disponibles, taux de pannes |  | Fait | `/pannes`, `/pannes/disponibles`, `/pannes/taux` |
| [x] | Page salaire journalier et page de paramétrage des pourcentages |  | Fait | `/salaires`, `/parametres` |
| [x] | Navigation entre les pages (menu) |  | Fait | `layout.php` |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Application testée de bout en bout avec le jeu de données |  | Fait | toutes les pages + cas d'erreur de saisie |
| [x] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` |  | Fait | dans `database/` et `docs/` |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail |  | En cours | installation et identifiants (`a`/`a`) faits ; répartition à compléter |
| [ ] | Dernier commit poussé avant l'heure limite |  | À faire |  |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes |  | À faire | relire `database/requetes.sql` ensemble |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 2026-12-14 | Projet Flight installé, structure MVC, connexion SQLite testée | SGBD : SQLite (projet fourni) au lieu de MySQL/PostgreSQL | Partie 1 : conception de la base |
| 2026-12-14 | Schéma, `create_tables.sql`, MCD, MLD | Modéliser « le livreur change de moto d'un jour à l'autre » → table `affectation` | Jeu de données de test |
| 2026-12-14 | `insert_data.sql` : 442 tournées sur 2 mois, pannes | Données cohérentes avec les pannes et les affectations | Saisie des tournées |
| 2026-12-14 | Formulaire de saisie + contrôles | Règle « pas de changement de moto en cours de journée » | Requêtes de bénéfices |
| 2026-12-14 | Requêtes 1 à 4 et leurs pages | Ex æquo des tournées les plus rentables → `RANK()` | Pannes et disponibilité |
| 2026-12-14 | Pannes, disponibilité, taux mensuel | Panne à cheval sur deux mois → recouvrement avec le mois | Salaires |
| 2026-12-14 | Salaires, paramètres historisés, test des anciens salaires | Garder les anciens salaires corrects → historique avec date d'effet | Routes documentées, navigation |
| 2026-12-14 | Routes documentées (`docs/ROUTES.md`), accueil avec liens |  | Finalisation : README, test complet, oral |
| 2026-12-14 | Test de bout en bout, README, guide |  | Compléter l'identification, la répartition, dernier push |
| | | | |

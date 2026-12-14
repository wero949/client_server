# Coopérative de livraison à moto – TP Préparation Examen (Flight PHP MVC + SQLite)

## Lancer
```
php database/init.php                          # (re)crée la base : schéma + données de test
php -S localhost:8000 -t public public/index.php
```
Connexion : `a` / `a`. Vérification des salaires : `php tests/verif_salaires.php`.

## Où est quoi
| Fichier | Rôle |
|---|---|
| `database/create_tables.sql` | Tables, contraintes, vue `v_tournee` |
| `database/insert_data.sql` | Données de test (5 motos, 5 livreurs, 442 tournées du 02/11 au 07/12/2026, 5 pannes) |
| `database/requetes.sql` | Les 7 requêtes SQL demandées, commentées |
| `docs/schema.png`, `docs/MLD.md` | Schéma (MCD) et modèle logique + règles de gestion |
| `tests/verif_salaires.php` | Vérifie que les anciens salaires restent inchangés |
| `app/Models/*` | Le SQL utilisé par l'application |
| `app/Controllers/*`, `app/views/*`, `app/config/routes.php` | MVC Flight |

## Modèle de données
`moto`, `livreur`, `depot`, `zone`, `distance(depot, zone, km)` · `affectation(jour, moto, livreur)` ·
`tournee(affectation, depot, zone, debut, fin, recette, carburant)` · `panne(moto, date_debut, date_fin)` ·
`taux_salaire(date_effet, taux_haut, taux_bas)` · `versement_minimum(moto, date_effet, montant)`.

* **Un livreur change de moto d'un jour à l'autre, pas en cours de journée** → `affectation` avec
  `UNIQUE(jour, moto)` et `UNIQUE(jour, livreur)` ; la saisie d'une tournée crée l'affectation du jour si besoin.
* **Distance connue à l'avance** → table `distance` ; la tournée n'enregistre que dépôt + zone.
* **Hypothèses** : km effectués = 2 × distance (aller + retour) ; bénéfice = recette − carburant ;
  jour d'une tournée = jour de son départ ; bornes des pannes incluses ; taux de panne plafonné à 100 %.

## Les demandes → pages
| Demande | Page | Requête |
|---|---|---|
| 1. Motos/livreur par jour + km, recette, carburant | `/rapports/motos-par-jour` | `requetes.sql` n°1 |
| 2. Bénéfice par moto | `/rapports/benefice-moto` | n°2 |
| 3. Bénéfice par jour | `/rapports/benefice-jour` | n°3 |
| 4. Tournées les plus rentables par jour | `/rapports/rentables` | n°4 (`RANK() OVER PARTITION BY jour`) |
| Pannes : motos disponibles à une date | `/pannes/disponibles?date=` | Pannes 1 |
| Pannes : taux mensuel par moto | `/pannes/taux` | Pannes 2 (CTE récursive des mois, base 25 j) |
| Salaire journalier | `/salaires` | Salaire 1 |
| Saisie tournées / pannes / paramètres | `/tournees`, `/pannes`, `/parametres` | |

## Salaire et modification des pourcentages
Versement = total des recettes de la moto ce jour-là ; salaire = 25 % si versement ≥ minimum de la moto, sinon 8 %.
Les taux **et** les minimums sont **historisés** : modifier une valeur ajoute une ligne avec une `date_effet`
(l'ancienne n'est jamais modifiée). Le salaire d'un jour utilise la valeur en vigueur ce jour-là, donc les
anciens salaires restent corrects. La base de test contient déjà 25 %/8 % (depuis le 01/01) puis 30 %/10 % (depuis le 04/12) ;
`tests/verif_salaires.php` prouve qu'une modification ne change aucun salaire passé.

## Répartition du travail
_À compléter par le binôme._

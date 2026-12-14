# Routes de l'application

Architecture : route → Contrôleur (`app/Controllers`) → Modèle (`app/Models`, tout le SQL) → Vue (`app/views`).
Toutes les routes sauf `/login` et `/logout` exigent une connexion (`AuthMiddleware`). Définition : `app/config/routes.php`.

| Méthode | Route | Contrôleur::action | Rôle / demande du sujet |
|---|---|---|---|
| GET | `/login` | AuthController::showLogin | formulaire de connexion |
| POST | `/login` | AuthController::login | connexion |
| GET | `/logout` | AuthController::logout | déconnexion |
| GET | `/` | AccueilController::index | accueil, test de la connexion à la base |
| GET | `/tournees` | TourneeController::index | liste + formulaire de saisie |
| POST | `/tournees` | TourneeController::store | enregistre une tournée (contrôles) |
| GET | `/rapports/motos-par-jour` | RapportController::motosParJour | requête 1 (+ km, recette, carburant) |
| GET | `/rapports/benefice-moto` | RapportController::beneficeMoto | requête 2 |
| GET | `/rapports/benefice-jour` | RapportController::beneficeJour | requête 3 |
| GET | `/rapports/rentables` | RapportController::rentables | requête 4 (`?toutes=1` = classement complet) |
| GET | `/pannes` | PanneController::index | liste + formulaire de panne |
| POST | `/pannes` | PanneController::store | enregistre une panne |
| GET | `/pannes/disponibles?date=` | PanneController::disponibles | Pannes 1 : motos disponibles |
| GET | `/pannes/taux` | PanneController::taux | Pannes 2 : taux de pannes par mois |
| GET | `/salaires` | SalaireController::index | Salaire 1 : salaire journalier |
| GET | `/parametres` | SalaireController::parametres | paramètres (historique) |
| POST | `/parametres/taux` | SalaireController::storeTaux | nouveaux pourcentages (date d'effet) |
| POST | `/parametres/minimum` | SalaireController::storeMinimum | nouveau versement minimum par moto |

Les pages de rapport acceptent `?du=AAAA-MM-JJ&au=AAAA-MM-JJ` pour filtrer la période.

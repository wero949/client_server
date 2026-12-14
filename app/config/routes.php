<?php
use App\Controllers\AccueilController;
use App\Controllers\AuthController;
use App\Controllers\PanneController;
use App\Controllers\RapportController;
use App\Controllers\SalaireController;
use App\Controllers\TourneeController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /', [AccueilController::class, 'index']);

    // Saisie des tournées (partie 3)
    Flight::route('GET /tournees',  [TourneeController::class, 'index']);
    Flight::route('POST /tournees', [TourneeController::class, 'store']);

    // Rapports 1 à 4 (partie 4)
    Flight::route('GET /rapports/motos-par-jour', [RapportController::class, 'motosParJour']);
    Flight::route('GET /rapports/benefice-moto',  [RapportController::class, 'beneficeMoto']);
    Flight::route('GET /rapports/benefice-jour',  [RapportController::class, 'beneficeJour']);
    Flight::route('GET /rapports/rentables',      [RapportController::class, 'rentables']);

    // Pannes (partie 5)
    Flight::route('GET /pannes',             [PanneController::class, 'index']);
    Flight::route('POST /pannes',            [PanneController::class, 'store']);
    Flight::route('GET /pannes/disponibles', [PanneController::class, 'disponibles']);
    Flight::route('GET /pannes/taux',        [PanneController::class, 'taux']);

    // Salaires (partie 6)
    Flight::route('GET /salaires',             [SalaireController::class, 'index']);
    Flight::route('GET /parametres',           [SalaireController::class, 'parametres']);
    Flight::route('POST /parametres/taux',     [SalaireController::class, 'storeTaux']);
    Flight::route('POST /parametres/minimum',  [SalaireController::class, 'storeMinimum']);
}, [new AuthMiddleware()]);

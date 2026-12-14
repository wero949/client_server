<?php
use App\Controllers\AccueilController;
use App\Controllers\AuthController;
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
}, [new AuthMiddleware()]);

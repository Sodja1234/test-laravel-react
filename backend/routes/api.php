<?php

// Importation des contrôleurs API
use App\Http\Controllers\Api\AuthController;  // Contrôleur d'authentification
use App\Http\Controllers\Api\EventController; // Contrôleur des événements
use App\Http\Controllers\Api\GuestController; // Contrôleur des invités
use Illuminate\Support\Facades\Route; // Facade pour définir les routes

/*
|--------------------------------------------------------------------------
| Routes de l'API
|--------------------------------------------------------------------------
|
| Toutes les routes ici sont préfixées par /api automatiquement.
| Le middleware "throttle:api" est appliqué globalement pour le rate limiting.
|
*/

// ============================================================
// Routes d'authentification (publiques et protégées)
// Préfixe : /api/auth
// ============================================================
Route::prefix('auth')->group(function () {

    // Routes publiques (pas besoin d'être authentifié)
    Route::post('/register', [AuthController::class, 'register'])
        ->name('auth.register'); // POST /api/auth/register

    Route::post('/login', [AuthController::class, 'login'])
        ->name('auth.login'); // POST /api/auth/login

    // Routes protégées (nécessitent un token JWT valide)
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('auth.logout'); // POST /api/auth/logout

        Route::post('/refresh', [AuthController::class, 'refresh'])
            ->name('auth.refresh'); // POST /api/auth/refresh

        Route::get('/me', [AuthController::class, 'me'])
            ->name('auth.me'); // GET /api/auth/me
    });
});

// ============================================================
// Routes des événements (toutes protégées par JWT)
// Préfixe : /api/events
// ============================================================
Route::middleware('auth:api')->group(function () {

    // Routes CRUD pour les événements
    Route::apiResource('events', EventController::class)
        ->only(['index', 'store', 'show', 'destroy']); // Exclut update et edit

    // ============================================================
    // Routes des invités (imbriquées sous les événements)
    // Préfixe : /api/events/{eventId}/guests
    // ============================================================
    Route::prefix('events/{eventId}/guests')->group(function () {

        // GET /api/events/{eventId}/guests — Lister les invités d'un événement
        Route::get('/', [GuestController::class, 'index'])
            ->name('guests.index');

        // POST /api/events/{eventId}/guests/import — Importer des invités depuis un fichier Excel
        Route::post('/import', [GuestController::class, 'import'])
            ->name('guests.import');
    });
});

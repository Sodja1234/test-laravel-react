<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuration CORS (Cross-Origin Resource Sharing)
    |--------------------------------------------------------------------------
    |
    | Cette configuration permet au frontend React (localhost:5173) de faire
    | des requêtes vers le backend Laravel (localhost:8000).
    |
    */

    // Chemins sur lesquels CORS s'applique
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Méthodes HTTP autorisées
    'allowed_methods' => ['*'],

    // Origines autorisées (URL du frontend React)
    'allowed_origins' => ['http://localhost:5173'],

    // Patterns d'origines autorisées (alternative à allowed_origins)
    'allowed_origins_patterns' => [],

    // En-têtes autorisés dans les requêtes
    'allowed_headers' => ['*'],

    // En-têtes exposés dans les réponses
    'exposed_headers' => [],

    // Durée de cache de la réponse preflight (en secondes)
    'max_age' => 0,

    // Autoriser l'envoi de cookies et credentials
    'supports_credentials' => true,

];

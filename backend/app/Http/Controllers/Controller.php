<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Event Manager API",
 *     version="1.0.0",
 *     description="API de gestion d'événements et d'invitations"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
abstract class Controller
{
    //
}

<?php

// Espace de noms pour les contrôleurs API
namespace App\Http\Controllers\Api;

// Importation des classes nécessaires
use App\Http\Controllers\Controller; // Contrôleur de base Laravel
use App\Models\User; // Modèle User pour interagir avec la table users
use Illuminate\Http\JsonResponse; // Type de réponse JSON
use Illuminate\Http\Request; // Objet requête HTTP
use Illuminate\Support\Facades\Hash; // Facade pour le hashage des mots de passe
use Illuminate\Support\Facades\Validator; // Facade pour la validation des données

/**
 * @OA\Tag(
 *     name="Authentification",
 *     description="Endpoints pour l'inscription, la connexion et la déconnexion"
 * )
 */
// Contrôleur gérant toutes les opérations d'authentification
class AuthController extends Controller
{
    /**
     * Inscription d'un nouvel utilisateur.
     *
     * @OA\Post(
     *     path="/api/auth/register",
     *     tags={"Authentification"},
     *     summary="Créer un nouveau compte utilisateur",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","email","password","password_confirmation"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Utilisateur créé avec succès"),
     *     @OA\Response(response=422, description="Erreurs de validation")
     * )
     *
     * @param Request $request La requête HTTP entrante
     * @return JsonResponse La réponse JSON contenant l'utilisateur et le token
     */
    public function register(Request $request): JsonResponse
    {
        // Validation des données envoyées par le client
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',              // Le nom est obligatoire, texte, max 255 caractères
            'email' => 'required|string|email|max:255|unique:users', // Email obligatoire, unique en base
            'password' => 'required|string|min:8|confirmed',  // Mot de passe obligatoire, min 8 chars, doit être confirmé
        ]);

        // Si la validation échoue, on retourne les erreurs avec un code HTTP 422
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Les données fournies sont invalides.', // Message d'erreur général
                'errors' => $validator->errors(), // Détail des erreurs par champ
            ], 422);
        }

        // Création de l'utilisateur en base de données
        $user = User::create([
            'name' => $request->name,                    // Le nom tel que fourni
            'email' => $request->email,                  // L'email tel que fourni
            'password' => Hash::make($request->password), // Le mot de passe hashé avec Bcrypt
        ]);

        // Génération automatique d'un token JWT pour l'utilisateur nouvellement créé
        $token = auth()->login($user);

        // Retourne la réponse JSON avec le code HTTP 201 (Created)
        return response()->json([
            'message' => 'Utilisateur créé avec succès.', // Message de confirmation
            'user' => $user,                                // Les données de l'utilisateur
            'authorization' => [
                'token' => $token,                          // Le token JWT
                'type' => 'bearer',                         // Le type de token (Bearer)
            ],
        ], 201);
    }

    /**
     * Connexion d'un utilisateur existant.
     *
     * @OA\Post(
     *     path="/api/auth/login",
     *     tags={"Authentification"},
     *     summary="Connecter un utilisateur et obtenir un token JWT",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Connexion réussie"),
     *     @OA\Response(response=401, description="Identifiants invalides")
     * )
     *
     * @param Request $request La requête HTTP entrante
     * @return JsonResponse La réponse JSON contenant le token JWT
     */
    public function login(Request $request): JsonResponse
    {
        // Validation des identifiants de connexion
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',    // Email obligatoire et valide
            'password' => 'required|string|min:8', // Mot de passe obligatoire, min 8 caractères
        ]);

        // Si la validation échoue, on retourne les erreurs
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Les données fournies sont invalides.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Extraction des identifiants (email + password) de la requête
        $credentials = $request->only('email', 'password');

        // Tentative d'authentification avec les identifiants fournis
        // auth()->attempt() vérifie les identifiants et retourne un token si valides
        $token = auth()->attempt($credentials);

        // Si l'authentification échoue (identifiants incorrects)
        if (!$token) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.', // Message d'erreur
            ], 401); // Code HTTP 401 = Unauthorized
        }

        // Récupère l'utilisateur actuellement authentifié
        $user = auth()->user();

        // Retourne la réponse de succès avec le token
        return response()->json([
            'message' => 'Connexion réussie.', // Message de confirmation
            'user' => $user,                    // Les données de l'utilisateur connecté
            'authorization' => [
                'token' => $token,              // Le token JWT généré
                'type' => 'bearer',             // Type de token Bearer
            ],
        ], 200);
    }

    /**
     * Déconnexion de l'utilisateur authentifié.
     *
     * @OA\Post(
     *     path="/api/auth/logout",
     *     tags={"Authentification"},
     *     summary="Déconnecter l'utilisateur et invalider le token JWT",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Déconnexion réussie"),
     *     @OA\Response(response=401, description="Non authentifié")
     * )
     *
     * @return JsonResponse La réponse JSON confirmant la déconnexion
     */
    public function logout(): JsonResponse
    {
        // Invalide le token JWT actuel (le rend inutilisable)
        auth()->logout();

        // Retourne un message de confirmation
        return response()->json([
            'message' => 'Déconnexion réussie.', // Confirmation de la déconnexion
        ], 200);
    }

    /**
     * Rafraîchir le token JWT de l'utilisateur.
     *
     * @OA\Post(
     *     path="/api/auth/refresh",
     *     tags={"Authentification"},
     *     summary="Obtenir un nouveau token JWT à partir du token actuel",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Token rafraîchi avec succès"),
     *     @OA\Response(response=401, description="Token invalide ou expiré")
     * )
     *
     * @return JsonResponse La réponse JSON contenant le nouveau token
     */
    public function refresh(): JsonResponse
    {
        // Génère un nouveau token à partir du token actuel
        // L'ancien token est automatiquement invalidé
        return response()->json([
            'message' => 'Token rafraîchi avec succès.', // Message de confirmation
            'user' => auth()->user(),                     // Les données de l'utilisateur
            'authorization' => [
                'token' => auth()->refresh(),             // Le nouveau token JWT
                'type' => 'bearer',                       // Type de token Bearer
            ],
        ], 200);
    }

    /**
     * Récupérer le profil de l'utilisateur authentifié.
     *
     * @OA\Get(
     *     path="/api/auth/me",
     *     tags={"Authentification"},
     *     summary="Obtenir les informations de l'utilisateur connecté",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Profil de l'utilisateur"),
     *     @OA\Response(response=401, description="Non authentifié")
     * )
     *
     * @return JsonResponse La réponse JSON contenant les données de l'utilisateur
     */
    public function me(): JsonResponse
    {
        // Retourne les informations de l'utilisateur actuellement authentifié
        return response()->json([
            'user' => auth()->user(), // Les données de l'utilisateur connecté
        ], 200);
    }
}

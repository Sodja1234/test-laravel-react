<?php

// Espace de noms pour les contrôleurs API
namespace App\Http\Controllers\Api;

// Importation des classes nécessaires
use App\Http\Controllers\Controller; // Contrôleur de base
use App\Models\Event; // Modèle Event
use Illuminate\Http\JsonResponse; // Réponse JSON
use Illuminate\Http\Request; // Requête HTTP
use Illuminate\Support\Facades\Validator; // Validation

/**
 * @OA\Tag(
 *     name="Événements",
 *     description="Endpoints pour la gestion des événements"
 * )
 */
// Contrôleur gérant les opérations CRUD sur les événements
class EventController extends Controller
{
    /**
     * Lister tous les événements de l'utilisateur connecté.
     *
     * @OA\Get(
     *     path="/api/events",
     *     tags={"Événements"},
     *     summary="Récupérer la liste des événements de l'utilisateur",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Liste des événements"),
     *     @OA\Response(response=401, description="Non authentifié")
     * )
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        // Récupère les événements de l'utilisateur connecté, triés du plus récent au plus ancien
        // with('guests') charge les invités associés en une seule requête (eager loading)
        $events = auth()->user()
            ->events()
            ->with('guests') // Charge les invités pour éviter le problème N+1
            ->orderBy('date', 'desc') // Tri par date décroissante
            ->paginate(10); // Pagination : 10 événements par page

        // Retourne la liste paginée des événements
        return response()->json([
            'message' => 'Liste des événements récupérée avec succès.',
            'data' => $events, // Les événements avec pagination (data, links, meta)
        ], 200);
    }

    /**
     * Créer un nouvel événement.
     *
     * @OA\Post(
     *     path="/api/events",
     *     tags={"Événements"},
     *     summary="Créer un nouvel événement",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","location","date","time"},
     *             @OA\Property(property="title", type="string", example="Conférence Tech"),
     *             @OA\Property(property="description", type="string", example="Une conférence sur les nouvelles technologies"),
     *             @OA\Property(property="location", type="string", example="Paris, France"),
     *             @OA\Property(property="date", type="string", format="date", example="2026-04-15"),
     *             @OA\Property(property="time", type="string", example="14:00")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Événement créé avec succès"),
     *     @OA\Response(response=422, description="Erreurs de validation")
     * )
     *
     * @param Request $request Les données de l'événement
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validation des données de l'événement
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',         // Titre obligatoire, max 255 caractères
            'description' => 'nullable|string|max:5000',  // Description optionnelle, max 5000 caractères
            'location' => 'required|string|max:255',      // Lieu obligatoire, max 255 caractères
            'date' => 'required|date|after_or_equal:today', // Date obligatoire, ne peut pas être dans le passé
            'time' => 'required|date_format:H:i',         // Heure obligatoire au format HH:MM
        ]);

        // Si la validation échoue, retourne les erreurs
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Les données fournies sont invalides.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Crée un événement associé à l'utilisateur connecté
        // La méthode events()->create() ajoute automatiquement le user_id
        $event = auth()->user()->events()->create($request->all());

        // Retourne l'événement créé avec un code 201 (Created)
        return response()->json([
            'message' => 'Événement créé avec succès.',
            'data' => $event, // Les données de l'événement créé
        ], 201);
    }

    /**
     * Afficher le détail d'un événement spécifique.
     *
     * @OA\Get(
     *     path="/api/events/{id}",
     *     tags={"Événements"},
     *     summary="Récupérer le détail d'un événement",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Détail de l'événement"),
     *     @OA\Response(response=403, description="Accès non autorisé"),
     *     @OA\Response(response=404, description="Événement non trouvé")
     * )
     *
     * @param Event $event L'événement récupéré par Route Model Binding
     * @return JsonResponse
     */
    public function show(Event $event): JsonResponse
    {
        // Vérifie que l'événement appartient à l'utilisateur connecté (sécurité)
        if ($event->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à voir cet événement.',
            ], 403); // Code 403 = Forbidden (accès interdit)
        }

        // Charge les invités de l'événement
        $event->load('guests');

        // Retourne les détails de l'événement
        return response()->json([
            'message' => 'Détail de l\'événement récupéré avec succès.',
            'data' => $event,
        ], 200);
    }

    /**
     * Supprimer un événement.
     *
     * @OA\Delete(
     *     path="/api/events/{id}",
     *     tags={"Événements"},
     *     summary="Supprimer un événement",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Événement supprimé"),
     *     @OA\Response(response=403, description="Accès non autorisé"),
     *     @OA\Response(response=404, description="Événement non trouvé")
     * )
     *
     * @param Event $event L'événement à supprimer
     * @return JsonResponse
     */
    public function destroy(Event $event): JsonResponse
    {
        // Vérifie que l'événement appartient à l'utilisateur connecté
        if ($event->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à supprimer cet événement.',
            ], 403);
        }

        // Supprime l'événement (et ses invités grâce à onDelete('cascade'))
        $event->delete();

        // Retourne un message de confirmation
        return response()->json([
            'message' => 'Événement supprimé avec succès.',
        ], 200);
    }
}

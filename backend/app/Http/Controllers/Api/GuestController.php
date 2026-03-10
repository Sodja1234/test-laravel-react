<?php

// Espace de noms pour les contrôleurs API
namespace App\Http\Controllers\Api;

// Importation des classes nécessaires
use App\Http\Controllers\Controller; // Contrôleur de base
use App\Imports\GuestImport; // Classe d'importation Excel
use App\Jobs\SendInvitationJob; // Job d'envoi des invitations
use App\Models\Event; // Modèle Event
use Illuminate\Http\JsonResponse; // Réponse JSON
use Illuminate\Http\Request; // Requête HTTP
use Illuminate\Support\Facades\Validator; // Validation
use Maatwebsite\Excel\Facades\Excel; // Facade pour l'import/export Excel

/**
 * @OA\Tag(
 *     name="Invités",
 *     description="Endpoints pour l'importation des invités et l'envoi des invitations"
 * )
 */
// Contrôleur gérant l'importation des invités et l'envoi des invitations
class GuestController extends Controller
{
    /**
     * Importer des invités depuis un fichier Excel et envoyer les invitations.
     *
     * @OA\Post(
     *     path="/api/events/{eventId}/guests/import",
     *     tags={"Invités"},
     *     summary="Importer un fichier Excel d'invités pour un événement",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="eventId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="file", type="string", format="binary", description="Fichier Excel (.xlsx, .xls, .csv)")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=200, description="Invités importés et invitations envoyées"),
     *     @OA\Response(response=403, description="Accès non autorisé"),
     *     @OA\Response(response=422, description="Erreurs de validation")
     * )
     *
     * @param Request $request La requête contenant le fichier Excel
     * @param int $eventId L'identifiant de l'événement
     * @return JsonResponse
     */
    public function import(Request $request, int $eventId): JsonResponse
    {
        // Validation du fichier uploadé
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120', // Fichier obligatoire, formats autorisés, max 5 Mo
        ]);

        // Si la validation échoue, retourne les erreurs
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Les données fournies sont invalides.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Recherche l'événement en base de données ou retourne une erreur 404
        $event = Event::findOrFail($eventId);

        // Vérifie que l'événement appartient à l'utilisateur connecté (sécurité)
        if ($event->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à importer des invités pour cet événement.',
            ], 403); // Code 403 = Forbidden
        }

        try {
            // Lance l'importation du fichier Excel
            // Excel::import() lit le fichier et appelle GuestImport::model() pour chaque ligne
            Excel::import(new GuestImport($event->id), $request->file('file'));

            // Récupère les invités dont l'invitation n'a pas encore été envoyée
            $guests = $event->guests()->where('invitation_sent', false)->get();

            // Dispatch un job pour chaque invité afin d'envoyer l'invitation par email
            foreach ($guests as $guest) {
                // SendInvitationJob sera exécuté en arrière-plan (queue)
                SendInvitationJob::dispatch($guest, $event);
            }

            // Retourne une réponse de succès avec le nombre d'invités importés
            return response()->json([
                'message' => 'Invités importés avec succès. Les invitations sont en cours d\'envoi.',
                'data' => [
                    'guests_count' => $guests->count(), // Nombre d'invités importés
                    'event' => $event->load('guests'),  // L'événement avec ses invités
                ],
            ], 200);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            // Gestion des erreurs de validation du fichier Excel
            // Les erreurs contiennent les lignes et les champs qui ont échoué
            return response()->json([
                'message' => 'Le fichier contient des erreurs de validation.',
                'errors' => $e->failures(), // Détails des lignes en erreur
            ], 422);

        } catch (\Exception $e) {
            // Gestion des erreurs générales (fichier corrompu, format invalide, etc.)
            return response()->json([
                'message' => 'Une erreur est survenue lors de l\'importation.',
                'error' => $e->getMessage(), // Message d'erreur détaillé
            ], 500); // Code 500 = Internal Server Error
        }
    }

    /**
     * Lister les invités d'un événement.
     *
     * @OA\Get(
     *     path="/api/events/{eventId}/guests",
     *     tags={"Invités"},
     *     summary="Récupérer la liste des invités d'un événement",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="eventId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Liste des invités"),
     *     @OA\Response(response=403, description="Accès non autorisé")
     * )
     *
     * @param int $eventId L'identifiant de l'événement
     * @return JsonResponse
     */
    public function index(int $eventId): JsonResponse
    {
        // Recherche l'événement en base de données
        $event = Event::findOrFail($eventId);

        // Vérifie que l'événement appartient à l'utilisateur connecté
        if ($event->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à voir les invités de cet événement.',
            ], 403);
        }

        // Récupère tous les invités de l'événement avec pagination
        $guests = $event->guests()->paginate(20);

        // Retourne la liste des invités
        return response()->json([
            'message' => 'Liste des invités récupérée avec succès.',
            'data' => $guests,
        ], 200);
    }
}

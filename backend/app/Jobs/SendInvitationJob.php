<?php

// Espace de noms pour les Jobs (tâches en arrière-plan)
namespace App\Jobs;

// Importation des classes nécessaires
use App\Mail\InvitationMail; // Le Mailable d'invitation
use App\Models\Event; // Modèle Event
use App\Models\Guest; // Modèle Guest
use Illuminate\Bus\Queueable; // Trait pour la gestion de la file d'attente
use Illuminate\Contracts\Queue\ShouldQueue; // Interface indiquant que le job doit être mis en file d'attente
use Illuminate\Foundation\Bus\Dispatchable; // Trait pour dispatcher le job
use Illuminate\Queue\InteractsWithQueue; // Trait pour interagir avec la file d'attente
use Illuminate\Queue\SerializesModels; // Trait pour sérialiser les modèles Eloquent
use Illuminate\Support\Facades\Log; // Facade pour les logs
use Illuminate\Support\Facades\Mail; // Facade pour l'envoi de mails

// Job pour envoyer une invitation par email à un invité
// ShouldQueue indique que ce job sera exécuté en arrière-plan via la queue
class SendInvitationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Nombre maximum de tentatives en cas d'échec
    public int $tries = 3;

    // Délai d'attente maximum pour l'exécution du job (en secondes)
    public int $timeout = 30;

    // Délai avant une nouvelle tentative en cas d'échec (en secondes)
    public int $backoff = 60;

    /**
     * Constructeur : reçoit l'invité et l'événement.
     *
     * @param Guest $guest L'invité destinataire de l'invitation
     * @param Event $event L'événement concerné
     */
    public function __construct(
        public Guest $guest, // L'invité à qui envoyer l'email
        public Event $event  // L'événement pour lequel l'invitation est envoyée
    ) {
        // Les traits Queueable et SerializesModels gèrent
        // la sérialisation des modèles Eloquent automatiquement
    }

    /**
     * Exécute le job : envoie l'email d'invitation.
     * Cette méthode est appelée automatiquement par le worker de queue.
     */
    public function handle(): void
    {
        // Envoie l'email d'invitation à l'adresse email de l'invité
        Mail::to($this->guest->email)->send(
            new InvitationMail($this->guest, $this->event)
        );

        // Met à jour le statut d'envoi de l'invitation en base de données
        $this->guest->update([
            'invitation_sent' => true, // Marque l'invitation comme envoyée
        ]);

        // Enregistre un log de succès pour le suivi
        Log::info("Invitation envoyée à {$this->guest->email} pour l'événement {$this->event->title}");
    }

    /**
     * Gère l'échec définitif du job (après toutes les tentatives).
     *
     * @param \Throwable $exception L'exception qui a causé l'échec
     */
    public function failed(\Throwable $exception): void
    {
        // Enregistre un log d'erreur pour le diagnostic
        Log::error(
            "Échec de l'envoi de l'invitation à {$this->guest->email} : {$exception->getMessage()}"
        );
    }
}

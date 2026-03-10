<?php

// Espace de noms pour les Mailables
namespace App\Mail;

// Importation des classes nécessaires
use App\Models\Event; // Modèle Event pour accéder aux données de l'événement
use App\Models\Guest; // Modèle Guest pour accéder aux données de l'invité
use Illuminate\Bus\Queueable; // Trait pour mettre le mail dans la file d'attente
use Illuminate\Mail\Mailable; // Classe de base pour les emails
use Illuminate\Mail\Mailables\Content; // Classe pour définir le contenu du mail
use Illuminate\Mail\Mailables\Envelope; // Classe pour définir l'enveloppe du mail (sujet, etc.)
use Illuminate\Queue\SerializesModels; // Trait pour sérialiser les modèles Eloquent

// Classe représentant l'email d'invitation envoyé aux invités
class InvitationMail extends Mailable
{
    // Queueable : permet de mettre l'email en file d'attente pour un envoi asynchrone
    // SerializesModels : permet de passer des modèles Eloquent au job sans erreur de sérialisation
    use Queueable, SerializesModels;

    /**
     * Constructeur : reçoit les données nécessaires à l'email.
     *
     * @param Guest $guest L'invité destinataire
     * @param Event $event L'événement concerné
     */
    public function __construct(
        public Guest $guest, // L'invité (accessible dans le template Blade via $guest)
        public Event $event  // L'événement (accessible dans le template Blade via $event)
    ) {
        // Les propriétés publiques du Mailable sont automatiquement
        // disponibles dans le template Blade
    }

    /**
     * Définit l'enveloppe du mail (sujet, expéditeur, etc.).
     *
     * @return Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // Le sujet du mail contient le titre de l'événement
            subject: "Invitation : {$this->event->title}",
        );
    }

    /**
     * Définit le contenu du mail (template Blade à utiliser).
     *
     * @return Content
     */
    public function content(): Content
    {
        return new Content(
            // Chemin vers le template Blade (resources/views/emails/invitation.blade.php)
            view: 'emails.invitation',
        );
    }
}

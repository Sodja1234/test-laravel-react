<?php

// Espace de noms pour les classes d'importation
namespace App\Imports;

// Importation des classes nécessaires
use App\Models\Guest; // Modèle Guest pour créer les invités en base
use Maatwebsite\Excel\Concerns\ToModel; // Interface pour transformer chaque ligne en modèle
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Interface pour utiliser la première ligne comme en-têtes
use Maatwebsite\Excel\Concerns\WithValidation; // Interface pour valider chaque ligne du fichier

// Classe d'importation des invités depuis un fichier Excel
// Chaque ligne du fichier sera transformée en un enregistrement Guest dans la base
class GuestImport implements ToModel, WithHeadingRow, WithValidation
{
    // L'identifiant de l'événement auquel les invités seront associés
    private int $eventId;

    /**
     * Constructeur : reçoit l'ID de l'événement.
     *
     * @param int $eventId L'identifiant de l'événement
     */
    public function __construct(int $eventId)
    {
        // Stocke l'ID de l'événement pour l'utiliser dans model()
        $this->eventId = $eventId;
    }

    /**
     * Transforme chaque ligne du fichier Excel en un modèle Guest.
     * Cette méthode est appelée automatiquement pour chaque ligne du fichier.
     *
     * @param array $row Les données d'une ligne (avec les en-têtes comme clés)
     * @return Guest|null Le modèle Guest créé, ou null si la ligne est ignorée
     */
    public function model(array $row): ?Guest
    {
        // Crée un nouvel objet Guest avec les données de la ligne Excel
        return new Guest([
            'event_id' => $this->eventId,   // L'événement auquel l'invité est associé
            'name' => $row['nom'],           // Le nom de l'invité (colonne "Nom" du fichier)
            'email' => $row['email'],        // L'email de l'invité (colonne "Email" du fichier)
            'invitation_sent' => false,      // L'invitation n'a pas encore été envoyée
        ]);
    }

    /**
     * Règles de validation pour chaque ligne du fichier.
     * Chaque ligne sera validée avant d'être insérée en base.
     *
     * @return array Les règles de validation
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',   // Le nom est obligatoire
            'email' => 'required|email|max:255',   // L'email est obligatoire et doit être valide
        ];
    }

    /**
     * Messages d'erreur personnalisés pour la validation.
     *
     * @return array Les messages d'erreur
     */
    public function customValidationMessages(): array
    {
        return [
            'nom.required' => 'Le nom de l\'invité est obligatoire à la ligne :attribute.',
            'email.required' => 'L\'email de l\'invité est obligatoire à la ligne :attribute.',
            'email.email' => 'L\'email de l\'invité doit être valide à la ligne :attribute.',
        ];
    }
}

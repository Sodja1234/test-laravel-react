<?php

// Espace de noms du modèle Guest
namespace App\Models;

// Importation des classes nécessaires
use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour les factories
use Illuminate\Database\Eloquent\Model; // Classe de base Eloquent
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Type de relation

// Le modèle Guest représente un invité à un événement
class Guest extends Model
{
    // Utilisation du trait HasFactory pour les tests
    use HasFactory;

    // Les attributs qui peuvent être remplis massivement
    protected $fillable = [
        'event_id',        // L'identifiant de l'événement associé
        'name',            // Le nom de l'invité
        'email',           // L'adresse email de l'invité
        'invitation_sent', // Statut d'envoi de l'invitation (true/false)
    ];

    // Les attributs castés automatiquement
    protected $casts = [
        'invitation_sent' => 'boolean', // Cast en booléen (true/false au lieu de 1/0)
    ];

    /**
     * Relation : un invité appartient à un événement.
     * Relation inverse de Event::guests().
     *
     * @return BelongsTo
     */
    public function event(): BelongsTo
    {
        // Définit la relation "cet invité appartient à un événement"
        return $this->belongsTo(Event::class);
    }
}

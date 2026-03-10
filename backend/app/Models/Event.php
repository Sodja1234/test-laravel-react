<?php

// Espace de noms du modèle Event
namespace App\Models;

// Importation des classes nécessaires
use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour les factories de test
use Illuminate\Database\Eloquent\Model; // Classe de base Eloquent
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Type de relation "appartient à"
use Illuminate\Database\Eloquent\Relations\HasMany; // Type de relation "a plusieurs"

// Le modèle Event représente un événement créé par un utilisateur
class Event extends Model
{
    // Utilisation du trait HasFactory pour les tests et le seeding
    use HasFactory;

    // Les attributs qui peuvent être remplis massivement via create() ou update()
    protected $fillable = [
        'user_id',     // L'identifiant de l'utilisateur créateur
        'title',       // Le titre de l'événement
        'description', // La description détaillée de l'événement
        'location',    // Le lieu de l'événement
        'date',        // La date de l'événement
        'time',        // L'heure de l'événement
    ];

    // Les attributs qui doivent être castés vers un type spécifique
    protected $casts = [
        'date' => 'date',  // Cast automatique en objet Carbon (manipulation de dates)
        'time' => 'string', // L'heure reste une chaîne de caractères
    ];

    /**
     * Relation : un événement appartient à un utilisateur.
     * C'est la relation inverse de User::events().
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        // Définit la relation "cet événement appartient à un utilisateur"
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : un événement a plusieurs invités.
     * Relation one-to-many : Event hasMany Guest.
     *
     * @return HasMany
     */
    public function guests(): HasMany
    {
        // Définit la relation "cet événement a plusieurs invités"
        return $this->hasMany(Guest::class);
    }
}

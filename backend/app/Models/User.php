<?php

// Espace de noms du modèle User
namespace App\Models;

// Importation des classes nécessaires
use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour utiliser les factories
use Illuminate\Foundation\Auth\User as Authenticatable; // Classe de base pour les modèles authentifiables
use Illuminate\Notifications\Notifiable; // Trait pour les notifications
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject; // Interface JWT à implémenter

// Le modèle User représente un utilisateur de l'application
// Il implémente JWTSubject pour être compatible avec l'authentification JWT
class User extends Authenticatable implements JWTSubject
{
    // Utilisation des traits HasFactory et Notifiable
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ============================================================
    // Méthodes requises par l'interface JWTSubject
    // ============================================================

    /**
     * Retourne l'identifiant unique qui sera stocké dans le payload du token JWT.
     * Ici, c'est l'ID de l'utilisateur en base de données.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        // Retourne la clé primaire de l'utilisateur (id)
        return $this->getKey();
    }

    /**
     * Retourne un tableau de claims personnalisés à ajouter au token JWT.
     * Les claims sont des données supplémentaires incluses dans le token.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        // Pas de claims personnalisés pour le moment
        return [];
    }

    // ============================================================
    // Relations Eloquent
    // ============================================================

    /**
     * Un utilisateur peut créer plusieurs événements.
     * Relation one-to-many : User hasMany Event.
     */
    public function events()
    {
        // Définit la relation "un utilisateur a plusieurs événements"
        return $this->hasMany(Event::class);
    }
}

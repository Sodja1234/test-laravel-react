<?php

// Importation des classes nécessaires pour les migrations
use Illuminate\Database\Migrations\Migration; // Classe de base pour les migrations
use Illuminate\Database\Schema\Blueprint; // Constructeur de schéma de table
use Illuminate\Support\Facades\Schema; // Facade pour manipuler le schéma de la base

// Migration anonyme pour créer la table des événements
return new class extends Migration
{
    /**
     * Exécute la migration (création de la table).
     * Cette méthode est appelée par `php artisan migrate`.
     */
    public function up(): void
    {
        // Création de la table "events" avec ses colonnes
        Schema::create('events', function (Blueprint $table) {
            $table->id();                                    // Clé primaire auto-incrémentée (bigint)
            $table->foreignId('user_id')                     // Clé étrangère vers la table users
                  ->constrained()                            // Ajoute la contrainte de clé étrangère
                  ->onDelete('cascade');                     // Supprime les événements si l'utilisateur est supprimé
            $table->string('title');                          // Titre de l'événement (varchar 255)
            $table->text('description')->nullable();          // Description détaillée (texte long, optionnel)
            $table->string('location');                       // Lieu de l'événement (varchar 255)
            $table->date('date');                             // Date de l'événement (format YYYY-MM-DD)
            $table->time('time');                             // Heure de l'événement (format HH:MM:SS)
            $table->timestamps();                            // Colonnes created_at et updated_at automatiques
        });
    }

    /**
     * Annule la migration (suppression de la table).
     * Cette méthode est appelée par `php artisan migrate:rollback`.
     */
    public function down(): void
    {
        // Supprime la table "events" si elle existe
        Schema::dropIfExists('events');
    }
};

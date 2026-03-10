<?php

// Importation des classes nécessaires pour les migrations
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration pour créer la table des invités
return new class extends Migration
{
    /**
     * Exécute la migration (création de la table guests).
     */
    public function up(): void
    {
        // Création de la table "guests" pour stocker les invités de chaque événement
        Schema::create('guests', function (Blueprint $table) {
            $table->id();                                    // Clé primaire auto-incrémentée
            $table->foreignId('event_id')                    // Clé étrangère vers la table events
                  ->constrained()                            // Ajoute la contrainte de clé étrangère
                  ->onDelete('cascade');                     // Supprime les invités si l'événement est supprimé
            $table->string('name');                           // Nom de l'invité
            $table->string('email');                          // Email de l'invité (pour l'envoi d'invitation)
            $table->boolean('invitation_sent')               // Indique si l'invitation a été envoyée
                  ->default(false);                          // Par défaut, l'invitation n'est pas encore envoyée
            $table->timestamps();                            // Colonnes created_at et updated_at
        });
    }

    /**
     * Annule la migration (suppression de la table guests).
     */
    public function down(): void
    {
        // Supprime la table "guests" si elle existe
        Schema::dropIfExists('guests');
    }
};

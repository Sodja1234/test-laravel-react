#!/bin/bash

# Script d'installation et configuration du backend Laravel
# Ce script automatise toutes les étapes du guide ETAPES_BACKEND.md

echo "🚀 Démarrage de la configuration du backend Laravel..."

# Étape 1: Vérifier que nous sommes dans le bon dossier
if [ ! -f "artisan" ]; then
    echo "❌ Erreur: Ce script doit être exécuté depuis le dossier backend/"
    exit 1
fi

# Étape 2: Installer les dépendances Composer
echo "📦 Installation des dépendances Composer..."
composer install

# Étape 3: Installer JWT Auth
echo "🔐 Installation de JWT Auth..."
composer require php-open-source-saver/jwt-auth

# Étape 4: Installer Maatwebsite Excel
echo "📊 Installation de Maatwebsite Excel..."
composer require maatwebsite/excel

# Étape 5: Installer Swagger
echo "📚 Installation de Swagger..."
composer require darkaonline/l5-swagger

# Étape 6: Générer la clé d'application
echo "🔑 Génération de la clé d'application..."
php artisan key:generate

# Étape 7: Publier les configurations
echo "⚙️  Publication des configurations..."
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"

# Étape 8: Générer la clé JWT
echo "🔐 Génération de la clé JWT..."
php artisan jwt:secret

# Étape 9: Créer la table de queue
echo "📋 Création de la table de queue..."
php artisan queue:table

# Étape 10: Exécuter les migrations
echo "🗄️  Exécution des migrations..."
php artisan migrate

echo ""
echo "✅ Configuration du backend terminée avec succès!"
echo ""
echo "📝 Prochaines étapes:"
echo "   1. Configurez vos identifiants Mailtrap dans .env (MAIL_USERNAME et MAIL_PASSWORD)"
echo "   2. Lancez le serveur: php artisan serve"
echo "   3. Lancez le worker de queue: php artisan queue:work"
echo ""

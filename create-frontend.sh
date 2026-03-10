#!/bin/bash

# Script de création et configuration du frontend React
# Ce script automatise toutes les étapes du guide ETAPES_FRONTEND.md

echo "🚀 Création du projet React frontend..."

# Étape 1: Créer le projet React avec Vite
npm create vite@latest frontend -- --template react

# Étape 2: Aller dans le dossier frontend
cd frontend

# Étape 3: Installer les dépendances de base
echo "📦 Installation des dépendances de base..."
npm install

# Étape 4: Installer TailwindCSS et ses dépendances
echo "🎨 Installation de TailwindCSS..."
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p

# Étape 5: Installer React Router
echo "🛣️  Installation de React Router..."
npm install react-router-dom

# Étape 6: Installer Axios pour les requêtes HTTP
echo "🌐 Installation d'Axios..."
npm install axios

# Étape 7: Installer Lucide React pour les icônes
echo "✨ Installation de Lucide React..."
npm install lucide-react

# Étape 8: Installer les dépendances de Shadcn UI
echo "🎭 Installation des dépendances Shadcn UI..."
npm install class-variance-authority clsx tailwind-merge

echo ""
echo "✅ Projet frontend créé avec succès!"
echo ""
echo "📝 Prochaines étapes:"
echo "   1. Exécutez le script de configuration des fichiers: ./setup-frontend-files.sh"
echo "   2. Lancez le serveur de développement: cd frontend && npm run dev"
echo ""

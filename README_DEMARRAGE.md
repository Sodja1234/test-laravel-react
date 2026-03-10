# 🚀 Démarrage Rapide du Projet

## Prérequis

Assurez-vous que PHP et Composer sont accessibles dans votre terminal :

```bash
php --version    # Doit afficher PHP 8.2+
composer --version
```

Si ces commandes ne fonctionnent pas, vous devez :
1. Redémarrer votre terminal après l'installation de PHP/Composer
2. Ou ajouter PHP/Composer au PATH de votre système

## Installation Backend

```bash
cd backend
./setup-backend.sh
```

Ce script va :
- Installer toutes les dépendances Composer
- Configurer JWT Auth
- Installer Maatwebsite Excel et Swagger
- Générer les clés de sécurité
- Créer les tables de base de données

## Configuration Mailtrap (optionnel)

1. Créez un compte gratuit sur [mailtrap.io](https://mailtrap.io)
2. Récupérez vos identifiants SMTP
3. Modifiez le fichier `backend/.env` :

```env
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
```

## Lancement Backend

**Terminal 1 - Serveur Laravel :**
```bash
cd backend
php artisan serve
```
→ Backend accessible sur http://localhost:8000

**Terminal 2 - Worker de queue (pour les emails) :**
```bash
cd backend
php artisan queue:work
```

## Installation Frontend

```bash
cd frontend
npm install
npm run dev
```
→ Frontend accessible sur http://localhost:5173

## Documentation API

Une fois le backend lancé, accédez à :
http://localhost:8000/api/documentation

## Structure du Projet

```
Franklin AWS/
├── backend/              # API Laravel
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Models/
│   │   ├── Mail/
│   │   ├── Jobs/
│   │   └── Imports/
│   ├── database/migrations/
│   ├── routes/api.php
│   └── setup-backend.sh
├── frontend/             # Application React
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── services/
│   │   └── contexts/
│   └── package.json
├── ETAPES_BACKEND.md     # Guide détaillé backend
├── ETAPES_FRONTEND.md    # Guide détaillé frontend
└── ETAPES_INTEGRATION.md # Guide d'intégration
```

## Ordre de Test

1. **Inscription** : http://localhost:5173/register
2. **Connexion** : http://localhost:5173/login
3. **Créer un événement** avec titre, lieu, date, heure
4. **Importer des invités** via un fichier Excel (.xlsx, .xls, .csv)
   - Colonnes requises : `Nom` et `Email`
5. **Vérifier les emails** sur Mailtrap
6. **Lister les événements** créés

## En cas de problème

### PHP/Composer non trouvés
Redémarrez votre terminal ou ajoutez-les au PATH.

### Erreur de migration
```bash
cd backend
php artisan migrate:fresh
```

### Erreur CORS
Vérifiez que `backend/config/cors.php` contient :
```php
'allowed_origins' => ['http://localhost:5173'],
```

### Port déjà utilisé
Changez le port du backend :
```bash
php artisan serve --port=8001
```

Puis mettez à jour `frontend/src/services/api.js` :
```js
baseURL: 'http://localhost:8001/api'
```

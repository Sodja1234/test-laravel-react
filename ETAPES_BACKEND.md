# 🛠️ Guide Étape par Étape — Backend Laravel

> Chaque étape = 1 commit (max 4 fichiers). Les commandes d'installation comptent comme une étape.

## 📋 Prérequis

- PHP >= 8.2, Composer >= 2.x, SQLite
- Un client API (Postman/Insomnia)

---

## Étape 1 — Création du projet Laravel

**📍 Où :** Racine de votre dossier de travail  
**💡 Pourquoi :** Laravel est le framework PHP imposé. `composer create-project` télécharge la dernière version stable avec toutes ses dépendances.

```bash
composer create-project laravel/laravel backend
cd backend
git init
git add .
```

**📝 Commit :** `"Initialisation du projet Laravel"`

---

## Étape 2 — Configuration environnement et base de données SQLite

**📍 Où :** `backend/.env`, `backend/.env.example`, `backend/database/database.sqlite`  
**💡 Pourquoi :** SQLite est léger, sans serveur externe. Le `.env` contient toutes les variables d'environnement sensibles.

```bash
touch database/database.sqlite
```

Modifiez `.env` :
```env
APP_NAME="EventManager"
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
# Supprimez DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
MAIL_FROM_ADDRESS="noreply@eventmanager.com"
MAIL_FROM_NAME="Event Manager"
```

Mettez à jour `.env.example` avec les mêmes clés (sans valeurs sensibles), puis :
```bash
php artisan migrate
```

**📝 Commit (3 fichiers):** `"Configuration de l'environnement et de la base de données SQLite"`  
Fichiers : `.env.example`, `database/database.sqlite`, `config/database.php`

---

## Étape 3 — Installation du package JWT Auth

**📍 Où :** Racine `backend/`  
**💡 Pourquoi :** JWT (JSON Web Tokens) est exigé pour l'authentification. Le package `php-open-source-saver/jwt-auth` est le fork maintenu de `tymon/jwt-auth`.

```bash
composer require php-open-source-saver/jwt-auth
```

**📝 Commit (2 fichiers):** `"Installation du package JWT pour l'authentification"`  
Fichiers : `composer.json`, `composer.lock`

---

## Étape 4 — Configuration JWT et adaptation du modèle User

**📍 Où :** `config/auth.php`, `config/jwt.php`, `app/Models/User.php`  
**💡 Pourquoi :**
- `config/jwt.php` : paramètres du token (durée de vie, algorithme).
- `config/auth.php` : on passe du guard `session` au guard `jwt`.
- `User.php` : doit implémenter `JWTSubject` pour fournir l'identifiant du token.

**Commandes préliminaires :**
```bash
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

**`config/auth.php` — Points clés à modifier :**
```php
'defaults' => [
    'guard' => 'api', // Utiliser le guard API par défaut
],
'guards' => [
    'api' => [
        'driver' => 'jwt',      // Driver JWT au lieu de token
        'provider' => 'users',
    ],
],
```

**`app/Models/User.php` — Points clés :**
```php
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    // ... fillable, hidden, casts existants ...

    // Retourne l'ID de l'utilisateur pour le payload JWT
    public function getJWTIdentifier() { return $this->getKey(); }

    // Claims personnalisés (vide pour le moment)
    public function getJWTCustomClaims() { return []; }

    // Relation : un utilisateur a plusieurs événements
    public function events() { return $this->hasMany(Event::class); }
}
```

> **Pédagogie :** `getJWTIdentifier()` retourne la clé primaire encodée dans le token. Quand le frontend envoie le token, le backend peut retrouver l'utilisateur grâce à cet identifiant.

**📝 Commit (3 fichiers):** `"Configuration de JWT et adaptation du modèle User"`  
Fichiers : `config/auth.php`, `config/jwt.php`, `app/Models/User.php`

---

## Étape 5 — Création du contrôleur d'authentification

**📍 Où :** `app/Http/Controllers/Api/AuthController.php`  
**💡 Pourquoi :** Ce contrôleur gère inscription, connexion, déconnexion, rafraîchissement du token et profil. On le place dans `Api/` pour séparer les contrôleurs API des contrôleurs web.

```bash
mkdir -p app/Http/Controllers/Api
```

**Méthodes à implémenter :**

| Méthode | Route | Description |
|---------|-------|-------------|
| `register()` | POST /api/auth/register | Crée un utilisateur, retourne un token JWT |
| `login()` | POST /api/auth/login | Vérifie les identifiants, retourne un token |
| `logout()` | POST /api/auth/logout | Invalide le token actuel |
| `refresh()` | POST /api/auth/refresh | Génère un nouveau token |
| `me()` | GET /api/auth/me | Retourne le profil de l'utilisateur connecté |

**Logique clé de `register()` :**
1. Valider les données (name, email unique, password min 8 + confirmed)
2. Créer l'utilisateur avec `Hash::make()` pour le mot de passe
3. Générer un token via `auth()->login($user)`
4. Retourner user + token (code 201)

**Logique clé de `login()` :**
1. Valider email + password
2. Tenter l'authentification avec `auth()->attempt($credentials)`
3. Si échec → 401 "Email ou mot de passe incorrect"
4. Si succès → retourner user + token (code 200)

**Logique clé de `logout()` :**
1. Appeler `auth()->logout()` pour invalider le token
2. Retourner message de confirmation (code 200)

> **Pédagogie :** `auth()->attempt()` hash le mot de passe fourni et le compare avec celui en base. S'ils correspondent, un token JWT est généré et retourné. Le token contient l'ID de l'utilisateur encodé.

Ajoutez les annotations **Swagger `@OA\Post`, `@OA\Get`** sur chaque méthode pour la documentation.

**Commentez chaque ligne en français**, de manière détaillée.

**📝 Commit (1 fichier):** `"Création du contrôleur d'authentification avec JWT"`

---

## Étape 6 — Définition des routes d'authentification

**📍 Où :** `routes/api.php`  
**💡 Pourquoi :** Les routes sont le point d'entrée de l'API. On les regroupe sous `/api/auth/`. Les routes `logout`, `refresh`, `me` sont protégées par `auth:api` (vérifie le token JWT).

```php
Route::prefix('auth')->group(function () {
    // Routes publiques
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Routes protégées (token JWT obligatoire)
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});
```

**Vérification :** `php artisan route:list --path=api/auth`

**📝 Commit (1 fichier):** `"Définition des routes API d'authentification"`

---

## Étape 7 — Création du modèle Event et de sa migration

**📍 Où :** `app/Models/Event.php`, `database/migrations/xxxx_create_events_table.php`  
**💡 Pourquoi :** Un **modèle** Eloquent représente une table. Une **migration** versionne la structure de la base. Le modèle Event a une relation `belongsTo(User)` et `hasMany(Guest)`.

```bash
php artisan make:model Event -m
```

**Colonnes de la migration :**
- `id` — clé primaire
- `user_id` — clé étrangère vers users (avec `onDelete('cascade')`)
- `title` — varchar 255
- `description` — text, nullable
- `location` — varchar 255
- `date` — date
- `time` — time
- `timestamps` — created_at, updated_at

**Modèle — `$fillable` :** `user_id, title, description, location, date, time`  
**Modèle — Relations :**
- `user()` → `belongsTo(User::class)` (l'événement appartient à un utilisateur)
- `guests()` → `hasMany(Guest::class)` (un événement a plusieurs invités)

```bash
php artisan migrate
```

> **Pédagogie :** `foreignId('user_id')->constrained()->onDelete('cascade')` crée une contrainte : si un utilisateur est supprimé, tous ses événements le sont aussi.

**📝 Commit (2 fichiers):** `"Création du modèle Event et de sa migration"`

---

## Étape 8 — Création du modèle Guest et de sa migration

**📍 Où :** `app/Models/Guest.php`, `database/migrations/xxxx_create_guests_table.php`  
**💡 Pourquoi :** Chaque événement peut avoir plusieurs invités importés par Excel. On stocke nom, email et statut d'envoi de l'invitation.

```bash
php artisan make:model Guest -m
```

**Colonnes de la migration :**
- `id`, `event_id` (FK → events, cascade), `name`, `email`
- `invitation_sent` — boolean, default false
- `timestamps`

**Modèle — `$fillable` :** `event_id, name, email, invitation_sent`  
**Modèle — Relation :** `event()` → `belongsTo(Event::class)`

```bash
php artisan migrate
```

**📝 Commit (2 fichiers):** `"Création du modèle Guest et de sa migration"`

---

## Étape 9 — Création des Form Requests de validation

**📍 Où :** `app/Http/Requests/` (4 fichiers)  
**💡 Pourquoi :** Les Form Requests séparent la validation du contrôleur (Clean Code). Chaque Request définit ses règles, messages d'erreur en français, et retourne du JSON en cas d'échec (au lieu de rediriger).

```bash
php artisan make:request RegisterRequest
php artisan make:request LoginRequest
php artisan make:request StoreEventRequest
php artisan make:request ImportGuestRequest
```

**Règles par Request :**

| Request | Règles |
|---------|--------|
| `RegisterRequest` | name: required\|string\|max:255, email: required\|email\|unique:users, password: required\|min:8\|confirmed |
| `LoginRequest` | email: required\|email, password: required\|min:8 |
| `StoreEventRequest` | title: required\|max:255, description: nullable\|max:5000, location: required\|max:255, date: required\|date\|after_or_equal:today, time: required\|date_format:H:i |
| `ImportGuestRequest` | file: required\|file\|mimes:xlsx,xls,csv\|max:5120 |

**Important — Surcharger `failedValidation()` :**
```php
protected function failedValidation(Validator $validator)
{
    throw new HttpResponseException(response()->json([
        'message' => 'Les données fournies sont invalides.',
        'errors' => $validator->errors(),
    ], 422));
}
```

> **Pédagogie :** Par défaut, Laravel redirige en cas d'erreur de validation. Pour une API, on veut du JSON. La méthode `failedValidation()` intercepte l'échec et lance une exception HTTP JSON.

**📝 Commit (4 fichiers):** `"Création des Form Requests de validation"`

---

## Étape 10 — Création du contrôleur EventController

**📍 Où :** `app/Http/Controllers/Api/EventController.php`  
**💡 Pourquoi :** Gère les opérations CRUD sur les événements. Utilise `StoreEventRequest` pour la validation et vérifie toujours que l'événement appartient à l'utilisateur connecté.

**Méthodes :**

| Méthode | Route | Description |
|---------|-------|-------------|
| `index()` | GET /api/events | Liste paginée des événements (with guests, orderBy date desc) |
| `store()` | POST /api/events | Crée un événement via `auth()->user()->events()->create()` |
| `show(Event $event)` | GET /api/events/{id} | Détail d'un événement (vérif appartenance) |
| `destroy(Event $event)` | DELETE /api/events/{id} | Supprime un événement (vérif appartenance) |

**Points de sécurité :**
- Toujours vérifier `$event->user_id !== auth()->id()` → 403 Forbidden
- Utiliser `$request->validated()` pour ne récupérer que les données validées
- Utiliser `with('guests')` pour l'eager loading (évite le problème N+1)
- Paginer les résultats avec `->paginate(10)`

Ajoutez les annotations Swagger sur chaque méthode.

**📝 Commit (1 fichier):** `"Création du contrôleur de gestion des événements"`

---

*Suite dans la Partie 2 (étapes 11-21) → voir ci-dessous*

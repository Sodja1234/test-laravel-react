# 🛠️ Guide Backend — Partie 2 (Étapes 11 à 21)

> Suite du guide backend. Chaque étape = 1 commit (max 4 fichiers).

---

## Étape 11 — Installation du package Maatwebsite Excel

**📍 Où :** Racine `backend/`  
**💡 Pourquoi :** Le test exige l'import d'un fichier Excel d'invités. `maatwebsite/excel` est le standard Laravel pour lire/écrire des fichiers Excel et CSV. Il est basé sur PhpSpreadsheet.

```bash
composer require maatwebsite/excel
```

> Si erreur `ext-gd` ou `ext-zip` : installez ces extensions PHP (`brew install php-gd php-zip` sur macOS).

**📝 Commit (2 fichiers) :** `"Installation du package Maatwebsite Excel pour l'import"`  
Fichiers : `composer.json`, `composer.lock`

---

## Étape 12 — Création de l'import Excel et du contrôleur Guest

**📍 Où :** `app/Imports/GuestImport.php`, `app/Http/Controllers/Api/GuestController.php`  
**💡 Pourquoi :**
- `GuestImport` : Définit comment chaque ligne Excel devient un enregistrement `Guest` en base.
- `GuestController` : Reçoit le fichier, lance l'import, déclenche l'envoi des invitations.

```bash
mkdir -p app/Imports
```

### GuestImport.php — Points clés

Implémente 3 interfaces :
- **`ToModel`** : Chaque ligne du fichier est transformée en un objet `Guest`
- **`WithHeadingRow`** : La 1ère ligne contient les en-têtes → accès via `$row['nom']` au lieu de `$row[0]`
- **`WithValidation`** : Chaque ligne est validée (nom requis, email valide)

```php
public function model(array $row): ?Guest
{
    return new Guest([
        'event_id' => $this->eventId,
        'name' => $row['nom'],       // Colonne "Nom" du fichier Excel
        'email' => $row['email'],    // Colonne "Email" du fichier Excel
        'invitation_sent' => false,
    ]);
}
```

Le constructeur reçoit l'`eventId` pour associer les invités au bon événement.

### GuestController.php — Points clés

**Méthode `import()` :**
1. Cherche l'événement (`findOrFail`) → 404 si inexistant
2. Vérifie l'appartenance (`user_id !== auth()->id()`) → 403 si non autorisé
3. Lance l'import via `Excel::import(new GuestImport($event->id), $request->file('file'))`
4. Récupère les invités non encore invités
5. Dispatch un `SendInvitationJob` pour chaque invité
6. Retourne le nombre d'invités importés

**Méthode `index()` :**
- Liste paginée des invités d'un événement (avec vérification d'appartenance)

**Gestion d'erreurs :**
- `catch (ValidationException $e)` → erreurs de validation du fichier (lignes invalides)
- `catch (Exception $e)` → erreurs générales (fichier corrompu, format invalide)

> **Pédagogie :** `Excel::import()` lit le fichier ligne par ligne, valide chaque ligne, puis insère en base. Si une ligne échoue la validation, une `ValidationException` est levée avec les détails (numéro de ligne, champ, message).

**📝 Commit (2 fichiers) :** `"Création de l'import Excel et du contrôleur des invités"`

---

## Étape 13 — Création du Mailable et du template d'invitation

**📍 Où :** `app/Mail/InvitationMail.php`, `resources/views/emails/invitation.blade.php`  
**💡 Pourquoi :** Un **Mailable** est une classe Laravel représentant un email (sujet, destinataire, contenu). Le **template Blade** est le HTML de l'email. On sépare logique et présentation.

```bash
php artisan make:mail InvitationMail
mkdir -p resources/views/emails
```

### InvitationMail.php

```php
public function __construct(
    public Guest $guest,  // Automatiquement disponible dans Blade via $guest
    public Event $event   // Automatiquement disponible dans Blade via $event
) {}

public function envelope(): Envelope
{
    return new Envelope(subject: "Invitation : {$this->event->title}");
}

public function content(): Content
{
    return new Content(view: 'emails.invitation');
}
```

### invitation.blade.php

Template HTML stylisé avec :
- Salutation : `Cher(e) {{ $guest->name }}`
- Bloc événement : titre, description, lieu, date (formatée `d/m/Y`), heure
- Message de clôture : "Nous espérons vous y voir !"
- Styles **inline** (les clients mail ne supportent pas bien le CSS externe)

> **Pédagogie :** Les propriétés `public` du Mailable sont automatiquement injectées dans le template Blade. `{{ }}` échappe le HTML pour prévenir les attaques XSS.

**📝 Commit (2 fichiers) :** `"Création du Mailable et du template d'invitation par email"`

---

## Étape 14 — Création du Job d'envoi des invitations

**📍 Où :** `app/Jobs/SendInvitationJob.php`  
**💡 Pourquoi :** Envoyer des emails est lent (réseau SMTP). Si on importe 100 invités, l'envoi synchrone bloquerait l'utilisateur pendant plusieurs minutes. Les **Jobs** placent les tâches dans une **queue** exécutée en arrière-plan.

### SendInvitationJob.php — Points clés

```php
class SendInvitationJob implements ShouldQueue
{
    public int $tries = 3;    // 3 tentatives en cas d'échec
    public int $timeout = 30; // Max 30s par tentative
    public int $backoff = 60; // 60s entre chaque tentative

    public function __construct(
        public Guest $guest,
        public Event $event
    ) {}

    public function handle(): void
    {
        // Envoie l'email
        Mail::to($this->guest->email)->send(new InvitationMail($this->guest, $this->event));
        // Met à jour le statut
        $this->guest->update(['invitation_sent' => true]);
        // Log de succès
        Log::info("Invitation envoyée à {$this->guest->email}");
    }

    public function failed(\Throwable $exception): void
    {
        // Log d'erreur si toutes les tentatives échouent
        Log::error("Échec envoi à {$this->guest->email} : {$exception->getMessage()}");
    }
}
```

**Configuration queue dans `.env` :**
```env
# Développement (exécution immédiate) :
QUEUE_CONNECTION=sync

# Production (exécution asynchrone) :
QUEUE_CONNECTION=database
# Puis : php artisan queue:table && php artisan migrate && php artisan queue:work
```

> **Pédagogie :** `ShouldQueue` indique à Laravel de mettre le job en file d'attente. Le worker (`php artisan queue:work`) les exécute un par un. Si `QUEUE_CONNECTION=sync`, les jobs s'exécutent immédiatement (pratique en dev).

**📝 Commit (1 fichier) :** `"Création du Job d'envoi des invitations par email"`

---

## Étape 15 — Mise à jour des routes (événements + invités)

**📍 Où :** `routes/api.php`  
**💡 Pourquoi :** On ajoute les routes CRUD événements et les routes invités. Toutes protégées par `auth:api`.

```php
// Routes protégées par JWT
Route::middleware('auth:api')->group(function () {

    // CRUD événements : GET /api/events, POST, GET /{id}, DELETE /{id}
    Route::apiResource('events', EventController::class)
        ->only(['index', 'store', 'show', 'destroy']);

    // Invités : imbriqués sous événements
    Route::prefix('events/{eventId}/guests')->group(function () {
        Route::get('/', [GuestController::class, 'index']);        // Liste
        Route::post('/import', [GuestController::class, 'import']); // Import Excel
    });
});
```

> **Pédagogie :** `apiResource()` génère automatiquement les routes REST. `->only()` limite aux actions nécessaires. Les routes invités sont **imbriquées** car un invité est toujours lié à un événement.

**Vérification :** `php artisan route:list`

**📝 Commit (1 fichier) :** `"Ajout des routes API pour les événements et les invités"`

---

## Étape 16 — Installation du package Swagger

**📍 Où :** Racine `backend/`  
**💡 Pourquoi :** Swagger (OpenAPI) génère une documentation interactive de l'API. Les développeurs frontend peuvent la consulter pour comprendre les endpoints, les paramètres et les réponses.

```bash
composer require darkaonline/l5-swagger
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"
```

**📝 Commit (2 fichiers) :** `"Installation du package Swagger pour la documentation API"`  
Fichiers : `composer.json`, `composer.lock`

---

## Étape 17 — Configuration Swagger et annotations de base

**📍 Où :** `config/l5-swagger.php`, `app/Http/Controllers/Controller.php`  
**💡 Pourquoi :** On configure Swagger et on ajoute les annotations OpenAPI de base sur le contrôleur parent.

### Controller.php — Annotations globales

```php
/**
 * @OA\Info(
 *     title="Event Manager API",
 *     version="1.0.0",
 *     description="API de gestion d'événements et d'invitations"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
abstract class Controller {}
```

### config/l5-swagger.php — Points clés
- `'generate_always' => true` en développement (régénère la doc à chaque requête)
- Ajuster le `'api'` path si nécessaire

**Génération :** `php artisan l5-swagger:generate`  
**Accès :** `http://localhost:8000/api/documentation`

> **Pédagogie :** Les annotations `@OA\...` dans les contrôleurs sont lues par Swagger pour générer la documentation. `@OA\SecurityScheme` définit le schéma d'authentification Bearer JWT.

**📝 Commit (2 fichiers) :** `"Configuration de Swagger et annotations de base"`

---

## Étape 18 — Configuration CORS et rate limiting

**📍 Où :** `config/cors.php`, `bootstrap/app.php`  
**💡 Pourquoi :**
- **CORS** : Le frontend React (port 5173) doit pouvoir appeler le backend (port 8000). Sans CORS, le navigateur bloque les requêtes cross-origin.
- **Rate Limiting** : Limite le nombre de requêtes par minute pour prévenir les abus (DDoS, brute force).

### config/cors.php

```php
return [
    'paths' => ['api/*'],                    // Applique CORS uniquement aux routes API
    'allowed_methods' => ['*'],              // Autorise toutes les méthodes HTTP
    'allowed_origins' => ['http://localhost:5173'], // URL du frontend React
    'allowed_headers' => ['*'],              // Autorise tous les en-têtes
    'supports_credentials' => true,          // Autorise les cookies/credentials
];
```

### bootstrap/app.php — Rate limiting

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->throttleApi('60,1'); // 60 requêtes par minute pour les routes API
})
```

> **Pédagogie :** CORS (Cross-Origin Resource Sharing) est un mécanisme de sécurité du navigateur. Par défaut, un site ne peut pas faire de requêtes vers un autre domaine/port. CORS autorise explicitement certains domaines.

**📝 Commit (2 fichiers) :** `"Configuration CORS et rate limiting pour la sécurité"`

---

## Étape 19 — Tests d'authentification

**📍 Où :** `tests/Feature/AuthTest.php`  
**💡 Pourquoi :** Les tests garantissent que l'inscription, la connexion, la déconnexion et le profil fonctionnent correctement. On utilise les tests Feature de Laravel qui simulent de vraies requêtes HTTP.

```bash
php artisan make:test AuthTest
```

**Tests à écrire :**

```php
class AuthTest extends TestCase
{
    use RefreshDatabase; // Réinitialise la BDD entre chaque test

    // Test : un utilisateur peut s'inscrire avec des données valides
    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertStatus(201)
                 ->assertJsonStructure(['user', 'authorization' => ['token', 'type']]);
        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    // Test : l'inscription échoue avec un email déjà utilisé
    public function test_register_fails_with_duplicate_email(): void { ... }

    // Test : un utilisateur peut se connecter
    public function test_user_can_login(): void { ... }

    // Test : la connexion échoue avec de mauvais identifiants
    public function test_login_fails_with_wrong_credentials(): void { ... }

    // Test : un utilisateur authentifié peut se déconnecter
    public function test_user_can_logout(): void { ... }

    // Test : un utilisateur peut voir son profil
    public function test_user_can_get_profile(): void { ... }

    // Test : les routes protégées retournent 401 sans token
    public function test_protected_routes_require_auth(): void { ... }
}
```

> **Pédagogie :** `RefreshDatabase` recrée la BDD avant chaque test → tests isolés. `postJson()` simule une requête POST avec du JSON. `assertStatus(201)` vérifie le code HTTP. `assertDatabaseHas()` vérifie qu'un enregistrement existe en base.

**Exécution :** `php artisan test --filter=AuthTest`

**📝 Commit (1 fichier) :** `"Tests unitaires pour l'authentification JWT"`

---

## Étape 20 — Tests de gestion des événements

**📍 Où :** `tests/Feature/EventTest.php`  
**💡 Pourquoi :** Valide le CRUD événements et la sécurité (un utilisateur ne peut pas accéder aux événements d'un autre).

```bash
php artisan make:test EventTest
```

**Tests à écrire :**

```php
class EventTest extends TestCase
{
    use RefreshDatabase;

    // Méthode helper : crée un utilisateur et retourne le token JWT
    private function authenticateUser(): array { ... }

    // Test : un utilisateur peut créer un événement
    public function test_user_can_create_event(): void { ... }

    // Test : la création échoue sans données requises
    public function test_create_event_fails_without_required_fields(): void { ... }

    // Test : un utilisateur peut lister ses événements
    public function test_user_can_list_events(): void { ... }

    // Test : un utilisateur peut voir le détail d'un événement
    public function test_user_can_show_event(): void { ... }

    // Test : un utilisateur NE PEUT PAS voir l'événement d'un autre
    public function test_user_cannot_show_others_event(): void { ... }

    // Test : un utilisateur peut supprimer son événement
    public function test_user_can_delete_event(): void { ... }

    // Test : un utilisateur NE PEUT PAS supprimer l'événement d'un autre
    public function test_user_cannot_delete_others_event(): void { ... }
}
```

**Helper d'authentification :**
```php
private function authenticateUser(): array
{
    $user = User::factory()->create();
    $token = auth()->login($user);
    return ['user' => $user, 'token' => $token];
}
```

Puis dans chaque test :
```php
$this->withHeader('Authorization', "Bearer {$auth['token']}")
     ->postJson('/api/events', $data);
```

**Exécution :** `php artisan test --filter=EventTest`

**📝 Commit (1 fichier) :** `"Tests unitaires pour la gestion des événements"`

---

## Étape 21 — Tests d'import des invités et envoi d'invitations

**📍 Où :** `tests/Feature/GuestTest.php`  
**💡 Pourquoi :** Valide l'import Excel, la validation du fichier, et l'envoi des emails. On utilise `Mail::fake()` pour intercepter les emails sans les envoyer réellement.

```bash
php artisan make:test GuestTest
```

**Tests à écrire :**

```php
class GuestTest extends TestCase
{
    use RefreshDatabase;

    // Test : import d'un fichier Excel valide
    public function test_user_can_import_guests(): void
    {
        Mail::fake(); // Intercepte les emails
        // Crée un fichier Excel temporaire avec Maatwebsite
        $file = UploadedFile::fake()->createWithContent(
            'guests.xlsx',
            // ... contenu Excel
        );
        // POST /api/events/{id}/guests/import avec le fichier
        // Assert 200, assertDatabaseHas guests
        Mail::assertQueued(InvitationMail::class, 2); // Vérifie que 2 emails sont en queue
    }

    // Test : import échoue sans fichier
    public function test_import_fails_without_file(): void { ... }

    // Test : import échoue avec un format invalide
    public function test_import_fails_with_invalid_format(): void { ... }

    // Test : un utilisateur ne peut pas importer pour l'événement d'un autre
    public function test_user_cannot_import_to_others_event(): void { ... }

    // Test : lister les invités d'un événement
    public function test_user_can_list_guests(): void { ... }
}
```

> **Pédagogie :** `Mail::fake()` remplace le système de mail par un fake qui capture les emails sans les envoyer. `Mail::assertQueued()` vérifie que les emails ont bien été mis en file d'attente. C'est essentiel pour les tests : on ne veut pas envoyer de vrais emails !

**Exécution :** `php artisan test --filter=GuestTest`  
**Tous les tests :** `php artisan test`

**📝 Commit (1 fichier) :** `"Tests unitaires pour l'import des invités et l'envoi des invitations"`

---

## 📊 Récapitulatif des commits backend

| # | Commit | Fichiers |
|---|--------|----------|
| 1 | Initialisation du projet Laravel | init |
| 2 | Configuration de l'environnement et de la base de données SQLite | 3 |
| 3 | Installation du package JWT pour l'authentification | 2 |
| 4 | Configuration de JWT et adaptation du modèle User | 3 |
| 5 | Création du contrôleur d'authentification avec JWT | 1 |
| 6 | Définition des routes API d'authentification | 1 |
| 7 | Création du modèle Event et de sa migration | 2 |
| 8 | Création du modèle Guest et de sa migration | 2 |
| 9 | Création des Form Requests de validation | 4 |
| 10 | Création du contrôleur de gestion des événements | 1 |
| 11 | Installation du package Maatwebsite Excel pour l'import | 2 |
| 12 | Création de l'import Excel et du contrôleur des invités | 2 |
| 13 | Création du Mailable et du template d'invitation par email | 2 |
| 14 | Création du Job d'envoi des invitations par email | 1 |
| 15 | Ajout des routes API pour les événements et les invités | 1 |
| 16 | Installation du package Swagger pour la documentation API | 2 |
| 17 | Configuration de Swagger et annotations de base | 2 |
| 18 | Configuration CORS et rate limiting pour la sécurité | 2 |
| 19 | Tests unitaires pour l'authentification JWT | 1 |
| 20 | Tests unitaires pour la gestion des événements | 1 |
| 21 | Tests unitaires pour l'import des invités et l'envoi des invitations | 1 |

**Total : 21 commits, aucun ne dépasse 4 fichiers ✅**

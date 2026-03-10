# 🔗 Guide Étape par Étape — Intégration Frontend ↔ Backend

> Ce guide explique comment connecter le frontend React aux API du backend Laravel.
> Chaque étape = 1 commit (max 4 fichiers).
> **Prérequis :** Avoir terminé ETAPES_BACKEND.md et ETAPES_FRONTEND.md.

---

## 📋 Rappel des endpoints backend

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| POST | /api/auth/register | Inscription | Non |
| POST | /api/auth/login | Connexion | Non |
| POST | /api/auth/logout | Déconnexion | Oui |
| POST | /api/auth/refresh | Rafraîchir le token | Oui |
| GET | /api/auth/me | Profil utilisateur | Oui |
| GET | /api/events | Liste des événements | Oui |
| POST | /api/events | Créer un événement | Oui |
| GET | /api/events/{id} | Détail d'un événement | Oui |
| DELETE | /api/events/{id} | Supprimer un événement | Oui |
| GET | /api/events/{id}/guests | Liste des invités | Oui |
| POST | /api/events/{id}/guests/import | Importer un Excel | Oui |

---

## Étape 1 — Création du service d'authentification

**📍 Où :** `frontend/src/services/authService.js`

**💡 Pourquoi :** Ce fichier centralise tous les appels API liés à l'authentification. Chaque méthode correspond à un endpoint du backend. On sépare les appels API (services) de la logique d'affichage (composants) pour respecter le principe de **séparation des responsabilités**.

### authService.js — Contenu

```js
// Importation de l'instance Axios configurée (baseURL, intercepteurs)
import api from './api';

// Service d'authentification — regroupe tous les appels API auth
const authService = {

  // POST /api/auth/register — Inscription d'un nouvel utilisateur
  // Paramètres : name (string), email (string), password (string), password_confirmation (string)
  // Retourne : { user, authorization: { token, type } }
  register: (data) => api.post('/auth/register', data),

  // POST /api/auth/login — Connexion d'un utilisateur existant
  // Paramètres : email (string), password (string)
  // Retourne : { user, authorization: { token, type } }
  login: (data) => api.post('/auth/login', data),

  // POST /api/auth/logout — Déconnexion (invalide le token JWT)
  // Nécessite le header Authorization: Bearer <token>
  // Retourne : { message }
  logout: () => api.post('/auth/logout'),

  // GET /api/auth/me — Récupère le profil de l'utilisateur connecté
  // Nécessite le header Authorization: Bearer <token>
  // Retourne : { user }
  me: () => api.get('/auth/me'),

  // POST /api/auth/refresh — Rafraîchit le token JWT
  // Nécessite le header Authorization: Bearer <token> (ancien token)
  // Retourne : { user, authorization: { token, type } }
  refresh: () => api.post('/auth/refresh'),
};

// Exporte le service pour utilisation dans les composants
export default authService;
```

> **Pédagogie :** Chaque méthode retourne une **Promise** (car `api.post()` est asynchrone). On les utilise avec `await` dans les composants. L'intercepteur de requête dans `api.js` ajoute automatiquement le token JWT → pas besoin de le faire ici.

**📝 Commit (1 fichier) :** `"Création du service d'authentification API"`

---

## Étape 2 — Création du service des événements

**📍 Où :** `frontend/src/services/eventService.js`

**💡 Pourquoi :** Centralise les appels CRUD pour les événements. Même logique que le service auth.

### eventService.js — Contenu

```js
// Importation de l'instance Axios configurée
import api from './api';

// Service des événements — regroupe les appels API pour le CRUD événements
const eventService = {

  // GET /api/events — Récupère la liste paginée des événements de l'utilisateur
  // Paramètre optionnel : page (number) pour la pagination
  // Retourne : { data: { data: [...events], links, meta } }
  getAll: (page = 1) => api.get(`/events?page=${page}`),

  // POST /api/events — Crée un nouvel événement
  // Paramètres : { title, description, location, date, time }
  // Retourne : { data: event }
  create: (data) => api.post('/events', data),

  // GET /api/events/{id} — Récupère le détail d'un événement avec ses invités
  // Paramètre : id (number) — l'identifiant de l'événement
  // Retourne : { data: event (avec guests) }
  getById: (id) => api.get(`/events/${id}`),

  // DELETE /api/events/{id} — Supprime un événement
  // Paramètre : id (number) — l'identifiant de l'événement
  // Retourne : { message }
  delete: (id) => api.delete(`/events/${id}`),
};

// Exporte le service
export default eventService;
```

> **Pédagogie :** On utilise les template literals (backticks `` ` ``) pour injecter les variables dans l'URL. `api.get(\`/events/${id}\`)` envoie une requête GET à `/api/events/5` si `id = 5` (le préfixe `/api` est ajouté par la `baseURL` d'Axios).

**📝 Commit (1 fichier) :** `"Création du service API des événements"`

---

## Étape 3 — Création du service des invités

**📍 Où :** `frontend/src/services/guestService.js`

**💡 Pourquoi :** Gère l'import Excel et la liste des invités. L'import utilise `FormData` car on envoie un fichier binaire.

### guestService.js — Contenu

```js
// Importation de l'instance Axios configurée
import api from './api';

// Service des invités — regroupe les appels API pour les invités
const guestService = {

  // GET /api/events/{eventId}/guests — Liste des invités d'un événement
  // Paramètre : eventId (number)
  // Retourne : { data: { data: [...guests], links, meta } }
  getByEvent: (eventId, page = 1) => api.get(`/events/${eventId}/guests?page=${page}`),

  // POST /api/events/{eventId}/guests/import — Importe un fichier Excel d'invités
  // Paramètres : eventId (number), file (File — objet fichier JavaScript)
  // Le fichier est envoyé en multipart/form-data (pas en JSON)
  // Retourne : { message, data: { guests_count, event } }
  import: (eventId, file) => {
    // Crée un objet FormData pour l'envoi de fichier
    const formData = new FormData();
    // Ajoute le fichier au FormData avec la clé 'file' (attendue par le backend)
    formData.append('file', file);

    // Envoie la requête POST avec le bon Content-Type
    return api.post(`/events/${eventId}/guests/import`, formData, {
      headers: {
        // multipart/form-data est nécessaire pour l'upload de fichiers
        // Axios détecte normalement FormData et met le bon header,
        // mais on le spécifie explicitement par sécurité
        'Content-Type': 'multipart/form-data',
      },
    });
  },
};

// Exporte le service
export default guestService;
```

> **Pédagogie :**
> - **FormData** : C'est l'objet JavaScript standard pour envoyer des fichiers via HTTP. On ne peut pas envoyer un fichier en JSON, il faut utiliser `multipart/form-data`.
> - **`formData.append('file', file)`** : La clé `'file'` doit correspondre au nom du champ attendu par le backend Laravel (`$request->file('file')`).
> - L'intercepteur Axios ajoute toujours le token JWT, même pour les requêtes multipart.

**📝 Commit (1 fichier) :** `"Création du service API des invités avec upload Excel"`

---

## Étape 4 — Intégration de l'API dans le contexte d'authentification

**📍 Où :** `frontend/src/contexts/AuthContext.jsx`

**💡 Pourquoi :** Le contexte auth doit maintenant appeler les vrais endpoints API au lieu de données fictives. Les fonctions `login`, `register`, `logout` et `fetchUser` utilisent `authService`.

### Modifications à apporter dans AuthContext.jsx

```jsx
import authService from '@/services/authService';

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [token, setToken] = useState(localStorage.getItem('token'));
  const [loading, setLoading] = useState(true);

  // Au montage : si un token existe, récupère le profil utilisateur
  useEffect(() => {
    if (token) {
      fetchUser();
    } else {
      setLoading(false);
    }
  }, []);

  // Récupère le profil de l'utilisateur connecté via l'API
  const fetchUser = async () => {
    try {
      const response = await authService.me(); // GET /api/auth/me
      setUser(response.data.user); // Stocke les données utilisateur
    } catch (error) {
      // Si le token est invalide/expiré, on nettoie
      localStorage.removeItem('token');
      setToken(null);
      setUser(null);
    } finally {
      setLoading(false); // Fin du chargement initial
    }
  };

  // Inscription : crée le compte, stocke le token, met à jour l'état
  const register = async (name, email, password, password_confirmation) => {
    const response = await authService.register({ name, email, password, password_confirmation });
    const newToken = response.data.authorization.token;
    localStorage.setItem('token', newToken); // Persiste le token
    setToken(newToken);
    setUser(response.data.user);
    return response;
  };

  // Connexion : vérifie les identifiants, stocke le token
  const login = async (email, password) => {
    const response = await authService.login({ email, password });
    const newToken = response.data.authorization.token;
    localStorage.setItem('token', newToken);
    setToken(newToken);
    setUser(response.data.user);
    return response;
  };

  // Déconnexion : invalide le token côté serveur et nettoie côté client
  const logout = async () => {
    try {
      await authService.logout(); // POST /api/auth/logout
    } catch (error) {
      // Même si l'API échoue, on déconnecte côté client
      console.error('Erreur lors de la déconnexion:', error);
    } finally {
      localStorage.removeItem('token'); // Supprime le token
      setToken(null);
      setUser(null);
    }
  };

  // Fournit les données et fonctions à tous les composants enfants
  return (
    <AuthContext.Provider value={{ user, token, loading, login, register, logout }}>
      {children}
    </AuthContext.Provider>
  );
}
```

> **Pédagogie :**
> - **`localStorage.setItem('token', ...)`** : Stocke le token JWT dans le navigateur. Il persiste même après fermeture de l'onglet.
> - **`fetchUser()` au montage** : Quand l'utilisateur recharge la page, le token est en `localStorage` mais `user` est `null`. On appelle `/api/auth/me` pour récupérer les données utilisateur.
> - **Double nettoyage dans `logout`** : On appelle l'API pour invalider le token côté serveur ET on nettoie `localStorage` côté client. Le `finally` garantit le nettoyage même si l'API échoue.

**📝 Commit (1 fichier) :** `"Intégration de l'API d'authentification dans le contexte React"`

---

## Étape 5 — Intégration de l'API dans les pages d'authentification

**📍 Où :** `frontend/src/pages/LoginPage.jsx`, `frontend/src/pages/RegisterPage.jsx`

**💡 Pourquoi :** Les pages de connexion et d'inscription doivent maintenant utiliser les fonctions `login()` et `register()` du contexte auth (qui appellent l'API).

### Modifications LoginPage.jsx

Remplacez les appels factices par :

```jsx
const { login } = useAuth(); // Récupère la fonction login du contexte

const handleSubmit = async (e) => {
  e.preventDefault();
  setErrors({});
  setGeneralError('');
  setLoading(true);
  try {
    await login(formData.email, formData.password); // Appel API réel
    navigate('/events'); // Redirige après succès
  } catch (error) {
    if (error.response?.status === 401) {
      setGeneralError('Email ou mot de passe incorrect.');
    } else if (error.response?.status === 422) {
      setErrors(error.response.data.errors || {});
    } else {
      setGeneralError('Une erreur est survenue. Veuillez réessayer.');
    }
  } finally {
    setLoading(false);
  }
};
```

### Modifications RegisterPage.jsx

Même logique avec `register()` :

```jsx
const { register } = useAuth();

const handleSubmit = async (e) => {
  e.preventDefault();
  setErrors({});
  setLoading(true);
  try {
    await register(formData.name, formData.email, formData.password, formData.password_confirmation);
    navigate('/events');
  } catch (error) {
    if (error.response?.status === 422) {
      setErrors(error.response.data.errors || {});
    } else {
      setGeneralError('Une erreur est survenue. Veuillez réessayer.');
    }
  } finally {
    setLoading(false);
  }
};
```

> **Pédagogie :** On gère 3 cas d'erreur :
> 1. **401 Unauthorized** : Identifiants incorrects (spécifique à la connexion)
> 2. **422 Unprocessable Entity** : Erreurs de validation (email déjà pris, mot de passe trop court)
> 3. **Autre** : Erreur réseau, serveur down, etc.
>
> `error.response?.data?.errors` utilise l'opérateur `?.` (optional chaining) pour éviter les erreurs si `response` est `undefined` (ex: pas de connexion réseau).

**📝 Commit (2 fichiers) :** `"Connexion des pages d'authentification à l'API backend"`

---

## Étape 6 — Intégration de l'API dans la page de liste des événements

**📍 Où :** `frontend/src/pages/EventListPage.jsx`

**💡 Pourquoi :** La page doit charger les événements depuis l'API au lieu de données fictives. On gère aussi la suppression et la pagination.

### Modifications EventListPage.jsx

```jsx
import eventService from '@/services/eventService';

function EventListPage() {
  const [events, setEvents] = useState([]);
  const [loading, setLoading] = useState(true);
  const [currentPage, setCurrentPage] = useState(1);
  const [lastPage, setLastPage] = useState(1);

  // Charge les événements au montage et quand la page change
  useEffect(() => {
    fetchEvents(currentPage);
  }, [currentPage]);

  // Appel API pour récupérer les événements
  const fetchEvents = async (page) => {
    setLoading(true);
    try {
      const response = await eventService.getAll(page);
      setEvents(response.data.data.data);           // Les événements
      setCurrentPage(response.data.data.current_page); // Page actuelle
      setLastPage(response.data.data.last_page);       // Dernière page
    } catch (error) {
      toast.error('Erreur lors du chargement des événements.');
    } finally {
      setLoading(false);
    }
  };

  // Suppression d'un événement avec confirmation
  const handleDelete = async (eventId) => {
    try {
      await eventService.delete(eventId); // DELETE /api/events/{id}
      toast.success('Événement supprimé.');
      fetchEvents(currentPage); // Recharge la liste
    } catch (error) {
      toast.error('Erreur lors de la suppression.');
    }
  };
  // ... JSX
}
```

> **Pédagogie :**
> - **`response.data.data.data`** : Semble bizarre mais c'est la structure de Laravel : `response.data` (Axios) → `.data` (réponse JSON) → `.data` (pagination Laravel qui met les résultats dans une clé `data`).
> - **Pagination** : `current_page` et `last_page` sont fournis automatiquement par `->paginate(10)` de Laravel. On les utilise pour afficher des boutons "Précédent"/"Suivant".
> - **`fetchEvents(currentPage)` après suppression** : On recharge la liste pour refléter le changement.

**📝 Commit (1 fichier) :** `"Intégration de l'API dans la page de liste des événements"`

---

## Étape 7 — Intégration de l'API dans la page de création d'événement

**📍 Où :** `frontend/src/pages/CreateEventPage.jsx`

**💡 Pourquoi :** La page de création doit envoyer les données du formulaire à l'API, puis si un fichier Excel est présent, l'uploader pour importer les invités.

### Modifications CreateEventPage.jsx

```jsx
import eventService from '@/services/eventService';
import guestService from '@/services/guestService';

const handleSubmit = async (e) => {
  e.preventDefault();
  setErrors({});
  setLoading(true);
  try {
    // ÉTAPE 1 : Créer l'événement via l'API
    const response = await eventService.create({
      title: formData.title,
      description: formData.description,
      location: formData.location,
      date: formData.date,
      time: formData.time,
    });

    // Récupère l'ID de l'événement nouvellement créé
    const eventId = response.data.data.id;

    // ÉTAPE 2 : Si un fichier Excel est sélectionné, importer les invités
    if (excelFile) {
      try {
        const importResponse = await guestService.import(eventId, excelFile);
        const count = importResponse.data.data.guests_count;
        toast.success(`Événement créé ! ${count} invitation(s) en cours d'envoi.`);
      } catch (importError) {
        // L'événement est créé mais l'import a échoué
        toast.warning('Événement créé, mais erreur lors de l\'import des invités.');
        console.error('Erreur import:', importError);
      }
    } else {
      toast.success('Événement créé avec succès !');
    }

    // Redirige vers la liste des événements
    navigate('/events');

  } catch (error) {
    // Erreur lors de la création de l'événement
    if (error.response?.status === 422) {
      setErrors(error.response.data.errors || {});
    } else {
      toast.error('Erreur lors de la création de l\'événement.');
    }
  } finally {
    setLoading(false);
  }
};
```

> **Pédagogie :**
> - **2 appels API séquentiels** : D'abord on crée l'événement (JSON), puis on uploade le fichier (FormData). On a besoin de l'`eventId` retourné par le premier appel pour le second.
> - **Try/catch imbriqué** : Si la création réussit mais l'import échoue, on ne perd pas l'événement. On affiche un warning au lieu d'une erreur.
> - **`guestService.import(eventId, excelFile)`** : Envoie le fichier en `multipart/form-data`. Le backend lance l'import Excel et dispatche les jobs d'envoi d'emails.

**📝 Commit (1 fichier) :** `"Intégration de l'API dans la page de création d'événement"`

---

## Étape 8 — Intégration de l'upload Excel dans le composant ExcelImport

**📍 Où :** `frontend/src/components/ExcelImport.jsx`

**💡 Pourquoi :** On s'assure que le composant ExcelImport communique correctement avec le parent (CreateEventPage) et gère les retours d'erreur de l'API.

### Vérifications et ajustements

Le composant ExcelImport ne fait pas directement d'appel API (c'est le parent qui le fait). Mais on s'assure que :

1. Le fichier sélectionné est bien passé au parent via `onFileSelect(file)`
2. Les validations côté client (type, taille) sont cohérentes avec le backend
3. Le feedback visuel est clair (nom du fichier, taille, bouton supprimer)

Si vous souhaitez ajouter une **prévisualisation du contenu Excel** côté client, installez :

```bash
npm install xlsx
```

Puis dans ExcelImport.jsx :

```jsx
import * as XLSX from 'xlsx';

// Prévisualise les premières lignes du fichier Excel
const previewFile = (file) => {
  const reader = new FileReader(); // API Web pour lire les fichiers
  reader.onload = (e) => {
    const data = new Uint8Array(e.target.result); // Données binaires
    const workbook = XLSX.read(data, { type: 'array' }); // Parse le fichier
    const sheet = workbook.Sheets[workbook.SheetNames[0]]; // 1ère feuille
    const json = XLSX.utils.sheet_to_json(sheet, { header: 1 }); // Convertit en tableau
    setPreview(json.slice(0, 5)); // Affiche les 5 premières lignes
  };
  reader.readAsArrayBuffer(file); // Lance la lecture
};
```

> **Pédagogie :** `FileReader` est une API native du navigateur pour lire les fichiers. `XLSX.read()` parse le fichier Excel en mémoire. `sheet_to_json()` convertit la feuille en tableau JavaScript. La prévisualisation aide l'utilisateur à vérifier que le fichier est correct avant l'envoi.

**📝 Commit (1 fichier ou 2 si installation de xlsx) :**

Si installation de xlsx :
`"Installation de la bibliothèque xlsx pour la prévisualisation"`  
Fichiers : `package.json`, `package-lock.json`

Puis :
`"Ajout de la prévisualisation Excel dans le composant d'import"`  
Fichier : `src/components/ExcelImport.jsx`

---

## Étape 9 — Configuration CORS côté backend (vérification)

**📍 Où :** `backend/config/cors.php`

**💡 Pourquoi :** Sans CORS correctement configuré, le navigateur bloquera toutes les requêtes du frontend (port 5173) vers le backend (port 8000). Cette étape vérifie que la configuration de l'étape 18 du backend est correcte.

### Vérification

Assurez-vous que `config/cors.php` contient :

```php
'allowed_origins' => ['http://localhost:5173'],
```

### Test de bout en bout

1. Lancez le backend : `php artisan serve` (port 8000)
2. Lancez le frontend : `npm run dev` (port 5173)
3. Ouvrez `http://localhost:5173`
4. Tentez de vous inscrire
5. Vérifiez dans la console du navigateur (F12 → Network) que les requêtes passent

**Erreurs courantes :**
- **"CORS policy"** : Vérifiez `allowed_origins` dans `cors.php`
- **401 sur toutes les requêtes** : Vérifiez que le token est bien envoyé (onglet Network → Headers → Authorization)
- **404 sur les routes** : Vérifiez que les routes API sont bien définies (`php artisan route:list`)
- **500 Internal Server Error** : Consultez `storage/logs/laravel.log`

> **Pédagogie :** CORS (Cross-Origin Resource Sharing) est un mécanisme de sécurité. Le navigateur envoie d'abord une requête **OPTIONS** (preflight) pour demander au serveur s'il autorise les requêtes depuis cette origine. Si le serveur répond avec les bons headers, le navigateur envoie la vraie requête.

**📝 Commit (1 fichier si modification) :** `"Vérification et ajustement de la configuration CORS"`

---

## Étape 10 — Tests d'intégration frontend

**📍 Où :** `frontend/src/__tests__/integration/AuthIntegration.test.jsx`, `frontend/src/__tests__/integration/EventIntegration.test.jsx`

**💡 Pourquoi :** Les tests d'intégration vérifient que les composants interagissent correctement avec les services API (mockés). On simule le cycle complet : saisie → soumission → appel API → mise à jour de l'interface.

### AuthIntegration.test.jsx

```jsx
import { vi } from 'vitest';
import { render, screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';

// Mock du service API
vi.mock('@/services/api', () => ({
  default: {
    post: vi.fn(),
    get: vi.fn(),
    interceptors: { request: { use: vi.fn() }, response: { use: vi.fn() } },
  },
}));

describe('Intégration Authentification', () => {
  // Test : cycle complet inscription → redirection
  it('inscrit un utilisateur et redirige vers /events', async () => {
    // Configure le mock pour retourner un succès
    api.post.mockResolvedValueOnce({
      data: {
        user: { id: 1, name: 'John', email: 'john@test.com' },
        authorization: { token: 'fake-jwt-token', type: 'bearer' },
      },
    });

    // Render le composant avec les providers
    render(
      <AuthProvider>
        <BrowserRouter>
          <RegisterPage />
        </BrowserRouter>
      </AuthProvider>
    );

    // Simule la saisie de l'utilisateur
    await userEvent.type(screen.getByLabelText(/nom/i), 'John');
    await userEvent.type(screen.getByLabelText(/email/i), 'john@test.com');
    await userEvent.type(screen.getByLabelText(/mot de passe$/i), 'password123');
    await userEvent.type(screen.getByLabelText(/confirmer/i), 'password123');

    // Soumet le formulaire
    await userEvent.click(screen.getByRole('button', { name: /inscription/i }));

    // Vérifie que l'API a été appelée avec les bonnes données
    await waitFor(() => {
      expect(api.post).toHaveBeenCalledWith('/auth/register', {
        name: 'John',
        email: 'john@test.com',
        password: 'password123',
        password_confirmation: 'password123',
      });
    });
  });

  // Test : affiche une erreur si l'email est déjà pris
  it('affiche l\'erreur du backend si email déjà utilisé', async () => { ... });

  // Test : cycle connexion → redirection
  it('connecte un utilisateur et redirige vers /events', async () => { ... });
});
```

### EventIntegration.test.jsx

```jsx
describe('Intégration Événements', () => {
  // Test : charge et affiche la liste des événements
  it('affiche les événements depuis l\'API', async () => { ... });

  // Test : crée un événement et redirige
  it('crée un événement via l\'API', async () => { ... });

  // Test : crée un événement avec upload Excel
  it('crée un événement et importe les invités', async () => { ... });

  // Test : supprime un événement et recharge la liste
  it('supprime un événement via l\'API', async () => { ... });
});
```

> **Pédagogie :**
> - **`vi.mock()`** : Remplace le vrai module par un faux. On ne veut pas faire de vraies requêtes HTTP dans les tests.
> - **`mockResolvedValueOnce()`** : Le mock retourne la valeur spécifiée une seule fois. On peut enchaîner les appels pour simuler plusieurs réponses.
> - **`waitFor()`** : Attend que l'assertion soit vraie (utile car les appels API sont asynchrones).
> - **`userEvent.type()`** : Simule la saisie caractère par caractère, comme un vrai utilisateur.

**Exécution des tests :**

```bash
npm run test
```

**📝 Commit (2 fichiers) :** `"Tests d'intégration frontend-backend pour l'authentification et les événements"`

---

## 📊 Récapitulatif des commits intégration

| # | Commit | Fichiers |
|---|--------|----------|
| 1 | Création du service d'authentification API | 1 |
| 2 | Création du service API des événements | 1 |
| 3 | Création du service API des invités avec upload Excel | 1 |
| 4 | Intégration de l'API d'authentification dans le contexte React | 1 |
| 5 | Connexion des pages d'authentification à l'API backend | 2 |
| 6 | Intégration de l'API dans la page de liste des événements | 1 |
| 7 | Intégration de l'API dans la page de création d'événement | 1 |
| 8a | Installation de la bibliothèque xlsx pour la prévisualisation | 2 |
| 8b | Ajout de la prévisualisation Excel dans le composant d'import | 1 |
| 9 | Vérification et ajustement de la configuration CORS | 1 |
| 10 | Tests d'intégration frontend-backend | 2 |

**Total : 11 commits, aucun ne dépasse 4 fichiers ✅**

---

## 🚀 Lancement complet de l'application

### Terminal 1 — Backend Laravel

```bash
cd backend
php artisan serve
# → http://localhost:8000
```

### Terminal 2 — Worker de queue (pour les emails)

```bash
cd backend
php artisan queue:work
# Traite les jobs d'envoi d'invitations en arrière-plan
```

### Terminal 3 — Frontend React

```bash
cd frontend
npm run dev
# → http://localhost:5173
```

### Ordre de test recommandé

1. Inscrivez-vous sur `http://localhost:5173/register`
2. Vérifiez la redirection vers `/events`
3. Créez un événement avec titre, lieu, date, heure
4. Préparez un fichier Excel avec les colonnes "Nom" et "Email"
5. Créez un événement en important ce fichier
6. Vérifiez sur Mailtrap que les emails sont envoyés
7. Vérifiez la liste des événements
8. Testez la déconnexion et la reconnexion

### Documentation API

Accédez à Swagger : `http://localhost:8000/api/documentation`

---

## 📋 Récapitulatif global de tous les commits

| Section | Nombre de commits |
|---------|-------------------|
| Backend (ETAPES_BACKEND.md) | 21 |
| Frontend (ETAPES_FRONTEND.md) | 23 |
| Intégration (ETAPES_INTEGRATION.md) | 11 |
| **Total** | **55 commits** |

**Tous les commits respectent la limite de 4 fichiers maximum ✅**

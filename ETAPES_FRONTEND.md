# 🎨 Guide Étape par Étape — Frontend React

> Chaque étape = 1 commit (max 4 fichiers). Les commandes d'installation comptent comme une étape.

## 📋 Prérequis

- Node.js >= 18.x, npm >= 9.x
- Backend Laravel fonctionnel (voir ETAPES_BACKEND.md)

## 📁 Arborescence finale du frontend

```
frontend/
├── src/
│   ├── components/
│   │   ├── ui/              ← Composants Shadcn UI (auto-générés)
│   │   ├── Navbar.jsx
│   │   ├── ProtectedRoute.jsx
│   │   ├── GuestRoute.jsx
│   │   └── ExcelImport.jsx
│   ├── contexts/
│   │   └── AuthContext.jsx
│   ├── hooks/
│   │   └── useAuth.js
│   ├── layouts/
│   │   ├── MainLayout.jsx
│   │   └── AuthLayout.jsx
│   ├── pages/
│   │   ├── LoginPage.jsx
│   │   ├── RegisterPage.jsx
│   │   ├── EventListPage.jsx
│   │   └── CreateEventPage.jsx
│   ├── services/
│   │   ├── api.js
│   │   ├── authService.js
│   │   ├── eventService.js
│   │   └── guestService.js
│   ├── __tests__/
│   │   ├── LoginPage.test.jsx
│   │   ├── RegisterPage.test.jsx
│   │   ├── EventListPage.test.jsx
│   │   └── CreateEventPage.test.jsx
│   ├── App.jsx
│   ├── index.css
│   └── main.jsx
├── index.html
├── vite.config.js
├── tailwind.config.js
├── components.json         ← Config Shadcn UI
├── package.json
└── README.md
```

---

## Étape 1 — Création du projet React avec Vite

**📍 Où :** Racine de votre dossier de travail, à côté du dossier `backend/`  
**💡 Pourquoi :** Vite est le bundler imposé par le test. Il est ultra-rapide grâce à l'utilisation d'ESBuild. Le template `react` initialise un projet React minimal.

```bash
npm create vite@latest frontend -- --template react
cd frontend
npm install
git init
git add .
```

> **Pédagogie :** Vite remplace Create React App (obsolète). Il utilise le Hot Module Replacement (HMR) pour un rechargement instantané en développement.

**Vérification :** `npm run dev` → le projet tourne sur `http://localhost:5173`

**📝 Commit :** `"Initialisation du projet React avec Vite"`

---

## Étape 2 — Installation de TailwindCSS

**📍 Où :** Racine `frontend/`  
**💡 Pourquoi :** TailwindCSS est le framework CSS imposé par le test. Il utilise des classes utilitaires (`flex`, `p-4`, `text-lg`) au lieu de CSS personnalisé. Cela accélère le développement et garantit la cohérence.

```bash
npm install -D tailwindcss @tailwindcss/vite
```

> **Pédagogie :** TailwindCSS v4 utilise un plugin Vite natif au lieu du fichier `tailwind.config.js` classique. L'option `-D` installe en devDependency car Tailwind n'est nécessaire qu'au build.

**📝 Commit (2 fichiers) :** `"Installation de TailwindCSS"`  
Fichiers : `package.json`, `package-lock.json`

---

## Étape 3 — Configuration de TailwindCSS

**📍 Où :** `src/index.css`, `vite.config.js`  
**💡 Pourquoi :** On doit importer TailwindCSS dans le CSS principal et enregistrer le plugin Vite pour que les classes utilitaires fonctionnent.

### src/index.css

Remplacez tout le contenu par :

```css
/* Importation de TailwindCSS v4 via le plugin Vite */
@import "tailwindcss";
```

### vite.config.js

```js
// Importation du plugin React pour Vite (JSX, Fast Refresh)
import react from '@vitejs/plugin-react'
// Importation du plugin TailwindCSS pour Vite
import tailwindcss from '@tailwindcss/vite'
// Importation de la fonction de configuration Vite
import { defineConfig } from 'vite'
// Importation de path pour les alias
import path from 'path'

// Configuration de Vite
export default defineConfig({
  // Plugins utilisés par Vite
  plugins: [
    react(),        // Support de React (JSX, HMR)
    tailwindcss(),  // Compilation de TailwindCSS
  ],
  // Alias de chemins pour les imports
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src'), // @ pointe vers src/
    },
  },
})
```

> **Pédagogie :** L'alias `@` permet d'écrire `import Button from '@/components/ui/Button'` au lieu de `import Button from '../../../components/ui/Button'`. C'est une convention standard dans les projets React/Vue.

**Vérification :** Ajoutez `<h1 className="text-3xl font-bold text-blue-500">Hello</h1>` dans `App.jsx` → le texte doit être bleu et gras.

**📝 Commit (2 fichiers) :** `"Configuration de TailwindCSS dans le projet"`

---

## Étape 4 — Installation et initialisation de Shadcn UI

**📍 Où :** Racine `frontend/`  
**💡 Pourquoi :** Shadcn UI est une bibliothèque de composants React stylisés avec Tailwind. Contrairement à Material UI ou Ant Design, Shadcn copie le code des composants dans votre projet → vous avez le contrôle total.

```bash
npx shadcn@latest init
```

Répondez aux questions :
- Style : **Default**
- Base color : **Slate** (ou votre choix)
- CSS variables : **Yes**

Cela crée/modifie : `components.json`, `src/lib/utils.js`, `src/index.css`, `tailwind.config.js`

> **Pédagogie :** Shadcn UI n'est pas un package npm classique. `npx shadcn init` configure votre projet pour pouvoir ensuite ajouter des composants individuels avec `npx shadcn add button`. Les composants sont copiés dans `src/components/ui/`.

**📝 Commit (4 fichiers) :** `"Installation et initialisation de Shadcn UI"`  
Fichiers : `components.json`, `src/lib/utils.js`, `src/index.css`, `tailwind.config.js`

---

## Étape 5 — Installation des composants Shadcn UI nécessaires

**📍 Où :** Racine `frontend/`  
**💡 Pourquoi :** On installe les composants UI dont on aura besoin : boutons, champs de saisie, cartes, formulaires, tableaux, alertes, etc.

```bash
npx shadcn@latest add button input card label table toast sonner dialog dropdown-menu separator avatar
```

Cela crée les fichiers dans `src/components/ui/` (button.jsx, input.jsx, etc.).

> **Pédagogie :** Chaque composant Shadcn est un fichier React autonome qui utilise Tailwind et `class-variance-authority` pour les variantes (primary, secondary, destructive, etc.). Vous pouvez les modifier librement.

**📝 Commit (4 fichiers max — faites plusieurs commits si nécessaire) :**

Premier commit (4 fichiers) :
`"Installation des composants Shadcn UI - partie 1"`  
Fichiers : `src/components/ui/button.jsx`, `src/components/ui/input.jsx`, `src/components/ui/card.jsx`, `src/components/ui/label.jsx`

Deuxième commit (4 fichiers) :
`"Installation des composants Shadcn UI - partie 2"`  
Fichiers : `src/components/ui/table.jsx`, `src/components/ui/toast.jsx`, `src/components/ui/sonner.jsx`, `src/components/ui/dialog.jsx`

Troisième commit (fichiers restants) :
`"Installation des composants Shadcn UI - partie 3"`  
Fichiers : `src/components/ui/dropdown-menu.jsx`, `src/components/ui/separator.jsx`, `src/components/ui/avatar.jsx`

---

## Étape 6 — Installation des dépendances de routing et HTTP

**📍 Où :** Racine `frontend/`  
**💡 Pourquoi :**
- `react-router-dom` : Gère la navigation entre les pages (SPA — Single Page Application)
- `axios` : Client HTTP pour communiquer avec l'API backend (plus puissant que `fetch` natif)

```bash
npm install react-router-dom axios
```

> **Pédagogie :** Dans une SPA, la navigation se fait côté client sans rechargement de page. React Router intercepte les changements d'URL et affiche le bon composant. Axios simplifie les requêtes HTTP avec des intercepteurs, la gestion automatique du JSON, et la gestion des erreurs.

**📝 Commit (2 fichiers) :** `"Installation de React Router et Axios"`  
Fichiers : `package.json`, `package-lock.json`

---

## Étape 7 — Création du service API Axios

**📍 Où :** `src/services/api.js`  
**💡 Pourquoi :** On crée une instance Axios configurée avec l'URL de base du backend, les en-têtes par défaut, et des **intercepteurs** pour gérer automatiquement le token JWT et les erreurs.

### src/services/api.js — Points clés

```js
// Crée une instance Axios avec la configuration de base
const api = axios.create({
  baseURL: 'http://localhost:8000/api', // URL de base du backend Laravel
  headers: {
    'Content-Type': 'application/json', // Type de contenu par défaut
    'Accept': 'application/json',       // Format de réponse attendu
  },
});

// Intercepteur de requête : ajoute le token JWT à chaque requête
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token'); // Récupère le token stocké
  if (token) {
    config.headers.Authorization = `Bearer ${token}`; // Ajoute l'en-tête Authorization
  }
  return config;
});

// Intercepteur de réponse : gère les erreurs globalement
api.interceptors.response.use(
  (response) => response, // Si succès, retourne la réponse telle quelle
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token'); // Supprime le token expiré
      window.location.href = '/login';  // Redirige vers la page de connexion
    }
    return Promise.reject(error); // Propage l'erreur pour le traitement local
  }
);
```

> **Pédagogie :**
> - **Intercepteur de requête** : S'exécute AVANT chaque requête. On y ajoute le token JWT automatiquement → pas besoin de le faire manuellement dans chaque appel API.
> - **Intercepteur de réponse** : S'exécute APRÈS chaque réponse. Si le backend retourne 401 (token expiré), on déconnecte automatiquement l'utilisateur.
> - **`localStorage`** : Stockage persistant du navigateur. Le token survit au rechargement de la page.

**📝 Commit (1 fichier) :** `"Création du service API Axios avec intercepteurs"`

---

## Étape 8 — Création du contexte d'authentification

**📍 Où :** `src/contexts/AuthContext.jsx`, `src/hooks/useAuth.js`  
**💡 Pourquoi :** Le **Context API** de React permet de partager des données (utilisateur connecté, token) entre tous les composants sans prop drilling. Le hook `useAuth` simplifie l'accès au contexte.

### src/contexts/AuthContext.jsx — Points clés

```jsx
// Crée le contexte d'authentification
const AuthContext = createContext(null);

// Provider qui englobe l'application
export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);       // Utilisateur connecté
  const [token, setToken] = useState(localStorage.getItem('token')); // Token JWT
  const [loading, setLoading] = useState(true);  // Chargement initial

  // Au montage, vérifie si un token existe et récupère le profil
  useEffect(() => {
    if (token) {
      fetchUser(); // GET /api/auth/me
    } else {
      setLoading(false);
    }
  }, []);

  // Fonction de connexion
  const login = async (email, password) => { ... };

  // Fonction d'inscription
  const register = async (name, email, password, password_confirmation) => { ... };

  // Fonction de déconnexion
  const logout = async () => { ... };

  return (
    <AuthContext.Provider value={{ user, token, loading, login, register, logout }}>
      {children}
    </AuthContext.Provider>
  );
}
```

### src/hooks/useAuth.js

```js
// Hook personnalisé pour accéder au contexte d'authentification
export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth doit être utilisé dans un AuthProvider');
  }
  return context;
}
```

> **Pédagogie :**
> - **Context API** : Crée un "tunnel" de données accessible à tous les composants enfants. Sans Context, il faudrait passer `user` et `logout` de composant en composant (prop drilling).
> - **`useState`** : Gère l'état local du composant. Quand `setUser(data)` est appelé, React re-render tous les composants qui utilisent `user`.
> - **`useEffect`** : S'exécute au montage du composant. On vérifie si un token existe dans `localStorage` pour auto-connecter l'utilisateur.

**📝 Commit (2 fichiers) :** `"Création du contexte et du hook d'authentification"`

---

## Étape 9 — Création des layouts

**📍 Où :** `src/layouts/MainLayout.jsx`, `src/layouts/AuthLayout.jsx`  
**💡 Pourquoi :** Les **layouts** définissent la structure commune des pages. `MainLayout` a la navbar + contenu (pour les pages connectées). `AuthLayout` est minimal (pour login/register).

### MainLayout.jsx — Structure

```jsx
function MainLayout() {
  return (
    <div className="min-h-screen bg-gray-50">
      {/* Barre de navigation en haut */}
      <Navbar />
      {/* Contenu principal — Outlet affiche la page enfant */}
      <main className="container mx-auto px-4 py-8">
        <Outlet /> {/* React Router injecte la page ici */}
      </main>
    </div>
  );
}
```

### AuthLayout.jsx — Structure

```jsx
function AuthLayout() {
  return (
    <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600">
      {/* Centré verticalement et horizontalement */}
      <div className="w-full max-w-md p-4">
        <Outlet /> {/* React Router injecte login ou register ici */}
      </div>
    </div>
  );
}
```

> **Pédagogie :** `<Outlet />` est un composant React Router qui affiche le contenu de la route enfant. C'est le concept de "layout nesting" : le layout reste affiché, seul le contenu change.

**📝 Commit (2 fichiers) :** `"Création des layouts principal et d'authentification"`

---

## Étape 10 — Création des guards de routes

**📍 Où :** `src/components/ProtectedRoute.jsx`, `src/components/GuestRoute.jsx`  
**💡 Pourquoi :** Les guards contrôlent l'accès aux pages selon l'état d'authentification :
- `ProtectedRoute` : Redirige vers `/login` si l'utilisateur n'est pas connecté
- `GuestRoute` : Redirige vers `/events` si l'utilisateur est déjà connecté (empêche d'accéder à login quand connecté)

### ProtectedRoute.jsx

```jsx
function ProtectedRoute() {
  const { user, loading } = useAuth();

  // Pendant le chargement, affiche un spinner
  if (loading) return <LoadingSpinner />;

  // Si pas connecté, redirige vers /login
  if (!user) return <Navigate to="/login" replace />;

  // Si connecté, affiche le contenu de la route
  return <Outlet />;
}
```

### GuestRoute.jsx

```jsx
function GuestRoute() {
  const { user, loading } = useAuth();

  if (loading) return <LoadingSpinner />;

  // Si déjà connecté, redirige vers la liste des événements
  if (user) return <Navigate to="/events" replace />;

  return <Outlet />;
}
```

> **Pédagogie :** `<Navigate to="/login" replace />` effectue une redirection côté client. `replace` remplace l'entrée dans l'historique (le bouton "retour" ne ramène pas à la page protégée).

**📝 Commit (2 fichiers) :** `"Création des guards pour les routes protégées"`

---

## Étape 11 — Création de la Navbar

**📍 Où :** `src/components/Navbar.jsx`  
**💡 Pourquoi :** La barre de navigation est présente sur toutes les pages connectées. Elle affiche le nom de l'utilisateur et un bouton de déconnexion. Elle doit être responsive (menu hamburger sur mobile).

### Navbar.jsx — Éléments clés

- Logo/nom de l'application à gauche
- Liens de navigation au centre : "Mes événements", "Créer un événement"
- Menu utilisateur à droite avec avatar et dropdown (profil, déconnexion)
- Menu hamburger sur mobile (`md:hidden`)

```jsx
function Navbar() {
  const { user, logout } = useAuth(); // Accès au contexte auth
  const [isOpen, setIsOpen] = useState(false); // État du menu mobile

  return (
    <nav className="bg-white shadow-sm border-b">
      <div className="container mx-auto px-4">
        <div className="flex justify-between h-16 items-center">
          {/* Logo */}
          <Link to="/events" className="text-xl font-bold text-indigo-600">
            EventManager
          </Link>

          {/* Navigation desktop */}
          <div className="hidden md:flex items-center space-x-4">
            <Link to="/events">Mes événements</Link>
            <Link to="/events/create">Créer</Link>
            {/* Menu utilisateur avec dropdown Shadcn */}
          </div>

          {/* Bouton hamburger mobile */}
          <button className="md:hidden" onClick={() => setIsOpen(!isOpen)}>
            {/* Icône hamburger */}
          </button>
        </div>
      </div>

      {/* Menu mobile déroulant */}
      {isOpen && (
        <div className="md:hidden border-t px-4 py-2">
          {/* Liens de navigation mobile */}
        </div>
      )}
    </nav>
  );
}
```

> **Pédagogie :** `md:hidden` cache un élément sur les écrans medium et plus. `hidden md:flex` fait l'inverse. C'est le principe "mobile-first" de Tailwind : les classes sans préfixe s'appliquent aux mobiles, les classes avec préfixe (`md:`, `lg:`) s'ajoutent sur les grands écrans.

**📝 Commit (1 fichier) :** `"Création de la barre de navigation responsive"`

---

## Étape 12 — Création de la page d'inscription

**📍 Où :** `src/pages/RegisterPage.jsx`  
**💡 Pourquoi :** Formulaire d'inscription avec validation côté client, gestion des erreurs API, et redirection après succès.

### RegisterPage.jsx — Points clés

- Utilise les composants Shadcn : `Card`, `Input`, `Button`, `Label`
- Gestion d'état avec `useState` : `name`, `email`, `password`, `passwordConfirmation`, `errors`, `loading`
- Validation côté client avant envoi (tous les champs requis, email valide, passwords identiques)
- Appel API via `register()` du contexte auth
- Affichage des erreurs retournées par le backend (email déjà utilisé, etc.)
- Lien vers la page de connexion en bas du formulaire

```jsx
function RegisterPage() {
  const { register } = useAuth();
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    name: '', email: '', password: '', password_confirmation: ''
  });
  const [errors, setErrors] = useState({});
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      await register(formData.name, formData.email, formData.password, formData.password_confirmation);
      navigate('/events'); // Redirige vers la liste après inscription
    } catch (error) {
      setErrors(error.response?.data?.errors || {});
    } finally {
      setLoading(false);
    }
  };
  // ... JSX du formulaire
}
```

> **Pédagogie :** `e.preventDefault()` empêche le rechargement de la page lors du submit. `try/catch/finally` gère les cas succès/erreur/fin de chargement. Les erreurs du backend (422) sont affichées sous chaque champ.

**📝 Commit (1 fichier) :** `"Création de la page d'inscription"`

---

## Étape 13 — Création de la page de connexion

**📍 Où :** `src/pages/LoginPage.jsx`  
**💡 Pourquoi :** Formulaire de connexion similaire à l'inscription, avec email et mot de passe.

### LoginPage.jsx — Points clés

Structure identique à RegisterPage mais avec seulement 2 champs (email, password).

```jsx
const handleSubmit = async (e) => {
  e.preventDefault();
  setLoading(true);
  try {
    await login(formData.email, formData.password);
    navigate('/events');
  } catch (error) {
    if (error.response?.status === 401) {
      setGeneralError('Email ou mot de passe incorrect.');
    } else {
      setErrors(error.response?.data?.errors || {});
    }
  } finally {
    setLoading(false);
  }
};
```

- Design soigné avec `Card` Shadcn
- Responsive : plein écran sur mobile, card centrée sur desktop
- Lien vers la page d'inscription
- Gestion spécifique du 401 (mauvais identifiants) vs 422 (validation)

**📝 Commit (1 fichier) :** `"Création de la page de connexion"`

---

## Étape 14 — Création de la page de liste des événements

**📍 Où :** `src/pages/EventListPage.jsx`  
**💡 Pourquoi :** Page principale après connexion. Affiche un tableau avec titre, lieu et date de chaque événement. Inclut un bouton "Créer un événement".

### EventListPage.jsx — Points clés

- Appel API au montage (`useEffect`) pour récupérer les événements
- Tableau Shadcn (`Table`, `TableHeader`, `TableBody`, `TableRow`, `TableCell`)
- État vide : message d'encouragement + bouton de création
- Pagination si beaucoup d'événements
- Bouton de suppression avec confirmation (Dialog)
- Responsive : tableau horizontal scrollable sur mobile

```jsx
function EventListPage() {
  const [events, setEvents] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchEvents();
  }, []);

  const fetchEvents = async () => {
    try {
      const response = await eventService.getAll();
      setEvents(response.data.data);
    } catch (error) {
      toast.error('Erreur lors du chargement des événements.');
    } finally {
      setLoading(false);
    }
  };
  // ... JSX avec tableau et boutons
}
```

> **Pédagogie :** `useEffect(() => { fetchEvents(); }, [])` s'exécute une seule fois au montage (tableau de dépendances vide `[]`). C'est l'équivalent React de `componentDidMount`.

**📝 Commit (1 fichier) :** `"Création de la page de liste des événements"`

---

## Étape 15 — Création de la page de création d'événement

**📍 Où :** `src/pages/CreateEventPage.jsx`  
**💡 Pourquoi :** Formulaire de création d'événement avec titre, description, lieu, date, heure + import Excel des invités.

### CreateEventPage.jsx — Points clés

- Formulaire avec les champs : titre, description (textarea), lieu, date (input date), heure (input time)
- Composant `ExcelImport` intégré en bas du formulaire
- Soumission en 2 temps :
  1. Création de l'événement (POST /api/events)
  2. Import des invités (POST /api/events/{id}/guests/import)
- Validation côté client (champs requis, date pas dans le passé)
- Feedback utilisateur avec toasts (succès/erreur)

```jsx
const handleSubmit = async (e) => {
  e.preventDefault();
  setLoading(true);
  try {
    // Étape 1 : Créer l'événement
    const response = await eventService.create(formData);
    const eventId = response.data.data.id;

    // Étape 2 : Si un fichier Excel est sélectionné, importer les invités
    if (excelFile) {
      await guestService.import(eventId, excelFile);
      toast.success('Événement créé et invitations envoyées !');
    } else {
      toast.success('Événement créé avec succès !');
    }

    navigate('/events');
  } catch (error) {
    setErrors(error.response?.data?.errors || {});
    toast.error('Erreur lors de la création.');
  } finally {
    setLoading(false);
  }
};
```

> **Pédagogie :** La soumission est en 2 étapes car l'upload du fichier Excel nécessite un `multipart/form-data` séparé de la création JSON de l'événement. On attend l'ID de l'événement créé avant d'envoyer le fichier.

**📝 Commit (1 fichier) :** `"Création de la page de création d'événement"`

---

## Étape 16 — Création du composant d'import Excel

**📍 Où :** `src/components/ExcelImport.jsx`  
**💡 Pourquoi :** Composant réutilisable pour sélectionner et prévisualiser un fichier Excel (.xlsx, .xls, .csv). Il est intégré dans la page de création d'événement.

### ExcelImport.jsx — Points clés

- Zone de drag-and-drop + bouton de sélection classique
- Validation du type de fichier côté client (xlsx, xls, csv uniquement)
- Validation de la taille max (5 Mo)
- Prévisualisation du nom du fichier sélectionné
- Bouton pour retirer le fichier

```jsx
function ExcelImport({ onFileSelect }) {
  const [file, setFile] = useState(null);
  const [dragActive, setDragActive] = useState(false);

  const handleFile = (selectedFile) => {
    // Vérifie l'extension
    const validTypes = ['.xlsx', '.xls', '.csv'];
    const ext = selectedFile.name.substring(selectedFile.name.lastIndexOf('.'));
    if (!validTypes.includes(ext.toLowerCase())) {
      toast.error('Format invalide. Utilisez .xlsx, .xls ou .csv');
      return;
    }
    // Vérifie la taille (5 Mo max)
    if (selectedFile.size > 5 * 1024 * 1024) {
      toast.error('Le fichier ne doit pas dépasser 5 Mo.');
      return;
    }
    setFile(selectedFile);
    onFileSelect(selectedFile); // Remonte le fichier au parent
  };
  // ... JSX avec zone de drop et prévisualisation
}
```

> **Pédagogie :** `onFileSelect` est un callback passé par le composant parent (CreateEventPage). Quand un fichier est sélectionné ici, il est "remonté" au parent qui le stocke et l'envoie à l'API. C'est le pattern "Lifting State Up" de React.

**📝 Commit (1 fichier) :** `"Création du composant d'import de fichier Excel"`

---

## Étape 17 — Configuration du routeur principal

**📍 Où :** `src/App.jsx`, `src/main.jsx`  
**💡 Pourquoi :** On assemble tous les composants dans le routeur : layouts, guards, pages. C'est le "squelette" de navigation de l'application.

### src/App.jsx

```jsx
function App() {
  return (
    <AuthProvider>
      <BrowserRouter>
        <Routes>
          {/* Routes publiques (login, register) avec AuthLayout */}
          <Route element={<GuestRoute />}>
            <Route element={<AuthLayout />}>
              <Route path="/login" element={<LoginPage />} />
              <Route path="/register" element={<RegisterPage />} />
            </Route>
          </Route>

          {/* Routes protégées (événements) avec MainLayout */}
          <Route element={<ProtectedRoute />}>
            <Route element={<MainLayout />}>
              <Route path="/events" element={<EventListPage />} />
              <Route path="/events/create" element={<CreateEventPage />} />
            </Route>
          </Route>

          {/* Redirection par défaut vers /events */}
          <Route path="*" element={<Navigate to="/events" replace />} />
        </Routes>
      </BrowserRouter>
      <Toaster /> {/* Composant Sonner pour les notifications toast */}
    </AuthProvider>
  );
}
```

### src/main.jsx

```jsx
// Point d'entrée de l'application React
createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>
);
```

> **Pédagogie :** La structure des routes est **imbriquée** :
> 1. `GuestRoute` → vérifie que l'utilisateur N'EST PAS connecté
> 2. `AuthLayout` → applique le layout (fond gradient, card centrée)
> 3. `LoginPage` / `RegisterPage` → le contenu affiché dans `<Outlet />`
>
> Même logique pour les routes protégées avec `ProtectedRoute` → `MainLayout` → pages.

**📝 Commit (2 fichiers) :** `"Configuration du routeur et assemblage de l'application"`

---

## Étape 18 — Installation des dépendances de test

**📍 Où :** Racine `frontend/`  
**💡 Pourquoi :** Vitest est le framework de test natif pour Vite. React Testing Library permet de tester les composants React comme un utilisateur les utiliserait (clic, saisie, etc.).

```bash
npm install -D vitest @testing-library/react @testing-library/jest-dom @testing-library/user-event jsdom
```

**📝 Commit (2 fichiers) :** `"Installation des dépendances de test frontend"`  
Fichiers : `package.json`, `package-lock.json`

---

## Étape 19 — Configuration de l'environnement de test

**📍 Où :** `vite.config.js`, `src/setupTests.js`  
**💡 Pourquoi :** On configure Vitest pour utiliser `jsdom` (simulation du DOM) et on importe les matchers supplémentaires de `jest-dom` (comme `toBeInTheDocument()`).

### Ajout dans vite.config.js

```js
export default defineConfig({
  // ... plugins, resolve existants ...
  test: {
    globals: true,        // Pas besoin d'importer describe, it, expect
    environment: 'jsdom', // Simule un navigateur
    setupFiles: './src/setupTests.js', // Fichier de setup
  },
});
```

### src/setupTests.js

```js
// Importe les matchers personnalisés de jest-dom
// Ajoute des assertions comme .toBeInTheDocument(), .toHaveTextContent(), etc.
import '@testing-library/jest-dom';
```

Ajoutez aussi dans `package.json` :
```json
"scripts": {
  "test": "vitest",
  "test:run": "vitest run"
}
```

**📝 Commit (2 fichiers) :** `"Configuration de l'environnement de test Vitest"`

---

## Étape 20 — Tests des pages d'authentification

**📍 Où :** `src/__tests__/LoginPage.test.jsx`, `src/__tests__/RegisterPage.test.jsx`  
**💡 Pourquoi :** On teste que les formulaires s'affichent correctement, que la validation fonctionne, et que les appels API sont déclenchés.

### Tests à écrire pour LoginPage

```jsx
describe('LoginPage', () => {
  // Test : le formulaire de connexion s'affiche correctement
  it('affiche les champs email et mot de passe', () => { ... });

  // Test : le bouton submit est désactivé pendant le chargement
  it('désactive le bouton pendant la soumission', () => { ... });

  // Test : affiche les erreurs de validation
  it('affiche une erreur si les champs sont vides', () => { ... });

  // Test : appelle la fonction login avec les bons paramètres
  it('appelle login avec email et mot de passe', () => { ... });

  // Test : affiche un message d'erreur si les identifiants sont incorrects
  it('affiche une erreur pour les mauvais identifiants', () => { ... });
});
```

### Tests à écrire pour RegisterPage

```jsx
describe('RegisterPage', () => {
  it('affiche tous les champs du formulaire', () => { ... });
  it('valide que les mots de passe correspondent', () => { ... });
  it('appelle register avec les bonnes données', () => { ... });
  it('affiche les erreurs du backend', () => { ... });
});
```

> **Pédagogie :** On utilise `render(<LoginPage />)` pour monter le composant, `screen.getByLabelText('Email')` pour trouver un champ, `userEvent.type()` pour simuler la saisie, et `expect(...).toBeInTheDocument()` pour vérifier l'affichage. Il faut wrapper les composants dans `AuthProvider` et `BrowserRouter` pour que les contextes fonctionnent.

**Exécution :** `npm run test`

**📝 Commit (2 fichiers) :** `"Tests des pages de connexion et d'inscription"`

---

## Étape 21 — Tests des pages d'événements

**📍 Où :** `src/__tests__/EventListPage.test.jsx`, `src/__tests__/CreateEventPage.test.jsx`  
**💡 Pourquoi :** On teste l'affichage du tableau, le chargement des données, la création d'un événement et l'upload du fichier Excel.

### Tests à écrire

```jsx
describe('EventListPage', () => {
  it('affiche un loader pendant le chargement', () => { ... });
  it('affiche la liste des événements', () => { ... });
  it('affiche un message si aucun événement', () => { ... });
  it('permet de supprimer un événement', () => { ... });
});

describe('CreateEventPage', () => {
  it('affiche le formulaire de création', () => { ... });
  it('valide les champs obligatoires', () => { ... });
  it('crée un événement et redirige', () => { ... });
  it('permet de sélectionner un fichier Excel', () => { ... });
});
```

> **Pédagogie :** Pour les tests qui font des appels API, on utilise `vi.mock()` pour mocker le service API. Exemple :
> ```jsx
> vi.mock('@/services/eventService', () => ({
>   default: { getAll: vi.fn().mockResolvedValue({ data: { data: mockEvents } }) }
> }));
> ```

**📝 Commit (2 fichiers) :** `"Tests des pages de gestion des événements"`

---

## 📊 Récapitulatif des commits frontend

| #  | Commit | Fichiers |
|----|--------|----------|
| 1  | Initialisation du projet React avec Vite | init |
| 2  | Installation de TailwindCSS | 2 |
| 3  | Configuration de TailwindCSS dans le projet | 2 |
| 4  | Installation et initialisation de Shadcn UI | 4 |
| 5a | Installation des composants Shadcn UI - partie 1 | 4 |
| 5b | Installation des composants Shadcn UI - partie 2 | 4 |
| 5c | Installation des composants Shadcn UI - partie 3 | 3 |
| 6  | Installation de React Router et Axios | 2 |
| 7  | Création du service API Axios avec intercepteurs | 1 |
| 8  | Création du contexte et du hook d'authentification | 2 |
| 9  | Création des layouts principal et d'authentification | 2 |
| 10 | Création des guards pour les routes protégées | 2 |
| 11 | Création de la barre de navigation responsive | 1 |
| 12 | Création de la page d'inscription | 1 |
| 13 | Création de la page de connexion | 1 |
| 14 | Création de la page de liste des événements | 1 |
| 15 | Création de la page de création d'événement | 1 |
| 16 | Création du composant d'import de fichier Excel | 1 |
| 17 | Configuration du routeur et assemblage de l'application | 2 |
| 18 | Installation des dépendances de test frontend | 2 |
| 19 | Configuration de l'environnement de test Vitest | 2 |
| 20 | Tests des pages de connexion et d'inscription | 2 |
| 21 | Tests des pages de gestion des événements | 2 |

**Total : 23 commits (avec les sous-étapes Shadcn), aucun ne dépasse 4 fichiers ✅**

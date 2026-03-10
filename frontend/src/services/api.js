// Importation d'Axios pour les requêtes HTTP
import axios from 'axios';

// Configuration de l'instance Axios pour l'API
const api = axios.create({
  baseURL: 'http://localhost:8000/api', // URL de base de l'API Laravel
  headers: {
    'Content-Type': 'application/json', // Type de contenu par défaut
    'Accept': 'application/json',       // Format de réponse attendu
  },
});

// Intercepteur de requête : ajoute automatiquement le token JWT à chaque requête
api.interceptors.request.use(
  (config) => {
    // Récupère le token JWT depuis le localStorage
    const token = localStorage.getItem('token');
    
    // Si un token existe, l'ajoute dans l'en-tête Authorization
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    
    // Retourne la configuration modifiée
    return config;
  },
  (error) => {
    // Gestion des erreurs de requête
    return Promise.reject(error);
  }
);

// Intercepteur de réponse : gère les erreurs globalement
api.interceptors.response.use(
  (response) => {
    // Si la réponse est OK, la retourne telle quelle
    return response;
  },
  (error) => {
    // Si l'erreur est une 401 (Non autorisé), déconnecte l'utilisateur
    if (error.response && error.response.status === 401) {
      // Supprime le token et les données utilisateur du localStorage
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      
      // Redirige vers la page de connexion
      window.location.href = '/login';
    }
    
    // Rejette la promesse avec l'erreur pour permettre un traitement local
    return Promise.reject(error);
  }
);

// Exporte l'instance Axios configurée
export default api;

// Importation de l'instance Axios configurée
import api from './api';

// Service d'authentification : regroupe toutes les fonctions liées à l'auth
const authService = {
  /**
   * Inscription d'un nouvel utilisateur
   * @param {Object} userData - Les données de l'utilisateur (name, email, password, password_confirmation)
   * @returns {Promise} La réponse de l'API avec le token et les données utilisateur
   */
  register: async (userData) => {
    // Envoie une requête POST à /api/auth/register
    const response = await api.post('/auth/register', userData);
    
    // Si l'inscription réussit, stocke le token et les données utilisateur
    if (response.data.authorization?.token) {
      localStorage.setItem('token', response.data.authorization.token);
      localStorage.setItem('user', JSON.stringify(response.data.user));
    }
    
    // Retourne les données de la réponse
    return response.data;
  },

  /**
   * Connexion d'un utilisateur existant
   * @param {Object} credentials - Les identifiants (email, password)
   * @returns {Promise} La réponse de l'API avec le token et les données utilisateur
   */
  login: async (credentials) => {
    // Envoie une requête POST à /api/auth/login
    const response = await api.post('/auth/login', credentials);
    
    // Si la connexion réussit, stocke le token et les données utilisateur
    if (response.data.authorization?.token) {
      localStorage.setItem('token', response.data.authorization.token);
      localStorage.setItem('user', JSON.stringify(response.data.user));
    }
    
    // Retourne les données de la réponse
    return response.data;
  },

  /**
   * Déconnexion de l'utilisateur
   * @returns {Promise} La réponse de l'API
   */
  logout: async () => {
    try {
      // Envoie une requête POST à /api/auth/logout pour invalider le token côté serveur
      await api.post('/auth/logout');
    } catch (error) {
      // Même en cas d'erreur, on déconnecte l'utilisateur côté client
      console.error('Erreur lors de la déconnexion:', error);
    } finally {
      // Supprime le token et les données utilisateur du localStorage
      localStorage.removeItem('token');
      localStorage.removeItem('user');
    }
  },

  /**
   * Récupère le profil de l'utilisateur connecté
   * @returns {Promise} Les données de l'utilisateur
   */
  getProfile: async () => {
    // Envoie une requête GET à /api/auth/me
    const response = await api.get('/auth/me');
    
    // Met à jour les données utilisateur dans le localStorage
    localStorage.setItem('user', JSON.stringify(response.data.user));
    
    // Retourne les données utilisateur
    return response.data.user;
  },

  /**
   * Rafraîchit le token JWT
   * @returns {Promise} Le nouveau token
   */
  refreshToken: async () => {
    // Envoie une requête POST à /api/auth/refresh
    const response = await api.post('/auth/refresh');
    
    // Stocke le nouveau token
    if (response.data.authorization?.token) {
      localStorage.setItem('token', response.data.authorization.token);
    }
    
    // Retourne les données de la réponse
    return response.data;
  },

  /**
   * Vérifie si l'utilisateur est connecté
   * @returns {boolean} True si un token existe, false sinon
   */
  isAuthenticated: () => {
    // Vérifie la présence d'un token dans le localStorage
    return !!localStorage.getItem('token');
  },

  /**
   * Récupère l'utilisateur depuis le localStorage
   * @returns {Object|null} Les données utilisateur ou null
   */
  getCurrentUser: () => {
    // Récupère et parse les données utilisateur du localStorage
    const userStr = localStorage.getItem('user');
    return userStr ? JSON.parse(userStr) : null;
  },
};

// Exporte le service d'authentification
export default authService;

// Importation de l'instance Axios configurée
import api from './api';

// Service de gestion des événements
const eventService = {
  /**
   * Récupère la liste des événements de l'utilisateur connecté
   * @param {number} page - Numéro de la page pour la pagination (optionnel)
   * @returns {Promise} La liste paginée des événements
   */
  getEvents: async (page = 1) => {
    // Envoie une requête GET à /api/events avec le paramètre de pagination
    const response = await api.get(`/events?page=${page}`);
    
    // Retourne les données de la réponse (contient data, links, meta pour la pagination)
    return response.data;
  },

  /**
   * Récupère le détail d'un événement spécifique
   * @param {number} eventId - L'identifiant de l'événement
   * @returns {Promise} Les détails de l'événement avec ses invités
   */
  getEvent: async (eventId) => {
    // Envoie une requête GET à /api/events/{id}
    const response = await api.get(`/events/${eventId}`);
    
    // Retourne les données de l'événement
    return response.data;
  },

  /**
   * Crée un nouvel événement
   * @param {Object} eventData - Les données de l'événement (title, description, location, date, time)
   * @returns {Promise} L'événement créé
   */
  createEvent: async (eventData) => {
    // Envoie une requête POST à /api/events avec les données de l'événement
    const response = await api.post('/events', eventData);
    
    // Retourne l'événement créé
    return response.data;
  },

  /**
   * Supprime un événement
   * @param {number} eventId - L'identifiant de l'événement à supprimer
   * @returns {Promise} La réponse de suppression
   */
  deleteEvent: async (eventId) => {
    // Envoie une requête DELETE à /api/events/{id}
    const response = await api.delete(`/events/${eventId}`);
    
    // Retourne la réponse de confirmation
    return response.data;
  },
};

// Exporte le service des événements
export default eventService;

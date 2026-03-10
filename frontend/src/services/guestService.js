// Importation de l'instance Axios configurée
import api from './api';

// Service de gestion des invités
const guestService = {
  /**
   * Récupère la liste des invités d'un événement
   * @param {number} eventId - L'identifiant de l'événement
   * @param {number} page - Numéro de la page pour la pagination (optionnel)
   * @returns {Promise} La liste paginée des invités
   */
  getGuests: async (eventId, page = 1) => {
    // Envoie une requête GET à /api/events/{eventId}/guests
    const response = await api.get(`/events/${eventId}/guests?page=${page}`);
    
    // Retourne les données de la réponse
    return response.data;
  },

  /**
   * Importe des invités depuis un fichier Excel
   * @param {number} eventId - L'identifiant de l'événement
   * @param {File} file - Le fichier Excel contenant les invités
   * @returns {Promise} La réponse avec le nombre d'invités importés
   */
  importGuests: async (eventId, file) => {
    // Crée un objet FormData pour envoyer le fichier
    const formData = new FormData();
    formData.append('file', file);

    // Envoie une requête POST à /api/events/{eventId}/guests/import
    // avec le header Content-Type: multipart/form-data
    const response = await api.post(`/events/${eventId}/guests/import`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data', // Important pour l'upload de fichier
      },
    });
    
    // Retourne les données de la réponse
    return response.data;
  },
};

// Exporte le service des invités
export default guestService;

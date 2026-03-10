// Importation des hooks et composants nécessaires
import { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import eventService from '../services/eventService';
import Button from '../components/ui/Button';
import Card, { CardHeader, CardTitle, CardContent, CardFooter } from '../components/ui/Card';
import Layout from '../components/Layout';
import { Calendar, MapPin, Clock, Plus, Trash2 } from 'lucide-react';

/**
 * Page de liste des événements - Affiche tous les événements de l'utilisateur
 */
const EventListPage = () => {
  // État pour stocker la liste des événements
  const [events, setEvents] = useState([]);
  
  // État pour indiquer si le chargement est en cours
  const [loading, setLoading] = useState(true);
  
  // État pour les erreurs
  const [error, setError] = useState(null);

  /**
   * Charge la liste des événements au montage du composant
   */
  useEffect(() => {
    loadEvents();
  }, []);

  /**
   * Fonction pour charger les événements depuis l'API
   */
  const loadEvents = async () => {
    try {
      setLoading(true);
      const response = await eventService.getEvents();
      setEvents(response.data.data); // Les événements sont dans data.data (pagination Laravel)
    } catch (err) {
      setError('Erreur lors du chargement des événements.');
      console.error(err);
    } finally {
      setLoading(false);
    }
  };

  /**
   * Gère la suppression d'un événement
   */
  const handleDelete = async (eventId) => {
    // Demande confirmation avant suppression
    if (!window.confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')) {
      return;
    }

    try {
      await eventService.deleteEvent(eventId);
      // Recharge la liste après suppression
      loadEvents();
    } catch (err) {
      alert('Erreur lors de la suppression de l\'événement.');
      console.error(err);
    }
  };

  /**
   * Formate une date au format français
   */
  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
  };

  return (
    <Layout>
      <div className="space-y-6">
        {/* En-tête de la page */}
        <div className="flex justify-between items-center">
          <div>
            <h1 className="text-3xl font-bold text-gray-900">Mes Événements</h1>
            <p className="text-gray-600 mt-2">Gérez tous vos événements en un seul endroit</p>
          </div>
          <Link to="/events/create">
            <Button className="flex items-center space-x-2">
              <Plus className="h-5 w-5" />
              <span>Créer un événement</span>
            </Button>
          </Link>
        </div>

        {/* Affichage conditionnel selon l'état */}
        {loading ? (
          // Loader pendant le chargement
          <div className="flex justify-center items-center py-12">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
          </div>
        ) : error ? (
          // Message d'erreur
          <div className="bg-red-50 border border-red-200 rounded-md p-4">
            <p className="text-red-600">{error}</p>
          </div>
        ) : events.length === 0 ? (
          // Message si aucun événement
          <Card className="text-center py-12">
            <Calendar className="h-16 w-16 text-gray-400 mx-auto mb-4" />
            <h3 className="text-xl font-semibold text-gray-900 mb-2">
              Aucun événement pour le moment
            </h3>
            <p className="text-gray-600 mb-6">
              Créez votre premier événement pour commencer
            </p>
            <Link to="/events/create">
              <Button>Créer un événement</Button>
            </Link>
          </Card>
        ) : (
          // Grille d'événements
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {events.map((event) => (
              <Card key={event.id} className="hover:shadow-lg transition-shadow">
                <CardHeader>
                  <CardTitle>{event.title}</CardTitle>
                </CardHeader>
                
                <CardContent className="space-y-3">
                  {/* Description (tronquée si trop longue) */}
                  {event.description && (
                    <p className="text-sm text-gray-600 line-clamp-2">
                      {event.description}
                    </p>
                  )}
                  
                  {/* Lieu */}
                  <div className="flex items-center space-x-2 text-sm text-gray-600">
                    <MapPin className="h-4 w-4" />
                    <span>{event.location}</span>
                  </div>
                  
                  {/* Date */}
                  <div className="flex items-center space-x-2 text-sm text-gray-600">
                    <Calendar className="h-4 w-4" />
                    <span>{formatDate(event.date)}</span>
                  </div>
                  
                  {/* Heure */}
                  <div className="flex items-center space-x-2 text-sm text-gray-600">
                    <Clock className="h-4 w-4" />
                    <span>{event.time}</span>
                  </div>
                  
                  {/* Nombre d'invités */}
                  <div className="text-sm text-gray-600">
                    <span className="font-medium">{event.guests?.length || 0}</span> invité(s)
                  </div>
                </CardContent>
                
                <CardFooter className="flex justify-between">
                  {/* Bouton Voir détails */}
                  <Link to={`/events/${event.id}`}>
                    <Button variant="outline" size="sm">
                      Voir détails
                    </Button>
                  </Link>
                  
                  {/* Bouton Supprimer */}
                  <Button
                    variant="destructive"
                    size="sm"
                    onClick={() => handleDelete(event.id)}
                    className="flex items-center space-x-1"
                  >
                    <Trash2 className="h-4 w-4" />
                    <span>Supprimer</span>
                  </Button>
                </CardFooter>
              </Card>
            ))}
          </div>
        )}
      </div>
    </Layout>
  );
};

export default EventListPage;

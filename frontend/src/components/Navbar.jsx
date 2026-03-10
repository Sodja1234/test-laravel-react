// Importation des hooks et composants nécessaires
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import { LogOut, Calendar, User } from 'lucide-react';
import Button from './ui/Button';

/**
 * Composant Navbar - Barre de navigation principale
 * Affiche différents éléments selon l'état d'authentification
 */
const Navbar = () => {
  // Hook pour accéder au contexte d'authentification
  const { user, logout, isAuthenticated } = useAuth();
  
  // Hook pour la navigation programmatique
  const navigate = useNavigate();

  /**
   * Gère la déconnexion de l'utilisateur
   */
  const handleLogout = async () => {
    try {
      // Appelle la fonction de déconnexion du contexte
      await logout();
      
      // Redirige vers la page de connexion
      navigate('/login');
    } catch (error) {
      console.error('Erreur lors de la déconnexion:', error);
    }
  };

  return (
    <nav className="bg-white shadow-md border-b border-gray-200">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-16">
          {/* Logo et titre de l'application */}
          <Link to="/" className="flex items-center space-x-2">
            <Calendar className="h-8 w-8 text-primary-600" />
            <span className="text-xl font-bold text-gray-900">Event Manager</span>
          </Link>

          {/* Navigation conditionnelle selon l'authentification */}
          <div className="flex items-center space-x-4">
            {isAuthenticated ? (
              // Menu pour utilisateur connecté
              <>
                {/* Lien vers la liste des événements */}
                <Link
                  to="/events"
                  className="text-gray-700 hover:text-primary-600 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  Mes Événements
                </Link>

                {/* Lien vers la création d'événement */}
                <Link
                  to="/events/create"
                  className="text-gray-700 hover:text-primary-600 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  Créer un Événement
                </Link>

                {/* Affichage du nom de l'utilisateur */}
                <div className="flex items-center space-x-2 text-gray-700">
                  <User className="h-5 w-5" />
                  <span className="text-sm font-medium">{user?.name}</span>
                </div>

                {/* Bouton de déconnexion */}
                <Button
                  variant="outline"
                  size="sm"
                  onClick={handleLogout}
                  className="flex items-center space-x-2"
                >
                  <LogOut className="h-4 w-4" />
                  <span>Déconnexion</span>
                </Button>
              </>
            ) : (
              // Menu pour utilisateur non connecté
              <>
                <Link to="/login">
                  <Button variant="ghost" size="sm">
                    Connexion
                  </Button>
                </Link>
                <Link to="/register">
                  <Button size="sm">
                    S'inscrire
                  </Button>
                </Link>
              </>
            )}
          </div>
        </div>
      </div>
    </nav>
  );
};

export default Navbar;

// Importation des hooks React et du service d'authentification
import { createContext, useContext, useState, useEffect } from 'react';
import authService from '../services/authService';

// Création du contexte d'authentification
const AuthContext = createContext(null);

/**
 * Provider du contexte d'authentification
 * Gère l'état global de l'authentification dans toute l'application
 */
export const AuthProvider = ({ children }) => {
  // État pour stocker l'utilisateur connecté (null si non connecté)
  const [user, setUser] = useState(null);
  
  // État pour indiquer si l'authentification est en cours de chargement
  const [loading, setLoading] = useState(true);

  // useEffect : s'exécute au montage du composant pour vérifier l'authentification
  useEffect(() => {
    // Fonction pour charger l'utilisateur depuis le localStorage
    const loadUser = () => {
      try {
        // Vérifie si un token existe
        if (authService.isAuthenticated()) {
          // Récupère l'utilisateur depuis le localStorage
          const currentUser = authService.getCurrentUser();
          setUser(currentUser);
        }
      } catch (error) {
        // En cas d'erreur, on considère l'utilisateur comme non connecté
        console.error('Erreur lors du chargement de l\'utilisateur:', error);
        setUser(null);
      } finally {
        // Fin du chargement
        setLoading(false);
      }
    };

    // Appelle la fonction de chargement
    loadUser();
  }, []); // Tableau de dépendances vide = exécution une seule fois au montage

  /**
   * Fonction de connexion
   * @param {Object} credentials - Les identifiants (email, password)
   */
  const login = async (credentials) => {
    try {
      // Appelle le service d'authentification pour se connecter
      const data = await authService.login(credentials);
      
      // Met à jour l'état avec les données de l'utilisateur
      setUser(data.user);
      
      // Retourne les données pour un traitement ultérieur si nécessaire
      return data;
    } catch (error) {
      // Propage l'erreur pour qu'elle soit gérée par le composant appelant
      throw error;
    }
  };

  /**
   * Fonction d'inscription
   * @param {Object} userData - Les données de l'utilisateur (name, email, password, password_confirmation)
   */
  const register = async (userData) => {
    try {
      // Appelle le service d'authentification pour s'inscrire
      const data = await authService.register(userData);
      
      // Met à jour l'état avec les données de l'utilisateur
      setUser(data.user);
      
      // Retourne les données
      return data;
    } catch (error) {
      // Propage l'erreur
      throw error;
    }
  };

  /**
   * Fonction de déconnexion
   */
  const logout = async () => {
    try {
      // Appelle le service d'authentification pour se déconnecter
      await authService.logout();
    } catch (error) {
      // Même en cas d'erreur, on déconnecte l'utilisateur côté client
      console.error('Erreur lors de la déconnexion:', error);
    } finally {
      // Réinitialise l'état utilisateur
      setUser(null);
    }
  };

  /**
   * Fonction pour mettre à jour les données de l'utilisateur
   * @param {Object} updatedUser - Les nouvelles données utilisateur
   */
  const updateUser = (updatedUser) => {
    setUser(updatedUser);
    // Met également à jour le localStorage
    localStorage.setItem('user', JSON.stringify(updatedUser));
  };

  // Valeur du contexte : contient l'état et les fonctions d'authentification
  const value = {
    user,           // L'utilisateur connecté (ou null)
    loading,        // Indique si le chargement est en cours
    login,          // Fonction de connexion
    register,       // Fonction d'inscription
    logout,         // Fonction de déconnexion
    updateUser,     // Fonction de mise à jour de l'utilisateur
    isAuthenticated: !!user, // Booléen indiquant si l'utilisateur est connecté
  };

  // Affiche un loader pendant le chargement initial
  if (loading) {
    return (
      <div className="flex items-center justify-center min-h-screen">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
          <p className="mt-4 text-gray-600">Chargement...</p>
        </div>
      </div>
    );
  }

  // Rend le Provider avec la valeur du contexte
  return (
    <AuthContext.Provider value={value}>
      {children}
    </AuthContext.Provider>
  );
};

/**
 * Hook personnalisé pour utiliser le contexte d'authentification
 * @returns {Object} Le contexte d'authentification
 */
export const useAuth = () => {
  // Récupère le contexte
  const context = useContext(AuthContext);
  
  // Vérifie que le hook est utilisé à l'intérieur d'un AuthProvider
  if (!context) {
    throw new Error('useAuth doit être utilisé à l\'intérieur d\'un AuthProvider');
  }
  
  // Retourne le contexte
  return context;
};

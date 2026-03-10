// Importation du composant Navbar
import Navbar from './Navbar';

/**
 * Composant Layout - Structure de mise en page principale
 * Entoure toutes les pages avec la Navbar et un conteneur principal
 */
const Layout = ({ children }) => {
  return (
    <div className="min-h-screen bg-gray-50">
      {/* Barre de navigation en haut */}
      <Navbar />
      
      {/* Conteneur principal pour le contenu des pages */}
      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {children}
      </main>
    </div>
  );
};

export default Layout;

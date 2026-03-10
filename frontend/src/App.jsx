// Importation des composants de React Router
import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";

// Importation du contexte d'authentification
import { AuthProvider } from "./contexts/AuthContext";

// Importation du composant de protection des routes
import ProtectedRoute from "./components/ProtectedRoute";

// Importation des pages
import RegisterPage from "./pages/RegisterPage";
import LoginPage from "./pages/LoginPage";
import EventListPage from "./pages/EventListPage";
import CreateEventPage from "./pages/CreateEventPage";

/**
 * Composant App - Point d'entrée principal de l'application
 * Configure le routing et entoure l'application avec le AuthProvider
 */
function App() {
  return (
    // Provider d'authentification pour toute l'application
    <AuthProvider>
      {/* Router pour la navigation */}
      <BrowserRouter>
        <Routes>
          {/* Route racine : redirige vers /events */}
          <Route path="/" element={<Navigate to="/events" replace />} />

          {/* Routes publiques (authentification) */}
          <Route path="/register" element={<RegisterPage />} />
          <Route path="/login" element={<LoginPage />} />

          {/* Routes protégées (nécessitent une authentification) */}
          <Route
            path="/events"
            element={
              <ProtectedRoute>
                <EventListPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/events/create"
            element={
              <ProtectedRoute>
                <CreateEventPage />
              </ProtectedRoute>
            }
          />

          {/* Route 404 - Redirige vers la page d'accueil */}
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </BrowserRouter>
    </AuthProvider>
  );
}

export default App;

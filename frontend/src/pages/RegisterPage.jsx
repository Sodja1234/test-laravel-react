// Importation des hooks et composants nécessaires
import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import Button from '../components/ui/Button';
import Input from '../components/ui/Input';
import Card, { CardHeader, CardTitle, CardContent } from '../components/ui/Card';
import { UserPlus } from 'lucide-react';

/**
 * Page d'inscription - Permet à un nouvel utilisateur de créer un compte
 */
const RegisterPage = () => {
  // Hook pour la navigation
  const navigate = useNavigate();
  
  // Hook pour accéder à la fonction d'inscription du contexte
  const { register } = useAuth();

  // État pour les données du formulaire
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
  });

  // État pour les erreurs de validation
  const [errors, setErrors] = useState({});
  
  // État pour indiquer si la soumission est en cours
  const [loading, setLoading] = useState(false);

  /**
   * Gère les changements dans les champs du formulaire
   */
  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
    // Efface l'erreur du champ modifié
    if (errors[name]) {
      setErrors(prev => ({
        ...prev,
        [name]: ''
      }));
    }
  };

  /**
   * Gère la soumission du formulaire d'inscription
   */
  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setErrors({});

    try {
      // Appelle la fonction d'inscription du contexte
      await register(formData);
      
      // Redirige vers la liste des événements après inscription réussie
      navigate('/events');
    } catch (error) {
      // Gère les erreurs de validation retournées par l'API
      if (error.response?.data?.errors) {
        setErrors(error.response.data.errors);
      } else {
        // Erreur générale
        setErrors({
          general: error.response?.data?.message || 'Une erreur est survenue lors de l\'inscription.'
        });
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
      <div className="max-w-md w-full">
        {/* Carte contenant le formulaire */}
        <Card>
          <CardHeader>
            <div className="flex items-center justify-center mb-4">
              <UserPlus className="h-12 w-12 text-primary-600" />
            </div>
            <CardTitle className="text-center">Créer un compte</CardTitle>
            <p className="text-center text-sm text-gray-600 mt-2">
              Rejoignez Event Manager pour gérer vos événements
            </p>
          </CardHeader>

          <CardContent>
            {/* Affichage des erreurs générales */}
            {errors.general && (
              <div className="mb-4 p-3 bg-red-50 border border-red-200 rounded-md">
                <p className="text-sm text-red-600">{errors.general}</p>
              </div>
            )}

            {/* Formulaire d'inscription */}
            <form onSubmit={handleSubmit} className="space-y-4">
              {/* Champ Nom */}
              <Input
                label="Nom complet"
                type="text"
                name="name"
                value={formData.name}
                onChange={handleChange}
                error={errors.name?.[0]}
                required
                placeholder="John Doe"
              />

              {/* Champ Email */}
              <Input
                label="Adresse email"
                type="email"
                name="email"
                value={formData.email}
                onChange={handleChange}
                error={errors.email?.[0]}
                required
                placeholder="john@example.com"
              />

              {/* Champ Mot de passe */}
              <Input
                label="Mot de passe"
                type="password"
                name="password"
                value={formData.password}
                onChange={handleChange}
                error={errors.password?.[0]}
                required
                placeholder="Minimum 8 caractères"
              />

              {/* Champ Confirmation du mot de passe */}
              <Input
                label="Confirmer le mot de passe"
                type="password"
                name="password_confirmation"
                value={formData.password_confirmation}
                onChange={handleChange}
                required
                placeholder="Retapez votre mot de passe"
              />

              {/* Bouton de soumission */}
              <Button
                type="submit"
                className="w-full"
                disabled={loading}
              >
                {loading ? 'Inscription en cours...' : 'S\'inscrire'}
              </Button>
            </form>

            {/* Lien vers la page de connexion */}
            <div className="mt-6 text-center">
              <p className="text-sm text-gray-600">
                Vous avez déjà un compte ?{' '}
                <Link to="/login" className="text-primary-600 hover:text-primary-700 font-medium">
                  Se connecter
                </Link>
              </p>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  );
};

export default RegisterPage;

// Importation des hooks et composants nécessaires
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import eventService from '../services/eventService';
import guestService from '../services/guestService';
import Button from '../components/ui/Button';
import Input from '../components/ui/Input';
import Card, { CardHeader, CardTitle, CardContent } from '../components/ui/Card';
import Layout from '../components/Layout';
import { Calendar, Upload } from 'lucide-react';

/**
 * Page de création d'événement - Permet de créer un événement et d'importer des invités
 */
const CreateEventPage = () => {
  // Hook pour la navigation
  const navigate = useNavigate();

  // État pour les données du formulaire
  const [formData, setFormData] = useState({
    title: '',
    description: '',
    location: '',
    date: '',
    time: '',
  });

  // État pour le fichier Excel des invités
  const [guestFile, setGuestFile] = useState(null);

  // État pour les erreurs de validation
  const [errors, setErrors] = useState({});
  
  // État pour indiquer si la soumission est en cours
  const [loading, setLoading] = useState(false);
  
  // État pour le message de succès
  const [success, setSuccess] = useState('');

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
   * Gère la sélection du fichier Excel
   */
  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      // Vérifie le type de fichier
      const validTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
      if (!validTypes.includes(file.type) && !file.name.match(/\.(xlsx|xls|csv)$/)) {
        setErrors(prev => ({
          ...prev,
          file: 'Le fichier doit être au format Excel (.xlsx, .xls) ou CSV (.csv)'
        }));
        return;
      }
      setGuestFile(file);
      setErrors(prev => ({ ...prev, file: '' }));
    }
  };

  /**
   * Gère la soumission du formulaire
   */
  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setErrors({});
    setSuccess('');

    try {
      // Étape 1 : Créer l'événement
      const eventResponse = await eventService.createEvent(formData);
      const eventId = eventResponse.data.id;

      // Étape 2 : Importer les invités si un fichier est fourni
      if (guestFile) {
        try {
          await guestService.importGuests(eventId, guestFile);
          setSuccess('Événement créé avec succès ! Les invitations sont en cours d\'envoi.');
        } catch (importError) {
          // L'événement est créé mais l'import a échoué
          setSuccess('Événement créé, mais une erreur est survenue lors de l\'import des invités.');
          console.error('Erreur import:', importError);
        }
      } else {
        setSuccess('Événement créé avec succès !');
      }

      // Redirige vers la liste des événements après 2 secondes
      setTimeout(() => {
        navigate('/events');
      }, 2000);

    } catch (error) {
      // Gère les erreurs de validation
      if (error.response?.data?.errors) {
        setErrors(error.response.data.errors);
      } else {
        setErrors({
          general: error.response?.data?.message || 'Une erreur est survenue lors de la création de l\'événement.'
        });
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <Layout>
      <div className="max-w-2xl mx-auto">
        <Card>
          <CardHeader>
            <div className="flex items-center space-x-3 mb-2">
              <Calendar className="h-8 w-8 text-primary-600" />
              <CardTitle>Créer un événement</CardTitle>
            </div>
            <p className="text-sm text-gray-600">
              Remplissez les informations de votre événement et importez la liste des invités
            </p>
          </CardHeader>

          <CardContent>
            {/* Message de succès */}
            {success && (
              <div className="mb-6 p-4 bg-green-50 border border-green-200 rounded-md">
                <p className="text-sm text-green-600">{success}</p>
              </div>
            )}

            {/* Message d'erreur général */}
            {errors.general && (
              <div className="mb-6 p-4 bg-red-50 border border-red-200 rounded-md">
                <p className="text-sm text-red-600">{errors.general}</p>
              </div>
            )}

            {/* Formulaire de création */}
            <form onSubmit={handleSubmit} className="space-y-6">
              {/* Section : Informations de l'événement */}
              <div className="space-y-4">
                <h3 className="text-lg font-semibold text-gray-900">Informations de l'événement</h3>
                
                {/* Titre */}
                <Input
                  label="Titre de l'événement"
                  type="text"
                  name="title"
                  value={formData.title}
                  onChange={handleChange}
                  error={errors.title?.[0]}
                  required
                  placeholder="Ex: Conférence Tech 2026"
                />

                {/* Description */}
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Description
                  </label>
                  <textarea
                    name="description"
                    value={formData.description}
                    onChange={handleChange}
                    rows={4}
                    className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="Décrivez votre événement..."
                  />
                  {errors.description && (
                    <p className="mt-1 text-sm text-red-600">{errors.description[0]}</p>
                  )}
                </div>

                {/* Lieu */}
                <Input
                  label="Lieu"
                  type="text"
                  name="location"
                  value={formData.location}
                  onChange={handleChange}
                  error={errors.location?.[0]}
                  required
                  placeholder="Ex: Paris, France"
                />

                {/* Date et Heure sur la même ligne */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <Input
                    label="Date"
                    type="date"
                    name="date"
                    value={formData.date}
                    onChange={handleChange}
                    error={errors.date?.[0]}
                    required
                  />
                  
                  <Input
                    label="Heure"
                    type="time"
                    name="time"
                    value={formData.time}
                    onChange={handleChange}
                    error={errors.time?.[0]}
                    required
                  />
                </div>
              </div>

              {/* Section : Import des invités */}
              <div className="space-y-4 pt-6 border-t border-gray-200">
                <h3 className="text-lg font-semibold text-gray-900">Invités</h3>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Fichier Excel des invités (optionnel)
                  </label>
                  <div className="flex items-center space-x-4">
                    <label className="flex-1 cursor-pointer">
                      <div className="border-2 border-dashed border-gray-300 rounded-md p-6 text-center hover:border-primary-500 transition-colors">
                        <Upload className="h-8 w-8 text-gray-400 mx-auto mb-2" />
                        <p className="text-sm text-gray-600">
                          {guestFile ? guestFile.name : 'Cliquez pour sélectionner un fichier'}
                        </p>
                        <p className="text-xs text-gray-500 mt-1">
                          Formats acceptés : .xlsx, .xls, .csv
                        </p>
                      </div>
                      <input
                        type="file"
                        accept=".xlsx,.xls,.csv"
                        onChange={handleFileChange}
                        className="hidden"
                      />
                    </label>
                  </div>
                  {errors.file && (
                    <p className="mt-2 text-sm text-red-600">{errors.file}</p>
                  )}
                  
                  {/* Instructions pour le format du fichier */}
                  <div className="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-md">
                    <p className="text-sm text-blue-800 font-medium mb-2">
                      Format du fichier Excel :
                    </p>
                    <ul className="text-sm text-blue-700 space-y-1 list-disc list-inside">
                      <li>Colonne <strong>Nom</strong> : Nom complet de l'invité</li>
                      <li>Colonne <strong>Email</strong> : Adresse email de l'invité</li>
                    </ul>
                  </div>
                </div>
              </div>

              {/* Boutons d'action */}
              <div className="flex justify-end space-x-4 pt-6">
                <Button
                  type="button"
                  variant="outline"
                  onClick={() => navigate('/events')}
                  disabled={loading}
                >
                  Annuler
                </Button>
                <Button
                  type="submit"
                  disabled={loading}
                >
                  {loading ? 'Création en cours...' : 'Créer l\'événement'}
                </Button>
              </div>
            </form>
          </CardContent>
        </Card>
      </div>
    </Layout>
  );
};

export default CreateEventPage;

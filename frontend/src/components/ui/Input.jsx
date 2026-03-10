// Importation de l'utilitaire pour fusionner les classes CSS
import { cn } from '../../utils/cn';

/**
 * Composant Input réutilisable pour les formulaires
 * Basé sur le système de design Shadcn UI
 */
const Input = ({ 
  className,     // Classes CSS additionnelles
  type = 'text', // Type de l'input (text, email, password, etc.)
  error,         // Message d'erreur à afficher
  label,         // Label de l'input
  required,      // Indique si le champ est obligatoire
  ...props       // Autres props HTML de l'input
}) => {
  return (
    <div className="w-full">
      {/* Label si fourni */}
      {label && (
        <label className="block text-sm font-medium text-gray-700 mb-1">
          {label}
          {required && <span className="text-red-500 ml-1">*</span>}
        </label>
      )}
      
      {/* Input */}
      <input
        type={type}
        className={cn(
          // Classes de base pour l'input
          'w-full px-3 py-2 border rounded-md',
          'text-gray-900 placeholder-gray-400',
          'focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent',
          'transition-colors duration-200',
          // Styles conditionnels en cas d'erreur
          error 
            ? 'border-red-500 focus:ring-red-500' 
            : 'border-gray-300',
          // Classes personnalisées
          className
        )}
        {...props}
      />
      
      {/* Message d'erreur si présent */}
      {error && (
        <p className="mt-1 text-sm text-red-600">
          {error}
        </p>
      )}
    </div>
  );
};

export default Input;

// Importation de l'utilitaire pour fusionner les classes CSS
import { cn } from '../../utils/cn';

/**
 * Composant Card réutilisable pour afficher du contenu dans une carte
 * Basé sur le système de design Shadcn UI
 */
const Card = ({ 
  children,   // Le contenu de la carte
  className,  // Classes CSS additionnelles
  ...props    // Autres props HTML du div
}) => {
  return (
    <div
      className={cn(
        // Classes de base pour la carte
        'bg-white rounded-lg shadow-md border border-gray-200',
        'p-6',
        // Classes personnalisées
        className
      )}
      {...props}
    >
      {children}
    </div>
  );
};

/**
 * Composant CardHeader pour l'en-tête de la carte
 */
export const CardHeader = ({ children, className, ...props }) => {
  return (
    <div
      className={cn('mb-4', className)}
      {...props}
    >
      {children}
    </div>
  );
};

/**
 * Composant CardTitle pour le titre de la carte
 */
export const CardTitle = ({ children, className, ...props }) => {
  return (
    <h3
      className={cn('text-xl font-semibold text-gray-900', className)}
      {...props}
    >
      {children}
    </h3>
  );
};

/**
 * Composant CardContent pour le contenu principal de la carte
 */
export const CardContent = ({ children, className, ...props }) => {
  return (
    <div
      className={cn('text-gray-600', className)}
      {...props}
    >
      {children}
    </div>
  );
};

/**
 * Composant CardFooter pour le pied de page de la carte
 */
export const CardFooter = ({ children, className, ...props }) => {
  return (
    <div
      className={cn('mt-4 pt-4 border-t border-gray-200', className)}
      {...props}
    >
      {children}
    </div>
  );
};

export default Card;

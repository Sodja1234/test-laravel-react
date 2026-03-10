// Importation de l'utilitaire pour fusionner les classes CSS
import { cn } from '../../utils/cn';

/**
 * Composant Button réutilisable avec variantes de style
 * Basé sur le système de design Shadcn UI
 */
const Button = ({ 
  children,      // Le contenu du bouton
  variant = 'default', // La variante de style (default, outline, ghost, destructive)
  size = 'default',    // La taille du bouton (default, sm, lg)
  className,     // Classes CSS additionnelles
  disabled,      // État désactivé
  type = 'button', // Type du bouton (button, submit, reset)
  ...props       // Autres props HTML du bouton
}) => {
  // Définition des variantes de style avec Tailwind
  const variants = {
    default: 'bg-primary-600 text-white hover:bg-primary-700 active:bg-primary-800',
    outline: 'border-2 border-primary-600 text-primary-600 hover:bg-primary-50',
    ghost: 'text-primary-600 hover:bg-primary-50',
    destructive: 'bg-red-600 text-white hover:bg-red-700 active:bg-red-800',
  };

  // Définition des tailles avec Tailwind
  const sizes = {
    default: 'px-4 py-2 text-base',
    sm: 'px-3 py-1.5 text-sm',
    lg: 'px-6 py-3 text-lg',
  };

  return (
    <button
      type={type}
      disabled={disabled}
      className={cn(
        // Classes de base communes à tous les boutons
        'inline-flex items-center justify-center rounded-md font-medium',
        'transition-colors duration-200',
        'focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        // Applique la variante sélectionnée
        variants[variant],
        // Applique la taille sélectionnée
        sizes[size],
        // Applique les classes personnalisées
        className
      )}
      {...props}
    >
      {children}
    </button>
  );
};

export default Button;

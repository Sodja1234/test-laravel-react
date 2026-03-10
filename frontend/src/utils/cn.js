// Importation des utilitaires pour gérer les classes CSS
import { clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

/**
 * Fonction utilitaire pour fusionner les classes CSS avec Tailwind
 * Combine clsx (pour les conditions) et twMerge (pour éviter les conflits Tailwind)
 * 
 * @param {...any} inputs - Les classes CSS à fusionner
 * @returns {string} Les classes CSS fusionnées
 * 
 * Exemple d'utilisation :
 * cn('px-4 py-2', isActive && 'bg-blue-500', 'hover:bg-blue-600')
 */
export function cn(...inputs) {
  return twMerge(clsx(inputs));
}

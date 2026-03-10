/** @type {import('tailwindcss').Config} */
export default {
  // Définit les fichiers à scanner pour les classes Tailwind utilisées
  content: [
    "./index.html",           // Fichier HTML principal
    "./src/**/*.{js,ts,jsx,tsx}", // Tous les fichiers JS/JSX dans src
  ],
  theme: {
    extend: {
      // Extensions du thème par défaut de Tailwind
      colors: {
        // Palette de couleurs personnalisée pour l'application
        primary: {
          50: '#f0f9ff',
          100: '#e0f2fe',
          200: '#bae6fd',
          300: '#7dd3fc',
          400: '#38bdf8',
          500: '#0ea5e9',
          600: '#0284c7',
          700: '#0369a1',
          800: '#075985',
          900: '#0c4a6e',
        },
      },
      // Animations personnalisées
      animation: {
        'fade-in': 'fadeIn 0.3s ease-in-out',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0', transform: 'translateY(-10px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
    },
  },
  plugins: [], // Plugins Tailwind (peut être étendu avec @tailwindcss/forms, etc.)
}

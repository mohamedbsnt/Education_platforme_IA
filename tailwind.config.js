// tailwind.config.js

const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
  /* =====================================================
     CONTENT — Fichiers à scanner pour les classes Tailwind
  ===================================================== */
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
  ],

  /* =====================================================
     THEME — Configuration du design system
  ===================================================== */
  theme: {
    // Configuration du container pour qu'il soit centré par défaut
    container: {
      center: true,
      padding: {
        DEFAULT: '1rem',
        sm: '1.5rem',
        lg: '2rem',
      },
    },

    // 'extend' permet d'ajouter des valeurs au thème par défaut de Tailwind
    extend: {
      /* ===== Polices de caractères ===== */
      fontFamily: {
        // Utilise Poppins comme police par défaut, avec des polices de secours
        sans: ['Poppins', ...defaultTheme.fontFamily.sans],
      },

      /* ===== Palette de Couleurs Unifiée ===== */
      colors: {
        // Nouvelle palette FAD Academy (Bleu Ciel et Dégradés)
        'brand-primary': '#0284c7',       // Sky 600 (Bleu)
        'brand-primary-light': '#e0f2fe', // Sky 100 (Bleu très clair)
        'brand-gray-1': '#3A3A3A',         // Texte foncé
        'brand-gray-2': '#666666',         // Texte secondaire
        'brand-gray-3': '#B0B0B0',         // Prix barré
        'brand-green': '#0ea5e9',         // Sky 500 (Remplacement du vert en bleu)
        'brand-red': '#87ceeb',           // SkyBlue (Remplacement du rouge en bleu ciel)

        // Ancienne palette (gardée pour la compatibilité, mais remappée sur du bleu/cyan)
        'brand-orange': '#87ceeb',        // SkyBlue (Remappée vers bleu ciel au lieu d'orange)
        'brand-pink': '#0284c7',          // Sky 600

        // Couleurs spécifiques à TPT
        'tpt-green': '#0284c7',
        'tpt-green-hover': '#0369a1',

        // Nouvelles couleurs pour le Header V2 / UI
        'primary': '#0284c7',             // Bleu (Sky 600)
        'primary-hover': '#0369a1',       // Bleu foncé
        'primary-light': '#e0f2fe',       // Bleu très clair
        'secondary': '#87ceeb',           // Bleu ciel profond (SkyBlue #87ceeb) - Remplaçant de rouge/orange
        'surface': '#ffffff',             // Blanc
        'surface-alt': '#f8fafc',         // Gris très clair
        'textMain': '#1e293b',            // Gris foncé
      },

      /* ===== Ombres personnalisées ===== */
      boxShadow: {
        soft: '0 4px 20px rgba(0,0,0,0.06)',
      },
    },
  },

  /* =====================================================
     PLUGINS — Ajout de fonctionnalités à Tailwind
  ===================================================== */
  plugins: [
    require('@tailwindcss/forms'),      // Améliore le style des formulaires par défaut
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
     // Pour le formatage de texte (prose)
  ],
};

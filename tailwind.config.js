import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },

            // ═══════════════════════════════════════
            // CUSTOM COLORS — MedAware brand palette
            // ═══════════════════════════════════════
            colors: {
                brand: {
                    50:  '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                    950: '#022c22',
                },
            },

            // ═══════════════════════════════════════
            // BACKDROP BLUR — for glass effects
            // ═══════════════════════════════════════
            backdropBlur: {
                xs: '2px',
            },

            // ═══════════════════════════════════════
            // BOX SHADOWS — soft glass shadows
            // ═══════════════════════════════════════
            boxShadow: {
                'glass':       '0 8px 32px rgba(15, 23, 42, 0.06)',
                'glass-lg':    '0 12px 40px rgba(15, 23, 42, 0.10)',
                'glow-emerald':'0 0 24px rgba(16, 185, 129, 0.35)',
                'glow-teal':   '0 0 24px rgba(20, 184, 166, 0.35)',
            },

            // ═══════════════════════════════════════
            // ANIMATIONS — floating blobs & entrances
            // ═══════════════════════════════════════
            keyframes: {
                'float-slow': {
                    '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                    '50%':      { transform: 'translate(30px, -40px) scale(1.05)' },
                },
                'float-slower': {
                    '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                    '50%':      { transform: 'translate(-40px, 30px) scale(1.08)' },
                },
                'float-medium': {
                    '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                    '50%':      { transform: 'translate(20px, 20px) scale(1.03)' },
                },
                'fade-up': {
                    '0%':   { opacity: '0', transform: 'translateY(-10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'slide-up': {
                    '0%':   { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'shimmer': {
                    '0%':   { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '1' },
                    '50%':      { opacity: '0.6' },
                },
            },

            animation: {
                'float-slow':   'float-slow 20s ease-in-out infinite',
                'float-slower': 'float-slower 28s ease-in-out infinite',
                'float-medium': 'float-medium 24s ease-in-out infinite',
                'fade-up':      'fade-up 0.3s ease-out',
                'slide-up':     'slide-up 0.5s cubic-bezier(0.16, 1, 0.3, 1) backwards',
                'shimmer':      'shimmer 2.5s linear infinite',
                'pulse-soft':   'pulse-soft 2s ease-in-out infinite',
            },

            // ═══════════════════════════════════════
            // TRANSITION TIMING
            // ═══════════════════════════════════════
            transitionTimingFunction: {
                'smooth': 'cubic-bezier(0.16, 1, 0.3, 1)',
                'bounce-soft': 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
        },
    },

    plugins: [forms],
};
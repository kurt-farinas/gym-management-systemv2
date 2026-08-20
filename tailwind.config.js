import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Oswald"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                boiyets: {
                    yellow: '#FACC15',
                    gold: '#EAB308',
                    red: '#EF4444',
                    darkred: '#DC2626',
                },
                brand: {
                    50: '#fefce8',
                    100: '#fef9c3',
                    200: '#fef08a',
                    300: '#fde047',
                    400: '#facc15',
                    500: '#eab308',
                    600: '#ca8a04',
                    700: '#a16207',
                    800: '#854d0e',
                    900: '#713f12',
                },
            },
            keyframes: {
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                pulseSuccess: {
                    '0%': { boxShadow: '0 0 0 0 rgba(74, 222, 128, 0.5)' },
                    '70%': { boxShadow: '0 0 0 10px rgba(74, 222, 128, 0)' },
                    '100%': { boxShadow: '0 0 0 0 rgba(74, 222, 128, 0)' },
                },
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.35s ease-out both',
                'pulse-success': 'pulseSuccess 0.6s ease-out',
            },
        },
    },

    plugins: [forms],
};

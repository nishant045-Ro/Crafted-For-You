import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // Warm handmade palette
                cream: '#FDF8F3',
                parchment: '#F7EEE3',
                sand: '#EEDFCB',
                kraft: '#D9BE99',
                clay: {
                    50: '#FBF3EE',
                    100: '#F5E3D6',
                    200: '#E8C2A6',
                    300: '#D89C74',
                    400: '#C97B4E',
                    500: '#BC6236',
                    600: '#A64F2A',
                    700: '#8A3F22',
                    800: '#6E321D',
                    900: '#4E2416',
                },
                bark: {
                    50: '#F7F4F1',
                    100: '#EAE1D8',
                    200: '#D6C4B1',
                    300: '#BCA084',
                    400: '#9E7C5D',
                    500: '#846043',
                    600: '#6B4D37',
                    700: '#523A2B',
                    800: '#3D2C21',
                    900: '#2A1E17',
                },
                leaf: {
                    100: '#E4EEE2',
                    500: '#6E8B66',
                    600: '#5A7354',
                    700: '#475A43',
                },
            },

            fontFamily: {
                display: ['Georgia', 'Cambria', 'Times New Roman', 'serif'],
                sans: [
                    'ui-sans-serif',
                    'system-ui',
                    '-apple-system',
                    'Segoe UI',
                    'Roboto',
                    'Helvetica Neue',
                    'Arial',
                    ...defaultTheme.fontFamily.sans,
                ],
            },

            boxShadow: {
                soft: '0 2px 8px -2px rgba(74, 55, 40, 0.10), 0 8px 24px -8px rgba(74, 55, 40, 0.14)',
                lift: '0 4px 12px -4px rgba(74, 55, 40, 0.16), 0 18px 40px -12px rgba(74, 55, 40, 0.22)',
                inset: 'inset 0 1px 3px rgba(74, 55, 40, 0.10)',
            },

            borderRadius: {
                '4xl': '2rem',
            },

            backgroundImage: {
                'paper-grain':
                    "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3'/%3E%3C/filter%3E%3Crect width='120' height='120' filter='url(%23n)' opacity='0.045'/%3E%3C/svg%3E\")",
            },
        },
    },

    plugins: [forms],
};

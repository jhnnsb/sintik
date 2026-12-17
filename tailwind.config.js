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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: { 
                lav: {
                    50: '#F9F7FD',
                    100: '#F2EDFA',
                    200: '#E7DEF5',
                    300: '#D8CBEE',
                    400: '#C2B0E2',
                    500: '#AB96D3',
                    600: '#947DC0',
                    700: '#7A66A6',
                    800: '#625390',
                    900: '#3B3358',
                }
            }
        },
    },

    plugins: [forms],
};

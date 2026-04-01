import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    50: '#ebf8f0',
                    100: '#d2f2dc',
                    200: '#a8e7b8',
                    300: '#7ddc93',
                    400: '#59cf7b',
                    500: '#2fbe5f',
                    600: '#2ba556',
                    700: '#248c45',
                    800: '#1f7337',
                    900: '#185b2c',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};

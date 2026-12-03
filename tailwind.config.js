import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            screens: {
                xs: '420px',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // JRB green. Estimate from the console screenshots: confirm with the brand guide.
                jrb: {
                    DEFAULT: '#0a6b3a',
                    dark: '#07502c',
                    light: '#e7f4ec',
                    bright: '#3fbf7f', // readable green on dark surfaces
                },
                // Green-tinted dark surfaces for dark mode.
                ink: {
                    950: '#0b100e',
                    900: '#111816',
                    800: '#18211e',
                    700: '#25302c',
                    600: '#34413c',
                },
            },
        },
    },

    plugins: [forms],
};
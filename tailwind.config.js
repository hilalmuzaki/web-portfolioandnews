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
                sans: ['InterVariable', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                u_primary: '#12165C',
                u_secondary: '#0F4E77',
                u_third: '#7D26FF',
                u_dark_1: '#060821',
                u_dark_2: '#010103',
                u_light: '#F5FBFF',
                u_red_1: '#FF6B6B',
                u_red_2: '#B71C1C',
                u_red_hover_1: '#4d0b0b',
                u_green_1: '#00E676',
                u_green_2: '#2E7D32',
                u_green_hover_1: '#0e260f',
            }
        },
    },

    plugins: [
        forms,
        require('tailwind-scrollbar'),
    ],
};

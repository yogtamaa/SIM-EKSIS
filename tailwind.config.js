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
                eksis: {
                    navy: '#093c5d',
                    ink: '#00263e',
                    slate: '#42474e',
                    muted: '#72777e',
                    line: '#c2c7ce',
                    teal: '#4cb1b7',
                    cyan: '#5df8d8',
                    sky: '#a0d8ff',
                    ice: '#f1f7f9',
                    canvas: '#f9f9fc',
                    success: '#10c987',
                    warning: '#ffc107',
                },
            },
            borderRadius: {
                'eksis-input': '12px',
                'eksis-card': '20px',
                'eksis-panel': '24px',
                'eksis-hero': '40px',
            },
            boxShadow: {
                'eksis-card': '0 2px 4px rgba(9,60,93,0.04), 0 12px 24px rgba(9,60,93,0.08), 0 24px 48px rgba(9,60,93,0.02)',
                'eksis-panel': '0 25px 50px -12px rgba(0,0,0,0.25)',
                'eksis-soft': '0 10px 15px -3px rgba(0,0,0,0.10), 0 4px 6px -4px rgba(0,0,0,0.10)',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};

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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#3B6D11',
                'primary-dark': '#2D5016',
                secondary: '#639922',
                tertiary: '#EAF3DE',
                neutral: '#F8FAF5',
                'text-main': '#1A1A1A',
                'text-sub': '#6B7280',
                'text-muted': '#9CA3AF',
                'app-border': '#E5E7EB',
            },
            borderRadius: {
                btn: '0.5rem',
            },
        },
    },

    plugins: [forms],
};

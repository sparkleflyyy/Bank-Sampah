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
                primary: {
                    DEFAULT: '#3B6D11',
                    dark: '#2D5016',
                },
                secondary: {
                    DEFAULT: '#639922',
                },
                tertiary: {
                    DEFAULT: '#EAF3DE',
                },
                neutral: {
                    DEFAULT: '#F8FAF5',
                },
                text: {
                    main: '#1A1A1A',
                    sub: '#6B7280',
                    muted: '#9CA3AF',
                },
                app: {
                    border: '#E5E7EB',
                },
            },
            borderRadius: {
                btn: '0.5rem',
            },
        },
    },

    plugins: [forms],
};

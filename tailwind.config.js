import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
        './resources/js/**/*.js',
        './app/View/Components/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    red: '#EB1B21',
                    darkRed: '#B81217',
                    lightRed: '#FFF1F2',
                    softRed: '#FFE4E6',
                    dark: '#111827',
                    gray: '#4B5563',
                },
                'zipzap-red': '#EB1B21',
                'zipzap-redlight': '#FF3B41',
                'zipzap-green': '#25D366',
                'zipzap-dark': '#0f1115',
                'facebook': '#1877F2',
            },
            boxShadow: {
                'red-glow': '0 10px 35px -5px rgba(235, 27, 33, 0.28)',
                'red-soft': '0 12px 30px -8px rgba(235, 27, 33, 0.14)',
                'card': '0 10px 30px -10px rgba(17, 24, 39, 0.08)',
            },
            animation: {
                marquee: 'marquee 40s linear infinite',
                float: 'float 6s ease-in-out infinite',
            },
            keyframes: {
                marquee: {
                    '0%': { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
            },
        },
    },

    plugins: [forms],
};

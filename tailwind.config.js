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
                heading: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    900: '#163D2B',
                    800: '#205438',
                    600: '#438B5D',
                    100: '#EAF2EC',
                    DEFAULT: '#205438',
                },
                farmer: {
                    700: '#526F35',
                    500: '#6B9B45',
                    100: '#EAF0E2',
                    DEFAULT: '#526F35',
                },
                trader: {
                    800: '#245C83',
                    500: '#3478A8',
                    100: '#EAF2FA',
                    DEFAULT: '#245C83',
                },
                neutral: {
                    900: '#202923',
                    700: '#46514A',
                    500: '#737D75',
                    200: '#E4E8E3',
                    50: '#F5F7F4',
                    0: '#FFFFFF',
                },
                success: '#23834B',
                warning: '#B7791F',
                error: '#C43D3D',
                info: '#3478B9',
            },
        },
    },

    plugins: [forms],
};

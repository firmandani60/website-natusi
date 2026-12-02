import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                natusi: {
                    950: '#071128',
                    900: '#0D1E45',
                    800: '#16316E',
                    700: '#1E4396',
                    600: '#2563EB',
                    brand: '#C84B31',
                    light: '#F4F7FC',
                    navy: '#091843',
                    navyLight: '#0B1D51',
                    navyHover: '#132869',
                    royal: '#2563EB',
                    royalDark: '#1D4ED8',
                    ice: '#F4F7FC',
                    cardBorder: '#E6ECF5',
                },
            },
        },
    },
    plugins: [],
};

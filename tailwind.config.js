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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                bg: 'rgb(var(--bg-rgb) / <alpha-value>)',
                surface: {
                    DEFAULT: 'rgb(var(--surface-rgb) / <alpha-value>)',
                    2: 'rgb(var(--surface-2-rgb) / <alpha-value>)',
                },
                border: 'rgb(var(--border-rgb) / <alpha-value>)',
                ink: 'rgb(var(--ink-rgb) / <alpha-value>)',
                muted: 'rgb(var(--muted-rgb) / <alpha-value>)',
                brand: {
                    50: 'rgb(var(--blue-50-rgb) / <alpha-value>)',
                    400: 'rgb(var(--blue-400-rgb) / <alpha-value>)',
                    500: 'rgb(var(--blue-500-rgb) / <alpha-value>)',
                    600: 'rgb(var(--blue-600-rgb) / <alpha-value>)',
                },
                hero: {
                    lavender: 'rgb(var(--lavender-rgb) / <alpha-value>)',
                    sky: 'rgb(var(--sky-rgb) / <alpha-value>)',
                    blush: 'rgb(var(--blush-rgb) / <alpha-value>)',
                },
                status: {
                    ok: 'var(--ok)',
                    'ok-bg': 'var(--ok-bg)',
                    warn: 'var(--warn)',
                    'warn-bg': 'var(--warn-bg)',
                    bad: 'var(--bad)',
                    'bad-bg': 'var(--bad-bg)',
                    info: 'var(--info)',
                    'info-bg': 'var(--info-bg)',
                    neutral: 'var(--neutral)',
                    'neutral-bg': 'var(--neutral-bg)',
                },
            },
            borderRadius: {
                pill: '9999px',
                card: '24px',
                mini: '14px',
                input: '12px',
                micro: '8px',
            },
            boxShadow: {
                card: 'var(--shadow-card)',
                nav: 'var(--shadow-nav)',
                float: 'var(--shadow-float)',
            },
            maxWidth: {
                container: '1200px',
                nav: '960px',
            },
            transitionTimingFunction: {
                smooth: 'var(--ease-out)',
            },
        },
    },

    plugins: [forms],
};

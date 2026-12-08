import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Livewire/**/*.php',
        './app/Http/Livewire/**/*.php',
    ],
    safelist: [
        { pattern: /^(bg|text|border|ring)-(teal|navy|red|green|amber|blue|purple|slate|emerald)-(50|100|200|300|400|500|600|700|800|900|950)$/ },
        { pattern: /^badge-(hadir|alpha|izin|sakit|terlambat|aktif|nonaktif)$/ },
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', 'DM Sans', ...defaultTheme.fontFamily.sans],
                display: ['Plus Jakarta Sans', 'Figtree', 'DM Sans', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                primary: '#2563eb',
                secondary: '#0ea5e9',
                accent: '#00b4a6',
                navy: {
                    50: '#eef3fb',
                    100: '#d4e1f4',
                    200: '#aac3e8',
                    300: '#7da2d8',
                    400: '#5580c4',
                    500: '#2e5daf',
                    600: '#1e3a5f',
                    700: '#172d4a',
                    800: '#0f1e32',
                    900: '#0a1628',
                    950: '#05091a',
                },
                teal: {
                    50: '#e6fdf9',
                    100: '#b3f5ec',
                    200: '#66ebda',
                    300: '#1adbc5',
                    400: '#00c4b0',
                    500: '#00b4a6',
                    600: '#009990',
                    700: '#007d76',
                    800: '#006159',
                    900: '#004540',
                },
            },
            boxShadow: {
                card: '0 1px 3px 0 rgb(0 0 0 / 0.08), 0 1px 2px -1px rgb(0 0 0 / 0.08)',
                'card-hover': '0 10px 25px -5px rgb(0 0 0 / 0.12), 0 4px 6px -4px rgb(0 0 0 / 0.08)',
                'inner-glow': 'inset 0 2px 4px 0 rgb(0 0 0 / 0.06)',
                teal: '0 4px 14px 0 rgba(0, 180, 166, 0.35)',
                navy: '0 4px 14px 0 rgba(30, 58, 95, 0.35)',
            },
            animation: {
                'fade-in': 'fadeIn 0.3s ease-out both',
                'fade-up': 'fadeUp 0.4s ease-out both',
                'slide-right': 'slideRight 0.3s ease-out both',
                'slide-down': 'slideDown 0.3s ease-out both',
                'spin-slow': 'spin 3s linear infinite',
                'pulse-slow': 'pulse 3s ease-in-out infinite',
                'bounce-soft': 'bounceSoft 2s ease-in-out infinite',
                shimmer: 'shimmer 1.5s infinite',
                shake: 'shake 0.5s ease-in-out',
                float: 'float 3s ease-in-out infinite',
                scan: 'scanMove 2s ease-in-out infinite',
            },
            keyframes: {
                fadeIn: { from: { opacity: '0' }, to: { opacity: '1' } },
                fadeUp: { from: { opacity: '0', transform: 'translateY(16px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                slideRight: { from: { opacity: '0', transform: 'translateX(-16px)' }, to: { opacity: '1', transform: 'translateX(0)' } },
                slideDown: { from: { opacity: '0', transform: 'translateY(-12px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                bounceSoft: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-6px)' } },
                float: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-8px)' } },
                scanMove: { '0%,100%': { top: '0%' }, '50%': { top: '100%' } },
                shake: {
                    '0%,100%': { transform: 'translateX(0)' },
                    '15%,45%,75%': { transform: 'translateX(-6px)' },
                    '30%,60%,90%': { transform: 'translateX(6px)' },
                },
            },
            backgroundImage: {
                'gradient-navy': 'linear-gradient(135deg, #0f1e32 0%, #1e3a5f 100%)',
                'gradient-teal': 'linear-gradient(135deg, #00b4a6 0%, #009990 100%)',
                'gradient-app': 'linear-gradient(135deg, #0f1e32 0%, #1e3a5f 60%, #006159 100%)',
                'grid-dots': 'radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px)',
            },
        },
    },

    plugins: [forms, typography],
};

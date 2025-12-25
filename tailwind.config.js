import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class', // Enable class-based dark mode

    theme: {
        // Custom breakpoints for responsive design
        screens: {
            'xs': '475px',
            'sm': '640px',
            'md': '768px',
            'lg': '1024px',
            'xl': '1280px',
            '2xl': '1536px',
        },
        
        // Custom container configuration
        container: {
            center: true,
            padding: {
                DEFAULT: '1rem',
                sm: '1.5rem',
                lg: '2rem',
            },
            screens: {
                sm: '640px',
                md: '768px',
                lg: '1024px',
                xl: '1280px',
                '2xl': '1440px',
            },
        },

        extend: {
            // Custom color palette
            colors: {
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                    950: '#172554',
                },
                secondary: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#fb923c',
                    500: '#f97316',
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#7c2d12',
                    950: '#431407',
                },
                neutral: {
                    50: '#f9fafb',
                    100: '#f3f4f6',
                    200: '#e5e7eb',
                    300: '#d1d5db',
                    400: '#9ca3af',
                    500: '#6b7280',
                    600: '#4b5563',
                    700: '#374151',
                    800: '#1f2937',
                    900: '#111827',
                    950: '#030712',
                },
            },

            // Enhanced font families with better fallbacks
            fontFamily: {
                sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                serif: ['Merriweather', 'Georgia', 'Times New Roman', 'Times', 'serif'],
                mono: ['JetBrains Mono', 'Fira Code', 'SF Mono', 'Monaco', 'Cascadia Code', 'Roboto Mono', 'Consolas', 'Courier New', 'monospace'],
            },

            // Enhanced font sizes with optimal line heights for readability
            fontSize: {
                'xs': ['0.75rem', { lineHeight: '1.5', letterSpacing: '0.025em' }],
                'sm': ['0.875rem', { lineHeight: '1.5', letterSpacing: '0.025em' }],
                'base': ['1rem', { lineHeight: '1.625', letterSpacing: '0em' }],
                'lg': ['1.125rem', { lineHeight: '1.625', letterSpacing: '0em' }],
                'xl': ['1.25rem', { lineHeight: '1.5', letterSpacing: '-0.025em' }],
                '2xl': ['1.5rem', { lineHeight: '1.4', letterSpacing: '-0.025em' }],
                '3xl': ['1.875rem', { lineHeight: '1.3', letterSpacing: '-0.025em' }],
                '4xl': ['2.25rem', { lineHeight: '1.25', letterSpacing: '-0.05em' }],
                '5xl': ['3rem', { lineHeight: '1.2', letterSpacing: '-0.05em' }],
                '6xl': ['3.75rem', { lineHeight: '1.1', letterSpacing: '-0.05em' }],
                '7xl': ['4.5rem', { lineHeight: '1.1', letterSpacing: '-0.05em' }],
                '8xl': ['6rem', { lineHeight: '1', letterSpacing: '-0.05em' }],
            },

            // Enhanced line heights for better readability
            lineHeight: {
                'none': '1',
                'tight': '1.25',
                'snug': '1.375',
                'normal': '1.5',
                'relaxed': '1.625',
                'loose': '2',
                'reading': '1.7',    // Optimal for long-form content
                'heading': '1.2',    // Tight for headings
                'ui': '1.4',         // UI elements
            },

            // Enhanced letter spacing
            letterSpacing: {
                'tighter': '-0.05em',
                'tight': '-0.025em',
                'normal': '0em',
                'wide': '0.025em',
                'wider': '0.05em',
                'widest': '0.1em',
            },

            // Custom spacing scale
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },

            // Custom border radius
            borderRadius: {
                'xl': '0.75rem',
                '2xl': '1rem',
                '3xl': '1.5rem',
            },

            // Custom box shadows
            boxShadow: {
                'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                'medium': '0 4px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                'large': '0 10px 50px -12px rgba(0, 0, 0, 0.25)',
            },

            // Custom animation durations
            transitionDuration: {
                '400': '400ms',
            },

            // Custom z-index values
            zIndex: {
                '60': '60',
                '70': '70',
                '80': '80',
                '90': '90',
                '100': '100',
            },
        },
    },

    plugins: [
        forms,
        // Custom plugin for design system utilities
        function({ addUtilities, addComponents, theme }) {
            // Add custom utilities
            addUtilities({
                '.text-balance': {
                    'text-wrap': 'balance',
                },
                '.text-pretty': {
                    'text-wrap': 'pretty',
                },
                // Layout utilities
                '.items-start': {
                    'align-items': 'flex-start',
                },
                '.items-center': {
                    'align-items': 'center',
                },
                '.items-end': {
                    'align-items': 'flex-end',
                },
                '.justify-start': {
                    'justify-content': 'flex-start',
                },
                '.justify-center': {
                    'justify-content': 'center',
                },
                '.justify-end': {
                    'justify-content': 'flex-end',
                },
                '.justify-between': {
                    'justify-content': 'space-between',
                },
            });

            // Add custom components
            addComponents({
                '.container-fluid': {
                    width: '100%',
                    maxWidth: '1440px',
                    marginLeft: 'auto',
                    marginRight: 'auto',
                    paddingLeft: theme('spacing.4'),
                    paddingRight: theme('spacing.4'),
                    '@screen sm': {
                        paddingLeft: theme('spacing.6'),
                        paddingRight: theme('spacing.6'),
                    },
                    '@screen lg': {
                        paddingLeft: theme('spacing.8'),
                        paddingRight: theme('spacing.8'),
                    },
                },
                '.container-enhanced': {
                    width: '100%',
                    maxWidth: '1440px',
                    marginLeft: 'auto',
                    marginRight: 'auto',
                    paddingLeft: theme('spacing.4'),
                    paddingRight: theme('spacing.4'),
                    '@screen xs': {
                        paddingLeft: theme('spacing.5'),
                        paddingRight: theme('spacing.5'),
                    },
                    '@screen sm': {
                        paddingLeft: theme('spacing.6'),
                        paddingRight: theme('spacing.6'),
                    },
                    '@screen lg': {
                        paddingLeft: theme('spacing.8'),
                        paddingRight: theme('spacing.8'),
                    },
                    '@screen xl': {
                        paddingLeft: theme('spacing.10'),
                        paddingRight: theme('spacing.10'),
                    },
                },
                '.grid-responsive': {
                    display: 'grid',
                    gap: theme('spacing.6'),
                    gridTemplateColumns: '1fr',
                    '@screen sm': {
                        gridTemplateColumns: 'repeat(2, 1fr)',
                        gap: theme('spacing.8'),
                    },
                    '@screen lg': {
                        gridTemplateColumns: 'repeat(3, 1fr)',
                    },
                },
            });
        }
    ],
};

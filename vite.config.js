import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/admin.css',
                'resources/css/admin-forms.css',
                'resources/js/app.js',
                'resources/js/admin.js',
                'resources/js/simple-ui.js'
            ],
            refresh: true,
        }),
    ],
    build: {
        // Optimize bundle sizes
        rollupOptions: {
            output: {
                manualChunks: {
                    // Vendor chunk for third-party libraries
                    vendor: ['alpinejs'],
                },
                // Optimize asset naming for better caching
                assetFileNames: (assetInfo) => {
                    const info = assetInfo.name.split('.');
                    const ext = info[info.length - 1];
                    if (/png|jpe?g|svg|gif|tiff|bmp|ico/i.test(ext)) {
                        return `images/[name]-[hash][extname]`;
                    }
                    if (/woff2?|eot|ttf|otf/i.test(ext)) {
                        return `fonts/[name]-[hash][extname]`;
                    }
                    return `assets/[name]-[hash][extname]`;
                },
                chunkFileNames: 'js/[name]-[hash].js',
                entryFileNames: 'js/[name]-[hash].js',
            },
        },
        // Enable minification and compression
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,
                drop_debugger: true,
            },
        },
        // Optimize CSS
        cssMinify: true,
        // Generate source maps for production debugging
        sourcemap: false,
        // Set chunk size warning limit
        chunkSizeWarningLimit: 1000,
    },
    // Enable compression
    server: {
        compress: true,
    },
});

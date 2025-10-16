import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        // Otimizações para produção
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true, // Remove console.log em produção
                drop_debugger: true,
            },
        },
        rollupOptions: {
            output: {
                // Separar chunks para melhor cache
                manualChunks: {
                    vendor: ['bootstrap'],
                },
            },
        },
        // Configurações de chunk
        chunkSizeWarningLimit: 1000,
        cssCodeSplit: true,
    },
    server: {
        // Configurações para desenvolvimento
        hmr: {
            overlay: false,
        },
    },
    // Otimizações de CSS
    css: {
        devSourcemap: false,
    },
});

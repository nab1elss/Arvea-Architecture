import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            publicDirectory: '../backend/public',
            buildDirectory: 'build',
            input: ['src/css/app.css', 'src/js/app.js'],
            refresh: ['../backend/resources/views/**'],
        }),
        tailwindcss(),
    ],
    build: {
        emptyOutDir: true,
    },
    server: {
        watch: {
            ignored: ['../backend/storage/framework/views/**'],
        },
    },
});

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/dashboard.css',
                'resources/js/dashboard-main.js',
                'resources/js/dashboard-pompiste.js',
                'resources/js/vente-form.js',
                'resources/js/vente-edit-form.js',
                'resources/js/document-form.js',
                'resources/js/document-dropdown.js',
            ],
            refresh: true,
        }),
    ],
});

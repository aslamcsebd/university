import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/student-id-card.css',
                'resources/css/university.css',
                'resources/js/university.js',
            ],
            refresh: true,
        }),
    ],
});

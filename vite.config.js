import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
// Remove: import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // Ensure this array contains ALL of your entry assets
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        // Remove: tailwindcss(), 
    ],
});
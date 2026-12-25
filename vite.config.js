import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Yrsa', {
                    weights: [700],
                    optimizedFallbacks: false,
                }),
                bunny('Commissioner', {
                    weights: [400, 600, 700],
                    optimizedFallbacks: false,
                }),
                bunny('Source Code Pro', {
                    weights: [500],
                    optimizedFallbacks: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});

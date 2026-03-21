import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
        // host: '0.0.0.0',  // Allow external access
        // port: 5173,
        // https: false,
        // hmr: {
        //     host: '172.20.10.12',  // Replace with your actual IP
        //     protocol: 'ws',
        // },
    },
});

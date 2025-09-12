import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        // host: true,
        // port: 5173,
        // cors: true,
        // Ensure client (and HMR) use the machine IP so phones can load assets
        // origin: 'http://192.168.1.7:5173',
        // hmr: {
        //     host: '192.168.1.7',
        //     protocol: 'ws',
        //     port: 5173,
        // },
    },
});
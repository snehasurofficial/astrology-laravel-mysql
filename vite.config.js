import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/live-class-room.js',
                'resources/js/livewire-modals.v3.js',
            ],
            refresh: true,
        }),
    ],
});

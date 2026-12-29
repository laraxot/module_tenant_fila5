import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// Modulo senza asset sorgente (#1298 round5): nessun asset sorgente css/js (solo svg/img e viste Filament).
// `npm run build` lo dichiara e passa; il gate bin/check-asset-builds.py
// fallisce se compaiono sorgenti css/js non vuote senza input qui.
export default defineConfig({
    plugins: [
        laravel({
            input: [],
            refresh: true,
        }),
    ],
});

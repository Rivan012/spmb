import { createInertiaApp } from '@inertiajs/svelte';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import '../css/app.css';

createInertiaApp({
    resolve: name => resolvePageComponent(`./Pages/${name}.svelte`, import.meta.glob('./Pages/**/*.svelte')),
});

// Theme persistence
const saved = localStorage.getItem('spmb-theme') || 'light';
document.documentElement.setAttribute('data-theme', saved);

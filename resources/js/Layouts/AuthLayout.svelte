<script>
    import { page } from '@inertiajs/svelte';
    import { onMount } from 'svelte';

    let { children, title = 'SPMB' } = $props();
    let theme = $state('light');

    onMount(() => {
        theme = localStorage.getItem('spmb-theme') || 'light';
        document.documentElement.setAttribute('data-theme', theme);
    });

    function toggleTheme() {
        theme = theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('spmb-theme', theme);
        document.documentElement.setAttribute('data-theme', theme);
    }
</script>

<svelte:head>
    <title>{title} - SPMB</title>
</svelte:head>

<div class="auth-page">
    <button class="auth-theme-toggle" onclick={toggleTheme} title="Toggle tema" aria-label="Ganti tema">
        {#if theme === 'dark'}
            <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        {:else}
            <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        {/if}
    </button>

    {@render children()}
</div>

<style>
    .auth-page {
        min-height: 100vh;
        display: flex;
        background: var(--page-bg);
        color: var(--text-body);
        width: 100%;
    }
    .auth-theme-toggle {
        position: fixed;
        top: 1rem;
        right: 1rem;
        z-index: 100;
        width: 36px;
        height: 36px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: var(--card-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--text-muted);
    }
    .auth-theme-toggle:focus-visible {
        outline: 2px solid var(--color-primary);
        outline-offset: 1px;
    }
    @media (max-width: 768px) {
        .auth-page { display: block; }
    }
</style>

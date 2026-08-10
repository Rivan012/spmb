<script>
    import { page, Link, router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';

    let { children, title = 'SPMB' } = $props();

    let sidebarOpen = $state(false);
    let theme = $state('light');

    let auth = $derived(page.props.auth);
    let flash = $derived(page.props.flash);
    let user = $derived(auth?.user);
    let roleSlugs = $derived(user?.role_slugs || []);

    onMount(() => {
        theme = localStorage.getItem('spmb-theme') || 'light';
        document.documentElement.setAttribute('data-theme', theme);
    });

    $effect(() => {
        if (typeof document !== 'undefined') {
            if (sidebarOpen) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
    });

    function toggleTheme() {
        theme = theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('spmb-theme', theme);
        document.documentElement.setAttribute('data-theme', theme);
    }

    function toggleSidebar() {
        sidebarOpen = !sidebarOpen;
    }

    function closeSidebar() {
        sidebarOpen = false;
    }

    function handleLogout() {
        closeSidebar();
        router.post('/logout');
    }

    function isRole(...slugs) {
        return slugs.some(s => roleSlugs.includes(s));
    }
</script>

<svelte:head>
    <title>{title} - SPMB</title>
</svelte:head>

<div class="app-layout">
    {#if user}
        <!-- Sidebar overlay for mobile -->
        <!-- svelte-ignore a11y_click_events_have_key_events -->
        <!-- svelte-ignore a11y_no_static_element_interactions -->
        <div class="sidebar-overlay" class:active={sidebarOpen} onclick={closeSidebar} aria-hidden="true"></div>

        <!-- Sidebar Drawer -->
        <aside class="sidebar" class:open={sidebarOpen} role="navigation" aria-label="Menu utama">
            <div class="sidebar-header">
                <Link href="/dashboard" class="sidebar-brand" onclick={closeSidebar}>
                    <div class="sidebar-brand-mark">S</div>
                    <div>
                        <div class="sidebar-brand-name">SPMB</div>
                        <div class="sidebar-brand-sub">Penerimaan Siswa Baru</div>
                    </div>
                </Link>
                <button type="button" class="sidebar-close-btn" onclick={closeSidebar} aria-label="Tutup menu">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-section-label">Menu Utama</div>
                <Link href="/dashboard" class="sidebar-link {page.url === '/dashboard' ? 'active' : ''}" onclick={closeSidebar}>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </Link>
                <Link href="/cek-kelulusan" class="sidebar-link {page.url.startsWith('/cek-kelulusan') ? 'active' : ''}" onclick={closeSidebar}>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Cek Kelulusan
                </Link>

                {#if isRole('calon-siswa')}
                    <Link href="/biodata" class="sidebar-link {page.url.startsWith('/biodata') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Biodata Saya
                    </Link>
                    <Link href="/nilai" class="sidebar-link {page.url.startsWith('/nilai') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Nilai Rapor
                    </Link>
                    <Link href="/dokumen" class="sidebar-link {page.url.startsWith('/dokumen') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Unggah Dokumen
                    </Link>
                    <Link href="/pendaftaran" class="sidebar-link {page.url.startsWith('/pendaftaran') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        Gelombang & Jalur
                    </Link>
                {/if}

                {#if isRole('admin', 'panitia')}
                    <div class="sidebar-section-label">Verifikasi</div>
                    <Link href="/admin/verifikasi" class="sidebar-link {page.url.startsWith('/admin/verifikasi') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Verifikasi Berkas
                    </Link>
                {/if}

                {#if isRole('admin')}
                    <div class="sidebar-section-label">Administrasi</div>
                    <Link href="/admin/waves" class="sidebar-link {page.url.startsWith('/admin/waves') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Kelola Gelombang
                    </Link>
                    <Link href="/admin/majors" class="sidebar-link {page.url.startsWith('/admin/majors') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h5m-5 0V10m0 0H9m3 0h3m-3 4H9m3 0h3"/></svg>
                        Kelola Jurusan
                    </Link>
                    <Link href="/admin/document-types" class="sidebar-link {page.url.startsWith('/admin/document-types') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Syarat Dokumen
                    </Link>
                    <Link href="/admin/users" class="sidebar-link {page.url.startsWith('/admin/users') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Kelola User
                    </Link>
                    <Link href="/admin/roles" class="sidebar-link {page.url.startsWith('/admin/roles') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Roles & Permissions
                    </Link>
                    <Link href="/admin/announcements" class="sidebar-link {page.url.startsWith('/admin/announcements') ? 'active' : ''}" onclick={closeSidebar}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.75"
                                d="M11.25 4.5L18 8.25V15.75L11.25 19.5V4.5ZM11.25 7.5H7.5A2.25 2.25 0 005.25 9.75v4.5A2.25 2.25 0 007.5 16.5h3.75M18 10.5h1.5a1.5 1.5 0 011.5 1.5v0a1.5 1.5 0 01-1.5 1.5H18M8.25 16.5l1.5 3"
                            />
                        </svg>
                        Kelola Pengumuman
                    </Link>
                {/if}
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-avatar">
                        {user.name.substring(0, 2).toUpperCase()}
                    </div>
                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{user.name}</div>
                        <div class="sidebar-user-roles">
                            {user.roles?.map(r => r.name).join(', ') || 'Calon Siswa'}
                        </div>
                    </div>
                </div>
                <div class="sidebar-controls">
                    <button type="button" class="sidebar-ctrl-btn" onclick={toggleTheme} title="Ganti tema" aria-label="Ganti tema">
                        {#if theme === 'dark'}
                            <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Terang</span>
                        {:else}
                            <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                            <span>Gelap</span>
                        {/if}
                    </button>
                    <button type="button" class="sidebar-ctrl-btn logout-btn" onclick={handleLogout} aria-label="Keluar dari akun">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </div>
            </div>
        </aside>
    {/if}

    <div class="main-wrapper" class:no-sidebar={!user}>
        {#if user}
            <!-- Mobile Header Bar (Placed INSIDE main-wrapper on top) -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="topbar-toggle" onclick={toggleSidebar} aria-label="Buka menu navigasi" aria-expanded={sidebarOpen}>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <Link href="/dashboard" class="topbar-brand">
                        <div class="topbar-brand-mark">S</div>
                        <span class="topbar-brand-text">SPMB</span>
                    </Link>
                </div>
                <div class="topbar-right">
                    <button type="button" class="topbar-icon-btn" onclick={toggleTheme} aria-label="Ganti tema">
                        {#if theme === 'dark'}
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        {:else}
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        {/if}
                    </button>
                    <div class="topbar-avatar">
                        {user.name.substring(0, 2).toUpperCase()}
                    </div>
                </div>
            </header>
        {/if}

        <main class="page-content">
            {#if flash?.success}
                <div class="flash-msg flash-success">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {flash.success}
                </div>
            {/if}
            {#if flash?.error}
                <div class="flash-msg flash-error">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    {flash.error}
                </div>
            {/if}

            {@render children()}
        </main>
    </div>
</div>

<style>
    .app-layout {
        min-height: 100vh;
        display: flex;
        width: 100%;
        background-color: var(--page-bg);
        color: var(--text-body);
        position: relative;
    }

    .sidebar {
        width: 260px;
        height: 100vh;
        height: 100dvh;
        background: var(--card-bg);
        border-right: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 60;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
    }
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        text-decoration: none;
    }
    .sidebar-brand-mark {
        width: 32px; height: 32px;
        background: var(--color-primary);
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 0.875rem; flex-shrink: 0;
    }
    .sidebar-brand-name { font-weight: 700; font-size: 1rem; color: var(--text-primary); line-height: 1; }
    .sidebar-brand-sub { font-size: 0.6875rem; color: var(--text-muted); line-height: 1.3; }

    .sidebar-close-btn {
        display: none;
        width: 32px; height: 32px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: transparent;
        color: var(--text-muted);
        align-items: center; justify-content: center;
        cursor: pointer;
    }
    .sidebar-close-btn svg { width: 18px; height: 18px; }

    .sidebar-nav {
        flex: 1;
        padding: 1rem 0.75rem;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        min-height: 0;
    }
    .sidebar-section-label { font-size: 0.6875rem; font-weight: 600; color: var(--text-muted); padding: 0.5rem 0.625rem 0.375rem; margin-top: 0.75rem; text-transform: uppercase; }
    .sidebar-section-label:first-child { margin-top: 0; }

    :global(a.sidebar-link) {
        display: flex; align-items: center; gap: 0.625rem;
        padding: 0.625rem; border-radius: 6px; text-decoration: none;
        font-size: 0.8125rem; font-weight: 500; color: var(--text-body);
        transition: background-color 0.15s ease, color 0.15s ease; min-height: 40px;
    }
    :global(a.sidebar-link:hover) { background: var(--card-bg-alt); color: var(--text-primary); }
    :global(a.sidebar-link.active) { background: var(--color-primary); color: #fff; }
    :global(a.sidebar-link svg) { width: 18px; height: 18px; flex-shrink: 0; color: var(--text-muted); }
    :global(a.sidebar-link.active svg) { color: #fff; }

    .sidebar-footer { border-top: 1px solid var(--border-color); padding: 0.875rem 0.75rem; background: var(--card-bg); margin-top: auto; }
    .sidebar-user { display: flex; align-items: center; gap: 0.625rem; padding: 0.375rem 0.5rem; border-radius: 6px; }
    .sidebar-avatar { width: 32px; height: 32px; border-radius: 6px; background: var(--color-primary); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 0.6875rem; flex-shrink: 0; }
    .sidebar-user-info { flex: 1; min-width: 0; }
    .sidebar-user-name { font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sidebar-user-roles { font-size: 0.6875rem; color: var(--text-muted); line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .sidebar-controls { display: flex; gap: 0.375rem; margin-top: 0.625rem; }
    .sidebar-ctrl-btn {
        flex: 1; display: flex; align-items: center; justify-content: center; gap: 0.375rem;
        padding: 0.5rem 0.25rem; min-height: 36px; border-radius: 4px;
        border: 1px solid var(--border-color); background: transparent;
        color: var(--text-muted); font-size: 0.75rem; font-weight: 500;
        font-family: 'Inter', sans-serif; cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .sidebar-ctrl-btn:hover { border-color: var(--border-strong); color: var(--text-primary); background: var(--card-bg-alt); }
    .sidebar-ctrl-btn:focus-visible { outline: 2px solid var(--color-primary); outline-offset: 1px; }
    .sidebar-ctrl-btn svg { width: 14px; height: 14px; flex-shrink: 0; }
    .sidebar-ctrl-btn.logout-btn:hover { border-color: #b91c1c; color: #b91c1c; }

    .main-wrapper { flex: 1; margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column; width: calc(100% - 260px); max-width: 100%; }
    .main-wrapper.no-sidebar { margin-left: 0; width: 100%; }

    .topbar {
        display: none; align-items: center; justify-content: space-between;
        padding: 0.625rem 1rem; border-bottom: 1px solid var(--border-color);
        background: var(--nav-bg); backdrop-filter: blur(8px);
        position: sticky; top: 0; z-index: 40; width: 100%;
    }
    .topbar-left { display: flex; align-items: center; gap: 0.75rem; }
    .topbar-right { display: flex; align-items: center; gap: 0.625rem; }
    .topbar-brand { display: flex; align-items: center; gap: 0.5rem; text-decoration: none; }
    .topbar-brand-mark { width: 28px; height: 28px; background: var(--color-primary); border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 0.75rem; }
    .topbar-brand-text { font-weight: 700; font-size: 0.9375rem; color: var(--text-primary); }
    .topbar-toggle { min-width: 40px; min-height: 40px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-primary); cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .topbar-toggle:focus-visible { outline: 2px solid var(--color-primary); outline-offset: 1px; }
    .topbar-toggle svg { width: 20px; height: 20px; }
    .topbar-icon-btn { width: 36px; height: 36px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); display: flex; align-items: center; justify-content: center; cursor: pointer; }
    .topbar-icon-btn svg { width: 18px; height: 18px; }
    .topbar-avatar { width: 32px; height: 32px; border-radius: 6px; background: var(--color-primary); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 0.6875rem; flex-shrink: 0; }

    .page-content { flex: 1; padding: 2rem; max-width: 1100px; width: 100%; margin: 0 auto; }
    .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 55; opacity: 0; transition: opacity 0.25s ease; }
    .sidebar-overlay.active { display: block; opacity: 1; }

    .flash-msg { padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.8125rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; }
    .flash-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .flash-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    :global(html[data-theme='dark']) .flash-success { background: rgba(5, 150, 105, 0.1); color: #6ee7b7; border-color: rgba(5, 150, 105, 0.25); }
    :global(html[data-theme='dark']) .flash-error { background: rgba(239, 68, 68, 0.1); color: #fca5a5; border-color: rgba(239, 68, 68, 0.25); }
    .flash-msg svg { width: 16px; height: 16px; flex-shrink: 0; }

    @media (max-width: 1024px) { .page-content { padding: 1.5rem; } }
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); box-shadow: none; }
        .sidebar.open { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,0.2); }
        .sidebar-close-btn { display: flex; }
        .main-wrapper { margin-left: 0; width: 100%; }
        .topbar { display: flex; }
        .page-content { padding: 1rem; }
    }
    @media (max-width: 480px) { .page-content { padding: 0.875rem; } }
</style>

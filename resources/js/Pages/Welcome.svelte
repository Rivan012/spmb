<script>
    import { Link, page } from '@inertiajs/svelte';

    let { announcements = [] } = $props();

    let auth = $derived(page.props.auth);
    let user = $derived(auth?.user);
</script>

<svelte:head>
    <title>SPMB SMK - Sistem Penerimaan Siswa Baru</title>
</svelte:head>

<div class="welcome-container">
    <header class="navbar">
        <div class="nav-brand">
            <div class="brand-logo">S</div>
            <span class="brand-name">SPMB SMK</span>
        </div>
        <div class="nav-actions">
            <Link href="/cek-kelulusan" class="btn btn-outline" style="border-color:#2563eb;color:#2563eb">🔍 Cek Kelulusan</Link>
            {#if user}
                <Link href="/dashboard" class="btn btn-primary">Dashboard</Link>
            {:else}
                <Link href="/login" class="btn btn-outline">Masuk</Link>
                <Link href="/register" class="btn btn-primary">Daftar Sekarang</Link>
            {/if}
        </div>
    </header>

    <main class="hero-section">
        <div class="hero-content">
            <span class="badge">Tahun Ajaran 2026/2027</span>
            <h1>Penerimaan Siswa Baru Online</h1>
            <p>Daftarkan diri Anda ke SMK Pilihan secara mudah, cepat, dan transparan melalui portal resmi SPMB Online.</p>
            <div class="hero-buttons">
                <Link href="/cek-kelulusan" class="btn btn-outline btn-lg" style="border-color:#2563eb;color:#2563eb">🎓 Cek Hasil Kelulusan</Link>
                {#if user}
                    <Link href="/dashboard" class="btn btn-primary btn-lg">Buka Dashboard Pendaftaran &rarr;</Link>
                {:else}
                    <Link href="/register" class="btn btn-primary btn-lg">Mulai Pendaftaran &rarr;</Link>
                {/if}
            </div>
        </div>
    </main>

    {#if announcements && announcements.length > 0}
        <section class="announcements-section">
            <div class="section-container">
                <h2 class="section-title">Pengumuman Terbaru</h2>
                <div class="announcements-grid">
                    {#each announcements as item}
                        <div class="announcement-card">
                            <div class="anc-header">
                                <h3 class="anc-title">{item.title}</h3>
                                <span class="anc-date">{new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}</span>
                            </div>
                            <p class="anc-content">{item.content}</p>
                            {#if item.file_url}
                                <div class="anc-attachment-landing">
                                    {#if item.file_name && /\.(jpg|jpeg|png|gif|webp)$/i.test(item.file_name)}
                                        <div class="anc-img-landing-box">
                                            <img src={item.file_url} alt={item.file_name} class="anc-img-landing" />
                                        </div>
                                    {/if}
                                    <a href={item.file_url} target="_blank" download={item.file_name} class="anc-file-link-landing">
                                        <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        Unduh Berkas: <strong>{item.file_name}</strong>
                                    </a>
                                </div>
                            {/if}
                        </div>
                    {/each}
                </div>
            </div>
        </section>
    {/if}

    <footer class="footer">
        <p>&copy; 2026 SPMB SMK. Hak Cipta Dilindungi.</p>
    </footer>
</div>

<style>
    .welcome-container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background: var(--page-bg);
        color: var(--text-body);
    }
    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 2rem;
        border-bottom: 1px solid var(--border-color);
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
    }
    .nav-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .brand-logo {
        width: 36px; height: 36px;
        background: var(--color-primary);
        color: white;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1rem;
    }
    .brand-name {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .nav-actions {
        display: flex;
        gap: 0.75rem;
    }
    .hero-section {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4rem 2rem;
        text-align: center;
    }
    .hero-content {
        max-width: 680px;
    }
    .badge {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        background: var(--card-bg-alt);
        border: 1px solid var(--border-color);
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--color-primary);
        margin-bottom: 1.5rem;
    }
    h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    p {
        font-size: 1.0625rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 2rem;
    }
    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn {
        padding: 0.625rem 1.25rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-lg {
        padding: 0.875rem 1.75rem;
        font-size: 0.9375rem;
    }
    .btn-primary {
        background: var(--color-primary);
        color: white;
    }
    .btn-primary:hover { opacity: 0.92; }
    .btn-outline {
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        background: var(--card-bg);
    }
    .btn-outline:hover {
        background: var(--card-bg-alt);
        border-color: var(--border-strong);
    }
    .announcements-section {
        padding: 2.5rem 2rem;
        background: var(--card-bg-alt);
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }
    .section-container {
        max-width: 900px;
        margin: 0 auto;
    }
    .section-title {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1.25rem;
        text-align: center;
    }
    .announcements-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .announcement-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 1.25rem;
        border-left: 4px solid var(--color-primary);
    }
    .anc-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
        gap: 0.5rem;
    }
    .anc-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .anc-date {
        font-size: 0.75rem;
        color: var(--text-muted);
        white-space: nowrap;
    }
    .anc-content {
        font-size: 0.875rem;
        color: var(--text-body);
        line-height: 1.6;
        margin: 0;
        white-space: pre-wrap;
    }
    .anc-attachment-landing {
        margin-top: 0.75rem;
        padding-top: 0.625rem;
        border-top: 1px dashed var(--border-color);
    }
    .anc-img-landing-box {
        max-width: 320px;
        margin-bottom: 0.5rem;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }
    .anc-img-landing {
        width: 100%;
        height: auto;
        display: block;
    }
    .anc-file-link-landing {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--color-primary);
        text-decoration: none;
    }
    .anc-file-link-landing:hover {
        text-decoration: underline;
    }
    .footer {
        padding: 1.5rem 2rem;
        text-align: center;
        font-size: 0.8125rem;
        color: var(--text-muted);
        border-top: 1px solid var(--border-color);
    }
    @media (max-width: 640px) {
        h1 { font-size: 1.875rem; }
        .hero-section { padding: 2rem 1rem; }
    }
</style>

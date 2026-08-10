<script>
    import { useForm, Link } from '@inertiajs/svelte';
    import AuthLayout from '../../Layouts/AuthLayout.svelte';

    let form = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    function submit(e) {
        e.preventDefault();
        form.post('/register');
    }
</script>

<AuthLayout title="Daftar">
    <div class="auth-left">
        <div class="auth-left-content">
            <div class="auth-left-logo">S</div>
            <h1>Bergabung Sekarang</h1>
            <p>Daftarkan diri Anda sebagai calon siswa baru dan mulai proses pendaftaran.</p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:18px;height:18px;color:white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span>Formulir pendaftaran online</span>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:18px;height:18px;color:white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <span>Notifikasi status pendaftaran</span>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:18px;height:18px;color:white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <span>Data aman dan terenkripsi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-wrapper">
            <div class="auth-form-header">
                <h2>Buat Akun Baru</h2>
                <p>Isi data di bawah untuk mendaftar sebagai calon siswa</p>
            </div>

            <form onsubmit={submit}>
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" bind:value={form.name} class="form-input" class:error={form.errors.name} placeholder="Masukkan nama lengkap" required>
                    {#if form.errors.name}<div class="form-error">{form.errors.name}</div>{/if}
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" bind:value={form.email} class="form-input" class:error={form.errors.email} placeholder="nama@email.com" required>
                    {#if form.errors.email}<div class="form-error">{form.errors.email}</div>{/if}
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" bind:value={form.password} class="form-input" class:error={form.errors.password} placeholder="Minimal 8 karakter" required>
                    {#if form.errors.password}<div class="form-error">{form.errors.password}</div>{/if}
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" bind:value={form.password_confirmation} class="form-input" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn-primary" disabled={form.processing} style="margin-top: 0.5rem">
                    {form.processing ? 'Memproses...' : 'Daftar Sekarang'}
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun?
                <Link href="/login">Masuk di sini</Link>
            </div>
        </div>
    </div>
</AuthLayout>

<style>
    .auth-left { flex: 1; background: var(--color-primary); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 3rem; color: white; }
    .auth-left-content { max-width: 360px; }
    .auth-left-logo { width: 48px; height: 48px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; font-size: 1.25rem; font-weight: 700; }
    .auth-left h1 { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
    .auth-left p { font-size: 0.875rem; opacity: 0.8; line-height: 1.5; margin-bottom: 2rem; }
    .auth-features { display: flex; flex-direction: column; gap: 0.875rem; }
    .auth-feature { display: flex; align-items: center; gap: 0.625rem; font-size: 0.8125rem; opacity: 0.9; }

    .auth-right { flex: 1; display: flex; align-items: center; justify-content: center; padding: 2rem; }
    .auth-form-wrapper { width: 100%; max-width: 380px; }
    .auth-form-header { margin-bottom: 1.75rem; }
    .auth-form-header h2 { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .auth-form-header p { font-size: 0.8125rem; color: var(--text-muted); }

    .form-group { margin-bottom: 1.125rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.875rem; font-family: 'Inter', sans-serif; transition: border-color 0.15s ease; }
    .form-input:focus { border-color: var(--color-primary); outline: 2px solid var(--color-primary); outline-offset: 1px; }
    .form-input.error { border-color: #b91c1c; }
    .form-error { font-size: 0.75rem; color: #b91c1c; margin-top: 0.25rem; }

    .btn-primary { width: 100%; padding: 0.6875rem 1.25rem; border: none; border-radius: 6px; background: var(--color-primary); color: white; font-size: 0.875rem; font-weight: 600; font-family: 'Inter', sans-serif; cursor: pointer; transition: opacity 0.15s ease; }
    .btn-primary:hover { opacity: 0.92; }

    .auth-footer { text-align: center; margin-top: 1.5rem; font-size: 0.8125rem; color: var(--text-muted); }
    .auth-footer :global(a) { color: var(--color-primary); text-decoration: none; font-weight: 600; }
    .auth-footer :global(a:hover) { text-decoration: underline; }

    @media (max-width: 768px) { .auth-left { display: none; } .auth-right { min-height: 100vh; } }
</style>

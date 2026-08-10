<script>
    import { useForm, Link } from '@inertiajs/svelte';
    import AuthLayout from '../../Layouts/AuthLayout.svelte';

    let form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    function submit(e) {
        e.preventDefault();
        form.post('/login');
    }
</script>

<AuthLayout title="Login">
    <div class="auth-left">
        <div class="auth-left-content">
            <div class="auth-left-logo">S</div>
            <h1>SPMB Online</h1>
            <p>Sistem Penerimaan Siswa Baru: Portal pendaftaran terpadu.</p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:18px;height:18px;color:white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span>Sistem keamanan berlapis</span>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:18px;height:18px;color:white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span>Proses pendaftaran cepat</span>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:18px;height:18px;color:white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <span>Monitoring real-time</span>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-wrapper">
            <div class="auth-form-header">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <form onsubmit={submit}>
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email"
                           id="email"
                           bind:value={form.email}
                           class="form-input"
                           class:error={form.errors.email}
                           placeholder="nama@email.com"
                           required>
                    {#if form.errors.email}
                        <div class="form-error">{form.errors.email}</div>
                    {/if}
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password"
                           id="password"
                           bind:value={form.password}
                           class="form-input"
                           class:error={form.errors.password}
                           placeholder="Masukkan password"
                           required>
                    {#if form.errors.password}
                        <div class="form-error">{form.errors.password}</div>
                    {/if}
                </div>

                <div class="form-checkbox-row">
                    <label class="form-checkbox-label">
                        <input type="checkbox" bind:checked={form.remember}>
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn-primary" disabled={form.processing}>
                    {form.processing ? 'Memproses...' : 'Masuk'}
                </button>
            </form>

            <div class="auth-footer">
                Belum punya akun?
                <Link href="/register">Daftar sekarang</Link>
            </div>
        </div>
    </div>
</AuthLayout>

<style>
    .auth-left {
        flex: 1;
        background: var(--color-primary);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 3rem;
        color: white;
    }
    .auth-left-content { max-width: 360px; }
    .auth-left-logo {
        width: 48px; height: 48px;
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1.5rem; font-size: 1.25rem; font-weight: 700;
    }
    .auth-left h1 { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; line-height: 1.3; }
    .auth-left p { font-size: 0.875rem; opacity: 0.8; line-height: 1.5; margin-bottom: 2rem; }
    .auth-features { display: flex; flex-direction: column; gap: 0.875rem; }
    .auth-feature { display: flex; align-items: center; gap: 0.625rem; font-size: 0.8125rem; opacity: 0.9; }

    .auth-right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    .auth-form-wrapper { width: 100%; max-width: 380px; }
    .auth-form-header { margin-bottom: 1.75rem; }
    .auth-form-header h2 { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .auth-form-header p { font-size: 0.8125rem; color: var(--text-muted); }

    .form-group { margin-bottom: 1.125rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input {
        width: 100%; padding: 0.625rem 0.875rem;
        border: 1px solid var(--border-color); border-radius: 6px;
        background: var(--card-bg); color: var(--text-body);
        font-size: 0.875rem; font-family: 'Inter', sans-serif;
        transition: border-color 0.15s ease;
    }
    .form-input:focus { border-color: var(--color-primary); outline: 2px solid var(--color-primary); outline-offset: 1px; }
    .form-input.error { border-color: #b91c1c; }
    .form-error { font-size: 0.75rem; color: #b91c1c; margin-top: 0.25rem; }

    .form-checkbox-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }
    .form-checkbox-label { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: var(--text-body); cursor: pointer; }
    .form-checkbox-label input { width: 16px; height: 16px; accent-color: var(--color-primary); }

    .btn-primary {
        width: 100%; padding: 0.6875rem 1.25rem; border: none; border-radius: 6px;
        background: var(--color-primary); color: white; font-size: 0.875rem; font-weight: 600;
        font-family: 'Inter', sans-serif; cursor: pointer; transition: opacity 0.15s ease;
    }
    .btn-primary:hover { opacity: 0.92; }

    .auth-footer { text-align: center; margin-top: 1.5rem; font-size: 0.8125rem; color: var(--text-muted); }
    .auth-footer :global(a) { color: var(--color-primary); text-decoration: none; font-weight: 600; }
    .auth-footer :global(a:hover) { text-decoration: underline; }

    @media (max-width: 768px) {
        .auth-left { display: none; }
        .auth-right { min-height: 100vh; }
    }
</style>

<script>
    import AppLayout from '../Layouts/AppLayout.svelte';
    import CountdownTimer from '../Components/CountdownTimer.svelte';
    import { useForm, Link } from '@inertiajs/svelte';

    let {
        registration_number = '',
        nisn = '',
        birth_date = '',
        result = null,
        searched = false,
        upcomingSchedule = null
    } = $props();

    let searchForm = useForm({
        registration_number: registration_number || '',
        nisn: nisn || '',
        birth_date: birth_date || '',
    });

    let isScheduleLocked = $state(!!(upcomingSchedule && !upcomingSchedule.is_visible));

    function handleExpire() {
        isScheduleLocked = false;
    }

    function handleSearch(e) {
        e.preventDefault();
        searchForm.get('/cek-kelulusan', { preserveState: true });
    }
</script>

<AppLayout title="Cek Pengumuman Kelulusan">
    <div class="result-check-container">
        <!-- Header -->
        <div class="page-header text-center">
            <h1 class="page-title">Pencarian Hasil Seleksi & Kelulusan SPMB</h1>
            <p class="page-desc">
                {#if isScheduleLocked}
                    Pengumuman kelulusan seleksi penerimaan siswa baru belum dibuka. Silakan tunggu hingga hitung mundur selesai.
                {:else}
                    Masukkan kombinasi No. Registrasi, NISN, dan Tanggal Lahir Anda sesuai data pendaftaran.
                {/if}
            </p>
        </div>

        {#if isScheduleLocked}
            <!-- LOCKED BANNER & COUNTDOWN -->
            <div class="schedule-locked-box">
                <div class="locked-header">
                    <span class="lock-badge">🔒 PENGUMUMAN DITUTUP</span>
                    <h2>Pengumuman Hasil Seleksi {upcomingSchedule.wave_name} Belum Dibuka</h2>
                    <p>Form pencarian kelulusan akan terbuka secara otomatis setelah hitung mundur di bawah ini selesai.</p>
                </div>

                <CountdownTimer
                    targetDate={upcomingSchedule.result_start_at}
                    title="HITUNG MUNDUR PEMBUKAAN PENGUMUMAN"
                    onExpire={handleExpire}
                />
            </div>
        {:else}
            <!-- 3-FIELD SEARCH FORM BOX (VISIBLE WHEN OPEN) -->
            <div class="search-card">
                <div class="search-card-header">
                    <span class="search-card-badge">Portal Seleksi Resmi</span>
                    <h3>Pencarian Data Kelulusan</h3>
                </div>

                <form onsubmit={handleSearch} class="search-form-grid">
                    <!-- Field 1: No. Registrasi -->
                    <div class="form-group">
                        <label for="reg_num" class="form-label">1. Nomor Registrasi *</label>
                        <div class="input-wrapper">
                            <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                            <input
                                type="text"
                                id="reg_num"
                                bind:value={searchForm.registration_number}
                                class="search-input"
                                placeholder="contoh: REG-2026-0001"
                                required
                            >
                        </div>
                    </div>

                    <!-- Field 2: NISN -->
                    <div class="form-group">
                        <label for="f_nisn" class="form-label">2. NISN (10 Digit) *</label>
                        <div class="input-wrapper">
                            <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-4 0h4"/></svg>
                            <input
                                type="text"
                                id="f_nisn"
                                bind:value={searchForm.nisn}
                                class="search-input"
                                placeholder="contoh: 0012345678"
                                required
                            >
                        </div>
                    </div>

                    <!-- Field 3: Tanggal Lahir -->
                    <div class="form-group">
                        <label for="f_dob" class="form-label">3. Tanggal Lahir *</label>
                        <div class="input-wrapper">
                            <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <input
                                type="date"
                                id="f_dob"
                                bind:value={searchForm.birth_date}
                                class="search-input"
                                required
                            >
                        </div>
                    </div>

                    <div class="search-btn-wrapper">
                        <button type="submit" class="btn-search-lg" disabled={searchForm.processing}>
                            🔍 Periksa Hasil Kelulusan &rarr;
                        </button>
                    </div>
                </form>
            </div>
        {/if}

        <!-- Search Results Section -->
        {#if searched}
            {#if result}
                <!-- Case 1: Result Schedule is LOCKED (Not yet opened) -->
                {#if !result.is_result_visible}
                    <div class="result-card locked-card">
                        <div class="locked-icon">🔒</div>
                        <h2 class="locked-title">Pengumuman Kelulusan Belum Dibuka</h2>
                        <p class="locked-desc">
                            Status pendaftaran untuk <strong>{result.student_name}</strong> (No: {result.registration_number}) pada <strong>{result.wave_name}</strong> telah ada, namun hasil kelulusan baru akan dibuka sesuai jadwal berikut:
                        </p>

                        {#if result.result_start_at}
                            <CountdownTimer
                                targetDate={result.result_start_at}
                                title="Hitung Mundur Hasil Seleksi {result.wave_name}"
                            />
                        {/if}
                    </div>

                <!-- Case 2: Result Schedule IS OPEN -> SHOW ACCEPTED / REJECTED (SNBP/SNBT style) -->
                {:else if result.status === 'accepted'}
                    <div class="result-card accepted-snbp-card">
                        <div class="snbp-badge">✓ DITERIMA</div>
                        <div class="snbp-header">
                            <h2 class="snbp-title">🎉 SELAMAT! ANDA DINYATAKAN LOLOS SELEKSI</h2>
                            <p class="snbp-sub">Penerimaan Siswa Baru Gelombang {result.wave_name}</p>
                        </div>

                        <div class="student-info-grid">
                            <div class="info-item">
                                <span class="info-lbl">NAMA SISWA</span>
                                <span class="info-val">{result.student_name}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-lbl">NO. REGISTRASI / NISN</span>
                                <span class="info-val mono">{result.registration_number} / {result.nisn}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-lbl">TANGGAL LAHIR</span>
                                <span class="info-val">{result.birth_date}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-lbl">PROGRAM / JURUSAN KEAHLIAN</span>
                                <span class="info-val highlight">{result.major_name} ({result.major_code})</span>
                            </div>
                        </div>

                        {#if result.notes}
                            <div class="snbp-notes">
                                <strong>Pesan Panitia:</strong> {result.notes}
                            </div>
                        {/if}

                        <div class="snbp-footer">
                            <p>Silakan login ke akun Anda untuk mengunduh dan mencetak Kartu Bukti Kelulusan / Daftar Ulang.</p>
                            <Link href="/login" class="btn-snbp-action">Login Akun Siswa &rarr;</Link>
                        </div>
                    </div>

                {:else if result.status === 'rejected'}
                    <div class="result-card rejected-snbp-card">
                        <div class="snbp-badge red-badge">✕ BELUM LOLOS</div>
                        <div class="snbp-header">
                            <h2 class="snbp-title" style="color:#991b1b">MOHON MAAF, ANDA DINYATAKAN BELUM LOLOS SELEKSI</h2>
                            <p class="snbp-sub">Pendaftaran pada Gelombang {result.wave_name}</p>
                        </div>

                        <div class="student-info-grid">
                            <div class="info-item">
                                <span class="info-lbl">NAMA SISWA</span>
                                <span class="info-val">{result.student_name}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-lbl">NO. REGISTRASI</span>
                                <span class="info-val mono">{result.registration_number}</span>
                            </div>
                        </div>

                        {#if result.notes}
                            <div class="snbp-notes" style="background:#fff1f2;border-color:#fecdd3;color:#9f1239">
                                <strong>Catatan Panitia:</strong> {result.notes}
                            </div>
                        {/if}

                        <div class="snbp-footer">
                            <p>Jangan berkecil hati! Anda masih memiliki kesempatan untuk mendaftar pada Gelombang Pendaftaran berikutnya.</p>
                            <Link href="/pendaftaran" class="btn-snbp-action" style="background:#dc2626">Daftar Gelombang Selanjutnya &rarr;</Link>
                        </div>
                    </div>

                {:else}
                    <div class="result-card pending-card">
                        <div class="locked-icon">⏳</div>
                        <h2 class="locked-title">Pendaftaran Masih Dalam Proses Verifikasi</h2>
                        <p class="locked-desc">
                            Pendaftaran atas nama <strong>{result.student_name}</strong> ({result.registration_number}) sedang dalam proses verifikasi berkas oleh panitia. Silakan cek kembali secara berkala.
                        </p>
                    </div>
                {/if}

            {:else}
                <div class="empty-result-card">
                    <div class="empty-icon">🔍</div>
                    <h3>Data Tidak Ditemukan</h3>
                    <p>Kombinasi <strong>No. Registrasi</strong>, <strong>NISN</strong>, dan <strong>Tanggal Lahir</strong> tidak cocok dengan data pendaftaran manapun. Pastikan seluruh data yang dimasukkan sudah tepat.</p>
                </div>
            {/if}
        {/if}
    </div>
</AppLayout>

<style>
    .result-check-container { max-width: 720px; margin: 0 auto; padding: 1rem 0; }

    .text-center { text-align: center; }
    .page-header { margin-bottom: 1.5rem; }
    .page-title { font-size: 1.5rem; font-weight: 800; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.875rem; color: var(--text-muted); margin-top: 0.375rem; }

    .search-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    .search-card-header { margin-bottom: 1.25rem; text-align: center; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.75rem; }
    .search-card-badge { display: inline-block; font-size: 0.6875rem; font-weight: 800; background: var(--color-primary); color: white; padding: 0.15rem 0.5rem; border-radius: 4px; text-transform: uppercase; margin-bottom: 0.375rem; }
    .search-card-header h3 { font-size: 1.125rem; font-weight: 800; color: var(--text-primary); margin: 0; }

    .search-form-grid { display: flex; flex-direction: column; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; }
    .form-label { font-size: 0.8125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.375rem; }

    .input-wrapper { position: relative; }
    .field-icon { position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--text-muted); }
    .search-input { width: 100%; padding: 0.75rem 0.875rem 0.75rem 2.5rem; border: 1px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-primary); font-size: 0.875rem; font-weight: 500; }
    .search-input:focus { border-color: var(--color-primary); outline: none; box-shadow: 0 0 0 2px rgba(21, 35, 106, 0.15); }

    .search-btn-wrapper { margin-top: 0.5rem; }
    .btn-search-lg { width: 100%; padding: 0.875rem; border-radius: 8px; background: var(--color-primary); color: white; border: none; font-size: 0.9375rem; font-weight: 800; cursor: pointer; transition: all 0.15s ease; }
    .btn-search-lg:hover { background: #0e194d; }

    .schedule-locked-box { background: var(--card-bg); border: 2px dashed var(--border-color); border-radius: 12px; padding: 1.75rem; text-align: center; margin-bottom: 1.5rem; }
    .locked-header h2 { font-size: 1.25rem; font-weight: 800; color: var(--text-primary); margin: 0.5rem 0 0.25rem; }
    .locked-header p { font-size: 0.875rem; color: var(--text-muted); max-width: 520px; margin: 0 auto 1rem; }
    .lock-badge { display: inline-block; background: #fef3c7; color: #92400e; font-size: 0.75rem; font-weight: 800; padding: 0.25rem 0.75rem; border-radius: 20px; letter-spacing: 0.5px; }

    .result-card { background: var(--card-bg); border-radius: 12px; padding: 1.75rem; margin-top: 1.5rem; border: 1px solid var(--border-color); position: relative; overflow: hidden; }

    /* Locked & Pending Cards */
    .locked-card, .pending-card { text-align: center; background: #fffbeb; border-color: #fde68a; }
    .locked-icon { font-size: 2.5rem; margin-bottom: 0.5rem; }
    .locked-title { font-size: 1.125rem; font-weight: 800; color: #92400e; margin-bottom: 0.5rem; }
    .locked-desc { font-size: 0.875rem; color: #78350f; max-width: 540px; margin: 0 auto 1rem; }

    /* Accepted SNBP Style Card */
    .accepted-snbp-card { background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%); border: 2px solid #059669; }
    .rejected-snbp-card { background: linear-gradient(180deg, #fff5f5 0%, #ffffff 100%); border: 2px solid #dc2626; }

    .snbp-badge { display: inline-block; background: #059669; color: white; font-weight: 800; font-size: 0.75rem; padding: 0.25rem 0.75rem; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.75rem; }
    .red-badge { background: #dc2626; }

    .snbp-title { font-size: 1.25rem; font-weight: 800; color: #065f46; margin: 0; }
    .snbp-sub { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .student-info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 1.25rem 0; padding: 1rem; background: var(--card-bg-alt); border-radius: 8px; border: 1px solid var(--border-color); }
    @media (max-width: 540px) { .student-info-grid { grid-template-columns: 1fr; } }

    .info-lbl { display: block; font-size: 0.6875rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.25rem; }
    .info-val { font-size: 0.875rem; font-weight: 700; color: var(--text-primary); }
    .info-val.mono { font-family: monospace; color: var(--color-primary); }
    .info-val.highlight { color: #059669; font-weight: 800; }

    .snbp-notes { padding: 0.75rem 1rem; background: #d1fae5; border-radius: 6px; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.8125rem; margin-bottom: 1.25rem; }

    .snbp-footer { text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem; margin-top: 1.25rem; }
    .snbp-footer p { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 0.75rem; }

    :global(.btn-snbp-action) { display: inline-flex; align-items: center; justify-content: center; padding: 0.625rem 1.25rem; border-radius: 6px; background: #059669; color: white; font-size: 0.875rem; font-weight: 700; text-decoration: none; }

    .empty-result-card { background: var(--card-bg); border: 1px dashed var(--border-color); border-radius: 12px; padding: 2.5rem; text-align: center; margin-top: 1.5rem; }
    .empty-icon { font-size: 2.5rem; margin-bottom: 0.5rem; }
    .empty-result-card h3 { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .empty-result-card p { font-size: 0.8125rem; color: var(--text-muted); max-width: 440px; margin: 0 auto; }
</style>

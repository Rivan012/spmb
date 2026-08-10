<script>
    import AppLayout from '../../Layouts/AppLayout.svelte';
    import { Link } from '@inertiajs/svelte';

    let {
        user = {},
        roles = [],
        allPermissions = {},
        studentProfile = null,
        latestRegistration = null,
        isResultVisible = false,
        stats = {},
        announcements = [],
        recentUsers = []
    } = $props();

    let isCalonSiswa = $derived(roles.includes('calon-siswa'));
</script>

<AppLayout title="Dashboard">
    <!-- Header -->
    <div class="dash-header">
        <div>
            <h1 class="dash-greeting">Selamat datang, {user.name}</h1>
            <p class="dash-date">Dashboard Portal Penerimaan Siswa Baru SMK</p>
        </div>
        <div class="user-roles-badge">
            {#each user.roles || [] as role}
                <span class="role-badge-item" style="background: {role.color}0D; border-color: {role.color}33; color: {role.color}">
                    <span style="width:4px;height:4px;border-radius:50%;background:{role.color};display:inline-block"></span>
                    {role.name}
                </span>
            {/each}
        </div>
    </div>

    <!-- PENGUMUMAN UNTUK SEMUA ROLE -->
    {#if announcements && announcements.length > 0}
        <div class="dash-card announcement-dash-card">
            <h2 class="dash-card-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.684A1.761 1.761 0 013 12c0-.737.456-1.368 1.107-1.625l2.428-.972M16 12a4 4 0 01-8 0m8 0a4 4 0 00-8 0"/></svg>
                Pengumuman Resmi SPMB
            </h2>
            <div class="announcement-items">
                {#each announcements as anc}
                    <div class="announcement-item">
                        <div class="announcement-header">
                            <strong class="anc-title">{anc.title}</strong>
                            <span class="anc-date">{new Date(anc.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}</span>
                        </div>
                        <p class="anc-body">{anc.content}</p>
                        {#if anc.file_url}
                            <div class="anc-attachment">
                                {#if anc.file_name && /\.(jpg|jpeg|png|gif|webp)$/i.test(anc.file_name)}
                                    <div class="anc-img-box">
                                        <img src={anc.file_url} alt={anc.file_name} class="anc-img" />
                                    </div>
                                {/if}
                                <a href={anc.file_url} target="_blank" download={anc.file_name} class="anc-file-link">
                                    <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Unduh Berkas: <strong>{anc.file_name}</strong>
                                </a>
                            </div>
                        {/if}
                    </div>
                {/each}
            </div>
        </div>
    {/if}

    {#if isCalonSiswa}
        <!-- CALON SISWA VIEW -->
        <div class="stepper">
            <div class="step-item active">
                <div class="step-number">Langkah 1</div>
                <div class="step-name">Buat Akun</div>
                <div class="step-status status-done">
                    <svg style="width:12px;height:12px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Selesai
                </div>
            </div>

            <div class="step-item" class:active={studentProfile?.is_completed}>
                <div class="step-number">Langkah 2</div>
                <div class="step-name">Isi Biodata</div>
                {#if studentProfile?.is_completed}
                    <div class="step-status status-done">
                        <svg style="width:12px;height:12px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Lengkap
                    </div>
                {:else}
                    <div class="step-status status-pending">Perlu Diisi</div>
                {/if}
            </div>

            <div class="step-item" class:active={studentProfile?.is_permanent}>
                <div class="step-number">Langkah 3</div>
                <div class="step-name">Simpan Permanen</div>
                {#if studentProfile?.is_permanent}
                    <div class="step-status status-done">
                        <svg style="width:12px;height:12px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Permanen
                    </div>
                {:else if studentProfile?.is_completed}
                    <div class="step-status status-pending">Siap Permanen</div>
                {:else}
                    <div class="step-status status-locked">Terkunci</div>
                {/if}
            </div>

            <div class="step-item" class:active={!!latestRegistration}>
                <div class="step-number">Langkah 4</div>
                <div class="step-name">Gelombang & Jalur</div>
                {#if latestRegistration}
                    <div class="step-status status-done">
                        <svg style="width:12px;height:12px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Terpilih
                    </div>
                {:else if studentProfile?.is_permanent}
                    <div class="step-status status-pending">Pilih Sekarang</div>
                {:else}
                    <div class="step-status status-locked">Terkunci</div>
                {/if}
            </div>

            <div class="step-item" class:active={['verified', 'accepted', 'rejected'].includes(latestRegistration?.status)}>
                <div class="step-number">Langkah 5</div>
                <div class="step-name">Verifikasi Berkas</div>
                {#if ['verified', 'accepted', 'rejected'].includes(latestRegistration?.status)}
                    <div class="step-status status-done">Terverifikasi</div>
                {:else if latestRegistration}
                    <div class="step-status status-pending">Menunggu</div>
                {:else}
                    <div class="step-status status-locked">Terkunci</div>
                {/if}
            </div>
        </div>

        <!-- Banners -->
        {#if !studentProfile?.is_completed}
            <div class="alert-card alert-card-warning">
                <div>
                    <strong style="font-size:0.875rem">Langkah 2: Biodata Calon Siswa Belum Lengkap!</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">Lengkapi data pribadi, data sekolah asal SMP/MTs, dan data orang tua/wali terlebih dahulu.</p>
                </div>
                <Link href="/biodata" class="alert-btn">Isi Biodata Sekarang</Link>
            </div>
        {:else if !studentProfile?.is_permanent}
            <div class="alert-card alert-card-warning">
                <div>
                    <strong style="font-size:0.875rem">Langkah 3: Lakukan Simpan Permanen Akun!</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">Biodata Anda sudah lengkap. Sebelum memilih Gelombang & Jalur Pendaftaran, Anda WAJIB melakukan Simpan Permanen.</p>
                </div>
                <Link href="/biodata" class="alert-btn" style="background:#059669">Simpan Permanen Sekarang</Link>
            </div>
        {:else if !latestRegistration}
            <div class="alert-card alert-card-warning" style="background:#eff6ff;border-color:#bfdbfe;color:#1e40af">
                <div>
                    <strong style="font-size:0.875rem">Langkah 4: Pilih Gelombang & Jalur Pendaftaran!</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">Akun telah disimpan permanen. Silakan pilih Gelombang Pendaftaran dan Jalur Seleksi yang diinginkan.</p>
                </div>
                <Link href="/pendaftaran" class="alert-btn">Pilih Gelombang & Jalur</Link>
            </div>
        {:else if ['accepted', 'rejected'].includes(latestRegistration?.status) && !isResultVisible}
            <div class="alert-card alert-card-warning" style="background:#fefce8;border-color:#fef08a;color:#a16207">
                <div>
                    <strong style="font-size:0.875rem">🔒 Pengumuman Hasil Seleksi {latestRegistration.wave?.name} Belum Dibuka</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">
                        {#if latestRegistration.wave?.result_start_at}
                            Pengumuman hasil seleksi kelulusan akan dapat dilihat pada: <strong>{new Date(latestRegistration.wave.result_start_at).toLocaleString('id-ID')}</strong>.
                        {:else}
                            Hasil seleksi kelulusan belum diumumkan oleh panitia. Silakan cek secara berkala.
                        {/if}
                    </p>
                </div>
            </div>
        {:else if latestRegistration?.status === 'accepted'}
            <div class="alert-card alert-card-success" style="background:#ecfdf5;border-color:#a7f3d0;color:#065f46">
                <div>
                    <strong style="font-size:0.875rem">🎉 SELAMAT! Anda Dinyatakan DITERIMA (No: {latestRegistration.registration_number})</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">
                        Gelombang: <strong>{latestRegistration.wave?.name}</strong> | Jalur: <strong>{latestRegistration.track?.name}</strong> | Jurusan: <strong>{latestRegistration.major?.name} ({latestRegistration.major?.code})</strong>.
                    </p>
                </div>
                <div style="display:flex;gap:0.5rem">
                    <Link href="/pendaftaran/kartu" class="alert-btn" style="background:#059669">Cetak Bukti Diterima</Link>
                </div>
            </div>
        {:else if latestRegistration?.status === 'rejected'}
            <div class="alert-card alert-card-warning" style="background:#fef2f2;border-color:#fecaca;color:#991b1b">
                <div>
                    <strong style="font-size:0.875rem">❌ MOHON MAAF: Pendaftaran Anda pada {latestRegistration.wave?.name} DITOLAK</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">
                        Catatan Panitia: {latestRegistration.notes || 'Belum memenuhi kriteria.'}. Anda dapat memilih gelombang berikutnya jika masih tersedia.
                    </p>
                </div>
                <div style="display:flex;gap:0.5rem">
                    <Link href="/pendaftaran" class="alert-btn" style="background:#dc2626">Daftar Gelombang Selanjutnya</Link>
                </div>
            </div>
        {:else}
            <div class="alert-card alert-card-success">
                <div>
                    <strong style="font-size:0.875rem">Pendaftaran Berhasil Dikirim! (No: {latestRegistration.registration_number})</strong>
                    <p style="font-size:0.8125rem;margin-top:0.25rem">
                        Gelombang: <strong>{latestRegistration.wave?.name}</strong> | Jalur: <strong>{latestRegistration.track?.name}</strong> | Status: <strong>{latestRegistration.status === 'verified' ? 'Berkas Terverifikasi (Proses Seleksi)' : 'Menunggu Verifikasi Berkas'}</strong>.
                    </p>
                </div>
                <div style="display:flex;gap:0.5rem">
                    <Link href="/pendaftaran/kartu" class="alert-btn" style="background:var(--color-primary)">Cetak Kartu Peserta</Link>
                    <Link href="/pendaftaran" class="alert-btn" style="background:var(--text-body)">Status Pendaftaran</Link>
                </div>
            </div>
        {/if}

        <div class="dash-grid">
            <div class="dash-card">
                <h2 class="dash-card-title">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Jadwal Penting SPMB SMK
                </h2>
                <div class="schedule-list">
                    <div class="schedule-item">
                        <div>
                            <div class="schedule-title">Pendaftaran Online Gelombang 1</div>
                            <div style="font-size:0.75rem;color:var(--text-muted)">Pengisian biodata & penyerahan berkas</div>
                        </div>
                        <div class="schedule-date">10 Feb - 15 Apr 2026</div>
                    </div>
                    <div class="schedule-item">
                        <div>
                            <div class="schedule-title">Tes Minat & Bakat Kejuruan</div>
                            <div style="font-size:0.75rem;color:var(--text-muted)">Pelaksanaan tes fisik & wawancara jurusan</div>
                        </div>
                        <div class="schedule-date">20 Apr 2026</div>
                    </div>
                    <div class="schedule-item">
                        <div>
                            <div class="schedule-title">Pengumuman Kelulusan</div>
                            <div style="font-size:0.75rem;color:var(--text-muted)">Hasil seleksi melalui portal SPMB</div>
                        </div>
                        <div class="schedule-date">30 Apr 2026</div>
                    </div>
                </div>
            </div>

            <div class="dash-card">
                <h2 class="dash-card-title">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Bantuan Pendaftaran
                </h2>
                <div class="meta-row">
                    <span class="meta-label">Jam Layanan</span>
                    <span class="meta-val">Senin - Jumat (08:00 - 15:00)</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">WhatsApp Panitia</span>
                    <span class="meta-val">0812-3456-7890</span>
                </div>
            </div>
        </div>
    {:else}
        <!-- ADMIN / PANITIA VIEW -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-box-num">{stats.total_calon_siswa || 0}</div>
                <div class="stat-box-desc">Total Calon Siswa</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-num" style="color:#059669">{stats.biodata_lengkap || 0}</div>
                <div class="stat-box-desc">Biodata Lengkap</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-num" style="color:#d97706">{stats.biodata_belum || 0}</div>
                <div class="stat-box-desc">Belum Lengkap</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-num">{stats.total_users || 0}</div>
                <div class="stat-box-desc">Total User Sistem</div>
            </div>
        </div>

        <div class="dash-grid">
            <div>
                <div class="dash-card">
                    <h2 class="dash-card-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                        Pendaftar & User Terbaru
                    </h2>
                    <div class="table-mini-container">
                        <table class="table-mini">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                {#each recentUsers as ru}
                                    <tr>
                                        <td style="font-weight:600;color:var(--text-primary)">{ru.name}</td>
                                        <td style="color:var(--text-muted)">{ru.email}</td>
                                        <td>
                                            {#each ru.roles || [] as r}
                                                <span style="font-size:0.6875rem;padding:0.1rem 0.375rem;border-radius:4px;background:{r.color}10;color:{r.color};font-weight:600;margin-right:0.25rem">
                                                    {r.name}
                                                </span>
                                            {/each}
                                        </td>
                                        <td style="color:var(--text-muted);font-size:0.75rem">{ru.created_at}</td>
                                    </tr>
                                {:else}
                                    <tr>
                                        <td colspan="4" style="text-align:center;color:var(--text-muted);padding:1rem">Belum ada user.</td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div>
                {#if roles.includes('admin')}
                    <div class="dash-card">
                        <h2 class="dash-card-title">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Aksi Pengelolaan
                        </h2>
                        <div style="display:flex;flex-direction:column;gap:0.5rem">
                            <Link href="/admin/verifikasi" class="nav-btn">
                                <span>Verifikasi Berkas</span>
                                <svg style="width:14px;height:14px;color:var(--text-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </Link>
                            <Link href="/admin/waves" class="nav-btn">
                                <span>Kelola Gelombang</span>
                                <svg style="width:14px;height:14px;color:var(--text-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </Link>
                            <Link href="/admin/users" class="nav-btn">
                                <span>Kelola User</span>
                                <svg style="width:14px;height:14px;color:var(--text-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </Link>
                            <Link href="/admin/announcements" class="nav-btn">
                                <span>Kelola Pengumuman</span>
                                <svg style="width:14px;height:14px;color:var(--text-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </Link>
                        </div>
                    </div>
                {/if}
            </div>
        </div>
    {/if}
</AppLayout>

<style>
    .announcement-dash-card { border-left: 4px solid var(--color-primary); }
    .announcement-items { display: flex; flex-direction: column; gap: 0.875rem; }
    .announcement-item { padding: 0.75rem 1rem; border-radius: 6px; background: var(--card-bg-alt); border: 1px solid var(--border-color); }
    .announcement-header { display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.375rem; }
    .anc-title { font-size: 0.875rem; color: var(--text-primary); }
    .anc-date { font-size: 0.75rem; color: var(--text-muted); }
    .anc-body { font-size: 0.8125rem; color: var(--text-body); margin: 0; line-height: 1.5; white-space: pre-wrap; }
    .anc-attachment { margin-top: 0.625rem; padding-top: 0.5rem; border-top: 1px dashed var(--border-color); }
    .anc-img-box { margin-bottom: 0.375rem; max-width: 260px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border-color); }
    .anc-img { width: 100%; height: auto; display: block; }
    .anc-file-link { display: inline-flex; align-items: center; gap: 0.375rem; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); text-decoration: none; }
    .anc-file-link:hover { text-decoration: underline; }

    .dash-header { margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
    .dash-greeting { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .dash-date { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }
    .user-roles-badge { display: flex; flex-wrap: wrap; gap: 0.375rem; }
    .role-badge-item { display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; border: 1px solid; }

    .stepper { display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.75rem; margin-bottom: 1.5rem; }
    @media (max-width: 768px) { .stepper { grid-template-columns: repeat(2, 1fr); } }
    .step-item { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 0.875rem; }
    .step-item.active { border-color: var(--color-primary); background: var(--card-bg-alt); }
    .step-number { font-size: 0.6875rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.25rem; }
    .step-name { font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); }
    .step-status { font-size: 0.75rem; margin-top: 0.375rem; display: flex; align-items: center; gap: 0.25rem; }
    .status-done { color: #059669; font-weight: 600; }
    .status-pending { color: #d97706; font-weight: 600; }
    .status-locked { color: var(--text-muted); }

    .alert-card { padding: 1rem 1.25rem; border-radius: 8px; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
    .alert-card-warning { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
    :global(html[data-theme='dark']) .alert-card-warning { background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.25); color: #fcd34d; }
    .alert-card-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
    :global(html[data-theme='dark']) .alert-card-success { background: rgba(5, 150, 105, 0.1); border-color: rgba(5, 150, 105, 0.25); color: #6ee7b7; }
    :global(.alert-btn) { padding: 0.5rem 1rem; border-radius: 6px; background: var(--color-primary); color: white; text-decoration: none; font-size: 0.8125rem; font-weight: 600; white-space: nowrap; }

    .dash-grid { display: grid; grid-template-columns: 1fr 320px; gap: 1.25rem; align-items: start; }
    @media (max-width: 992px) { .dash-grid { grid-template-columns: 1fr; } }
    .dash-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; margin-bottom: 1.25rem; }
    .dash-card-title { font-size: 0.9375rem; font-weight: 700; color: var(--text-primary); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
    .dash-card-title svg { width: 18px; height: 18px; color: var(--color-primary); flex-shrink: 0; }

    .schedule-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .schedule-item { display: flex; align-items: center; justify-content: space-between; padding: 0.625rem 0; border-bottom: 1px solid var(--border-color); gap: 0.5rem; }
    .schedule-item:last-child { border-bottom: none; }
    .schedule-title { font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); }
    .schedule-date { font-size: 0.75rem; color: var(--text-muted); white-space: nowrap; }

    .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
    .stat-box { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem; }
    .stat-box-num { font-size: 1.5rem; font-weight: 700; color: var(--text-primary); line-height: 1.2; }
    .stat-box-desc { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }

    .table-mini-container { overflow-x: auto; }
    .table-mini { width: 100%; border-collapse: collapse; }
    .table-mini th { font-size: 0.6875rem; color: var(--text-muted); text-align: left; padding: 0.5rem 0.75rem; background: var(--card-bg-alt); border-bottom: 1px solid var(--border-color); }
    .table-mini td { font-size: 0.8125rem; padding: 0.625rem 0.75rem; border-bottom: 1px solid var(--border-color); }

    .meta-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border-color); font-size: 0.8125rem; }
    .meta-row:last-child { border-bottom: none; }
    .meta-label { color: var(--text-muted); }
    .meta-val { font-weight: 600; color: var(--text-primary); }

    :global(.nav-btn) {
        display: flex; align-items: center; justify-content: space-between;
        padding: 0.625rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px;
        text-decoration: none; color: var(--text-primary); font-size: 0.8125rem; font-weight: 600;
    }
</style>
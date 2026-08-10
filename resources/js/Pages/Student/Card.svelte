<script>
    import AppLayout from '../../Layouts/AppLayout.svelte';
    import { Link } from '@inertiajs/svelte';

    let { user = {}, profile = {}, registration = {}, pasfotoBase64 = null, majors = {} } = $props();

    function triggerPrint() {
        window.print();
    }

    let qrCodeUrl = $derived(
        `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(registration.registration_number || 'SPMB-ONLINE')}`
    );
</script>

<AppLayout title="Kartu Pendaftaran">
    <!-- Non-printable actions header -->
    <div class="card-page-header no-print">
        <div>
            <h1 class="page-title">Kartu Peserta Pendaftaran SPMB</h1>
            <p class="page-desc">Cetak atau simpan Kartu Peserta sebagai bukti pendaftaran resmi.</p>
        </div>
        <div class="header-actions">
            <Link href="/pendaftaran" class="btn-sm btn-outline">&larr; Kembali</Link>
            <button type="button" class="btn-sm btn-primary" onclick={triggerPrint}>
                <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Official Registration Card Container -->
    <div class="printable-card-wrapper">
        <div class="reg-card-paper">
            <!-- Kop Sekolah -->
            <div class="kop-header">
                <div class="kop-logo">S</div>
                <div class="kop-text">
                    <div class="kop-inst">PANITIA PENERIMAAN SISWA BARU (SPMB)</div>
                    <div class="kop-school">SMK PASIM PLUS KOTA SUKABUMI</div>
                    <div class="kop-addr">Jl. Pasim Plus No. 12, Kota Sukabumi &middot; Telp: (0266) 123456 &middot; Email: spmb@smkpasimplus.sch.id</div>
                </div>
            </div>

            <div class="kop-divider"></div>

            <div class="card-badge-header">
                <h2 class="card-title-text">KARTU PESERTA PENDAFTARAN</h2>
                <div class="reg-number-display">NO. REG: <span>{registration.registration_number}</span></div>
            </div>

            <!-- Main Data Table & Photos -->
            <div class="card-body-grid">
                <div class="data-section">
                    <table class="card-info-table">
                        <tbody>
                            <tr>
                                <td class="lbl">Nama Lengkap</td>
                                <td class="sep">:</td>
                                <td class="val"><strong>{user.name}</strong></td>
                            </tr>
                            <tr>
                                <td class="lbl">NISN</td>
                                <td class="sep">:</td>
                                <td class="val">{profile?.nisn || '-'}</td>
                            </tr>
                            <tr>
                                <td class="lbl">NIK Siswa</td>
                                <td class="sep">:</td>
                                <td class="val">{profile?.nik || '-'}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Tempat, Tgl Lahir</td>
                                <td class="sep">:</td>
                                <td class="val">{profile?.birth_place || '-'}, {profile?.birth_date ? new Date(profile.birth_date).toLocaleDateString('id-ID') : '-'}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Jenis Kelamin</td>
                                <td class="sep">:</td>
                                <td class="val">{profile?.gender === 'L' ? 'Laki-laki' : 'Perempuan'}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Sekolah Asal</td>
                                <td class="sep">:</td>
                                <td class="val">{profile?.school_name || '-'} (NPSN: {profile?.school_npsn || '-'})</td>
                            </tr>
                            <tr>
                                <td class="lbl">Gelombang</td>
                                <td class="sep">:</td>
                                <td class="val">{registration.wave?.name}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Jalur Seleksi</td>
                                <td class="sep">:</td>
                                <td class="val">{registration.track?.name}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Pilihan Jurusan</td>
                                <td class="sep">:</td>
                                <td class="val"><strong>{registration.major?.name || '-'} ({registration.major?.code || ''})</strong></td>
                            </tr>
                            <tr>
                                <td class="lbl">Status Verifikasi</td>
                                <td class="sep">:</td>
                                <td class="val">
                                    {#if ['verified', 'accepted', 'rejected'].includes(registration.status)}
                                        <strong style="color:#059669">TERVERIFIKASI PANITIA</strong>
                                    {:else}
                                        <span style="color:#d97706">MENUNGGU VERIFIKASI BERKAS</span>
                                    {/if}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="photo-qr-section">
                    <!-- Pas Foto Siswa (Wajib Nampil) -->
                    <div class="photo-box">
                        {#if pasfotoBase64}
                            <img src={pasfotoBase64} alt="Pasfoto {user.name}" class="student-photo-img">
                        {:else}
                            <div class="photo-fallback">
                                <svg style="width:48px;height:48px;color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>PAS FOTO<br>3 x 4</span>
                            </div>
                        {/if}
                    </div>

                    <!-- QR Code via API qrserver.com -->
                    <div class="qr-code-box">
                        <img src={qrCodeUrl} alt="QR Code {registration.registration_number}" class="qr-img" width="100" height="100">
                        <span class="qr-label">VERIFIED QR</span>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="card-instructions">
                <strong>Catatan Penting Calon Siswa:</strong>
                <ol>
                    <li>Bawalah Kartu Peserta Pendaftaran ini saat mengikuti Tes Minat & Bakat Kejuruan.</li>
                    <li>Tunjukkan dokumen fisik asli (Ijazah/SKL, KK, Akta Kelahiran, Rapor) saat verifikasi ulang panitia.</li>
                    <li>Pantau terus pengumuman hasil seleksi melalui portal resmi SPMB Online.</li>
                </ol>
            </div>

            <!-- Signature Section -->
            <div class="signature-row">
                <div class="sig-box">
                    <div>Calon Siswa,</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">({user.name})</div>
                </div>
                <div class="sig-box">
                    <div>Kota Sukabumi, {new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</div>
                    <div>Panitia SPMB,</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">( ______________________ )</div>
                </div>
            </div>
        </div>
    </div>
</AppLayout>

<style>
    .card-page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .header-actions { display: flex; gap: 0.5rem; }
    :global(.btn-sm) { padding: 0.5rem 1rem; border-radius: 6px; font-size: 0.8125rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.375rem; text-decoration: none; }
    .btn-primary { background: var(--color-primary); color: white; border: none; }
    :global(.btn-outline) { background: transparent; color: var(--text-body); border: 1px solid var(--border-color); }
    :global(.btn-outline:hover) { background: var(--card-bg-alt); }

    .printable-card-wrapper { display: flex; justify-content: center; margin-bottom: 2rem; }
    .reg-card-paper {
        width: 100%; max-width: 780px; background: white; color: #1e293b;
        border: 2px solid #0f172a; border-radius: 8px; padding: 2rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08); font-family: 'Inter', sans-serif;
    }

    .kop-header { display: flex; align-items: center; gap: 1.25rem; margin-bottom: 0.75rem; }
    .kop-logo {
        width: 56px; height: 56px; background: #15236A; color: white; border-radius: 8px;
        display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.75rem; flex-shrink: 0;
    }
    .kop-text { flex: 1; }
    .kop-inst { font-size: 0.75rem; font-weight: 700; color: #64748b; letter-spacing: 0.05em; }
    .kop-school { font-size: 1.25rem; font-weight: 800; color: #0f172a; line-height: 1.2; }
    .kop-addr { font-size: 0.6875rem; color: #64748b; margin-top: 0.25rem; }

    .kop-divider { height: 3px; background: #0f172a; margin-bottom: 1.25rem; border-radius: 2px; }

    .card-badge-header { display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0.75rem 1rem; margin-bottom: 1.25rem; }
    .card-title-text { font-size: 1rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: 0.025em; }
    .reg-number-display { font-size: 0.875rem; font-weight: 700; color: #15236A; font-family: monospace; }
    .reg-number-display span { font-size: 1rem; color: #0f172a; }

    .card-body-grid { display: grid; grid-template-columns: 1fr 130px; gap: 1.5rem; margin-bottom: 1.25rem; }
    .card-info-table { width: 100%; border-collapse: collapse; font-size: 0.8125rem; }
    .card-info-table td { padding: 0.375rem 0; vertical-align: top; }
    .card-info-table .lbl { width: 140px; color: #475569; font-weight: 500; }
    .card-info-table .sep { width: 12px; color: #64748b; }
    .card-info-table .val { color: #0f172a; }

    .photo-qr-section { display: flex; flex-direction: column; align-items: center; gap: 0.875rem; }

    .photo-box {
        width: 114px; height: 152px; border: 2px solid #0f172a; border-radius: 6px;
        background: #f8fafc; overflow: hidden; display: flex; align-items: center; justify-content: center;
    }
    .student-photo-img { width: 100%; height: 100%; object-fit: cover; }
    .photo-fallback { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.25rem; text-align: center; font-size: 0.6875rem; font-weight: 700; color: #94a3b8; }

    .qr-code-box { display: flex; flex-direction: column; align-items: center; gap: 0.25rem; }
    .qr-img { border: 1px solid #cbd5e1; border-radius: 4px; padding: 3px; background: white; width: 100px; height: 100px; }
    .qr-label { font-size: 0.625rem; font-weight: 700; font-family: monospace; color: #64748b; letter-spacing: 0.05em; }

    .card-instructions { background: #f1f5f9; border-left: 4px solid #15236A; padding: 0.75rem 1rem; border-radius: 0 6px 6px 0; font-size: 0.75rem; color: #334155; margin-bottom: 1.5rem; }
    .card-instructions strong { color: #0f172a; display: block; margin-bottom: 0.25rem; }
    .card-instructions ol { margin: 0; padding-left: 1.25rem; }
    .card-instructions li { margin-bottom: 0.125rem; }

    .signature-row { display: flex; justify-content: space-between; font-size: 0.8125rem; color: #0f172a; text-align: center; margin-top: 2rem; }
    .sig-box { min-width: 200px; }
    .sig-space { height: 50px; }
    .sig-name { font-weight: 700; }

    @media (max-width: 640px) {
        .reg-card-paper { padding: 1rem; border-width: 1px; }
        .kop-header { flex-direction: column; text-align: center; gap: 0.5rem; }
        .kop-logo { margin: 0 auto; }
        .card-badge-header { flex-direction: column; gap: 0.25rem; text-align: center; }
        .card-body-grid { grid-template-columns: 1fr; gap: 1rem; }
        .photo-qr-section { flex-direction: row; justify-content: center; gap: 1.5rem; }
        .signature-row { flex-direction: column; gap: 1.5rem; align-items: center; }
        .sig-box { min-width: 100%; }
    }

    /* Print styles */
    @media print {
        :global(aside), :global(.sidebar), :global(.topbar), :global(.no-print), .no-print { display: none !important; }
        :global(.main-wrapper) { margin-left: 0 !important; width: 100% !important; }
        :global(body) { background: white !important; }
        .printable-card-wrapper { margin-bottom: 0; }
        .reg-card-paper { border: none !important; box-shadow: none !important; padding: 0 !important; max-width: 100% !important; }
        .card-body-grid { grid-template-columns: 1fr 130px !important; }
        .photo-qr-section { flex-direction: column !important; }
        .signature-row { flex-direction: row !important; }
    }
</style>

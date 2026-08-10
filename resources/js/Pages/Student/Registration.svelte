<script>
    import AppLayout from '../../Layouts/AppLayout.svelte';
    import { useForm, Link } from '@inertiajs/svelte';

    let {
        user = {},
        profile = {},
        existingRegistration = null,
        allRegistrations = [],
        activeWaves = [],
        activeMajors = []
    } = $props();

    let form = useForm({
        wave_id: '',
        track_id: '',
        major_id: '',
    });

    let latestReg = $derived(allRegistrations && allRegistrations[0]);
    let isAccepted = $derived(latestReg?.status === 'accepted' && latestReg?.is_result_visible);
    let isRejected = $derived(latestReg?.status === 'rejected' && latestReg?.is_result_visible);
    let isPendingOrVerified = $derived(latestReg && (!['accepted', 'rejected'].includes(latestReg.status) || !latestReg.is_result_visible));

    // Filter active waves that student hasn't registered for yet
    let registeredWaveIds = $derived((allRegistrations || []).map(r => r.wave_id));
    let availableWaves = $derived(activeWaves.filter(w => !registeredWaveIds.includes(w.id)));

    function selectTrack(waveId, trackId) {
        form.wave_id = waveId;
        form.track_id = trackId;
    }

    function selectMajor(majorId) {
        form.major_id = majorId;
    }

    function submitRegistration(e) {
        e.preventDefault();
        form.post('/pendaftaran');
    }
</script>

<AppLayout title="Gelombang & Jalur Pendaftaran">
    <div class="page-header">
        <div>
            <h1 class="page-title">Pilihan Gelombang, Jalur & Jurusan</h1>
            <p class="page-desc">Pilih gelombang pendaftaran, jalur seleksi, dan pilihan jurusan keahlian yang diminati.</p>
        </div>
    </div>

    <!-- Riwayat Pendaftaran Sebelumnya / Aktif -->
    {#if allRegistrations && allRegistrations.length > 0}
        {#each allRegistrations as reg}
            <div class="reg-card" class:accepted-card={reg.status === 'accepted' && reg.is_result_visible} class:rejected-card={reg.status === 'rejected' && reg.is_result_visible}>
                <div class="reg-header">
                    <div>
                        <span class="label">Nomor Pendaftaran Siswa</span>
                        <div class="reg-num">{reg.registration_number}</div>
                    </div>
                    <div>
                        {#if ['accepted', 'rejected'].includes(reg.status) && !reg.is_result_visible}
                            <span class="badge-status pending">⏳ Menunggu Pengumuman Kelulusan</span>
                        {:else if reg.status === 'pending'}
                            <span class="badge-status pending">⏳ Menunggu Verifikasi Berkas</span>
                        {:else if reg.status === 'verified'}
                            <span class="badge-status verified">ℹ️ Berkas Terverifikasi (Proses Seleksi)</span>
                        {:else if reg.status === 'accepted'}
                            <span class="badge-status accepted">🎉 DITERIMA / LOLOS SELEKSI</span>
                        {:else if reg.status === 'rejected'}
                            <span class="badge-status rejected">❌ DITOLAK / TIDAK DITERIMA</span>
                        {/if}
                    </div>
                </div>

                <div class="grid-4">
                    <div>
                        <span class="label">Gelombang</span>
                        <div class="val">{reg.wave?.name || '-'}</div>
                    </div>
                    <div>
                        <span class="label">Jalur Pendaftaran</span>
                        <div class="val">{reg.track?.name || '-'}</div>
                    </div>
                    <div>
                        <span class="label">Pilihan Jurusan</span>
                        <div class="val highlight">{reg.major?.name || '-'} ({reg.major?.code || ''})</div>
                    </div>
                    <div>
                        <span class="label">Tanggal Pendaftaran</span>
                        <div class="val">{reg.created_at ? new Date(reg.created_at).toLocaleDateString('id-ID') : '-'}</div>
                    </div>
                </div>

                {#if reg.notes}
                    <div class="notes-box">
                        <strong>Catatan Panitia:</strong> {reg.notes}
                    </div>
                {/if}

                {#if ['accepted', 'rejected'].includes(reg.status) && !reg.is_result_visible}
                    <div class="result-banner yellow-banner">
                        <strong>🔒 Pengumuman Hasil Seleksi Kelulusan Belum Dibuka</strong>
                        <p>
                            {#if reg.wave?.result_start_at}
                                Pengumuman hasil seleksi kelulusan untuk {reg.wave?.name} dapat diakses pada: <strong>{new Date(reg.wave.result_start_at).toLocaleString('id-ID')}</strong>.
                            {:else}
                                Pengumuman hasil seleksi kelulusan akan disampaikan sesuai jadwal dari panitia SPMB.
                            {/if}
                        </p>
                    </div>
                {:else if reg.status === 'accepted'}
                    <div class="result-banner green-banner">
                        <strong>🎉 Selamat! Anda dinyatakan DITERIMA di {reg.major?.name} ({reg.major?.code}).</strong>
                        <p>Silakan cetak bukti kartu pendaftaran dan ikuti petunjuk daftar ulang yang telah ditentukan sekolah.</p>
                    </div>
                {:else if reg.status === 'rejected'}
                    <div class="result-banner red-banner">
                        <strong>Mohon Maaf, Pendaftaran Anda pada {reg.wave?.name} dinyatakan DITOLAK.</strong>
                        <p>Jangan berkecil hati! Anda dapat mendaftar kembali pada Gelombang Pendaftaran berikutnya jika dibuka.</p>
                    </div>
                {/if}

                <div class="reg-actions-row">
                    <Link href="/pendaftaran/kartu" class="btn-primary" style="display:inline-flex;align-items:center;gap:0.5rem;text-decoration:none">
                        <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak Kartu Pendaftaran Siswa
                    </Link>
                </div>
            </div>
        {/each}
    {/if}

    <!-- Form Pendaftaran Baru (Jika Belum Pernah Daftar ATAU Pernah Ditolak & Tidak Ada Pendaftaran Berjalan/Accepted) -->
    {#if !isAccepted && !isPendingOrVerified}
        <div class="new-reg-section">
            {#if isRejected}
                <div class="section-alert">
                    💡 <strong>Daftar Ulang Gelombang Selanjutnya:</strong> Silakan pilih Gelombang & Jalur pendaftaran di bawah ini untuk mendaftar kembali.
                </div>
            {/if}

            {#if availableWaves && availableWaves.length > 0}
                {#each availableWaves as wave}
                    <div class="wave-card">
                        <div class="wave-header">
                            <h2>{wave.name}</h2>
                            <span class="wave-dates">Periode: {wave.start_date} s/d {wave.end_date}</span>
                        </div>
                        <p class="wave-desc">{wave.description || 'Tidak ada deskripsi.'}</p>

                        <form onsubmit={submitRegistration}>
                            <!-- 1. Select Track -->
                            <div class="section-subtitle">1. Pilih Jalur Pendaftaran</div>
                            <div class="tracks-grid">
                                {#each wave.active_tracks || wave.tracks || [] as track}
                                    <!-- svelte-ignore a11y_click_events_have_key_events -->
                                    <!-- svelte-ignore a11y_no_noninteractive_element_interactions -->
                                    <label class="selection-card" class:selected={form.track_id === track.id} onclick={() => selectTrack(wave.id, track.id)}>
                                        <input type="radio" name="track_id" value={track.id} checked={form.track_id === track.id} required>
                                        <div>
                                            <div class="card-name">{track.name}</div>
                                            <div class="card-sub">{track.description || ''}</div>
                                            {#if track.quota}
                                                <div class="card-tag">Kuota: {track.quota} Siswa</div>
                                            {/if}
                                        </div>
                                    </label>
                                {/each}
                            </div>

                            <!-- 2. Select Major (Jurusan) -->
                            <div class="section-subtitle" style="margin-top:1.5rem">2. Pilih Jurusan Keahlian (Program Keahlian SMK)</div>
                            <div class="majors-grid">
                                {#each activeMajors as m}
                                    <!-- svelte-ignore a11y_click_events_have_key_events -->
                                    <!-- svelte-ignore a11y_no_noninteractive_element_interactions -->
                                    <label class="selection-card major-card" class:selected={form.major_id === m.id} onclick={() => selectMajor(m.id)}>
                                        <input type="radio" name="major_id" value={m.id} checked={form.major_id === m.id} required>
                                        <div>
                                            <span class="major-code">{m.code}</span>
                                            <div class="card-name" style="font-size:0.8125rem">{m.name}</div>
                                            {#if m.description}
                                                <div class="card-sub">{m.description}</div>
                                            {/if}
                                        </div>
                                    </label>
                                {/each}
                            </div>
                            {#if form.errors.major_id}
                                <div class="form-error">{form.errors.major_id}</div>
                            {/if}

                            <div class="btn-bar">
                                <button type="submit" class="btn-primary" disabled={form.processing || form.wave_id !== wave.id || !form.major_id || !form.track_id}>
                                    Kirim Pendaftaran ({wave.name}) &rarr;
                                </button>
                            </div>
                        </form>
                    </div>
                {/each}
            {:else if isRejected}
                <div class="empty-wave-card">
                    <p>Saat ini belum ada Gelombang Pendaftaran aktif selanjutnya yang dapat dipilih. Silakan cek secara berkala.</p>
                </div>
            {:else if !allRegistrations || allRegistrations.length === 0}
                <div class="empty-wave-card">
                    <p>Belum ada gelombang pendaftaran yang aktif saat ini.</p>
                </div>
            {/if}
        </div>
    {/if}
</AppLayout>

<style>
    .page-header { margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .reg-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; }
    .reg-card.accepted-card { border-color: #059669; }
    .reg-card.rejected-card { border-color: #dc2626; }

    .reg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 0.75rem; }
    .label { font-size: 0.6875rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem; }
    .reg-num { font-size: 1.125rem; font-weight: 800; font-family: monospace; color: var(--color-primary); }

    .badge-status { font-size: 0.8125rem; font-weight: 700; padding: 0.375rem 0.75rem; border-radius: 6px; }
    .badge-status.pending { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.verified { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.accepted { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge-status.rejected { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
    @media (max-width: 768px) { .grid-4 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .grid-4 { grid-template-columns: 1fr; } }
    .val { font-size: 0.875rem; font-weight: 600; color: var(--text-primary); }
    .val.highlight { color: var(--color-primary); }

    .notes-box { margin-top: 1.25rem; padding: 0.875rem 1rem; background: var(--card-bg-alt); border-radius: 6px; border: 1px solid var(--border-color); font-size: 0.8125rem; color: var(--text-body); }

    .result-banner { margin-top: 1.25rem; padding: 1rem 1.25rem; border-radius: 8px; font-size: 0.875rem; }
    .green-banner { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .red-banner { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .yellow-banner { background: #fefce8; color: #a16207; border: 1px solid #fef08a; }
    .result-banner p { margin-top: 0.25rem; font-size: 0.8125rem; margin-bottom: 0; }

    .reg-actions-row { margin-top: 1.25rem; display: flex; justify-content: flex-end; }

    .section-alert { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 0.875rem 1.25rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: 0.875rem; }

    .wave-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; }
    .wave-header { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem; }
    .wave-header h2 { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .wave-dates { font-size: 0.75rem; color: var(--text-muted); font-weight: 500; }
    .wave-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }

    .section-subtitle { font-size: 0.8125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }

    .tracks-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 0.875rem; }
    .majors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 0.875rem; }

    .selection-card {
        display: flex; align-items: flex-start; gap: 0.75rem;
        padding: 0.875rem 1rem; border: 1px solid var(--border-color); border-radius: 8px;
        background: var(--card-bg); cursor: pointer; transition: all 0.15s ease; position: relative;
    }
    .selection-card:hover { border-color: var(--color-primary); background: var(--card-bg-alt); }
    .selection-card.selected { border-color: var(--color-primary); background: var(--card-bg-alt); box-shadow: 0 0 0 1px var(--color-primary); }
    .selection-card input[type="radio"] { margin-top: 0.2rem; cursor: pointer; accent-color: var(--color-primary); }

    .card-name { font-size: 0.875rem; font-weight: 700; color: var(--text-primary); line-height: 1.3; }
    .card-sub { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }
    .card-tag { display: inline-block; font-size: 0.6875rem; font-weight: 600; color: var(--color-primary); background: rgba(21, 35, 106, 0.08); padding: 0.125rem 0.375rem; border-radius: 4px; margin-top: 0.5rem; }

    .major-code { font-size: 0.6875rem; font-weight: 800; padding: 0.125rem 0.375rem; border-radius: 4px; background: var(--color-primary); color: white; display: inline-block; margin-bottom: 0.25rem; }

    .btn-bar { margin-top: 1.5rem; display: flex; justify-content: flex-end; }
    .btn-primary { padding: 0.625rem 1.25rem; border-radius: 6px; background: var(--color-primary); color: white; border: none; font-size: 0.875rem; font-weight: 600; cursor: pointer; }
    .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

    .form-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.5rem; }
    .empty-wave-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 3rem; text-align: center; color: var(--text-muted); font-size: 0.875rem; }
</style>
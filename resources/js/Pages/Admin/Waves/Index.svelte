<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { waves = [] } = $props();

    let showAddWaveModal = $state(false);
    let editingWave = $state(null);
    let activeTrackWave = $state(null);

    let waveForm = useForm({
        name: '',
        description: '',
        start_date: '',
        end_date: '',
        is_active: true,
        result_start_at: '',
        result_end_at: '',
    });

    let editWaveForm = useForm({
        name: '',
        description: '',
        start_date: '',
        end_date: '',
        is_active: true,
        result_start_at: '',
        result_end_at: '',
    });

    let trackForm = useForm({
        name: '',
        description: '',
        quota: '',
    });

    function submitWave(e) {
        e.preventDefault();
        waveForm.post('/admin/waves', {
            onSuccess: () => {
                showAddWaveModal = false;
                waveForm.reset();
            }
        });
    }

    function openEditWaveModal(w) {
        editingWave = w;
        editWaveForm.name = w.name;
        editWaveForm.description = w.description || '';
        editWaveForm.start_date = w.start_date ? w.start_date.split('T')[0] : '';
        editWaveForm.end_date = w.end_date ? w.end_date.split('T')[0] : '';
        editWaveForm.is_active = !!w.is_active;
        editWaveForm.result_start_at = w.result_start_at ? w.result_start_at.slice(0, 16) : '';
        editWaveForm.result_end_at = w.result_end_at ? w.result_end_at.slice(0, 16) : '';
    }

    function submitEditWave(e) {
        e.preventDefault();
        editWaveForm.put(`/admin/waves/${editingWave.id}`, {
            onSuccess: () => editingWave = null,
        });
    }

    let confirmState = $state({ show: false, action: '', id: null, name: '' });

    function deleteWave(waveId, name) {
        confirmState = { show: true, action: 'wave', id: waveId, name };
    }

    function openTrackModal(wave) {
        activeTrackWave = wave;
        trackForm.reset();
    }

    function submitTrack(e) {
        e.preventDefault();
        trackForm.post(`/admin/waves/${activeTrackWave.id}/tracks`, {
            onSuccess: () => activeTrackWave = null,
        });
    }

    function deleteTrack(trackId, name) {
        confirmState = { show: true, action: 'track', id: trackId, name };
    }

    function doDelete() {
        if (confirmState.action === 'wave') router.delete(`/admin/waves/${confirmState.id}`);
        else if (confirmState.action === 'track') router.delete(`/admin/tracks/${confirmState.id}`);
        confirmState = { ...confirmState, show: false };
    }
</script>

<AppLayout title="Kelola Gelombang">
    <div class="page-header">
        <div>
            <h1 class="page-title">Gelombang & Jalur Pendaftaran</h1>
            <p class="page-desc">Pengaturan periode gelombang dan jalur seleksi untuk calon siswa.</p>
        </div>
        <button class="btn-primary" onclick={() => showAddWaveModal = true}>+ Buat Gelombang Baru</button>
    </div>

    <div class="waves-list">
        {#each waves as w}
            <div class="wave-card">
                <div class="wave-card-header">
                    <div>
                        <div class="wave-title-row">
                            <h3 class="wave-name">{w.name}</h3>
                            {#if w.is_active}
                                <span class="badge active">Aktif</span>
                            {:else}
                                <span class="badge inactive">Nonaktif</span>
                            {/if}
                        </div>
                        <p class="wave-dates">Periode: {w.start_date} s/d {w.end_date}</p>
                        {#if w.result_start_at}
                            <p class="wave-dates" style="color:#059669;font-weight:600">📢 Pengumuman Kelulusan: {new Date(w.result_start_at).toLocaleString('id-ID')} {w.result_end_at ? 's/d ' + new Date(w.result_end_at).toLocaleString('id-ID') : ''}</p>
                        {/if}
                    </div>
                    <div class="wave-actions">
                        <button class="btn-sm btn-outline" onclick={() => openEditWaveModal(w)}>Edit Gelombang</button>
                        <button class="btn-sm btn-outline" onclick={() => openTrackModal(w)}>+ Tambah Jalur</button>
                        <button class="btn-sm btn-danger" onclick={() => deleteWave(w.id, w.name)}>Hapus</button>
                    </div>
                </div>

                <p class="wave-desc">{w.description || 'Tidak ada deskripsi.'}</p>

                <!-- Tracks list -->
                <div class="tracks-section">
                    <h4 class="tracks-title">Jalur Pendaftaran ({w.tracks?.length || 0})</h4>
                    <div class="tracks-grid">
                        {#each w.tracks || [] as t}
                            <div class="track-item">
                                <div>
                                    <strong class="track-name">{t.name}</strong>
                                    {#if t.quota}
                                        <span class="track-quota">Kuota: {t.quota}</span>
                                    {/if}
                                    <p class="track-desc">{t.description || ''}</p>
                                </div>
                                <button class="btn-icon-danger" onclick={() => deleteTrack(t.id, t.name)} title="Hapus jalur">&times;</button>
                            </div>
                        {:else}
                            <p style="font-size:0.75rem;color:var(--text-muted)">Belum ada jalur pendaftaran.</p>
                        {/each}
                    </div>
                </div>
            </div>
        {:else}
            <div class="empty-card">
                <p>Belum ada gelombang pendaftaran yang dibuat.</p>
            </div>
        {/each}
    </div>

    <!-- Add Wave Modal -->
    {#if showAddWaveModal}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Buat Gelombang Pendaftaran</h3>
                <form onsubmit={submitWave}>
                    <div class="form-group">
                        <label for="wname" class="form-label">Nama Gelombang</label>
                        <input type="text" id="wname" bind:value={waveForm.name} class="form-input" placeholder="Gelombang 1" required>
                    </div>
                    <div class="form-group">
                        <label for="wdesc" class="form-label">Deskripsi</label>
                        <textarea id="wdesc" bind:value={waveForm.description} class="form-input" rows="2"></textarea>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="wsdate" class="form-label">Tanggal Mulai</label>
                            <input type="date" id="wsdate" bind:value={waveForm.start_date} class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="wedate" class="form-label">Tanggal Selesai</label>
                            <input type="date" id="wedate" bind:value={waveForm.end_date} class="form-input" required>
                        </div>
                    </div>
                    <div class="schedule-section">
                        <div class="schedule-label">📢 Jadwal Pengumuman Kelulusan (Opsional)</div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="wrs" class="form-label">Waktu Mulai Pengumuman</label>
                                <input type="datetime-local" id="wrs" bind:value={waveForm.result_start_at} class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="wre" class="form-label">Waktu Akhir Pengumuman</label>
                                <input type="datetime-local" id="wre" bind:value={waveForm.result_end_at} class="form-input">
                            </div>
                        </div>
                        <p class="schedule-hint">Siswa hanya dapat melihat status kelulusan pada rentang waktu ini. Otomatis membuat pengumuman umum.</p>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => showAddWaveModal = false}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={waveForm.processing}>Simpan Gelombang</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Edit Wave Modal -->
    {#if editingWave}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Edit Gelombang ({editingWave.name})</h3>
                <form onsubmit={submitEditWave}>
                    <div class="form-group">
                        <label for="ewname" class="form-label">Nama Gelombang</label>
                        <input type="text" id="ewname" bind:value={editWaveForm.name} class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="ewdesc" class="form-label">Deskripsi</label>
                        <textarea id="ewdesc" bind:value={editWaveForm.description} class="form-input" rows="2"></textarea>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="ewsdate" class="form-label">Tanggal Mulai</label>
                            <input type="date" id="ewsdate" bind:value={editWaveForm.start_date} class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="ewedate" class="form-label">Tanggal Selesai</label>
                            <input type="date" id="ewedate" bind:value={editWaveForm.end_date} class="form-input" required>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top:0.5rem">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={editWaveForm.is_active}>
                            <span>Gelombang Aktif</span>
                        </label>
                    </div>
                    <div class="schedule-section">
                        <div class="schedule-label">📢 Jadwal Pengumuman Kelulusan</div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="ewrs" class="form-label">Waktu Mulai Pengumuman</label>
                                <input type="datetime-local" id="ewrs" bind:value={editWaveForm.result_start_at} class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="ewre" class="form-label">Waktu Akhir Pengumuman</label>
                                <input type="datetime-local" id="ewre" bind:value={editWaveForm.result_end_at} class="form-input">
                            </div>
                        </div>
                        <p class="schedule-hint">Siswa hanya dapat melihat status kelulusan pada rentang waktu ini.</p>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => editingWave = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={editWaveForm.processing}>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Add Track Modal -->
    {#if activeTrackWave}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Tambah Jalur Pendaftaran ({activeTrackWave.name})</h3>
                <form onsubmit={submitTrack}>
                    <div class="form-group">
                        <label for="tname" class="form-label">Nama Jalur</label>
                        <input type="text" id="tname" bind:value={trackForm.name} class="form-input" placeholder="misal: Jalur Prestasi" required>
                    </div>
                    <div class="form-group">
                        <label for="tdesc" class="form-label">Deskripsi / Syarat</label>
                        <textarea id="tdesc" bind:value={trackForm.description} class="form-input" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tquota" class="form-label">Kuota (Opsional)</label>
                        <input type="number" id="tquota" bind:value={trackForm.quota} class="form-input" placeholder="misal: 50">
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => activeTrackWave = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={trackForm.processing}>Simpan Jalur</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
    <ConfirmModal
        show={confirmState.show}
        title={confirmState.action === 'wave' ? 'Hapus Gelombang' : 'Hapus Jalur'}
        message={`Yakin ingin menghapus ${confirmState.action === 'wave' ? 'gelombang' : 'jalur'} "${confirmState.name}"?`}
        confirmText="Ya, Hapus"
        variant="danger"
        onconfirm={doDelete}
        oncancel={() => confirmState = { ...confirmState, show: false }}
    />
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .btn-primary { padding: 0.5rem 1rem; border-radius: 6px; background: var(--color-primary); color: white; border: none; font-size: 0.8125rem; font-weight: 600; cursor: pointer; }

    .waves-list { display: flex; flex-direction: column; gap: 1.25rem; }
    .wave-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; }
    .wave-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem; }
    .wave-title-row { display: flex; align-items: center; gap: 0.5rem; }
    .wave-name { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .wave-dates { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }
    .wave-desc { font-size: 0.8125rem; color: var(--text-body); margin-bottom: 1rem; }

    .badge { font-size: 0.6875rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 4px; }
    .badge.active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.inactive { background: var(--card-bg-alt); color: var(--text-muted); border: 1px solid var(--border-color); }

    .tracks-section { border-top: 1px solid var(--border-color); padding-top: 1rem; margin-top: 0.5rem; }
    .tracks-title { font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.75rem; }
    .tracks-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 0.75rem; }
    .track-item { background: var(--card-bg-alt); border: 1px solid var(--border-color); border-radius: 6px; padding: 0.75rem; display: flex; justify-content: space-between; align-items: flex-start; }
    .track-name { font-size: 0.8125rem; color: var(--text-primary); }
    .track-quota { font-size: 0.6875rem; font-weight: 600; color: var(--color-primary); margin-left: 0.375rem; }
    .track-desc { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }

    .btn-sm { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-danger { border-color: #dc2626; color: #dc2626; }
    .btn-icon-danger { background: none; border: none; font-size: 1.25rem; color: #dc2626; cursor: pointer; line-height: 1; padding: 0 0.25rem; }
    .btn-save { background: var(--color-primary); color: white; border: none; }

    .wave-actions { display: flex; gap: 0.5rem; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 440px; width: 100%; border: 1px solid var(--border-color); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 1.25rem; }

    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }
    .checkbox-label { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: var(--text-body); cursor: pointer; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }

    .schedule-section { margin-top: 0.875rem; padding-top: 0.875rem; border-top: 1px dashed var(--border-color); }
    .schedule-label { font-size: 0.8125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; }
    .schedule-hint { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }

    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }
    .empty-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 3rem; text-align: center; color: var(--text-muted); font-size: 0.875rem; }
</style>
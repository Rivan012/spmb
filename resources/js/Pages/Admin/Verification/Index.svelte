<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import { useForm, router, Link } from '@inertiajs/svelte';
    import { Html5Qrcode } from 'html5-qrcode';
    import { onMount, onDestroy } from 'svelte';

    let {
        registrations = {},
        waves = [],
        search = '',
        status = 'pending',
        waveId = '',
        counts = {}
    } = $props();

    let searchInput = $state(search || '');
    let selectedWave = $state(waveId || '');
    let selectedIds = $state([]);

    let activeModal = $state(null); // { type: 'verify'|'reject'|'qr_scan'|'bulk_accept'|'bulk_reject'|'import_csv', regId, regNum }
    let isCameraActive = $state(false);
    let html5QrCode = null;
    let cameraError = $state('');

    let modalForm = useForm({
        notes: '',
    });

    let bulkForm = useForm({
        ids: [],
        notes: '',
    });

    let importForm = useForm({
        file: null,
    });

    let qrScanForm = useForm({
        registration_number: '',
    });

    let allCurrentIds = $derived((registrations.data || []).map(r => r.id));
    let isAllSelected = $derived(allCurrentIds.length > 0 && allCurrentIds.every(id => selectedIds.includes(id)));

    function toggleSelectAll() {
        if (isAllSelected) {
            selectedIds = [];
        } else {
            selectedIds = [...allCurrentIds];
        }
    }

    function toggleSelect(id) {
        if (selectedIds.includes(id)) {
            selectedIds = selectedIds.filter(i => i !== id);
        } else {
            selectedIds = [...selectedIds, id];
        }
    }

    function applyFilter() {
        selectedIds = [];
        router.get('/admin/verifikasi', {
            status,
            wave_id: selectedWave,
            search: searchInput
        }, { preserveState: true });
    }

    function handleSearch(e) {
        e.preventDefault();
        applyFilter();
    }

    function openModal(type, regId = null, regNum = '') {
        activeModal = { type, regId, regNum };
        modalForm.notes = '';
        bulkForm.notes = '';
        importForm.file = null;
        qrScanForm.registration_number = '';
        cameraError = '';

        if (type === 'qr_scan') {
            setTimeout(() => {
                startCameraScanner();
            }, 300);
        }
    }

    function closeModal() {
        stopCameraScanner();
        activeModal = null;
    }

    function stopCameraScanner() {
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.stop().then(() => {
                html5QrCode.clear();
                isCameraActive = false;
            }).catch(err => {
                console.error("Failed to stop scanner", err);
                isCameraActive = false;
            });
        } else {
            isCameraActive = false;
        }
    }

    async function startCameraScanner() {
        cameraError = '';
        try {
            const qrElement = document.getElementById('qr-reader');
            if (!qrElement) return;

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode('qr-reader');
            }

            if (html5QrCode.isScanning) {
                await html5QrCode.stop();
            }

            const config = { fps: 10, qrbox: { width: 220, height: 220 } };

            await html5QrCode.start(
                { facingMode: 'environment' },
                config,
                (decodedText) => {
                    qrScanForm.registration_number = decodedText;
                    stopCameraScanner();

                    qrScanForm.post('/admin/verifikasi/scan', {
                        onSuccess: () => closeModal(),
                    });
                },
                (errorMessage) => {
                    // Ignore scan errors
                }
            );

            isCameraActive = true;
        } catch (err) {
            console.error("Camera access failed", err);
            cameraError = "Gagal mengakses kamera. Pastikan izin kamera telah diberikan di browser.";
            isCameraActive = false;
        }
    }

    onDestroy(() => {
        stopCameraScanner();
    });

    function submitAction(e) {
        e.preventDefault();
        const url = `/admin/verifikasi/${activeModal.regId}/${activeModal.type}`;
        modalForm.post(url, {
            onSuccess: () => closeModal(),
        });
    }

    function submitBulk(e) {
        e.preventDefault();
        bulkForm.ids = [...selectedIds];
        const url = activeModal.type === 'bulk_accept' ? '/admin/verifikasi/bulk-accept' : '/admin/verifikasi/bulk-reject';
        bulkForm.post(url, {
            onSuccess: () => {
                selectedIds = [];
                closeModal();
            }
        });
    }

    function submitImport(e) {
        e.preventDefault();
        importForm.post('/admin/verifikasi-import', {
            onSuccess: () => closeModal(),
        });
    }

    function submitQrScan(e) {
        e.preventDefault();
        stopCameraScanner();
        qrScanForm.post('/admin/verifikasi/scan', {
            onSuccess: () => closeModal(),
        });
    }
</script>

<AppLayout title="Verifikasi Berkas">
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi & Penerimaan Siswa</h1>
            <p class="page-desc">Periksa pendaftaran, verifikasi berkas, proses penerimaan masal (bulk accept), serta ekspor/impor data CSV.</p>
        </div>
        <div class="header-actions">
            <a href="/admin/verifikasi-export?status={status}&wave_id={selectedWave}" class="btn-secondary" target="_blank">
                <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Eksport CSV
            </a>
            <button class="btn-secondary" onclick={() => openModal('import_csv')}>
                <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Import CSV
            </button>
            <button class="btn-primary btn-qr" onclick={() => openModal('qr_scan')}>
                <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Scan Kamera / QR
            </button>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="status-tabs">
        <Link href="/admin/verifikasi?status=pending&wave_id={selectedWave}" class="tab {status === 'pending' ? 'active' : ''}">
            Menunggu Berkas <span class="count">{counts.pending || 0}</span>
        </Link>
        <Link href="/admin/verifikasi?status=verified&wave_id={selectedWave}" class="tab {status === 'verified' ? 'active' : ''}">
            Berkas Terverifikasi <span class="count">{counts.verified || 0}</span>
        </Link>
        <Link href="/admin/verifikasi?status=accepted&wave_id={selectedWave}" class="tab {status === 'accepted' ? 'active' : ''}">
            ✓ Diterima <span class="count">{counts.accepted || 0}</span>
        </Link>
        <Link href="/admin/verifikasi?status=rejected&wave_id={selectedWave}" class="tab {status === 'rejected' ? 'active' : ''}">
            ✕ Ditolak <span class="count">{counts.rejected || 0}</span>
        </Link>
        <Link href="/admin/verifikasi?status=all&wave_id={selectedWave}" class="tab {status === 'all' ? 'active' : ''}">
            Semua <span class="count">{counts.all || 0}</span>
        </Link>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <form onsubmit={handleSearch} class="search-box">
            <input type="text" bind:value={searchInput} class="filter-input" placeholder="Cari nama, email, atau no. registrasi...">
        </form>

        <select bind:value={selectedWave} onchange={applyFilter} class="filter-select">
            <option value="">Semua Gelombang</option>
            {#each waves as w}
                <option value={w.id}>{w.name}</option>
            {/each}
        </select>
    </div>

    <!-- Bulk Action Toolbar (appears when items checked) -->
    {#if selectedIds.length > 0}
        <div class="bulk-toolbar">
            <div class="bulk-info">
                <span>{selectedIds.length} siswa terpilih</span>
            </div>
            <div class="bulk-buttons">
                <button class="btn-bulk btn-bulk-accept" onclick={() => openModal('bulk_accept')}>
                    ★ TERIMA TERPILIH (Bulk Accept)
                </button>
                <button class="btn-bulk btn-bulk-reject" onclick={() => openModal('bulk_reject')}>
                    ✕ TOLAK TERPILIH
                </button>
            </div>
        </div>
    {/if}

    <!-- Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:40px;text-align:center">
                        <input type="checkbox" checked={isAllSelected} onchange={toggleSelectAll} style="cursor:pointer">
                    </th>
                    <th>No. Reg</th>
                    <th>Pendaftar</th>
                    <th>Gelombang & Jurusan</th>
                    <th>Status</th>
                    <th>Tgl Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {#each registrations.data || [] as reg}
                    <tr class:row-selected={selectedIds.includes(reg.id)}>
                        <td style="text-align:center">
                            <input type="checkbox" checked={selectedIds.includes(reg.id)} onchange={() => toggleSelect(reg.id)} style="cursor:pointer">
                        </td>
                        <td>
                            <span class="reg-num">{reg.registration_number}</span>
                        </td>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">{reg.user?.name.substring(0, 2).toUpperCase()}</div>
                                <div>
                                    <div class="user-name">{reg.user?.name}</div>
                                    <div class="user-email">{reg.user?.email}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="wave-text">{reg.wave?.name}</div>
                            <div class="track-text">{reg.track?.name} &middot; <strong style="color:var(--color-primary)">{reg.major?.code || ''}</strong></div>
                        </td>
                        <td>
                            {#if reg.status === 'pending'}
                                <span class="badge yellow">Menunggu</span>
                            {:else if reg.status === 'verified'}
                                <span class="badge blue">Terverifikasi</span>
                            {:else if reg.status === 'accepted'}
                                <span class="badge green">✓ Diterima</span>
                            {:else if reg.status === 'rejected'}
                                <span class="badge red">✕ Ditolak</span>
                            {/if}
                            {#if reg.notes}
                                <div class="notes-preview" title={reg.notes}>{reg.notes}</div>
                            {/if}
                        </td>
                        <td style="color:var(--text-muted);font-size:0.8125rem">
                            {reg.created_at ? new Date(reg.created_at).toLocaleDateString('id-ID') : '-'}
                        </td>
                        <td>
                            <div class="actions">
                                <Link href="/admin/verifikasi/{reg.id}" class="btn-sm btn-outline">Detail</Link>
                                {#if reg.status === 'pending'}
                                    <button class="btn-sm btn-green" onclick={() => openModal('verify', reg.id, reg.registration_number)}>Verifikasi</button>
                                {/if}
                            </div>
                        </td>
                    </tr>
                {:else}
                    <tr>
                        <td colspan="7" style="text-align:center;padding:2rem;color:var(--text-muted)">Tidak ada pendaftaran ditemukan.</td>
                    </tr>
                {/each}
            </tbody>
        </table>
    </div>

    <!-- Modals -->
    {#if activeModal}
        <div class="modal-overlay">
            <div class="modal-box">
                {#if activeModal.type === 'bulk_accept'}
                    <h3 class="modal-title">Bulk Accept (Terima Siswa Terpilih)</h3>
                    <p class="modal-desc">Anda akan menerima <strong>{selectedIds.length} siswa</strong> sekaligus.</p>
                    <form onsubmit={submitBulk}>
                        <div class="form-group">
                            <label for="bnotes" class="form-label">Catatan Penerimaan Masal (Opsional)</label>
                            <textarea id="bnotes" bind:value={bulkForm.notes} class="form-input" rows="3" placeholder="Selamat! Anda dinyatakan DITERIMA pada seleksi ini."></textarea>
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                            <button type="submit" class="btn-sm btn-green" disabled={bulkForm.processing}>Proses Terima ({selectedIds.length} Siswa)</button>
                        </div>
                    </form>
                {:else if activeModal.type === 'bulk_reject'}
                    <h3 class="modal-title">Bulk Reject (Tolak Siswa Terpilih)</h3>
                    <p class="modal-desc">Anda akan menolak <strong>{selectedIds.length} pendaftaran</strong> sekaligus.</p>
                    <form onsubmit={submitBulk}>
                        <div class="form-group">
                            <label for="brnotes" class="form-label">Alasan Penolakan Masal *</label>
                            <textarea id="brnotes" bind:value={bulkForm.notes} class="form-input" rows="3" placeholder="Alasan penolakan..." required></textarea>
                            {#if bulkForm.errors.notes}<div class="form-error">{bulkForm.errors.notes}</div>{/if}
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                            <button type="submit" class="btn-sm btn-red" disabled={bulkForm.processing}>Proses Tolak ({selectedIds.length} Siswa)</button>
                        </div>
                    </form>
                {:else if activeModal.type === 'import_csv'}
                    <h3 class="modal-title">Import Data / Status Pendaftaran CSV</h3>
                    <p class="modal-desc">Unggah berkas CSV untuk memperbarui status pendaftaran secara otomatis berdasarkan No. Registrasi.</p>
                    <form onsubmit={submitImport}>
                        <div class="form-group">
                            <label for="ifile" class="form-label">Pilih Berkas CSV *</label>
                            <input type="file" id="ifile" accept=".csv,text/csv" onchange={(e) => importForm.file = e.target.files[0]} class="form-input" required>
                            {#if importForm.errors.file}<div class="form-error">{importForm.errors.file}</div>{/if}
                        </div>
                        <div class="import-help">
                            <strong>Format Kolom CSV:</strong> No Registrasi, Status (DITERIMA / DITOLAK / TERVERIFIKASI), Catatan Panitia.
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                            <button type="submit" class="btn-sm btn-primary" disabled={importForm.processing}>Proses Import CSV</button>
                        </div>
                    </form>
                {:else if activeModal.type === 'verify' || activeModal.type === 'reject'}
                    <h3 class="modal-title">{activeModal.type === 'verify' ? 'Verifikasi Berkas' : 'Tolak Berkas'} ({activeModal.regNum})</h3>
                    <p class="modal-desc">{activeModal.type === 'verify' ? 'Konfirmasi verifikasi pendaftaran.' : 'Alasan penolakan berkas.'}</p>
                    <form onsubmit={submitAction}>
                        <div class="form-group">
                            <label for="n" class="form-label">Catatan {activeModal.type === 'reject' ? '*' : '(Opsional)'}</label>
                            <textarea id="n" bind:value={modalForm.notes} class="form-input" rows="3" required={activeModal.type === 'reject'}></textarea>
                            {#if modalForm.errors.notes}<div class="form-error">{modalForm.errors.notes}</div>{/if}
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                            <button type="submit" class="btn-sm" class:btn-green={activeModal.type === 'verify'} class:btn-red={activeModal.type === 'reject'} disabled={modalForm.processing}>
                                {activeModal.type === 'verify' ? 'Verifikasi' : 'Tolak Berkas'}
                            </button>
                        </div>
                    </form>
                {:else if activeModal.type === 'qr_scan'}
                    <h3 class="modal-title">Scan QR Code / No. Registrasi</h3>
                    <p class="modal-desc">Arahkan kamera ke Kartu Pendaftaran Siswa atau ketikkan No. Registrasi manual.</p>

                    <div style="margin-bottom: 1rem;">
                        <div id="qr-reader" style="width: 100%; min-height: 250px; background: #000; border-radius: 8px; overflow: hidden;"></div>
                        {#if cameraError}
                            <div class="camera-error-msg">{cameraError}</div>
                        {/if}
                    </div>

                    <form onsubmit={submitQrScan}>
                        <div class="form-group">
                            <label for="qr_num" class="form-label">Atau Ketik No. Registrasi / Scan Barcode Manual</label>
                            <input type="text" id="qr_num" bind:value={qrScanForm.registration_number} class="form-input" placeholder="contoh: REG-2026-0001" required>
                            {#if qrScanForm.errors.registration_number}<div class="form-error">{qrScanForm.errors.registration_number}</div>{/if}
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                            <button type="submit" class="btn-sm btn-save" disabled={qrScanForm.processing}>Cari Pendaftaran</button>
                        </div>
                    </form>
                {/if}
            </div>
        </div>
    {/if}
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .header-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }

    .btn-primary { padding: 0.5rem 1rem; border-radius: 6px; background: var(--color-primary); color: white; border: none; font-size: 0.8125rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.375rem; }
    .btn-secondary { padding: 0.5rem 0.875rem; border-radius: 6px; background: var(--card-bg); color: var(--text-primary); border: 1px solid var(--border-color); font-size: 0.8125rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.375rem; text-decoration: none; }
    .btn-secondary:hover { background: var(--card-bg-alt); border-color: var(--border-strong); }

    .status-tabs { display: flex; gap: 0.5rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem; overflow-x: auto; }
    :global(a.tab) { padding: 0.5rem 0.875rem; border-radius: 6px; font-size: 0.8125rem; font-weight: 600; color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 0.375rem; white-space: nowrap; }
    :global(a.tab:hover) { color: var(--text-primary); background: var(--card-bg-alt); }
    :global(a.tab.active) { background: var(--color-primary); color: white; }
    .count { font-size: 0.6875rem; padding: 0.1rem 0.375rem; border-radius: 10px; background: rgba(0,0,0,0.1); }
    :global(a.tab.active .count) { background: rgba(255,255,255,0.25); color: white; }

    .filter-bar { display: flex; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap; }
    .search-box { flex: 1; min-width: 240px; }
    .filter-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }
    .filter-select { padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; min-width: 160px; }

    .bulk-toolbar { background: var(--color-primary); color: white; padding: 0.75rem 1.25rem; border-radius: 8px; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; animation: fadeIn 0.2s ease; }
    .bulk-info { font-size: 0.875rem; font-weight: 700; }
    .bulk-buttons { display: flex; gap: 0.5rem; }
    .btn-bulk { padding: 0.375rem 0.875rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; cursor: pointer; border: none; }
    .btn-bulk-accept { background: #059669; color: white; }
    .btn-bulk-accept:hover { background: #047857; }
    .btn-bulk-reject { background: #dc2626; color: white; }
    .btn-bulk-reject:hover { background: #b91c1c; }

    .table-container { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; overflow-x: auto; }
    .data-table { width: 100%; border-collapse: collapse; min-width: 700px; }
    .data-table th { background: var(--card-bg-alt); padding: 0.75rem 1rem; text-align: left; font-size: 0.6875rem; font-weight: 600; color: var(--text-muted); border-bottom: 1px solid var(--border-color); text-transform: uppercase; }
    .data-table td { padding: 0.875rem 1rem; font-size: 0.8125rem; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
    .row-selected { background: rgba(21, 35, 106, 0.04); }

    .reg-num { font-family: monospace; font-weight: 700; color: var(--color-primary); }
    .user-cell { display: flex; align-items: center; gap: 0.625rem; }
    .user-avatar { width: 32px; height: 32px; border-radius: 6px; background: var(--color-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.6875rem; flex-shrink: 0; }
    .user-name { font-weight: 600; color: var(--text-primary); }
    .user-email { font-size: 0.75rem; color: var(--text-muted); }

    .wave-text { font-weight: 600; color: var(--text-primary); }
    .track-text { font-size: 0.75rem; color: var(--text-muted); }

    .badge { font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.5rem; border-radius: 4px; }
    .badge.yellow { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .badge.green { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.blue { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge.red { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .notes-preview { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .actions { display: flex; gap: 0.375rem; }
    :global(.btn-sm) { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); text-decoration: none; display: inline-flex; align-items: center; }
    .btn-green { background: #059669; color: white; border: none; }
    .btn-red { background: #dc2626; color: white; border: none; }
    .btn-save { background: var(--color-primary); color: white; border: none; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 480px; width: 100%; border: 1px solid var(--border-color); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .modal-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }

    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }
    .form-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.25rem; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }

    .import-help { background: var(--card-bg-alt); padding: 0.75rem; border-radius: 6px; font-size: 0.75rem; color: var(--text-muted); border: 1px solid var(--border-color); }

    .camera-error-msg { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.75rem; border-radius: 6px; font-size: 0.8125rem; margin-top: 0.5rem; }
</style>
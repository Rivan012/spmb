<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { announcements = [] } = $props();

    let showAddModal = $state(false);
    let editingAnnouncement = $state(null);

    let addForm = useForm({
        title: '',
        content: '',
        is_active: true,
        file: null,
    });

    let editForm = useForm({
        title: '',
        content: '',
        is_active: true,
        file: null,
        remove_file: false,
        _method: 'PUT',
    });

    function submitAdd(e) {
        e.preventDefault();
        addForm.post('/admin/announcements', {
            onSuccess: () => {
                showAddModal = false;
                addForm.reset();
            }
        });
    }

    function openEditModal(a) {
        editingAnnouncement = a;
        editForm.title = a.title;
        editForm.content = a.content;
        editForm.is_active = !!a.is_active;
        editForm.file = null;
        editForm.remove_file = false;
        editForm._method = 'PUT';
    }

    function submitEdit(e) {
        e.preventDefault();
        editForm.post(`/admin/announcements/${editingAnnouncement.id}`, {
            onSuccess: () => editingAnnouncement = null,
        });
    }

    let confirmState = $state({ show: false, id: null, title: '' });

    function deleteAnnouncement(aId, title) {
        confirmState = { show: true, id: aId, title };
    }

    function doDelete() {
        router.delete(`/admin/announcements/${confirmState.id}`);
        confirmState = { show: false, id: null, title: '' };
    }

    function isImage(fileName) {
        if (!fileName) return false;
        return /\.(jpg|jpeg|png|gif|webp)$/i.test(fileName);
    }
</script>

<AppLayout title="Kelola Pengumuman">
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengumuman & Informasi SPMB</h1>
            <p class="page-desc">Buat dan kelola pengumuman yang akan ditampilkan di Dashboard dan Landing Page.</p>
        </div>
        <button class="btn-primary" onclick={() => showAddModal = true}>+ Buat Pengumuman Baru</button>
    </div>

    <div class="announcements-list">
        {#each announcements as item}
            <div class="announcement-card">
                <div class="card-header">
                    <div class="title-section">
                        <h3 class="announcement-title">{item.title}</h3>
                        <span class="created-date">
                            {new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })}
                        </span>
                    </div>
                    <div>
                        {#if item.is_active}
                            <span class="badge active">Aktif</span>
                        {:else}
                            <span class="badge inactive">Draft / Nonaktif</span>
                        {/if}
                    </div>
                </div>

                <div class="announcement-content">
                    {item.content}
                </div>

                {#if item.file_url}
                    <div class="attachment-box">
                        <div class="attachment-label">Lampiran Berkas:</div>
                        {#if isImage(item.file_name)}
                            <div class="img-preview-box">
                                <img src={item.file_url} alt={item.file_name} class="attachment-img" />
                            </div>
                        {/if}
                        <a href={item.file_url} target="_blank" download={item.file_name} class="attachment-link">
                            <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh / Lihat: <strong>{item.file_name}</strong></span>
                        </a>
                    </div>
                {/if}

                <div class="card-footer">
                    <button class="btn-sm btn-outline" onclick={() => openEditModal(item)}>Edit</button>
                    <button class="btn-sm btn-danger" onclick={() => deleteAnnouncement(item.id, item.title)}>Hapus</button>
                </div>
            </div>
        {:else}
            <div class="empty-card">
                <p>Belum ada pengumuman yang dibuat.</p>
            </div>
        {/each}
    </div>

    <ConfirmModal
        show={confirmState.show}
        title="Hapus Pengumuman"
        message={`Yakin ingin menghapus pengumuman "${confirmState.title}"? Tindakan ini tidak dapat dibatalkan.`}
        confirmText="Ya, Hapus"
        variant="danger"
        onconfirm={doDelete}
        oncancel={() => confirmState = { show: false, id: null, title: '' }}
    />


    <!-- Add Modal -->
    {#if showAddModal}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Buat Pengumuman Baru</h3>
                <form onsubmit={submitAdd}>
                    <div class="form-group">
                        <label for="title" class="form-label">Judul Pengumuman</label>
                        <input type="text" id="title" bind:value={addForm.title} class="form-input" placeholder="contoh: Pengumuman Hasil Seleksi Gelombang 1" required>
                        {#if addForm.errors.title}<div class="form-error">{addForm.errors.title}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="content" class="form-label">Isi Pengumuman</label>
                        <textarea id="content" bind:value={addForm.content} class="form-input" rows="4" placeholder="Tuliskan detail pengumuman di sini..." required></textarea>
                        {#if addForm.errors.content}<div class="form-error">{addForm.errors.content}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="file" class="form-label">Lampiran Berkas (Opsional: Gambar, PDF, DOC, dll)</label>
                        <input type="file" id="file" onchange={(e) => addForm.file = e.target.files[0]} class="form-input">
                        {#if addForm.errors.file}<div class="form-error">{addForm.errors.file}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={addForm.is_active}>
                            <span>Status Aktif (Tampilkan di Dashboard & Landing Page)</span>
                        </label>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => showAddModal = false}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={addForm.processing}>Simpan Pengumuman</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Edit Modal -->
    {#if editingAnnouncement}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Edit Pengumuman</h3>
                <form onsubmit={submitEdit}>
                    <div class="form-group">
                        <label for="etitle" class="form-label">Judul Pengumuman</label>
                        <input type="text" id="etitle" bind:value={editForm.title} class="form-input" required>
                        {#if editForm.errors.title}<div class="form-error">{editForm.errors.title}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="econtent" class="form-label">Isi Pengumuman</label>
                        <textarea id="econtent" bind:value={editForm.content} class="form-input" rows="4" required></textarea>
                        {#if editForm.errors.content}<div class="form-error">{editForm.errors.content}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="efile" class="form-label">Ganti/Tambah Lampiran (Opsional)</label>
                        {#if editingAnnouncement.file_name && !editForm.remove_file}
                            <div class="current-file-info">
                                <span>File saat ini: <strong>{editingAnnouncement.file_name}</strong></span>
                                <label class="checkbox-label" style="display:inline-flex;margin-left:0.5rem">
                                    <input type="checkbox" bind:checked={editForm.remove_file}>
                                    <span style="color:#b91c1c">Hapus Lampiran</span>
                                </label>
                            </div>
                        {/if}
                        <input type="file" id="efile" onchange={(e) => editForm.file = e.target.files[0]} class="form-input" style="margin-top:0.375rem">
                        {#if editForm.errors.file}<div class="form-error">{editForm.errors.file}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={editForm.is_active}>
                            <span>Status Aktif</span>
                        </label>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => editingAnnouncement = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={editForm.processing}>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .btn-primary { padding: 0.5rem 1rem; border-radius: 6px; background: var(--color-primary); color: white; border: none; font-size: 0.8125rem; font-weight: 600; cursor: pointer; }

    .announcements-list { display: flex; flex-direction: column; gap: 1rem; }
    .announcement-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; }
    .card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; gap: 1rem; }
    .title-section { flex: 1; }
    .announcement-title { font-size: 1.0625rem; font-weight: 700; color: var(--text-primary); margin: 0; line-height: 1.3; }
    .created-date { font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.25rem; }

    .announcement-content { font-size: 0.875rem; color: var(--text-body); line-height: 1.6; white-space: pre-wrap; margin-bottom: 1rem; }

    .attachment-box { background: var(--card-bg-alt); border: 1px solid var(--border-color); border-radius: 6px; padding: 0.75rem 1rem; margin-bottom: 1rem; }
    .attachment-label { font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase; }
    .attachment-link { display: inline-flex; align-items: center; gap: 0.375rem; font-size: 0.8125rem; color: var(--color-primary); text-decoration: none; font-weight: 500; }
    .attachment-link:hover { text-decoration: underline; }
    .img-preview-box { margin-bottom: 0.5rem; max-width: 320px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border-color); }
    .attachment-img { width: 100%; height: auto; display: block; object-fit: cover; }
    .current-file-info { font-size: 0.8125rem; color: var(--text-body); background: var(--card-bg-alt); padding: 0.375rem 0.625rem; border-radius: 4px; margin-bottom: 0.375rem; border: 1px solid var(--border-color); }

    .badge { font-size: 0.6875rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 4px; white-space: nowrap; }
    .badge.active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.inactive { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .card-footer { display: flex; gap: 0.5rem; justify-content: flex-end; padding-top: 0.75rem; border-top: 1px solid var(--border-color); }
    .btn-sm { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-danger { border-color: #dc2626; color: #dc2626; }
    .btn-save { background: var(--color-primary); color: white; border: none; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 520px; width: 100%; border: 1px solid var(--border-color); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 1.25rem; }

    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; font-family: inherit; }
    .checkbox-label { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: var(--text-body); cursor: pointer; }
    .form-error { font-size: 0.75rem; color: #b91c1c; margin-top: 0.25rem; }

    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }
    .empty-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 3rem; text-align: center; color: var(--text-muted); }
</style>

<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { documentTypes = [] } = $props();

    let showAddModal = $state(false);
    let editingDocType = $state(null);

    let addForm = useForm({
        name: '',
        description: '',
        is_required: true,
    });

    let editForm = useForm({
        name: '',
        description: '',
        is_required: true,
        is_active: true,
    });

    function submitAdd(e) {
        e.preventDefault();
        addForm.post('/admin/document-types', {
            onSuccess: () => {
                showAddModal = false;
                addForm.reset();
            }
        });
    }

    function openEditModal(dt) {
        editingDocType = dt;
        editForm.name = dt.name;
        editForm.description = dt.description || '';
        editForm.is_required = !!dt.is_required;
        editForm.is_active = !!dt.is_active;
    }

    function submitEdit(e) {
        e.preventDefault();
        editForm.put(`/admin/document-types/${editingDocType.id}`, {
            onSuccess: () => editingDocType = null,
        });
    }

    let confirmState = $state({ show: false, id: null, name: '' });

    function deleteDocType(dtId, name) {
        confirmState = { show: true, id: dtId, name };
    }

    function doDelete() {
        router.delete(`/admin/document-types/${confirmState.id}`);
        confirmState = { show: false, id: null, name: '' };
    }
</script>

<AppLayout title="Syarat Dokumen">
    <div class="page-header">
        <div>
            <h1 class="page-title">Syarat Dokumen Pendaftaran</h1>
            <p class="page-desc">Atur berkas persyaratan yang wajib atau opsional diunggah oleh calon siswa.</p>
        </div>
        <button class="btn-primary" onclick={() => showAddModal = true}>+ Tambah Persyaratan Dokumen</button>
    </div>

    <div class="doc-types-grid">
        {#each documentTypes as dt}
            <div class="dt-card">
                <div class="dt-header">
                    <div>
                        <h3 class="dt-name">{dt.name}</h3>
                        <p class="dt-desc">{dt.description || 'Tidak ada keterangan.'}</p>
                    </div>
                    <div class="badges">
                        {#if dt.is_required}
                            <span class="badge req">Wajib</span>
                        {:else}
                            <span class="badge opt">Opsional</span>
                        {/if}
                        {#if dt.is_active}
                            <span class="badge active">Aktif</span>
                        {:else}
                            <span class="badge inactive">Nonaktif</span>
                        {/if}
                    </div>
                </div>

                <div class="dt-meta">
                    Siswa terunggah: <strong>{dt.student_documents_count || 0} Siswa</strong>
                </div>

                <div class="dt-footer">
                    <button class="btn-sm btn-outline" onclick={() => openEditModal(dt)}>Edit</button>
                    <button class="btn-sm btn-danger" onclick={() => deleteDocType(dt.id, dt.name)}>Hapus</button>
                </div>
            </div>
        {:else}
            <div class="empty-card">
                <p>Belum ada persyaratan dokumen yang diatur.</p>
            </div>
        {/each}
    </div>

    <!-- Add Modal -->
    {#if showAddModal}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Tambah Syarat Dokumen</h3>
                <form onsubmit={submitAdd}>
                    <div class="form-group">
                        <label for="dname" class="form-label">Nama Dokumen</label>
                        <input type="text" id="dname" bind:value={addForm.name} class="form-input" placeholder="misal: Kartu Keluarga (KK)" required>
                    </div>
                    <div class="form-group">
                        <label for="ddesc" class="form-label">Keterangan / Panduan</label>
                        <textarea id="ddesc" bind:value={addForm.description} class="form-input" rows="2" placeholder="Scan Asli KK format PDF / JPG"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={addForm.is_required}>
                            <span>Dokumen Wajib (Wajib diunggah siswa)</span>
                        </label>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => showAddModal = false}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={addForm.processing}>Simpan Syarat</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Edit Modal -->
    {#if editingDocType}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Edit Syarat Dokumen</h3>
                <form onsubmit={submitEdit}>
                    <div class="form-group">
                        <label for="ename" class="form-label">Nama Dokumen</label>
                        <input type="text" id="ename" bind:value={editForm.name} class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="edesc" class="form-label">Keterangan</label>
                        <textarea id="edesc" bind:value={editForm.description} class="form-input" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={editForm.is_required}>
                            <span>Dokumen Wajib</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={editForm.is_active}>
                            <span>Status Aktif</span>
                        </label>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => editingDocType = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={editForm.processing}>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
    <ConfirmModal
        show={confirmState.show}
        title="Hapus Persyaratan Dokumen"
        message={`Yakin ingin menghapus persyaratan "${confirmState.name}"?`}
        confirmText="Ya, Hapus"
        variant="danger"
        onconfirm={doDelete}
        oncancel={() => confirmState = { show: false, id: null, name: '' }}
    />
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .btn-primary { padding: 0.5rem 1rem; border-radius: 6px; background: var(--color-primary); color: white; border: none; font-size: 0.8125rem; font-weight: 600; cursor: pointer; }

    .doc-types-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.25rem; }
    @media (max-width: 480px) { .doc-types-grid { grid-template-columns: 1fr; } }
    .dt-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; }
    .dt-header { margin-bottom: 0.75rem; }
    .dt-name { font-size: 1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .dt-desc { font-size: 0.75rem; color: var(--text-muted); }

    .badges { display: flex; gap: 0.375rem; margin-top: 0.5rem; }
    .badge { font-size: 0.6875rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 4px; }
    .badge.req { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .badge.opt { background: var(--card-bg-alt); color: var(--text-muted); border: 1px solid var(--border-color); }
    .badge.active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.inactive { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .dt-meta { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 1rem; padding-top: 0.5rem; border-top: 1px solid var(--border-color); }

    .dt-footer { display: flex; gap: 0.5rem; justify-content: flex-end; margin-top: auto; }
    .btn-sm { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-danger { border-color: #dc2626; color: #dc2626; }
    .btn-save { background: var(--color-primary); color: white; border: none; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 440px; width: 100%; border: 1px solid var(--border-color); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 1.25rem; }

    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }
    .checkbox-label { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: var(--text-body); cursor: pointer; }

    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }
    .empty-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 3rem; text-align: center; color: var(--text-muted); }
</style>
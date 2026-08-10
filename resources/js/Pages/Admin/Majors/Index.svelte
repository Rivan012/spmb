<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { majors = [] } = $props();

    let showAddModal = $state(false);
    let editingMajor = $state(null);

    let addForm = useForm({
        code: '',
        name: '',
        description: '',
        is_active: true,
    });

    let editForm = useForm({
        code: '',
        name: '',
        description: '',
        is_active: true,
    });

    function submitAdd(e) {
        e.preventDefault();
        addForm.post('/admin/majors', {
            onSuccess: () => {
                showAddModal = false;
                addForm.reset();
            }
        });
    }

    function openEditModal(m) {
        editingMajor = m;
        editForm.code = m.code;
        editForm.name = m.name;
        editForm.description = m.description || '';
        editForm.is_active = !!m.is_active;
    }

    function submitEdit(e) {
        e.preventDefault();
        editForm.put(`/admin/majors/${editingMajor.id}`, {
            onSuccess: () => editingMajor = null,
        });
    }

    let confirmState = $state({ show: false, id: null, name: '' });

    function deleteMajor(mId, name) {
        confirmState = { show: true, id: mId, name };
    }

    function doDelete() {
        router.delete(`/admin/majors/${confirmState.id}`);
        confirmState = { show: false, id: null, name: '' };
    }
</script>

<AppLayout title="Kelola Jurusan">
    <div class="page-header">
        <div>
            <h1 class="page-title">Program & Jurusan Keahlian SMK</h1>
            <p class="page-desc">Kelola daftar jurusan keahlian yang dapat dipilih oleh calon siswa baru.</p>
        </div>
        <button class="btn-primary" onclick={() => showAddModal = true}>+ Tambah Jurusan Baru</button>
    </div>

    <div class="majors-grid">
        {#each majors as m}
            <div class="major-card">
                <div class="major-header">
                    <div>
                        <div class="code-badge">{m.code}</div>
                        <h3 class="major-name">{m.name}</h3>
                    </div>
                    <div>
                        {#if m.is_active}
                            <span class="badge active">Aktif</span>
                        {:else}
                            <span class="badge inactive">Nonaktif</span>
                        {/if}
                    </div>
                </div>

                <p class="major-desc">{m.description || 'Tidak ada deskripsi.'}</p>

                <div class="major-meta">
                    Pendaftar: <strong>{m.registrations_count || 0} Siswa</strong>
                </div>

                <div class="major-footer">
                    <button class="btn-sm btn-outline" onclick={() => openEditModal(m)}>Edit Jurusan</button>
                    <button class="btn-sm btn-danger" onclick={() => deleteMajor(m.id, m.name)}>Hapus</button>
                </div>
            </div>
        {:else}
            <div class="empty-card">
                <p>Belum ada jurusan yang dibuat.</p>
            </div>
        {/each}
    </div>

    <!-- Add Modal -->
    {#if showAddModal}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Tambah Jurusan Baru</h3>
                <form onsubmit={submitAdd}>
                    <div class="form-group">
                        <label for="mcode" class="form-label">Kode Jurusan (Singkatan)</label>
                        <input type="text" id="mcode" bind:value={addForm.code} class="form-input" placeholder="misal: TJKT, PPLG, DKV" required style="text-transform:uppercase">
                        {#if addForm.errors.code}<div class="form-error">{addForm.errors.code}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="mname" class="form-label">Nama Jurusan Lengkap</label>
                        <input type="text" id="mname" bind:value={addForm.name} class="form-input" placeholder="Teknik Jaringan Komputer dan Telekomunikasi" required>
                        {#if addForm.errors.name}<div class="form-error">{addForm.errors.name}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="mdesc" class="form-label">Deskripsi / Konsentrasi Keahlian</label>
                        <textarea id="mdesc" bind:value={addForm.description} class="form-input" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={addForm.is_active}>
                            <span>Status Aktif (Dapat dipilih calon siswa)</span>
                        </label>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => showAddModal = false}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={addForm.processing}>Simpan Jurusan</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Edit Modal -->
    {#if editingMajor}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Edit Jurusan ({editingMajor.code})</h3>
                <form onsubmit={submitEdit}>
                    <div class="form-group">
                        <label for="ecode" class="form-label">Kode Jurusan</label>
                        <input type="text" id="ecode" bind:value={editForm.code} class="form-input" required style="text-transform:uppercase">
                        {#if editForm.errors.code}<div class="form-error">{editForm.errors.code}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="ename" class="form-label">Nama Jurusan Lengkap</label>
                        <input type="text" id="ename" bind:value={editForm.name} class="form-input" required>
                        {#if editForm.errors.name}<div class="form-error">{editForm.errors.name}</div>{/if}
                    </div>
                    <div class="form-group">
                        <label for="edesc" class="form-label">Deskripsi</label>
                        <textarea id="edesc" bind:value={editForm.description} class="form-input" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" bind:checked={editForm.is_active}>
                            <span>Status Aktif</span>
                        </label>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => editingMajor = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={editForm.processing}>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
    <ConfirmModal
        show={confirmState.show}
        title="Hapus Jurusan"
        message={`Yakin ingin menghapus jurusan "${confirmState.name}"?`}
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

    .majors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.25rem; }
    @media (max-width: 480px) { .majors-grid { grid-template-columns: 1fr; } }
    .major-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; }
    .major-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; }
    .code-badge { display: inline-block; font-size: 0.75rem; font-weight: 800; padding: 0.125rem 0.5rem; border-radius: 4px; background: var(--color-primary); color: white; margin-bottom: 0.375rem; }
    .major-name { font-size: 1rem; font-weight: 700; color: var(--text-primary); margin: 0; line-height: 1.3; }
    .major-desc { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 1rem; }

    .badge { font-size: 0.6875rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 4px; }
    .badge.active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.inactive { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .major-meta { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 1rem; padding-top: 0.5rem; border-top: 1px solid var(--border-color); }

    .major-footer { display: flex; gap: 0.5rem; justify-content: flex-end; margin-top: auto; }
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
    .form-error { font-size: 0.75rem; color: #b91c1c; margin-top: 0.25rem; }

    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }
    .empty-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 3rem; text-align: center; color: var(--text-muted); }
</style>

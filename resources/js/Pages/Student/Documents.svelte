<script>
    import AppLayout from '../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { user = {}, profile = {}, documentTypes = [], uploadedDocuments = {} } = $props();

    let activeModalDoc = $state(null);
    let selectedFile = $state(null);
    let previewModalDoc = $state(null);

    let form = useForm({
        document_type_id: '',
        document_file: null,
    });

    function openUploadModal(docType) {
        activeModalDoc = docType;
        form.document_type_id = docType.id;
        form.document_file = null;
        selectedFile = null;
    }

    function closeModal() {
        activeModalDoc = null;
    }

    function handleFileChange(e) {
        const file = e.target.files[0];
        if (file) {
            form.document_file = file;
            selectedFile = file;
        }
    }

    function submitUpload(e) {
        e.preventDefault();
        form.post('/dokumen', {
            onSuccess: () => closeModal(),
        });
    }

    let deleteConfirm = $state({ show: false, id: null });

    function deleteDocument(docId) {
        deleteConfirm = { show: true, id: docId };
    }

    function doDelete() {
        router.delete(`/dokumen/${deleteConfirm.id}`);
        deleteConfirm = { show: false, id: null };
    }

    function previewDoc(doc) {
        previewModalDoc = doc;
    }

    function closePreview() {
        previewModalDoc = null;
    }
</script>

<AppLayout title="Unggah Dokumen">
    <div class="page-header">
        <div>
            <h1 class="page-title">Unggah Dokumen Pendaftaran</h1>
            <p class="page-desc">Unggah berkas pendaftaran sesuai persyaratan (Format JPG, PNG, PDF; Max 2 MB per berkas). Dokumen otomatis dikonversi ke Base64.</p>
        </div>
        {#if profile?.is_permanent}
            <span class="badge-locked">🔒 Permanen (Terkunci)</span>
        {/if}
    </div>

    <div class="doc-grid">
        {#each documentTypes as dt}
            {@const uploaded = uploadedDocuments[dt.id]}
            <div class="doc-card">
                <div class="doc-card-header">
                    <div class="doc-title-row">
                        <span class="doc-title">{dt.name}</span>
                        {#if dt.is_required}
                            <span class="badge-req">Wajib</span>
                        {:else}
                            <span class="badge-opt">Opsional</span>
                        {/if}
                    </div>
                    <p class="doc-desc">{dt.description || 'Tidak ada keterangan.'}</p>
                </div>

                <div class="doc-card-body">
                    {#if uploaded}
                        <div class="doc-status uploaded">
                            <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Terunggah: {uploaded.file_name}</span>
                        </div>
                        <div class="doc-meta">
                            Ukuran: {(uploaded.file_size / 1024).toFixed(1)} KB &middot; Format: Base64
                        </div>
                    {:else}
                        <div class="doc-status empty">
                            <span>Belum ada dokumen</span>
                        </div>
                    {/if}
                </div>

                <div class="doc-card-footer">
                    {#if uploaded}
                        <button type="button" class="btn-sm btn-outline" onclick={() => previewDoc(uploaded)}>Lihat</button>
                        {#if !profile?.is_permanent}
                            <button type="button" class="btn-sm btn-outline" onclick={() => openUploadModal(dt)}>Ganti</button>
                            <button type="button" class="btn-sm btn-danger" onclick={() => deleteDocument(uploaded.id)}>Hapus</button>
                        {/if}
                    {:else if !profile?.is_permanent}
                        <button type="button" class="btn-sm btn-primary" onclick={() => openUploadModal(dt)}>Unggah Dokumen</button>
                    {/if}
                </div>
            </div>
        {/each}
    </div>

    <!-- Upload Modal -->
    {#if activeModalDoc}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Unggah {activeModalDoc.name}</h3>
                <p class="modal-desc">Pilih berkas JPG, PNG, atau PDF (Maksimal 2 MB).</p>

                <form onsubmit={submitUpload}>
                    <div class="form-group">
                        <input type="file" accept=".jpg,.jpeg,.png,.pdf" onchange={handleFileChange} class="file-input" required>
                    </div>

                    {#if selectedFile}
                        <div class="file-info">
                            File terpilih: <strong>{selectedFile.name}</strong> ({(selectedFile.size / 1024).toFixed(1)} KB)
                        </div>
                    {/if}

                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                        <button type="submit" class="btn-sm btn-primary" disabled={form.processing}>
                            {form.processing ? 'Mengunggah...' : 'Simpan Dokumen'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Preview Modal -->
    {#if previewModalDoc}
        <div class="modal-overlay">
            <div class="modal-box preview-box">
                <div class="preview-header">
                    <h3>{previewModalDoc.file_name}</h3>
                    <button type="button" class="btn-close" onclick={closePreview}>&times;</button>
                </div>
                <div class="preview-body">
                    {#if previewModalDoc.file_type.startsWith('image/')}
                        <img src={previewModalDoc.file_base64} alt={previewModalDoc.file_name} style="max-width:100%">
                    {:else if previewModalDoc.file_type === 'application/pdf'}
                        <iframe src={previewModalDoc.file_base64} title={previewModalDoc.file_name} style="width:100%;height:60vh;border:none"></iframe>
                    {:else}
                        <p>Format file tidak dapat ditayangkan langsung.</p>
                    {/if}
                </div>
            </div>
        </div>
    {/if}
    <ConfirmModal
        show={deleteConfirm.show}
        title="Hapus Dokumen"
        message="Yakin ingin menghapus dokumen ini? Anda perlu mengunggah ulang nanti."
        confirmText="Ya, Hapus"
        variant="danger"
        onconfirm={doDelete}
        oncancel={() => deleteConfirm = { show: false, id: null }}
    />
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }
    .badge-locked { display: inline-flex; align-items: center; padding: 0.375rem 0.75rem; border-radius: 6px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.8125rem; font-weight: 600; }

    .doc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.25rem; }
    .doc-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; }
    .doc-title-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.375rem; }
    .doc-title { font-size: 0.9375rem; font-weight: 700; color: var(--text-primary); }
    .badge-req { font-size: 0.6875rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 4px; background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .badge-opt { font-size: 0.6875rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 4px; background: var(--card-bg-alt); color: var(--text-muted); border: 1px solid var(--border-color); }
    .doc-desc { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 1rem; }

    .doc-status { font-size: 0.8125rem; font-weight: 600; display: flex; align-items: center; gap: 0.375rem; margin-bottom: 0.25rem; }
    .doc-status.uploaded { color: #059669; }
    .doc-status.empty { color: var(--text-muted); }
    .doc-meta { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 1rem; }

    .doc-card-footer { display: flex; gap: 0.5rem; margin-top: auto; }
    .btn-sm { padding: 0.375rem 0.75rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; cursor: pointer; border: 1px solid var(--border-color); }
    .btn-primary { background: var(--color-primary); color: white; border: none; }
    .btn-outline { background: transparent; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-danger { background: transparent; color: #dc2626; border-color: #dc2626; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 480px; width: 100%; border: 1px solid var(--border-color); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .modal-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }
    .file-input { width: 100%; font-size: 0.8125rem; color: var(--text-body); }
    .file-info { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.75rem; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }

    .preview-box { max-width: 720px; }
    .preview-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; }
    .btn-close { font-size: 1.5rem; background: none; border: none; cursor: pointer; color: var(--text-muted); }
</style>
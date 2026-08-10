<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import { useForm, Link } from '@inertiajs/svelte';

    let { registration = {} } = $props();

    let user = $derived(registration.user || {});
    let profile = $derived(user.student_profile || {});
    let grades = $derived(user.grades || []);
    let documents = $derived(user.documents || []);

    let activeModal = $state(null); // 'verify' | 'reject'
    let previewDoc = $state(null);

    let modalForm = useForm({
        notes: '',
    });

    function openActionModal(type) {
        activeModal = type;
        modalForm.notes = '';
    }

    function closeModal() {
        activeModal = null;
    }

    function submitAction(e) {
        e.preventDefault();
        const url = `/admin/verifikasi/${registration.id}/${activeModal}`;
        modalForm.post(url, {
            onSuccess: () => closeModal(),
        });
    }
</script>

<AppLayout title="Detail Pendaftaran">
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Pendaftaran {registration.registration_number}</h1>
            <p class="page-desc">Data lengkap pendaftar: {user.name}</p>
        </div>
        <Link href="/admin/verifikasi" class="btn-back">&larr; Kembali</Link>
    </div>

    <!-- Registration Info -->
    <div class="card">
        <h2 class="card-title">Informasi Pendaftaran</h2>
        <div class="grid-3">
            <div>
                <span class="label">No. Pendaftaran</span>
                <span class="val mono">{registration.registration_number}</span>
            </div>
            <div>
                <span class="label">Status</span>
                <div>
                    {#if registration.status === 'pending'}
                        <span class="badge yellow">Menunggu Verifikasi</span>
                    {:else if registration.status === 'verified'}
                        <span class="badge blue">Berkas Terverifikasi</span>
                    {:else if registration.status === 'accepted'}
                        <span class="badge green">✓ DITERIMA (Lolos Seleksi)</span>
                    {:else if registration.status === 'rejected'}
                        <span class="badge red">✕ DITOLAK</span>
                    {/if}
                </div>
            </div>
            <div>
                <span class="label">Tanggal Daftar</span>
                <span class="val">{registration.created_at ? new Date(registration.created_at).toLocaleDateString('id-ID') : '-'}</span>
            </div>
            <div>
                <span class="label">Gelombang</span>
                <span class="val">{registration.wave?.name}</span>
            </div>
            <div>
                <span class="label">Jalur</span>
                <span class="val">{registration.track?.name}</span>
            </div>
            <div>
                <span class="label">Jurusan Keahlian</span>
                <span class="val">{registration.major?.name || '-'} ({registration.major?.code || ''})</span>
            </div>
        </div>
        {#if registration.notes}
            <div class="notes-box">
                <strong>Catatan Panitia:</strong> {registration.notes}
            </div>
        {/if}
    </div>

    <!-- Biodata Siswa -->
    {#if profile}
        <div class="card">
            <h2 class="card-title">Biodata Siswa & Orang Tua</h2>

            <h3 class="sub-heading">Data Pribadi</h3>
            <div class="grid-3 mb">
                <div><span class="label">Nama Lengkap</span><span class="val">{user.name}</span></div>
                <div><span class="label">Email</span><span class="val">{user.email}</span></div>
                <div><span class="label">NISN</span><span class="val">{profile.nisn || '-'}</span></div>
                <div><span class="label">NIK</span><span class="val">{profile.nik || '-'}</span></div>
                <div><span class="label">No. HP</span><span class="val">{profile.phone || '-'}</span></div>
                <div><span class="label">Jenis Kelamin</span><span class="val">{profile.gender === 'L' ? 'Laki-laki' : 'Perempuan'}</span></div>
                <div><span class="label">Tempat, Tgl Lahir</span><span class="val">{profile.birth_place || '-'}, {profile.birth_date ? new Date(profile.birth_date).toLocaleDateString('id-ID') : '-'}</span></div>
            </div>
            <div class="mb"><span class="label">Alamat</span><span class="val">{profile.address || '-'}</span></div>

            <h3 class="sub-heading">Sekolah Asal (SMP/MTs)</h3>
            <div class="grid-3 mb">
                <div><span class="label">Nama Sekolah</span><span class="val">{profile.school_name || '-'}</span></div>
                <div><span class="label">NPSN</span><span class="val">{profile.school_npsn || '-'}</span></div>
                <div><span class="label">Tahun Lulus</span><span class="val">{profile.graduation_year || '-'}</span></div>
            </div>

            <h3 class="sub-heading">Data Orang Tua</h3>
            <div class="grid-2 mb">
                <div>
                    <span class="label">Ayah</span>
                    <div class="val">{profile.father_name || '-'} ({profile.father_occupation || '-'})</div>
                </div>
                <div>
                    <span class="label">Ibu</span>
                    <div class="val">{profile.mother_name || '-'} ({profile.mother_occupation || '-'})</div>
                </div>
            </div>
        </div>
    {/if}

    <!-- Nilai Rapor -->
    <div class="card">
        <h2 class="card-title">Nilai Rapor Semester 1-5</h2>
        <table class="table-mini">
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>Matematika</th>
                    <th>B. Indonesia</th>
                    <th>B. Inggris</th>
                    <th>IPA</th>
                    <th>Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                {#each grades as g}
                    <tr>
                        <td style="font-weight:600">Semester {g.semester}</td>
                        <td>{g.math ?? '-'}</td>
                        <td>{g.indonesian ?? '-'}</td>
                        <td>{g.english ?? '-'}</td>
                        <td>{g.science ?? '-'}</td>
                        <td style="font-weight:700;color:var(--color-primary)">{g.average ? Number(g.average).toFixed(2) : '-'}</td>
                    </tr>
                {:else}
                    <tr><td colspan="6" style="text-align:center;padding:1rem;color:var(--text-muted)">Belum ada data nilai.</td></tr>
                {/each}
            </tbody>
        </table>
    </div>

    <!-- Dokumen -->
    <div class="card">
        <h2 class="card-title">Dokumen yang Diunggah</h2>
        <div class="doc-list">
            {#each documents as doc}
                <div class="doc-item">
                    <div>
                        <div class="doc-name">{doc.file_name}</div>
                        <div class="doc-type">{doc.document_type?.name || 'Dokumen'} &middot; {(doc.file_size / 1024).toFixed(1)} KB</div>
                    </div>
                    <button class="btn-sm btn-outline" onclick={() => previewDoc = doc}>Lihat Dokumen</button>
                </div>
            {:else}
                <p style="font-size:0.8125rem;color:var(--text-muted)">Belum ada dokumen diunggah.</p>
            {/each}
        </div>
    </div>

    <!-- Actions Bar -->
    <div class="card action-bar">
        <h2 class="card-title" style="margin-bottom:0.75rem">Keputusan & Tindakan Seleksi</h2>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap">
            {#if registration.status !== 'accepted'}
                <button class="btn-action btn-green" onclick={() => openActionModal('accept')}>★ TERIMA SISWA (Lolos)</button>
            {/if}
            {#if registration.status === 'pending'}
                <button class="btn-action btn-blue" onclick={() => openActionModal('verify')}>✓ Verifikasi Berkas</button>
            {/if}
            {#if registration.status !== 'rejected'}
                <button class="btn-action btn-red" onclick={() => openActionModal('reject')}>✕ TOLAK SISWA / Berkas</button>
            {/if}
        </div>
    </div>

    <!-- Action Modal -->
    {#if activeModal}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">
                    {#if activeModal === 'accept'}
                        Terima Siswa (Lolos Seleksi)
                    {:else if activeModal === 'verify'}
                        Verifikasi Berkas Pendaftaran
                    {:else}
                        Tolak Siswa / Pendaftaran
                    {/if}
                </h3>
                <p class="modal-desc">
                    {#if activeModal === 'accept'}
                        Siswa akan dinyatakan DITERIMA pada seleksi SPMB gelombang ini.
                    {:else if activeModal === 'verify'}
                        Berkas pendaftaran dinyatakan LENGKAP & VALID.
                    {:else}
                        Siswa dinyatakan DITOLAK. Siswa dapat mendaftar kembali di gelombang berikutnya jika dibuka.
                    {/if}
                </p>
                <form onsubmit={submitAction}>
                    <div class="form-group">
                        <label for="n" class="form-label">Catatan Panitia {activeModal === 'reject' ? '*' : '(Opsional)'}</label>
                        <textarea id="n" bind:value={modalForm.notes} class="form-input" rows="3" placeholder={activeModal === 'accept' ? 'Selamat! Anda diterima...' : 'Alasan penolakan...'} required={activeModal === 'reject'}></textarea>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={closeModal}>Batal</button>
                        <button type="submit" class="btn-sm" class:btn-green={activeModal === 'accept'} class:btn-blue={activeModal === 'verify'} class:btn-red={activeModal === 'reject'} disabled={modalForm.processing}>
                            {activeModal === 'accept' ? 'Simpan Decision DITERIMA' : activeModal === 'verify' ? 'Simpan Verifikasi' : 'Simpan Decision DITOLAK'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Preview Modal -->
    {#if previewDoc}
        <div class="modal-overlay">
            <div class="modal-box preview-box">
                <div class="preview-header">
                    <h3>{previewDoc.file_name}</h3>
                    <button class="btn-close" onclick={() => previewDoc = null}>&times;</button>
                </div>
                <div class="preview-body">
                    {#if previewDoc.file_type.startsWith('image/')}
                        <img src={previewDoc.file_base64} alt={previewDoc.file_name} style="max-width:100%">
                    {:else if previewDoc.file_type === 'application/pdf'}
                        <iframe src={previewDoc.file_base64} title={previewDoc.file_name} style="width:100%;height:60vh;border:none"></iframe>
                    {:else}
                        <p>Format file tidak dapat ditayangkan langsung.</p>
                    {/if}
                </div>
            </div>
        </div>
    {/if}
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    :global(.btn-back) { padding: 0.5rem 0.875rem; border-radius: 6px; border: 1px solid var(--border-color); background: transparent; color: var(--text-body); font-size: 0.8125rem; text-decoration: none; font-weight: 500; }

    .card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; margin-bottom: 1.25rem; }
    .card-title { font-size: 1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 1rem; padding-bottom: 0.625rem; border-bottom: 1px solid var(--border-color); }
    .sub-heading { font-size: 0.8125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; text-transform: uppercase; }

    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    @media (max-width: 768px) { .grid-3, .grid-2 { grid-template-columns: 1fr; } }
    .mb { margin-bottom: 1.25rem; }

    .label { font-size: 0.6875rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem; }
    .val { font-size: 0.875rem; font-weight: 600; color: var(--text-primary); }
    .mono { font-family: monospace; color: var(--color-primary); }

    .badge { font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.5rem; border-radius: 4px; }
    .badge.yellow { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .badge.green { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.blue { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge.red { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .notes-box { margin-top: 1rem; padding: 0.75rem; background: var(--card-bg-alt); border-radius: 6px; border: 1px solid var(--border-color); font-size: 0.8125rem; }

    .table-mini { width: 100%; border-collapse: collapse; }
    .table-mini th { font-size: 0.6875rem; color: var(--text-muted); text-align: left; padding: 0.5rem 0.75rem; background: var(--card-bg-alt); border-bottom: 1px solid var(--border-color); }
    .table-mini td { font-size: 0.8125rem; padding: 0.625rem 0.75rem; border-bottom: 1px solid var(--border-color); }

    .doc-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .doc-item { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; }
    @media (max-width: 480px) { .doc-item { flex-direction: column; align-items: flex-start; gap: 0.5rem; } }
    .doc-name { font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); }
    .doc-type { font-size: 0.75rem; color: var(--text-muted); }

    .btn-sm { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-green { background: #059669; color: white; border: none; }
    .btn-blue { background: #2563eb; color: white; border: none; }
    .btn-red { background: #dc2626; color: white; border: none; }

    .btn-action { padding: 0.625rem 1.25rem; border-radius: 6px; border: none; font-size: 0.8125rem; font-weight: 600; cursor: pointer; color: white; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 440px; width: 100%; border: 1px solid var(--border-color); }
    .preview-box { max-width: 720px; }
    .preview-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; }
    .btn-close { font-size: 1.5rem; background: none; border: none; cursor: pointer; color: var(--text-muted); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .modal-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }
    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }
</style>
<script>
    import AppLayout from '../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { user = {}, profile = {} } = $props();

    let form = useForm({
        name: user.name || '',
        nisn: profile.nisn || '',
        nik: profile.nik || '',
        phone: profile.phone || '',
        gender: profile.gender || 'L',
        birth_place: profile.birth_place || '',
        birth_date: profile.birth_date ? profile.birth_date.split('T')[0] : '',
        address: profile.address || '',

        school_name: profile.school_name || '',
        school_npsn: profile.school_npsn || '',
        school_address: profile.school_address || '',
        graduation_year: profile.graduation_year || 2026,
        previous_major: profile.previous_major || 'IPA',

        father_name: profile.father_name || '',
        father_nik: profile.father_nik || '',
        father_birth_year: profile.father_birth_year || 1975,
        father_education: profile.father_education || 'SMA/SMK',
        father_occupation: profile.father_occupation || 'Karyawan Swasta',
        father_income: profile.father_income || 'Rp 3.000.000 - Rp 5.000.000',

        mother_name: profile.mother_name || '',
        mother_nik: profile.mother_nik || '',
        mother_birth_year: profile.mother_birth_year || 1978,
        mother_education: profile.mother_education || 'SMA/SMK',
        mother_occupation: profile.mother_occupation || 'Ibu Rumah Tangga',
        mother_income: profile.mother_income || '< Rp 1.000.000',

        parent_phone: profile.parent_phone || '',
        parent_address: profile.parent_address || '',
    });

    function saveDraft(e) {
        e.preventDefault();
        form.put('/biodata');
    }

    let showLockConfirm = $state(false);

    function lockPermanent() {
        showLockConfirm = true;
    }

    function doLock() {
        showLockConfirm = false;
        router.post('/biodata/lock');
    }
</script>

<AppLayout title="Biodata Saya">
    <div class="page-header">
        <div>
            <h1 class="page-title">Biodata Calon Siswa</h1>
            <p class="page-desc">Isi formulir biodata diri, data sekolah asal, dan data orang tua/wali secara lengkap.</p>
        </div>
        {#if profile.is_permanent}
            <span class="badge-locked">🔒 Data Permanen</span>
        {/if}
    </div>

    <form onsubmit={saveDraft}>
        <!-- 1. Data Pribadi Siswa -->
        <div class="form-card">
            <h2 class="form-card-title">1. Data Pribadi Siswa</h2>
            <div class="grid-2">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" bind:value={form.name} class="form-input" disabled={profile.is_permanent} required>
                    {#if form.errors.name}<div class="form-error">{form.errors.name}</div>{/if}
                </div>
                <div class="form-group">
                    <label for="nisn" class="form-label">NISN (10 Digit)</label>
                    <input type="text" id="nisn" bind:value={form.nisn} class="form-input" maxlength="10" disabled={profile.is_permanent} required>
                    {#if form.errors.nisn}<div class="form-error">{form.errors.nisn}</div>{/if}
                </div>
                <div class="form-group">
                    <label for="nik" class="form-label">NIK Siswa (16 Digit)</label>
                    <input type="text" id="nik" bind:value={form.nik} class="form-input" maxlength="16" disabled={profile.is_permanent} required>
                    {#if form.errors.nik}<div class="form-error">{form.errors.nik}</div>{/if}
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">No. Telepon / WA Siswa</label>
                    <input type="text" id="phone" bind:value={form.phone} class="form-input" disabled={profile.is_permanent} required>
                    {#if form.errors.phone}<div class="form-error">{form.errors.phone}</div>{/if}
                </div>
                <div class="form-group">
                    <label for="gender" class="form-label">Jenis Kelamin</label>
                    <select id="gender" bind:value={form.gender} class="form-input" disabled={profile.is_permanent}>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="birth_place" class="form-label">Tempat Lahir</label>
                    <input type="text" id="birth_place" bind:value={form.birth_place} class="form-input" disabled={profile.is_permanent} required>
                </div>
                <div class="form-group">
                    <label for="birth_date" class="form-label">Tanggal Lahir</label>
                    <input type="date" id="birth_date" bind:value={form.birth_date} class="form-input" disabled={profile.is_permanent} required>
                </div>
            </div>
            <div class="form-group" style="margin-top:0.75rem">
                <label for="address" class="form-label">Alamat Tempat Tinggal Lengkap</label>
                <textarea id="address" bind:value={form.address} class="form-input" rows="2" disabled={profile.is_permanent} required></textarea>
            </div>
        </div>

        <!-- 2. Data Sekolah Asal -->
        <div class="form-card">
            <h2 class="form-card-title">2. Data Sekolah Asal (SMP/MTs)</h2>
            <div class="grid-2">
                <div class="form-group">
                    <label for="school_name" class="form-label">Nama Sekolah Asal</label>
                    <input type="text" id="school_name" bind:value={form.school_name} class="form-input" placeholder="SMPN 1 Jakarta" disabled={profile.is_permanent} required>
                </div>
                <div class="form-group">
                    <label for="school_npsn" class="form-label">NPSN Sekolah (8 Digit)</label>
                    <input type="text" id="school_npsn" bind:value={form.school_npsn} class="form-input" maxlength="8" disabled={profile.is_permanent} required>
                </div>
                <div class="form-group">
                    <label for="graduation_year" class="form-label">Tahun Lulus</label>
                    <input type="number" id="graduation_year" bind:value={form.graduation_year} class="form-input" disabled={profile.is_permanent} required>
                </div>
                <div class="form-group">
                    <label for="previous_major" class="form-label">Jurusan/Peminatan Asal</label>
                    <input type="text" id="previous_major" bind:value={form.previous_major} class="form-input" disabled={profile.is_permanent} required>
                </div>
            </div>
            <div class="form-group" style="margin-top:0.75rem">
                <label for="school_address" class="form-label">Alamat Sekolah Asal</label>
                <textarea id="school_address" bind:value={form.school_address} class="form-input" rows="2" disabled={profile.is_permanent} required></textarea>
            </div>
        </div>

        <!-- 3. Data Orang Tua -->
        <div class="form-card">
            <h2 class="form-card-title">3. Data Ayah & Ibu Kandung</h2>
            <div class="grid-2">
                <div>
                    <h3 class="sub-heading">Data Ayah</h3>
                    <div class="form-group">
                        <label for="father_name" class="form-label">Nama Ayah</label>
                        <input type="text" id="father_name" bind:value={form.father_name} class="form-input" disabled={profile.is_permanent} required>
                    </div>
                    <div class="form-group">
                        <label for="father_nik" class="form-label">NIK Ayah (16 Digit)</label>
                        <input type="text" id="father_nik" bind:value={form.father_nik} class="form-input" maxlength="16" disabled={profile.is_permanent} required>
                    </div>
                    <div class="form-group">
                        <label for="father_occupation" class="form-label">Pekerjaan Ayah</label>
                        <input type="text" id="father_occupation" bind:value={form.father_occupation} class="form-input" disabled={profile.is_permanent} required>
                    </div>
                </div>
                <div>
                    <h3 class="sub-heading">Data Ibu</h3>
                    <div class="form-group">
                        <label for="mother_name" class="form-label">Nama Ibu</label>
                        <input type="text" id="mother_name" bind:value={form.mother_name} class="form-input" disabled={profile.is_permanent} required>
                    </div>
                    <div class="form-group">
                        <label for="mother_nik" class="form-label">NIK Ibu (16 Digit)</label>
                        <input type="text" id="mother_nik" bind:value={form.mother_nik} class="form-input" maxlength="16" disabled={profile.is_permanent} required>
                    </div>
                    <div class="form-group">
                        <label for="mother_occupation" class="form-label">Pekerjaan Ibu</label>
                        <input type="text" id="mother_occupation" bind:value={form.mother_occupation} class="form-input" disabled={profile.is_permanent} required>
                    </div>
                </div>
            </div>
            <div class="grid-2" style="margin-top:0.75rem">
                <div class="form-group">
                    <label for="parent_phone" class="form-label">No. HP Orang Tua / Wali</label>
                    <input type="text" id="parent_phone" bind:value={form.parent_phone} class="form-input" disabled={profile.is_permanent} required>
                </div>
                <div class="form-group">
                    <label for="parent_address" class="form-label">Alamat Orang Tua / Wali</label>
                    <input type="text" id="parent_address" bind:value={form.parent_address} class="form-input" disabled={profile.is_permanent} required>
                </div>
            </div>
        </div>

        {#if !profile.is_permanent}
            <div class="btn-bar">
                <button type="submit" class="btn-draft" disabled={form.processing}>
                    {form.processing ? 'Menyimpan...' : 'Simpan Draf Biodata'}
                </button>
                {#if profile.is_completed}
                    <button type="button" class="btn-lock" onclick={lockPermanent}>
                        🔒 Simpan Permanen Akun
                    </button>
                {/if}
            </div>
        {/if}
    </form>
    <ConfirmModal
        show={showLockConfirm}
        title="Simpan Permanen"
        message="Apakah Anda yakin ingin menyimpan permanen? Data yang sudah terkunci TIDAK dapat diubah lagi."
        confirmText="Ya, Kunci Permanen"
        variant="warning"
        onconfirm={doLock}
        oncancel={() => showLockConfirm = false}
    />
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .badge-locked { display: inline-flex; align-items: center; padding: 0.375rem 0.75rem; border-radius: 6px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.8125rem; font-weight: 600; }

    .form-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; margin-bottom: 1.25rem; }
    .form-card-title { font-size: 1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color); }
    .sub-heading { font-size: 0.875rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.75rem; }

    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    @media (max-width: 768px) { .grid-2 { grid-template-columns: 1fr; } }

    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input {
        width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px;
        background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; font-family: 'Inter', sans-serif;
    }
    .form-input:focus { border-color: var(--color-primary); outline: 2px solid var(--color-primary); outline-offset: 1px; }
    .form-input:disabled { background: var(--card-bg-alt); color: var(--text-muted); cursor: not-allowed; }
    .form-error { font-size: 0.75rem; color: #b91c1c; margin-top: 0.25rem; }

    .btn-bar { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem; flex-wrap: wrap; }
    .btn-draft { padding: 0.625rem 1.25rem; border-radius: 6px; border: 1px solid var(--border-color); background: var(--card-bg); color: var(--text-primary); font-size: 0.8125rem; font-weight: 600; cursor: pointer; }
    .btn-draft:hover { background: var(--card-bg-alt); }
    .btn-lock { padding: 0.625rem 1.25rem; border-radius: 6px; border: none; background: #059669; color: white; font-size: 0.8125rem; font-weight: 600; cursor: pointer; }
    .btn-lock:hover { background: #047857; }
</style>
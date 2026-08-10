<script>
    import AppLayout from '../../Layouts/AppLayout.svelte';
    import { useForm } from '@inertiajs/svelte';

    let { user = {}, profile = {}, grades = {} } = $props();

    // Setup initial grade structure for semesters 1-5
    function initialGrades() {
        const result = {};
        for (let sem = 1; sem <= 5; sem++) {
            const existing = grades[sem] || {};
            result[sem] = {
                math: existing.math ?? '',
                indonesian: existing.indonesian ?? '',
                english: existing.english ?? '',
                science: existing.science ?? '',
                average: existing.average ?? '',
            };
        }
        return result;
    }

    let form = useForm({
        grades: initialGrades()
    });

    function getAverage(sem) {
        const g = form.grades[sem];
        const m = parseFloat(g.math) || 0;
        const i = parseFloat(g.indonesian) || 0;
        const e = parseFloat(g.english) || 0;
        const s = parseFloat(g.science) || 0;
        if (!g.math && !g.indonesian && !g.english && !g.science) return '-';
        return ((m + i + e + s) / 4).toFixed(2);
    }

    function submit(e) {
        e.preventDefault();
        form.put('/nilai');
    }
</script>

<AppLayout title="Nilai Rapor">
    <div class="page-header">
        <div>
            <h1 class="page-title">Form Nilai Rapor Per Semester</h1>
            <p class="page-desc">Isi nilai rapor untuk mata pelajaran Matematika, Bahasa Indonesia, Bahasa Inggris, dan IPA dari Semester 1 - 5.</p>
        </div>
        {#if profile?.is_permanent}
            <span class="badge-locked">🔒 Permanen (Terkunci)</span>
        {/if}
    </div>

    <form onsubmit={submit}>
        <div class="grades-container">
            {#each [1, 2, 3, 4, 5] as sem}
                <div class="sem-card">
                    <div class="sem-header">
                        <span class="sem-title">Semester {sem}</span>
                        <span class="sem-avg">Rata-rata: {getAverage(sem)}</span>
                    </div>

                    <div class="grid-4">
                        <div class="form-group">
                            <label for="m_{sem}" class="form-label">Matematika</label>
                            <input type="number" id="m_{sem}" step="0.01" min="0" max="100" bind:value={form.grades[sem].math} class="form-input" disabled={profile?.is_permanent} required>
                        </div>
                        <div class="form-group">
                            <label for="i_{sem}" class="form-label">B. Indonesia</label>
                            <input type="number" id="i_{sem}" step="0.01" min="0" max="100" bind:value={form.grades[sem].indonesian} class="form-input" disabled={profile?.is_permanent} required>
                        </div>
                        <div class="form-group">
                            <label for="e_{sem}" class="form-label">B. Inggris</label>
                            <input type="number" id="e_{sem}" step="0.01" min="0" max="100" bind:value={form.grades[sem].english} class="form-input" disabled={profile?.is_permanent} required>
                        </div>
                        <div class="form-group">
                            <label for="s_{sem}" class="form-label">IPA</label>
                            <input type="number" id="s_{sem}" step="0.01" min="0" max="100" bind:value={form.grades[sem].science} class="form-input" disabled={profile?.is_permanent} required>
                        </div>
                    </div>
                </div>
            {/each}
        </div>

        {#if !profile?.is_permanent}
            <div class="btn-bar">
                <button type="submit" class="btn-save" disabled={form.processing}>
                    {form.processing ? 'Menyimpan...' : 'Simpan Nilai Rapor'}
                </button>
            </div>
        {/if}
    </form>
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .badge-locked { display: inline-flex; align-items: center; padding: 0.375rem 0.75rem; border-radius: 6px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.8125rem; font-weight: 600; }

    .grades-container { display: flex; flex-direction: column; gap: 1rem; }
    .sem-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; }
    .sem-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.625rem; border-bottom: 1px solid var(--border-color); }
    .sem-title { font-size: 0.9375rem; font-weight: 700; color: var(--text-primary); }
    .sem-avg { font-size: 0.8125rem; font-weight: 700; color: var(--color-primary); background: var(--card-bg-alt); padding: 0.25rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); }

    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
    @media (max-width: 768px) { .grid-4 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .grid-4 { grid-template-columns: 1fr; } }

    .form-group { margin-bottom: 0; }
    .form-label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input {
        width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px;
        background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; font-family: 'Inter', sans-serif;
    }
    .form-input:focus { border-color: var(--color-primary); outline: 2px solid var(--color-primary); outline-offset: 1px; }
    .form-input:disabled { background: var(--card-bg-alt); color: var(--text-muted); cursor: not-allowed; }

    .btn-bar { display: flex; justify-content: flex-end; margin-top: 1.5rem; }
    .btn-save { padding: 0.625rem 1.5rem; border-radius: 6px; border: none; background: var(--color-primary); color: white; font-size: 0.8125rem; font-weight: 600; cursor: pointer; }
    .btn-save:hover { opacity: 0.92; }
</style>
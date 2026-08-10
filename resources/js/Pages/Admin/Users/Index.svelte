<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../../Layouts/ConfirmModal.svelte';
    import { useForm, router, Link } from '@inertiajs/svelte';

    let {
        users = {},
        roles = [],
        search = '',
        roleFilter = 'all',
        counts = {}
    } = $props();

    let searchInput = $state(search || '');
    let editingUser = $state(null);
    let selectedRoles = $state([]);

    let roleForm = useForm({
        roles: [],
    });

    function applyFilter(newFilter = roleFilter) {
        router.get('/admin/users', {
            role_filter: newFilter,
            search: searchInput,
        }, { preserveState: true });
    }

    function handleSearch(e) {
        e.preventDefault();
        applyFilter(roleFilter);
    }

    function openEditRolesModal(user) {
        editingUser = user;
        selectedRoles = user.roles.map(r => r.id);
        roleForm.roles = [...selectedRoles];
    }

    function toggleRoleSelect(roleId) {
        if (selectedRoles.includes(roleId)) {
            selectedRoles = selectedRoles.filter(id => id !== roleId);
        } else {
            selectedRoles = [...selectedRoles, roleId];
        }
        roleForm.roles = [...selectedRoles];
    }

    function submitUpdateRoles(e) {
        e.preventDefault();
        roleForm.post(`/admin/users/${editingUser.id}/roles`, {
            onSuccess: () => editingUser = null,
        });
    }

    let confirmState = $state({ show: false, action: '', id: null, name: '', title: '', message: '', variant: 'danger', confirmText: '' });

    function unlockPermanent(userId, name) {
        confirmState = { show: true, action: 'unlock', id: userId, name, title: 'Buka Kunci Permanen', message: `Batal simpan permanen untuk siswa ${name}? Siswa akan dapat mengedit biodata dan dokumen kembali.`, variant: 'warning', confirmText: 'Ya, Buka Kunci' };
    }

    function deleteUser(userId, name) {
        confirmState = { show: true, action: 'delete', id: userId, name, title: 'Hapus User', message: `Hapus user ${name}? Tindakan ini tidak dapat dibatalkan.`, variant: 'danger', confirmText: 'Ya, Hapus' };
    }

    function doConfirm() {
        if (confirmState.action === 'unlock') router.post(`/admin/users/${confirmState.id}/unlock-permanent`);
        else if (confirmState.action === 'delete') router.delete(`/admin/users/${confirmState.id}`);
        confirmState = { ...confirmState, show: false };
    }
</script>

<AppLayout title="Kelola User">
    <div class="page-header">
        <div>
            <h1 class="page-title">Kelola User & Hak Akses</h1>
            <p class="page-desc">Kelola akun pengguna, penetapan role (Siswa, Panitia, Admin), serta pembukaan kunci simpan permanen.</p>
        </div>
    </div>

    <!-- Filter Tabs (Siswa vs Bukan Siswa / Panitia) -->
    <div class="role-tabs">
        <button type="button" class="tab" class:active={roleFilter === 'all'} onclick={() => applyFilter('all')}>
            Semua User <span class="count">{counts.all || 0}</span>
        </button>
        <button type="button" class="tab" class:active={roleFilter === 'siswa'} onclick={() => applyFilter('siswa')}>
            👨‍🎓 Calon Siswa <span class="count">{counts.siswa || 0}</span>
        </button>
        <button type="button" class="tab" class:active={roleFilter === 'non-siswa'} onclick={() => applyFilter('non-siswa')}>
            🛡️ Bukan Siswa (Panitia & Admin) <span class="count">{counts.non_siswa || 0}</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="filter-bar">
        <form onsubmit={handleSearch} class="search-box">
            <input type="text" bind:value={searchInput} class="filter-input" placeholder="Cari nama atau email user...">
            <button type="submit" class="btn-sm btn-outline">Cari</button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role (Hak Akses)</th>
                    <th>Status Biodata</th>
                    <th>Tgl Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {#each users.data || [] as u}
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">{u.name.substring(0, 2).toUpperCase()}</div>
                                <div class="user-name">{u.name}</div>
                            </div>
                        </td>
                        <td style="color:var(--text-muted)">{u.email}</td>
                        <td>
                            <div class="roles-flex">
                                {#each u.roles || [] as r}
                                    <span class="role-badge" style="background:{r.color || '#4f46e5'}">
                                        {r.name}
                                    </span>
                                {:else}
                                    <span class="role-badge none">Tanpa Role</span>
                                {/each}
                            </div>
                        </td>
                        <td>
                            {#if u.student_profile}
                                {#if u.student_profile.is_permanent}
                                    <span class="badge lock">🔒 Permanen (Terkunci)</span>
                                {:else if u.student_profile.is_completed}
                                    <span class="badge complete">Draft Lengkap</span>
                                {:else}
                                    <span class="badge incomplete">Belum Lengkap</span>
                                {/if}
                            {:else}
                                <span style="color:var(--text-muted);font-size:0.75rem">-</span>
                            {/if}
                        </td>
                        <td style="color:var(--text-muted);font-size:0.8125rem">
                            {u.created_at ? new Date(u.created_at).toLocaleDateString('id-ID') : '-'}
                        </td>
                        <td>
                            <div class="actions">
                                <button class="btn-sm btn-outline" onclick={() => openEditRolesModal(u)}>Atur Role</button>
                                {#if u.student_profile?.is_permanent}
                                    <button class="btn-sm btn-unlock" onclick={() => unlockPermanent(u.id, u.name)}>Buka Kunci</button>
                                {/if}
                                <button class="btn-sm btn-danger" onclick={() => deleteUser(u.id, u.name)}>Hapus</button>
                            </div>
                        </td>
                    </tr>
                {:else}
                    <tr>
                        <td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">Tidak ada user ditemukan.</td>
                    </tr>
                {/each}
            </tbody>
        </table>
    </div>

    <!-- Edit Roles Modal -->
    {#if editingUser}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Atur Role untuk {editingUser.name}</h3>
                <p class="modal-desc">Pilih satu atau beberapa role untuk memberikan hak akses kepada user.</p>

                <form onsubmit={submitUpdateRoles}>
                    <div class="roles-checklist">
                        {#each roles as r}
                            <!-- svelte-ignore a11y_click_events_have_key_events -->
                            <!-- svelte-ignore a11y_no_noninteractive_element_interactions -->
                            <label class="role-check-item" class:checked={selectedRoles.includes(r.id)} onclick={() => toggleRoleSelect(r.id)}>
                                <input type="checkbox" checked={selectedRoles.includes(r.id)}>
                                <div>
                                    <div class="role-check-name">{r.name}</div>
                                    <div class="role-check-desc">{r.description || ''}</div>
                                </div>
                            </label>
                        {/each}
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => editingUser = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={roleForm.processing}>Simpan Role</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
    <ConfirmModal
        show={confirmState.show}
        title={confirmState.title}
        message={confirmState.message}
        confirmText={confirmState.confirmText}
        variant={confirmState.variant}
        onconfirm={doConfirm}
        oncancel={() => confirmState = { ...confirmState, show: false }}
    />
</AppLayout>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem; }
    .page-title { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-desc { font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem; }

    .role-tabs { display: flex; gap: 0.5rem; margin-bottom: 1.25rem; flex-wrap: wrap; }
    .tab {
        display: inline-flex; align-items: center; gap: 0.375rem;
        padding: 0.5rem 0.875rem; border-radius: 6px; border: 1px solid var(--border-color);
        background: var(--card-bg); color: var(--text-muted); font-size: 0.8125rem; font-weight: 500;
        cursor: pointer; transition: all 0.15s ease;
    }
    .tab.active { background: var(--color-primary); color: white; border-color: var(--color-primary); }
    .count { font-size: 0.6875rem; font-weight: 700; padding: 0.1rem 0.375rem; border-radius: 10px; background: var(--card-bg-alt); color: var(--text-muted); }
    .tab.active .count { background: rgba(255,255,255,0.2); color: white; }

    .filter-bar { display: flex; gap: 0.75rem; margin-bottom: 1.25rem; }
    .search-box { display: flex; gap: 0.5rem; width: 100%; max-width: 380px; }
    .filter-input { flex: 1; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }

    .table-container { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; overflow-x: auto; }
    .data-table { width: 100%; border-collapse: collapse; min-width: 700px; }
    .data-table th { background: var(--card-bg-alt); padding: 0.75rem 1rem; text-align: left; font-size: 0.6875rem; font-weight: 600; color: var(--text-muted); border-bottom: 1px solid var(--border-color); text-transform: uppercase; }
    .data-table td { padding: 0.875rem 1rem; font-size: 0.8125rem; border-bottom: 1px solid var(--border-color); vertical-align: middle; }

    .user-cell { display: flex; align-items: center; gap: 0.625rem; }
    .user-avatar { width: 32px; height: 32px; border-radius: 6px; background: var(--color-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.6875rem; flex-shrink: 0; }
    .user-name { font-weight: 600; color: var(--text-primary); }

    .roles-flex { display: flex; flex-wrap: wrap; gap: 0.25rem; }
    .role-badge { font-size: 0.6875rem; font-weight: 600; color: white; padding: 0.15rem 0.5rem; border-radius: 4px; }
    .role-badge.none { background: var(--text-muted); }

    .badge { font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.5rem; border-radius: 4px; }
    .badge.lock { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge.complete { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge.incomplete { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .actions { display: flex; gap: 0.375rem; }
    .btn-sm { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-unlock { border-color: #d97706; color: #d97706; }
    .btn-danger { border-color: #dc2626; color: #dc2626; }
    .btn-save { background: var(--color-primary); color: white; border: none; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 440px; width: 100%; border: 1px solid var(--border-color); }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .modal-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }

    .roles-checklist { display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.25rem; }
    .role-check-item { border: 1px solid var(--border-color); border-radius: 6px; padding: 0.75rem; display: flex; gap: 0.75rem; cursor: pointer; transition: all 0.15s ease; }
    .role-check-item.checked { border-color: var(--color-primary); background: var(--card-bg-alt); }
    .role-check-name { font-size: 0.875rem; font-weight: 700; color: var(--text-primary); }
    .role-check-desc { font-size: 0.75rem; color: var(--text-muted); }

    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; }
</style>
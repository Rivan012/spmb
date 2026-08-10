<script>
    import AppLayout from '../../../Layouts/AppLayout.svelte';
    import ConfirmModal from '../../../Layouts/ConfirmModal.svelte';
    import { useForm, router } from '@inertiajs/svelte';

    let { roles = [], permissions = {} } = $props();

    let showAddRoleModal = $state(false);
    let editingRolePerms = $state(null);

    let roleForm = useForm({
        name: '',
        description: '',
        color: '#15236A',
    });

    let permForm = useForm({
        permissions: [],
    });

    function submitNewRole(e) {
        e.preventDefault();
        roleForm.post('/admin/roles', {
            onSuccess: () => {
                showAddRoleModal = false;
                roleForm.reset();
            }
        });
    }

    function openPermModal(role) {
        editingRolePerms = role;
        permForm.permissions = role.permissions?.map(p => p.id) || [];
    }

    function submitPerms(e) {
        e.preventDefault();
        permForm.put(`/admin/roles/${editingRolePerms.id}/permissions`, {
            onSuccess: () => editingRolePerms = null,
        });
    }

    let confirmState = $state({ show: false, id: null, name: '' });

    function deleteRole(roleId, name) {
        confirmState = { show: true, id: roleId, name };
    }

    function doDelete() {
        router.delete(`/admin/roles/${confirmState.id}`);
        confirmState = { show: false, id: null, name: '' };
    }
</script>

<AppLayout title="Roles & Permissions">
    <div class="page-header">
        <div>
            <h1 class="page-title">Roles & Permissions</h1>
            <p class="page-desc">Kelola hak akses dan peran (roles) pengguna dalam sistem.</p>
        </div>
        <button class="btn-primary" onclick={() => showAddRoleModal = true}>+ Tambah Role Baru</button>
    </div>

    <div class="roles-grid">
        {#each roles as r}
            <div class="role-card" style="border-top: 4px solid {r.color}">
                <div class="role-card-header">
                    <div>
                        <h3 class="role-name" style="color: {r.color}">{r.name}</h3>
                        <span class="role-slug">{r.slug}</span>
                    </div>
                    <span class="badge-count">{r.users_count || 0} User</span>
                </div>

                <p class="role-desc">{r.description || 'Tidak ada deskripsi.'}</p>

                <div class="role-footer">
                    <button class="btn-sm btn-outline" onclick={() => openPermModal(r)}>
                        Hak Akses ({r.permissions_count || 0})
                    </button>
                    {#if r.slug !== 'admin'}
                        <button class="btn-sm btn-danger" onclick={() => deleteRole(r.id, r.name)}>Hapus</button>
                    {/if}
                </div>
            </div>
        {/each}
    </div>

    <!-- Add Role Modal -->
    {#if showAddRoleModal}
        <div class="modal-overlay">
            <div class="modal-box">
                <h3 class="modal-title">Tambah Role Baru</h3>
                <form onsubmit={submitNewRole}>
                    <div class="form-group">
                        <label for="rname" class="form-label">Nama Role</label>
                        <input type="text" id="rname" bind:value={roleForm.name} class="form-input" placeholder="misal: Verifikator" required>
                    </div>
                    <div class="form-group">
                        <label for="rdesc" class="form-label">Deskripsi</label>
                        <input type="text" id="rdesc" bind:value={roleForm.description} class="form-input" placeholder="Tugas & wewenang role">
                    </div>
                    <div class="form-group">
                        <label for="rcolor" class="form-label">Warna Label</label>
                        <input type="color" id="rcolor" bind:value={roleForm.color} class="color-picker">
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => showAddRoleModal = false}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={roleForm.processing}>Simpan Role</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Edit Permissions Modal -->
    {#if editingRolePerms}
        <div class="modal-overlay">
            <div class="modal-box modal-lg">
                <h3 class="modal-title">Hak Akses: {editingRolePerms.name}</h3>
                <p class="modal-desc">Pilih hak akses yang diizinkan untuk role ini.</p>

                <form onsubmit={submitPerms}>
                    {#each Object.entries(permissions) as [group, perms]}
                        <div class="perm-group">
                            <h4 class="perm-group-title">{group}</h4>
                            <div class="perm-grid">
                                {#each perms as p}
                                    <label class="perm-item">
                                        <input type="checkbox" value={p.id} bind:group={permForm.permissions}>
                                        <span>{p.name}</span>
                                    </label>
                                {/each}
                            </div>
                        </div>
                    {/each}

                    <div class="modal-actions">
                        <button type="button" class="btn-sm btn-outline" onclick={() => editingRolePerms = null}>Batal</button>
                        <button type="submit" class="btn-sm btn-save" disabled={permForm.processing}>Simpan Hak Akses</button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
    <ConfirmModal
        show={confirmState.show}
        title="Hapus Role"
        message={`Yakin ingin menghapus role "${confirmState.name}"?`}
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

    .roles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.25rem; }
    .role-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; }
    .role-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem; }
    .role-name { font-size: 1.125rem; font-weight: 700; margin: 0; }
    .role-slug { font-size: 0.6875rem; color: var(--text-muted); font-family: monospace; }
    .badge-count { font-size: 0.75rem; font-weight: 600; padding: 0.125rem 0.5rem; border-radius: 12px; background: var(--card-bg-alt); color: var(--text-body); border: 1px solid var(--border-color); }
    .role-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }

    .role-footer { display: flex; gap: 0.5rem; justify-content: flex-end; margin-top: auto; }
    .btn-sm { padding: 0.375rem 0.625rem; border-radius: 4px; border: 1px solid var(--border-color); background: transparent; font-size: 0.75rem; font-weight: 500; cursor: pointer; color: var(--text-body); }
    .btn-outline:hover { background: var(--card-bg-alt); }
    .btn-danger { border-color: #dc2626; color: #dc2626; }
    .btn-save { background: var(--color-primary); color: white; border: none; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .modal-box { background: var(--card-bg); border-radius: 8px; padding: 1.5rem; max-width: 440px; width: 100%; border: 1px solid var(--border-color); }
    .modal-lg { max-width: 640px; max-height: 85vh; overflow-y: auto; }
    .modal-title { font-size: 1.125rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }
    .modal-desc { font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; }

    .form-group { margin-bottom: 0.875rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.375rem; }
    .form-input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--card-bg); color: var(--text-body); font-size: 0.8125rem; }
    .color-picker { height: 38px; width: 80px; padding: 2px; border: 1px solid var(--border-color); border-radius: 6px; cursor: pointer; }

    .perm-group { margin-bottom: 1rem; }
    .perm-group-title { font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; }
    .perm-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 0.5rem; }
    .perm-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: var(--text-body); cursor: pointer; }

    .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }
</style>
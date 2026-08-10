<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserManagementController extends Controller
{
    /**
     * Display user management page with role filters.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $roleFilter = $request->input('role_filter', 'all'); // 'all', 'siswa', 'non-siswa'

        $users = User::with(['roles', 'studentProfile'])
            ->when($roleFilter === 'siswa', function ($query) {
                $query->whereHas('roles', fn($q) => $q->where('slug', 'calon-siswa'));
            })
            ->when($roleFilter === 'non-siswa', function ($query) {
                $query->where(function ($sub) {
                    $sub->whereDoesntHave('roles')
                        ->orWhereHas('roles', fn($q) => $q->where('slug', '!=', 'calon-siswa'));
                });
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $roles = Role::all();

        $counts = [
            'all' => User::count(),
            'siswa' => User::whereHas('roles', fn($q) => $q->where('slug', 'calon-siswa'))->count(),
            'non_siswa' => User::where(function ($sub) {
                $sub->whereDoesntHave('roles')
                    ->orWhereHas('roles', fn($q) => $q->where('slug', '!=', 'calon-siswa'));
            })->count(),
        ];

        return Inertia::render('Admin/Users/Index', compact('users', 'roles', 'search', 'roleFilter', 'counts'));
    }

    /**
     * Update user roles.
     */
    public function updateRoles(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $user->syncRoles($validated['roles']);

        return back()->with('success', "Roles untuk {$user->name} berhasil diperbarui.");
    }

    /**
     * Unlock permanent status for a student profile (Batal Simpan Permanen).
     */
    public function unlockPermanent(User $user)
    {
        $profile = $user->studentProfile;

        if (!$profile || !$profile->is_permanent) {
            return back()->with('error', "User {$user->name} belum melakukan Simpan Permanen.");
        }

        $profile->update([
            'is_permanent' => false,
            'locked_at' => null,
        ]);

        return back()->with('success', "Simpan permanen untuk siswa {$user->name} berhasil dibatalkan. Siswa dapat mengedit biodata, nilai, dan dokumen kembali.");
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}

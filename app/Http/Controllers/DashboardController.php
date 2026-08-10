<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Show the main role-customized dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $roles = $user->roles()->orderBy('roles.id')->pluck('slug')->toArray();
        $allPermissions = $user->getAllPermissions();

        // Student Profile & Registration info (for calon-siswa)
        $studentProfile = $user->studentProfile;
        $latestRegistration = $user->latestRegistration;

        // Statistics for Admin & Panitia
        $stats = [];
        $recentUsers = collect();

        if (in_array('admin', $roles) || in_array('panitia', $roles)) {
            $stats['total_users'] = User::count();
            $stats['total_calon_siswa'] = User::whereHas('roles', function ($q) {
                $q->where('slug', 'calon-siswa');
            })->count();
            $stats['biodata_lengkap'] = StudentProfile::where('is_completed', true)->count();
            $stats['biodata_permanen'] = StudentProfile::where('is_permanent', true)->count();
            $stats['total_pendaftaran'] = \App\Models\StudentRegistration::count();
            $stats['biodata_belum'] = max(0, $stats['total_calon_siswa'] - $stats['biodata_lengkap']);
            $stats['total_roles'] = Role::count();

            $recentUsers = User::with('roles')
                ->latest()
                ->take(5)
                ->get();
        }

        $announcements = \App\Models\Announcement::where('is_active', true)->latest()->get();

        $latestRegLoaded = $latestRegistration?->load(['wave', 'track', 'major']);
        $isResultVisible = $latestRegLoaded?->wave?->isResultVisible() ?? false;

        return Inertia::render('Dashboard/Index', [
            'user' => $user,
            'roles' => $roles,
            'allPermissions' => $allPermissions->groupBy('group')->map(fn($perms) => $perms->values()),
            'studentProfile' => $studentProfile,
            'latestRegistration' => $latestRegLoaded,
            'isResultVisible' => $isResultVisible,
            'stats' => $stats,
            'announcements' => $announcements,
            'recentUsers' => $recentUsers->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'created_at' => $u->created_at->format('d M Y'),
                'roles' => $u->roles->map(fn($r) => ['name' => $r->name, 'color' => $r->color]),
            ]),
        ]);
    }
}

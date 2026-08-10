<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\StudentBiodataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $announcements = \App\Models\Announcement::where('is_active', true)->latest()->get();
    return \Inertia\Inertia::render('Welcome', compact('announcements'));
});

Route::get('/cek-kelulusan', [\App\Http\Controllers\ResultCheckController::class, 'index'])->name('result.check');

// ─── Auth Routes (Guest Only) ────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ─── Logout ──────────────────────────────────────────────
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Authenticated Routes ────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── Student Routes (Calon Siswa Only) ───────────────
    Route::middleware('role:calon-siswa')->group(function () {
        Route::get('/biodata', [StudentBiodataController::class, 'show'])->name('student.biodata');
        Route::put('/biodata', [StudentBiodataController::class, 'update'])->name('student.biodata.update');
        Route::post('/biodata/lock', [StudentBiodataController::class, 'lockPermanent'])->name('student.biodata.lock');

        // Form Nilai Per Semester
        Route::get('/nilai', [\App\Http\Controllers\StudentGradeController::class, 'index'])->name('student.grades.index');
        Route::put('/nilai', [\App\Http\Controllers\StudentGradeController::class, 'update'])->name('student.grades.update');

        // Unggah Dokumen Base64
        Route::get('/dokumen', [\App\Http\Controllers\StudentDocumentController::class, 'index'])->name('student.documents.index');
        Route::post('/dokumen', [\App\Http\Controllers\StudentDocumentController::class, 'store'])->name('student.documents.store');
        Route::delete('/dokumen/{document}', [\App\Http\Controllers\StudentDocumentController::class, 'destroy'])->name('student.documents.destroy');

        Route::get('/pendaftaran', [\App\Http\Controllers\StudentRegistrationController::class, 'index'])->name('student.registration.index');
        Route::post('/pendaftaran', [\App\Http\Controllers\StudentRegistrationController::class, 'store'])->name('student.registration.store');
        Route::get('/pendaftaran/kartu', [\App\Http\Controllers\StudentRegistrationController::class, 'card'])->name('student.registration.card');
    });

    // ─── Verifikasi Berkas (Admin & Panitia) ────────────
    Route::middleware('role:admin,panitia')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/verifikasi', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verification.index');
        Route::post('/verifikasi/scan', [\App\Http\Controllers\Admin\VerificationController::class, 'scan'])->name('verification.scan');
        Route::post('/verifikasi/bulk-accept', [\App\Http\Controllers\Admin\VerificationController::class, 'bulkAccept'])->name('verification.bulkAccept');
        Route::post('/verifikasi/bulk-reject', [\App\Http\Controllers\Admin\VerificationController::class, 'bulkReject'])->name('verification.bulkReject');
        Route::get('/verifikasi-export', [\App\Http\Controllers\Admin\VerificationController::class, 'export'])->name('verification.export');
        Route::post('/verifikasi-import', [\App\Http\Controllers\Admin\VerificationController::class, 'import'])->name('verification.import');
        Route::get('/verifikasi/{registration}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verification.show');
        Route::post('/verifikasi/{registration}/verify', [\App\Http\Controllers\Admin\VerificationController::class, 'verify'])->name('verification.verify');
        Route::post('/verifikasi/{registration}/accept', [\App\Http\Controllers\Admin\VerificationController::class, 'accept'])->name('verification.accept');
        Route::post('/verifikasi/{registration}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verification.reject');
    });

    // ─── Admin Routes ────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // User Management
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::put('/users/{user}/roles', [UserManagementController::class, 'updateRoles'])->name('users.updateRoles');
        Route::post('/users/{user}/unlock-permanent', [UserManagementController::class, 'unlockPermanent'])->name('users.unlockPermanent');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

        // Role Management
        Route::get('/roles', [RoleManagementController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleManagementController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleManagementController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleManagementController::class, 'destroy'])->name('roles.destroy');
        Route::put('/roles/{role}/permissions', [RoleManagementController::class, 'updatePermissions'])->name('roles.updatePermissions');

        // Permission Management
        Route::post('/permissions', [RoleManagementController::class, 'storePermission'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [RoleManagementController::class, 'destroyPermission'])->name('permissions.destroy');

        // Wave & Track Management
        Route::get('/waves', [\App\Http\Controllers\Admin\WaveManagementController::class, 'index'])->name('waves.index');
        Route::post('/waves', [\App\Http\Controllers\Admin\WaveManagementController::class, 'store'])->name('waves.store');
        Route::put('/waves/{wave}', [\App\Http\Controllers\Admin\WaveManagementController::class, 'update'])->name('waves.update');
        Route::delete('/waves/{wave}', [\App\Http\Controllers\Admin\WaveManagementController::class, 'destroy'])->name('waves.destroy');
        Route::post('/waves/{wave}/tracks', [\App\Http\Controllers\Admin\WaveManagementController::class, 'storeTrack'])->name('waves.storeTrack');
        Route::delete('/tracks/{track}', [\App\Http\Controllers\Admin\WaveManagementController::class, 'destroyTrack'])->name('tracks.destroy');

        // Document Type Management
        Route::get('/document-types', [\App\Http\Controllers\Admin\DocumentTypeManagementController::class, 'index'])->name('document-types.index');
        Route::post('/document-types', [\App\Http\Controllers\Admin\DocumentTypeManagementController::class, 'store'])->name('document-types.store');
        Route::put('/document-types/{documentType}', [\App\Http\Controllers\Admin\DocumentTypeManagementController::class, 'update'])->name('document-types.update');
        Route::delete('/document-types/{documentType}', [\App\Http\Controllers\Admin\DocumentTypeManagementController::class, 'destroy'])->name('document-types.destroy');

        // Major / Jurusan Management
        Route::get('/majors', [\App\Http\Controllers\Admin\MajorManagementController::class, 'index'])->name('majors.index');
        Route::post('/majors', [\App\Http\Controllers\Admin\MajorManagementController::class, 'store'])->name('majors.store');
        Route::put('/majors/{major}', [\App\Http\Controllers\Admin\MajorManagementController::class, 'update'])->name('majors.update');
        Route::delete('/majors/{major}', [\App\Http\Controllers\Admin\MajorManagementController::class, 'destroy'])->name('majors.destroy');

        // Announcement Management
        Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class)->except(['create', 'edit', 'show']);
    });
});

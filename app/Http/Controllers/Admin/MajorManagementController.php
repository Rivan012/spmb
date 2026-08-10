<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MajorManagementController extends Controller
{
    /**
     * Display list of majors.
     */
    public function index()
    {
        $majors = Major::withCount('registrations')
            ->latest()
            ->get();

        return Inertia::render('Admin/Majors/Index', compact('majors'));
    }

    /**
     * Store a new major.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:majors,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ], [
            'code.required' => 'Kode jurusan wajib diisi.',
            'code.unique' => 'Kode jurusan sudah terdaftar.',
            'name.required' => 'Nama jurusan wajib diisi.',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        Major::create($validated);

        return back()->with('success', 'Jurusan baru berhasil ditambahkan.');
    }

    /**
     * Update specified major.
     */
    public function update(Request $request, Major $major)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:majors,code,' . $major->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $major->update($validated);

        return back()->with('success', 'Data jurusan berhasil diperbarui.');
    }

    /**
     * Remove specified major.
     */
    public function destroy(Major $major)
    {
        if ($major->registrations()->exists()) {
            return back()->with('error', 'Jurusan tidak dapat dihapus karena sudah dipilih oleh calon siswa.');
        }

        $major->delete();

        return back()->with('success', 'Jurusan berhasil dihapus.');
    }
}

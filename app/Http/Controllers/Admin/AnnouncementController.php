<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AnnouncementController extends Controller
{
    /**
     * Display list of announcements.
     */
    public function index()
    {
        $announcements = Announcement::latest()->get();

        return Inertia::render('Admin/Announcements/Index', compact('announcements'));
    }

    /**
     * Store a new announcement.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_active' => ['boolean'],
            'file' => ['nullable', 'file', 'max:10240'], // Max 10MB
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'file.max' => 'Ukuran berkas maksimal 10MB.',
        ]);

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_path'] = $file->store('announcements', 'public');
            $validated['file_name'] = $file->getClientOriginalName();
        }

        Announcement::create($validated);

        return back()->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    /**
     * Update specified announcement.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_active' => ['boolean'],
            'file' => ['nullable', 'file', 'max:10240'],
            'remove_file' => ['boolean'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'file.max' => 'Ukuran berkas maksimal 10MB.',
        ]);

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->boolean('remove_file') && $announcement->file_path) {
            Storage::disk('public')->delete($announcement->file_path);
            $validated['file_path'] = null;
            $validated['file_name'] = null;
        } elseif ($request->hasFile('file')) {
            if ($announcement->file_path) {
                Storage::disk('public')->delete($announcement->file_path);
            }
            $file = $request->file('file');
            $validated['file_path'] = $file->store('announcements', 'public');
            $validated['file_name'] = $file->getClientOriginalName();
        }

        $announcement->update($validated);

        return back()->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove specified announcement.
     */
    public function destroy(Announcement $announcement)
    {
        if ($announcement->file_path) {
            Storage::disk('public')->delete($announcement->file_path);
        }

        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}

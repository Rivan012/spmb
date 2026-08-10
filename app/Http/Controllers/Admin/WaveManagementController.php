<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Track;
use App\Models\Wave;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WaveManagementController extends Controller
{
    /**
     * Display waves & tracks management page.
     */
    public function index()
    {
        $waves = Wave::with(['tracks'])
            ->withCount('registrations')
            ->latest()
            ->get();

        return Inertia::render('Admin/Waves/Index', compact('waves'));
    }

    /**
     * Store a newly created wave.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
            'result_start_at' => ['nullable', 'date'],
            'result_end_at' => ['nullable', 'date', 'after_or_equal:result_start_at'],
        ], [
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'result_end_at.after_or_equal' => 'Waktu akhir pengumuman harus sama atau setelah waktu mulai.',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $wave = Wave::create($validated);

        // ponytail: auto-create announcement when result schedule is set
        $this->syncResultAnnouncement($wave);

        return back()->with('success', 'Gelombang pendaftaran berhasil ditambahkan.');
    }

    /**
     * Update specified wave.
     */
    public function update(Request $request, Wave $wave)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
            'result_start_at' => ['nullable', 'date'],
            'result_end_at' => ['nullable', 'date', 'after_or_equal:result_start_at'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $wave->update($validated);

        $this->syncResultAnnouncement($wave);

        return back()->with('success', 'Gelombang pendaftaran berhasil diperbarui.');
    }

    /**
     * Auto-create/update an Announcement when result schedule is set on a wave.
     */
    private function syncResultAnnouncement(Wave $wave): void
    {
        if (!$wave->result_start_at) return;

        $startFormatted = $wave->result_start_at->translatedFormat('d F Y, H:i');
        $endFormatted = $wave->result_end_at ? $wave->result_end_at->translatedFormat('d F Y, H:i') : '-';

        $title = "📢 Pengumuman Kelulusan {$wave->name}";
        $content = "Pengumuman hasil seleksi kelulusan {$wave->name} akan dibuka mulai {$startFormatted}"
            . ($wave->result_end_at ? " sampai {$endFormatted}" : '')
            . ". Silakan login ke akun masing-masing untuk melihat hasil seleksi Anda.";

        // Upsert by matching title prefix to avoid duplicates
        $existing = Announcement::where('title', 'LIKE', "%Pengumuman Kelulusan {$wave->name}%")->first();

        if ($existing) {
            $existing->update([
                'title' => $title,
                'content' => $content,
                'is_active' => true,
            ]);
        } else {
            Announcement::create([
                'title' => $title,
                'content' => $content,
                'is_active' => true,
            ]);
        }
    }

    /**
     * Remove specified wave.
     */
    public function destroy(Wave $wave)
    {
        if ($wave->registrations()->exists()) {
            return back()->with('error', 'Gelombang ini tidak dapat dihapus karena sudah memiliki siswa terdaftar.');
        }

        $wave->delete();

        return back()->with('success', 'Gelombang pendaftaran berhasil dihapus.');
    }

    /**
     * Store a track for a wave.
     */
    public function storeTrack(Request $request, Wave $wave)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'quota' => ['nullable', 'integer', 'min:1'],
        ]);

        $wave->tracks()->create(array_merge($validated, ['is_active' => true]));

        return back()->with('success', 'Jalur pendaftaran berhasil ditambahkan.');
    }

    /**
     * Remove specified track.
     */
    public function destroyTrack(Track $track)
    {
        if ($track->registrations()->exists()) {
            return back()->with('error', 'Jalur pendaftaran tidak dapat dihapus karena sudah digunakan siswa.');
        }

        $track->delete();

        return back()->with('success', 'Jalur pendaftaran berhasil dihapus.');
    }
}

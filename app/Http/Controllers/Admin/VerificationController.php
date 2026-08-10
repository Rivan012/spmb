<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentRegistration;
use App\Models\Wave;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerificationController extends Controller
{
    /**
     * Display list of registrations to verify/decide.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'pending');
        $waveId = $request->input('wave_id');

        $registrations = StudentRegistration::with([
                'user.studentProfile',
                'user.grades',
                'user.documents.documentType',
                'wave',
                'track',
                'major',
            ])
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->when($waveId, fn($q) => $q->where('wave_id', $waveId))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('registration_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'verified' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $waves = Wave::orderByDesc('id')->get();

        $counts = [
            'all' => StudentRegistration::count(),
            'pending' => StudentRegistration::where('status', 'pending')->count(),
            'verified' => StudentRegistration::where('status', 'verified')->count(),
            'accepted' => StudentRegistration::where('status', 'accepted')->count(),
            'rejected' => StudentRegistration::where('status', 'rejected')->count(),
        ];

        return Inertia::render('Admin/Verification/Index', compact(
            'registrations', 'waves', 'search', 'status', 'waveId', 'counts'
        ));
    }

    /**
     * Show student detail for verification / selection.
     */
    public function show(StudentRegistration $registration)
    {
        $registration->load([
            'user.studentProfile',
            'user.grades',
            'user.documents.documentType',
            'wave',
            'track',
            'major',
        ]);

        return Inertia::render('Admin/Verification/Show', compact('registration'));
    }

    /**
     * Verify (approve berkas) a registration.
     */
    public function verify(Request $request, StudentRegistration $registration)
    {
        $registration->update([
            'status' => 'verified',
            'notes' => $request->input('notes'),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verification.index')
            ->with('success', "Berkas pendaftaran {$registration->registration_number} berhasil diverifikasi.");
    }

    /**
     * Accept (Terima Siswa) - Siswa dinyatakan Lolos / Diterima.
     */
    public function accept(Request $request, StudentRegistration $registration)
    {
        $registration->update([
            'status' => 'accepted',
            'notes' => $request->input('notes') ?: 'Selamat! Anda dinyatakan DITERIMA pada seleksi ini.',
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verification.index')
            ->with('success', "Siswa {$registration->user->name} ({$registration->registration_number}) dinyatakan DITERIMA.");
    }

    /**
     * Reject (Tolak Siswa / Berkas) - Siswa dinyatakan Ditolak.
     */
    public function reject(Request $request, StudentRegistration $registration)
    {
        $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $registration->update([
            'status' => 'rejected',
            'notes' => $request->input('notes'),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verification.index')
            ->with('success', "Pendaftaran {$registration->registration_number} dinyatakan DITOLAK.");
    }

    /**
     * Bulk Accept selected registrations.
     */
    public function bulkAccept(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['exists:student_registrations,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'ids.required' => 'Pilih minimal satu pendaftaran untuk diproses.',
        ]);

        $count = StudentRegistration::whereIn('id', $request->ids)->update([
            'status' => 'accepted',
            'notes' => $request->input('notes') ?: 'Diterima masal (Bulk Accept)',
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verification.index')
            ->with('success', "Berhasil menerima {$count} siswa terpilih.");
    }

    /**
     * Bulk Reject selected registrations.
     */
    public function bulkReject(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['exists:student_registrations,id'],
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'ids.required' => 'Pilih minimal satu pendaftaran untuk diproses.',
            'notes.required' => 'Alasan penolakan masal wajib diisi.',
        ]);

        $count = StudentRegistration::whereIn('id', $request->ids)->update([
            'status' => 'rejected',
            'notes' => $request->input('notes'),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verification.index')
            ->with('success', "Berhasil menolak {$count} pendaftaran terpilih.");
    }

    /**
     * Export registrations data to CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $status = $request->input('status', 'all');
        $waveId = $request->input('wave_id');

        $query = StudentRegistration::with(['user.studentProfile', 'wave', 'track', 'major'])
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->when($waveId, fn($q) => $q->where('wave_id', $waveId))
            ->latest();

        $fileName = 'pendaftaran-spmb-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header
            fputcsv($handle, [
                'No Registrasi',
                'Nama Siswa',
                'Email',
                'NISN',
                'NIK',
                'No HP',
                'Gelombang',
                'Jalur',
                'Kode Jurusan',
                'Nama Jurusan',
                'Status',
                'Catatan Panitia',
                'Tanggal Daftar',
            ]);

            $query->chunk(200, function ($registrations) use ($handle) {
                foreach ($registrations as $reg) {
                    $profile = $reg->user->studentProfile;
                    $statusLabel = match($reg->status) {
                        'accepted' => 'DITERIMA',
                        'rejected' => 'DITOLAK',
                        'verified' => 'TERVERIFIKASI',
                        default => 'MENUNGGU VERIFIKASI',
                    };

                    fputcsv($handle, [
                        $reg->registration_number,
                        $reg->user->name ?? '',
                        $reg->user->email ?? '',
                        $profile->nisn ?? '',
                        $profile->nik ?? '',
                        $profile->phone ?? '',
                        $reg->wave->name ?? '',
                        $reg->track->name ?? '',
                        $reg->major->code ?? '',
                        $reg->major->name ?? '',
                        $statusLabel,
                        $reg->notes ?? '',
                        $reg->created_at ? $reg->created_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    /**
     * Import registrations status from CSV file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'], // Max 5MB CSV
        ], [
            'file.required' => 'Pilih berkas CSV yang akan diimport.',
            'file.mimes' => 'Berkas harus berformat CSV.',
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        if (!$handle) {
            return back()->with('error', 'Gagal membaca berkas CSV.');
        }

        // Read header
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'Berkas CSV kosong.');
        }

        // Normalize header names to lowercase trimmed
        $headerMap = [];
        foreach ($header as $index => $col) {
            // Clean BOM if present
            $col = preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', trim($col));
            $col = strtolower(trim($col));
            $headerMap[$col] = $index;
        }

        $regNumIndex = $headerMap['no registrasi'] ?? $headerMap['registration_number'] ?? $headerMap['no_registrasi'] ?? 0;
        $statusIndex = $headerMap['status'] ?? 10;
        $notesIndex = $headerMap['catatan panitia'] ?? $headerMap['catatan'] ?? $headerMap['notes'] ?? 11;

        $updatedCount = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (!isset($row[$regNumIndex])) continue;

            $regNum = trim($row[$regNumIndex]);
            if (empty($regNum)) continue;

            $rawStatus = isset($row[$statusIndex]) ? strtolower(trim($row[$statusIndex])) : '';
            $notes = isset($row[$notesIndex]) ? trim($row[$notesIndex]) : null;

            $status = match(true) {
                str_contains($rawStatus, 'terima') || str_contains($rawStatus, 'accepted') => 'accepted',
                str_contains($rawStatus, 'tolak') || str_contains($rawStatus, 'rejected') => 'rejected',
                str_contains($rawStatus, 'verifikasi') || str_contains($rawStatus, 'verified') => 'verified',
                default => null,
            };

            if ($status) {
                $affected = StudentRegistration::where('registration_number', $regNum)->update([
                    'status' => $status,
                    'notes' => $notes,
                    'verified_at' => now(),
                ]);
                $updatedCount += $affected;
            }
        }

        fclose($handle);

        return redirect()->route('admin.verification.index')
            ->with('success', "Import berhasil! {$updatedCount} data pendaftaran berhasil diperbarui.");
    }

    /**
     * Scan / Lookup registration by registration_number (QR Code content).
     */
    public function scan(Request $request)
    {
        $request->validate([
            'registration_number' => ['required', 'string'],
        ], [
            'registration_number.required' => 'Masukkan atau scan No. Registrasi / QR Code.',
        ]);

        $regNum = trim($request->input('registration_number'));

        $registration = StudentRegistration::where('registration_number', $regNum)
            ->orWhere('registration_number', 'LIKE', "%{$regNum}%")
            ->first();

        if (!$registration) {
            return back()->with('error', "Pendaftaran dengan No. Reg / QR '{$regNum}' tidak ditemukan.");
        }

        return redirect()->route('admin.verification.show', $registration->id)
            ->with('success', "Pendaftaran ditemukan untuk siswa: {$registration->user->name}");
    }
}

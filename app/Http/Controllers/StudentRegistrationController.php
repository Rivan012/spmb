<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\StudentRegistration;
use App\Models\Track;
use App\Models\Wave;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class StudentRegistrationController extends Controller
{
    /**
     * Show wave, track & major selection or existing registration status.
     */
    public function index()
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        // Requirement Check: Must lock permanent first
        if (!$profile || !$profile->is_permanent) {
            return redirect()->route('student.biodata')
                ->with('error', 'Anda harus melakukan Simpan Permanen biodata terlebih dahulu sebelum memilih Gelombang & Jalur Pendaftaran.');
        }

        // Fetch user's latest registration status
        $existingRegistration = $user->latestRegistration?->load(['wave', 'track', 'major']);
        $allRegistrations = $user->registrations()->with(['wave', 'track', 'major'])->latest()->get();

        // Fetch active waves with active tracks
        $activeWaves = Wave::with(['activeTracks'])
            ->where('is_active', true)
            ->where('end_date', '>=', now()->toDateString())
            ->get();

        $activeMajors = Major::where('is_active', true)->get();

        $allRegistrationsTransformed = $allRegistrations->map(function ($reg) {
            $regArray = $reg->toArray();
            $regArray['is_result_visible'] = $reg->wave?->isResultVisible() ?? false;
            return $regArray;
        });

        return Inertia::render('Student/Registration', [
            'user' => $user,
            'profile' => $profile,
            'existingRegistration' => $existingRegistration,
            'allRegistrations' => $allRegistrationsTransformed,
            'activeWaves' => $activeWaves,
            'activeMajors' => $activeMajors,
        ]);
    }

    /**
     * Store the chosen wave, track & major.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        if (!$profile || !$profile->is_permanent) {
            return redirect()->route('student.biodata')
                ->with('error', 'Anda harus melakukan Simpan Permanen biodata terlebih dahulu.');
        }

        // Check if student already accepted in any registration
        $accepted = StudentRegistration::where('user_id', $user->id)
            ->where('status', 'accepted')
            ->first();

        if ($accepted) {
            return back()->with('error', 'Selamat, Anda sudah dinyatakan DITERIMA pada seleksi penerimaan SPMB.');
        }

        // Check if student's latest registration result is not yet visible or still in process
        $latestReg = $user->latestRegistration?->load('wave');
        if ($latestReg) {
            $isResultVisible = $latestReg->wave?->isResultVisible() ?? false;
            if (!$isResultVisible || in_array($latestReg->status, ['pending', 'verified'])) {
                return back()->with('error', 'Pendaftaran Anda pada ' . $latestReg->wave->name . ' sedang dalam proses / belum memasuki jadwal pengumuman resmi.');
            }
        }

        $request->validate([
            'wave_id' => ['required', 'exists:waves,id'],
            'track_id' => ['required', 'exists:tracks,id'],
            'major_id' => ['required', 'exists:majors,id'],
        ], [
            'wave_id.required' => 'Pilih gelombang pendaftaran.',
            'track_id.required' => 'Pilih jalur pendaftaran.',
            'major_id.required' => 'Pilih jurusan keahlian yang diminati.',
            'major_id.exists' => 'Jurusan yang dipilih tidak valid atau nonaktif.',
        ]);

        // Ensure track belongs to chosen wave
        $track = Track::where('id', $request->track_id)
            ->where('wave_id', $request->wave_id)
            ->where('is_active', true)
            ->firstOrFail();

        // Check if already registered in this specific wave
        $existingWave = StudentRegistration::where('user_id', $user->id)
            ->where('wave_id', $request->wave_id)
            ->first();

        if ($existingWave) {
            return back()->with('error', 'Anda sudah pernah mendaftar pada gelombang ini.');
        }

        // Generate registration number & save new registration
        $registration = StudentRegistration::create([
            'user_id' => $user->id,
            'wave_id' => $request->wave_id,
            'track_id' => $request->track_id,
            'major_id' => $request->major_id,
            'registration_number' => StudentRegistration::generateNumber(),
            'status' => 'pending',
        ]);

        return redirect()->route('student.registration.index')
            ->with('success', 'Pendaftaran berhasil dikirim! Nomor Pendaftaran Anda: ' . $registration->registration_number);
    }

    /**
     * Show printable student registration card.
     */
    public function card()
    {
        $user = Auth::user();
        $registration = StudentRegistration::with(['wave', 'track', 'major'])
            ->where('user_id', $user->id)
            ->latest()
            ->firstOrFail();

        $profile = $user->studentProfile;

        // Fetch student's pasfoto document or any uploaded image
        $photoDocument = \App\Models\StudentDocument::where('user_id', $user->id)
            ->where(function ($q) {
                $q->whereHas('documentType', function ($dtQ) {
                    $dtQ->where('name', 'LIKE', '%foto%')
                        ->orWhere('name', 'LIKE', '%pasfoto%');
                })->orWhere('file_type', 'LIKE', 'image/%');
            })
            ->latest()
            ->first();

        $pasfotoBase64 = $photoDocument ? $photoDocument->file_base64 : null;

        return Inertia::render('Student/Card', compact('user', 'profile', 'registration', 'pasfotoBase64'));
    }
}

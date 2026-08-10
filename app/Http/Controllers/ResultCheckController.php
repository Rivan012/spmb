<?php

namespace App\Http\Controllers;

use App\Models\StudentRegistration;
use App\Models\Wave;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ResultCheckController extends Controller
{
    /**
     * Show public/student result lookup page.
     * Requires: registration_number, nisn, and birth_date.
     */
    public function index(Request $request)
    {
        $registrationNumber = trim($request->input('registration_number', ''));
        $nisn = trim($request->input('nisn', ''));
        $birthDate = trim($request->input('birth_date', ''));

        $result = null;
        $searched = false;

        if (!empty($registrationNumber) && !empty($nisn) && !empty($birthDate)) {
            $searched = true;

            $registration = StudentRegistration::with([
                'user.studentProfile',
                'wave',
                'track',
                'major',
            ])
            ->where('registration_number', $registrationNumber)
            ->whereHas('user.studentProfile', function ($p) use ($nisn, $birthDate) {
                $p->where('nisn', $nisn)
                  ->whereDate('birth_date', $birthDate);
            })
            ->latest()
            ->first();

            if ($registration) {
                $isResultVisible = $registration->wave?->isResultVisible() ?? false;

                $result = [
                    'id' => $registration->id,
                    'registration_number' => $registration->registration_number,
                    'student_name' => $registration->user->name ?? '-',
                    'nisn' => $registration->user->studentProfile->nisn ?? '-',
                    'birth_date' => $registration->user->studentProfile->birth_date ? $registration->user->studentProfile->birth_date->format('Y-m-d') : '-',
                    'wave_name' => $registration->wave->name ?? '-',
                    'track_name' => $registration->track->name ?? '-',
                    'major_name' => $registration->major->name ?? '-',
                    'major_code' => $registration->major->code ?? '-',
                    'status' => $registration->status,
                    'notes' => $registration->notes,
                    'is_result_visible' => $isResultVisible,
                    'result_start_at' => $registration->wave->result_start_at ? $registration->wave->result_start_at->toIso8601String() : null,
                    'result_end_at' => $registration->wave->result_end_at ? $registration->wave->result_end_at->toIso8601String() : null,
                ];
            }
        }

        // Active waves for upcoming result schedule timer
        $upcomingWave = Wave::whereNotNull('result_start_at')
            ->where('is_active', true)
            ->orderBy('result_start_at')
            ->first();

        $upcomingSchedule = null;
        if ($upcomingWave && $upcomingWave->result_start_at) {
            $upcomingSchedule = [
                'wave_name' => $upcomingWave->name,
                'result_start_at' => $upcomingWave->result_start_at->toIso8601String(),
                'is_visible' => $upcomingWave->isResultVisible(),
            ];
        }

        return Inertia::render('ResultCheck', [
            'registration_number' => $registrationNumber,
            'nisn' => $nisn,
            'birth_date' => $birthDate,
            'result' => $result,
            'searched' => $searched,
            'upcomingSchedule' => $upcomingSchedule,
        ]);
    }
}

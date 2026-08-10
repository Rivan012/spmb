<?php

namespace App\Http\Controllers;

use App\Models\StudentGrade;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class StudentGradeController extends Controller
{
    /**
     * Show semester grades form (Semester 1 to 5).
     */
    public function index()
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        // Key grades by semester (1-5)
        $grades = $user->grades->keyBy('semester');

        return Inertia::render('Student/Grades', compact('user', 'profile', 'grades'));
    }

    /**
     * Store/update semester grades.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        if ($profile && $profile->is_permanent) {
            return back()->with('error', 'Biodata & nilai sudah disimpan permanen dan tidak dapat diubah lagi.');
        }

        $rules = [];
        $messages = [];

        for ($sem = 1; $sem <= 5; $sem++) {
            $rules["grades.{$sem}.math"] = ['required', 'numeric', 'min:0', 'max:100'];
            $rules["grades.{$sem}.indonesian"] = ['required', 'numeric', 'min:0', 'max:100'];
            $rules["grades.{$sem}.english"] = ['required', 'numeric', 'min:0', 'max:100'];
            $rules["grades.{$sem}.science"] = ['required', 'numeric', 'min:0', 'max:100'];

            $messages["grades.{$sem}.*.required"] = "Nilai Semester {$sem} wajib diisi.";
            $messages["grades.{$sem}.*.min"] = "Nilai minimal adalah 0.";
            $messages["grades.{$sem}.*.max"] = "Nilai maksimal adalah 100.";
        }

        $validated = $request->validate($rules, $messages);

        foreach ($validated['grades'] as $sem => $data) {
            $math = (float) $data['math'];
            $indo = (float) $data['indonesian'];
            $eng = (float) $data['english'];
            $sci = (float) $data['science'];
            $avg = round(($math + $indo + $eng + $sci) / 4, 2);

            StudentGrade::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'semester' => $sem,
                ],
                [
                    'math' => $math,
                    'indonesian' => $indo,
                    'english' => $eng,
                    'science' => $sci,
                    'average' => $avg,
                ]
            );
        }

        return back()->with('success', 'Nilai per semester berhasil disimpan.');
    }
}

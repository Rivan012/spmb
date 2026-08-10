<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class StudentBiodataController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profile = $user->studentProfile ?? new StudentProfile();

        return Inertia::render('Student/Biodata', compact('user', 'profile'));
    }

    /**
     * Update the student's biodata (draft mode).
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        if ($profile && $profile->is_permanent) {
            return back()->with('error', 'Biodata sudah disimpan permanen dan tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            // Data Pribadi
            'name' => ['required', 'string', 'max:255'],
            'nisn' => ['required', 'string', 'digits:10'],
            'nik' => ['required', 'string', 'digits:16'],
            'phone' => ['required', 'string', 'max:20'],
            'gender' => ['required', 'in:L,P'],
            'birth_place' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:1000'],

            // Data Sekolah Asal (SMP/MTs)
            'school_name' => ['required', 'string', 'max:255'],
            'school_npsn' => ['required', 'string', 'digits:8'],
            'school_address' => ['required', 'string', 'max:1000'],
            'graduation_year' => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)],
            'previous_major' => ['required', 'string', 'max:100'],

            // Data Ayah
            'father_name' => ['required', 'string', 'max:255'],
            'father_nik' => ['required', 'string', 'digits:16'],
            'father_birth_year' => ['required', 'integer', 'min:1940', 'max:' . date('Y')],
            'father_education' => ['required', 'string', 'max:100'],
            'father_occupation' => ['required', 'string', 'max:100'],
            'father_income' => ['required', 'string', 'max:100'],

            // Data Ibu
            'mother_name' => ['required', 'string', 'max:255'],
            'mother_nik' => ['required', 'string', 'digits:16'],
            'mother_birth_year' => ['required', 'integer', 'min:1940', 'max:' . date('Y')],
            'mother_education' => ['required', 'string', 'max:100'],
            'mother_occupation' => ['required', 'string', 'max:100'],
            'mother_income' => ['required', 'string', 'max:100'],

            'parent_phone' => ['required', 'string', 'max:20'],
            'parent_address' => ['required', 'string', 'max:1000'],
        ], [
            'nisn.digits' => 'NISN harus terdiri dari 10 digit angka.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'school_npsn.digits' => 'NPSN Sekolah harus terdiri dari 8 digit angka.',
            'father_nik.digits' => 'NIK Ayah harus terdiri dari 16 digit angka.',
            'mother_nik.digits' => 'NIK Ibu harus terdiri dari 16 digit angka.',
            'birth_date.before' => 'Tanggal lahir tidak valid.',
        ]);

        if ($user->name !== $validated['name']) {
            $user->update(['name' => $validated['name']]);
        }

        $user->studentProfile()->updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, ['is_completed' => true])
        );

        return back()->with('success', 'Biodata berhasil disimpan sebagai draf.');
    }

    /**
     * Lock the student's biodata & registration documents permanently.
     */
    public function lockPermanent(Request $request)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        // 1. Check Biodata
        if (!$profile || !$profile->is_completed) {
            return back()->with('error', 'Lengkapi seluruh data biodata sebelum melakukan Simpan Permanen.');
        }

        // 2. Check Semester Grades (Must have 5 semesters filled)
        if ($user->grades()->count() < 5) {
            return redirect()->route('student.grades.index')
                ->with('error', 'Anda harus mengisi Nilai Rapor Semester 1 - 5 terlebih dahulu.');
        }

        // 3. Check Required Documents
        $requiredDocTypeIds = DocumentType::where('is_active', true)
            ->where('is_required', true)
            ->pluck('id');

        $uploadedDocTypeIds = $user->documents()->pluck('document_type_id');

        $missingDocIds = $requiredDocTypeIds->diff($uploadedDocTypeIds);

        if ($missingDocIds->isNotEmpty()) {
            return redirect()->route('student.documents.index')
                ->with('error', 'Anda belum mengunggah seluruh dokumen wajib yang disyaratkan.');
        }

        if ($profile->is_permanent) {
            return back()->with('error', 'Akun/Biodata Anda sudah disimpan permanen sebelumnya.');
        }

        $profile->update([
            'is_permanent' => true,
            'locked_at' => now(),
        ]);

        return redirect()->route('student.registration.index')
            ->with('success', 'Akun, Biodata, Nilai, & Dokumen telah berhasil disimpan permanen! Silakan pilih Gelombang & Jalur Pendaftaran.');
    }
}

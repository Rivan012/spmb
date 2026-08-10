<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\StudentDocument;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class StudentDocumentController extends Controller
{
    /**
     * Show document upload page.
     */
    public function index()
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        // Fetch active document types configured by Admin
        $documentTypes = DocumentType::where('is_active', true)->get();

        // Key uploaded documents by document_type_id
        $uploadedDocuments = $user->documents->keyBy('document_type_id');

        return Inertia::render('Student/Documents', compact('user', 'profile', 'documentTypes', 'uploadedDocuments'));
    }

    /**
     * Upload document and convert to Base64 string format.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        if ($profile && $profile->is_permanent) {
            return back()->with('error', 'Dokumen tidak dapat diubah karena biodata sudah disimpan permanen.');
        }

        $request->validate([
            'document_type_id' => ['required', 'exists:document_types,id'],
            'document_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'], // Max 2MB
        ], [
            'document_file.required' => 'Pilih berkas dokumen yang akan diunggah.',
            'document_file.mimes' => 'Dokumen harus berformat JPG, PNG, atau PDF.',
            'document_file.max' => 'Ukuran berkas dokumen maksimal 2 MB.',
        ]);

        $file = $request->file('document_file');
        $fileName = $file->getClientOriginalName();
        $fileType = $file->getMimeType();
        $fileSize = $file->getSize();

        // Convert file content to Base64 string format as requested
        $fileBase64 = 'data:' . $fileType . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));

        StudentDocument::updateOrCreate(
            [
                'user_id' => $user->id,
                'document_type_id' => $request->document_type_id,
            ],
            [
                'file_name' => $fileName,
                'file_type' => $fileType,
                'file_size' => $fileSize,
                'file_base64' => $fileBase64,
            ]
        );

        return back()->with('success', 'Dokumen berhasil diunggah (Format Base64).');
    }

    /**
     * Delete an uploaded document.
     */
    public function destroy(StudentDocument $document)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;

        if ($profile && $profile->is_permanent) {
            return back()->with('error', 'Dokumen tidak dapat dihapus karena biodata sudah disimpan permanen.');
        }

        if ($document->user_id !== $user->id) {
            abort(403);
        }

        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}

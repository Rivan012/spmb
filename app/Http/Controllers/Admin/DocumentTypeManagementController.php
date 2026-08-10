<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentTypeManagementController extends Controller
{
    /**
     * Display list of document types for Admin to customize.
     */
    public function index()
    {
        $documentTypes = DocumentType::withCount('studentDocuments')->get();

        return Inertia::render('Admin/DocumentTypes/Index', compact('documentTypes'));
    }

    /**
     * Store new document type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_required' => ['boolean'],
        ]);

        $validated['is_required'] = $request->has('is_required');
        $validated['is_active'] = true;

        DocumentType::create($validated);

        return back()->with('success', 'Persyaratan dokumen baru berhasil ditambahkan.');
    }

    /**
     * Update document type.
     */
    public function update(Request $request, DocumentType $documentType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_required' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_required'] = $request->has('is_required');
        $validated['is_active'] = $request->has('is_active');

        $documentType->update($validated);

        return back()->with('success', 'Persyaratan dokumen berhasil diperbarui.');
    }

    /**
     * Delete document type.
     */
    public function destroy(DocumentType $documentType)
    {
        if ($documentType->studentDocuments()->exists()) {
            return back()->with('error', 'Dokumen tidak dapat dihapus karena sudah diunggah oleh siswa.');
        }

        $documentType->delete();

        return back()->with('success', 'Persyaratan dokumen berhasil dihapus.');
    }
}

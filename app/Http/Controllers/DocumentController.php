<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Store a newly uploaded document
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'document_type' => 'required|in:Aadhar Card,Driving License,Vehicle RC,Profile Photo',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        $worker = Worker::findOrFail($validated['worker_id']);

        // Check if document already exists
        $existing = Document::where('worker_id', $validated['worker_id'])
            ->where('document_type', $validated['document_type'])
            ->first();

        if ($existing) {
            $existing->delete();
            Storage::delete($existing->file_path);
        }

        $file = $request->file('file');
        $path = $file->store('workers/documents/' . $worker->id, 'public');

        // If it's a profile photo, save it to worker record
        if ($validated['document_type'] === 'Profile Photo') {
            $worker->update(['profile_photo_path' => $path]);
        }

        $document = Document::create([
            'worker_id' => $validated['worker_id'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
        ]);

        return redirect()->route('workers.show', $worker)->with('success', ucfirst($validated['document_type']) . ' uploaded successfully!');
    }

    /**
     * Verify a document
     */
    public function verify(Request $request, Document $document)
    {
        $request->validate([
            'verification_status' => 'required|in:Verified,Rejected',
            'verification_notes' => 'nullable|string|max:500',
        ]);

        $document->update([
            'verification_status' => $request->verification_status,
            'verification_notes' => $request->verification_notes,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        $worker = $document->worker;

        // Check if all documents are verified
        $allVerified = $worker->documents()->where('verification_status', '!=', 'Verified')->count() === 0;

        if ($allVerified && $worker->status === 'Pending Verification') {
            $worker->update([
                'status' => 'Approved',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);
        }

        return redirect()->route('workers.show', $worker)->with('success', 'Document verification updated!');
    }

    /**
     * Remove a document
     */
    public function destroy(Document $document)
    {
        $worker = $document->worker;
        Storage::delete($document->file_path);

        if ($document->document_type === 'Profile Photo') {
            $worker->update(['profile_photo_path' => null]);
        }

        $document->delete();

        return redirect()->route('workers.show', $worker)->with('success', 'Document deleted successfully!');
    }

    /**
     * Download a document
     */
    public function download(Document $document)
    {
        return Storage::download($document->file_path);
    }
}

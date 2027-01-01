<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course\Document;
use App\Models\Student;
use App\Traits\HandlesFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    use HandlesFiles;

    public function index(Request $request): View
    {
        $student = $this->student($request);

        return view('student.documents.document', [
            'documents' => $student->documents()->latest()->get(),
            'documentTypes' => ['CV / Resume', 'Passport', 'Identity Document', 'Academic Record', 'Other'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            'document_type' => ['required', 'string', 'in:CV / Resume,Passport,Identity Document,Academic Record,Other'],
        ]);

        $file = $request->file('document');
        $student = $this->student($request);
        $path = $this->uploadPrivateFile($file, 'student-documents/' . $student->id);

        $student->documents()->create([
            'name' => $file->getClientOriginalName(),
            'file' => $path,
            'extension' => strtolower($file->getClientOriginalExtension()),
            'size' => $file->getSize(),
            'document_type' => $validated['document_type'],
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $this->authorizeDocument($request, $document);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'in:CV / Resume,Passport,Identity Document,Academic Record,Other'],
        ]);

        $document->update($validated);

        return back()->with('success', 'Document details updated.');
    }

    public function file(Request $request, Document $document): Response
    {
        $this->authorizeDocument($request, $document);

        return $this->privateFileResponse($document->file);
    }

    public function download(Request $request, Document $document): Response
    {
        $this->authorizeDocument($request, $document);

        return $this->privateDownloadResponse($document->file, $document->name);
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $this->authorizeDocument($request, $document);
        Storage::disk('local')->delete($document->file);
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }

    private function student(Request $request): Student
    {
        return $request->user()->student()->firstOrFail();
    }

    private function authorizeDocument(Request $request, Document $document): void
    {
        abort_unless(
            $document->documentable_type === Student::class
            && (int) $document->documentable_id === (int) $this->student($request)->id,
            404
        );
    }
}

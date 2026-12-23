<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate\Certificate;
use App\Models\Course\Document;
use App\Traits\HandlesFiles;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDocumentController extends Controller
{
    use HandlesFiles;

    public function studentDocument(): View
    {
        $student = auth()->user()->student;

        $documents = $student?->documents()->latest()->get() ?? collect();

        return view('student.documents.document', compact('documents'));
    }

    public function storeStudentDocument(Request $request)
    {
        $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $student = auth()->user()->student;
        abort_unless($student, 404);

        $file = $request->file('document');

        $student->documents()->create([
            'name' => $file->getClientOriginalName(),
            'file' => $this->uploadPrivateFile($file, 'documents/students/' . $student->id),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'review_status' => 'pending',
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function destroyStudentDocument(Document $document)
    {
        $student = auth()->user()->student;
        abort_unless($student, 404);
        abort_unless(
            $document->documentable_type === $student::class
                && (int) $document->documentable_id === (int) $student->id,
            403
        );

        $this->deleteFile($document->file, 'local');
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }

    public function show(Document $document)
    {
        $student = auth()->user()->student;
        abort_unless($student, 403);
        abort_unless(
            $document->documentable_type === $student::class
                && (int) $document->documentable_id === (int) $student->id,
            403
        );

        return $this->privateFileResponse($document->file);
    }

    public function studentCertificate(): View
    {
        $student = auth()->user()->student;

        $course = $student?->enrollments()->with('courseSlot.course')->latest()->first();
        $certificate = $student
            ? Certificate::query()->where('student_id', $student->id)->where('status', 'issued')->latest()->first()
            : null;

        return view('student.documents.certificate', compact('course', 'certificate'));
    }
}

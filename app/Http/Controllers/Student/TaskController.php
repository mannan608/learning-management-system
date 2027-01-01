<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment\Assignment;
use App\Models\Assignment\AssignmentSubmission;
use App\Models\Student;
use App\Traits\HandlesFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    use HandlesFiles;

    public function index(?int $course = null): View
    {
        $student = $this->student();
        $enrolledCourses = $student->enrollments()
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->with('courseSlot.course')
            ->get()->map(fn ($enrollment) => $enrollment->courseSlot?->course)
            ->filter()->unique('id')->values();
        $courseIds = $enrolledCourses->pluck('id');

        abort_if($course && ! $courseIds->contains($course), 404);
        $query = Assignment::query()
            ->whereIn('course_id', $course ? [$course] : $courseIds)
            ->where('status', 'active')
            ->with([
                'course',
                'assignmentStudents' => fn ($query) => $query->where('student_id', $student->id),
                'submissions' => fn ($query) => $query->where('student_id', $student->id)->orderByDesc('attempt_number'),
            ])
            ->orderBy('due_date')->orderBy('title');

        $assignments = $query->get();
        $assignments->each(function (Assignment $assignment) {
            $latest = $assignment->submissions->first();
            $assignment->setAttribute('latest_submission', $latest);
            $maxAttempts = $assignment->assignmentStudents->first()?->max_attempts ?? 1;
            $assignment->setAttribute('remaining_attempts', max(0, $maxAttempts - $assignment->submissions->count()));
            $assignment->setAttribute('student_status', $this->displayStatus($latest, $assignment));
        });

        $selectedCourse = $course ? $enrolledCourses->firstWhere('id', $course) : null;

        return view('student.task.index', [
            'student' => $student,
            'assignments' => $assignments,
            'course' => $selectedCourse,
            'enrolledCourses' => $enrolledCourses,
        ]);
    }

    public function show(int $course, int $assignment): View
    {
        $student = $this->student();
        $task = Assignment::with(['course', 'submissions' => fn($query) => $query
            ->where('student_id', $student->id)->orderByDesc('attempt_number')])
            ->where('course_id', $course)->where('status', 'active')->findOrFail($assignment);
        abort_unless($this->isEnrolledInCourse($student, $course), 404);

        $submission = $task->submissions->first();
        $maxAttempts = $task->assignmentStudents()->where('student_id', $student->id)->value('max_attempts') ?? 1;
        $remainingAttempts = max(0, $maxAttempts - $task->submissions->count());
        $task->setAttribute('attachment_url', $this->fileUrl($task->attachment));
        $submission?->setAttribute('file_url', $this->fileUrl($submission->file));
        $canSubmit = $remainingAttempts > 0
            && (! $submission || in_array($submission->status, ['resubmission_required'])
                || ($submission->status === 'graded' && $submission->passed === false))
            && (! $task->due_date || now()->lte($task->due_date));

        return view('student.task.show', [
            'assignment' => $task,
            'submission' => $submission,
            'remainingAttempts' => $remainingAttempts,
            'canSubmit' => $canSubmit,
        ]);
    }

    public function submit(int $course, int $assignment): View
    {
        [$student, $task, $submission, $remainingAttempts] = $this->submissionContext($course, $assignment);
        abort_unless($this->canSubmit($task, $submission, $remainingAttempts), 403, 'This assignment cannot be submitted right now.');

        return view('student.task.create', [
            'assignment' => $task,
            'submission' => $submission,
        ]);
    }

    public function store(Request $request, int $course, int $assignment): RedirectResponse
    {
        [$student, $task, $submission, $remainingAttempts] = $this->submissionContext($course, $assignment);
        abort_unless($this->canSubmit($task, $submission, $remainingAttempts), 403, 'This assignment cannot be submitted right now.');

        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip', 'max:20480'],
            'comment' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($request, $task, $student, $data) {
            $attempt = $task->submissions()->where('student_id', $student->id)->max('attempt_number') + 1;
            $file = $this->uploadFile($request->file('file'), "assignment-submissions/{$student->id}");

            AssignmentSubmission::create([
                'assignment_id' => $task->id,
                'student_id' => $student->id,
                'attempt_number' => $attempt,
                'file' => $file,
                'comment' => $data['comment'] ?? null,
                'submitted_at' => now(),
                'status' => 'submitted',
            ]);
        });

        return redirect()->route('student.tasks.show', ['course' => $course, 'assignment' => $assignment])
            ->with('success', 'Your assignment has been submitted successfully.');
    }

    private function submissionContext(int $course, int $assignment): array
    {
        $student = $this->student();
        $task = Assignment::with(['course', 'submissions' => fn($query) => $query
            ->where('student_id', $student->id)->orderByDesc('attempt_number')])
            ->where('course_id', $course)->where('status', 'active')->findOrFail($assignment);
        abort_unless($this->isEnrolledInCourse($student, $course), 404);

        $submission = $task->submissions->first();
        $maxAttempts = $task->assignmentStudents()->where('student_id', $student->id)->value('max_attempts') ?? 1;
        $remainingAttempts = max(0, $maxAttempts - $task->submissions->count());

        return [$student, $task, $submission, $remainingAttempts];
    }

    private function canSubmit(Assignment $task, ?AssignmentSubmission $submission, int $remainingAttempts): bool
    {
        return $remainingAttempts > 0
            && (! $submission || $submission->status === 'resubmission_required'
                || ($submission->status === 'graded' && $submission->passed === false))
            && (! $task->due_date || now()->lte($task->due_date));
    }

    private function isEnrolledInCourse(Student $student, int $course): bool
    {
        return $student->enrollments()
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->whereHas('courseSlot', fn ($query) => $query->where('course_id', $course))
            ->exists();
    }

    private function displayStatus(?AssignmentSubmission $submission, Assignment $task): string
    {
        if (! $submission) {
            return $task->due_date && now()->gt($task->due_date) ? 'overdue' : 'pending';
        }
        if ($submission->status === 'graded') {
            return $submission->passed ? 'passed' : 'failed';
        }

        return $submission->status === 'resubmission_required' ? 'resubmit_requested' : $submission->status;
    }

    private function student(): Student
    {
        return Auth::user()->student ?? abort(403, 'A student profile is required.');
    }
}

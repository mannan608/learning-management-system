<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment\Assignment;
use App\Models\Assignment\AssignmentSubmission;
use App\Models\Course\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $request->user()->can('assignment.list') || abort(403);

        $assignments = Assignment::with('course')->withCount('submissions')->latest()->paginate(15);
        $summary = [
            'totalAssignments' => Assignment::count(),
            'activeAssignments' => Assignment::where('status', 'active')->count(),
            'inactiveAssignments' => Assignment::where('status', 'inactive')->count(),
            'totalSubmissions' => AssignmentSubmission::count(),
        ];
//  return $assignments;
        return view('backend.pages.task.index', compact('assignments', 'summary'));
    }
   

    public function create(Request $request): View
    {
        $request->user()->can('assignment.create') || abort(403);

        return view('backend.pages.task.create', ['courses' => Course::orderBy('name')->get(), 'assignment' => null]);
    }

    public function store(Request $request, string $role): RedirectResponse
    {
        $request->user()->can('assignment.create') || abort(403);
        $data = $this->validatedData($request);
        $data['created_by'] = $request->user()->id;
        $data['attachment'] = $request->hasFile('attachment')
            ? $request->file('attachment')->store('assignments', 'public')
            : null;

        Assignment::create($data);

        return redirect()->route('role.tasks.index', ['role' => $role])->with('success', 'Assignment created successfully.');
    }

    public function show(Request $request, string $role, Assignment $task): View
    {
        $request->user()->can('assignment.view') || abort(403);
        $task->load(['course', 'submissions.student.user']);

        return view('backend.pages.task.show', ['assignment' => $task, 'course' => $task->course]);
    }

    public function edit(Request $request, string $role, Assignment $task): View
    {
        $request->user()->can('assignment.edit') || abort(403);

        return view('backend.pages.task.create', ['courses' => Course::orderBy('name')->get(), 'assignment' => $task]);
    }

    public function update(Request $request, string $role, Assignment $task): RedirectResponse
    {
        $request->user()->can('assignment.edit') || abort(403);
        $data = $this->validatedData($request);

        if ($request->boolean('remove_attachment') && $task->attachment) {
            Storage::disk('public')->delete($task->attachment);
            $data['attachment'] = null;
        }
        if ($request->hasFile('attachment')) {
            if ($task->attachment) Storage::disk('public')->delete($task->attachment);
            $data['attachment'] = $request->file('attachment')->store('assignments', 'public');
        }

        $task->update($data);

        return redirect()->route('role.tasks.index', ['role' => $role])->with('success', 'Assignment updated successfully.');
    }

    public function destroy(Request $request, string $role, Assignment $task): RedirectResponse
    {
        $request->user()->can('assignment.delete') || abort(403);
        if ($task->attachment) Storage::disk('public')->delete($task->attachment);
        $task->delete();

        return redirect()->route('role.tasks.index', ['role' => $role])->with('success', 'Assignment deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'course_slot_id' => ['nullable', 'integer', 'exists:course_slots,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'total_marks' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'due_date' => ['nullable', 'date'],
            'assignment_type' => ['required', Rule::in(['all_students', 'individual'])],
            'status' => ['required', Rule::in(['draft', 'active', 'inactive'])],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip', 'max:20480'],
            'remove_attachment' => ['nullable', 'boolean'],
        ]);
    }
}

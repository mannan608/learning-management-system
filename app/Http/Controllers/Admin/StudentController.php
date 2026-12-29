<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentUpdateRequest;
use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\Student;
use App\Traits\HandlesFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StudentStoreRequest;
use Illuminate\View\View;
use App\Repositories\Interfaces\StudentRepositoryInterface;

class StudentController extends Controller
{
    use HandlesFiles;
    public function __construct(private readonly StudentRepositoryInterface $students) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $students = Student::query()->with([
            'user:id,name,email,phone',
            'enrollments' => function ($query) {
                $query->select(['id', 'student_id', 'course_slot_id', 'status', 'approved_by'])->with(['approvedBy:id,name']);
            },
        ]);  

        $students = $students->latest()->paginate(20);

        return view('backend.pages.students.index', compact('students'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->can('student.create'), 403);

        return view('backend.pages.students.create', [
            'student' => null,
            'courses' => Course::orderBy('name')->get(),
            'courseSlotsByCourse' => $this->courseSlotsByCourse(),
            'selectedCourseId' => old('course_id'),
            'selectedSlotId' => old('slot_id'),
        ]);
    }
    public function courseSlots(Course $course): \Illuminate\Http\JsonResponse
    {
        return response()->json($course->slots()->select('id', 'title', 'training_date', 'start_time', 'end_time')->orderBy('training_date')->get());
    }

    public function store(StudentStoreRequest $request): RedirectResponse
    {
        $this->students->create($request->validated());

        return redirect()
            ->route('role.students.index', ['role' => $request->route('role')])
            ->with('success', 'Student Enroll completed successfully.');
    }

    public function show(Request $request, string $role, Student $student)
    {
       
    }

    public function edit(Request $request, string $role, Student $student): View
    {
        $request->user()->can('student.edit') || abort(403);

        $student->load(['user', 'courses', 'enrollments.slot.course', 'enrollments.latestPayment']);

        $currentEnrollment = $student->enrollments->sortByDesc('created_at')->first();

        return view('backend.pages.students.edit', [
            'student' => $student,
            'courses' => Course::orderBy('name')->get(),
            'courseSlotsByCourse' => $this->courseSlotsByCourse(),
            'selectedCourseId' => old('course_id', $currentEnrollment?->slot?->course_id),
            'selectedSlotId' => old('slot_id', $currentEnrollment?->course_slot_id),
            'selectedPaymentMethod' => old('payment_method', $currentEnrollment?->latestPayment?->payment_method),
            'title' => 'Edit Student',
        ]);
    }

    public function update(StudentUpdateRequest $request, string $role, Student $student): RedirectResponse
    {
        $this->students->update($student->user, $request->validated());

        return redirect()
            ->route('role.students.index', ['role' => $role])
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Request $request, string $role, Student $student): RedirectResponse
    {
        $request->user()->can('student.delete') || abort(403);

        if ($student->user && $request->user()->is($student->user)) {
            abort(403, 'You cannot delete your own account.');
        }

        abort_unless($student->user, 404);

        $this->students->delete($student->user);

        return redirect()
            ->route('role.students.index', ['role' => $request->route('role')])
            ->with('success', 'Student deleted successfully.');
    }

    private function courseSlotsByCourse(): array
    {
        return CourseSlot::query()
            ->select(['id', 'course_id', 'title', 'training_date', 'start_time', 'end_time'])
            ->where('status', 'active')
            ->orderBy('training_date')
            ->get()
            ->groupBy('course_id')
            ->map(fn($slots) => $slots->values()->all())
            ->toArray();
    }
  
}
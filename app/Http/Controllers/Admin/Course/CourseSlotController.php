<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseSlotRequest;
use App\Http\Requests\Course\UpdateCourseSlotRequest;
use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\TrainingCenter;
use App\Models\User;
use App\Services\CourseSlotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseSlotController extends Controller
{
    public function __construct(private readonly CourseSlotService $slots) {}

    public function index(Request $request): View
    {
        $request->user()->can('course-slot.list') || abort(403);

        return view('backend.pages.course-slot.index', [
            'slots' => $this->slots->paginate($request),
            'courses' => Course::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(Request $request): View
    {
        $request->user()->can('course-slot.create') || abort(403);

        return view('backend.pages.course-slot.create', [
            'courses' => Course::query()->orderBy('name')->get(['id', 'name']),
            'trainingCenters' => TrainingCenter::query()->orderBy('name')->get(['id', 'name']),
            'teachers' => $this->teachers(),
        ]);
    }

    public function store(StoreCourseSlotRequest $request): RedirectResponse
    {
        $this->slots->create($request->validated());

        return redirect()
            ->to(role_route('role.course-slots.index'))
            ->with('success', 'Course slot created successfully.');
    }

    public function show(Request $request, string $role, CourseSlot $course_slot): View
    {
        $request->user()->can('course-slot.view') || abort(403);

        $course_slot->load(['course', 'trainingCenter', 'slotTeachers.teacher']);

        return view('backend.pages.course-slot.show', [
            'courseSlot' => $course_slot,
        ]);
    }

    public function edit(Request $request, string $role, CourseSlot $course_slot): View
    {
        $request->user()->can('course-slot.edit') || abort(403);

        return view('backend.pages.course-slot.edit', [
            'slot' => $course_slot->load('slotTeachers'),
            'courses' => Course::query()->orderBy('name')->get(['id', 'name']),
            'trainingCenters' => TrainingCenter::query()->orderBy('name')->get(['id', 'name']),
            'teachers' => $this->teachers(),
        ]);
    }

    public function update(UpdateCourseSlotRequest $request, string $role, CourseSlot $course_slot): RedirectResponse
    {
        $this->slots->update($course_slot, $request->validated());

        return redirect()
            ->to(role_route('role.course-slots.index'))
            ->with('success', 'Course slot updated successfully.');
    }

    public function destroy(Request $request, string $role, CourseSlot $course_slot): RedirectResponse
    {
        $request->user()->can('course-slot.delete') || abort(403);

        $this->slots->delete($course_slot);

        return redirect()
            ->to(role_route('role.course-slots.index'))
            ->with('success', 'Course slot deleted successfully.');
    }

    private function teachers(): array
    {
        return User::query()
            ->whereHas('roles', fn ($q) => $q->where('name', 'trainer'))
            ->orderBy('name')
            ->get(['id', 'name'])
            ->toArray();
    }
}

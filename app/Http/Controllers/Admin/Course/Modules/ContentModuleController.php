<?php

namespace App\Http\Controllers\Admin\Course\Modules;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseModuleRequest;
use App\Http\Requests\Course\UpdateCourseModuleRequest;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Services\CourseModuleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentModuleController extends Controller
{
    public function __construct(private readonly CourseModuleService $modules) {}

    public function index(string $role, Course $course): View
    {
        $modules = $course->contentModules()
            ->with('lessons')
            ->get();

        return view('backend.pages.course-module.content-module.index', compact('course', 'modules'));
    }

    public function create(string $role, Course $course): View
    {
        return view(
            'backend.pages.course-module.content-module.create',
            compact('course', 'role')
        );
    }

    public function store(string $role, StoreCourseModuleRequest $request, Course $course): RedirectResponse
    {
        $this->modules->save($course, CourseModule::TYPE_CONTENT, $request->validated());

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module created successfully.');
    }

    public function edit(string $role, Course $course, CourseModule $module): View
    {
        request()->user()->can('module.manage') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isContent(), 404);
        $module->load('lessons');

        return view('backend.pages.course-module.content-module.create', compact('course', 'module'));
    }

    public function update(string $role, UpdateCourseModuleRequest $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id && $module->isContent(), 404);

        $this->modules->save($course, CourseModule::TYPE_CONTENT, $request->validated(), $module);

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module updated successfully.');
    }

    public function destroy(string $role, Course $course, CourseModule $module): RedirectResponse
    {
        request()->user()->can('module.manage') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isContent(), 404);
        $this->modules->delete($module);

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module deleted successfully.');
    }

    public function destroyLesson(string $role, Course $course, CourseModule $module, CourseModuleLesson $lesson): RedirectResponse
    {
        request()->user()->can('module.manage') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isContent(), 404);
        abort_unless($lesson->module_id === $module->id, 404);

        $lesson->delete();

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Lesson deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Admin\Course\Modules;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseModuleRequest;
use App\Http\Requests\Course\UpdateCourseModuleRequest;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Services\CourseModuleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentModuleController extends Controller
{
    public function __construct(private readonly CourseModuleService $modules) {}

    public function index(Course $course): View
    {
        $request = request();
        $request->user()->can('modules.list') || abort(403);

        $modules = $course->modules()
            ->where('type', CourseModule::TYPE_CONTENT)
            ->with('lessons')
            ->orderBy('order')
            ->latest('id')
            ->paginate(15);

        return view('backend.pages.course-module.content-module.index', compact('course', 'modules'));
    }

    public function create(Course $course): View
    {
        request()->user()->can('modules.create') || abort(403);

        return view('backend.pages.course-module.content-module.create', compact('course'));
    }

    public function store(StoreCourseModuleRequest $request, Course $course): RedirectResponse
    {
        $this->modules->save($course, CourseModule::TYPE_CONTENT, $request->validated());

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module created successfully.');
    }

    public function edit(Course $course, CourseModule $module): View
    {
        request()->user()->can('modules.edit') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isContent(), 404);
        $module->load('lessons');

        return view('backend.pages.course-module.content-module.create', compact('course', 'module'));
    }

    public function update(UpdateCourseModuleRequest $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id && $module->isContent(), 404);

        $this->modules->save($course, CourseModule::TYPE_CONTENT, $request->validated(), $module);

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module updated successfully.');
    }

    public function destroy(Course $course, CourseModule $module): RedirectResponse
    {
        request()->user()->can('modules.delete') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isContent(), 404);
        $this->modules->delete($module);

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module deleted successfully.');
    }
}

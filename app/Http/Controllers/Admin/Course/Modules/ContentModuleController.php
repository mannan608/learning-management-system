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

    public function createLessons(string $role, Course $course, CourseModule $module): View
    {
        request()->user()->can('module.manage') || abort(403);
        abort_unless($module->course_id === $course->id && $module->isContent(), 404);

        return view('backend.pages.course-module.content-module.create', [
            'course' => $course,
            'module' => $module,
            'addingLessons' => true,
        ]);
    }

    public function storeLessons(string $role, Course $course, CourseModule $module, \Illuminate\Http\Request $request): RedirectResponse
    {
        request()->user()->can('module.manage') || abort(403);
        abort_unless($module->course_id === $course->id && $module->isContent(), 404);

        $data = $request->validate([
            'lessons' => ['required', 'array', 'min:1'],
            'lessons.*.title' => ['required', 'string', 'max:255'],
        ]);

        foreach ($data['lessons'] as $lessonData) {
            $module->lessons()->create([
                'title' => $lessonData['title'],
                'slug' => $this->modules->uniqueLessonSlugForModule($module, $lessonData['title']),
                'status' => 'active',
                'order' => (int) $module->lessons()->max('order') + 1,
            ]);
        }

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Lessons added successfully.');
    }

    public function store(string $role, StoreCourseModuleRequest $request, Course $course): RedirectResponse
    {
        $this->modules->save($course, CourseModule::TYPE_CONTENT, $request->validated());

        return redirect()
            ->to(role_route('role.courses.contents.index', ['course' => $course]))
            ->with('success', 'Content module created successfully.');
    }

    public function edit(string $role, Course $course, CourseModule $module, ?CourseModuleLesson $lesson = null): View
    {
        request()->user()->can('module.manage') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isContent(), 404);
        if ($lesson) {
            abort_unless($lesson->module_id === $module->id, 404);
            $module->setRelation('lessons', collect([$lesson]));
        } else {
            $module->load('lessons');
        }

        return view('backend.pages.course-module.content-module.create', compact('course', 'module', 'lesson'));
    }

    public function update(string $role, UpdateCourseModuleRequest $request, Course $course, CourseModule $module, ?CourseModuleLesson $lesson = null): RedirectResponse
    {
        abort_unless($module->course_id === $course->id && $module->isContent(), 404);

        if ($lesson) {
            abort_unless($lesson->module_id === $module->id, 404);
            $lessonData = $request->validate(['lessons.0.title' => ['required', 'string', 'max:255']]);
            $lesson->update(['title' => $lessonData['lessons'][0]['title']]);

            return redirect()
                ->to(role_route('role.courses.contents.index', ['course' => $course]))
                ->with('success', 'Lesson updated successfully.');
        }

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

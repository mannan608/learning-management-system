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

class QuizModuleController extends Controller
{
    public function __construct(private readonly CourseModuleService $modules) {}

    public function index(Course $course): View
    {
        request()->user()->can('modules.list') || abort(403);

        $modules = $course->modules()
            ->where('type', CourseModule::TYPE_QUIZ)
            ->with('lessons')
            ->orderBy('order')
            ->latest('id')
            ->paginate(15);

        return view('backend.pages.course-module.quiz-module.index', compact('course', 'modules'));
    }

    public function create(Course $course): View
    {
        request()->user()->can('modules.create') || abort(403);

        return view('backend.pages.course-module.quiz-module.create', compact('course'));
    }

    public function store(StoreCourseModuleRequest $request, Course $course): RedirectResponse
    {
        $this->modules->save($course, CourseModule::TYPE_QUIZ, $request->validated());

        return redirect()
            ->to(role_route('role.courses.quizzes.index', ['course' => $course]))
            ->with('success', 'Quiz module created successfully.');
    }

    public function edit(Course $course, CourseModule $module): View
    {
        request()->user()->can('modules.edit') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isQuiz(), 404);
        $module->load('lessons');

        return view('backend.pages.course-module.quiz-module.create', compact('course', 'module'));
    }

    public function update(UpdateCourseModuleRequest $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id && $module->isQuiz(), 404);

        $this->modules->save($course, CourseModule::TYPE_QUIZ, $request->validated(), $module);

        return redirect()
            ->to(role_route('role.courses.quizzes.index', ['course' => $course]))
            ->with('success', 'Quiz module updated successfully.');
    }

    public function destroy(Course $course, CourseModule $module): RedirectResponse
    {
        request()->user()->can('modules.delete') || abort(403);

        abort_unless($module->course_id === $course->id && $module->isQuiz(), 404);
        $this->modules->delete($module);

        return redirect()
            ->to(role_route('role.courses.quizzes.index', ['course' => $course]))
            ->with('success', 'Quiz module deleted successfully.');
    }
}

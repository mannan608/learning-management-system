<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseModuleController extends Controller
{
    public function __construct(private readonly CourseRepositoryInterface $courses) {}

    public function index(Request $request): View|RedirectResponse
    {
        abort_unless($request->user()?->can('module.list'), 403);

        $courses = $this->courses->getAll();
        $moduleTypes = CourseModule::types();

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'course_id' => ['required', 'integer', 'exists:courses,id'],
                'module_type' => ['required', 'string', 'in:' . implode(',', array_keys($moduleTypes))],
            ], [
                'course_id.required' => 'Please select a course.',
                'course_id.exists' => 'The selected course is invalid.',
                'module_type.required' => 'Please select a module type.',
                'module_type.in' => 'Please select a valid module type.',
            ]);

            $course = $this->courses->findById((int) $validated['course_id']);

            if (!$course) {
                return back()->withErrors([
                    'course_id' => 'Selected course not found.',
                ])->withInput();
            }

            $route = $moduleTypes[$validated['module_type']]['route'];

            return redirect()->to(
                role_route($route, ['course' => $course->id])
            );
        }

        $selectedCourse = $request->filled('course_id')
            ? $this->courses->findById((int) $request->input('course_id'))
            : null;

        return view('backend.pages.course-module.index', compact(
            'courses',
            'selectedCourse',
            'moduleTypes'
        ));
    }
    public function storeContent(Request $request, Course $course)
    {
        return $this->storeModule($request, $course, CourseModule::TYPE_CONTENT);
    }

    public function storeQuiz(Request $request, Course $course)
    {
        return $this->storeModule($request, $course, CourseModule::TYPE_QUIZ);
    }

    private function storeModule(Request $request, Course $course, string $type)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'lessons' => ['required', 'array', 'min:1'],

            'lessons.*.title' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $course, $type) {
            $moduleSlug = $this->uniqueModuleSlug($course, $type, $validated['title']);

            $module = $course->modules()->create([
                'type' => $type,
                'title' => $validated['title'],
                'slug' => $moduleSlug,
                'order' => $course->modules()->where('type', $type)->max('order') + 1,
                'status' => CourseModule::STATUS_ACTIVE,
            ]);

            foreach ($validated['lessons'] as $index => $lessonData) {
                $lessonSlug = $this->uniqueLessonSlug($module, $lessonData['title']);

                $module->lessons()->create([
                    'title' => $lessonData['title'],
                    'slug' => $lessonSlug,
                    'order' => $index + 1,
                    'status' => 'active',
                ]);
            }
        });

        $route = $type === CourseModule::TYPE_CONTENT ? 'role.courses.contents.index' : 'role.courses.quizzes.index';

        return redirect()
            ->route($route, ['course' => $course])
            ->with('success', 'Module and lessons created successfully.');
    }

    private function uniqueModuleSlug(Course $course, string $type, string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while ($course->modules()->where('type', $type)->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }

    private function uniqueLessonSlug(CourseModule $module, string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while ($module->lessons()->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}

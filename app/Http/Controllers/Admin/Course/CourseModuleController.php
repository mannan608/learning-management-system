<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Models\Course\CourseModule;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
}

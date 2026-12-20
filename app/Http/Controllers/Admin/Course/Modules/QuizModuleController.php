<?php

namespace App\Http\Controllers\Admin\Course\Modules;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class QuizModuleController extends Controller
{
    /**
     * Display modules.
     */
    public function index(Request $request, string $role, Course $course)
    {
      return view('backend.pages.course-module.quiz-module.index', compact('modules', 'course'));
    }

    /**
     * Show create form.
     */
    public function create(Request $request, string $role, Course $course)
    {
        $request->user()->can('course.edit') || abort(403);

        return view('backend.pages.course-module.quiz-module.create', compact('course'));
    }

    /**
     * Store module.
     */
    public function store(Request $request, string $role, Course $course)
    {
       
    }
    /**
     * Show edit form.
     */
    public function edit(Request $request, string $role, Course $course, )
    {

        return view('backend.pages.course-module.quiz-module.edit', compact('course', 'module'));
    }

    /**
     * Update module.
     */
    public function update(Request $request, string $role, Course $course, )
    {
       
    }

    /**
     * Delete module.
     */
    public function destroy(Request $request, string $role, Course $course, )
    {
        
    }
}
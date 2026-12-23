<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseModuleController extends Controller
{
    
     public function __construct(private readonly CourseRepositoryInterface $courses) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('module.list'), 403);

        $courses = $this->courses->getAll();

        $selectedCourse = $request->filled('course_id')
            ? $this->courses->findById((int) $request->input('course_id'))
            : null;

        return view('backend.pages.course-module.index', compact('courses', 'selectedCourse'));
    }

  
}

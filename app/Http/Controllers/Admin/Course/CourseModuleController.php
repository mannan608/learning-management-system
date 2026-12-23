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

        return view('backend.pages.course-module.index', [
            'courses' => $courses
        ]);
    }

    // public function index(Request $request): View
    // {
    //     $request->user()->can('module.list') || abort(403);



    //     return view('backend.pages.course-module.index',[
    //         'courses' => $courses,
    //         'title' => 'Courses',
    //     ]);
    // }

  
}

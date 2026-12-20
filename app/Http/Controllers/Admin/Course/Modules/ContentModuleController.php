<?php

namespace App\Http\Controllers\Admin\Course\Modules;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\HandlesFiles;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ContentModuleController extends Controller
{
    use HandlesFiles;
    public function index(Request $request, string $role, Course $course)
    {
               return view('backend.pages.course-module.content-module.index');
    }

    public function create(Request $request, string $role, Course $course)
    {
      

        return view('backend.pages.course-module.content-module.create');
    }

    public function edit(Request $request,string $role,Course $course, $category) {
        return view('backend.pages.course-module.content-module.create');
    }

    public function store($request, string $role, Course $course)
    {

    
    }

    public function destroy(Request $request, string $role,Course $course) {
       
    }
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentModuleController extends Controller
{
    public function index(int $courseId): View
    {
        $student = Auth::user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        return view('student.content-module.index');
    }

 
}

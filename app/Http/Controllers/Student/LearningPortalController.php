<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LearningPortalController extends Controller
{
    public function index(int $courseId, int $moduleId): View
    {
        $student = Auth::user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        return view('student.learning-portal.landing-page');
    }

     public function eLearningPortal()
    {
        $student = Auth::user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        return view('student.learning-portal.index');
    }

 
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EnrollCourse extends Controller
{
    public function dashboard(): View
    {
        $student = Auth::user()->student;
       

        return view('student.course.index');
    }

 
}

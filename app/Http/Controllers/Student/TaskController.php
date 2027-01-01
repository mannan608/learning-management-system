<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(?int $course = null)
    {
        $student = Auth::user()->student;    

        return view('student.task.index');
    }
    public function show(int $course, int $assignment)
    {
        $student = Auth::user()->student;    

        return view('student.task.show');
    }

    public function submit(int $course, int $assignment)
    {
        $student = Auth::user()->student;    

        return view('student.task.create');
    }
 
}

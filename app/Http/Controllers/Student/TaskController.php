<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;    

        return view('student.task.index');
    }
  public function show()
    {
        $student = Auth::user()->student;    

        return view('student.task.show');
    }
 
}

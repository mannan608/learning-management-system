<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function dashboard(): View
    {
        $student = auth()->user()->student;

       

        return view('student.dashboard.index', compact('enrollments'));
    }

 
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function dashboard(): View
    {
        $student = Auth::user()->student;
        abort_unless($student, 403, 'Student profile not found.');
        $enrollments = $student->enrollments()
            ->with(['slot.course'])
            ->latest('enrolled_at')
            ->get();

        return view('student.dashboard.index', compact('student', 'enrollments'));
    }

 
}

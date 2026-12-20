<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Student;

class DashboardController extends Controller
{

    public function index(string $role)
    {
        $students = Student::with('user','courses')
        ->latest()
        ->get();

         $totalCourses = Course::count();
        // return $students;

        return view('backend.pages.dashboard.index', [
            'students' => $students,
            'totalCourses' => $totalCourses
        ]);
    }
}

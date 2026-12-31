<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EnrollCourseController extends Controller
{
    public function index(): View
    {
        $student = Auth::user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        $enrollments = $student->enrollments()
            ->with('courseSlot.course')
            ->latest('enrolled_at')
            ->get();

        return view('student.course.index', compact('student', 'enrollments'));
    }

    public function show(int $courseId): View
    {
        $student = Auth::user()->student;
        abort_unless($student, 403, 'Student profile not found.');

        $enrollment = $student->enrollments()
            ->with(['courseSlot.course.trainers'])
            ->whereHas('courseSlot', fn ($query) => $query->where('course_id', $courseId))
            ->latest('enrolled_at')
            ->firstOrFail();

        $course = $enrollment->courseSlot->course;

        return view('student.course.show', compact('student', 'enrollment', 'course'));
    }

 
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index(?int $course = null)
    {
        $student = Auth::user()->student;    

        return view('student.quizzes.index');
    }

    public function attempt(int $course, int $quiz)
    {
        $student = Auth::user()->student;    

        return view('student.quizzes.quiz-attempt');
    }
 
 
}

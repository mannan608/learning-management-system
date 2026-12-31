<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;

class CourseController extends Controller
{
   public function index(){
     return view('frontend.pages.courses.index');
   }
    public function show(Course $course){
     return view('frontend.pages.courses.show', compact('course'));
   }
   

}

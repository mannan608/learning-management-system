<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class CourseController extends Controller
{
   public function index(){
     return view('frontend.pages.checkout.index');
   }
    public function show(){
     return view('frontend.pages.courses.show');
   }
   

}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;

class FrontendController extends Controller
{
   
    public function index()
    {      
        return view('frontend.pages.home.home');
    }  
}

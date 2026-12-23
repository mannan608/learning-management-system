<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function privatePage(string $slug): View
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('student.dynamic-page.show', compact('page'));
    }
}

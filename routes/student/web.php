<?php

use App\Http\Controllers\Student\ContentModuleController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\EnrollCourseController;
use Illuminate\Support\Facades\Route;

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'active.user'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/enroll-courses', [EnrollCourseController::class, 'index'])->name('enroll-courses');
        Route::get('/enroll-course/{courseId}', [EnrollCourseController::class, 'show'])->name('enroll-course');

        Route::get('/course/{courseId}/content', [ContentModuleController::class, 'index'])
            ->name('course.content');

       
    });

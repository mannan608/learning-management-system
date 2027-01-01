<?php

use App\Http\Controllers\Student\ContentModuleController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\DocumentController;
use App\Http\Controllers\Student\EnrollCourseController;
use App\Http\Controllers\Student\LearningPortalController;
use App\Http\Controllers\Student\QuizController;
use App\Http\Controllers\Student\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'active.user'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/enroll-courses', [EnrollCourseController::class, 'index'])->name('enroll-courses');
        Route::get('/enroll-course/{courseId}', [EnrollCourseController::class, 'show'])->name('enroll-course');

        //Course Content Module
        Route::get('/course/{courseId}/content', [ContentModuleController::class, 'index'])
            ->name('course.content');

        //Course Quiz Module/LEarning Portal
        Route::get('/course/{courseId}/quiz/{moduleId}', [LearningPortalController::class, 'index'])
            ->name('quiz-module');
        Route::get('/learning-portal', [LearningPortalController::class, 'eLearningPortal'])
            ->name('learning-portal.launch');

        // Task
        Route::prefix('tasks')->name('tasks.')->group(function () {
            Route::get('/{course?}', [TaskController::class, 'index'])->name('index');
            Route::get('/{course}/{assignment}', [TaskController::class, 'show'])->name('show');
            Route::get('/{course}/{assignment}/submit', [TaskController::class, 'submit'])->name('submit');
            Route::post('/{course}/{assignment}/submit', [TaskController::class, 'store'])->name('store');
        });

        // Quiz
        Route::prefix('quizzes')->name('quizzes.')->group(function () {
            Route::get('/', [QuizController::class, 'index'])->name('index');
            Route::get('/course/{course}', [QuizController::class, 'index'])->name('course');
            Route::get('/attempts/{attempt}', [QuizController::class, 'result'])->name('result');
            Route::post('/attempts/{attempt}/answer', [QuizController::class, 'answer'])->name('answer');
            Route::get('/{quiz}/attempt', [QuizController::class, 'attempt'])->name('attempt'); 
        });

        // Document
        Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::post('/documents', [DocumentController::class, 'store'])->name('student-document');
        Route::get('/documents/{document}/file', [DocumentController::class, 'file'])->name('documents.file');
        Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    });

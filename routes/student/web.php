<?php

use App\Http\Controllers\Student\AssignmentController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentDocumentController;
use Illuminate\Support\Facades\Route;

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'active.user'])
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/billing', [StudentDashboardController::class, 'studentPayment'])->name('student-payment');

        Route::get('/profile', [ProfileController::class, 'userProfile'])->name('profile');
        Route::get('/profile/edit', [ProfileController::class, 'userProfileEdit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'userProfileUpdate'])->name('profile.update');
        Route::get('/my-profile', [ProfileController::class, 'studentProfile'])->name('studentProfile');
        Route::put('/my-profile', [ProfileController::class, 'updateStudentProfile'])->name('updateStudentProfile.update');

        Route::get('/certificate', [StudentDocumentController::class, 'studentCertificate'])->name('certificate');
        Route::get('/student-document', [StudentDocumentController::class, 'studentDocument'])->name('student-document');
        Route::post('/student-document', [StudentDocumentController::class, 'storeStudentDocument'])->name('student-document');
        Route::delete('/student-document/{document}', [StudentDocumentController::class, 'destroyStudentDocument'])->name('student-document.destroy');
        Route::get('/documents/{document}', [StudentDocumentController::class, 'show'])->name('documents.show');

        // Assignments
        Route::get('/courses/{course}/tasks', [AssignmentController::class, 'index'])->name('tasks.index');
        Route::get('/courses/{course}/tasks/{assignment}', [AssignmentController::class, 'show'])->name('tasks.show');
        Route::get('/courses/{course}/tasks/{assignment}/submit', [AssignmentController::class, 'submit'])->name('tasks.submit');
        Route::post('/courses/{course}/tasks/{assignment}/submit', [AssignmentController::class, 'store'])->name('tasks.store');

        // Keep the dynamic page route last so it cannot shadow application routes.
        Route::get('/{slug}', [StudentController::class, 'privatePage'])->name('pages.show');
    });

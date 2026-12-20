<?php

use App\Http\Controllers\Student\AssignmentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\HelpController;
use App\Http\Controllers\Student\LearningPortalController;
use App\Http\Controllers\Student\LessonController;
use App\Http\Controllers\Student\LessonQuizController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\QuizAttemptController;
use App\Http\Controllers\Student\QuizController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentDocumentController;
use App\SEO\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/signup', function () {
    return view('backend.pages.auth.signup');
})->name('signup');
Route::get('/generate-sitemap', [SitemapController::class, 'generate']);



Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'active.user'])
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'userProfile'])->name('profile');
        Route::get('/profile/edit', [ProfileController::class, 'userProfileEdit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'userProfileUpdate'])->name('profile.update');
        Route::get('/my-profile', [ProfileController::class, 'studentProfile'])->name('studentProfile');
        Route::put('/my-profile', [ProfileController::class, 'updateStudentProfile'])->name('updateStudentProfile.update');
        Route::get('rows/{row}/download', [StudentController::class, 'download'])->name('rows.download');
        Route::post('rows/{row}/submit', [StudentController::class, 'assignmentSubmit'])->name('rows.submit');

        Route::get('/certificate', [StudentDocumentController::class, 'studentCertificate'])->name('certificate');

        Route::get('/courses', [CourseController::class, 'index'])->name('courses');
        Route::get('/courses/{course}', [CourseController::class, 'show'])->name('course-details');
        Route::get('/courses/{course}/content-modules', [CourseController::class, 'ContentModules'])->name('content-modules');
        Route::get('/courses/{course}/content-modules/{module}', [CourseController::class, 'ContentModule'])->name('content-module');

        Route::get('/learning-meterial/{document}/view', [CourseController::class, 'viewlearningDocument'])->name('learning-document.view');

        Route::get('/courses/{course}/quiz-modules/{module}', [CourseController::class, 'CourseQuizModule'])->name('course-quiz-module');

        Route::get('/courses/{course}/quiz-modules/{module}/learning-portal', [LearningPortalController::class, 'launchLearningPortal'])->name('launch-portal');

        Route::get('/e-learning-portal/lessons/{slug?}', [LessonController::class, 'index'])->name('lessons.index');

        Route::get('/e-learning-portal/lessons/content/{slug}', [LessonController::class, 'content'])->name('lessons.content');

        Route::post('/e-learning-portal/lessons/{slug}/complete', [LessonController::class, 'complete'])->name('lessons.complete');

        Route::get('/student-document', [StudentDocumentController::class, 'studentDocument'])->name('student-document');
        Route::post('/student-document', [StudentDocumentController::class, 'storeStudentDocument'])->name('student-document');
        Route::delete('/student-document/{document}', [StudentDocumentController::class, 'destroyStudentDocument'])->name('student-document.destroy');

        Route::get('/documents/{document}', [StudentDocumentController::class, 'show'])->name('documents.show');
        Route::get('/billing', [StudentDashboardController::class, 'studentPayment'])->name('student-payment');

        // Quiz List & Details
        Route::get('quizzes', [QuizController::class, 'index'])->name('quizzes.index');
        Route::get('quizzes/{quiz:slug}', [QuizController::class, 'show'])->name('quizzes.show');

        // Quiz Attempt Flow
        Route::post('quizzes/{quiz:slug}/start', [QuizAttemptController::class, 'start'])->name('quizzes.start');

        // One-by-One Question Flow
        Route::get('attempts/{attempt}/question/{question}', [QuizAttemptController::class, 'question'])->name('attempts.question');

        Route::post('attempts/{attempt}/question/{question}/answer', [QuizAttemptController::class, 'answer'])->name('attempts.answer');

        Route::post('attempts/{attempt}/submit', [QuizAttemptController::class, 'submit'])->name('attempts.submit');

        // All-at-Once Flow
        Route::get('attempts/{attempt}/all-questions', [QuizAttemptController::class, 'allQuestions'])->name('attempts.all');
        Route::post('attempts/{attempt}/submit-all', [QuizAttemptController::class, 'submitAll'])->name('attempts.submit-all');

        // Results & History
        Route::get('attempts/{attempt}/result', [QuizAttemptController::class, 'result'])->name('attempts.result');
        Route::get('my-attempts', [QuizAttemptController::class, 'history'])->name('attempts.history');

        // Abandon attempt
        Route::post('attempts/{attempt}/abandon', [QuizAttemptController::class, 'abandon'])->name('attempts.abandon');

        // help route
        Route::get('/portal-guide-line', [HelpController::class, 'portalGuideLine'])->name('portal-guide-line');
        Route::get('/links', [HelpController::class, 'portalLink'])->name('links');
        Route::get('/technical-reports', [HelpController::class, 'portaReports'])->name('technical-reports');
        Route::post('/technical-reports', [HelpController::class, 'storeReport'])->name('technical-reports.store');
        Route::get('/lodge-formal-complaint', [HelpController::class, 'lodgeFormalComplaint'])->name('lodge-formal-complaint');
        Route::post('/lodge-formal-complaint', [HelpController::class, 'storeFormalComplaint'])->name('formal-complaint.store');
        Route::get('/contact-admin', [HelpController::class, 'contactAdmin'])->name('contact-admin');
        Route::post('/contact-admin', [HelpController::class, 'storeContactAdmin'])->name('contact-admin.store');

        Route::get('courses/{course}/modules/{module}/learning-portal/lesson/{lesson}', [LearningPortalController::class, 'show'])->name('lesson.resources');
        Route::post('courses/{course}/modules/{module}/learning-portal/lesson/{lesson}/complete', [LearningPortalController::class, 'complete'])->name('lesson.complete');

        Route::get('/lessons/{lesson}/quiz', [LessonQuizController::class, 'show'])->name('lessonQuiz.show');
        Route::post('/attempt/{attempt}/submit', [LessonQuizController::class, 'submit'])->name('quiz.submit');
        Route::get('/attempt/{attempt}/review', [LessonQuizController::class, 'review'])->name('quiz.review');
        Route::post('/quiz/attempt/{attempt}/retake', [LessonQuizController::class, 'retake'])->name('quiz.retake');

        Route::get('/course/view/{slug}', [CourseController::class, 'contentMetarialLinkView'])->name('rows.view');

        Route::get('/courses/{course}/tasks', [AssignmentController::class, 'index'])->name('tasks.index');

        Route::get('/courses/{course}/tasks/{assignment}', [AssignmentController::class, 'show'])->name('tasks.show');

        Route::get('/courses/{course}/tasks/{assignment}/submit', [AssignmentController::class, 'submit'])->name('tasks.submit');

        Route::post('/courses/{course}/tasks/{assignment}/submit', [AssignmentController::class, 'store'])->name('tasks.store');
        // Keep the dynamic page route last so it cannot shadow application routes.
        Route::get('/{slug}', [StudentController::class, 'privatePage'])->name('pages.show');
    });

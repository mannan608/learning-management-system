<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\Catelog\CourseCategoryController;
use App\Http\Controllers\Admin\Catelog\TrainingCenterController;
use App\Http\Controllers\Admin\Course\CourseController;
use App\Http\Controllers\Admin\Course\CourseModuleController;
use App\Http\Controllers\Admin\Course\CourseSlotController;
use App\Http\Controllers\Admin\Course\Modules\ContentModuleController;
use App\Http\Controllers\Admin\Course\Modules\ContentLessonResourceController;
use App\Http\Controllers\Admin\Course\Modules\QuizLessonPageController;
use App\Http\Controllers\Admin\Course\Modules\QuizModuleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\Quiz\QuestionController;
use App\Http\Controllers\Admin\Quiz\QuizController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Frontend\ContactController;
use App\SEO\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/admin/login', '/login')->name('admin.login.redirect');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout.redirect');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('{role}')
    ->name('role.')
    ->where(['role' => '[a-z0-9-]+'])
    ->middleware(['auth', 'active.user', 'role.prefix'])
    ->group(function () {

        Route::get('dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::resource('seo', SeoController::class)->middleware('permission:seo.manage');
        Route::resource('blogs', BlogController::class)->middleware('permission:blog.manage');
        Route::resource('events', EventController::class)->middleware('permission:event.manage');
        Route::resource('roles-permissions', RolePermissionController::class);
        Route::resource('users', UserController::class);
        Route::resource('trainers', TrainerController::class);
        Route::resource('students', StudentController::class);

        // Catalog
        Route::resource('training-centers', TrainingCenterController::class);
        Route::resource('course-categories', CourseCategoryController::class);

        // Courses & Slots
        Route::resource('courses', CourseController::class);
        Route::resource('course-slots', CourseSlotController::class);

        //Course Module (must be registered before the courses resource)

        Route::match(['GET', 'POST'], '/course-modules', [CourseModuleController::class, 'index'])->name('modules.index');

        // Course Documents
        Route::prefix('courses/{course}')->controller(CourseController::class)->group(function () {
            Route::get('documents', 'createDocument')->name('course.documents.index');
            Route::post('documents', 'storeDocument')->name('course-documents.store');
            Route::delete('documents/{document}', 'destroyDocument')->name('course-documents.delete');
        });

        // Content Modules
        Route::prefix('courses/{course}')
            ->name('courses.')
            ->controller(ContentModuleController::class)
            ->group(function () {
                Route::get('course-content', 'index')->name('contents.index');
                Route::get('course-content/create', 'create')->name('contents.create');
                Route::post('course-content', 'store')->name('contents.store');
                Route::get('course-content/{module}/lessons/create', 'createLessons')->name('contents.lessons.create');
                Route::post('course-content/{module}/lessons', 'storeLessons')->name('contents.lessons.store');
                Route::get('course-content/{module}/edit', 'edit')->name('contents.edit');
                Route::get('course-content/{module}/lessons/{lesson}/edit', 'edit')->name('contents.lessons.edit');
                Route::put('course-content/{module}', 'update')->name('contents.update');
                Route::put('course-content/{module}/lessons/{lesson}', 'update')->name('contents.lessons.update');
                Route::delete('course-content/{module}', 'destroy')->name('contents.destroy');
                Route::delete('course-content/{module}/lessons/{lesson}', 'destroyLesson')->name('contents.lessons.destroy');
            });


        // Quiz Modules
        Route::prefix('courses/{course}')
            ->name('courses.')
            ->controller(QuizModuleController::class)
            ->group(function () {
                Route::get('course-quiz', 'index')->name('quizzes.index');
                Route::get('course-quiz/create', 'create')->name('quizzes.create');
                Route::post('course-quiz', 'store')->name('quizzes.store');
                Route::get('course-quiz/{module}/lessons/create', 'createLessons')->name('quizzes.lessons.create');
                Route::post('course-quiz/{module}/lessons', 'storeLessons')->name('quizzes.lessons.store');
                Route::get('course-quiz/{module}/edit', 'edit')->name('quizzes.edit');
                Route::get('course-quiz/{module}/lessons/{lesson}/edit', 'edit')->name('quizzes.lessons.edit');
                Route::put('course-quiz/{module}', 'update')->name('quizzes.update');
                Route::put('course-quiz/{module}/lessons/{lesson}', 'update')->name('quizzes.lessons.update');
                Route::delete('course-quiz/{module}', 'destroy')->name('quizzes.destroy');
                Route::delete('course-quiz/{module}/lessons/{lesson}', 'destroyLesson')->name('quizzes.lessons.destroy');

                // HTML page editor
                Route::get('course-quiz/{module}/lessons/{lesson}/page', [QuizLessonPageController::class, 'edit'])
                    ->name('lessons.page.edit');

                Route::put('course-quiz/{module}/lessons/{lesson}/page', [QuizLessonPageController::class, 'update'])
                    ->name('lessons.page.update');
            });

        Route::prefix('courses/{course}/modules/{module}/lessons/{lesson}/resources')
            ->name('resources.')
            ->controller(ContentLessonResourceController::class)
            ->group(function () {

                // Display resource list
                Route::get('/', 'index')->name('index');

                // Create resource builder
                Route::get('/create', 'create')->name('create');

                // Save multiple resources
                Route::post('/', 'store')->name('store');

                // Edit resources
                Route::get('/{resource}/edit', 'edit')->name('edit');

                // Update resources
                Route::put('/{resource}', 'update')->name('update');

                // Delete individual resource
                Route::delete('/{resource}', 'destroy')->name('destroy');
            });


        // Quiz Management
        Route::prefix('quizzes')
            ->name('quizzes.')
            ->controller(QuizController::class)
            ->group(function () {

                // Quiz CRUD
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{quiz}', 'show')->name('show');
                Route::get('/{quiz}/edit', 'edit')->name('edit');
                Route::put('/{quiz}', 'update')->name('update');
                Route::delete('/{quiz}', 'destroy')->name('destroy');

                // Quiz Status Management
                Route::post('/{quiz}/publish', 'publish')->name('publish');
                Route::post('/{quiz}/archive', 'archive')->name('archive');
            });


        // Question Management (Nested under Quiz)
        Route::prefix('quizzes/{quiz}/questions')
            ->name('quizzes.questions.')
            ->controller(QuestionController::class)
            ->group(function () {

                // Display questions
                Route::get('/', 'index')->name('index');
                // Create question
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                // Edit question
                Route::get('/{question}/edit', 'edit')->name('edit');
                // Update question
                Route::put('/{question}', 'update')->name('update');
                // Delete question
                Route::delete('/{question}', 'destroy')->name('destroy');
            });

        //Task Management
        Route::resource('tasks', TaskController::class);
        Route::put('tasks/{task}/submissions/{submission}/grade', [TaskController::class, 'grade'])->name('tasks.submissions.grade');

        Route::resource('pages', PageController::class);
        Route::resource('contacts', ContactController::class);
        Route::resource('subscribers', SubscriberController::class);

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        // Student documents
        Route::get('students/{student}/documents', [StudentController::class, 'createDocument'])->name('documents.create');
        Route::post('students/{student}/documents', [StudentController::class, 'storeDocument'])->name('documents.store');
        Route::get('students/{student}/documents/{document}/download', [StudentController::class, 'downloadDocument'])->name('documents.download');
        Route::delete('students/{student}/documents/{document}', [StudentController::class, 'destroyDocument'])->name('documents.destroy');

        // Student assignments & grading
        Route::get('students/{student}/assignments', [StudentController::class, 'assignments'])->name('students.assignments');
        Route::get('students/{student}/assignments/{submission}', [StudentController::class, 'showAssignment'])->name('students.assignments.show');
        Route::put('students/{student}/assignments/{submission}/grade', [StudentController::class, 'grade'])->name('assignments.submissions.grade');
    });

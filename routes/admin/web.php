<?php

use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\Course\CourseController;
use App\Http\Controllers\Admin\Catelog\CourseCategoryController;
use App\Http\Controllers\Admin\CourseResources\CourseContentController;
use App\Http\Controllers\Admin\CourseResources\CourseLessonController;
use App\Http\Controllers\Admin\CourseResources\CourseLessonResourceController;
use App\Http\Controllers\Admin\CourseResources\CoursePermissionController;
use App\Http\Controllers\Admin\CourseResources\CourseModuleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\HelpFormController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\Quiz\QuestionController;
use App\Http\Controllers\Admin\Quiz\QuizController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\Catelog\TrainingCenterController;
use App\Http\Controllers\Admin\Course\CourseSlotController;
use App\Http\Controllers\Admin\Course\Modules\ContentModuleController;
use App\Http\Controllers\Admin\Course\Modules\QuizModuleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LMS\CourseEnrollmentController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\EligibilityController;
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

        Route::resource('seo', SeoController::class)
            ->middleware('permission:seo.manage');

        Route::resource('blogs', BlogController::class)
            ->middleware('permission:blog.manage');

        Route::resource('events', EventController::class)
            ->middleware('permission:event.manage');

        Route::resource('roles-permissions', RolePermissionController::class);

        Route::resource('users', UserController::class);
        Route::resource('students', StudentController::class);

        //catelog
        Route::resource('training-centers', TrainingCenterController::class);
        Route::resource('course-categories', CourseCategoryController::class);

        // course
        Route::resource('courses', CourseController::class);

        //course slot/schedule
        Route::resource('course-slots', CourseSlotController::class);

        // Course Documents
        Route::prefix('courses/{course}')->controller(CourseController::class)->group(function () {
            Route::get('documents', 'createDocument')->name('course.documents.index');
            Route::post('documents', 'storeDocument')->name('course-documents.store');
            Route::delete('documents', 'destroyDocument')->name('course-documents.delete');
        });

        // course content module
        Route::prefix('courses/{course}')
            ->name('courses.')
            ->controller(ContentModuleController::class)
            ->group(function () {
                Route::get('course-content', 'index')->name('contents.index');                
                Route::get('course-content/create', 'create')->name('contents.create');
                Route::post('course-content', 'store')->name('contents.store');
            });

        // course quiz module
        Route::prefix('courses/{course}')
            ->name('courses.')
            ->controller(QuizModuleController::class)
            ->group(function () {
                Route::get('course-quiz', 'index')->name('quizzes.index');
                Route::get('course-quiz/create', 'create')->name('quizzes.create');
                Route::post('course-quiz', 'store')->name('quizzes.store');
            });

        Route::prefix('courses/{course}')
            ->name('courses.')
            ->controller(CoursePermissionController::class)
            ->group(function () {
                Route::get('permissions', 'index')->name('permissions.index');
                Route::get('permissions/create', 'create')->name('permissions.create');
                Route::post('permissions', 'store')->name('permissions.store');
            });


        //      Route::get('course-permissions/{course?}', [CoursePermissionController::class, 'index'])
        //     ->name('course-permissions.index');
        // Route::get('course-permissions/{course}/create', [CoursePermissionController::class, 'create'])
        //     ->name('course-permissions.create');
        // Route::post('course-permissions/{course}', [CoursePermissionController::class, 'store'])
        //     ->name('course-permissions.store');
        // Route::get('course-permissions/{course}/{permission_role}/edit', [CoursePermissionController::class, 'edit'])
        //     ->name('course-permissions.edit');
        // Route::put('course-permissions/{course}/{permission_role}', [CoursePermissionController::class, 'update'])
        //     ->name('course-permissions.update');
        // Route::delete('course-permissions/{course}/{permission_role}', [CoursePermissionController::class, 'destroy'])
        //     ->name('course-permissions.destroy');


        // Route::get('courses/{course}/modules/{module}/lessons/{lesson}/resources', [CourseLessonResourceController::class, 'index'])->name('resources.index');
        // Route::get('courses/{course}/modules/{module}/lessons/{lesson}/resources/create', [CourseLessonResourceController::class, 'create'])->name('resources.create');
        // Route::post('courses/{course}/modules/{module}/lessons/{lesson}/resources', [CourseLessonResourceController::class, 'store'])->name('resources.store');
        // Route::get('courses/{course}/modules/{module}/lessons/{lesson}/resources/{resource}/edit', [CourseLessonResourceController::class, 'edit'])->name('resources.edit');
        // Route::put('courses/{course}/modules/{module}/lessons/{lesson}/resources/{resource}', [CourseLessonResourceController::class, 'updateSingle'])->name('resources.update');
        // Route::delete('courses/{course}/modules/{module}/lessons/{lesson}/resources/{resource}', [CourseLessonResourceController::class, 'destroy'])->name('resources.destroy');

        Route::resource('/pages', PageController::class);
        // correction list

        Route::get('/courses/{course}/slots',    [StudentController::class, 'courseSlots'])->name('courses.slots');

        Route::resource('contacts', ContactController::class);

        Route::resource('eligibility', EligibilityController::class);


        Route::get('enrolments', [\App\Http\Controllers\EnrolmentController::class, 'index'])
            ->name('enrolments.index');

        Route::delete('enrolments/{enrolment}', [\App\Http\Controllers\EnrolmentController::class, 'destroy'])
            ->name('enrolments.destroy');

        Route::resource('subscribers', SubscriberController::class);
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');



        Route::get('course-permissions/{course?}', [CoursePermissionController::class, 'index'])
            ->name('course-permissions.index');
        Route::get('course-permissions/{course}/create', [CoursePermissionController::class, 'create'])
            ->name('course-permissions.create');
        Route::post('course-permissions/{course}', [CoursePermissionController::class, 'store'])
            ->name('course-permissions.store');
        Route::get('course-permissions/{course}/{permission_role}/edit', [CoursePermissionController::class, 'edit'])
            ->name('course-permissions.edit');
        Route::put('course-permissions/{course}/{permission_role}', [CoursePermissionController::class, 'update'])
            ->name('course-permissions.update');
        Route::delete('course-permissions/{course}/{permission_role}', [CoursePermissionController::class, 'destroy'])
            ->name('course-permissions.destroy');



        Route::resource('course-slots', CourseSlotController::class);

        Route::resource('enrollments', CourseEnrollmentController::class);




        // Route::resource('courses.modules', CourseModuleController::class)->names('modules');

        // Route::resource('courses.modules.lessons', CourseLessonController::class)->names('lessons');



        // Route::resource('quizzes', QuizController::class);
        // Route::post('quizzes/{quiz}/publish', [QuizController::class, 'publish'])->name('quizzes.publish');
        // Route::post('quizzes/{quiz}/archive', [QuizController::class, 'archive'])->name('quizzes.archive');







        // Route::get('quizzes/{quiz}/questions', [QuestionController::class, 'index'])->name('quizzes.questions.index');
        // Route::get('quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('quizzes.questions.create');
        // Route::post('quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('quizzes.questions.store');
        // Route::get('quizzes/{quiz}/questions/{question}/edit', [QuestionController::class, 'edit'])->name('quizzes.questions.edit');
        // Route::put('quizzes/{quiz}/questions/{question}', [QuestionController::class, 'update'])->name('quizzes.questions.update');
        // Route::delete('quizzes/{quiz}/questions/{question}', [QuestionController::class, 'destroy'])->name('quizzes.questions.destroy');

        // Reorder Questions
        // Route::post('quizzes/{quiz}/questions/reorder', [QuestionController::class, 'reorder'])->name('quizzes.questions.reorder');


        // Help Forms Management (Reports, Formal Complaints, Contact Admin Messages)
        Route::prefix('help')->name('help.')->group(function () {
            // Reports
            Route::get('reports', [HelpFormController::class, 'reportsIndex'])->name('reports.index');
            Route::get('reports/{report}', [HelpFormController::class, 'reportsShow'])->name('reports.show');
            Route::get('reports/{report}/edit', [HelpFormController::class, 'reportsEdit'])->name('reports.edit');
            Route::put('reports/{report}', [HelpFormController::class, 'reportsUpdate'])->name('reports.update');
            Route::delete('reports/{report}', [HelpFormController::class, 'reportsDestroy'])->name('reports.destroy');

            // Formal Complaints
            Route::get('complaints', [HelpFormController::class, 'complaintsIndex'])->name('complaints.index');
            Route::get('complaints/{complaint}', [HelpFormController::class, 'complaintsShow'])->name('complaints.show');
            Route::get('complaints/{complaint}/edit', [HelpFormController::class, 'complaintsEdit'])->name('complaints.edit');
            Route::put('complaints/{complaint}', [HelpFormController::class, 'complaintsUpdate'])->name('complaints.update');
            Route::delete('complaints/{complaint}', [HelpFormController::class, 'complaintsDestroy'])->name('complaints.destroy');

            // Contact Admin Messages
            Route::get('contacts', [HelpFormController::class, 'contactsIndex'])->name('contacts.index');
            Route::get('contacts/{message}', [HelpFormController::class, 'contactsShow'])->name('contacts.show');
            Route::get('contacts/{message}/edit', [HelpFormController::class, 'contactsEdit'])->name('contacts.edit');
            Route::put('contacts/{message}', [HelpFormController::class, 'contactsUpdate'])->name('contacts.update');
            Route::delete('contacts/{message}', [HelpFormController::class, 'contactsDestroy'])->name('contacts.destroy');
        });

        Route::get('students/{student}/documents', [StudentController::class, 'createDocument'])->name('documents.create');
        Route::post('students/{student}/documents', [StudentController::class, 'storeDocument'])->name('documents.store');
        Route::get('students/{student}/documents/{document}/download', [StudentController::class, 'downloadDocument'])->name('documents.download');
        Route::delete('students/{student}/documents/{document}', [StudentController::class, 'destroyDocument'])->name('documents.destroy');


        // assignment route
        Route::get('assignments', [AssignmentController::class, 'index'])->name('assignments.index');

        Route::get('assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');

        Route::post('assignments', [AssignmentController::class, 'store'])->name('assignments.store');

        Route::get('assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');

        Route::get('assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');

        Route::put('assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');

        Route::delete('assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
        // Route::resource('assignments', AssignmentController::class);

        Route::get('students/{student}/assignments', [StudentController::class, 'assignments'])->name('students.assignments');
        Route::get('students/{student}/assignments/{submission}', [StudentController::class, 'showAssignment'])->name('students.assignments.show');

        Route::put('students/{student}/assignments/{submission}/grade', [StudentController::class, 'grade'])->name('assignments.submissions.grade');
    });

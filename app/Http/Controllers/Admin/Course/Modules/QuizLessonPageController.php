<?php

namespace App\Http\Controllers\Admin\Course\Modules;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Models\Course\CourseQuizLessonPage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuizLessonPageController extends Controller
{
    private function validateLesson(Course $course, CourseModule $module, CourseModuleLesson $lesson): void
    {
        abort_unless(
            (int) $module->course_id === (int) $course->id
            && $module->type === CourseModule::TYPE_QUIZ
            && (int) $lesson->module_id === (int) $module->id,
            404
        );
    }

    public function edit(string $role, Course $course, CourseModule $module, CourseModuleLesson $lesson)
    {
        $this->validateLesson($course, $module, $lesson);

        $page = $lesson->quizPage;

        return view('backend.pages.course-module.quiz-module.lesson-pages.page-editor', compact(
            'course',
            'module',
            'lesson',
            'page',
        ));
    }

    public function update(
        Request $request,
        string $role,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ) {
        $this->validateLesson($course, $module, $lesson);

        $validated = $request->validate([
            'content' => ['nullable', 'string'],
            'status' => ['required', Rule::in([
                CourseQuizLessonPage::STATUS_DRAFT,
                CourseQuizLessonPage::STATUS_PUBLISHED,
            ])],
        ]);

        CourseQuizLessonPage::updateOrCreate(
            ['lesson_id' => $lesson->id],
            [
                'content' => $validated['content'] ?? '',
                'status' => $validated['status'],
            ]
        );

        return back()->with('success', 'Lesson page saved successfully.');
    }
}

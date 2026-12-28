<?php

namespace App\Http\Controllers\Admin\Quiz;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quiz\StoreQuizRequest;
use App\Http\Requests\Quiz\UpdateQuizRequest;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Models\Quiz\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $quizzes = Quiz::query()
            ->visibleTo($request->user())
            ->with('creator')
            ->withCount(['questions', 'attempts'])
            ->latest()
            ->paginate(12);

        return view('backend.pages.quizzes.index', compact('quizzes'));
    }

    public function create(string $role): View
    {
        return view('backend.pages.quizzes.create', $this->formData());
    }

    public function store(StoreQuizRequest $request, string $role): RedirectResponse
    {
        $validated = $request->validated();
        $hierarchy = $this->resolveHierarchy($validated);

        $quiz = Quiz::create([
            'course_id' => $hierarchy['course_id'],
            'course_module_id' => $hierarchy['course_module_id'],
            'lesson_id' => $hierarchy['lesson_id'],
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'passing_score' => $validated['passing_score'],
            'max_attempts' => $validated['max_attempts'] ?? null,
            'time_limit_minutes' => $validated['time_limit_minutes'] ?? null,
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'show_correct_answers' => $request->boolean('show_correct_answers'),
            'show_explanation' => $request->boolean('show_explanation'),
            'status' => Quiz::STATUS_DRAFT,
        ]);

        return redirect()
            ->to(role_route('role.quizzes.questions.index', ['quiz' => $quiz]))
            ->with('success', 'Quiz created. Now add its questions.');
    }

    public function show(string $role, Quiz $quiz): RedirectResponse
    {
        return redirect()->route('role.quizzes.edit', ['role' => $role, 'quiz' => $quiz]);
    }

    public function edit(string $role, Quiz $quiz): View
    {
        return view('backend.pages.quizzes.edit', $this->formData([
            'quiz' => $quiz,
            'selectedCourseId' => old('course_id', $quiz->course_id),
            'selectedModuleId' => old('course_module_id', $quiz->course_module_id),
            'selectedLessonId' => old('lesson_id', $quiz->lesson_id),
        ]));
    }

    public function update(UpdateQuizRequest $request, string $role, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validated();
        $hierarchy = $this->resolveHierarchy($validated, $quiz);

        $quiz->fill([
            'course_id' => $hierarchy['course_id'],
            'course_module_id' => $hierarchy['course_module_id'],
            'lesson_id' => $hierarchy['lesson_id'],
            'title' => $validated['title'] ?? $quiz->title,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $quiz->description,
            'passing_score' => $validated['passing_score'] ?? $quiz->passing_score,
            'max_attempts' => array_key_exists('max_attempts', $validated) ? $validated['max_attempts'] : $quiz->max_attempts,
            'time_limit_minutes' => array_key_exists('time_limit_minutes', $validated) ? $validated['time_limit_minutes'] : $quiz->time_limit_minutes,
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'show_correct_answers' => $request->boolean('show_correct_answers'),
            'show_explanation' => $request->boolean('show_explanation'),
        ]);

        if (isset($validated['status'])) {
            $quiz->status = $validated['status'];
            $quiz->published_at = $validated['status'] === Quiz::STATUS_PUBLISHED
                ? ($quiz->published_at ?? now())
                : null;
        }

        $quiz->save();

        return redirect()
            ->to(role_route('role.quizzes.index'))
            ->with('success', 'Quiz updated successfully.');
    }

    public function destroy(string $role, Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()
            ->to(role_route('role.quizzes.index'))
            ->with('success', 'Quiz moved to trash.');
    }

    public function publish(string $role, Quiz $quiz): RedirectResponse
    {
        if ($quiz->questions()->doesntExist()) {
            return back()->with('error', 'Add at least one question before publishing.');
        }

        $quiz->update([
            'status' => Quiz::STATUS_PUBLISHED,
            'published_at' => $quiz->published_at ?? now(),
        ]);

        return back()->with('success', 'Quiz published successfully.');
    }

    public function archive(string $role, Quiz $quiz): RedirectResponse
    {
        $quiz->update([
            'status' => Quiz::STATUS_ARCHIVED,
            'published_at' => null,
        ]);

        return back()->with('success', 'Quiz archived successfully.');
    }

    /**
     * Data shared by the create/edit forms.
     */
    private function formData(array $data = []): array
    {
        return array_merge([
            'courses' => Course::with(['modules.lessons'])->orderBy('name')->get(),
            'quiz' => null,
            'selectedCourseId' => old('course_id'),
            'selectedModuleId' => old('course_module_id'),
            'selectedLessonId' => old('lesson_id'),
        ], $data);
    }

    /**
     * Normalise the course / module / lesson selection so the stored
     * hierarchy is always internally consistent.
     */
    private function resolveHierarchy(array $validated, ?Quiz $quiz = null): array
    {
        $lessonId = $validated['lesson_id'] ?? $quiz?->lesson_id;
        $moduleId = $validated['course_module_id'] ?? $quiz?->course_module_id;
        $courseId = $validated['course_id'] ?? $quiz?->course_id;

        if ($lessonId) {
            $lesson = CourseModuleLesson::with('module')->find($lessonId);

            if ($lesson) {
                $moduleId = $lesson->module_id;
                $courseId = $lesson->module?->course_id ?? $courseId;
            }
        } elseif ($moduleId) {
            $module = CourseModule::find($moduleId);
            $courseId = $module?->course_id ?? $courseId;
        }

        return [
            'course_id' => $courseId,
            'course_module_id' => $moduleId,
            'lesson_id' => $lessonId,
        ];
    }
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz\Quiz;
use App\Models\Quiz\QuizAttempt;
use App\Models\Quiz\QuizAttemptAnswer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(?int $course = null): View
    {
        $user = Auth::user();
        $courseIds = $user->student?->courses()->pluck('courses.id') ?? collect();

        $quizzes = Quiz::query()
            ->published()
            ->whereIn('course_id', $courseIds)
            ->when($course, fn ($query) => $query->where('course_id', $course))
            ->withCount('questions')
            ->with(['course:id,name', 'attempts' => fn ($query) => $query
                ->where('user_id', $user->id)
                ->latest('attempt_number')])
            ->orderBy('title')
            ->get();

        return view('student.quizzes.index', compact('quizzes'));
    }

    public function attempt(Quiz $quiz, Request $request): View
    {
        $this->ensureStudentCanAccess($quiz);

        $attempt = $quiz->attempts()
            ->where('user_id', Auth::id())
            ->where('status', QuizAttempt::STATUS_IN_PROGRESS)
            ->first();

        if (! $attempt) {
            $completedAttempts = $quiz->attempts()
                ->where('user_id', Auth::id())
                ->where('status', QuizAttempt::STATUS_COMPLETED)
                ->count();

            abort_if($quiz->max_attempts && $completedAttempts >= $quiz->max_attempts, 403, 'No attempts remaining.');

            $attempt = $quiz->attempts()->create([
                'user_id' => Auth::id(),
                'attempt_number' => $quiz->attempts()->where('user_id', Auth::id())->count() + 1,
                'status' => QuizAttempt::STATUS_IN_PROGRESS,
                'started_at' => now(),
                'total_points' => $quiz->questions()->sum('points'),
            ]);
        }

        $questions = $quiz->questions()->with('options')->get();
        abort_if($questions->isEmpty(), 404, 'This quiz has no questions yet.');
        $answeredIds = $attempt->answers()->pluck('question_id')->all();
        $questions->each(fn ($item) => $item->answered = in_array($item->id, $answeredIds));

        $currentIndex = min(max((int) $request->query('question', 0), 0), $questions->count() - 1);
        $question = $questions[$currentIndex];
        $previousAnswer = $attempt->answers()->where('question_id', $question->id)->first();
        $attempt->remaining_seconds = $quiz->time_limit_minutes
            ? max(0, ($quiz->time_limit_minutes * 60) - max(0, now()->getTimestamp() - $attempt->started_at->getTimestamp()))
            : null;

        return view('student.quizzes.quiz-attempt', compact('quiz', 'attempt', 'questions', 'question', 'currentIndex', 'previousAnswer'));
    }

    public function answer(Request $request, QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === Auth::id() && $attempt->status === QuizAttempt::STATUS_IN_PROGRESS, 404);
        $this->ensureStudentCanAccess($attempt->quiz);

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'options' => ['nullable', 'array'],
            'options.*' => ['integer'],
            'question_index' => ['required', 'integer', 'min:0'],
        ]);
        $question = $attempt->quiz->questions()->with('options')->findOrFail($data['question_id']);
        $selected = collect($data['options'] ?? [])->map(fn ($id) => (int) $id)->unique()->sort()->values();
        abort_if($selected->diff($question->options->pluck('id'))->isNotEmpty(), 422);

        $correct = $question->options->where('is_correct', true)->pluck('id')->sort()->values();
        $isCorrect = $selected->all() === $correct->all();
        QuizAttemptAnswer::updateOrCreate(
            ['quiz_attempt_id' => $attempt->id, 'question_id' => $question->id],
            ['selected_options' => $selected->all(), 'is_correct' => $isCorrect, 'points_earned' => $isCorrect ? $question->points : 0]
        );

        $nextIndex = $data['question_index'] + 1;
        $questionCount = $attempt->quiz->questions()->count();
        if ($nextIndex >= $questionCount) {
            app(\App\Services\QuizScoringService::class)->finalizeAttempt($attempt);
            return redirect()->route('student.quizzes.result', $attempt);
        }

        return redirect()->route('student.quizzes.attempt', ['quiz' => $attempt->quiz, 'question' => $nextIndex]);
    }

    public function result(QuizAttempt $attempt): View
    {
        abort_unless($attempt->user_id === Auth::id(), 404);
        $this->ensureStudentCanAccess($attempt->quiz);

        return view('student.quizzes.result', compact('attempt'));
    }

    private function ensureStudentCanAccess(Quiz $quiz): void
    {
        $courseIds = Auth::user()->student?->courses()->pluck('courses.id') ?? collect();
        abort_unless($quiz->isPublished() && $courseIds->contains($quiz->course_id), 404);
    }
}

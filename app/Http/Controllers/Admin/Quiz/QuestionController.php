<?php

namespace App\Http\Controllers\Admin\Quiz;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quiz\StoreQuestionRequest;
use App\Http\Requests\Quiz\UpdateQuestionRequest;
use App\Models\Quiz\Quiz;
use App\Models\Quiz\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(string $role, Quiz $quiz): View
    {
        $quiz->load(['questions.options']);

        return view('backend.pages.quizzes.questions.index', compact('quiz'));
    }

    public function create(string $role, Quiz $quiz): View
    {
        return view('backend.pages.quizzes.questions.create', compact('quiz'));
    }

    public function store(StoreQuestionRequest $request, string $role, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($quiz, $validated): void {
            $question = $quiz->questions()->create([
                'question_text' => $validated['question_text'],
                'type' => $validated['type'],
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
                'order' => ($quiz->questions()->max('order') ?? 0) + 1,
            ]);

            $this->syncOptions($question, $validated['options']);
        });

        return redirect()
            ->to(role_route('role.quizzes.questions.index', ['quiz' => $quiz]))
            ->with('success', 'Question added successfully.');
    }

    public function edit(string $role, Quiz $quiz, QuizQuestion $question): View
    {
        $this->ensureBelongsToQuiz($quiz, $question);

        $question->load('options');

        return view('backend.pages.quizzes.questions.edit', compact('quiz', 'question'));
    }

    public function update(UpdateQuestionRequest $request, string $role, Quiz $quiz, QuizQuestion $question): RedirectResponse
    {
        $this->ensureBelongsToQuiz($quiz, $question);

        $validated = $request->validated();

        DB::transaction(function () use ($question, $validated): void {
            $question->update([
                'question_text' => $validated['question_text'],
                'type' => $validated['type'],
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
            ]);

            // Options are lightweight and fully replaced on every save.
            $question->options()->delete();
            $this->syncOptions($question, $validated['options']);
        });

        return redirect()
            ->to(role_route('role.quizzes.questions.index', ['quiz' => $quiz]))
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(string $role, Quiz $quiz, QuizQuestion $question): RedirectResponse
    {
        $this->ensureBelongsToQuiz($quiz, $question);

        DB::transaction(function () use ($quiz, $question): void {
            $question->delete();

            $quiz->questions()->ordered()->get()->each(
                fn (QuizQuestion $item, int $index) => $item->update(['order' => $index + 1])
            );
        });

        return redirect()
            ->to(role_route('role.quizzes.questions.index', ['quiz' => $quiz]))
            ->with('success', 'Question deleted.');
    }

    /**
     * Persist the submitted answer options in their display order.
     */
    private function syncOptions(QuizQuestion $question, array $options): void
    {
        foreach (array_values($options) as $index => $option) {
            $question->options()->create([
                'option_text' => $option['text'],
                'is_correct' => filter_var($option['is_correct'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'order' => $index + 1,
            ]);
        }
    }

    /**
     * Guard against editing a question through a different quiz's route.
     */
    private function ensureBelongsToQuiz(Quiz $quiz, QuizQuestion $question): void
    {
        abort_unless((int) $question->quiz_id === (int) $quiz->id, 404);
    }
}

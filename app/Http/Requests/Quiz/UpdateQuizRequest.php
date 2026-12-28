<?php

namespace App\Http\Requests\Quiz;

use App\Models\Quiz\Quiz;
use Illuminate\Validation\Rule;

class UpdateQuizRequest extends StoreQuizRequest
{
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],

            'course_id' => ['sometimes', 'nullable', 'integer', 'exists:courses,id'],
            'course_module_id' => ['sometimes', 'nullable', 'integer', 'exists:course_modules,id'],
            'lesson_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:course_module_lessons,id',
                Rule::unique('quizzes', 'lesson_id')
                    ->ignore($this->route('quiz'))
                    ->whereNull('deleted_at'),
            ],

            'description' => ['sometimes', 'nullable', 'string'],
            'passing_score' => ['sometimes', 'required', 'numeric', 'between:0,100'],
            'max_attempts' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:1000'],
            'time_limit_minutes' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:300'],

            'status' => ['sometimes', 'required', Rule::in([
                Quiz::STATUS_DRAFT,
                Quiz::STATUS_PUBLISHED,
                Quiz::STATUS_ARCHIVED,
            ])],

            'shuffle_questions' => ['sometimes', 'boolean'],
            'show_correct_answers' => ['sometimes', 'boolean'],
            'show_explanation' => ['sometimes', 'boolean'],
        ];
    }
}

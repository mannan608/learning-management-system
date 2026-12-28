<?php

namespace App\Http\Requests\Quiz;

use App\Models\Quiz\Quiz;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('course.edit');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],

            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'course_module_id' => ['nullable', 'integer', 'exists:course_modules,id'],
            'lesson_id' => [
                'nullable',
                'integer',
                'exists:course_module_lessons,id',
                Rule::unique('quizzes', 'lesson_id')
                    ->ignore($this->route('quiz'))
                    ->whereNull('deleted_at'),
            ],

            'description' => ['nullable', 'string'],
            'passing_score' => ['required', 'numeric', 'between:0,100'],
            'max_attempts' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:1', 'max:300'],

            'status' => ['sometimes', 'required', Rule::in([
                Quiz::STATUS_DRAFT,
                Quiz::STATUS_PUBLISHED,
                Quiz::STATUS_ARCHIVED,
            ])],

            'shuffle_questions' => ['boolean'],
            'show_correct_answers' => ['boolean'],
            'show_explanation' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The quiz title is required.',
            'passing_score.required' => 'A passing score is required.',
            'passing_score.between' => 'The passing score must be between 0 and 100.',
            'lesson_id.unique' => 'This lesson already has a quiz attached to it.',
        ];
    }
}

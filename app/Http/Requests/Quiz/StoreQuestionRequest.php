<?php

namespace App\Http\Requests\Quiz;

use App\Models\Quiz\QuizQuestion;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('course.edit');
    }

    public function rules(): array
    {
        return [
            'question_text' => ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::in([
                QuizQuestion::TYPE_SINGLE,
                QuizQuestion::TYPE_MULTIPLE,
                QuizQuestion::TYPE_TRUE_FALSE,
            ])],
            'explanation' => ['nullable', 'string', 'max:5000'],
            'points' => ['required', 'integer', 'min:1', 'max:1000'],

            'options' => ['required', 'array', 'min:2'],
            'options.*.text' => ['required', 'string', 'max:1000'],
            'options.*.is_correct' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'options.required' => 'At least two answer options are required.',
            'options.min' => 'At least two answer options are required.',
            'options.*.text.required' => 'Each answer option must have text.',
            'points.min' => 'Points must be at least 1.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $type = $this->input('type');
            $options = collect($this->input('options', []));

            $correctCount = $options
                ->filter(fn ($option) => filter_var($option['is_correct'] ?? false, FILTER_VALIDATE_BOOLEAN))
                ->count();

            if ($type === QuizQuestion::TYPE_TRUE_FALSE && $options->count() !== 2) {
                $validator->errors()->add('options', 'True/False questions must have exactly two options.');

                return;
            }

            if ($correctCount === 0) {
                $validator->errors()->add('options', 'At least one option must be marked as correct.');

                return;
            }

            if ($type === QuizQuestion::TYPE_SINGLE && $correctCount > 1) {
                $validator->errors()->add('options', 'Single choice questions can only have one correct answer.');
            }
        });
    }
}

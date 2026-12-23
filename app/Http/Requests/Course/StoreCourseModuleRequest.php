<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('modules.create') || $this->user()?->can('course.edit') ? true : false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'in:active,inactive'],
            'lessons' => ['nullable', 'array'],
            'lessons.*.id' => ['nullable', 'integer', 'exists:course_module_lessons,id'],
            'lessons.*.title' => ['required', 'string', 'max:255'],
            'lessons.*.order' => ['nullable', 'integer', 'min:0'],
            'lessons.*.status' => ['nullable', 'boolean'],
        ];
    }
}

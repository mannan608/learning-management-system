<?php

namespace App\Http\Requests\Course;

class UpdateCourseModuleRequest extends StoreCourseModuleRequest
{
    public function authorize(): bool
    {
        return (bool) ($this->user()?->can('module.manage') || $this->user()?->can('course.edit'));
    }
}

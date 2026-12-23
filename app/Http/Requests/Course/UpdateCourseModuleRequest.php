<?php

namespace App\Http\Requests\Course;

class UpdateCourseModuleRequest extends StoreCourseModuleRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('modules.edit') || $this->user()?->can('course.edit') ? true : false;
    }
}

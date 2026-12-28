<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseQuizLessonPage extends Model
{
    protected $table = 'course_quiz_lesson_pages';

    protected $fillable = [
        'lesson_id',
        'content',
        'status',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(CourseModuleLesson::class, 'lesson_id');
    }
}

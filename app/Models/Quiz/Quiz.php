<?php

namespace App\Models\Quiz;

use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quiz extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quizzes';

    protected $fillable = [
        'course_id',
        'course_module_id',
        'lesson_id',
        'user_id',
        'title',
        'slug',
        'description',
        'passing_score',
        'max_attempts',
        'time_limit_minutes',
        'status',
        'published_at',
    ];

    protected $casts = [
        'passing_score' => 'decimal:2',
        'max_attempts' => 'integer',
        'time_limit_minutes' => 'integer',
        'published_at' => 'datetime',
    ];

    /**
     * Get the associated course.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the associated course module.
     */
    public function courseModule(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class);
    }

    /**
     * Get the associated lesson.
     */
    // public function lesson(): BelongsTo
    // {
    //     return $this->belongsTo(CourseModuleLesson::class, 'lesson_id');
    // }

    /**
     * Get the user who created the quiz.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get quiz questions.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('sort_order');
    }

    /**
     * Get quiz attempts.
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Check if quiz is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if quiz is draft.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if quiz is archived.
     */
    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }
}

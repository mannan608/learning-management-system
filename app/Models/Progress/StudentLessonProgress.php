<?php

namespace App\Models\Progress;

use App\Models\Course\CourseModuleLesson;
use App\Models\Enrollment\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentLessonProgress extends Model
{
    use HasFactory;

    protected $table = 'student_lesson_progress';

    protected $fillable = [
        'user_id',
        'student_id',
        'lesson_id',
        'enrollment_id',
        'is_completed',
        'completion_percentage',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completion_percentage' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the associated user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the associated student.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(CourseModuleLesson::class, 'lesson_id');
    }

    /**
     * Get the associated enrollment.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Check if lesson is completed.
     */
    public function isCompleted(): bool
    {
        return $this->is_completed;
    }

    /**
     * Update lesson progress.
     */
    public function updateProgress(int $percentage): void
    {
        $percentage = max(0, min(100, $percentage));

        if (is_null($this->started_at)) {
            $this->started_at = now();
        }

        $this->completion_percentage = $percentage;
        $this->is_completed = $percentage >= 100;
        $this->completed_at = $this->is_completed ? now() : null;

        $this->save();
    }

    /**
     * Mark lesson as completed.
     */
    public function markAsCompleted(): void
    {
        $this->updateProgress(100);
    }
}

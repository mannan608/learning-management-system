<?php

namespace App\Models\Progress;

use App\Models\Course\CourseModule;
use App\Models\Enrollment\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentModuleProgress extends Model
{
    use HasFactory;

    protected $table = 'student_module_progress';

    protected $fillable = [
        'user_id',
        'student_id',
        'course_module_id',
        'enrollment_id',
        'status',
        'progress_percentage',
        'completed_at',
    ];

    protected $casts = [
        'progress_percentage' => 'decimal:2',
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

    /**
     * Get the associated course module.
     */
    public function courseModule(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class);
    }

    /**
     * Get the associated enrollment.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Check if module is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if module is in progress.
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if module has not started.
     */
    public function isNotStarted(): bool
    {
        return $this->status === 'not_started';
    }

    /**
     * Update module progress.
     */
    public function updateProgress(float $percentage): void
    {
        $percentage = max(0, min(100, $percentage));

        $this->progress_percentage = $percentage;

        if ($percentage >= 100) {
            $this->status = 'completed';
            $this->completed_at = now();
        } elseif ($percentage > 0) {
            $this->status = 'in_progress';
            $this->completed_at = null;
        } else {
            $this->status = 'not_started';
            $this->completed_at = null;
        }

        $this->save();
    }
}

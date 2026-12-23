<?php

namespace App\Models\Assignment;

use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'assignments';

    protected $fillable = [
        'course_id',
        'course_slot_id',
        'created_by',
        'title',
        'description',
        'instructions',
        'total_marks',
        'passing_marks',
        'due_date',
        'attachment',
        'assignment_type',
        'status',
    ];

    protected $casts = [
        'total_marks' => 'decimal:2',
        'passing_marks' => 'decimal:2',
        'due_date' => 'datetime',
    ];

    /**
     * Get the associated course.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the associated course slot.
     */
    public function courseSlot(): BelongsTo
    {
        return $this->belongsTo(CourseSlot::class);
    }

    /**
     * Get the user who created the assignment.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all assignment submissions.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function assignmentStudents(): HasMany
    {
        return $this->hasMany(AssignmentStudent::class);
    }

    /**
     * Check if assignment is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if assignment is draft.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if assignment is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Check if assignment is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->isPast();
    }

    /**
     * Check if assignment is for all students.
     */
    public function isForAllStudents(): bool
    {
        return $this->assignment_type === 'all_students';
    }

    /**
     * Check if assignment is individual.
     */
    public function isIndividual(): bool
    {
        return $this->assignment_type === 'individual';
    }
}

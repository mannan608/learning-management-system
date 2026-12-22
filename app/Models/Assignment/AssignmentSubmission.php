<?php

namespace App\Models\Assignment;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'course_section_row_id',
        'attempt_number',
        'file',
        'comment',
        'submitted_at',
        'status',
        'marks',
        'feedback',
        'passed',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'attempt_number' => 'integer',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'marks' => 'decimal:2',
        'passed' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // public function courseSectionRow(): BelongsTo
    // {
    //     return $this->belongsTo(CourseSectionRow::class);
    // }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    public function isUnderReview(): bool
    {
        return $this->status === 'under_review';
    }

    public function isGraded(): bool
    {
        return $this->status === 'graded';
    }

    public function requiresResubmission(): bool
    {
        return $this->status === 'resubmission_required';
    }
}

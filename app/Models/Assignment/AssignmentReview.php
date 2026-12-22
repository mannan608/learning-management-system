<?php

namespace App\Models\Assignment;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentReview extends Model
{
    protected $fillable = [
        'assignment_submission_id',
        'reviewer_id',
        'marks',
        'feedback',
        'decision',
        'reviewed_at',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function assignmentSubmission(): BelongsTo
    {
        return $this->belongsTo(AssignmentSubmission::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Decision Helpers
    |--------------------------------------------------------------------------
    */

    public function isPassed(): bool
    {
        return $this->decision === 'passed';
    }

    public function isFailed(): bool
    {
        return $this->decision === 'failed';
    }

    public function requiresResubmission(): bool
    {
        return $this->decision === 'resubmission_required';
    }
}

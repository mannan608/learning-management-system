<?php

namespace App\Models\Enrollment;

use App\Models\Course\CoursePermissionRole;
use App\Models\Course\CourseSlot;
use App\Models\Invoice\Receipt;
use App\Models\Payment\Payment;
use App\Models\Student;
use App\Models\TrainingCenter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'enrollments';

    protected $fillable = [
        'enrollment_batch_id',
        'student_id',
        'course_slot_id',
        'course_permission_role_id',
        'approved_by',
        'seats',
        'unit_price',
        'line_total',
        'reference',
        'status',
        'enrolled_at',
    ];

    protected $casts = [
        'seats' => 'integer',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'enrolled_at' => 'datetime',
    ];

    /**
     * Get the enrollment batch.
     */
    public function enrollmentBatch(): BelongsTo
    {
        return $this->belongsTo(EnrollmentBatch::class);
    }

    /**
     * Get the enrolled student (students.id).
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Get the course slot.
     */
    public function courseSlot(): BelongsTo
    {
        return $this->belongsTo(CourseSlot::class);
    }

     public function traningCenter(): BelongsTo
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    public function slot(): BelongsTo
    {
        return $this->courseSlot();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class);
    }

    /**
     * Get the assigned permission role.
     */
    public function coursePermissionRole(): BelongsTo
    {
        return $this->belongsTo(CoursePermissionRole::class);
    }

    /**
     * Get the user who approved this enrollment.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if enrollment is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if enrollment is confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    /**
     * Check if enrollment is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if enrollment is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if enrollment is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}

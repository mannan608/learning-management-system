<?php

namespace App\Models\Payment;

use App\Models\Enrollment\Enrollment;
use App\Models\Enrollment\EnrollmentBatch;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'enrollment_batch_id',
        'enrollment_id',
        'student_id',
        'transaction_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'gateway',
        'gateway_reference',
        'paid_at',
        'refunded_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    /**
     * Get the enrollment batch.
     */
    public function enrollmentBatch(): BelongsTo
    {
        return $this->belongsTo(EnrollmentBatch::class);
    }

    /**
     * Get the enrollment.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Get the student associated with this payment.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Check if payment is successful.
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Check if payment is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment has failed.
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if payment has been refunded.
     */
    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }
}

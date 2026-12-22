<?php

namespace App\Models\Certificate;

use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'course_id',
        'course_slot_id',
        'certificate_template_id',
        'certificate_number',
        'completion_date',
        'issued_at',
        'file_path',
        'download_count',
        'max_downloads',
        'status',
    ];

    protected $casts = [
        'completion_date' => 'date',
        'issued_at' => 'datetime',
        'download_count' => 'integer',
        'max_downloads' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function courseSlot(): BelongsTo
    {
        return $this->belongsTo(CourseSlot::class);
    }

    public function certificateTemplate(): BelongsTo
    {
        return $this->belongsTo(CertificateTemplate::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isIssued(): bool
    {
        return $this->status === 'issued';
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    public function canDownload(): bool
    {
        return $this->isIssued()
            && $this->download_count < $this->max_downloads;
    }

    public function hasReachedDownloadLimit(): bool
    {
        return $this->download_count >= $this->max_downloads;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeIssued($query)
    {
        return $query->where('status', 'issued');
    }

    public function scopeRevoked($query)
    {
        return $query->where('status', 'revoked');
    }

    /*
    |--------------------------------------------------------------------------
    | Download Management
    |--------------------------------------------------------------------------
    */

    public function incrementDownloadCount(): void
    {
        if (! $this->canDownload()) {
            return;
        }

        $this->increment('download_count');
    }
}

<?php

namespace App\Models;

use App\Models\Course\CourseSlot;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlotTeacher extends Model
{
    use HasFactory;

    protected $table = 'slot_teachers';

    protected $fillable = [
        'course_slot_id',
        'user_id',
    ];

    /**
     * Get the course slot associated with this teacher.
     */
    public function courseSlot(): BelongsTo
    {
        return $this->belongsTo(CourseSlot::class);
    }

    /**
     * Get the teacher (user) associated with this slot.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->teacher();
    }
}

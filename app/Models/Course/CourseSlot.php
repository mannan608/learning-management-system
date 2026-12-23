<?php

namespace App\Models\Course;



use App\Models\Enrollment\Enrollment;
use App\Models\SlotTeacher;
use App\Models\TrainingCenter;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseSlot extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'course_id',

        'training_center_id',

        'title',

        'training_date',

        'start_time',

        'end_time',

        'capacity',

        'available_seats',

        'price',

        'booking_open_at',

        'booking_close_at',

        'status',

        'notes',

        'created_by',
    ];

    protected $casts = [

        'training_date' => 'date',

        'booking_open_at' => 'datetime',

        'booking_close_at' => 'datetime',

        'price' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function slotTeachers(): HasMany
    {
        return $this->hasMany(SlotTeacher::class, 'course_slot_id');
    }

    public function teachers()
    {
        return $this->belongsToMany(User::class, 'slot_teachers', 'course_slot_id', 'user_id')->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
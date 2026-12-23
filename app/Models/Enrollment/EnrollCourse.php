<?php

namespace App\Models\Enrollment;

use App\Models\Course\Course;
use App\Models\Student;
use Illuminate\Database\Eloquent\Relations\Pivot;

class EnrollCourse extends Pivot
{
    protected $table = 'enroll_course';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'student_id',
        'course_id',
    ];

    /**
     * Get the student.
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Get the course.
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}

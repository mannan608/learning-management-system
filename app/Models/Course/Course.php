<?php

namespace App\Models\Course;

use App\Models\CourseCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'course_category_id',
        'name',
        'code',
        'cricos',
        'slug',
        'description',
        'price',
        'duration',
        'includes_cpr',
        'thumbnail',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
       'includes_cpr' => 'array',
        'price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $course) {
            if (empty($course->uuid)) {
                $course->uuid = (string) Str::uuid();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(
            CourseCategory::class,
            'course_category_id'
        );
    }

public function scopeVisibleTo($query, $user)
{
    if ($user->hasAnyRole(['admin', 'super_admin'])) {
        return $query;
    }

    return $query->where('created_by', $user->id);
}

}

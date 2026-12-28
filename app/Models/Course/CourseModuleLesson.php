<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CourseModuleLesson extends Model
{
    use SoftDeletes;

    protected $table = 'course_module_lessons';

    protected $fillable = [
        'module_id',
        'title',
        'slug',
        'order',
        'status',
    ];

    protected $attributes = [
        'order' => 0,
        'status' => 'active',
    ];

    protected $casts = [
        'module_id' => 'integer',
        'order' => 'integer',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'module_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function contentResources(): HasMany
    {
        return $this->hasMany(
            CourseContentLessonResource::class,
            'lesson_id'
        )->orderBy('order');
    }
    public function quizPage(): HasOne
    {
        return $this->hasOne(CourseQuizLessonPage::class, 'lesson_id');
    }
}

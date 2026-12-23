<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModule extends Model
{
    use SoftDeletes;

    protected $table = 'course_modules';

    protected $fillable = [
        'course_id',
        'type',
        'title',
        'slug',
        'description',
        'order',
        'status',
    ];

    protected $attributes = [
        'type' => 'content',
        'order' => 0,
        'status' => 'active',
    ];

    protected $casts = [
        'course_id' => 'integer',
        'order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Constants
    |--------------------------------------------------------------------------
    */

    const TYPE_CONTENT = 'content';
    const TYPE_QUIZ = 'quiz';

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(CourseModuleLesson::class, 'module_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    public function scopeContent($query)
    {
        return $query->where('type', self::TYPE_CONTENT);
    }

    public function scopeQuiz($query)
    {
        return $query->where('type', self::TYPE_QUIZ);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isContent(): bool
    {
        return $this->type === self::TYPE_CONTENT;
    }

    public function isQuiz(): bool
    {
        return $this->type === self::TYPE_QUIZ;
    }

    /*
    |--------------------------------------------------------------------------
    | Selectable Module Types
    |--------------------------------------------------------------------------
    */

    /**
     * Metadata for every selectable module type, keyed by the type value.
     * Add a new constant + entry here to support another module type.
     */
    public static function types(): array
    {
        return [
            self::TYPE_CONTENT => [
                'label' => 'Content Module',
                'icon' => 'lucide:book-open',
                'description' => 'Create learning modules with multiple lessons, reading content and video links.',
                'route' => 'role.courses.contents.index',
            ],
            self::TYPE_QUIZ => [
                'label' => 'Quiz Module',
                'icon' => 'lucide:clipboard-check',
                'description' => 'Create assessment modules with multiple quiz lessons, passing scores and attempt limits.',
                'route' => 'role.courses.quizzes.index',
            ],
        ];
    }
}

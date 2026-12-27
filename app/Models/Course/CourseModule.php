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
        'type' => self::TYPE_CONTENT,
        'order' => 0,
        'status' => self::STATUS_ACTIVE,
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

    public const TYPE_CONTENT = 'content';
    public const TYPE_QUIZ = 'quiz';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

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
        return $this->hasMany(CourseModuleLesson::class, 'module_id')
            ->orderBy('order');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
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
        return $query->orderBy('order');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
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

    public static function types(): array
    {
        return [
            self::TYPE_CONTENT => [
                'label' => 'Content Module',
                'icon' => 'lucide:book-open',
                'description' => 'Organize learning content and lessons.',
                'route' => 'role.courses.contents.index',
            ],

            self::TYPE_QUIZ => [
                'label' => 'Quiz Module',
                'icon' => 'lucide:clipboard-check',
                'description' => 'Organize quiz lessons and assessments.',
                'route' => 'role.courses.quizzes.index',
            ],
        ];
    }
}

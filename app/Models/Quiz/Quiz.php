<?php

namespace App\Models\Quiz;

use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Quiz extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quizzes';

    /*
    |--------------------------------------------------------------------------
    | Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    /*
    |--------------------------------------------------------------------------
    | Mass assignment & casting
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'course_id',
        'course_module_id',
        'lesson_id',
        'user_id',
        'title',
        'slug',
        'description',
        'passing_score',
        'max_attempts',
        'time_limit_minutes',
        'status',
        'shuffle_questions',
        'show_correct_answers',
        'show_explanation',
        'published_at',
    ];

    protected $casts = [
        'passing_score' => 'decimal:2',
        'max_attempts' => 'integer',
        'time_limit_minutes' => 'integer',
        'shuffle_questions' => 'boolean',
        'show_correct_answers' => 'boolean',
        'show_explanation' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
        'passing_score' => 70,
        'shuffle_questions' => false,
        'show_correct_answers' => true,
        'show_explanation' => true,
    ];

    protected static function booted(): void
    {
        static::creating(function (self $quiz): void {
            // The slug column is unique and non-nullable, so always derive one.
            $quiz->slug = static::generateSlug($quiz->slug ?: $quiz->title);
        });
    }

    /**
     * Build a unique, URL-friendly slug from the given source.
     */
    public static function generateSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'quiz';
        $slug = $base;
        $suffix = 2;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function courseModule(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(CourseModuleLesson::class, 'lesson_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ARCHIVED);
    }

    /**
     * Restrict quizzes to those the given user is allowed to manage.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole(['admin', 'super_admin'])) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isArchived(): bool
    {
        return $this->status === self::STATUS_ARCHIVED;
    }

    /**
     * Sum of the points available across all questions.
     */
    public function totalPoints(): int
    {
        $total = $this->relationLoaded('questions')
            ? $this->questions->sum('points')
            : $this->questions()->sum('points');

        return (int) $total;
    }
}

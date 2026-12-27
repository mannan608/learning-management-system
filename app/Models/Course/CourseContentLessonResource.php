<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseContentLessonResource extends Model
{
    use SoftDeletes;

    protected $table = 'course_content_lesson_resources';

    protected $fillable = [
        'lesson_id',
        'type',
        'title',
        'url',
        'content',
        'file_path',
        'original_file_name',
        'mime_type',
        'file_size',
        'options',
        'is_downloadable',
        'is_document_submission',
        'order',
        'status',
    ];

    protected $attributes = [
        'is_downloadable' => false,
        'is_document_submission' => false,
        'order' => 0,
        'status' => 'active',
    ];

    protected $casts = [
        'lesson_id' => 'integer',
        'file_size' => 'integer',
        'options' => 'array',
        'is_downloadable' => 'boolean',
        'is_document_submission' => 'boolean',
        'order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Resource Types
    |--------------------------------------------------------------------------
    */

    public const TYPE_TEXT = 'text';
    public const TYPE_LINK = 'link';
    public const TYPE_FILE = 'file';
    public const TYPE_CONTENT = 'content';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(
            CourseModuleLesson::class,
            'lesson_id'
        );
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isFile(): bool
    {
        return $this->type === self::TYPE_FILE;
    }

    public function isLink(): bool
    {
        return $this->type === self::TYPE_LINK;
    }

    public function isContent(): bool
    {
        return $this->type === self::TYPE_CONTENT;
    }

  

    public static function types(): array
    {
        return [
            self::TYPE_TEXT => 'Text',
            self::TYPE_LINK => 'Link',
            self::TYPE_FILE => 'File (PDF / DOC)',
            self::TYPE_CONTENT => 'Content',
        ];
    }
}

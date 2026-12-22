<?php

namespace App\Models\Course\Module;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use SoftDeletes;

    protected $table = 'course_module_lessons';

    protected $fillable = [
        'module_id',
        'title',
        'slug',
        'type',
        'content',
        'summary',
        'duration_minutes',
        'pass_mark',
        'status',
        'order',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}

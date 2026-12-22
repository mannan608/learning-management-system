<?php

namespace App\Models\Quiz;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $table = 'quiz_questions';

    protected $fillable = [
        'quiz_id',
        'question_text',
        'type',
        'points',
        'order',
    ];

    protected $casts = [
        'points' => 'integer',
        'order' => 'integer',
    ];

    /**
     * Get the associated quiz.
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get the question options.
     */
    public function options(): HasMany
    {
        return $this->hasMany(QuizOption::class)
            ->orderBy('order');
    }

    /**
     * Check if the question allows multiple answers.
     */
    public function isMultiple(): bool
    {
        return $this->type === 'multiple';
    }

    /**
     * Check if the question allows a single answer.
     */
    public function isSingle(): bool
    {
        return $this->type === 'single';
    }
}

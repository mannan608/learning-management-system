<?php

namespace App\Models\Course;

use App\Models\Assignment\Assignment;
use App\Models\Certificate\Certificate;
use App\Models\CourseCategory;
use App\Models\Course\CourseModule;
use App\Models\Course\CoursePermissionRole;
use App\Models\Course\CourseSlot;
use App\Models\Course\Document;
use App\Models\CourseTrainer;
use App\Models\Quiz\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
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
        'is_enrollment_open',
        'sale_price',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'includes_cpr' => 'array',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_enrollment_open' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(CourseSlot::class);
    }

    public function trainers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_trainers', 'course_id', 'user_id')->withTimestamps();
    }

    public function trainerPivots(): HasMany
    {
        return $this->hasMany(CourseTrainer::class);
    }

    public function permissionRoles(): HasMany
    {
        return $this->hasMany(CoursePermissionRole::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function scopeVisibleTo($query, $user)
    {
        if ($user->hasAnyRole(['admin', 'super_admin'])) {
            return $query;
        }

        return $query->where('created_by', $user->id);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('order');
    }

    public function contentModules(): HasMany
    {
        return $this->modules()
            ->where('type', CourseModule::TYPE_CONTENT);
    }

    public function quizModules(): HasMany
    {
        return $this->modules()
            ->where('type', CourseModule::TYPE_QUIZ);
    }
}

<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoursePermissionRole extends Model
{
    use HasFactory;

    protected $table = 'course_permission_roles';

    protected $fillable = [
        'course_id',
        'name',
        'slug',
        'description',
        'is_full_access',
    ];

    protected $casts = [
        'is_full_access' => 'boolean',
    ];

    /**
     * Get the course associated with this permission role.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(CoursePermissionRolePermission::class);
    }

    public function isFullAccess(): bool
    {
        return (bool) $this->is_full_access;
    }
}

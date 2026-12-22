<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CoursePermissionRolePermission extends Model
{
    use HasFactory;

    protected $table = 'course_permission_role_permissions';

    protected $fillable = [
        'course_permission_role_id',
        'permissionable_type',
        'permissionable_id',
    ];

    /**
     * Get the permission role.
     */
    public function coursePermissionRole(): BelongsTo
    {
        return $this->belongsTo(CoursePermissionRole::class);
    }

    /**
     * Get the permissionable model.
     */
    public function permissionable(): MorphTo
    {
        return $this->morphTo();
    }
}

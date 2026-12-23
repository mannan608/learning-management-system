<?php

namespace App\Services;

use App\Models\Assignment\Assignment;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Models\Course\CoursePermissionRole;
use App\Models\Enrollment\Enrollment;
use App\Models\Student;
use Illuminate\Support\Collection;

class CoursePermissionService
{
    public function getEnrollmentForCourse(Student $student, Course $course): ?Enrollment
    {
        return $student->enrollments()
            ->whereHas('courseSlot', fn ($query) => $query->where('course_id', $course->id))
            ->with('coursePermissionRole.permissions')
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->latest('created_at')
            ->first();
    }

    public function getRoleForStudentCourse(Student $student, Course $course): ?CoursePermissionRole
    {
        return $this->getEnrollmentForCourse($student, $course)?->coursePermissionRole;
    }

    public function canAccessCourse(Student $student, Course $course): bool
    {
        return $this->getRoleForStudentCourse($student, $course) instanceof CoursePermissionRole;
    }

    public function canAccessModule(Student $student, CourseModule $module): bool
    {
        $role = $this->getRoleForStudentCourse($student, $module->course);

        return $role && $this->canAccessModuleWithRole($role, $module);
    }

    public function canAccessLesson(Student $student, CourseModuleLesson $lesson): bool
    {
        $role = $this->getRoleForStudentCourse($student, $lesson->module->course);

        return $role && $this->canAccessLessonWithRole($role, $lesson);
    }

    public function canAccessAssignment(Student $student, Assignment $assignment): bool
    {
        $role = $this->getRoleForStudentCourse($student, $assignment->course);

        return $role && $this->canAccessAssignmentWithRole($role, $assignment);
    }

    public function canAccessModuleWithRole(CoursePermissionRole $role, CourseModule $module): bool
    {
        if ($role->isFullAccess()) {
            return true;
        }

        if (in_array($module->id, $this->permissionIdsFor($role, CourseModule::class), true)) {
            return true;
        }

        return $module->lessons()->pluck('id')
            ->intersect($this->permissionIdsFor($role, CourseModuleLesson::class))
            ->isNotEmpty();
    }

    public function canAccessLessonWithRole(CoursePermissionRole $role, CourseModuleLesson $lesson): bool
    {
        if ($role->isFullAccess()) {
            return true;
        }

        return in_array($lesson->id, $this->permissionIdsFor($role, CourseModuleLesson::class), true)
            || in_array($lesson->module_id, $this->permissionIdsFor($role, CourseModule::class), true);
    }

    public function canAccessAssignmentWithRole(CoursePermissionRole $role, Assignment $assignment): bool
    {
        if ($role->isFullAccess()) {
            return true;
        }

        return in_array($assignment->id, $this->permissionIdsFor($role, Assignment::class), true);
    }

    public function filterModulesForStudent(Course $course, Student $student): Collection
    {
        $role = $this->getRoleForStudentCourse($student, $course);

        if (! $role) {
            return collect();
        }

        $modules = $course->modules()->with('lessons')->orderBy('order')->get();

        if ($role->isFullAccess()) {
            return $modules;
        }

        $allowedModules = $this->permissionIdsFor($role, CourseModule::class);
        $allowedLessons = $this->permissionIdsFor($role, CourseModuleLesson::class);

        return $modules->map(function (CourseModule $module) use ($allowedModules, $allowedLessons) {
            if (in_array($module->id, $allowedModules, true)) {
                return $module;
            }

            $module->setRelation(
                'lessons',
                $module->lessons->filter(
                    fn (CourseModuleLesson $lesson) => in_array($lesson->id, $allowedLessons, true)
                )->values()
            );

            return $module;
        })->filter(fn (CourseModule $module) => $module->lessons->isNotEmpty())->values();
    }

    public function filterAssignmentsForStudent(Collection $assignments, Student $student): Collection
    {
        return $assignments->filter(
            fn (Assignment $assignment) => $this->canAccessAssignment($student, $assignment)
        )->values();
    }

    public function permissionIdsFor(CoursePermissionRole $role, string $modelClass): array
    {
        return $role->permissions()
            ->where('permissionable_type', $modelClass)
            ->pluck('permissionable_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}

<?php

namespace App\Services;

use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CourseModuleService
{
    public function save(Course $course, string $type, array $data, ?CourseModule $module = null): CourseModule
    {
        abort_unless(in_array($type, [CourseModule::TYPE_CONTENT, CourseModule::TYPE_QUIZ], true), 422);

        return DB::transaction(function () use ($course, $type, $data, $module): CourseModule {
            if ($module) {
                abort_unless($module->course_id === $course->id && $module->type === $type, 404);
            }

            $moduleData = [
                'course_id' => $course->id,
                'type' => $type,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? CourseModule::STATUS_ACTIVE,
            ];

            if (isset($data['order'])) {
                $moduleData['order'] = (int) $data['order'];
            } elseif (! $module) {
                $moduleData['order'] = (int) $course->modules()->where('type', $type)->max('order') + 1;
            }

            if (! $module) {
                $moduleData['slug'] = $this->uniqueSlug($course->id, $data['title']);
                $module = CourseModule::create($moduleData);
            } else {
                $module->update($moduleData);
            }

            if (array_key_exists('lessons', $data) && is_array($data['lessons'])) {
                $this->syncLessons($module, $type, $data['lessons']);
            }

            return $module->load('lessons');
        });
    }

    public function delete(CourseModule $module): bool
    {
        return $module->delete();
    }

    public function uniqueLessonSlugForModule(CourseModule $module, string $title): string
    {
        return $this->uniqueLessonSlug($module->id, $title);
    }

    private function syncLessons(CourseModule $module, string $type, array $lessons): void
    {
        $keepIds = [];

        foreach ($lessons as $index => $lessonData) {
            if (empty($lessonData['title'])) {
                continue;
            }

            $attributes = [
                'title' => $lessonData['title'],
                'status' => (array_key_exists('status', $lessonData) && ! $lessonData['status'])
                    ? 'inactive'
                    : 'active',
                'order' => (int) ($lessonData['order'] ?? $index),
            ];

            if (! empty($lessonData['id'])) {
                $lesson = $module->lessons()->whereKey($lessonData['id'])->first();
                if ($lesson) {
                    $lesson->update($attributes);
                    $keepIds[] = $lesson->id;
                    continue;
                }
            }

            $attributes['module_id'] = $module->id;
            $attributes['slug'] = $this->uniqueLessonSlug($module->id, $lessonData['title']);
            $keepIds[] = $module->lessons()->create($attributes)->id;
        }

        $module->lessons()->whereNotIn('id', $keepIds)->delete();
    }

    private function uniqueSlug(int $courseId, string $title): string
    {
        $base = Str::slug($title) ?: 'module';
        $slug = $base;
        $counter = 2;

        while (CourseModule::withTrashed()
            ->where('course_id', $courseId)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function uniqueLessonSlug(int $moduleId, string $title): string
    {
        $base = Str::slug($title) ?: 'lesson';
        $slug = $base;
        $counter = 2;

        while (CourseModuleLesson::withTrashed()
            ->where('module_id', $moduleId)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}

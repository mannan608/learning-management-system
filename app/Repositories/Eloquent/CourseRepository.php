<?php

namespace App\Repositories\Eloquent;

use App\Models\Course\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Traits\HandlesFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CourseRepository implements CourseRepositoryInterface
{
    use HandlesFiles;

    public function getAll()
    {
        return Course::select('id', 'name', 'status')->orderBy('name')->get();
    }

    public function paginate(int $perPage = 15)
    {
        return Course::latest()->paginate($perPage);
    }

    public function findById(int $id): Course
    {
        return Course::findOrFail($id);
    }

    public function create(array $data, Request $request): Course
    {
        return DB::transaction(function () use ($data, $request) {
            $data = $this->sanitizeCourseData($data);
            $data['slug'] = $this->generateUniqueSlug($data['name']);
            $data['created_by'] = auth()->id();
            $data['status'] = $data['status'] ?? 'active';
            $data['is_enrollment_open'] = array_key_exists('is_enrollment_open', $data)
                ? (bool) $data['is_enrollment_open']
                : true;

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), 'courses/thumbnails');
            }

            $includesCprEnabled = filter_var($data['includes_cpr'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $includes = $includesCprEnabled ? $this->normalizeIncludes($data['includes'] ?? []) : [];

            $data['includes_cpr'] = $includesCprEnabled ? $includes : null;
            unset($data['includes']);

            $course = Course::create($data);

            return $course->load(['category']);
        });
    }

    public function update(Course $course, array $data, Request $request): Course
    {
        return DB::transaction(function () use ($course, $data, $request) {
            $data = $this->sanitizeCourseData($data);

            if (isset($data['name']) && $course->name !== $data['name']) {
                $data['slug'] = $this->generateUniqueSlug($data['name'], $course->id);
            }

            if ($request->hasFile('thumbnail')) {
                if (!empty($course->thumbnail)) {
                    $this->deleteFile($course->thumbnail);
                }

                $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), 'courses/thumbnails');
            }

            $hasIncludesCprKey = array_key_exists('includes_cpr', $data);
            $includesCprEnabled = $hasIncludesCprKey ? filter_var($data['includes_cpr'], FILTER_VALIDATE_BOOLEAN) : !empty($course->includes_cpr);

            $includes = array_key_exists('includes', $data) ? ($includesCprEnabled ? $this->normalizeIncludes($data['includes'] ?? []) : []) : ($includesCprEnabled ? $this->normalizeIncludes($course->includes_cpr ?? []) : []);

            if ($hasIncludesCprKey || array_key_exists('includes', $data)) {
                $data['includes_cpr'] = $includesCprEnabled ? $includes : null;
            }

            unset($data['includes']);

            $updateData = [];
            foreach ($data as $key => $value) {
                if ($key === 'includes_cpr') {
                    if ($course->includes_cpr !== $value) {
                        $updateData[$key] = $value;
                    }
                    continue;
                }

                if ($course->{$key} !== $value) {
                    $updateData[$key] = $value;
                }
            }

            if (!empty($updateData)) {
                $updateData['updated_by'] = auth()->id();
                $course->update($updateData);
            }

            return $course->fresh(['category']);
        });
    }

    public function delete(Course $course): bool
    {
        if (!empty($course->thumbnail)) {
            $this->deleteFile($course->thumbnail);
        }

        return $course->delete();
    }

    private function sanitizeCourseData(array $data): array
    {
        $nullableEmptyFields = ['course_category_id', 'code', 'cricos', 'description', 'price', 'sale_price', 'duration'];

        foreach ($nullableEmptyFields as $field) {
            if (array_key_exists($field, $data) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if (array_key_exists('is_enrollment_open', $data)) {
            $data['is_enrollment_open'] = filter_var($data['is_enrollment_open'], FILTER_VALIDATE_BOOLEAN);
        }

        return $data;
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'course';
        $slug = $baseSlug;
        $counter = 2;

        while (Course::withTrashed()->where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function normalizeIncludes(array $includes): array
    {
        return collect($includes)
            ->map(function ($include) {
                if (is_array($include)) {
                    $include = $include['title'] ?? '';
                }

                return trim((string) $include);
            })
            ->filter(fn($include) => $include !== '')
            ->values()
            ->all();
    }
}
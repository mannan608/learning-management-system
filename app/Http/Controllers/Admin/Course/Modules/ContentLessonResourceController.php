<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Models\Course\CourseContentLessonResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ContentLessonResourceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Resource List
    |--------------------------------------------------------------------------
    */

    public function index(
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ) {
        $this->validateContext($course, $module, $lesson);

        $resources = $lesson->contentResources()
            ->ordered()
            ->get();

        return view('backend.pages.courses-module.content-module.resources.index',
            compact('course', 'module', 'lesson', 'resources')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create Resource
    |--------------------------------------------------------------------------
    */

    public function create(
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ) {
        $this->validateContext($course, $module, $lesson);

        return view('backend.pages.courses-module.content-module.resources.create',
            compact('course', 'module', 'lesson')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Multiple Resources
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ) {
        $this->validateContext($course, $module, $lesson);

        $validated = $this->validateResources($request);

        $uploadedFiles = [];

        try {

            DB::transaction(function () use (
                $validated,
                $lesson,
                &$uploadedFiles
            ) {

                foreach ($validated['resources'] as $index => $item) {

                    $data = $this->prepareResourceData(
                        $item,
                        $index,
                        $lesson,
                        $uploadedFiles
                    );

                    $lesson->contentResources()->create($data);
                }

            });

        } catch (Throwable $e) {

            // Remove files if database saving fails.
            foreach ($uploadedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to save lesson resources.');
        }

        return redirect()
            ->route('backend.pages.courses-module.content-module.resources.index', [
                'course' => $course,
                'module' => $module,
                'lesson' => $lesson,
            ])
            ->with('success', 'Lesson resources created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Resources
    |--------------------------------------------------------------------------
    */

    public function edit(
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ) {
        $this->validateContext($course, $module, $lesson);

        $resources = $lesson->contentResources()
            ->ordered()
            ->get();

        return view(
            'backend.pages.courses-module.content-module.resources.create',
            compact('course', 'module', 'lesson', 'resources')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Resources
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ) {
        $this->validateContext($course, $module, $lesson);

        $validated = $this->validateResources($request, true);

        $uploadedFiles = [];
        $oldFiles = [];

        try {

            DB::transaction(function () use (
                $validated,
                $lesson,
                &$uploadedFiles,
                &$oldFiles
            ) {

                foreach ($validated['resources'] as $index => $item) {

                    $resource = null;

                    if (!empty($item['id'])) {

                        $resource = $lesson->contentResources()
                            ->whereKey($item['id'])
                            ->first();

                        if (!$resource) {
                            throw ValidationException::withMessages([
                                "resources.$index.id" =>
                                    'Invalid resource selected.',
                            ]);
                        }
                    }

                    $data = $this->prepareResourceData(
                        $item,
                        $index,
                        $lesson,
                        $uploadedFiles,
                        $resource
                    );

                    // Keep the existing file if no replacement was uploaded.
                    if ($resource) {

                        $oldPath = $resource->file_path;

                        if (
                            $oldPath &&
                            (
                                !empty($item['file']) ||
                                $resource->type !== ($item['type'] ?? null)
                            )
                        ) {
                            $oldFiles[] = $oldPath;
                        }

                        $resource->update($data);

                    } else {

                        $lesson->contentResources()->create($data);
                    }
                }

            });

            // Delete replaced files only after successful database commit.
            foreach (array_unique($oldFiles) as $path) {
                Storage::disk('local')->delete($path);
            }

        } catch (Throwable $e) {

            foreach ($uploadedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            if ($e instanceof ValidationException) {
                throw $e;
            }

            return back()
                ->withInput()
                ->with('error', 'Unable to update lesson resources.');
        }

        return redirect()
            ->route('backend.pages.courses-module.content-module.resources.index', [
                'course' => $course,
                'module' => $module,
                'lesson' => $lesson,
            ])
            ->with('success', 'Lesson resources updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Individual Resource
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson,
        CourseContentLessonResource $resource
    ) {
        $this->validateContext($course, $module, $lesson);

        // Ensure the resource belongs to this lesson.
        abort_unless(
            $resource->lesson_id === $lesson->id,
            404
        );

        $filePath = $resource->file_path;

        DB::transaction(function () use ($resource) {
            $resource->delete();
        });

        if ($filePath) {
            Storage::disk('local')->delete($filePath);
        }

        return back()->with(
            'success',
            'Resource deleted successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Course / Module / Lesson
    |--------------------------------------------------------------------------
    */

    private function validateContext(
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ): void {

        abort_unless(
            (int) $module->course_id === (int) $course->id,
            404
        );

        abort_unless(
            (int) $lesson->module_id === (int) $module->id,
            404
        );

        // Content resources are only available for content modules.
        abort_unless(
            $module->type === CourseModule::TYPE_CONTENT,
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Resource Form
    |--------------------------------------------------------------------------
    */

    private function validateResources(
        Request $request,
        bool $isUpdate = false
    ): array {

        $resourceTypes = array_keys(
            CourseContentLessonResource::types()
        );

        $rules = [
            'resources' => ['required', 'array', 'min:1'],

            'resources.*.id' => [
                'nullable',
                'integer',
            ],

            'resources.*.type' => [
                'required',
                Rule::in($resourceTypes),
            ],

            'resources.*.title' => [
                'required',
                'string',
                'max:255',
            ],

            'resources.*.url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'resources.*.content' => [
                'nullable',
                'string',
            ],

            'resources.*.file' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:20480',
            ],

            'resources.*.is_downloadable' => [
                'nullable',
                'boolean',
            ],

            'resources.*.is_document_submission' => [
                'nullable',
                'boolean',
            ],

            
        ];

        $validator = Validator::make($request->all(), $rules);

        $validator->after(function ($validator) use (
            $request,
            $isUpdate
        ) {

            foreach ($request->input('resources', []) as $index => $item) {

                $type = $item['type'] ?? null;

                if ($type === 'link' && empty($item['url'])) {
                    $validator->errors()->add(
                        "resources.$index.url",
                        'Please provide a valid resource URL.'
                    );
                }

                if (
                    in_array($type, ['text', 'content', 'checkbox', 'radio']) &&
                    empty($item['content'])
                ) {
                    $validator->errors()->add(
                        "resources.$index.content",
                        'Please provide the resource content.'
                    );
                }

                if ($type === 'file') {

                    $hasNewFile = $request->hasFile(
                        "resources.$index.file"
                    );

                    $hasExistingFile = false;

                    if ($isUpdate && !empty($item['id'])) {

                        $existing = CourseContentLessonResource::query()
                            ->whereKey($item['id'])
                            ->first();

                        $hasExistingFile = $existing
                            && $existing->type === 'file'
                            && !empty($existing->file_path);
                    }

                    if (!$hasNewFile && !$hasExistingFile) {
                        $validator->errors()->add(
                            "resources.$index.file",
                            'Please upload a PDF, DOC or DOCX file.'
                        );
                    }
                }

            }
        });

        return $validator->validate();
    }

    /*
    |--------------------------------------------------------------------------
    | Prepare Resource Data
    |--------------------------------------------------------------------------
    */

    private function prepareResourceData(
        array $item,
        int $index,
        CourseModuleLesson $lesson,
        array &$uploadedFiles,
        ?CourseContentLessonResource $existing = null
    ): array {

        $type = $item['type'];

        $data = [
            'type' => $type,
            'title' => $item['title'],

            'url' => $type === 'link'
                ? ($item['url'] ?? null)
                : null,

            'content' => in_array(
                $type,
                ['text', 'content', 'checkbox', 'radio']
            )
                ? ($item['content'] ?? null)
                : null,

            'is_downloadable' => $type === 'file'
                ? (bool) ($item['is_downloadable'] ?? false)
                : false,

            'is_document_submission' => $type === 'file'
                ? (bool) ($item['is_document_submission'] ?? false)
                : false,

           

            'order' => $index + 1,
            'status' => CourseContentLessonResource::STATUS_ACTIVE,
        ];

        // Submission configuration is only saved for file resources.
        if (
            $type === 'file' &&
            $data['is_document_submission']
        ) {

            $extensions = array_filter(
                array_map(
                    'strtolower',
                    array_map(
                        'trim',
                        explode(',', $item['allowed_extensions'] ?? 'pdf,doc,docx')
                    )
                )
            );

           
        }

        // Upload or preserve file.
        if ($type === 'file') {

            $file = request()->file("resources.$index.file");

            if ($file) {

                $path = $file->store(
                    'course-content-resources',
                    'local'
                );

                if (!$path) {
                    throw new \RuntimeException(
                        'Unable to upload resource file.'
                    );
                }

                $uploadedFiles[] = $path;

                $data['file_path'] = $path;
                $data['original_file_name'] = $file->getClientOriginalName();
                $data['mime_type'] = $file->getMimeType();
                $data['file_size'] = $file->getSize();

            } elseif ($existing) {

                $data['file_path'] = $existing->file_path;
                $data['original_file_name'] = $existing->original_file_name;
                $data['mime_type'] = $existing->mime_type;
                $data['file_size'] = $existing->file_size;
            }

        } else {

            $data['file_path'] = null;
            $data['original_file_name'] = null;
            $data['mime_type'] = null;
            $data['file_size'] = null;
        }

        return $data;
    }
}

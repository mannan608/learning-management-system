<?php

namespace App\Http\Controllers\Admin\Course\Modules;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseContentLessonResource;
use App\Models\Course\CourseModule;
use App\Models\Course\CourseModuleLesson;
use App\Traits\HandlesFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ContentLessonResourceController extends Controller
{
    use HandlesFiles;

    private const FILE_DIRECTORY = 'course-content-resources';

    private const PRIVATE_DISK = 'local';

    /*
    |--------------------------------------------------------------------------
    | Resource List
    |--------------------------------------------------------------------------
    */

    public function index(
        string $role,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ): View {
        $this->validateContext($course, $module, $lesson);

        $resources = $lesson->contentResources()
            ->ordered()
            ->get();

        return view(
            'backend.pages.course-module.content-module.resources.index',
            compact('course', 'module', 'lesson', 'resources')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create Resource
    |--------------------------------------------------------------------------
    */

    public function create(
        string $role,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ): View {
        $this->validateContext($course, $module, $lesson);

        return view(
            'backend.pages.course-module.content-module.resources.create',
            compact('course', 'module', 'lesson')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Multiple Resources
    |--------------------------------------------------------------------------
    */

    public function store(
        string $role,
        Request $request,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ): RedirectResponse {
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
                        $uploadedFiles
                    );

                    $lesson->contentResources()->create($data);
                }

            });

        } catch (Throwable $e) {

            $this->deleteUploadedFiles($uploadedFiles);

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to save lesson resources.');
        }

        return redirect()
            ->to(role_route('role.resources.index', [
                'course' => $course,
                'module' => $module,
                'lesson' => $lesson,
            ]))
            ->with('success', 'Lesson resources created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Resources
    |--------------------------------------------------------------------------
    */

    public function edit(
        string $role,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ): View {
        $this->validateContext($course, $module, $lesson);

        $resources = $lesson->contentResources()
            ->ordered()
            ->get();

        return view(
            'backend.pages.course-module.content-module.resources.create',
            compact('course', 'module', 'lesson', 'resources')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Resources
    |--------------------------------------------------------------------------
    */

    public function update(
        string $role,
        Request $request,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson
    ): RedirectResponse {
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
                        $uploadedFiles,
                        $resource
                    );

                    if ($resource) {

                        // Track the previous file when it is replaced or removed.
                        if (
                            $resource->file_path &&
                            $resource->file_path !== ($data['file_path'] ?? null)
                        ) {
                            $oldFiles[] = $resource->file_path;
                        }

                        $resource->update($data);

                    } else {

                        $lesson->contentResources()->create($data);
                    }
                }

            });

            // Delete replaced files only after a successful commit.
            foreach (array_unique($oldFiles) as $path) {
                $this->deleteFile($path, self::PRIVATE_DISK);
            }

        } catch (Throwable $e) {

            $this->deleteUploadedFiles($uploadedFiles);

            report($e);

            if ($e instanceof ValidationException) {
                throw $e;
            }

            return back()
                ->withInput()
                ->with('error', 'Unable to update lesson resources.');
        }

        return redirect()
            ->to(role_route('role.resources.index', [
                'course' => $course,
                'module' => $module,
                'lesson' => $lesson,
            ]))
            ->with('success', 'Lesson resources updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Individual Resource
    |--------------------------------------------------------------------------
    */

    public function destroy(
        string $role,
        Course $course,
        CourseModule $module,
        CourseModuleLesson $lesson,
        CourseContentLessonResource $resource
    ): RedirectResponse {
        $this->validateContext($course, $module, $lesson);

        // Ensure the resource belongs to this lesson.
        abort_unless(
            (int) $resource->lesson_id === (int) $lesson->id,
            404
        );

        $filePath = $resource->file_path;

        $resource->delete();

        if ($filePath) {
            $this->deleteFile($filePath, self::PRIVATE_DISK);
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

                if (
                    $type === CourseContentLessonResource::TYPE_LINK &&
                    empty($item['url'])
                ) {
                    $validator->errors()->add(
                        "resources.$index.url",
                        'Please provide a valid resource URL.'
                    );
                }

                if (
                    $type === CourseContentLessonResource::TYPE_CONTENT &&
                    empty($item['content'])
                ) {
                    $validator->errors()->add(
                        "resources.$index.content",
                        'Please provide the resource content.'
                    );
                }

                if ($type === CourseContentLessonResource::TYPE_FILE) {

                    $hasNewFile = $request->hasFile(
                        "resources.$index.file"
                    );

                    $hasExistingFile = false;

                    if ($isUpdate && !empty($item['id'])) {

                        $existing = CourseContentLessonResource::query()
                            ->whereKey($item['id'])
                            ->first();

                        $hasExistingFile = $existing
                            && $existing->type === CourseContentLessonResource::TYPE_FILE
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
        array &$uploadedFiles,
        ?CourseContentLessonResource $existing = null
    ): array {
        $type = $item['type'];
        $isFile = $type === CourseContentLessonResource::TYPE_FILE;

        $data = [
            'type' => $type,
            'title' => $item['title'],

            'url' => $type === CourseContentLessonResource::TYPE_LINK
                ? ($item['url'] ?? null)
                : null,

            'content' => $type === CourseContentLessonResource::TYPE_CONTENT
                ? ($item['content'] ?? null)
                : null,

            // The download / submission flags only apply to file resources.
            'is_downloadable' => $isFile
                ? (bool) ($item['is_downloadable'] ?? false)
                : false,

            'is_document_submission' => $isFile
                ? (bool) ($item['is_document_submission'] ?? false)
                : false,

            'order' => $index + 1,
            'status' => CourseContentLessonResource::STATUS_ACTIVE,
        ];

        if ($isFile) {

            $file = $item['file'] ?? null;

            if ($file) {

                $path = $this->uploadPrivateFile(
                    $file,
                    self::FILE_DIRECTORY
                );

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

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function deleteUploadedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            $this->deleteFile($path, self::PRIVATE_DISK);
        }
    }
}

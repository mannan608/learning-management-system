<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseStoreRequest;
use App\Http\Requests\CourseUpdateRequest;
use App\Models\Course\Course;
use App\Models\CourseCategory;
use App\Models\Course\Document;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Traits\HandlesFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    use HandlesFiles;

    public function __construct(private readonly CourseRepositoryInterface $courses) {}

    public function index(Request $request): View
    {
        $request->user()->can('course.list') || abort(403);

        $courses = Course::query()->visibleTo($request->user())->latest()->paginate();

        return view('backend.pages.courses.index', [
            'courses' => $courses,
            'title' => 'Courses',
        ]);
    }

    public function create(Request $request): View
    {
        $request->user()->can('course.create') || abort(403);

        return view('backend.pages.courses.create', [
            'courses' => null,
            'title' => 'Create Course',
            'categories' => $this->getCategories(),
        ]);
    }

    public function store(CourseStoreRequest $request): RedirectResponse
    {
        $this->courses->create($request->validated(), $request);

        return redirect()
            ->route('role.courses.index', [
                'role' => $request->route('role'),
            ])
            ->with('success', 'Course created successfully.');
    }

    public function show(string $role, Request $request, Course $course): View
    {
        $request->user()->can('course.view') || abort(403);

        $course->load([
            'category',
            'contentModules.lessons',
            'quizModules.lessons',
            'documents',
            'slots',
            'permissionRoles',
        ]);

        return view('backend.pages.courses.show', [
            'course' => $course,
            'title' => 'Course Details',
            'categories' => $this->getCategories(),
        ]);
    }

    public function edit(Request $request, string $role, Course $course): View
    {
        $request->user()->can('course.edit') || abort(403);     

        return view('backend.pages.courses.edit', [
            'course' => $course,
            'title' => 'Edit Course',
            'categories' => $this->getCategories(),
        ]);
    }

    public function update(CourseUpdateRequest $request, string $role, Course $course): RedirectResponse
    {
        $this->courses->update($course, $request->validated(), $request);

        return redirect()
            ->route('role.courses.index', [
                'role' => $request->route('role'),
            ])
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Request $request, string $role, Course $course): RedirectResponse
    {
        $request->user()->can('course.delete') || abort(403);

        $this->courses->delete($course);

        return redirect()
            ->route('role.courses.index', [
                'role' => $role,
            ])
            ->with('success', 'Course deleted successfully.');
    }

    private function getCategories(): array
    {
        return CourseCategory::query()->orderBy('name')->pluck('name', 'id')->toArray();
    }

    public function createDocument(Request $request, string $role, Course $course): View
    {
        $request->user()->can('course.view') || abort(403);
        $course->load('documents');

        return view('backend.pages.course-module.documents.document', [
            'course' => $course,
            'documents' => $course->documents,
        ]);
    }

    public function storeDocument(Request $request, string $role, Course $course): RedirectResponse
    {
        $request->user()->can('course.edit') || abort(403);

        $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],            
        ]);

        $file = $request->file('document');

        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $size = $file->getSize();

        $path = $this->uploadFile($file, 'documents/courses/' . $course->id);

        $course->documents()->create([
        'name'          => $file->getClientOriginalName(),
        'file'          => $path,
        'extension'     => $file->getClientOriginalExtension(),
        'size'          => $file->getSize(),
        'document_type' => Document::COURSE_MATERIALS,
        'uploaded_by'   => $request->user()->id,
    ]);

        return back()->with('success', 'Course document uploaded successfully.');
    }

    public function destroyDocument(Request $request, string $role, Course $course, Document $document): RedirectResponse
    {
        $request->user()->can('course.edit') || abort(403);
        abort_unless($document->documentable_type === Course::class && (int) $document->documentable_id === (int) $course->id, 404);

        $this->deleteFile($document->file);
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }
}
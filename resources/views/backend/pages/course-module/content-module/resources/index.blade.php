@extends('backend.layouts.app')

@section('content')
    <div x-data="{
            showDeleteModal: false,
            targetName: '',
            targetUrl: '#',

            openDelete(url, name) {
                this.targetUrl = url;
                this.targetName = name;
                this.showDeleteModal = true;
            },

            closeDeleteModal() {
                this.showDeleteModal = false;
                this.targetUrl = '#';
                this.targetName = '';
            },

            submitDelete() {
                this.$refs.deleteForm.submit();
            },
        }"
        @keydown.escape.window="closeDeleteModal()">

        {{-- Shared delete form --}}
        <form x-ref="deleteForm" :action="targetUrl" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

        <!-- Top Page Header -->
        <div
            class="mb-5 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <a href="{{ role_route('role.courses.contents.index', ['course' => $course]) }}"
                        class="transition hover:text-brand-600">{{ $module->title }}</a>
                    <span>/</span>
                    <span>Lesson Resources</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    {{ $lesson->title }}
                </h1>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                    Manage links, documents and learning content for this lesson.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ role_route('role.courses.contents.index', ['course' => $course]) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    <span>Back</span>
                </a>

                <a href="{{ role_route('role.resources.create', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1968b2] px-3.5 py-2 text-sm font-medium text-white transition hover:bg-[#155b9d]">
                    <span>+ Add Resource</span>
                </a>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[99999]">
            <div class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px] transition-opacity" @click="closeDeleteModal()">
            </div>

            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div
                    class="w-full max-w-md overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div class="p-6">
                        <div class="flex items-start gap-3.5">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600 dark:bg-red-950/60 dark:text-red-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                                    Delete Resource
                                </h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                                    This will remove
                                    <span class="font-medium text-slate-900 dark:text-slate-200"
                                        x-text="targetName"></span>.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2.5">
                            <button type="button" @click="closeDeleteModal()"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                Cancel
                            </button>

                            <button type="button" @click="submitDelete()"
                                class="inline-flex items-center justify-center rounded-lg bg-[#eb1d26] px-3.5 py-2 text-sm font-medium text-white transition hover:opacity-90">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resource List -->
        <div class="space-y-4">
            @if ($resources->isEmpty())
                <div
                    class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">No lesson resources yet</h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                        Add a link, file or content resource to start building this lesson.
                    </p>
                </div>
            @endif

            @foreach ($resources as $resource)
                <div
                    class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div
                        class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span
                                class="inline-flex h-6 min-w-6 items-center justify-center rounded-md border border-slate-200 bg-white px-1.5 text-xs font-semibold tabular-nums text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                                {{ $loop->iteration }}
                            </span>

                            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">
                                {{ $resource->title }}
                            </h2>

                            <span
                                class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                                {{ \App\Models\Course\CourseContentLessonResource::types()[$resource->type] ?? $resource->type }}
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <a href="{{ role_route('role.resources.edit', ['course' => $course, 'module' => $module, 'lesson' => $lesson, 'resource' => $resource]) }}"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                <span>Edit</span>
                            </a>

                            <button type="button"
                                @click="openDelete('{{ role_route('role.resources.destroy', ['course' => $course, 'module' => $module, 'lesson' => $lesson, 'resource' => $resource]) }}', @js($resource->title))"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-[#eb1d26] transition hover:border-red-200 hover:bg-red-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:bg-red-950/40">
                                <span>Delete</span>
                            </button>
                        </div>
                    </div>

                    <div class="px-5 py-4">
                        @if ($resource->isLink())
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">External URL</p>
                            <a href="{{ $resource->url }}" target="_blank" rel="noopener"
                                class="mt-0.5 inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 hover:underline">
                                <iconify-icon icon="lucide:link"></iconify-icon>
                                {{ $resource->url }}
                            </a>
                        @elseif ($resource->isFile())
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">File</p>
                            <p class="mt-0.5 flex items-center gap-1.5 text-sm font-medium text-slate-800 dark:text-slate-200">
                                <iconify-icon icon="lucide:file-text"></iconify-icon>
                                {{ $resource->original_file_name ?? 'File' }}
                            </p>

                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium {{ $resource->is_downloadable ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                    <iconify-icon icon="lucide:download"></iconify-icon>
                                    Downloadable
                                </span>

                                <span
                                    class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium {{ $resource->is_document_submission ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                    <iconify-icon icon="lucide:upload"></iconify-icon>
                                    Submittable
                                </span>
                            </div>
                        @else
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Content</p>
                            <p class="mt-0.5 text-sm text-slate-700 dark:text-slate-300">
                                {{ \Illuminate\Support\Str::limit(strip_tags($resource->content), 180) }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

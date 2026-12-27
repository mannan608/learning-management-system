@extends('backend.layouts.app')

@section('content')

@php
    $isEdit = isset($resources);

    $initialResources = $isEdit
        ? $resources->map(fn ($resource) => [
            'uid' => 'r-' . $resource->id,
            'id' => $resource->id,
            'type' => $resource->type,
            'title' => $resource->title ?? '',
            'url' => $resource->url ?? '',
            'content' => $resource->content ?? '',
            'is_downloadable' => (bool) $resource->is_downloadable,
            'is_document_submission' => (bool) $resource->is_document_submission,
            'has_existing_file' => $resource->isFile() && ! empty($resource->file_path),
            'file_name' => $resource->original_file_name,
        ])->values()->all()
        : [];
@endphp

<form
    action="{{ $isEdit
        ? role_route('role.resources.update', ['course' => $course, 'module' => $module, 'lesson' => $lesson])
        : role_route('role.resources.store', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="lessonResourceBuilder(@js($initialResources))"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- Header --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>
                    <div class="mb-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span>{{ $course->name }}</span>
                        <iconify-icon icon="lucide:chevron-right"></iconify-icon>
                        <span>{{ $module->title }}</span>
                        <iconify-icon icon="lucide:chevron-right"></iconify-icon>
                        <span>{{ $lesson->title }}</span>
                    </div>

                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">
                        Lesson Resources
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Add links, documents and learning content.
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-xl bg-brand-50 px-4 py-2 text-sm font-semibold text-brand-700">
                    <iconify-icon icon="lucide:book-open"></iconify-icon>
                    Content Lesson
                </span>

            </div>

        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-400">
                <p class="mb-1 font-semibold">Please fix the following:</p>
                <ul class="list-disc space-y-0.5 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Resource List --}}
        <div class="space-y-5">

            <template x-for="(resource, index) in resources" :key="resource.uid">

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    {{-- Resource Header --}}
                    <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-5 py-4 dark:border-slate-800 dark:bg-slate-800/50">

                        <div class="flex items-center gap-3">

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-100 text-sm font-bold text-brand-700">
                                <span x-text="index + 1"></span>
                            </span>

                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">
                                    Resource <span x-text="index + 1"></span>
                                </h3>

                                <p class="text-xs text-slate-500"
                                    x-text="resource.title || 'New resource'">
                                </p>
                            </div>

                        </div>

                        <button
                            type="button"
                            @click="removeResource(index)"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100"
                        >
                            <iconify-icon icon="lucide:trash-2"></iconify-icon>
                            Remove
                        </button>

                    </div>

                    <div class="space-y-5 p-5">

                        <input type="hidden" :name="`resources[${index}][id]`" :value="resource.id ?? ''">

                        {{-- Type Selector --}}
                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Select Resource Type <span class="text-red-500">*</span>
                            </label>

                            <select
                                x-model="resource.type"
                                @change="changeType(resource)"
                                :name="`resources[${index}][type]`"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                                <option value="">Choose resource type</option>
                                <option value="link">Link (Page URL)</option>
                                <option value="file">File (PDF / DOC / DOCX)</option>
                                <option value="content">Content</option>
                            </select>

                        </div>

                        {{-- Common Title --}}
                        <div x-show="resource.type !== ''" x-cloak>

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Title / Name <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                x-model="resource.title"
                                :name="`resources[${index}][title]`"
                                :required="resource.type !== ''"
                                placeholder="Enter resource title"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >

                        </div>

                        {{-- Link --}}
                        <div x-show="resource.type === 'link'" x-cloak>

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                External URL <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <iconify-icon
                                    icon="lucide:link"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"
                                ></iconify-icon>

                                <input
                                    type="url"
                                    x-model="resource.url"
                                    :name="`resources[${index}][url]`"
                                    :required="resource.type === 'link'"
                                    placeholder="https://example.com"
                                    class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-10 pr-4 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                >
                            </div>

                        </div>

                        {{-- File --}}
                        <div x-show="resource.type === 'file'" x-cloak class="space-y-4">

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    Upload PDF / DOC / DOCX
                                    <span class="text-red-500" x-show="! resource.has_existing_file">*</span>
                                </label>

                                <input
                                    type="file"
                                    :name="`resources[${index}][file]`"
                                    :required="resource.type === 'file' && ! resource.has_existing_file"
                                    accept=".pdf,.doc,.docx"
                                    class="block w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700 dark:border-slate-700 dark:bg-slate-800"
                                >

                                <p class="mt-1 text-xs text-slate-400"
                                    x-show="resource.has_existing_file">
                                    Current file:
                                    <span class="font-medium text-slate-500" x-text="resource.file_name"></span>.
                                    Upload a new file to replace it.
                                </p>
                            </div>

                            {{-- Student Permissions --}}
                            <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800/70">

                                <h4 class="mb-3 text-sm font-bold text-slate-700 dark:text-white">
                                    Student Permissions
                                </h4>

                                <div class="grid gap-3 sm:grid-cols-2">

                                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">
                                        <input type="hidden"
                                            :name="`resources[${index}][is_downloadable]`"
                                            :value="resource.is_downloadable ? 1 : 0">

                                        <input type="checkbox"
                                            x-model="resource.is_downloadable"
                                            class="mt-1 rounded text-brand-600">

                                        <span>
                                            <span class="block text-sm font-semibold text-slate-700 dark:text-white">
                                                Downloadable
                                            </span>
                                            <span class="text-xs text-slate-500">
                                                Allow students to download this file.
                                            </span>
                                        </span>
                                    </label>

                                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">
                                        <input type="hidden"
                                            :name="`resources[${index}][is_document_submission]`"
                                            :value="resource.is_document_submission ? 1 : 0">

                                        <input type="checkbox"
                                            x-model="resource.is_document_submission"
                                            class="mt-1 rounded text-brand-600">

                                        <span>
                                            <span class="block text-sm font-semibold text-slate-700 dark:text-white">
                                                Submittable
                                            </span>
                                            <span class="text-xs text-slate-500">
                                                Allow students to submit a document.
                                            </span>
                                        </span>
                                    </label>

                                </div>

                            </div>

                        </div>

                        {{-- Content --}}
                        <div x-show="resource.type === 'content'" x-cloak>

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Learning Content <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                x-model="resource.content"
                                :name="`resources[${index}][content]`"
                                :required="resource.type === 'content'"
                                rows="7"
                                placeholder="Write learning instructions, notes or explanations..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            ></textarea>

                        </div>

                    </div>

                </div>

            </template>

        </div>

        {{-- Add Resource --}}
        <button
            type="button"
            @click="addResource()"
            class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-brand-300 bg-brand-50/50 px-5 py-4 text-sm font-bold text-brand-600 transition hover:border-brand-500 hover:bg-brand-50 dark:bg-slate-800"
        >
            <iconify-icon icon="lucide:plus-circle" class="text-lg"></iconify-icon>
            Add Another Resource
        </button>

        {{-- Footer --}}
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row dark:border-slate-800">

            <a
                href="{{ role_route('role.resources.index', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
                class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300"
            >
                Cancel
            </a>

            <button
                type="submit"
                :disabled="resources.length === 0"
                class="rounded-xl bg-brand-600 px-7 py-3 text-sm font-bold text-white hover:bg-brand-700 disabled:opacity-50"
            >
                {{ $isEdit ? 'Update Lesson Resources' : 'Save Lesson Resources' }}
            </button>

        </div>

    </div>

</form>

@endsection

@push('scripts')
<script>
    function lessonResourceBuilder(initial = []) {
        return {
            resources: initial,
            nextId: initial.length + 1,

            addResource() {
                this.resources.push({
                    uid: 'new-' + this.nextId++,
                    id: null,
                    type: '',
                    title: '',
                    url: '',
                    content: '',
                    is_downloadable: false,
                    is_document_submission: false,
                    has_existing_file: false,
                    file_name: null,
                });
            },

            removeResource(index) {
                this.resources.splice(index, 1);
            },

            changeType(resource) {
                resource.url = '';
                resource.content = '';
                resource.is_downloadable = false;
                resource.is_document_submission = false;
            },
        };
    }
</script>
@endpush

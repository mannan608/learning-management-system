
@extends('backend.layouts.app')

@section('content')

<form
    action="{{ role_route('role.resources.store', [
        'course' => $course,
        'module' => $module,
        'lesson' => $lesson,
    ]) }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="lessonResourceBuilder()"
>
    @csrf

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
                        Add links, documents, learning content and interactive fields.
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-xl bg-brand-50 px-4 py-2 text-sm font-semibold text-brand-700">
                    <iconify-icon icon="lucide:book-open"></iconify-icon>
                    Content Lesson
                </span>

            </div>

        </div>

        {{-- Resource List --}}
        <div class="space-y-5">

            <template x-for="(resource, index) in resources" :key="resource.id">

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
                            @click="removeResource(resource.id)"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100"
                        >
                            <iconify-icon icon="lucide:trash-2"></iconify-icon>
                            Remove
                        </button>

                    </div>

                    <div class="space-y-5 p-5">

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
                                <option value="text">Text</option>
                                <option value="link">Link</option>
                                <option value="file">PDF / DOC File</option>
                                <option value="content">Rich Text Content</option>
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

                        {{-- Text --}}
                        <div x-show="resource.type === 'text'" x-cloak>

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Text Value
                            </label>

                            <textarea
                                x-model="resource.content"
                                :name="`resources[${index}][content]`"
                                rows="3"
                                placeholder="Enter your text..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            ></textarea>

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
                                    Upload PDF / DOC / DOCX <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="file"
                                    :name="`resources[${index}][file]`"
                                    :required="resource.type === 'file'"
                                    accept=".pdf,.doc,.docx"
                                    class="block w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700 dark:border-slate-700 dark:bg-slate-800"
                                >

                                <p class="mt-1 text-xs text-slate-400">
                                    Maximum file size should be configured on the server.
                                </p>
                            </div>

                            {{-- Permissions --}}
                            <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800/70">

                                <h4 class="mb-3 text-sm font-bold text-slate-700 dark:text-white">
                                    Student Permissions
                                </h4>

                                <div class="grid gap-3 sm:grid-cols-2">

                                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">

                                        <input
                                            type="hidden"
                                            :name="`resources[${index}][is_downloadable]`"
                                            value="0"
                                        >

                                        <input
                                            type="checkbox"
                                            x-model="resource.is_downloadable"
                                            :name="`resources[${index}][is_downloadable]`"
                                            value="1"
                                            class="mt-1 rounded text-brand-600"
                                        >

                                        <span>
                                            <span class="block text-sm font-semibold text-slate-700 dark:text-white">
                                                Downloadable
                                            </span>
                                            <span class="text-xs text-slate-500">
                                                Allow students to download.
                                            </span>
                                        </span>

                                    </label>
                                </div>

                            </div>

                        </div>

                        {{-- Rich Content --}}
                        <div x-show="resource.type === 'content'" x-cloak>

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Learning Content
                            </label>

                            <textarea
                                x-model="resource.content"
                                :name="`resources[${index}][content]`"
                                rows="7"
                                placeholder="Write learning instructions, notes or explanations..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            ></textarea>

                            <p class="mt-1 text-xs text-slate-400">
                                You can replace this textarea with your existing CKEditor integration.
                            </p>

                        </div>

                        {{-- Checkbox / Radio --}}
                        <div
                            x-show="resource.type === 'checkbox' || resource.type === 'radio'"
                            x-cloak
                        >

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Field Label
                            </label>

                            <input
                                type="text"
                                x-model="resource.content"
                                :name="`resources[${index}][content]`"
                                placeholder="Enter checkbox or radio label"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >

                            <p class="mt-2 text-xs text-slate-500">
                                These fields can be used for student acknowledgement or selection.
                            </p>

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
                href="{{ url()->previous() }}"
                class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300"
            >
                Cancel
            </a>

            <button
                type="submit"
                :disabled="resources.length === 0"
                class="rounded-xl bg-brand-600 px-7 py-3 text-sm font-bold text-white hover:bg-brand-700 disabled:opacity-50"
            >
                Save Lesson Resources
            </button>

        </div>

    </div>

</form>

@endsection

@push('scripts')
<script>
    function lessonResourceBuilder() {
        return {
            resources: [],
            nextId: 1,

            addResource() {
                this.resources.push({
                    id: this.nextId++,
                    type: '',
                    title: '',
                    url: '',
                    content: '',
                    is_downloadable: false,
                    is_document_submission: false,
                });
            },

            removeResource(id) {
                this.resources = this.resources.filter(
                    resource => resource.id !== id
                );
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

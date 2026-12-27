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
            'selected_file_name' => null,
        ])->values()->all()
        : [];
@endphp

<form
    action="{{ $isEdit
        ? role_route('role.resources.update', ['course' => $course, 'module' => $module, 'lesson' => $lesson, 'resource' => $resources->first()])
        : role_route('role.resources.store', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="lessonResourceBuilder(@js($initialResources), {{ $isEdit ? 'true' : 'false' }})"
    class="mx-auto max-w-4xl space-y-6 pb-24"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- Top Header & Context Card --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
   
        <div class="p-6 sm:p-7">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div class="space-y-2">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-400">
                        <span class="max-w-[160px] truncate transition-colors hover:text-slate-600 dark:hover:text-slate-300">{{ $course->name }}</span>
                        <iconify-icon icon="lucide:chevron-right" class="text-[11px] opacity-60"></iconify-icon>
                        <span class="max-w-[160px] truncate transition-colors hover:text-slate-600 dark:hover:text-slate-300">{{ $module->title }}</span>
                        <iconify-icon icon="lucide:chevron-right" class="text-[11px] opacity-60"></iconify-icon>
                        <span class="font-semibold text-[#182f5a] dark:text-[#e4ba70]">{{ $lesson->title }}</span>
                    </nav>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                            {{ $isEdit ? 'Edit Lesson Resources' : 'Lesson Resources' }}
                        </h1>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#182f5a]/5 px-3 py-1 text-xs font-semibold text-[#182f5a] ring-1 ring-inset ring-[#182f5a]/10 dark:bg-[#e4ba70]/10 dark:text-[#e4ba70] dark:ring-[#e4ba70]/20"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-[#e4ba70]"></span>
                            <span x-text="`${resources.length} ${resources.length === 1 ? 'Item' : 'Items'}`"></span>
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Attach external links, downloadable or submittable documents, or written learning notes.
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-2.5">
                    <a
                        href="{{ role_route('role.resources.index', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition-all duration-200 ease-out hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#182f5a]/20 active:scale-[0.98] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                    >
                        <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Validation & Session Alerts --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200/80 bg-red-50/90 p-4 text-sm text-red-800 shadow-sm dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <iconify-icon icon="lucide:alert-circle" class="text-base text-red-600 dark:text-red-400"></iconify-icon>
                Please fix the following errors:
            </div>
            <ul class="list-disc space-y-1 pl-5 text-xs sm:text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-2xl border border-red-200/80 bg-red-50/90 p-4 text-sm font-medium text-red-800 shadow-sm dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300">
            <iconify-icon icon="lucide:x-circle" class="text-base text-red-600 dark:text-red-400"></iconify-icon>
            {{ session('error') }}
        </div>
    @endif

    {{-- Resource Cards --}}
    <div class="space-y-5">
        <template x-for="(resource, index) in resources" :key="resource.uid">
            <div
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="group rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-md focus-within:border-[#182f5a]/30 focus-within:shadow-md focus-within:ring-4 focus-within:ring-[#182f5a]/5 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700"
            >
                {{-- Card Header --}}
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-4 dark:border-slate-800/80">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#182f5a]/5 text-xs font-bold text-[#182f5a] ring-1 ring-inset ring-[#182f5a]/10 transition-colors duration-200 group-focus-within:bg-[#182f5a] group-focus-within:text-white dark:bg-[#e4ba70]/10 dark:text-[#e4ba70] dark:ring-[#e4ba70]/20"
                            x-text="index + 1"
                        ></span>
                        <div class="min-w-0">
                            <h3
                                class="truncate text-sm font-bold text-slate-900 dark:text-white"
                                x-text="resource.title || `Untitled Resource #${index + 1}`"
                            ></h3>
                            <div class="mt-0.5 flex items-center gap-2 text-xs text-slate-400">
                                <span class="capitalize font-medium text-slate-500 dark:text-slate-400" x-text="resource.type"></span>
                                <span x-show="resource.id" class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Saved
                                </span>
                                <span x-show="!resource.id" class="inline-flex items-center gap-1 text-amber-600 dark:text-amber-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    New
                                </span>
                            </div>
                        </div>
                    </div>

                    @unless ($isEdit)
                    <button
                        type="button"
                        @click="removeResource(index)"
                        title="Remove resource"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-400 transition-all duration-200 ease-out hover:bg-red-50 hover:text-red-600 focus:bg-red-50 focus:text-red-600 focus:outline-none active:scale-95 dark:hover:bg-red-950/40 dark:hover:text-red-400"
                    >
                        <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                        <span class="hidden sm:inline">Remove</span>
                    </button>
                    @endunless
                </div>

                {{-- Card Body --}}
                <div class="space-y-6 p-6">
                    <input type="hidden" :name="`resources[${index}][id]`" :value="resource.id ?? ''">

                    {{-- Segmented Resource Type Selector --}}
                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Resource Type <span class="text-red-500">*</span>
                        </label>

                        <div class="grid grid-cols-3 gap-2 rounded-xl bg-slate-100/80 p-1.5 dark:bg-slate-800/80">
                            <template x-for="option in [
                                { value: 'link', label: 'External Link', icon: 'lucide:link-2' },
                                { value: 'file', label: 'Document File', icon: 'lucide:file-up' },
                                { value: 'content', label: 'Text Note', icon: 'lucide:align-left' }
                            ]" :key="option.value">
                                <button
                                    type="button"
                                    @click="setType(resource, option.value)"
                                    class="flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-xs font-semibold transition-all duration-200 ease-out focus:outline-none focus:ring-2 focus:ring-[#182f5a]/20"
                                    :class="resource.type === option.value
                                        ? 'bg-white text-[#182f5a] shadow-sm ring-1 ring-slate-200/80 dark:bg-slate-900 dark:text-[#e4ba70] dark:ring-slate-700'
                                        : 'text-slate-500 hover:bg-white/50 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-slate-200'"
                                >
                                    <iconify-icon :icon="option.icon" class="text-sm"></iconify-icon>
                                    <span class="truncate" x-text="option.label"></span>
                                </button>
                            </template>
                        </div>

                        <select
                            x-model="resource.type"
                            @change="changeType(resource)"
                            :name="`resources[${index}][type]`"
                            required
                            class="sr-only"
                            aria-label="Resource Type"
                        >
                            <option value="link">Link</option>
                            <option value="file">File</option>
                            <option value="content">Content</option>
                        </select>
                    </div>

                    {{-- Common Title Field --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                            Resource Title <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            x-model="resource.title"
                            :name="`resources[${index}][title]`"
                            required
                            placeholder="e.g., Week 1 Reference Guide or CPR Checklist"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 ease-out hover:border-slate-300 hover:bg-white focus:border-[#182f5a] focus:bg-white focus:ring-4 focus:ring-[#182f5a]/10 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white dark:focus:border-[#e4ba70] dark:focus:ring-[#e4ba70]/10"
                        >
                    </div>

                    {{-- Dynamic Section: Link --}}
                    <div
                        x-show="resource.type === 'link'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="space-y-1.5"
                    >
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                            Destination URL <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <iconify-icon
                                icon="lucide:globe"
                                class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-base text-slate-400 transition-colors"
                            ></iconify-icon>
                            <input
                                type="url"
                                x-model="resource.url"
                                :name="`resources[${index}][url]`"
                                :required="resource.type === 'link'"
                                placeholder="https://example.com/resource"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 ease-out hover:border-slate-300 hover:bg-white focus:border-[#182f5a] focus:bg-white focus:ring-4 focus:ring-[#182f5a]/10 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white dark:focus:border-[#e4ba70] dark:focus:ring-[#e4ba70]/10"
                            >
                        </div>
                    </div>

                    {{-- Dynamic Section: File --}}
                    <div
                        x-show="resource.type === 'file'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="space-y-5"
                    >
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Document File (PDF, DOC, DOCX)
                                <span class="text-red-500" x-show="! resource.has_existing_file">*</span>
                            </label>

                            <label class="group/drop relative flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/50 px-6 py-6 text-center transition-all duration-200 ease-out hover:border-[#182f5a]/50 hover:bg-[#182f5a]/[0.02] focus-within:border-[#182f5a] focus-within:ring-4 focus-within:ring-[#182f5a]/10 dark:border-slate-700 dark:bg-slate-800/30 dark:hover:border-[#e4ba70]/50">
                                <input
                                    type="file"
                                    :name="`resources[${index}][file]`"
                                    :required="resource.type === 'file' && ! resource.has_existing_file"
                                    accept=".pdf,.doc,.docx"
                                    @change="resource.selected_file_name = $event.target.files[0]?.name || null"
                                    class="sr-only"
                                >
                                <div class="mb-2.5 flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#182f5a] shadow-sm ring-1 ring-slate-200/80 transition-transform duration-200 group-hover/drop:-translate-y-0.5 dark:bg-slate-800 dark:text-[#e4ba70] dark:ring-slate-700">
                                    <iconify-icon icon="lucide:upload-cloud" class="text-xl"></iconify-icon>
                                </div>
                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-200" x-show="!resource.selected_file_name">
                                    <span class="text-[#182f5a] underline decoration-[#e4ba70] decoration-2 underline-offset-2 dark:text-[#e4ba70]">Click to browse</span> or drag and drop
                                </p>
                                <p class="text-xs font-semibold text-[#182f5a] dark:text-[#e4ba70]" x-show="resource.selected_file_name" x-text="`Selected: ${resource.selected_file_name}`"></p>
                                <p class="mt-1 text-[11px] text-slate-400">Accepted formats: PDF, DOC, DOCX</p>
                            </label>

                            <p
                                x-show="resource.has_existing_file"
                                class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300"
                            >
                                <iconify-icon icon="lucide:file-check-2" class="text-sm"></iconify-icon>
                                Current file: <strong x-text="resource.file_name"></strong>
                                <span class="text-emerald-600/80 dark:text-emerald-400/80">(upload a new file to replace)</span>
                            </p>
                        </div>

                        {{-- Toggle Switches for Permissions --}}
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4 transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-sm dark:border-slate-700 dark:bg-slate-800/50">
                                <div>
                                    <span class="block text-xs font-bold text-slate-800 dark:text-white">Downloadable</span>
                                    <span class="mt-0.5 block text-[11px] text-slate-500 dark:text-slate-400">Allow students to download this file.</span>
                                </div>
                                <div class="relative shrink-0">
                                    <input type="hidden" :name="`resources[${index}][is_downloadable]`" :value="resource.is_downloadable ? 1 : 0">
                                    <input type="checkbox" x-model="resource.is_downloadable" class="peer sr-only">
                                    <div class="h-6 w-11 rounded-full bg-slate-200 transition-colors duration-200 ease-out peer-checked:bg-[#182f5a] peer-focus-visible:ring-4 peer-focus-visible:ring-[#182f5a]/20 dark:bg-slate-700 dark:peer-checked:bg-[#e4ba70]"></div>
                                    <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform duration-200 ease-out peer-checked:translate-x-5"></div>
                                </div>
                            </label>

                            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4 transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-sm dark:border-slate-700 dark:bg-slate-800/50">
                                <div>
                                    <span class="block text-xs font-bold text-slate-800 dark:text-white">Document Submission</span>
                                    <span class="mt-0.5 block text-[11px] text-slate-500 dark:text-slate-400">Allow students to upload a response.</span>
                                </div>
                                <div class="relative shrink-0">
                                    <input type="hidden" :name="`resources[${index}][is_document_submission]`" :value="resource.is_document_submission ? 1 : 0">
                                    <input type="checkbox" x-model="resource.is_document_submission" class="peer sr-only">
                                    <div class="h-6 w-11 rounded-full bg-slate-200 transition-colors duration-200 ease-out peer-checked:bg-[#182f5a] peer-focus-visible:ring-4 peer-focus-visible:ring-[#182f5a]/20 dark:bg-slate-700 dark:peer-checked:bg-[#e4ba70]"></div>
                                    <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform duration-200 ease-out peer-checked:translate-x-5"></div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Dynamic Section: Content --}}
                    <div
                        x-show="resource.type === 'content'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="space-y-1.5"
                    >
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                            Learning Content <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            x-model="resource.content"
                            :name="`resources[${index}][content]`"
                            :required="resource.type === 'content'"
                            rows="5"
                            placeholder="Write learning instructions, key takeaways, or reading notes..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm leading-relaxed text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 ease-out hover:border-slate-300 hover:bg-white focus:border-[#182f5a] focus:bg-white focus:ring-4 focus:ring-[#182f5a]/10 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white dark:focus:border-[#e4ba70] dark:focus:ring-[#e4ba70]/10"
                        ></textarea>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Sticky Bottom Action Bar --}}
    <div class="sticky bottom-4 z-20 rounded-2xl border border-slate-200/80 bg-white/90 p-3 shadow-lg shadow-slate-900/5 backdrop-blur-md dark:border-slate-700/80 dark:bg-slate-900/90">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            @unless ($isEdit)
            <button
                type="button"
                @click="addResource()"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-all duration-200 ease-out hover:border-[#182f5a]/30 hover:bg-[#182f5a]/5 hover:text-[#182f5a] focus:outline-none focus:ring-0 focus:ring-[#182f5a]/10 active:scale-[0.98] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
            >
                <iconify-icon icon="lucide:plus-circle" class="text-base"></iconify-icon>
                Add Another Resource
            </button>
            @endunless

            <button
                type="submit"
                :disabled="resources.length === 0"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#182f5a] px-7 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 ease-out hover:bg-[#1f3b70] hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#182f5a]/25 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-50 dark:bg-[#e4ba70] dark:text-[#182f5a] dark:hover:bg-[#ecc785]"
            >
                <iconify-icon icon="lucide:check-circle-2" class="text-base"></iconify-icon>
                {{ $isEdit ? 'Update Resources' : 'Save Resources' }}
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    function lessonResourceBuilder(initial = [], isEdit = false) {
        const items = initial.length > 0
            ? initial
            : (isEdit ? [] : [{
                uid: 'new-1',
                id: null,
                type: 'link',
                title: '',
                url: '',
                content: '',
                is_downloadable: false,
                is_document_submission: false,
                has_existing_file: false,
                file_name: null,
                selected_file_name: null,
            }]);

        return {
            resources: items,
            nextId: items.length + 1,

            addResource() {
                this.resources.push({
                    uid: 'new-' + this.nextId++,
                    id: null,
                    type: 'link',
                    title: '',
                    url: '',
                    content: '',
                    is_downloadable: false,
                    is_document_submission: false,
                    has_existing_file: false,
                    file_name: null,
                    selected_file_name: null,
                });
            },

            removeResource(index) {
                this.resources.splice(index, 1);
            },

            setType(resource, nextType) {
                if (resource.type === nextType) return;
                resource.type = nextType;
                this.changeType(resource);
            },

            changeType(resource) {
                resource.url = '';
                resource.content = '';
                resource.is_downloadable = false;
                resource.is_document_submission = false;
                resource.selected_file_name = null;
            },
        };
    }
</script>
@endpush

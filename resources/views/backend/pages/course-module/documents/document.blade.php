@extends('backend.layouts.app')

@section('content')
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <div x-data="documentManager()" x-init="init()" @keydown.escape.window="closeAll()"
        class="min-h-screen bg-slate-50 text-slate-900 transition-colors dark:bg-slate-950 dark:text-slate-100">

        <main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">

            {{-- Page heading --}}
            <div class="mb-8 flex flex-col gap-5 border-b border-slate-200 pb-6 dark:border-slate-800 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '#' }}"
                        onclick="if (window.history.length > 1 && document.referrer) { event.preventDefault(); window.history.back(); }"
                        class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-brand-600 dark:text-slate-400 dark:hover:text-brand-400">
                        <iconify-icon icon="lucide:arrow-left" class="text-base"></iconify-icon>
                        Back
                    </a>

                    <div class="mb-3 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                            <iconify-icon icon="lucide:folder-check"></iconify-icon>
                            Student &amp; Assessor Files
                        </span>
                    </div>

                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                        Course Study Material Documents
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">
                        Organise and manage your course documents, learning evidence and supporting files in one place.
                    </p>
                </div>

                <button type="button" @click="openUpload()"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-500/20 active:scale-[.98] dark:bg-brand-500 dark:hover:bg-brand-400">
                    <iconify-icon icon="lucide:upload" class="text-base"></iconify-icon>
                    Upload document
                </button>
            </div>       

            {{-- Document grid --}}
            @if ($documents->count())
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Your documents</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Select a file to preview or use the actions menu.</p>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        {{ $documents->count() }} {{ \Illuminate\Support\Str::plural('file', $documents->count()) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($documents as $document)
                        @php
                            $ext = strtolower($document->extension ?? '');
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                            $isPdf = $ext === 'pdf';
                            $isDoc = in_array($ext, ['doc', 'docx']);
                            $isSpreadsheet = in_array($ext, ['xls', 'xlsx', 'csv']);
                            $fileUrl = asset($document->file);
                        @endphp

                        <article class="group flex min-w-0 flex-col overflow-visible rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                            <button type="button"
                                @click="openPreview(@js($fileUrl), @js($document->name), @js($ext))"
                                class="relative block aspect-[16/10] w-full overflow-hidden rounded-t-2xl border-b border-slate-100 bg-slate-100 text-left focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500 dark:border-slate-800 dark:bg-slate-800">
                                @if ($isImage)
                                    <img src="{{ $fileUrl }}" alt="{{ $document->name }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    @php
                                        $fileTheme = $isPdf
                                            ? ['bg-rose-50 dark:bg-rose-950/30', 'bg-rose-100 text-rose-600 dark:bg-rose-900/50 dark:text-rose-300', 'lucide:file-text', 'text-rose-700 dark:text-rose-300']
                                            : ($isDoc
                                                ? ['bg-sky-50 dark:bg-sky-950/30', 'bg-sky-100 text-sky-600 dark:bg-sky-900/50 dark:text-sky-300', 'lucide:file-text', 'text-sky-700 dark:text-sky-300']
                                                : ($isSpreadsheet
                                                    ? ['bg-emerald-50 dark:bg-emerald-950/30', 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50 dark:text-emerald-300', 'lucide:file-spreadsheet', 'text-emerald-700 dark:text-emerald-300']
                                                    : ['bg-slate-50 dark:bg-slate-800/70', 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300', 'lucide:file', 'text-slate-600 dark:text-slate-300']));
                                    @endphp
                                    <div class="flex h-full flex-col items-center justify-center {{ $fileTheme[0] }}">
                                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl {{ $fileTheme[1] }}">
                                            <iconify-icon icon="{{ $fileTheme[2] }}" class="text-3xl"></iconify-icon>
                                        </span>
                                        <span class="mt-3 rounded-md bg-white/80 px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest {{ $fileTheme[3] }} dark:bg-slate-900/70">
                                            {{ $ext ?: 'File' }}
                                        </span>
                                    </div>
                                @endif

                                <span class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/0 transition group-hover:bg-slate-950/25">
                                    <span class="inline-flex translate-y-2 items-center gap-2 rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-slate-800 opacity-0 shadow-lg transition group-hover:translate-y-0 group-hover:opacity-100">
                                        <iconify-icon icon="lucide:eye" class="text-brand-600"></iconify-icon>
                                        Preview file
                                    </span>
                                </span>
                            </button>

                            <div class="flex min-w-0 items-start gap-3 p-4">
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-sm font-semibold text-slate-900 dark:text-white" title="{{ $document->name }}">
                                        {{ $document->name }}
                                    </h3>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-semibold uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $ext ?: 'file' }}</span>
                                        @if ($document->size)
                                            <span>{{ number_format($document->size / 1024 / 1024, 2) }} MB</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
                                        <iconify-icon icon="lucide:calendar" class="mr-1 align-[-2px]"></iconify-icon>
                                        {{ $document->created_at->format('d M Y') }}
                                    </p>
                                </div>

                                <div class="relative shrink-0" @click.outside="activeMenu = null">
                                    <button type="button" @click.stop="toggleMenu({{ $document->id }})"
                                        :aria-expanded="activeMenu === {{ $document->id }}"
                                        aria-label="Document actions"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                                        <iconify-icon icon="lucide:more-horizontal" class="text-lg"></iconify-icon>
                                    </button>

                                    <div x-cloak x-show="activeMenu === {{ $document->id }}"
                                        x-transition.origin.top.right
                                        class="absolute right-0 top-11 z-30 w-44 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl dark:border-slate-700 dark:bg-slate-800">
                                        <button type="button"
                                            @click="openPreview(@js($fileUrl), @js($document->name), @js($ext)); activeMenu = null"
                                            class="flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-700">
                                            <iconify-icon icon="lucide:eye" class="text-slate-400"></iconify-icon> Preview
                                        </button>
                                        <a href="{{ $fileUrl }}" download
                                            class="flex w-full items-center gap-2.5 px-3.5 py-2.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-700">
                                            <iconify-icon icon="lucide:download" class="text-slate-400"></iconify-icon> Download
                                        </a>
                                        <div class="my-1 border-t border-slate-100 dark:border-slate-700"></div>
                                        <button type="button"
                                            @click="openDelete({{ $document->id }}, @js($document->name)); activeMenu = null"
                                            class="flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left text-xs font-medium text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40">
                                            <iconify-icon icon="lucide:trash-2"></iconify-icon> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="flex min-h-[360px] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900/60">
                    <span class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                        <iconify-icon icon="lucide:folder-open" class="text-3xl"></iconify-icon>
                    </span>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">No documents yet</h2>
                    <p class="mt-2 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400">
                        Upload your learning evidence, prerequisite documents or other supporting files to get started.
                    </p>
                    <button type="button" @click="openUpload()"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-400">
                        <iconify-icon icon="lucide:plus"></iconify-icon>
                        Upload your first document
                    </button>
                    <p class="mt-4 text-xs text-slate-400 dark:text-slate-500">Accepted formats: PDF, JPG and PNG · Maximum 10 MB</p>
                </div>
            @endif
        </main>

        {{-- Upload modal --}}
        <div x-cloak x-show="uploadOpen" x-transition.opacity
            class="fixed inset-0 z-[99999] overflow-y-auto" aria-modal="true" role="dialog" aria-labelledby="upload-modal-title">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" @click="closeUpload()"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div x-show="uploadOpen" x-transition
                    class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                                <iconify-icon icon="lucide:upload-cloud" class="text-xl"></iconify-icon>
                            </span>
                            <div>
                                <h2 id="upload-modal-title" class="text-base font-semibold text-slate-900 dark:text-white">Upload document</h2>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Add a file to your course materials.</p>
                            </div>
                        </div>
                        <button type="button" @click="closeUpload()" aria-label="Close"
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white">
                            <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                        </button>
                    </div>

                    <form action="{{ role_route('role.course-documents.store', ['course' => $course->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4 p-6">
                            <x-form.file-uploader name="document" label="Select document" accept=".pdf,.jpg,.jpeg,.png" />
                            <input type="hidden" name="docIdUploadLibrary" value="4250322">
                        </div>
                        <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-4 dark:border-slate-800 dark:bg-slate-900">
                            <button type="button" @click="closeUpload()"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">Cancel</button>
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-400">
                                <iconify-icon icon="lucide:upload" class="text-base"></iconify-icon>
                                Upload document
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Preview modal --}}
        <div x-cloak x-show="previewOpen" x-transition.opacity
            class="fixed inset-0 z-[99999] overflow-y-auto" aria-modal="true" role="dialog" aria-labelledby="preview-title">
            <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" @click="closePreview()"></div>
            <div class="flex min-h-full items-center justify-center p-3 sm:p-6">
                <div x-show="previewOpen" x-transition
                    class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl border border-slate-700 bg-white shadow-2xl dark:bg-slate-900">
                    <div class="flex shrink-0 items-center justify-between gap-4 border-b border-slate-200 px-4 py-3 sm:px-6 sm:py-4 dark:border-slate-800">
                        <div class="min-w-0">
                            <h2 id="preview-title" class="truncate text-sm font-semibold text-slate-900 dark:text-white" x-text="preview.name"></h2>
                            <p class="mt-1 text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400" x-text="(preview.ext || 'file') + ' document'"></p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a :href="preview.url" download
                                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                <iconify-icon icon="lucide:download"></iconify-icon><span class="hidden sm:inline">Download</span>
                            </a>
                            <button type="button" @click="closePreview()" aria-label="Close preview"
                                class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white">
                                <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <div class="flex min-h-[55vh] flex-1 items-center justify-center overflow-auto bg-slate-100 p-3 sm:p-6 dark:bg-slate-950">
                        <template x-if="preview.isImage">
                            <img :src="preview.url" :alt="preview.name" class="max-h-[76vh] max-w-full rounded-lg object-contain shadow-lg">
                        </template>
                        <template x-if="preview.isPdf">
                            <iframe :src="preview.url" :title="preview.name" class="h-[75vh] w-full rounded-lg border-0 bg-white"></iframe>
                        </template>
                        <template x-if="!preview.isImage && !preview.isPdf">
                            <div class="max-w-sm py-10 text-center">
                                <span class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm dark:bg-slate-800">
                                    <iconify-icon icon="lucide:file-question" class="text-3xl"></iconify-icon>
                                </span>
                                <p class="text-sm font-semibold text-slate-800 dark:text-white">Preview unavailable</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">This file type cannot be previewed in the browser.</p>
                                <a :href="preview.url" download class="mt-5 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                                    <iconify-icon icon="lucide:download"></iconify-icon> Download file
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Delete confirmation --}}
        <div x-cloak x-show="deleteOpen" x-transition.opacity
            class="fixed inset-0 z-[99999] overflow-y-auto" aria-modal="true" role="dialog" aria-labelledby="delete-modal-title">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" @click="closeDelete()"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div x-show="deleteOpen" x-transition
                    class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                    <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400">
                        <iconify-icon icon="lucide:trash-2" class="text-2xl"></iconify-icon>
                    </span>
                    <h2 id="delete-modal-title" class="text-lg font-semibold text-slate-900 dark:text-white">Delete document?</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                        You are about to delete <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="deleteName"></span>.
                        This action cannot be undone.
                    </p>
                    <form :action="deleteUrl" method="POST" class="mt-7 flex items-center justify-center gap-3">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="closeDelete()"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">Cancel</button>
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-500/20">
                            <iconify-icon icon="lucide:trash-2"></iconify-icon> Delete document
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function documentManager() {
            return {
                uploadOpen: false,
                previewOpen: false,
                deleteOpen: false,
                activeMenu: null,
                deleteName: '',
                deleteUrl: '',
                preview: {
                    url: '',
                    name: '',
                    ext: '',
                    isImage: false,
                    isPdf: false,
                },

                init() {
                    this.$watch('uploadOpen', value => this.syncBodyScroll());
                    this.$watch('previewOpen', value => this.syncBodyScroll());
                    this.$watch('deleteOpen', value => this.syncBodyScroll());
                },

                syncBodyScroll() {
                    document.body.style.overflow =
                        (this.uploadOpen || this.previewOpen || this.deleteOpen) ? 'hidden' : '';
                },

                openUpload() {
                    this.activeMenu = null;
                    this.uploadOpen = true;
                },

                closeUpload() {
                    this.uploadOpen = false;
                },

                openPreview(url, name, ext) {
                    const normalizedExt = (ext || '').toLowerCase();
                    this.activeMenu = null;
                    this.preview = {
                        url: url,
                        name: name,
                        ext: normalizedExt,
                        isImage: ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(normalizedExt),
                        isPdf: normalizedExt === 'pdf',
                    };
                    this.previewOpen = true;
                },

                closePreview() {
                    this.previewOpen = false;
                    this.preview.url = '';
                },

                openDelete(id, name) {
                    this.deleteName = name;
                    this.deleteUrl = @js(role_route('role.course-documents.delete', ['course' => $course->id, 'document' => '__DOC_ID__'])).replace('__DOC_ID__', id);
                    this.deleteOpen = true;
                },

                closeDelete() {
                    this.deleteOpen = false;
                },

                toggleMenu(id) {
                    this.activeMenu = this.activeMenu === id ? null : id;
                },

                closeAll() {
                    this.uploadOpen = false;
                    this.previewOpen = false;
                    this.deleteOpen = false;
                    this.activeMenu = null;
                },
            };
        }
    </script>
@endsection

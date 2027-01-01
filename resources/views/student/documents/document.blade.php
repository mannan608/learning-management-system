@extends('student.layouts.app')

@section('content')
    @php
        $totalDocs = $documents->count();
        $totalSizeMb = round($documents->sum('size') / 1024 / 1024, 2);
        $pdfCount = $documents->filter(fn ($d) => strtolower($d->extension) === 'pdf')->count();
        $imageCount = $documents->filter(fn ($d) => in_array(strtolower($d->extension), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']))->count();
    @endphp

    <div class="min-h-screen bg-slate-50/80 dark:bg-[#0c0c0f] text-slate-900 dark:text-white transition-colors duration-200"
         x-data="{
            search: '',
            typeFilter: 'all',
            openMenuId: null,
            uploadOpen: false,
            uploading: false,
            deleting: false,
            editModal: { open: false, id: null, name: '', type: '', action: '' },
            preview: {
                open: false,
                url: '',
                name: '',
                ext: '',
                meta: ''
            },
            deleteModal: {
                open: false,
                id: null,
                name: '',
                action: ''
            },
            openPreview(url, name, ext, sizeLabel = '') {
                const cleanExt = (ext || '').toLowerCase();
                this.openMenuId = null;
                this.preview = {
                    open: true,
                    url,
                    name,
                    ext: cleanExt,
                    meta: sizeLabel ? `${cleanExt.toUpperCase()} · ${sizeLabel}` : `${cleanExt.toUpperCase()} Document`
                };
            },
            closePreview() {
                this.preview.open = false;
                this.preview.url = '';
            },
            openDelete(id, name) {
                this.openMenuId = null;
                this.deleteModal = {
                    open: true,
                    id,
                    name,
                    action: `{{ url('/student/documents') }}/${id}`
                };
            },
            openEdit(id, name, type) {
                this.openMenuId = null;
                this.editModal = { open: true, id, name, type, action: `{{ url('/student/documents') }}/${id}` };
            },
            matches(name, ext, category) {
                const q = this.search.trim().toLowerCase();
                const matchesSearch = !q || name.toLowerCase().includes(q) || ext.toLowerCase().includes(q);
                if (!matchesSearch) return false;
                if (this.typeFilter === 'all') return true;
                return category === this.typeFilter;
            }
         }"
         @keydown.escape.window="
            openMenuId = null;
            if (deleteModal.open) { deleteModal.open = false; }
            else if (preview.open) { closePreview(); }
            else if (uploadOpen) { uploadOpen = false; }
         ">

        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-8">
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#1968b2]">
                        <iconify-icon icon="lucide:folder-lock" class="text-sm"></iconify-icon>
                        <span>Evidence Vault</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] dark:text-white tracking-tight">
                        My Documents
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">
                        Manage your uploaded documents. Share evidence of recognised prior learning,
                        prerequisite completions, or identity documents with the LMS and your Assessor.
                    </p>
                </div>

                <button type="button"
                        @click="uploadOpen = true"
                        class="shrink-0 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.98] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                    <iconify-icon icon="lucide:upload" class="text-base"></iconify-icon>
                    <span>Upload Document</span>
                </button>
            </div>

            @if ($totalDocs > 0)
                {{-- Summary Strip --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#182F5A]/5 dark:bg-slate-800 text-[#182F5A] dark:text-sky-400 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:files" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Total Files</p>
                            <p class="text-xl font-bold text-[#182F5A] dark:text-white tabular-nums">{{ $totalDocs }}</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:file-text" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">PDFs</p>
                            <p class="text-xl font-bold text-slate-900 dark:text-white tabular-nums">{{ $pdfCount }}</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:image" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Images</p>
                            <p class="text-xl font-bold text-slate-900 dark:text-white tabular-nums">{{ $imageCount }}</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#70bf47]/15 text-emerald-700 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:hard-drive" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Storage Used</p>
                            <p class="text-xl font-bold text-slate-900 dark:text-white tabular-nums">{{ $totalSizeMb }} MB</p>
                        </div>
                    </div>
                </div>

                {{-- Filter Tabs & Search --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                    <div class="inline-flex items-center p-1 bg-slate-200/60 dark:bg-slate-800/80 rounded-xl overflow-x-auto">
                        <button type="button"
                                @click="typeFilter = 'all'"
                                :class="typeFilter === 'all' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            All
                        </button>
                        <button type="button"
                                @click="typeFilter = 'pdf'"
                                :class="typeFilter === 'pdf' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            PDF
                        </button>
                        <button type="button"
                                @click="typeFilter = 'image'"
                                :class="typeFilter === 'image' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            Images
                        </button>
                        <button type="button"
                                @click="typeFilter = 'other'"
                                :class="typeFilter === 'other' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            Other Files
                        </button>
                    </div>

                    <div class="relative w-full md:w-64">
                        <iconify-icon icon="lucide:search" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></iconify-icon>
                        <input type="text"
                               x-model="search"
                               placeholder="Search documents..."
                               class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                    </div>
                </div>

                {{-- Documents Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($documents as $document)
                        @php
                            $ext = strtolower($document->extension);
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                            $isPdf = $ext === 'pdf';
                            $isDoc = in_array($ext, ['doc', 'docx']);
                            $isSpreadsheet = in_array($ext, ['xls', 'xlsx', 'csv']);
                            $category = $isImage ? 'image' : ($isPdf ? 'pdf' : 'other');
                            $sizeLabel = $document->size ? number_format($document->size / 1024 / 1024, 2) . ' MB' : '';
                            $fileUrl = route('student.documents.file', $document);
                        @endphp

                        <article x-show="matches(@js($document->name), '{{ $ext }}', '{{ $category }}')"
                                 x-transition.opacity.duration.150ms
                                 class="group relative bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-md hover:border-slate-300 dark:hover:border-slate-700 transition-all duration-200 flex flex-col">

                            {{-- Preview Area --}}
                            <div @click="openPreview(@js($fileUrl), @js($document->name), '{{ $ext }}', '{{ $sizeLabel }}')"
                                 class="relative aspect-[4/3] bg-slate-100 dark:bg-slate-800/70 overflow-hidden cursor-pointer">
                                @if ($isImage)
                                    <img src="{{ $fileUrl }}"
                                         alt="{{ $document->name }}"
                                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @elseif ($isPdf)
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-rose-50/60 dark:bg-rose-950/20">
                                        <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 border border-rose-200/70 dark:border-rose-900/50 text-rose-600 flex items-center justify-center mb-2 shadow-xs">
                                            <iconify-icon icon="lucide:file-text" class="text-3xl"></iconify-icon>
                                        </div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">PDF</span>
                                    </div>
                                @elseif ($isDoc)
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-sky-50/60 dark:bg-sky-950/20">
                                        <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 border border-sky-200/70 dark:border-sky-900/50 text-[#1968b2] flex items-center justify-center mb-2 shadow-xs">
                                            <iconify-icon icon="lucide:file-type-2" class="text-3xl"></iconify-icon>
                                        </div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#1968b2]">DOC</span>
                                    </div>
                                @elseif ($isSpreadsheet)
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-emerald-50/60 dark:bg-emerald-950/20">
                                        <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 border border-emerald-200/70 dark:border-emerald-900/50 text-emerald-700 flex items-center justify-center mb-2 shadow-xs">
                                            <iconify-icon icon="lucide:sheet" class="text-3xl"></iconify-icon>
                                        </div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">XLS</span>
                                    </div>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800">
                                        <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-500 flex items-center justify-center mb-2 shadow-xs">
                                            <iconify-icon icon="lucide:file" class="text-3xl"></iconify-icon>
                                        </div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $ext }}</span>
                                    </div>
                                @endif

                                {{-- Hover Preview Pill --}}
                                <div class="absolute inset-0 bg-[#182F5A]/0 group-hover:bg-[#182F5A]/20 transition-colors flex items-center justify-center">
                                    <span class="opacity-0 group-hover:opacity-100 transition-opacity inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/95 text-[#182F5A] text-xs font-semibold shadow-md">
                                        <iconify-icon icon="lucide:eye" class="text-sm text-[#1968b2]"></iconify-icon>
                                        <span>Preview</span>
                                    </span>
                                </div>
                            </div>

                            {{-- Card Footer --}}
                            <div class="p-4 flex-1 flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-bold text-[#182F5A] dark:text-white truncate" title="{{ $document->name }}">
                                        {{ $document->name }}
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700">
                                            {{ $ext }}
                                        </span>
                                        @if ($sizeLabel)
                                            <span class="text-[11px] font-medium text-slate-500 tabular-nums">{{ $sizeLabel }}</span>
                                        @endif
                                        <span class="text-[11px] text-slate-400 tabular-nums">{{ $document->created_at->format('d M Y') }}</span>
                                        <span class="text-[11px] text-[#1968b2]">{{ $document->document_type }}</span>
                                    </div>
                                </div>

                                {{-- Alpine Dropdown --}}
                                <div class="relative shrink-0" @click.outside="if (openMenuId === {{ $document->id }}) openMenuId = null">
                                    <button type="button"
                                            @click="openMenuId = openMenuId === {{ $document->id }} ? null : {{ $document->id }}"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-[#182F5A] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                            aria-label="Document actions">
                                        <iconify-icon icon="lucide:more-vertical" class="text-base"></iconify-icon>
                                    </button>

                                    <div x-show="openMenuId === {{ $document->id }}"
                                         x-cloak
                                         x-transition.origin.bottom.right.duration.120ms
                                         class="absolute right-0 bottom-10 z-20 w-44 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg overflow-hidden py-1">
                                        <button type="button"
                                                @click="openPreview(@js($fileUrl), @js($document->name), '{{ $ext }}', '{{ $sizeLabel }}')"
                                                class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer">
                                            <iconify-icon icon="lucide:eye" class="text-sm text-[#1968b2]"></iconify-icon>
                                            <span>Preview</span>
                                        </button>

                                        <button type="button"
                                                @click="openEdit({{ $document->id }}, @js($document->name), @js($document->document_type))"
                                                class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer">
                                            <iconify-icon icon="lucide:pencil" class="text-sm text-[#1968b2]"></iconify-icon>
                                            <span>Edit details</span>
                                        </button>

                                        <a href="{{ route('student.documents.download', $document) }}"
                                           download
                                           class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors">
                                            <iconify-icon icon="lucide:download" class="text-sm text-slate-400"></iconify-icon>
                                            <span>Download</span>
                                        </a>

                                        <div class="my-1 border-t border-slate-100 dark:border-slate-700"></div>

                                        <button type="button"
                                                @click="openDelete({{ $document->id }}, @js($document->name))"
                                                class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors cursor-pointer">
                                            <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-700 rounded-2xl min-h-[380px] flex flex-col items-center justify-center text-center p-10">
                    <div class="w-14 h-14 rounded-2xl bg-[#182F5A]/5 dark:bg-slate-800 text-[#1968b2] flex items-center justify-center mb-4">
                        <iconify-icon icon="lucide:folder-open" class="text-3xl"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-[#182F5A] dark:text-white mb-1.5">No documents yet</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 max-w-sm leading-relaxed">
                        You haven't uploaded any documents. Upload your first document to get started.
                    </p>
                    <button type="button"
                            @click="uploadOpen = true"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                        <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
                        <span>Upload Your First Document</span>
                    </button>
                    <p class="mt-5 text-xs text-slate-400">
                        Supports PDF, JPG, PNG up to 10 MB
                    </p>
                </div>
            @endif
        </main>

        {{-- Upload Modal (Alpine) --}}
        <div x-show="uploadOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs">
            <div @click.outside="uploadOpen = false"
                 class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <iconify-icon icon="lucide:upload-cloud" class="text-lg text-[#1968b2]"></iconify-icon>
                        <h3 class="text-base font-bold text-[#182F5A] dark:text-white">Upload Document</h3>
                    </div>
                    <button type="button"
                            @click="uploadOpen = false"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                    </button>
                </div>

                <form action="{{ route('student.student-document') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      @submit="uploading = true"
                      class="p-6">
                    @csrf
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5" for="document_type">Document type</label>
                    <select id="document_type" name="document_type" required class="w-full mb-4 px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-800 dark:text-white">
                        <option value="">Choose a type</option>
                        @foreach ($documentTypes as $type)
                            <option value="{{ $type }}" @selected(old('document_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    <x-form.file-uploader name="document" label="Select Document" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" />

                    <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <button type="button"
                                @click="uploadOpen = false"
                                class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit"
                                :disabled="uploading"
                                :class="uploading ? 'opacity-75 cursor-not-allowed' : 'hover:bg-[#155b9d] cursor-pointer'"
                                class="inline-flex items-center gap-2 px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#1968b2] transition-all">
                            <iconify-icon :icon="uploading ? 'lucide:loader-2' : 'lucide:upload'"
                                          :class="uploading ? 'animate-spin' : ''"
                                          class="text-base"></iconify-icon>
                            <span x-text="uploading ? 'Uploading...' : 'Upload'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Edit document details --}}
        <div x-show="editModal.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div @click.outside="editModal.open = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl p-6">
                <h3 class="text-lg font-bold text-[#182F5A] dark:text-white mb-4">Edit document details</h3>
                <form :action="editModal.action" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">File name
                        <input name="name" x-model="editModal.name" required maxlength="255" class="mt-1.5 w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-800 dark:text-white">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">Document type
                        <select name="document_type" x-model="editModal.type" required class="mt-1.5 w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-800 dark:text-white">
                            @foreach ($documentTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="editModal.open = false" class="px-4 py-2 rounded-xl text-sm font-semibold border border-slate-300 dark:border-slate-700">Cancel</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#1968b2] hover:bg-[#155b9d]">Save changes</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Preview Modal (Alpine) --}}
        <div x-show="preview.open"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs">
            <div @click.outside="closePreview()"
                 class="w-full max-w-4xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-800 shrink-0">
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-[#182F5A] dark:text-white truncate" x-text="preview.name"></h3>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="preview.meta"></p>
                    </div>
                    <div class="flex items-center gap-2 ml-4 shrink-0">
                        <a :href="preview.url"
                           download
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-[#182F5A] dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 transition-colors">
                            <iconify-icon icon="lucide:download" class="text-sm"></iconify-icon>
                            <span>Download</span>
                        </a>
                        <button type="button"
                                @click="closePreview()"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                            <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-auto bg-slate-50 dark:bg-slate-950 p-4 sm:p-6 flex items-center justify-center">
                    <template x-if="['jpg','jpeg','png','gif','webp','svg'].includes(preview.ext)">
                        <img :src="preview.url" :alt="preview.name" class="max-w-full max-h-[70vh] object-contain rounded-xl shadow-md">
                    </template>

                    <template x-if="preview.ext === 'pdf'">
                        <iframe :src="preview.url" class="w-full h-[68vh] rounded-xl border border-slate-200 dark:border-slate-800 bg-white"></iframe>
                    </template>

                    <template x-if="!['jpg','jpeg','png','gif','webp','svg','pdf'].includes(preview.ext)">
                        <div class="text-center py-8">
                            <div class="w-16 h-16 rounded-2xl bg-slate-200/80 dark:bg-slate-800 text-slate-500 flex items-center justify-center mx-auto mb-4">
                                <iconify-icon icon="lucide:file-question" class="text-3xl"></iconify-icon>
                            </div>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300 mb-4">
                                Preview is not available for this file type.
                            </p>
                            <a :href="preview.url"
                               download
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] text-white text-sm font-semibold transition-colors">
                                <iconify-icon icon="lucide:download" class="text-base"></iconify-icon>
                                <span>Download File</span>
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Delete Modal (Alpine) --}}
        <div x-show="deleteModal.open"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div @click.outside="deleteModal.open = false"
                 class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl p-6 text-center">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 flex items-center justify-center mx-auto mb-4">
                    <iconify-icon icon="lucide:alert-triangle" class="text-2xl"></iconify-icon>
                </div>

                <h3 class="text-lg font-bold text-[#182F5A] dark:text-white mb-1.5">Delete Document</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">
                    Are you sure you want to delete <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="deleteModal.name"></span>? This action cannot be undone.
                </p>

                <form :action="deleteModal.action"
                      method="POST"
                      @submit="deleting = true"
                      class="flex items-center justify-center gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="deleteModal.open = false"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                            :disabled="deleting"
                            :class="deleting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-rose-700 cursor-pointer'"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-rose-600 transition-colors">
                        <iconify-icon :icon="deleting ? 'lucide:loader-2' : 'lucide:trash-2'"
                                      :class="deleting ? 'animate-spin' : ''"
                                      class="text-base"></iconify-icon>
                        <span x-text="deleting ? 'Deleting...' : 'Delete Document'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

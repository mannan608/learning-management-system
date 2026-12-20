@extends('backend.layouts.app')

@section('content')
    @php
        $role = request()->route('role') ?? 'admin';
        $courseId = $course->id ?? 1;
        $courseName = $course->name ?? 'Sample Course';

        $categoriesCollection = isset($categories)
            ? ($categories instanceof \Illuminate\Pagination\AbstractPaginator
                ? $categories->getCollection()
                : collect($categories))
            : collect();

        $contentModulesData = $categoriesCollection->map(function ($category) {
            $sections = collect($category->sections ?? $category->lessons ?? []);

            return [
                'id' => $category->id,
                'name' => $category->name ?? 'Untitled Content Module',
                'slug' => $category->slug ?? $category->id,
                'lessons' => $sections->map(function ($section, $idx) {
                    $rows = collect($section->rows ?? $section->items ?? []);
                    $fieldTypes = collect($section->field_types ?? []);

                    if ($fieldTypes->isEmpty() && $rows->isNotEmpty()) {
                        if ($rows->contains(fn($r) => !empty($r['text'] ?? $r->text ?? null))) {
                            $fieldTypes->push('text');
                        }
                        if ($rows->contains(fn($r) => !empty($r['link'] ?? $r->link ?? null))) {
                            $fieldTypes->push('link');
                        }
                        if ($rows->contains(fn($r) => !empty($r['file'] ?? $r->file ?? null))) {
                            $fieldTypes->push('file');
                        }
                    }

                    return [
                        'id' => $section->id ?? ($idx + 1),
                        'section_name' => $section->section_name ?? $section->title ?? 'Untitled Lesson',
                        'field_types' => $fieldTypes->unique()->values()->all(),
                        'items_count' => $rows->count(),
                        'items' => $rows->map(function ($row, $rIdx) {
                            return [
                                'id' => $row['id'] ?? $row->id ?? ($rIdx + 1),
                                'text' => $row['text'] ?? $row->text ?? null,
                                'link' => $row['link'] ?? $row->link ?? null,
                                'file' => $row['file'] ?? $row->file ?? null,
                            ];
                        })->values()->all(),
                    ];
                })->values()->all(),
            ];
        })->values();

        // Fallback sample data when empty so the layout is immediately inspectable
        if ($contentModulesData->isEmpty()) {
            $contentModulesData = collect([
                [
                    'id' => 1,
                    'name' => 'Getting Started & Orientation',
                    'slug' => 'getting-started-orientation',
                    'lessons' => [
                        [
                            'id' => 11,
                            'section_name' => 'Course Overview & Resources',
                            'field_types' => ['text', 'link', 'file'],
                            'items_count' => 2,
                            'items' => [
                                [
                                    'id' => 101,
                                    'text' => 'Learner Handbook',
                                    'link' => 'https://example.com/handbook',
                                    'file' => 'uploads/courses/handbook.pdf',
                                ],
                                [
                                    'id' => 102,
                                    'text' => 'Workspace Setup Guide',
                                    'link' => 'individual-support',
                                    'file' => null,
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 2,
                    'name' => 'Core Practical Skills',
                    'slug' => 'core-practical-skills',
                    'lessons' => [
                        [
                            'id' => 21,
                            'section_name' => 'Standard Operating Checklist',
                            'field_types' => ['text', 'file'],
                            'items_count' => 1,
                            'items' => [
                                [
                                    'id' => 201,
                                    'text' => 'Assessment Template',
                                    'link' => null,
                                    'file' => 'uploads/courses/template.docx',
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
        }
    @endphp

    <div
        x-data="{
            modules: {{ \Illuminate\Support\Js::from($contentModulesData) }},
            search: '',
            typeFilter: 'all',

            createContentUrl: {{ \Illuminate\Support\Js::from(role_route('role.courses.contents.create', ['course' => $courseId])) }},
            contentBaseUrl: {{ \Illuminate\Support\Js::from(url('/' . $role . '/courses/' . $courseId . '/contents')) }},

            showDeleteModal: false,
            deleteType: null, // 'module' | 'lesson'
            targetItem: null,

            get filteredModules() {
                const q = this.search.trim().toLowerCase();

                return this.modules
                    .map((mod) => {
                        const moduleMatches = !q || mod.name.toLowerCase().includes(q);

                        const matchingLessons = (mod.lessons || []).filter((lesson) => {
                            const matchesType =
                                this.typeFilter === 'all' ||
                                (lesson.field_types || []).includes(this.typeFilter);

                            const matchesQuery =
                                !q ||
                                lesson.section_name.toLowerCase().includes(q) ||
                                (lesson.items || []).some((item) =>
                                    (item.text || '').toLowerCase().includes(q) ||
                                    (item.link || '').toLowerCase().includes(q)
                                );

                            return matchesType && (matchesQuery || moduleMatches);
                        });

                        if (q && !moduleMatches && matchingLessons.length === 0) {
                            return null;
                        }

                        if (this.typeFilter !== 'all' && matchingLessons.length === 0) {
                            return null;
                        }

                        return {
                            ...mod,
                            visibleLessons: matchingLessons,
                        };
                    })
                    .filter(Boolean);
            },

            openDeleteModule(mod) {
                this.deleteType = 'module';
                this.targetItem = mod;
                this.showDeleteModal = true;
            },

            openDeleteLesson(lesson, mod) {
                this.deleteType = 'lesson';
                this.targetItem = {
                    ...lesson,
                    title: lesson.section_name,
                    moduleId: mod.id,
                };
                this.showDeleteModal = true;
            },

            closeDeleteModal() {
                this.showDeleteModal = false;
                this.deleteType = null;
                this.targetItem = null;
            },

            get deleteActionUrl() {
                if (!this.targetItem) return '#';
                if (this.deleteType === 'module') {
                    return `${this.contentBaseUrl}/${this.targetItem.id}`;
                }
                return `${this.contentBaseUrl}/lessons/${this.targetItem.id}`;
            },

            confirmDelete() {
                if (!this.targetItem) return;
                this.$refs.deleteForm.submit();
            }
        }"
        @keydown.escape.window="closeDeleteModal()"
    >
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                class="fixed top-4 right-5 z-[99999] w-full max-w-sm">
                <div class="relative">
                    <button @click="show = false" class="absolute top-3 right-3 z-10 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        ✕
                    </button>

                    <x-ui.alert variant="success" title="" message="{{ session('success') }}" />
                </div>
            </div>
        @endif

        <!-- Top Page Header -->
        <div class="mb-5 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <span>Courses</span>
                    <span>/</span>
                    <span>Course Content Modules</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    {{ $courseName }}
                </h1>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                    Manage content modules, module lessons, and attached items.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '#' }}"
                    onclick="if (window.history.length > 1 && document.referrer) { event.preventDefault(); window.history.back(); }"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    <span>Back</span>
                </a>

                @can('course.edit')
                    <a href="{{ role_route('role.courses.contents.create', ['course' => $courseId]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100">
                        <span>+ Add Content Module</span>
                    </a>
                @endcan
            </div>
        </div>
     

        <!-- Delete Form -->
        <form x-ref="deleteForm" :action="deleteActionUrl" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

        <!-- Delete Confirmation Modal -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[99999]">
            <div class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px] transition-opacity" @click="closeDeleteModal()"></div>

            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div class="w-full max-w-md overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div class="p-6">
                        <div class="flex items-start gap-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600 dark:bg-red-950/60 dark:text-red-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold text-slate-900 dark:text-white"
                                    x-text="deleteType === 'module' ? 'Delete Content Module' : 'Delete Module Lesson'">
                                </h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                                    This will permanently remove
                                    <span class="font-medium text-slate-900 dark:text-slate-200"
                                        x-text="targetItem ? (targetItem.name || targetItem.title) : ''"></span>.
                                    This action cannot be undone.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2.5">
                            <button type="button" @click="closeDeleteModal()"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                Cancel
                            </button>

                            <button type="button" @click="confirmDelete()"
                                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Modules & Module Lessons List -->
        <div class="space-y-4">
            <!-- Empty State -->
            <template x-if="filteredModules.length === 0">
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900">
                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-lg bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h2 class="mt-3 text-sm font-semibold text-slate-900 dark:text-white"
                        x-text="modules.length === 0 ? 'No content modules yet' : 'No matching content found'">
                    </h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400"
                        x-text="modules.length === 0
                            ? 'Create a content module to organize module lessons, links, and downloadable files.'
                            : 'Try clearing your search query or switching the field type filter.'">
                    </p>
                    <div class="mt-4" x-show="modules.length === 0">
                        @can('course.edit')
                            <a :href="createContentUrl"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100">
                                <span>+ Add Content Module</span>
                            </a>
                        @endcan
                    </div>
                </div>
            </template>

            <template x-for="(mod, mIdx) in filteredModules" :key="mod.id">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">

                    <!-- Content Module Header -->
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-md border border-slate-200 bg-white px-1.5 text-xs font-semibold tabular-nums text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                                x-text="mIdx + 1">
                            </span>
                           
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-white"
                                x-text="mod.name">
                            </h2>
                            <span class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                                x-text="`${mod.visibleLessons.length} ${mod.visibleLessons.length === 1 ? 'Lesson' : 'Lessons'}`">
                            </span>
                        </div>

                        <!-- Module Actions -->
                        <div class="flex items-center gap-1.5">
                            @can('course.edit')
                                <a :href="`${contentBaseUrl}/${mod.id}/edit`"
                                    title="Edit Content Module"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>

                                <button type="button" @click="openDeleteModule(mod)"
                                    title="Delete Content Module"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:border-red-200 hover:bg-red-50 dark:border-slate-700 dark:bg-slate-900 dark:text-red-400 dark:hover:border-red-900/60 dark:hover:bg-red-950/40">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Delete</span>
                                </button>
                            @endcan
                        </div>
                    </div>

                    <!-- Module Lessons Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead class="border-b border-slate-200 bg-slate-50/40 dark:border-slate-800 dark:bg-slate-900/60">
                                <tr>
                                    <th class="w-14 px-5 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        #
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Module Lesson
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Field Types
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Items
                                    </th>
                                    <th class="px-5 py-2.5 text-right text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                <template x-if="mod.visibleLessons.length === 0">
                                    <tr>
                                        <td colspan="5" class="px-5 py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                                            No module lessons in this content module yet.
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="(lesson, lIdx) in mod.visibleLessons" :key="lesson.id">
                                    <tr class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                        <td class="w-14 px-5 py-3 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500"
                                            x-text="lIdx + 1">
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="text-sm font-medium text-slate-900 dark:text-slate-100"
                                                x-text="lesson.section_name">
                                            </div>
                                            <template x-if="lesson.items && lesson.items.length > 0">
                                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                                    <template x-for="(item, iIdx) in lesson.items.slice(0, 2)" :key="item.id || iIdx">
                                                        <span class="inline-flex items-center gap-1">
                                                            <span class="h-1 w-1 rounded-full bg-slate-400"></span>
                                                            <span x-text="item.text || item.link || item.file"></span>
                                                        </span>
                                                    </template>
                                                    <span x-show="lesson.items.length > 2"
                                                        class="text-slate-400"
                                                        x-text="`+${lesson.items.length - 2} more`">
                                                    </span>
                                                </div>
                                            </template>
                                        </td>

                                        <td class="px-4 py-3 text-xs">
                                            <div class="flex flex-wrap gap-1.5">
                                                <template x-if="!lesson.field_types || lesson.field_types.length === 0">
                                                    <span class="text-slate-400">—</span>
                                                </template>
                                                <template x-for="fType in lesson.field_types" :key="fType">
                                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-medium capitalize text-slate-700 dark:bg-slate-800 dark:text-slate-300"
                                                        x-text="fType">
                                                    </span>
                                                </template>
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-xs font-medium tabular-nums text-slate-600 dark:text-slate-400"
                                            x-text="`${lesson.items_count ?? (lesson.items ? lesson.items.length : 0)} ${(lesson.items_count ?? (lesson.items ? lesson.items.length : 0)) === 1 ? 'Item' : 'Items'}`">
                                        </td>

                                        <td class="px-5 py-3 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                @can('course.edit')
                                                    <a :href="`${contentBaseUrl}/${mod.id}/edit`"
                                                        title="Edit Module Lesson"
                                                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>

                                                    <button type="button" @click="openDeleteLesson(lesson, mod)"
                                                        title="Delete Module Lesson"
                                                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-500 transition hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-950/50 dark:hover:text-red-400">
                                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                </div>
            </template>
        </div>

        @if (isset($categories) && $categories instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="mt-5">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
@extends('backend.layouts.app')

@section('content')
    @php
        $role = request()->route('role');
        $courseId = $course->id;
        // $courseName = $course->name;
        $courseName = 'HLTAID011 • Provide First Aid & CPR';

        $contentModulesData = [
            [
                'id' => 1,
                'name' => 'Module 1: DRSABCD & Scene Assessment',
                'lessons' => [
                    [
                        'id' => 11,
                        'section_name' => 'Hazard Identification & Primary Survey',
                    ],
                    [
                        'id' => 12,
                        'section_name' => 'Calling Emergency Services (000 / 911)',
                    ],
                ],
            ],
        ];
    @endphp

    <div x-data="{
        modules: {{ \Illuminate\Support\Js::from($contentModulesData) }},
        contentBaseUrl: '/{{ $role }}/courses/{{ $courseId }}/contents',
    
        showDeleteModal: false,
        deleteType: null, // 'module' | 'lesson'
        targetItem: null,
    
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
    
        confirmDelete() {
            if (!this.targetItem) return;
    
            if (this.deleteType === 'module') {
                this.modules = this.modules.filter((m) => m.id !== this.targetItem.id);
            } else if (this.deleteType === 'lesson') {
                this.modules = this.modules.map((m) => {
                    if (m.id !== this.targetItem.moduleId) return m;
                    return {
                        ...m,
                        lessons: (m.lessons || []).filter((l) => l.id !== this.targetItem.id),
                    };
                });
            }
    
            this.closeDeleteModal();
        }
    }" @keydown.escape.window="closeDeleteModal()">
        <!-- Top Page Header -->
        <div
            class="mb-5 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900">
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
                    Manage content modules and module lessons.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="#back"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    <span>Back</span>
                </a>

                <a href=""
                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1968b2] px-3.5 py-2 text-sm font-medium text-white transition hover:bg-[#155b9d]">
                    <span>+ Add Module</span>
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
                                <h3 class="text-base font-semibold text-slate-900 dark:text-white"
                                    x-text="deleteType === 'module' ? 'Delete Content Module' : 'Delete Module Lesson'">
                                </h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                                    This will remove
                                    <span class="font-medium text-slate-900 dark:text-slate-200"
                                        x-text="targetItem ? (targetItem.name || targetItem.title) : ''"></span>
                                    from the preview list.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2.5">
                            <button type="button" @click="closeDeleteModal()"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                Cancel
                            </button>

                            <button type="button" @click="confirmDelete()"
                                class="inline-flex items-center justify-center rounded-lg bg-[#eb1d26] px-3.5 py-2 text-sm font-medium text-white transition hover:opacity-90">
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
            <template x-if="modules.length === 0">
                <div
                    class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">No content modules yet</h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                        Add a content module to start organizing lessons for this course.
                    </p>
                </div>
            </template>

            <template x-for="(mod, mIdx) in modules" :key="mod.id">
                <div
                    class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">

                    <!-- Content Module Header -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span
                                class="inline-flex h-6 min-w-6 items-center justify-center rounded-md border border-slate-200 bg-white px-1.5 text-xs font-semibold tabular-nums text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                                x-text="mIdx + 1">
                            </span>

                            <h2 class="text-sm font-semibold text-slate-900 dark:text-white" x-text="mod.name">
                            </h2>

                            <span
                                class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                                x-text="`${(mod.lessons || []).length} ${(mod.lessons || []).length === 1 ? 'Lesson' : 'Lessons'}`">
                            </span>
                        </div>

                        <!-- Module Actions -->
                        <div class="flex items-center gap-1.5">
                            <a href=""
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                <span> + Add Lesson</span>
                            </a>
                            <a :href="`${contentBaseUrl}/${mod.id}/edit`"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                <span>Edit</span>
                            </a>

                            <button type="button" @click="openDeleteModule(mod)"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-[#eb1d26] transition hover:border-red-200 hover:bg-red-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:bg-red-950/40">
                                <span>Delete</span>
                            </button>
                        </div>
                    </div>

                    <!-- Module Lessons Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead
                                class="border-b border-slate-200 bg-slate-50/40 dark:border-slate-800 dark:bg-slate-900/60">
                                <tr>
                                    <th class="w-14 px-5 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">#
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">Module
                                        Lesson</th>
                                    <th
                                        class="px-5 py-2.5 text-right text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                <template x-if="!mod.lessons || mod.lessons.length === 0">
                                    <tr>
                                        <td colspan="3"
                                            class="px-5 py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                                            No module lessons in this content module yet.
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="(lesson, lIdx) in (mod.lessons || [])" :key="lesson.id">
                                    <tr class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                        <td class="w-14 px-5 py-3 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500"
                                            x-text="lIdx + 1">
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="text-sm font-medium text-slate-900 dark:text-slate-100"
                                                x-text="lesson.section_name">
                                            </div>
                                        </td>

                                        <td class="px-5 py-3 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                <a href=""
                                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                                    <span> + Resourse</span>
                                                </a>
                                                <a :href="`${contentBaseUrl}/${mod.id}/edit`"
                                                    class="inline-flex items-center justify-center rounded-lg px-2 py-1 text-xs font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                                                    Edit
                                                </a>

                                                <button type="button" @click="openDeleteLesson(lesson, mod)"
                                                    class="inline-flex items-center justify-center rounded-lg px-2 py-1 text-xs font-medium text-[#eb1d26] transition hover:bg-red-50 dark:hover:bg-red-950/50">
                                                    Delete
                                                </button>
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
    </div>
@endsection

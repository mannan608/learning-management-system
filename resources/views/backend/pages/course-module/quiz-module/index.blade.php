@extends('backend.layouts.app')

@section('content')
    @php
        $role = request()->route('role') ?? 'admin';
        $courseId = $course->id ?? 1;
        $courseName = $course->name ?? 'Sample Course';

        $modulesCollection = isset($course->modules)
            ? ($course->modules instanceof \Illuminate\Pagination\AbstractPaginator
                ? $course->modules->getCollection()
                : collect($course->modules))
            : collect();

        $quizModulesData = $modulesCollection
            ->map(function ($module) {
                return [
                    'id' => $module->id,
                    'slug' => $module->slug,
                    'title' => $module->title,
                    'lessons' => collect($module->lessons ?? [])
                        ->map(function ($lesson) {
                            return [
                                'id' => $lesson->id,
                                'slug' => $lesson->slug ?? $lesson->id,
                                'title' => $lesson->title,
                                'type' => $lesson->type ?? 'quiz',
                                'duration' => $lesson->duration ?? null,
                            ];
                        })
                        ->values(),
                ];
            })
            ->values();

        // Fallback to dummy quiz modules with dummy lessons when empty
        if ($quizModulesData->isEmpty()) {
            $quizModulesData = collect([
                [
                    'id' => 1,
                    'slug' => 'core-concepts-quiz-module',
                    'title' => 'Core Concepts Quiz Module',
                    'lessons' => [
                        [
                            'id' => 101,
                            'slug' => 'fundamentals-quiz',
                            'title' => 'Fundamentals Check',
                            'type' => 'quiz',
                            'duration' => 15,
                        ],
                    ],
                ],
                [
                    'id' => 2,
                    'slug' => 'core-concepts-quiz-module-2',
                    'title' => 'Applied Assessment Module',
                    'lessons' => [
                        [
                            'id' => 102,
                            'slug' => 'fundamentals-quiz-2',
                            'title' => 'Scenario Practice Quiz',
                            'type' => 'quiz',
                            'duration' => 20,
                        ],
                        [
                            'id' => 103,
                            'slug' => 'fundamentals-quiz-2',
                            'title' => 'Scenario Practice Quiz',
                            'type' => 'quiz',
                            'duration' => 20,
                        ],
                    ],
                ],
            ]);
        }
    @endphp

    <div x-data="{
        modules: {{ \Illuminate\Support\Js::from($quizModulesData) }},
        moduleBaseUrl: {{ \Illuminate\Support\Js::from(url('/' . $role . '/courses/' . $courseId . '/modules')) }},
        lessonBaseUrl: {{ \Illuminate\Support\Js::from(url('/' . $role . '/courses/' . $courseId . '/lessons')) }},
        createQuizUrl: {{ \Illuminate\Support\Js::from(role_route('role.courses.quizzes.create', ['course' => $courseId])) }},
    
        showDeleteModal: false,
        deleteType: null, // 'module' | 'lesson'
        targetItem: null,
    
        openDeleteModule(module) {
            this.deleteType = 'module';
            this.targetItem = module;
            this.showDeleteModal = true;
        },
    
        openDeleteLesson(lesson, module) {
            this.deleteType = 'lesson';
            this.targetItem = {
                ...lesson,
                moduleSlug: module.slug,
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
                return `${this.moduleBaseUrl}/${this.targetItem.slug}`;
            }
            return `${this.lessonBaseUrl}/${this.targetItem.slug}`;
        },
    
        confirmDelete() {
            if (!this.targetItem) return;
            this.$refs.deleteForm.submit();
        }
    }" @keydown.escape.window="closeDeleteModal()">
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                class="fixed top-4 right-5 z-[99999] w-full max-w-sm">
                <div class="relative">
                    <button @click="show = false"
                        class="absolute top-3 right-3 z-10 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        ✕
                    </button>

                    <x-ui.alert variant="success" title="" message="{{ session('success') }}" />
                </div>
            </div>
        @endif

        <!-- Top Page Header -->
        <div
            class="mb-6 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <span>Courses</span>
                    <span>/</span>
                    <span>Quiz Modules</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    {{ $courseName }}
                </h1>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                    Manage quiz modules and course lessons.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '#' }}"
                    onclick="if (window.history.length > 1 && document.referrer) { event.preventDefault(); window.history.back(); }"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    <span>Back</span>
                </a>

                <a href="{{ role_route('role.courses.quizzes.create', ['course' => $courseId]) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100">
                    <span>+ Add Quiz Module</span>
                </a>
            </div>
        </div>

        <!-- Delete Form -->
        <form x-ref="deleteForm" :action="deleteActionUrl" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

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
                                    x-text="deleteType === 'module' ? 'Delete Quiz Module' : 'Delete Lesson'">
                                </h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                                    This will permanently remove
                                    <span class="font-medium text-slate-900 dark:text-slate-200"
                                        x-text="targetItem ? targetItem.title : ''"></span>.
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

        <!-- Quiz Modules & Lessons List -->
        <div class="space-y-4">
            <!-- Empty State -->
            <template x-if="modules.length === 0">
                <div
                    class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900">
                    <div
                        class="mx-auto flex h-11 w-11 items-center justify-center rounded-lg bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h2 class="mt-3 text-sm font-semibold text-slate-900 dark:text-white">
                        No quiz modules yet
                    </h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                        Get started by creating a quiz module and adding lessons to this course.
                    </p>
                    <div class="mt-4">
                        <a :href="createQuizUrl"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100">
                            <span>+ Create Quiz Module</span>
                        </a>
                    </div>
                </div>
            </template>

            <template x-for="(module, mIdx) in modules" :key="module.id">
                <div
                    class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">

                    <!-- Module Row Header -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span
                                class="inline-flex h-6 min-w-6 items-center justify-center rounded-md border border-slate-200 bg-white px-1.5 text-xs font-semibold tabular-nums text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                                x-text="mIdx + 1">
                            </span>
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-white" x-text="module.title">
                            </h2>
                            <span
                                class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                                x-text="`${module.lessons.length} ${module.lessons.length === 1 ? 'Lesson' : 'Lessons'}`">
                            </span>
                        </div>

                        <!-- Module Edit / Delete Actions -->
                        <div class="flex items-center gap-1.5">
                            @can('course.edit')
                                <a :href="`${moduleBaseUrl}/${module.slug}/edit`" title="Edit Module"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>

                                <button type="button" @click="openDeleteModule(module)" title="Delete Module"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:border-red-200 hover:bg-red-50 dark:border-slate-700 dark:bg-slate-900 dark:text-red-400 dark:hover:border-red-900/60 dark:hover:bg-red-950/40">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Delete</span>
                                </button>
                            @endcan
                        </div>
                    </div>

                    <!-- Lessons Table inside Module -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead
                                class="border-b border-slate-200 bg-slate-50/40 dark:border-slate-800 dark:bg-slate-900/60">
                                <tr>
                                    <th class="w-14 px-5 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        #
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Lesson Title
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Type
                                    </th>
                                    <th class="px-4 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Duration
                                    </th>
                                    <th
                                        class="px-5 py-2.5 text-right text-xs font-medium text-slate-500 dark:text-slate-400">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                <template x-if="module.lessons.length === 0">
                                    <tr>
                                        <td colspan="5"
                                            class="px-5 py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                                            No lessons added to this module yet.
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="(lesson, idx) in module.lessons" :key="lesson.id">
                                    <tr class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                        <td class="w-14 px-5 py-3 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500"
                                            x-text="idx + 1">
                                        </td>

                                        <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100"
                                            x-text="lesson.title">
                                        </td>

                                        <td class="px-4 py-3 text-xs">
                                            <span
                                                class="inline-flex items-center rounded-md bg-amber-100/90 px-2.5 py-1 font-semibold capitalize text-amber-800 dark:bg-amber-500/15 dark:text-amber-300"
                                                x-text="lesson.type + ' (2)'">
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-xs tabular-nums text-slate-600 dark:text-slate-400">
                                            <span x-text="lesson.duration ? `${lesson.duration} min` : '—'"></span>
                                        </td>

                                        <td class="px-5 py-3 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                @can('course.edit')
                                                    <a :href="`${lessonBaseUrl}/${lesson.slug}/edit`" title="Edit Lesson"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-success-500 bg-success-50 px-2.5 py-1.5 text-xs font-medium text-success-500 transition hover:bg-success-500 hover:text-white dark:border-success-500 ">
                                                        + Create Quiz
                                                    </a>

                                                    <a :href="`${lessonBaseUrl}/${lesson.slug}/edit`" title="Edit Lesson"
                                                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                                                        <svg class="size-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>

                                                    <button type="button" @click="openDeleteLesson(lesson, module)"
                                                        title="Delete Lesson"
                                                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-500 transition hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-950/50 dark:hover:text-red-400">
                                                        <svg class="size-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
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

        @if (isset($course->modules) && $course->modules instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="mt-5">
                {{ $course->modules->links() }}
            </div>
        @endif
    </div>
@endsection

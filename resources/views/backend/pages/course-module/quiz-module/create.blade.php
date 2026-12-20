@extends('backend.layouts.app')

@section('content')
    <form
        action="{{ role_route('role.courses.quizzes.store', ['course' => $course->id]) }}"
        method="POST"
        x-data="quizModuleBuilder()"
        class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8"
    >
        @csrf

        <!-- Top Page Header -->
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    Course Builder
                </span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                    Create Quiz Module
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Add a quiz module and build multiple lessons that can be added or removed dynamically.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            <!-- Left Column: Module Details + Dynamic Lessons -->
            <div class="space-y-6 lg:col-span-8">

                <!-- Module Details Card -->
                <div class="rounded-2xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                            Module Information
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Give your quiz module a clear title and optional overview.
                        </p>
                    </div>

                    <div class="space-y-5 p-6">
                        <x-form.input-text
                            name="title"
                            label="Quiz Module Name"
                            value="{{ old('title') }}"
                            placeholder="e.g., Week 1 Assessment & Core Concepts"
                        />

                        <div>
                            <label for="module_description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Module Description <span class="text-xs font-normal text-gray-400">(Optional)</span>
                            </label>
                            <textarea
                                id="module_description"
                                name="description"
                                rows="3"
                                placeholder="Briefly describe what learners will complete in this module..."
                                class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder-gray-500"
                            >{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Lessons Card -->
                <div class="rounded-2xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                                    Module Lessons
                                </h2>
                                <span
                                    class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                    x-text="`${lessons.length} ${lessons.length === 1 ? 'Lesson' : 'Lessons'}`"
                                ></span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                Add as many lessons as needed or remove any existing lesson.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="addLesson()"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-brand-500 focus:ring-2 focus:ring-brand-500/30 focus:outline-none"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Lesson
                        </button>
                    </div>

                    <div class="space-y-4 p-6">
                        <template x-for="(lesson, index) in lessons" :key="lesson.id">
                            <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-5 transition hover:border-gray-300 dark:border-gray-800 dark:bg-gray-950/60 dark:hover:border-gray-700">

                                <!-- Lesson Header -->
                                <div class="mb-4 flex items-center justify-between border-b border-gray-200/70 pb-3 dark:border-gray-800">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-600 text-xs font-bold text-white"
                                            x-text="index + 1"
                                        ></span>
                                        <div>
                                            <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                                Lesson <span x-text="index + 1"></span>
                                            </span>
                                            <span
                                                x-show="lesson.title"
                                                class="ml-2 text-xs text-gray-500 dark:text-gray-400"
                                                x-text="`— ${lesson.title}`"
                                            ></span>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        @click="removeLesson(lesson.id)"
                                        x-show="lessons.length > 1"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50 dark:border-red-900/50 dark:bg-gray-900 dark:text-red-400 dark:hover:bg-red-950/50"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Remove
                                    </button>
                                </div>

                                <!-- Lesson Fields -->
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">

                                    <!-- Lesson Title -->
                                    <div class="sm:col-span-7">
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">
                                            Lesson Title
                                        </label>
                                        <input
                                            type="text"
                                            :name="`lessons[${index}][title]`"
                                            x-model="lesson.title"
                                            placeholder="Enter lesson title..."
                                            required
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500"
                                        >
                                    </div>

                                    <!-- Lesson Type -->
                                    <div class="sm:col-span-5">
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">
                                            Lesson Type
                                        </label>
                                        <select
                                            :name="`lessons[${index}][type]`"
                                            x-model="lesson.type"
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 transition outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        >
                                            <option value="quiz">Quiz Assessment</option>
                                            <option value="lesson">Study Lesson</option>
                                            <option value="assignment">Practical Task</option>
                                        </select>
                                    </div>

                                    <!-- Duration -->
                                    <div class="sm:col-span-6">
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">
                                            Duration (Minutes)
                                        </label>
                                        <input
                                            type="number"
                                            min="1"
                                            :name="`lessons[${index}][duration]`"
                                            x-model.number="lesson.duration"
                                            placeholder="e.g., 15"
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500"
                                        >
                                    </div>

                                    <!-- Passing Score -->
                                    <div class="sm:col-span-6">
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">
                                            Pass Mark (%)
                                        </label>
                                        <input
                                            type="number"
                                            min="0"
                                            max="100"
                                            :name="`lessons[${index}][pass_mark]`"
                                            x-model.number="lesson.pass_mark"
                                            placeholder="e.g., 70"
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500"
                                        >
                                    </div>

                                    <!-- Lesson Summary / Instructions -->
                                    <div class="sm:col-span-12">
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">
                                            Lesson Notes / Instructions
                                        </label>
                                        <textarea
                                            :name="`lessons[${index}][summary]`"
                                            x-model="lesson.summary"
                                            rows="2"
                                            placeholder="Key topics or instructions for this lesson..."
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-800 placeholder-gray-400 transition outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500"
                                        ></textarea>
                                    </div>

                                </div>
                            </div>
                        </template>

                        <!-- Bottom Add Lesson Button -->
                        <button
                            type="button"
                            @click="addLesson()"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-dashed border-gray-300 bg-white py-3 text-sm font-semibold text-gray-700 transition hover:border-brand-400 hover:bg-brand-50/40 hover:text-brand-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-brand-500 dark:hover:bg-brand-500/10 dark:hover:text-brand-400"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Another Lesson
                        </button>
                    </div>
                </div>

            </div>

            <!-- Right Column: Sticky Summary & Save Action -->
            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-xs dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                        Module Overview
                    </h3>

                    <div class="divide-y divide-gray-100 text-sm dark:divide-gray-800">
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-gray-500 dark:text-gray-400">Total Lessons</span>
                            <span class="font-semibold text-gray-900 dark:text-white" x-text="lessons.length"></span>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-gray-500 dark:text-gray-400">Estimated Time</span>
                            <span class="font-semibold text-gray-900 dark:text-white" x-text="`${totalDuration()} mins`"></span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-500 focus:ring-2 focus:ring-brand-500/30 focus:outline-none"
                    >
                        Create Quiz Module
                    </button>
                </div>
            </div>

        </div>
    </form>

    <script>
        function quizModuleBuilder() {
            return {
                nextId: 2,
                lessons: [
                    {
                        id: 1,
                        title: '',
                        type: 'quiz',
                        duration: 15,
                        pass_mark: 70,
                        summary: ''
                    }
                ],
                addLesson() {
                    this.lessons.push({
                        id: this.nextId++,
                        title: '',
                        type: 'quiz',
                        duration: 15,
                        pass_mark: 70,
                        summary: ''
                    });
                },
                removeLesson(id) {
                    if (this.lessons.length > 1) {
                        this.lessons = this.lessons.filter((lesson) => lesson.id !== id);
                    }
                },
                totalDuration() {
                    return this.lessons.reduce((sum, lesson) => sum + (Number(lesson.duration) || 0), 0);
                }
            };
        }
    </script>
@endsection
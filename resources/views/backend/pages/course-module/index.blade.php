@extends('backend.layouts.app')

@section('content')
@php
    $courses = collect([
        (object) ['id' => 1, 'name' => 'Full-Stack Laravel Development', 'status' => 'active', 'content_count' => 8, 'quiz_count' => 3],
        (object) ['id' => 2, 'name' => 'UI/UX Design Fundamentals', 'status' => 'active', 'content_count' => 5, 'quiz_count' => 2],
        (object) ['id' => 3, 'name' => 'JavaScript Essentials', 'status' => 'inactive', 'content_count' => 4, 'quiz_count' => 1],
    ]);

    $selectedCourseId = request('course_id', 1); // Defaults to course 1 so both states are easy to preview
    $selectedCourse = $courses->firstWhere('id', (int) $selectedCourseId);
    $contentCount = $selectedCourse->content_count ?? 0;
    $quizCount = $selectedCourse->quiz_count ?? 0;
@endphp

<div class="mx-auto max-w-5xl space-y-8">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Course Modules</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Select a course to manage its Content Modules and Quiz Modules.
        </p>
    </div>

    {{-- Step 1: Select Course --}}
    <form method="GET" action="{{ url()->current() }}"
        class="flex flex-wrap items-end gap-4 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <div class="min-w-64 flex-1">
            <label for="course_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Select Course
            </label>
            <select id="course_id" name="course_id"
                class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
                <option value="">— Choose a course —</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected($selectedCourse?->id === $course->id)>
                        {{ $course->name }} {{ $course->status === 'inactive' ? '(Inactive)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit"
            class="rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-700">
            Continue
        </button>
    </form>

    @if ($selectedCourse)
        {{-- Step 2: Choose Module Type --}}
        <div>
            <p class="mb-4 text-sm font-medium text-gray-600 dark:text-gray-400">
                Modules for <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedCourse->name }}</span>
            </p>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <a href="#"
                    class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-6 transition hover:border-brand-500 hover:shadow-theme-md dark:border-gray-800 dark:bg-gray-900">
                    <div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                            <iconify-icon icon="lucide:book-open" class="text-2xl"></iconify-icon>
                        </div>
                        <h2 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">Content Module</h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Create learning modules with multiple lessons, reading content and video links.
                        </p>
                        <p class="mt-3 text-xs font-medium text-brand-600 dark:text-brand-400">
                            {{ $contentCount }} {{ \Illuminate\Support\Str::plural('module', $contentCount) }}
                        </p>
                    </div>
                    <span class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-brand-600 group-hover:gap-3 dark:text-brand-400">
                        Manage Content Modules
                        <iconify-icon icon="lucide:arrow-right"></iconify-icon>
                    </span>
                </a>

                <a href="#"
                    class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-6 transition hover:border-secondary-500 hover:shadow-theme-md dark:border-gray-800 dark:bg-gray-900">
                    <div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-50 text-secondary-700 dark:bg-secondary-500/15 dark:text-secondary-400">
                            <iconify-icon icon="lucide:clipboard-check" class="text-2xl"></iconify-icon>
                        </div>
                        <h2 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">Quiz Module</h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Create assessment modules with multiple quiz lessons, passing scores and attempt limits.
                        </p>
                        <p class="mt-3 text-xs font-medium text-secondary-700 dark:text-secondary-400">
                            {{ $quizCount }} {{ \Illuminate\Support\Str::plural('module', $quizCount) }}
                        </p>
                    </div>
                    <span class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-secondary-700 group-hover:gap-3 dark:text-secondary-400">
                        Manage Quiz Modules
                        <iconify-icon icon="lucide:arrow-right"></iconify-icon>
                    </span>
                </a>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-900">
            Choose a course above to continue.
        </div>
    @endif
</div>
@endsection
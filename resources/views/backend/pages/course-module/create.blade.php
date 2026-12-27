
@extends('backend.layouts.app')

@section('content')

@php
    $moduleType = $moduleType ?? 'content';

    $isQuiz = $moduleType === 'quiz';

    $pageTitle = $isQuiz ? 'Create Quiz Module' : 'Create Content Module';

    $storeRoute = $isQuiz
        ? 'role.courses.quizzes.store'
        : 'role.courses.contents.store';
@endphp

<form action="{{ role_route($storeRoute, ['course' => $course]) }}"
    method="POST">

    @csrf

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- Page Header --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">

            <div class="flex items-center gap-3">

                <span class="flex h-11 w-11 items-center justify-center rounded-xl
                    {{ $isQuiz ? 'bg-purple-50 text-purple-600' : 'bg-brand-50 text-brand-600' }}">

                    <iconify-icon icon="{{ $isQuiz ? 'lucide:clipboard-check' : 'lucide:book-open' }}"
                        class="text-xl">
                    </iconify-icon>

                </span>

                <div>
                    <h1 class="text-xl font-semibold text-slate-900 dark:text-white">
                        {{ $pageTitle }}
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Add a module and organize its lessons.
                    </p>
                </div>

            </div>

            <p class="mt-4 text-sm font-medium text-brand-600">
                {{ $course->name }}
            </p>

        </div>

        {{-- Module Builder --}}
        <div x-data="courseModuleBuilder()"
            class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">

            {{-- Module Type (Fixed) --}}
            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                    Module Type
                </label>

                <div class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold
                    {{ $isQuiz
                        ? 'bg-purple-50 text-purple-700 dark:bg-purple-500/10 dark:text-purple-400'
                        : 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' }}">

                    <iconify-icon icon="{{ $isQuiz ? 'lucide:clipboard-check' : 'lucide:book-open' }}">
                    </iconify-icon>

                    {{ $isQuiz ? 'Quiz Module' : 'Content Module' }}

                </div>
            </div>

            {{-- Module Title --}}
            <div class="mb-6">

                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                    Module Name <span class="text-red-500">*</span>
                </label>

                <input type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Enter module name"
                    required
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none placeholder:text-neutral-400 focus:border-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                @error('title')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

            </div>

            {{-- Lessons Header --}}
            <div class="mb-4 flex items-center justify-between">

                <div>
                    <h2 class="text-base font-semibold text-slate-800 dark:text-white">
                        Module Lessons
                    </h2>

                    <p class="text-sm text-slate-500">
                        Add multiple lessons to this module.
                    </p>
                </div>

                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600"
                    x-text="lessons.length + ' Lessons'">
                </span>

            </div>

            {{-- Empty State --}}
            <template x-if="lessons.length === 0">

                <div class="rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 p-10 text-center dark:border-slate-700 dark:bg-slate-800/50">

                    <iconify-icon icon="lucide:layers"
                        class="mb-3 text-3xl text-slate-400">
                    </iconify-icon>

                    <h3 class="font-semibold text-slate-700 dark:text-white">
                        No lessons added yet
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Start by adding your first lesson.
                    </p>

                    <button type="button"
                        @click="addLesson()"
                        class="mt-4 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-700">

                        + Add First Lesson

                    </button>

                </div>

            </template>

            {{-- Lesson List --}}
            <div class="space-y-3">

                <template x-for="(lesson, index) in lessons" :key="lesson.id">

                    <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">

                        <div class="flex items-center justify-between gap-3">

                            <div class="flex items-center gap-3">

                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-sm font-semibold text-brand-600"
                                    x-text="index + 1">
                                </span>

                                <span class="text-sm font-semibold text-slate-700 dark:text-white">
                                    Lesson <span x-text="index + 1"></span>
                                </span>

                            </div>

                            <button type="button"
                                @click="removeLesson(lesson.id)"
                                class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">

                                Remove

                            </button>

                        </div>

                        <div class="mt-4">

                            <label class="mb-2 block text-sm font-medium text-slate-600 dark:text-slate-300">
                                Lesson Name <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                :name="`lessons[${index}][title]`"
                                x-model="lesson.title"
                                placeholder="Enter lesson name"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none placeholder:text-neutral-500 focus:border-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                        </div>

                    </div>

                </template>

            </div>

            {{-- Add Lesson Button --}}
            <div x-show="lessons.length > 0" class="mt-5">

                <button type="button"
                    @click="addLesson()"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-success-500 bg-success-50 px-4 py-3 text-sm font-semibold text-success-600 transition hover:bg-success-100 dark:bg-slate-800">

                    + Add Another Lesson

                </button>

            </div>

            {{-- Validation --}}
            @error('lessons')
                <p class="mt-3 text-sm text-red-500">{{ $message }}</p>
            @enderror

            @foreach($errors->get('lessons.*') as $messages)
                @foreach($messages as $message)
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @endforeach
            @endforeach

            {{-- Actions --}}
            <div class="mt-6 flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row dark:border-slate-700">

                <a href="{{ url()->previous() }}"
                    class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">

                    Cancel

                </a>

                <button type="submit"
                    :disabled="lessons.length === 0"
                    class="rounded-lg bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50">

                    Save Module

                </button>

            </div>

        </div>

    </div>

</form>

@endsection

@push('scripts')
<script>
    function courseModuleBuilder() {
        return {
            lessons: [],
            nextId: 1,

            addLesson() {
                this.lessons.push({
                    id: this.nextId++,
                    title: '',
                });
            },

            removeLesson(id) {
                this.lessons = this.lessons.filter(
                    lesson => lesson.id !== id
                );
            },
        };
    }
</script>
@endpush

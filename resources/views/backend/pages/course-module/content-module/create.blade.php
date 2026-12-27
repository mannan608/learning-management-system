
@extends('backend.layouts.app')

@section('content')

    <form action="{{ role_route('role.courses.contents.store', ['course' => $course]) }}"
        method="POST">

        @csrf

        <div class="mx-auto max-w-5xl space-y-6">

            {{-- Page Header --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h1 class="text-xl font-semibold text-slate-900 dark:text-white">
                    Create Content Module
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Add a module and organize its lessons.
                </p>

                <p class="mt-2 text-sm font-medium text-brand-600">
                    {{ $course->name }}
                </p>
            </div>

            {{-- Module Builder --}}
            <div x-data="courseModuleBuilder()"
                class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">

                {{-- Module Name --}}
                <div class="mb-6">
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Course Module Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter course module name"
                        required
                        class="w-full rounded-lg border placeholder:text-neutral-400 border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                    @error('name')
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
                                    :name="`lessons[${index}][name]`"
                                    x-model="lesson.name"
                                    placeholder="Enter lesson name"
                                    required
                                    class="w-full rounded-lg placeholder:text-neutral-500 border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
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

                {{-- Actions --}}
                <div class="mt-6 flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row dark:border-slate-700">

                    <a href="{{ url()->previous() }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">
                        Cancel
                    </a>

                    <button type="submit"
                        x-show="lessons.length > 0"
                        class="rounded-lg bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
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
                    name: '',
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

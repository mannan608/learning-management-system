@php
    $isQuiz = ($moduleType ?? 'content') === 'quiz';
    $storeRoute = $isQuiz ? 'role.courses.quizzes.store' : 'role.courses.contents.store';
    $updateRoute = $isQuiz ? 'role.courses.quizzes.update' : 'role.courses.contents.update';
    $indexRoute = $isQuiz ? 'role.courses.quizzes.index' : 'role.courses.contents.index';
    $lessons = old('lessons', isset($module) ? $module->lessons->map(fn($l) => [
        'id' => $l->id,
        'title' => $l->title,
        'status' => $l->status,
        'order' => $l->order,
    ])->all() : []);
@endphp

<div class="mx-auto max-w-4xl space-y-6"
    x-data="{
        lessons: {{ \Illuminate\Support\Js::from($lessons) }},
        addLesson() { this.lessons.push({ title: '', status: true, order: this.lessons.length }); },
        removeLesson(index) { this.lessons.splice(index, 1); }
    }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                {{ isset($module) ? 'Edit' : 'Create' }} {{ $isQuiz ? 'Quiz' : 'Content' }} Module
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $course->name }}</p>
        </div>
        <a href="{{ role_route($indexRoute, ['course' => $course]) }}"
            class="rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
            Back
        </a>
    </div>

    <form method="POST"
        action="{{ isset($module) ? role_route($updateRoute, ['course' => $course, 'module' => $module]) : role_route($storeRoute, ['course' => $course]) }}"
        class="space-y-6 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @if (isset($module)) @method('PUT') @endif

        <x-form.input-text name="title" label="Module Title" :value="old('title', $module->title ?? '')" required />
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
            <textarea name="description" rows="3"
                class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-950 dark:text-white">{{ old('description', $module->description ?? '') }}</textarea>
        </div>
        <x-form.input-text name="order" type="number" label="Order" :value="old('order', $module->order ?? 0)" />

        <div class="space-y-4 border-t border-gray-100 pt-5 dark:border-gray-800">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Lessons</h2>
                <button type="button" @click="addLesson()"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-700">
                    <iconify-icon icon="lucide:plus"></iconify-icon> Add Lesson
                </button>
            </div>

            <template x-for="(lesson, index) in lessons" :key="index">
                <div class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 p-4 sm:grid-cols-12 dark:border-gray-700">
                    <input type="hidden" :name="`lessons[${index}][id]`" x-bind:value="lesson.id || ''">
                    <div class="sm:col-span-7">
                        <label class="mb-1 block text-xs font-medium text-gray-600">Lesson Title</label>
                        <input type="text" :name="`lessons[${index}][title]`" x-model="lesson.title" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-950 dark:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-medium text-gray-600">Order</label>
                        <input type="number" :name="`lessons[${index}][order]`" x-model="lesson.order"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-950 dark:text-white">
                    </div>
                    <div class="flex items-end gap-3 sm:col-span-3">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600">
                            <input type="hidden" :name="`lessons[${index}][status]`" value="0">
                            <input type="checkbox" :name="`lessons[${index}][status]`" value="1" x-model="lesson.status">
                            Active
                        </label>
                        <button type="button" @click="removeLesson(index)"
                            class="ml-auto rounded-lg border border-error-200 px-2.5 py-1.5 text-xs text-error-600 hover:bg-error-50">
                            Remove
                        </button>
                    </div>
                </div>
            </template>

            <p x-show="lessons.length === 0" class="text-sm text-gray-500">No lessons added yet.</p>
        </div>

        <div class="flex justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
            <a href="{{ role_route($indexRoute, ['course' => $course]) }}"
                class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-700 dark:border-gray-700 dark:text-gray-300">Cancel</a>
            <button type="submit"
                class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Save Module</button>
        </div>
    </form>
</div>

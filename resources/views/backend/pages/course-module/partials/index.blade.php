@php
    $isQuiz = ($moduleType ?? 'content') === 'quiz';
    $createRoute = $isQuiz ? 'role.courses.quizzes.create' : 'role.courses.contents.create';
    $editRoute = $isQuiz ? 'role.courses.quizzes.edit' : 'role.courses.contents.edit';
    $destroyRoute = $isQuiz ? 'role.courses.quizzes.destroy' : 'role.courses.contents.destroy';
@endphp
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                {{ $isQuiz ? 'Quiz Modules' : 'Content Modules' }}
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $course->name }}</p>
        </div>
        <a href="{{ role_route($createRoute, ['course' => $course]) }}"
            class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-700">
            <iconify-icon icon="lucide:plus"></iconify-icon>
            Add {{ $isQuiz ? 'Quiz' : 'Content' }} Module
        </a>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        @forelse ($modules as $module)
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 p-5 last:border-0 dark:border-gray-800">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h2 class="font-medium text-gray-900 dark:text-white">{{ $module->title }}</h2>
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $module->isActive() ? 'bg-success-50 text-success-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $module->isActive() ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $module->lessons->count() }} {{ Str::plural('lesson', $module->lessons->count()) }}
                        @if ($module->description) &bull; {{ $module->description }} @endif
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ role_route($editRoute, ['course' => $course, 'module' => $module]) }}"
                        class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                        Edit
                    </a>
                    <form method="POST" action="{{ role_route($destroyRoute, ['course' => $course, 'module' => $module]) }}"
                        onsubmit="return confirm('Delete this module and its lessons?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-error-200 px-3 py-1.5 text-sm text-error-600 hover:bg-error-50">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-gray-500 dark:text-gray-400">
                No {{ $isQuiz ? 'quiz' : 'content' }} modules yet. Create the first one to start building this course.
            </div>
        @endforelse
    </div>

    {{ $modules->links() }}
</div>

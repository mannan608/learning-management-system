@extends('backend.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Toast Notification --}}
    @if (session('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 4000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-4 right-5 z-[99999] w-full max-w-sm"
            role="status"
            aria-live="polite"
        >
            <div class="relative rounded-xl border border-emerald-200/80 dark:border-emerald-800/60 bg-white dark:bg-gray-900 shadow-lg pr-9">
                <button
                    type="button"
                    @click="show = false"
                    aria-label="Dismiss notification"
                    class="absolute top-3 right-3 inline-flex items-center justify-center rounded-md p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                >
                    <span class="iconify w-4 h-4" data-icon="lucide:x"></span>
                </button>

                <x-ui.alert variant="success" title="" message="{{ session('success') }}" />
            </div>
        </div>
    @endif

    @if (session('error'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-4 right-5 z-[99999] w-full max-w-sm"
            role="alert"
            aria-live="assertive"
        >
            <div class="relative rounded-xl border border-red-200/80 dark:border-red-800/60 bg-white dark:bg-gray-900 shadow-lg pr-9">
                <button
                    type="button"
                    @click="show = false"
                    aria-label="Dismiss notification"
                    class="absolute top-3 right-3 inline-flex items-center justify-center rounded-md p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                >
                    <span class="iconify w-4 h-4" data-icon="lucide:x"></span>
                </button>

                <x-ui.alert variant="error" title="" message="{{ session('error') }}" />
            </div>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                Quiz Management
            </h1>
            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                Create, organize, and publish quizzes and their questions.
            </p>
        </div>

        <a
            href="{{ role_route('role.quizzes.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-950 transition-colors"
        >
            <span class="iconify w-4 h-4" data-icon="lucide:plus"></span>
            <span>Create New Quiz</span>
        </a>
    </div>

    {{-- Quizzes Table --}}
    @include('backend.pages.quizzes.table', ['items' => $quizzes])

</div>
@endsection
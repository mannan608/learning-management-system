
@extends('backend.layouts.app')

@section('content')

@php
    $palette = [
        [
            'icon' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
            'accent' => 'text-brand-600 dark:text-brand-400',
            'focus' => 'peer-checked:border-brand-500 peer-checked:ring-brand-500/30',
        ],
        [
            'icon' => 'bg-secondary-50 text-secondary-700 dark:bg-secondary-500/15 dark:text-secondary-400',
            'accent' => 'text-secondary-700 dark:text-secondary-400',
            'focus' => 'peer-checked:border-secondary-500 peer-checked:ring-secondary-500/30',
        ],
    ];
@endphp

<form method="POST"
      action="{{ url()->current() }}"
      class="mx-auto max-w-5xl space-y-8">

    @csrf

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
            Course Modules
        </h1>

        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Select a course and module type to continue.
        </p>
    </div>

    {{-- Step 1: Select Course --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">

        <label for="course_id"
               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Select Course <span class="text-red-500">*</span>
        </label>

        <div class="flex flex-wrap items-start gap-4">

            <div class="min-w-64 flex-1">

                <select
                    id="course_id"
                    name="course_id"
                    class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white"
                >
                    <option value="">— Choose a course —</option>

                    @foreach ($courses as $course)
                        <option
                            value="{{ $course->id }}"
                            @selected(old('course_id', $selectedCourse?->id) == $course->id)
                        >
                            {{ $course->name }}
                            {{ $course->status === 'inactive' ? '(Inactive)' : '' }}
                        </option>
                    @endforeach

                </select>

                @error('course_id')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>

        </div>
    </div>

    {{-- Step 2: Choose Module Type (Always Visible) --}}
    <div>

        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                Select Module Type
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Choose what you want to manage.
            </p>

            @error('module_type')
                <p class="mt-2 text-sm text-red-500">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            @foreach ($moduleTypes as $value => $type)

                @php
                    $style = $palette[$loop->index % count($palette)];
                @endphp

                <label class="cursor-pointer">

                    <input
                        type="radio"
                        name="module_type"
                        value="{{ $value }}"
                        class="peer sr-only"
                        @checked(old('module_type') === $value)
                    >

                    <div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-white p-6 ring-1 ring-transparent transition hover:border-gray-300 peer-checked:shadow-theme-md dark:border-gray-800 dark:bg-gray-900 {{ $style['focus'] }}">

                        <div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $style['icon'] }}">
                                <iconify-icon
                                    icon="{{ $type['icon'] }}"
                                    class="text-2xl">
                                </iconify-icon>
                            </div>

                            <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">
                                {{ $type['label'] }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                {{ $type['description'] }}
                            </p>

                        </div>

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-medium {{ $style['accent'] }}">

                            Manage {{ \Illuminate\Support\Str::plural($type['label']) }}

                            <iconify-icon icon="lucide:arrow-right"></iconify-icon>

                        </span>

                    </div>

                </label>

            @endforeach

        </div>
    </div>

    {{-- Continue Button --}}
    <div class="flex justify-end border-t border-gray-200 pt-6 dark:border-gray-800">

        <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700"
        >
            Continue

            <iconify-icon icon="lucide:arrow-right"></iconify-icon>
        </button>

    </div>

</form>

@endsection

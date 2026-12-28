@extends('backend.layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ url()->previous() }}"
               class="text-sm font-medium text-brand-600">
                ← Back
            </a>

            <h1 class="mt-2 text-2xl font-bold text-neutral-900">
                Quiz Lesson Builder
            </h1>

            <p class="mt-1 text-sm text-neutral-500">
                {{ $module->title }} / {{ $lesson->title }}
            </p>
        </div>

       
    </div>

    {{-- Lesson HTML editor --}}
    <form method="POST"
          action="{{ role_route('role.courses.lessons.page.update', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
          class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm">

        @csrf
        @method('PUT')

        <div class="flex flex-col justify-between gap-3 border-b border-neutral-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-neutral-900">
                    <span class="mr-2 inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                        01
                    </span>
                    Custom HTML Lesson Page
                </h2>

                <p class="mt-1 text-sm text-neutral-500">
                    Build a unique page for this lesson using HTML and Tailwind classes.
                </p>
            </div>

            <select name="status"
                    class="rounded-xl border border-neutral-300 px-4 py-2.5 text-sm">
                <option value="draft"
                    @selected(old('status', $page?->status ?? 'draft') === 'draft')>
                    Draft
                </option>

                <option value="published"
                    @selected(old('status', $page?->status ?? 'draft') === 'published')>
                    Published
                </option>
            </select>
        </div>

        <div class="p-5">
            <label class="mb-2 block text-sm font-semibold text-neutral-700">
                HTML Content
            </label>

            <textarea name="content"
                      rows="24"
                      spellcheck="false"
                      placeholder="<div class='space-y-6'>&#10;    <section class='rounded-2xl bg-white p-6'>&#10;        <h2 class='text-2xl font-bold'>Important Instructions</h2>&#10;        <p>Write your lesson content here.</p>&#10;    </section>&#10;</div>"
                      class="w-full rounded-xl border border-neutral-300 bg-neutral-950 p-5 font-mono text-sm leading-6 text-green-300 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">{{ old('content', $page?->content) }}</textarea>

            @error('content')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <p class="mt-2 text-xs text-neutral-500">
                You can use HTML and Tailwind utility classes. Save your page before previewing it.
            </p>
        </div>

        <div class="flex justify-end border-t border-neutral-100 bg-neutral-50 p-5">
            <button type="submit"
                    class="rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-700">
                Save Lesson Page
            </button>
        </div>
    </form>

</div>
@endsection

@extends('backend.layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Edit student</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $student->user?->name }}</p>
            </div>
            <a href="{{ role_route('role.students.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm dark:border-gray-700">Back to students</a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-600 dark:text-gray-300">Student ID: {{ $student->student_id ?: '—' }}</p>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $student->user?->email }}</p>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">The edit form can be added here.</p>
        </div>
    </div>
@endsection

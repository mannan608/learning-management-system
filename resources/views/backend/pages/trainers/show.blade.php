@extends('backend.layouts.app')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $trainer->name }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $trainer->email }}</p>
        </div>
        <div class="flex gap-2">
            @if (auth()->user()->can('trainer.edit'))
                <a href="{{ role_route('role.trainers.edit', ['trainer' => $trainer]) }}"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Edit</a>
            @endif
            <a href="{{ role_route('role.trainers.index') }}"
                class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-700 dark:border-gray-700 dark:text-gray-300">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Account Details</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd>{{ $trainer->phone ?: '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd>{{ ucfirst($trainer->status) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Role</dt><dd>{{ $trainer->roles->pluck('name')->join(', ') }}</dd></div>
            </dl>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Assigned Courses</h2>
            @forelse ($trainer->teachingCourses as $course)
                <div class="border-b border-gray-100 py-2 text-sm last:border-0 dark:border-gray-800">{{ $course->name }}</div>
            @empty
                <p class="text-sm text-gray-500">No courses assigned yet.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Assigned Slots</h2>
        @forelse ($trainer->slotTeachers as $pivot)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2 text-sm last:border-0 dark:border-gray-800">
                <span>{{ $pivot->courseSlot?->course?->name }} — {{ $pivot->courseSlot?->title }}</span>
                <span class="text-gray-500">{{ optional($pivot->courseSlot?->training_date)->format('d M Y') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-500">No slots assigned yet.</p>
        @endforelse
    </div>
</div>
@endsection

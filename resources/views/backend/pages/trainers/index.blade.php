@extends('backend.layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Trainers</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage trainer accounts and course assignments.</p>
        </div>
        @if (auth()->user()->can('trainer.create'))
            <a href="{{ role_route('role.trainers.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-700">
                <iconify-icon icon="lucide:plus"></iconify-icon> Add Trainer
            </a>
        @endif
    </div>

    <form method="GET" action="{{ role_route('role.trainers.index') }}"
        class="flex flex-wrap items-end gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <div class="min-w-56 flex-1">
            <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email or phone"
                class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-950 dark:text-white">
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Status</label>
            <select name="status"
                class="rounded-lg border border-gray-200 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-950 dark:text-white">
                <option value="">All</option>
                @foreach (['active', 'inactive', 'suspended'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Filter</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-950">
                    <tr>
                        <th class="px-5 py-3">Trainer</th>
                        <th class="px-5 py-3">Contact</th>
                        <th class="px-5 py-3">Assigned Courses</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($trainers as $trainer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-5 py-3 font-medium text-gray-900 dark:text-white">{{ $trainer->name }}</td>
                            <td class="px-5 py-3 text-gray-600 dark:text-gray-400">
                                <div>{{ $trainer->email }}</div>
                                @if ($trainer->phone) <div class="text-xs">{{ $trainer->phone }}</div> @endif
                            </td>
                            <td class="px-5 py-3 text-gray-600 dark:text-gray-400">
                                {{ $trainer->teachingCourses->pluck('name')->join(', ') ?: '—' }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $trainer->status === 'active' ? 'bg-success-50 text-success-700' : 'bg-warning-50 text-warning-700' }}">
                                    {{ ucfirst($trainer->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ role_route('role.trainers.show', ['trainer' => $trainer]) }}"
                                        class="text-brand-600 hover:underline">View</a>
                                    @if (auth()->user()->can('trainer.edit'))
                                        <a href="{{ role_route('role.trainers.edit', ['trainer' => $trainer]) }}"
                                            class="text-brand-600 hover:underline">Edit</a>
                                    @endif
                                    @if (auth()->user()->can('trainer.delete'))
                                        <form method="POST" action="{{ role_route('role.trainers.destroy', ['trainer' => $trainer]) }}"
                                            onsubmit="return confirm('Delete this trainer?')">
                                            @csrf @method('DELETE')
                                            <button class="text-error-600 hover:underline">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">No trainers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $trainers->links() }}
</div>
@endsection

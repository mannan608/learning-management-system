@php
    $students = $students ?? collect();

    $statusStyles = [
        'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
        'confirmed' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
        'cancelled' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
        'completed' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
    ];

@endphp

<div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Student
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Phone No
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Approved By
                    </th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Status
                    </th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Manage
                        Student</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($students as $student)
                    @php
                        $enrollment = $student->enrollments->first();
                    @endphp
                    <tr class="align-top">
                        <td class="px-4 py-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $student?->user?->name ?? 'N/A' }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $student?->user?->email ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400">
                            {{ $student?->user?->phone ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400">
                            {{ $enrollment->approvedBy?->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-4 text-right">
                            <form method="POST" class="flex items-center justify-end"
                                action="{{ role_route('role.enrollments.update', ['enrollment' => $enrollment]) }}">
                                @csrf
                                @method('PUT')

                                <select name="status" onchange="this.form.submit()"
                                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                                    <option value="pending" {{ $enrollment->status === 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="confirmed"
                                        {{ $enrollment->status === 'confirmed' ? 'selected' : '' }}>
                                        Approve
                                    </option>

                                    <option value="cancelled"
                                        {{ $enrollment->status === 'cancelled' ? 'selected' : '' }}>
                                        Cancel
                                    </option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400">
                            <a href=""
                                class="inline-flex items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">
                                Manage Course
                            </a>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                @if ($enrollment->student)
                                    @can('student.view')
                                        <a href="{{ role_route('role.students.show', ['student' => $enrollment->student]) }}"
                                            class="group inline-flex items-center justify-center rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                                            title="View Details">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span class="sr-only">View</span>
                                        </a>
                                    @endcan

                                    @can('student.edit')
                                        <a href="{{ role_route('role.students.edit', ['student' => $enrollment->student]) }}"
                                            class="group inline-flex items-center justify-center rounded-lg p-2 text-gray-500 transition-colors hover:bg-brand-50 hover:text-brand-600 dark:text-gray-400 dark:hover:bg-brand-900/20 dark:hover:text-brand-400"
                                            title="Edit Student">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span class="sr-only">Edit</span>
                                        </a>
                                    @endcan

                                    {{-- @can('student.delete')
                                        <form method="POST"
                                            action="{{ role_route('role.students.destroy', ['student' => $enrollment->student]) }}"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg p-2 text-gray-500 transition-colors hover:bg-red-50 hover:text-red-600 dark:text-gray-400 dark:hover:bg-red-900/20 dark:hover:text-red-400"
                                                title="Delete Student">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                <span class="sr-only">Delete</span>
                                            </button>
                                        </form>
                                    @endcan --}}
                                @else
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="mx-auto max-w-sm">
                                <div
                                    class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-gray-200/80 dark:border-white/10 bg-gradient-to-b from-gray-50 to-gray-100/80 dark:from-white/[0.06] dark:to-white/[0.02] text-gray-500 dark:text-gray-400 shadow-2xs ring-4 ring-gray-100/70 dark:ring-white/[0.03]">
                                    <iconify-icon icon="lucide:user-x" class="text-2xl"></iconify-icon>
                                </div>

                                <h3 class="text-sm font-semibold tracking-tight text-gray-900 dark:text-gray-100">
                                    No enrollments found
                                </h3>

                                <p class="mt-1.5 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                    There are no student enrollments matching your current view. Once learners enroll,
                                    they will appear here.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

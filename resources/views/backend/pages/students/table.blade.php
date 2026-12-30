<div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Student</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Phone</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">USI</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Course and slot</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Status
                    </th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($students as $student)
                    @php($enrollment = $student->enrollments->sortByDesc('created_at')->first())
                    <tr>
                        <td class="px-4 py-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $student->user?->name ?? trim($student->first_name . ' ' . $student->last_name) }}
                            </div>
                            <div class="text-sm text-gray-500">{{ $student->user?->email ?? '—' }}</div>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500">{{ $student->user?->phone ?? '—' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-500">{{ $student->usi ?: '—' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-300">
                            {{ $enrollment?->courseSlot?->course?->name ?? '—' }}
                            @if ($enrollment?->courseSlot)
                                <div class="text-xs text-gray-500">
                                    <span class="font-bold">{{ $enrollment->courseSlot->title }}</span>
                                    @if ($enrollment->courseSlot->training_date)
                                        ({{ $enrollment->courseSlot->training_date->format('d M, Y') }})
                                    @endif
                                </div>
                                <div class="mt-1 text-xs text-gray-500">
                                    Training center: {{ $enrollment->courseSlot->trainingCenter?->name ?? '—' }}
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500 text-right">
                            <span
                                class="inline-flex items-center rounded-xl px-2.5 py-1 text-xs font-medium
                                    {{ $enrollment?->status === 'approved'
                                        ? 'bg-green-100 text-green-700'
                                        : ($enrollment?->status === 'pending'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($enrollment?->status ?? 'Unknown') }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1">

                                {{-- View --}}
                                @can('student.view')
                                    <a href="{{ role_route('role.students.show', ['student' => $student]) }}"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 dark:text-gray-400 dark:hover:bg-blue-500/10 dark:hover:text-blue-400"
                                        title="View Student" aria-label="View Student">
                                        <iconify-icon icon="lucide:eye" class="text-lg"></iconify-icon>
                                    </a>
                                @endcan

                                {{-- Edit --}}
                                @can('student.edit')
                                    <a href="{{ role_route('role.students.edit', ['student' => $student]) }}"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-all duration-200 hover:bg-amber-50 hover:text-amber-600 dark:text-gray-400 dark:hover:bg-amber-500/10 dark:hover:text-amber-400"
                                        title="Edit Student" aria-label="Edit Student">
                                        <iconify-icon icon="lucide:edit" class="text-base"></iconify-icon>
                                    </a>
                                @endcan

                                {{-- Delete --}}
                                {{-- @can('student.delete')
                                    <form method="POST" action="{{ role_route('role.students.destroy', ['student' => $student]) }}" class="inline-flex"
                                        onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-all duration-200 hover:bg-red-50 hover:text-red-600 dark:text-gray-400 dark:hover:bg-red-500/10 dark:hover:text-red-400"
                                            title="Delete Student" aria-label="Delete Student">
                                            <iconify-icon icon="lucide:trash-2" class="text-lg"></iconify-icon>
                                        </button>
                                    </form>
                                @endcan --}}

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

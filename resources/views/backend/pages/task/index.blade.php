@extends('backend.layouts.app')

@section('content')
    @php
        $totalAssignments = $summary['totalAssignments'];
        $activeAssignments = $summary['activeAssignments'];
        $inactiveAssignments = $summary['inactiveAssignments'];
        $totalSubmissions = $summary['totalSubmissions'];
        $courseOptions = $assignments->getCollection()
            ->map(fn ($a) => $a->course?->name ?? 'Unknown course')
            ->unique()
            ->sort()
            ->values();
    @endphp

    <div class="min-h-screen bg-slate-50/70 dark:bg-slate-950"
         x-data="{
            statusFilter: 'all',
            courseFilter: 'all',
            filteredAssignments: @js($assignments->getCollection()->map(fn ($assignment) => ['course' => $assignment->course?->name ?? 'Unknown course', 'status' => $assignment->status])->values()),
            matches(course, status) {
                const matchesStatus = this.statusFilter === 'all' || status === this.statusFilter;
                const matchesCourse = this.courseFilter === 'all' || course === this.courseFilter;
                return matchesStatus && matchesCourse;
            },
            hasFilteredAssignments() {
                return this.filteredAssignments.some(assignment => this.matches(assignment.course, assignment.status));
            },
            resetFilters() {
                this.statusFilter = 'all';
                this.courseFilter = 'all';
            }
         }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">

            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-1.5">
                    <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <a href="{{ '#' /* role_route('role.courses.index') */ }}"
                           class="inline-flex items-center gap-1 hover:text-[#1968b2] transition-colors">
                            <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                            <span>Courses</span>
                        </a>
                        <iconify-icon icon="lucide:chevron-right" class="text-xs text-slate-300 dark:text-slate-600"></iconify-icon>
                        <span class="text-[#1968b2] font-semibold">Assignments</span>
                    </nav>

                    <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] dark:text-white tracking-tight">
                        Assignments
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Manage assessment tasks, deadlines, and student submissions across courses.
                    </p>
                </div>

                <a href="{{ role_route('role.tasks.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.98] text-white text-sm font-semibold shadow-sm shadow-[#1968b2]/20 transition-all shrink-0">
                    <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
                    <span>Add Assignment</span>
                </a>
            </div>

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-200/80 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/40 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-300 shadow-xs">
                    <iconify-icon icon="lucide:check-circle-2" class="text-lg text-[#70bf47] shrink-0"></iconify-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Summary Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 sm:p-5 shadow-xs flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Assignments</p>
                        <p class="mt-1 text-2xl font-bold text-[#182F5A] dark:text-white tabular-nums">{{ $totalAssignments }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:clipboard-list" class="text-xl"></iconify-icon>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 sm:p-5 shadow-xs flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Active</p>
                        <p class="mt-1 text-2xl font-bold text-[#182F5A] dark:text-white tabular-nums">{{ $activeAssignments }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:check-circle" class="text-xl"></iconify-icon>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 sm:p-5 shadow-xs flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inactive</p>
                        <p class="mt-1 text-2xl font-bold text-[#182F5A] dark:text-white tabular-nums">{{ $inactiveAssignments }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:pause-circle" class="text-xl"></iconify-icon>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 sm:p-5 shadow-xs flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Submissions</p>
                        <p class="mt-1 text-2xl font-bold text-[#182F5A] dark:text-white tabular-nums">{{ $totalSubmissions }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:inbox" class="text-xl"></iconify-icon>
                    </div>
                </div>
            </div>

            {{-- Table Container --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">

                @if ($assignments->count())
                    {{-- Toolbar: Status Filter + Course Filter --}}
                    <div class="p-4 sm:px-6 sm:py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/40 dark:bg-slate-900">
                        {{-- Status Segmented Control --}}
                        <div class="inline-flex items-center p-1 bg-slate-100 dark:bg-slate-800 rounded-xl w-fit">
                            <button type="button"
                                    @click="statusFilter = 'all'"
                                    :class="statusFilter === 'all' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                <iconify-icon icon="lucide:layers" class="text-sm"></iconify-icon>
                                <span>All</span>
                            </button>
                            <button type="button"
                                    @click="statusFilter = 'active'"
                                    :class="statusFilter === 'active' ? 'bg-white dark:bg-slate-900 text-emerald-700 dark:text-emerald-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                <iconify-icon icon="lucide:circle-dot" class="text-sm"></iconify-icon>
                                <span>Active</span>
                            </button>
                            <button type="button"
                                    @click="statusFilter = 'inactive'"
                                    :class="statusFilter === 'inactive' ? 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                <iconify-icon icon="lucide:circle-off" class="text-sm"></iconify-icon>
                                <span>Inactive</span>
                            </button>
                        </div>

                        {{-- Course Filter & Reset --}}
                        <div class="flex items-center gap-2.5">
                            <div class="relative flex-1 sm:flex-none">
                                <iconify-icon icon="lucide:book-open" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></iconify-icon>
                                <select x-model="courseFilter"
                                        aria-label="Filter by course"
                                        class="w-full sm:w-56 h-9 pl-9 pr-8 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] appearance-none cursor-pointer transition-colors">
                                    <option value="all">All Courses</option>
                                    @foreach ($courseOptions as $courseOption)
                                        <option value="{{ $courseOption }}">{{ $courseOption }}</option>
                                    @endforeach
                                </select>
                                <iconify-icon icon="lucide:chevron-down" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></iconify-icon>
                            </div>

                            <button type="button"
                                    x-show="statusFilter !== 'all' || courseFilter !== 'all'"
                                    x-transition
                                    @click="resetFilters()"
                                    class="inline-flex items-center gap-1 h-9 px-3 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer shrink-0">
                                <iconify-icon icon="lucide:rotate-ccw" class="text-xs"></iconify-icon>
                                <span>Reset</span>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200/80 dark:divide-slate-800">
                            <thead class="bg-slate-50/80 dark:bg-slate-800/50">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Assignment
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Course
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Due Date
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Marks
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Submissions
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                @foreach ($assignments as $assignment)
                                    @php
                                        $courseName = $assignment->course?->name ?? 'Unknown course';
                                        $isOverdue = $assignment->due_date && $assignment->due_date->isPast();
                                    @endphp

                                    <tr x-show="matches(@js($courseName), '{{ $assignment->status }}')"
                                        class="group hover:bg-slate-50/90 dark:hover:bg-slate-800/40 transition-colors">

                                        {{-- Assignment --}}
                                        <td class="px-6 py-4 max-w-xs">
                                            <div class="font-semibold text-sm text-[#182F5A] dark:text-white leading-snug group-hover:text-[#1968b2] transition-colors">
                                                {{ $assignment->title }}
                                            </div>
                                            @if ($assignment->description)
                                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                                    {{ $assignment->description }}
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Course --}}
                                        <td class="px-6 py-4 max-w-[220px]">
                                            <div class="inline-flex items-start gap-1.5 px-2.5 py-1 rounded-lg bg-[#1968b2]/5 dark:bg-[#1968b2]/10 text-xs font-semibold text-[#1968b2] dark:text-sky-400 leading-snug"
                                                 title="{{ $courseName }}">
                                                <iconify-icon icon="lucide:book-open" class="text-sm shrink-0 mt-0.5"></iconify-icon>
                                                <span class="line-clamp-2">{{ $courseName }}</span>
                                            </div>
                                        </td>

                                        {{-- Due Date --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($assignment->due_date)
                                                <div class="inline-flex items-center gap-1.5 text-xs font-semibold tabular-nums {{ $isOverdue ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-slate-200' }}">
                                                    <iconify-icon icon="{{ $isOverdue ? 'lucide:calendar-x' : 'lucide:calendar' }}" class="text-sm shrink-0"></iconify-icon>
                                                    <span>{{ $assignment->due_date->format('d M Y') }}</span>
                                                </div>
                                                <div class="flex items-center gap-1 text-[11px] text-slate-400 tabular-nums mt-0.5 pl-5">
                                                    <iconify-icon icon="lucide:clock" class="text-xs"></iconify-icon>
                                                    <span>{{ $assignment->due_date->format('h:i A') }}</span>
                                                    @if ($isOverdue)
                                                        <span class="ml-1 text-[10px] font-bold uppercase tracking-wide text-rose-500">Overdue</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-400">
                                                    <iconify-icon icon="lucide:calendar-off" class="text-sm"></iconify-icon>
                                                    <span>No deadline</span>
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Marks --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#182F5A] dark:text-slate-200 tabular-nums">
                                                <iconify-icon icon="lucide:award" class="text-sm text-[#e4ba70]"></iconify-icon>
                                                <span>{{ $assignment->total_marks }}</span>
                                            </span>
                                        </td>

                                        {{-- Submissions --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 dark:bg-sky-950/50 text-[#1968b2] dark:text-sky-400 border border-sky-200/70 dark:border-sky-800/60 tabular-nums">
                                                <iconify-icon icon="lucide:users" class="text-xs"></iconify-icon>
                                                <span>{{ $assignment->submissions_count }}</span>
                                            </span>
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($assignment->status === 'active')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/70 dark:border-emerald-800/60">
                                                    <iconify-icon icon="lucide:check-circle-2" class="text-xs text-[#70bf47]"></iconify-icon>
                                                    <span>Active</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200/70 dark:border-slate-700">
                                                    <iconify-icon icon="lucide:pause-circle" class="text-xs text-slate-400"></iconify-icon>
                                                    <span>Inactive</span>
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <a href="{{ role_route('role.tasks.show', ['task' => $assignment]) }}"
                                                   title="View assignment"
                                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#1968b2] dark:text-sky-400 bg-sky-50 dark:bg-sky-950/50 hover:bg-sky-100 dark:hover:bg-sky-900/60 border border-sky-200/60 dark:border-sky-800/60 transition-colors">
                                                    <iconify-icon icon="lucide:eye" class="text-sm"></iconify-icon>
                                                    <span>View</span>
                                                </a>

                                                <a href="{{ role_route('role.tasks.edit', ['task' => $assignment]) }}"
                                                   title="Edit assignment"
                                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#182F5A] dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700 transition-colors">
                                                    <iconify-icon icon="lucide:square-pen" class="text-sm"></iconify-icon>
                                                    <span>Edit</span>
                                                </a>

                                                <form method="POST"
                                                      action="{{ role_route('role.tasks.destroy', ['task' => $assignment]) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete this assignment?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            title="Delete assignment"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/60 border border-rose-200/70 dark:border-rose-800/60 transition-colors cursor-pointer">
                                                        <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr x-show="!hasFilteredAssignments()">
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        <div class="mx-auto w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center">
                                            <iconify-icon icon="lucide:filter-x" class="text-2xl"></iconify-icon>
                                        </div>
                                        <h3 class="mt-3 text-base font-bold text-[#182F5A] dark:text-white">No matching assignments</h3>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Try changing the status or course filter.</p>
                                        <button type="button" @click="resetFilters()" class="mt-4 inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#1968b2] bg-sky-50 dark:bg-sky-950/50 hover:bg-sky-100 dark:hover:bg-sky-900/60 transition-colors cursor-pointer">
                                            <iconify-icon icon="lucide:rotate-ccw" class="text-sm"></iconify-icon>
                                            <span>Reset filters</span>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if (method_exists($assignments, 'hasPages') && $assignments->hasPages())
                        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                            {{ $assignments->links() }}
                        </div>
                    @endif
                @else
                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#1968b2]/10 dark:bg-slate-800 text-[#1968b2] flex items-center justify-center">
                            <iconify-icon icon="lucide:file-plus-2" class="text-3xl"></iconify-icon>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-[#182F5A] dark:text-white">No assignments yet</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Create your first assignment to start tracking tasks and submissions.
                        </p>
                        <a href="{{ role_route('role.tasks.create') }}"
                           class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] text-white text-sm font-semibold shadow-sm shadow-[#1968b2]/20 transition-colors">
                            <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
                            <span>Create Assignment</span>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection

@extends('backend.layouts.app')

@section('content')
    @php
        // Remove this block once passing real $assignments from your controller
        $assignments = collect([
            (object) [
                'id' => 1,
                'title' => 'Practical Scenario Assessment: Workplace Emergency',
                'description' => 'Evaluate a simulated workplace incident and upload a DRSABCD response plan and incident report.',
                'course' => (object) ['name' => 'HLTAID011 – Provide First Aid & CPR'],
                'due_date' => now()->addDays(5)->setTime(17, 0),
                'total_marks' => 100,
                'submissions_count' => 24,
                'status' => 'active',
            ],
            (object) [
                'id' => 2,
                'title' => 'Infection Control & PPE Reflection Worksheet',
                'description' => 'Written reflection covering hand hygiene, sharps disposal, and cross-infection controls.',
                'course' => (object) ['name' => 'CHC30121 – Certificate III in Early Childhood Education and Care'],
                'due_date' => now()->subDays(1)->setTime(23, 59),
                'total_marks' => 50,
                'submissions_count' => 19,
                'status' => 'active',
            ],
            (object) [
                'id' => 3,
                'title' => 'CPR & AED Theory Verification',
                'description' => 'Short-answer compliance check covering compression ratios and defibrillator safety.',
                'course' => (object) ['name' => 'HLTAID009 – Provide Cardiopulmonary Resuscitation'],
                'due_date' => null,
                'total_marks' => 40,
                'submissions_count' => 0,
                'status' => 'inactive',
            ],
            (object) [
                'id' => 4,
                'title' => 'Child Safety & Duty of Care Case Study',
                'description' => 'Analyze mandatory reporting steps and draft a compliant risk mitigation summary.',
                'course' => (object) ['name' => 'CHC30121 – Certificate III in Early Childhood Education and Care'],
                'due_date' => now()->addDays(12)->setTime(18, 0),
                'total_marks' => 60,
                'submissions_count' => 11,
                'status' => 'active',
            ],
        ]);

        $totalAssignments = $assignments->count();
        $activeAssignments = $assignments->where('status', 'active')->count();
        $inactiveAssignments = $assignments->where('status', 'inactive')->count();
        $totalSubmissions = $assignments->sum('submissions_count');
        $courseOptions = $assignments->map(fn ($a) => $a->course?->name ?? 'Unknown course')->unique()->values();
    @endphp

    <div class="min-h-screen bg-slate-50/80 dark:bg-slate-950"
         x-data="{
            search: '',
            statusFilter: 'all',
            courseFilter: 'all',
            matches(title, course, status) {
                const q = this.search.trim().toLowerCase();
                const matchesSearch = !q || title.toLowerCase().includes(q) || course.toLowerCase().includes(q);
                const matchesStatus = this.statusFilter === 'all' || status === this.statusFilter;
                const matchesCourse = this.courseFilter === 'all' || course === this.courseFilter;
                return matchesSearch && matchesStatus && matchesCourse;
            }
         }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">

            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-7">
                <div class="space-y-1.5">
                    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <a href="{{ '#' /* role_route('role.courses.index') */ }}"
                           class="inline-flex items-center gap-1 hover:text-[#1968b2] transition-colors">
                            <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                            <span>Courses</span>
                        </a>
                        <iconify-icon icon="lucide:chevron-right" class="text-xs text-slate-300 dark:text-slate-600"></iconify-icon>
                        <span class="text-[#1968b2]">Assignments</span>
                    </nav>

                    <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] dark:text-white tracking-tight">
                        Assignments
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Manage assessment tasks, deadlines, and student submissions across courses.
                    </p>
                </div>

                <a href="{{ '#' /* role_route('role.assignments.create') */ }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.99] text-white text-sm font-semibold shadow-xs transition-all shrink-0">
                    <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
                    <span>Add Assignment</span>
                </a>
            </div>

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3.5 text-sm font-medium text-emerald-800 shadow-xs">
                    <iconify-icon icon="lucide:check-circle-2" class="text-lg text-[#70bf47] shrink-0 mt-0.5"></iconify-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- KPI Summary Strip --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-[#182F5A]/5 dark:bg-slate-800 text-[#182F5A] dark:text-sky-400 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:file-stack" class="text-xl"></iconify-icon>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Total Tasks</p>
                        <p class="text-xl font-bold text-[#182F5A] dark:text-white leading-tight tabular-nums">{{ $totalAssignments }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-[#70bf47]/15 text-emerald-700 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:check-circle-2" class="text-xl"></iconify-icon>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Active</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-white leading-tight tabular-nums">{{ $activeAssignments }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-[#e4ba70]/20 text-amber-700 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:pause-circle" class="text-xl"></iconify-icon>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Inactive</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-white leading-tight tabular-nums">{{ $inactiveAssignments }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 flex items-center gap-3.5 shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:inbox" class="text-xl"></iconify-icon>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">Submissions</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-white leading-tight tabular-nums">{{ $totalSubmissions }}</p>
                    </div>
                </div>
            </div>

            {{-- Table Container --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">

                @if ($assignments->count())
                    {{-- Toolbar: Filter Pills + Course Select + Search --}}
                    <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex items-center p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <button type="button"
                                        @click="statusFilter = 'all'"
                                        :class="statusFilter === 'all' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    All
                                </button>
                                <button type="button"
                                        @click="statusFilter = 'active'"
                                        :class="statusFilter === 'active' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    Active
                                </button>
                                <button type="button"
                                        @click="statusFilter = 'inactive'"
                                        :class="statusFilter === 'inactive' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    Inactive
                                </button>
                            </div>

                            <select x-model="courseFilter"
                                    class="h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2]">
                                <option value="all">All Courses</option>
                                @foreach ($courseOptions as $courseOption)
                                    <option value="{{ $courseOption }}">{{ $courseOption }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="relative w-full lg:w-72">
                            <iconify-icon icon="lucide:search" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></iconify-icon>
                            <input type="text"
                                   x-model="search"
                                   placeholder="Search assignment or course..."
                                   class="w-full h-9 pl-9 pr-4 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200/80 dark:divide-slate-800">
                            <thead class="bg-slate-50/90 dark:bg-slate-800/60">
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

                                    <tr x-show="matches(@js($assignment->title), @js($courseName), '{{ $assignment->status }}')"
                                        class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">

                                        {{-- Assignment --}}
                                        <td class="px-6 py-4 max-w-xs">
                                            <div class="font-semibold text-sm text-[#182F5A] dark:text-white leading-snug">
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
                                            <div class="inline-flex items-start gap-1.5 text-xs font-semibold text-[#1968b2] line-clamp-2 leading-snug"
                                                 title="{{ $courseName }}">
                                                <iconify-icon icon="lucide:book-open" class="text-sm shrink-0 mt-0.5"></iconify-icon>
                                                <span>{{ $courseName }}</span>
                                            </div>
                                        </td>

                                        {{-- Due Date --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($assignment->due_date)
                                                <div class="text-xs font-semibold tabular-nums {{ $isOverdue ? 'text-rose-600' : 'text-slate-800 dark:text-slate-200' }}">
                                                    {{ $assignment->due_date->format('d M Y') }}
                                                </div>
                                                <div class="text-[11px] text-slate-400 tabular-nums mt-0.5">
                                                    {{ $assignment->due_date->format('h:i A') }}
                                                </div>
                                            @else
                                                <span class="text-xs font-medium text-slate-400">No deadline</span>
                                            @endif
                                        </td>

                                        {{-- Marks --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1 text-xs font-bold text-[#182F5A] dark:text-slate-200 tabular-nums">
                                                <iconify-icon icon="lucide:award" class="text-sm text-[#e4ba70]"></iconify-icon>
                                                <span>{{ $assignment->total_marks }}</span>
                                            </span>
                                        </td>

                                        {{-- Submissions --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-[#1968b2] border border-sky-200/80 tabular-nums">
                                                <iconify-icon icon="lucide:users" class="text-xs"></iconify-icon>
                                                <span>{{ $assignment->submissions_count }}</span>
                                            </span>
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($assignment->status === 'active')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#70bf47]"></span>
                                                    <span>Active</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                    <span>Inactive</span>
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <a href="{{ '#' /* role_route('role.assignments.edit', ['assignment' => $assignment]) */ }}"
                                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#182F5A] dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                                    <iconify-icon icon="lucide:pencil" class="text-sm"></iconify-icon>
                                                    <span>Edit</span>
                                                </a>

                                                <form method="POST"
                                                      action="{{ '#' /* role_route('role.assignments.destroy', ['assignment' => $assignment]) */ }}"
                                                      onsubmit="return confirm('Are you sure you want to delete this assignment?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition-colors cursor-pointer">
                                                        <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination (restore $assignments->hasPages() / links() with LengthAwarePaginator) --}}
                    @if (method_exists($assignments, 'hasPages') && $assignments->hasPages())
                        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                            {{ $assignments->links() }}
                        </div>
                    @endif
                @else
                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#182F5A]/5 dark:bg-slate-800 text-[#1968b2] flex items-center justify-center">
                            <iconify-icon icon="lucide:file-plus-2" class="text-3xl"></iconify-icon>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-[#182F5A] dark:text-white">No assignments yet</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Create the first assignment for this course.
                        </p>
                        <a href="{{ '#' /* role_route('role.assignments.create') */ }}"
                           class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] text-white text-sm font-semibold transition-colors">
                            <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
                            <span>Create Assignment</span>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection
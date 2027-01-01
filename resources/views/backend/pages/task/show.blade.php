@extends('backend.layouts.app')

@section('content')
    @php
        // Remove this block once passing real $course and $assignment from your controller
        $course = (object) [
            'id' => 1,
            'name' => 'HLTAID011 – Provide First Aid & CPR',
        ];

        $assignment = (object) [
            'id' => 12,
            'title' => 'Practical Scenario Assessment: Workplace Emergency',
            'description' => 'Assessors verify that the learner can apply DRSABCD, coordinate emergency response, and document a compliant workplace incident report.',
            'instructions' => "1. Review the attached shop-floor incident brief.\n2. Verify the student's DRSABCD sequence and AED pad placement notes.\n3. Confirm duty-of-care obligations and record final competency marks.",
            'due_date' => now()->addDays(3)->setTime(17, 0),
            'total_marks' => 100,
            'status' => 'active',
            'attachment' => 'assignments/hltaid011/workplace-emergency-brief.pdf',
            'submissions' => collect([
                (object) [
                    'id' => 101,
                    'student' => (object) ['user' => (object) ['name' => 'Liam Carter', 'email' => 'liam.carter@example.edu.au']],
                    'submitted_at' => now()->subHours(18),
                    'status' => 'graded',
                    'marks' => 92,
                    'file' => 'submissions/liam-carter-incident-report.pdf',
                    'comment' => 'Completed full DRSABCD checklist and hazard log.',
                    'feedback' => 'Strong hazard identification and clear timeline.',
                ],
                (object) [
                    'id' => 102,
                    'student' => (object) ['user' => (object) ['name' => 'Priya Nair', 'email' => 'priya.nair@example.edu.au']],
                    'submitted_at' => now()->subHours(5),
                    'status' => 'submitted',
                    'marks' => null,
                    'file' => 'submissions/priya-nair-emergency-plan.docx',
                    'comment' => 'Attached revised AED placement diagram.',
                    'feedback' => null,
                ],
                (object) [
                    'id' => 103,
                    'student' => (object) ['user' => (object) ['name' => 'Noah Jenkins', 'email' => 'noah.jenkins@example.edu.au']],
                    'submitted_at' => now()->subDays(2),
                    'status' => 'returned',
                    'marks' => 64,
                    'file' => 'submissions/noah-jenkins-draft.pdf',
                    'comment' => 'Initial draft submitted.',
                    'feedback' => 'Please expand on post-incident reporting and sharps disposal.',
                ],
            ]),
        ];

        $submissions = $assignment->submissions;
        $gradedCount = $submissions->where('status', 'graded')->count();
        $pendingReviewCount = $submissions->where('status', 'submitted')->count();
        $returnedCount = $submissions->where('status', 'returned')->count();
        $isOverdue = $assignment->due_date && $assignment->due_date->isPast();
    @endphp

    <div class="min-h-screen bg-slate-50/80 dark:bg-slate-950"
         x-data="{
            search: '',
            statusFilter: 'all',
            activeSubmission: null,
            matches(name, email, status) {
                const q = this.search.trim().toLowerCase();
                const matchesSearch = !q || name.toLowerCase().includes(q) || email.toLowerCase().includes(q);
                const matchesStatus = this.statusFilter === 'all' || status === this.statusFilter;
                return matchesSearch && matchesStatus;
            }
         }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">

            {{-- Top Navigation & Header --}}
            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between mb-7">
                <div class="space-y-2 min-w-0">
                    <a href="{{ '#' /* role_route('role.assignments.index', ['course' => $course]) */ }}"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-[#1968b2] transition-colors">
                        <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                        <span>Back to Assignments</span>
                    </a>

                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#1968b2] block">
                        <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                        <span>{{ $course->name }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] dark:text-white tracking-tight leading-snug">
                        {{ $assignment->title }}
                    </h1>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ '#' /* role_route('role.assignments.edit', ['course' => $course, 'assignment' => $assignment]) */ }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.99] text-white text-sm font-semibold shadow-xs transition-all">
                        <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
                        <span>Edit Assignment</span>
                    </a>
                </div>
            </div>

            {{-- Overview KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <span>Due Date</span>
                        <iconify-icon icon="lucide:calendar-clock" class="text-base {{ $isOverdue ? 'text-rose-500' : 'text-[#1968b2]' }}"></iconify-icon>
                    </div>
                    @if ($assignment->due_date)
                        <p class="mt-2 text-lg font-bold tabular-nums {{ $isOverdue ? 'text-rose-600' : 'text-[#182F5A] dark:text-white' }}">
                            {{ $assignment->due_date->format('d M Y') }}
                        </p>
                        <p class="text-xs text-slate-500 tabular-nums mt-0.5">
                            {{ $assignment->due_date->format('h:i A') }}
                        </p>
                    @else
                        <p class="mt-2 text-lg font-bold text-slate-400">No deadline</p>
                    @endif
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <span>Total Marks</span>
                        <iconify-icon icon="lucide:award" class="text-base text-[#e4ba70]"></iconify-icon>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-[#182F5A] dark:text-white tabular-nums">
                        {{ $assignment->total_marks }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">Maximum score</p>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <span>Status</span>
                        <iconify-icon icon="lucide:activity" class="text-base text-[#1968b2]"></iconify-icon>
                    </div>
                    <div class="mt-2.5">
                        @if ($assignment->status === 'active')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#70bf47]"></span>
                                <span>Active</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                <span>Inactive</span>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <span>Submissions</span>
                        <iconify-icon icon="lucide:inbox" class="text-base text-[#1968b2]"></iconify-icon>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-[#182F5A] dark:text-white tabular-nums">
                        {{ $submissions->count() }}
                    </p>
                    <p class="text-xs text-slate-500 tabular-nums mt-0.5">
                        {{ $gradedCount }} graded · {{ $pendingReviewCount }} to review
                    </p>
                </div>
            </div>

            {{-- Description & Instructions --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-[#182F5A]/5 dark:bg-slate-800 text-[#182F5A] dark:text-sky-400 flex items-center justify-center">
                            <iconify-icon icon="lucide:align-left" class="text-base"></iconify-icon>
                        </div>
                        <h2 class="text-base font-bold text-[#182F5A] dark:text-white">Description</h2>
                    </div>

                    @if ($assignment->description)
                        <div class="text-sm leading-7 text-slate-600 dark:text-slate-300 whitespace-pre-line">
                            {{ $assignment->description }}
                        </div>
                    @else
                        <p class="text-sm text-slate-400">No description provided.</p>
                    @endif
                </section>

                <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center">
                            <iconify-icon icon="lucide:list-checks" class="text-base"></iconify-icon>
                        </div>
                        <h2 class="text-base font-bold text-[#182F5A] dark:text-white">Instructions</h2>
                    </div>

                    @if ($assignment->instructions)
                        <div class="text-sm leading-7 text-slate-600 dark:text-slate-300 whitespace-pre-line">
                            {{ $assignment->instructions }}
                        </div>
                    @else
                        <p class="text-sm text-slate-400">No instructions provided.</p>
                    @endif
                </section>
            </div>

            {{-- Attachment --}}
            @if ($assignment->attachment)
                <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-5 sm:p-6 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-sky-50 border border-sky-200/80 text-[#1968b2] flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:paperclip" class="text-xl"></iconify-icon>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-sm font-bold text-[#182F5A] dark:text-white">Assignment Attachment</h2>
                                <p class="text-xs text-slate-500 truncate mt-0.5">{{ basename($assignment->attachment) }}</p>
                            </div>
                        </div>

                        <a href="{{ asset('storage/' . $assignment->attachment) }}"
                           target="_blank"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#182F5A] hover:bg-[#155b9d] text-white text-xs sm:text-sm font-semibold transition-colors shrink-0">
                            <iconify-icon icon="lucide:download" class="text-base"></iconify-icon>
                            <span>Download / View</span>
                        </a>
                    </div>
                </section>
            @endif

            {{-- Student Submissions Table --}}
            <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h2 class="text-lg font-bold text-[#182F5A] dark:text-white">Student Submissions</h2>
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-[#1968b2] border border-sky-200/80 text-xs font-semibold tabular-nums">
                                {{ $submissions->count() }}
                            </span>
                        </div>
                        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                            Review uploaded files, verify marks, and track assessor feedback.
                        </p>
                    </div>

                    @if ($submissions->count())
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                            <div class="inline-flex items-center p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <button type="button"
                                        @click="statusFilter = 'all'"
                                        :class="statusFilter === 'all' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    All
                                </button>
                                <button type="button"
                                        @click="statusFilter = 'submitted'"
                                        :class="statusFilter === 'submitted' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    Submitted ({{ $pendingReviewCount }})
                                </button>
                                <button type="button"
                                        @click="statusFilter = 'graded'"
                                        :class="statusFilter === 'graded' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    Graded ({{ $gradedCount }})
                                </button>
                                <button type="button"
                                        @click="statusFilter = 'returned'"
                                        :class="statusFilter === 'returned' ? 'bg-white dark:bg-slate-900 text-[#182F5A] dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                    Returned ({{ $returnedCount }})
                                </button>
                            </div>

                            <div class="relative w-full sm:w-60">
                                <iconify-icon icon="lucide:search" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></iconify-icon>
                                <input type="text"
                                       x-model="search"
                                       placeholder="Search student..."
                                       class="w-full h-9 pl-9 pr-4 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2]">
                            </div>
                        </div>
                    @endif
                </div>

                @if ($submissions->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200/80 dark:divide-slate-800">
                            <thead class="bg-slate-50/90 dark:bg-slate-800/60">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Student</th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Submitted</th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Marks</th>
                                    <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                @foreach ($submissions as $submission)
                                    @php
                                        $studentName = $submission->student?->user?->name ?? 'Unknown Student';
                                        $studentEmail = $submission->student?->user?->email ?? '';
                                        $payload = [
                                            'student' => $studentName,
                                            'email' => $studentEmail,
                                            'submitted_at' => $submission->submitted_at?->format('d M Y, h:i A') ?? 'Not submitted',
                                            'status' => $submission->status,
                                            'marks' => $submission->marks,
                                            'total_marks' => $assignment->total_marks,
                                            'file' => $submission->file ? basename($submission->file) : null,
                                            'file_url' => $submission->file ? asset('storage/' . $submission->file) : null,
                                            'comment' => $submission->comment,
                                            'feedback' => $submission->feedback,
                                        ];
                                    @endphp

                                    <tr x-show="matches(@js($studentName), @js($studentEmail), '{{ $submission->status }}')"
                                        class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-sm text-[#182F5A] dark:text-white">{{ $studentName }}</div>
                                            @if ($studentEmail)
                                                <div class="text-xs text-slate-500 mt-0.5">{{ $studentEmail }}</div>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($submission->submitted_at)
                                                <div class="text-xs font-semibold text-slate-800 dark:text-slate-200 tabular-nums">
                                                    {{ $submission->submitted_at->format('d M Y') }}
                                                </div>
                                                <div class="text-[11px] text-slate-400 tabular-nums mt-0.5">
                                                    {{ $submission->submitted_at->format('h:i A') }}
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400">Not submitted</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($submission->status === 'graded')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                    <iconify-icon icon="lucide:check-circle-2" class="text-xs"></iconify-icon>
                                                    <span>Graded</span>
                                                </span>
                                            @elseif ($submission->status === 'returned')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200/80">
                                                    <iconify-icon icon="lucide:rotate-ccw" class="text-xs"></iconify-icon>
                                                    <span>Returned</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-[#1968b2] border border-sky-200/80">
                                                    <iconify-icon icon="lucide:clock" class="text-xs"></iconify-icon>
                                                    <span>Submitted</span>
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($submission->marks !== null)
                                                <span class="text-xs font-bold text-[#182F5A] dark:text-white tabular-nums">
                                                    {{ $submission->marks }} <span class="text-slate-400 font-medium">/ {{ $assignment->total_marks }}</span>
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-400">—</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <button type="button"
                                                    @click="activeSubmission = @js($payload)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] text-white text-xs font-semibold transition-colors cursor-pointer">
                                                <iconify-icon icon="lucide:eye" class="text-sm"></iconify-icon>
                                                <span>View</span>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#182F5A]/5 dark:bg-slate-800 text-[#1968b2] flex items-center justify-center">
                            <iconify-icon icon="lucide:inbox" class="text-3xl"></iconify-icon>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-[#182F5A] dark:text-white">No submissions yet</h3>
                        <p class="mt-1 text-sm text-slate-500">Students have not submitted this assignment.</p>
                    </div>
                @endif
            </section>

        </div>

        {{-- Submission Preview Modal --}}
        <div x-show="activeSubmission"
             x-cloak
             @keydown.escape.window="activeSubmission = null"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs">
            <div @click.outside="activeSubmission = null"
                 class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-[#182F5A] dark:text-white" x-text="activeSubmission?.student"></h3>
                        <p class="text-xs text-slate-500" x-text="activeSubmission?.email"></p>
                    </div>
                    <button type="button"
                            @click="activeSubmission = null"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                        <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 dark:bg-slate-800/70 px-4 py-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Submitted</span>
                        <span class="font-semibold text-[#182F5A] dark:text-white tabular-nums" x-text="activeSubmission?.submitted_at"></span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-slate-50 dark:bg-slate-800/70 px-4 py-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Marks</span>
                        <span class="font-bold text-[#182F5A] dark:text-white tabular-nums"
                              x-text="activeSubmission?.marks !== null ? `${activeSubmission?.marks} / ${activeSubmission?.total_marks}` : 'Pending grading'"></span>
                    </div>

                    <template x-if="activeSubmission?.file">
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <iconify-icon icon="lucide:file-check-2" class="text-lg text-[#1968b2] shrink-0"></iconify-icon>
                                <span class="font-semibold text-slate-700 dark:text-slate-200 truncate" x-text="activeSubmission?.file"></span>
                            </div>
                            <a :href="activeSubmission?.file_url"
                               target="_blank"
                               class="text-xs font-semibold text-[#1968b2] hover:underline shrink-0">
                                Download
                            </a>
                        </div>
                    </template>

                    <template x-if="activeSubmission?.comment">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Student Comment</p>
                            <p class="rounded-xl bg-slate-50 dark:bg-slate-800/70 p-3.5 text-slate-600 dark:text-slate-300 whitespace-pre-line"
                               x-text="activeSubmission?.comment"></p>
                        </div>
                    </template>

                    <template x-if="activeSubmission?.feedback">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700 mb-1">Assessor Feedback</p>
                            <p class="rounded-xl bg-emerald-50 border border-emerald-200/80 p-3.5 text-emerald-900 whitespace-pre-line"
                               x-text="activeSubmission?.feedback"></p>
                        </div>
                    </template>
                </div>

                <div class="px-6 py-3.5 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                    <button type="button"
                            @click="activeSubmission = null"
                            class="px-4 py-2 rounded-xl bg-[#182F5A] text-white text-xs font-semibold hover:bg-[#155b9d] transition-colors cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
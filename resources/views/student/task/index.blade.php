@extends('student.layouts.app')

@section('content')
    @php
        // Remove this block once passing real $course and $assignments from your controller
        $course = (object) [
            'id' => 1,
            'name' => 'HLTAID011 – Provide First Aid & CPR',
            'code' => 'HLTAID011',
        ];

        $assignments = collect([
            (object) [
                'id' => 1,
                'title' => 'Practical Scenario Assessment: Workplace Emergency',
                'description' => 'Review the provided workplace incident brief and upload your step-by-step DRSABCD response plan and incident report form.',
                'due_date' => now()->addDays(4)->setTime(23, 59),
                'total_marks' => 100,
                'remaining_attempts' => 2,
                'latest_submission' => null,
            ],
            (object) [
                'id' => 2,
                'title' => 'Infection Control & PPE Reflection Worksheet',
                'description' => 'Complete the reflection questions regarding hand hygiene, sharps disposal, and cross-infection prevention during emergency care.',
                'due_date' => now()->subDays(2)->setTime(17, 0),
                'total_marks' => 50,
                'remaining_attempts' => 1,
                'latest_submission' => (object) [
                    'status' => 'resubmit_requested',
                    'marks' => null,
                    'feedback' => 'Please expand on your answer for Question 4 regarding biohazard waste.',
                ],
            ],
            (object) [
                'id' => 3,
                'title' => 'CPR & AED Operation Theory Submission',
                'description' => 'Upload your completed written responses covering adult, child, and infant compression ratios and safe AED pad placement.',
                'due_date' => now()->addDays(10)->setTime(18, 0),
                'total_marks' => 40,
                'remaining_attempts' => 1,
                'latest_submission' => (object) [
                    'status' => 'under_review',
                    'marks' => null,
                ],
            ],
            (object) [
                'id' => 4,
                'title' => 'Pre-Course Legal & Duty of Care Checklist',
                'description' => 'Acknowledge consent requirements, confidentiality, and legal responsibilities as a first aider in Australia.',
                'due_date' => now()->subDays(12)->setTime(23, 59),
                'total_marks' => 20,
                'remaining_attempts' => 0,
                'latest_submission' => (object) [
                    'status' => 'passed',
                    'marks' => 19,
                ],
            ],
            (object) [
                'id' => 5,
                'title' => 'Anaphylaxis & Asthma Action Plan Case Study',
                'description' => 'Analyze the two patient profiles and document the correct administration sequence for adrenaline auto-injectors and bronchodilators.',
                'due_date' => now()->subDays(1)->setTime(23, 59),
                'total_marks' => 60,
                'remaining_attempts' => 2,
                'latest_submission' => null,
            ],
        ]);

        $totalCount = $assignments->count();
        $actionRequiredCount = $assignments->filter(function ($a) {
            $status = $a->latest_submission?->status ?? ($a->due_date && $a->due_date->isPast() ? 'overdue' : 'pending');
            return in_array($status, ['pending', 'overdue', 'resubmit_requested', 'failed']);
        })->count();
        $underReviewCount = $assignments->filter(fn ($a) => in_array($a->latest_submission?->status, ['submitted', 'under_review']))->count();
        $passedCount = $assignments->filter(fn ($a) => $a->latest_submission?->status === 'passed')->count();
    @endphp

    <div class="min-h-screen bg-slate-50/80"
         x-data="{
            activeFilter: 'all',
            search: '',
            matches(status, title) {
                const matchesSearch = !this.search || title.toLowerCase().includes(this.search.toLowerCase());
                if (!matchesSearch) return false;
                if (this.activeFilter === 'all') return true;
                if (this.activeFilter === 'action') return ['pending', 'overdue', 'resubmit_requested', 'failed'].includes(status);
                if (this.activeFilter === 'review') return ['submitted', 'under_review'].includes(status);
                if (this.activeFilter === 'passed') return status === 'passed';
                return true;
            }
         }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#1968b2]">
                        <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                        <span>{{ $course->code ?? 'Course Assessments' }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] tracking-tight">
                        My Assignments
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        {{ $course->name }}
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-2 rounded-full bg-white border border-slate-200 shadow-xs text-xs font-semibold text-slate-600">
                    <iconify-icon icon="lucide:layers" class="text-sm text-[#1968b2]"></iconify-icon>
                    <span>{{ $totalCount }} {{ Str::plural('Assignment', $totalCount) }}</span>
                </div>
            </div>

            {{-- Quick Stats Overview --}}
            @if ($totalCount > 0)
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#182F5A]/5 text-[#182F5A] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:clipboard-list" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Total Tasks</p>
                            <p class="text-xl font-bold text-[#182F5A] leading-tight">{{ $totalCount }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#e4ba70]/20 text-amber-700 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:alert-circle" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Action Needed</p>
                            <p class="text-xl font-bold text-slate-900 leading-tight">{{ $actionRequiredCount }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:hourglass" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Under Review</p>
                            <p class="text-xl font-bold text-slate-900 leading-tight">{{ $underReviewCount }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#70bf47]/15 text-emerald-700 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:check-circle-2" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Completed</p>
                            <p class="text-xl font-bold text-slate-900 leading-tight">{{ $passedCount }}</p>
                        </div>
                    </div>
                </div>

                {{-- Filter Tabs & Search Bar --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                    <div class="inline-flex items-center p-1 bg-slate-200/60 rounded-xl overflow-x-auto">
                        <button type="button"
                                @click="activeFilter = 'all'"
                                :class="activeFilter === 'all' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all duration-150 cursor-pointer">
                            All ({{ $totalCount }})
                        </button>
                        <button type="button"
                                @click="activeFilter = 'action'"
                                :class="activeFilter === 'action' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all duration-150 cursor-pointer">
                            Action Needed ({{ $actionRequiredCount }})
                        </button>
                        <button type="button"
                                @click="activeFilter = 'review'"
                                :class="activeFilter === 'review' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all duration-150 cursor-pointer">
                            In Review ({{ $underReviewCount }})
                        </button>
                        <button type="button"
                                @click="activeFilter = 'passed'"
                                :class="activeFilter === 'passed' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all duration-150 cursor-pointer">
                            Passed ({{ $passedCount }})
                        </button>
                    </div>
                </div>
            @endif

            {{-- Assignments List --}}
            <div class="space-y-4">
                @forelse ($assignments as $assignment)
                    @php
                        $isOverdue = $assignment->due_date && $assignment->due_date->isPast();
                        $submission = $assignment->latest_submission;
                        $status = $submission?->status ?? ($isOverdue ? 'overdue' : 'pending');

                        $statusConfig = match ($status) {
                            'passed' => [
                                'label' => 'Passed',
                                'icon' => 'lucide:check-circle-2',
                                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                'bar' => 'bg-[#70bf47]',
                            ],
                            'failed' => [
                                'label' => 'Not Passed',
                                'icon' => 'lucide:x-circle',
                                'badge' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                'bar' => 'bg-rose-500',
                            ],
                            'resubmit_requested' => [
                                'label' => 'Resubmit Requested',
                                'icon' => 'lucide:rotate-ccw',
                                'badge' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                'bar' => 'bg-[#e4ba70]',
                            ],
                            'submitted', 'under_review' => [
                                'label' => 'Under Review',
                                'icon' => 'lucide:clock',
                                'badge' => 'bg-sky-50 text-[#1968b2] border-sky-200/80',
                                'bar' => 'bg-[#1968b2]',
                            ],
                            'overdue' => [
                                'label' => 'Overdue',
                                'icon' => 'lucide:alert-triangle',
                                'badge' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                'bar' => 'bg-rose-500',
                            ],
                            default => [
                                'label' => 'Pending',
                                'icon' => 'lucide:circle-dashed',
                                'badge' => 'bg-slate-100 text-slate-700 border-slate-200/80',
                                'bar' => 'bg-[#182F5A]',
                            ],
                        };

                        $canSubmit = $assignment->remaining_attempts > 0 && (!$submission || in_array($status, ['failed', 'resubmit_requested']));
                        $scorePercent = ($status === 'passed' && $assignment->total_marks > 0)
                            ? min(100, round(($submission->marks / $assignment->total_marks) * 100))
                            : 0;
                    @endphp

                    <article
                        x-show="matches('{{ $status }}', @js($assignment->title))"
                        x-transition.opacity.duration.150ms
                        class="group relative bg-white rounded-2xl border border-slate-200/90 hover:border-slate-300 shadow-xs hover:shadow-md transition-all duration-200 overflow-hidden">

                        {{-- Subtle Left Status Bar --}}
                        <span class="absolute inset-y-0 left-0 w-1 {{ $statusConfig['bar'] }}"></span>

                        <div class="p-5 sm:p-6 pl-6 sm:pl-7">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">

                                {{-- Left Content --}}
                                <div class="flex-1 min-w-0 space-y-2.5">
                                    {{-- Status Badge + Due Date Alert --}}
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusConfig['badge'] }}">
                                            <iconify-icon icon="{{ $statusConfig['icon'] }}" class="text-sm"></iconify-icon>
                                            <span>{{ $statusConfig['label'] }}</span>
                                        </span>

                                        @if ($status === 'resubmit_requested' && !empty($submission?->feedback))
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-amber-700">
                                                <iconify-icon icon="lucide:message-square-text" class="text-sm"></iconify-icon>
                                                <span>Assessor feedback available</span>
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Title --}}
                                    <h3 class="text-base sm:text-lg font-bold text-[#182F5A] group-hover:text-[#1968b2] transition-colors leading-snug">
                                        {{ $assignment->title }}
                                    </h3>

                                    {{-- Description --}}
                                    @if ($assignment->description)
                                        <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">
                                            {{ $assignment->description }}
                                        </p>
                                    @endif

                                    {{-- Metadata Row --}}
                                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-1 text-xs font-medium text-slate-500">
                                        <span class="inline-flex items-center gap-1.5 {{ ($isOverdue && !in_array($status, ['passed', 'submitted', 'under_review'])) ? 'text-rose-600 font-semibold' : '' }}">
                                            <iconify-icon icon="lucide:calendar" class="text-sm {{ ($isOverdue && !in_array($status, ['passed', 'submitted', 'under_review'])) ? 'text-rose-500' : 'text-slate-400' }}"></iconify-icon>
                                            @if ($assignment->due_date)
                                                <span>{{ $isOverdue && $status !== 'passed' ? 'Was due' : 'Due' }}</span>
                                                <time class="tabular-nums">{{ $assignment->due_date->format('M d, Y · h:i A') }}</time>
                                            @else
                                                <span>No deadline</span>
                                            @endif
                                        </span>

                                        @if ($assignment->total_marks !== null)
                                            <span class="inline-flex items-center gap-1.5">
                                                <iconify-icon icon="lucide:award" class="text-sm text-slate-400"></iconify-icon>
                                                <span class="tabular-nums">{{ $assignment->total_marks }} marks</span>
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-1.5">
                                            <iconify-icon icon="lucide:repeat" class="text-sm {{ $assignment->remaining_attempts > 0 ? 'text-slate-400' : 'text-rose-400' }}"></iconify-icon>
                                            <span class="{{ $assignment->remaining_attempts > 0 ? '' : 'text-rose-600' }}">
                                                {{ $assignment->remaining_attempts }} {{ Str::plural('attempt', $assignment->remaining_attempts) }} left
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                {{-- Right Actions & Score --}}
                                <div class="flex flex-row flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                                    @if ($status === 'passed')
                                        <div class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-emerald-50/80 border border-emerald-200/80 mr-1">
                                            <div class="text-right">
                                                <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700/80 leading-none">Score</p>
                                                <p class="text-sm font-bold text-emerald-800 tabular-nums mt-0.5">
                                                    {{ $submission->marks }}<span class="text-emerald-600/70 font-medium">/{{ $assignment->total_marks }}</span>
                                                </p>
                                            </div>
                                            <div class="w-9 h-9 rounded-full bg-white border border-emerald-200 flex items-center justify-center text-xs font-bold text-emerald-700 tabular-nums">
                                                {{ $scorePercent }}%
                                            </div>
                                        </div>
                                    @endif

                                    <a href="{{ route('student.tasks.show', ['course' => $course->id, 'assignment' => $assignment->id]) }}"
                                       class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 hover:text-[#182F5A] active:scale-[0.98] transition-all">
                                        <iconify-icon icon="lucide:eye" class="text-base text-slate-500"></iconify-icon>
                                        <span>View</span>
                                    </a>

                                    @if ($canSubmit)
                                        <a href="{{ route('student.tasks.submit', ['course' => $course->id, 'assignment' => $assignment->id]) }}"
                                           class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-sm font-semibold text-white bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.98] shadow-xs transition-all">
                                            <iconify-icon icon="{{ $submission ? 'lucide:rotate-ccw' : 'lucide:upload' }}" class="text-base"></iconify-icon>
                                            <span>{{ $submission ? 'Resubmit' : 'Submit' }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    {{-- Empty State: No Assignments in Course --}}
                    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 sm:p-16 text-center">
                        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#182F5A]/5 text-[#1968b2] flex items-center justify-center mb-4">
                            <iconify-icon icon="lucide:inbox" class="text-3xl"></iconify-icon>
                        </div>
                        <h3 class="text-lg font-bold text-[#182F5A] mb-1.5">All caught up!</h3>
                        <p class="text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">
                            You currently have no assignments published for this course. Check back later for new tasks.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection

@extends('student.layouts.app')

@section('content')
    @php
        $isOverdue = $assignment->due_date && $assignment->due_date->isPast();
        $isGraded = $submission?->status === 'graded';
        $statusMeta = $submission?->status === 'graded'
            ? [
                'label' => $submission->passed ? 'Passed' : 'Not Passed',
                'icon' => $submission->passed ? 'lucide:check-circle-2' : 'lucide:x-circle',
                'classes' => $submission->passed
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200/80'
                    : 'bg-rose-50 text-rose-700 border-rose-200/80',
            ]
            : ($submission?->status === 'resubmission_required'
            ? [
                'label' => 'Resubmission Requested',
                'icon' => 'lucide:rotate-ccw',
                'classes' => 'bg-amber-50 text-amber-800 border-amber-200/80',
            ]
            : ($submission
                ? [
                    'label' => $submission->status === 'under_review' ? 'Under Review' : 'Submitted',
                    'icon' => 'lucide:clock',
                    'classes' => 'bg-sky-50 text-[#1968b2] border-sky-200/80',
                ]
                : [
                    'label' => $isOverdue ? 'Overdue' : 'Pending',
                    'icon' => $isOverdue ? 'lucide:alert-triangle' : 'lucide:circle-dashed',
                    'classes' => $isOverdue
                        ? 'bg-rose-50 text-rose-700 border-rose-200/80'
                        : 'bg-amber-50 text-amber-800 border-amber-200/80',
                ]));
    @endphp

    <div class="min-h-screen bg-slate-50/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

            {{-- Flash Alerts --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3.5 text-sm font-medium text-emerald-800 shadow-xs">
                    <iconify-icon icon="lucide:check-circle-2" class="text-lg text-[#70bf47] shrink-0 mt-0.5"></iconify-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 px-4 py-3.5 text-sm font-medium text-rose-800 shadow-xs">
                    <iconify-icon icon="lucide:alert-circle" class="text-lg text-rose-600 shrink-0 mt-0.5"></iconify-icon>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Breadcrumb Back Link --}}
            <div class="mb-6">
                <a href="{{ route('student.tasks.index', ['course' => $assignment->course->id]) }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-[#1968b2] transition-colors">
                    <iconify-icon icon="lucide:arrow-left" class="text-base"></iconify-icon>
                    <span>Back to Assignments</span>
                </a>
            </div>

            {{-- Assignment Header Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-[#182F5A]/5 border border-[#182F5A]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:file-text" class="text-2xl sm:text-3xl"></iconify-icon>
                        </div>

                        <div class="min-w-0 space-y-1.5">
                            <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#1968b2]">
                                <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                                <span>{{ $assignment->course->name }}</span>
                            </div>

                            <h1 class="text-xl sm:text-2xl font-bold text-[#182F5A] tracking-tight leading-snug">
                                {{ $assignment->title }}
                            </h1>

                            @if ($assignment->description)
                                <p class="pt-1 text-sm text-slate-500 leading-relaxed max-w-3xl">
                                    {{ $assignment->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-semibold border {{ $statusMeta['classes'] }}">
                            <iconify-icon icon="{{ $statusMeta['icon'] }}" class="text-base"></iconify-icon>
                            <span>{{ $statusMeta['label'] }}</span>
                        </span>
                    </div>
                </div>

                {{-- Metadata Strip --}}
                <div class="flex flex-wrap items-center gap-3 mt-6 pt-6 border-t border-slate-100">
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/60 text-xs sm:text-sm font-medium {{ ($isOverdue && !$isGraded && !$submission) ? 'text-rose-600' : 'text-slate-700' }}">
                        <iconify-icon icon="lucide:calendar-clock" class="text-base {{ ($isOverdue && !$isGraded && !$submission) ? 'text-rose-500' : 'text-[#1968b2]' }}"></iconify-icon>
                        @if ($assignment->due_date)
                            <span>{{ $isOverdue ? 'Was due' : 'Due' }} <time class="tabular-nums font-semibold">{{ $assignment->due_date->format('d M Y, h:i A') }}</time></span>
                        @else
                            <span>No deadline</span>
                        @endif
                    </div>

                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/60 text-xs sm:text-sm font-medium text-slate-700">
                        <iconify-icon icon="lucide:award" class="text-base text-[#e4ba70]"></iconify-icon>
                        <span class="tabular-nums font-semibold">{{ $assignment->total_marks }} Marks</span>
                    </div>
                </div>
            </section>

            {{-- Main Content Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                {{-- Left Column: Instructions & Submission --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Instructions --}}
                    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8">
                        <div class="flex items-center gap-2.5 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center">
                                <iconify-icon icon="lucide:list-checks" class="text-lg"></iconify-icon>
                            </div>
                            <h2 class="text-lg font-bold text-[#182F5A]">Instructions</h2>
                        </div>

                        @if ($assignment->instructions)
                            <div class="text-sm leading-7 text-slate-600 whitespace-pre-line">
                                {{ $assignment->instructions }}
                            </div>
                        @else
                            <div class="rounded-xl bg-slate-50 border border-slate-200/60 p-4 text-sm text-slate-400 flex items-center gap-2">
                                <iconify-icon icon="lucide:info" class="text-base shrink-0"></iconify-icon>
                                <span>No instructions provided for this assessment.</span>
                            </div>
                        @endif
                    </section>

                    {{-- Existing Submission --}}
                    @if ($submission)
                        <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8">
                            <div class="flex items-center justify-between gap-4 mb-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                        <iconify-icon icon="lucide:folder-check" class="text-lg"></iconify-icon>
                                    </div>
                                    <h2 class="text-lg font-bold text-[#182F5A]">Your Submission</h2>
                                </div>

                                @if ($submission->marks !== null)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-sm font-bold tabular-nums {{ $submission->status === 'resubmission_required' ? 'bg-amber-50 border-amber-200/80 text-amber-800' : 'bg-emerald-50 border-emerald-200/80 text-emerald-700' }}">
                                        <iconify-icon icon="lucide:trophy" class="text-sm"></iconify-icon>
                                        <span>{{ $submission->marks }} / {{ $assignment->total_marks }}</span>
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-5">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Submitted On</p>
                                    <p class="mt-1 inline-flex items-center gap-1.5 text-sm font-medium text-slate-700 tabular-nums">
                                        <iconify-icon icon="lucide:clock" class="text-base text-slate-400"></iconify-icon>
                                        <span>{{ $submission->submitted_at?->format('d M Y, h:i A') ?? '—' }}</span>
                                    </p>
                                </div>

                                @if ($submission->file)
                                    <div class="flex items-center justify-between gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-[#1968b2] flex items-center justify-center shrink-0">
                                                <iconify-icon icon="lucide:file-check-2" class="text-xl"></iconify-icon>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-[#182F5A] truncate">Submitted File</p>
                                                <p class="text-xs text-slate-500 truncate">{{ basename($submission->file) }}</p>
                                            </div>
                                        </div>

                                        <a href="{{ $submission->file_url }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#1968b2] bg-white border border-slate-200 hover:bg-sky-50 hover:border-sky-200 transition-colors shrink-0">
                                            <iconify-icon icon="lucide:external-link" class="text-sm"></iconify-icon>
                                            <span>View</span>
                                        </a>
                                        <a href="{{ $submission->file_url }}" download
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors shrink-0">
                                            <iconify-icon icon="lucide:download" class="text-sm"></iconify-icon>
                                            <span>Download</span>
                                        </a>
                                    </div>
                                @endif

                                @if ($submission->comment)
                                    <div class="pt-1">
                                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Your Comment</p>
                                        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50/70 rounded-xl p-4 border border-slate-100">
                                            {{ $submission->comment }}
                                        </p>
                                    </div>
                                @endif

                                @if ($submission->feedback)
                                    <div class="p-4 rounded-xl bg-emerald-50/80 border border-emerald-200/80">
                                        <div class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                                            <iconify-icon icon="lucide:message-square-text" class="text-sm text-[#70bf47]"></iconify-icon>
                                            <span>Assessor Feedback</span>
                                        </div>
                                        <p class="mt-2 text-sm text-emerald-900 leading-relaxed whitespace-pre-line">
                                            {{ $submission->feedback }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </section>
                    @endif
                </div>

                {{-- Right Column: Attachment & Action Card --}}
                <div class="space-y-6 lg:sticky lg:top-6">

                    {{-- Assignment Attachment --}}
                    @if ($assignment->attachment)
                        <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                            <div class="flex items-center gap-2 mb-4">
                                <iconify-icon icon="lucide:paperclip" class="text-lg text-[#1968b2]"></iconify-icon>
                                <h2 class="text-base font-bold text-[#182F5A]">Assignment Brief</h2>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-3.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                                        <iconify-icon icon="lucide:file-down" class="text-lg"></iconify-icon>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700 break-all leading-snug">
                                        {{ basename($assignment->attachment) }}
                                    </p>
                                </div>

                                <a href="{{ $assignment->attachment_url }}"
                                   target="_blank"
                                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#182F5A] hover:bg-[#155b9d] text-white text-sm font-semibold transition-colors">
                                    <iconify-icon icon="lucide:external-link" class="text-base"></iconify-icon>
                                    <span>View File</span>
                                </a>
                                <a href="{{ $assignment->attachment_url }}" download
                                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-white text-sm font-semibold transition-colors">
                                    <iconify-icon icon="lucide:download" class="text-base"></iconify-icon>
                                    <span>Download File</span>
                                </a>
                            </div>
                        </section>
                    @endif

                    {{-- Submission Action Card --}}
                    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                        @if ($isGraded && $submission->passed)
                            <div class="text-center py-2">
                                <div class="mx-auto w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-[#70bf47] flex items-center justify-center">
                                    <iconify-icon icon="lucide:badge-check" class="text-3xl"></iconify-icon>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-[#182F5A]">Assignment Graded</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    You received
                                    <span class="font-bold text-emerald-700 tabular-nums">
                                        {{ $submission->marks }} / {{ $assignment->total_marks }}
                                    </span>
                                </p>
                            </div>
                        @else
                            <div class="flex items-center gap-2 mb-2">
                                <iconify-icon icon="lucide:upload-cloud" class="text-lg text-[#1968b2]"></iconify-icon>
                                <h2 class="text-base font-bold text-[#182F5A]">
                                    {{ $submission ? 'Resubmit Assignment' : 'Submit Assignment' }}
                                </h2>
                            </div>

                            @if ($assignment->due_date)
                                <p class="text-sm text-slate-500 leading-relaxed">
                                    @if ($isOverdue)
                                        <span class="inline-flex items-center gap-1.5 text-rose-600 font-semibold">
                                            <iconify-icon icon="lucide:alert-circle" class="text-base"></iconify-icon>
                                            <span>Submission deadline has passed.</span>
                                        </span>
                                    @else
                                        <span>Deadline: <strong class="text-slate-700 tabular-nums">{{ $assignment->due_date->format('d M Y, h:i A') }}</strong></span>
                                    @endif
                                </p>
                            @endif

                            @if ($canSubmit)
                                <a href="{{ route('student.tasks.submit', ['course' => $assignment->course->id, 'assignment' => $assignment->id]) }}"
                                   class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.99] text-white text-sm font-semibold shadow-xs transition-all">
                                    <iconify-icon icon="{{ $submission ? 'lucide:rotate-ccw' : 'lucide:upload' }}" class="text-base"></iconify-icon>
                                    <span>{{ $submission ? 'Resubmit Assignment' : 'Submit Assignment' }}</span>
                                </a>
                            @endif
                        @endif
                    </section>

                </div>
            </div>

        </div>
    </div>
@endsection

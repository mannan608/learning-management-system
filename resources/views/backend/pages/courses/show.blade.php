@extends('backend.layouts.app')

@section('content')
    @php
        $contentModules = $course->contentModules;
        $quizModules = $course->quizModules;
        $contentLessonCount = $contentModules->sum(fn ($module) => $module->lessons->count());
        $quizLessonCount = $quizModules->sum(fn ($module) => $module->lessons->count());
        $documents = $course->documents;
        $slots = $course->slots;
        $tiers = $course->permissionRoles;
        $isActive = $course->status === 'active';
    @endphp

    <div class="min-h-screen w-full scroll-smooth bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            <!-- ADMIN PAGE HEADER -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 md:flex-row md:items-center">
                    <div>
                        
                            <h1
                                class="inline-flex items-center gap-1.5 rounded-md bg-brand-50 px-2.5 py-1 text-xl sm:text-2xl font-semibold text-brand-700 ring-1 ring-inset ring-brand-600/20">
                                <iconify-icon icon="lucide:layers" class="text-xl"></iconify-icon>
                               Course Management
                        </h1>
                        <h1 class="mt-2.5 text-lg font-bold tracking-tight text-slate-900 sm:text-xl">
                            {{ $course->name }}
                        </h1>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-3">
                        <span
                            class="inline-flex items-center gap-2 rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $isActive ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                            <iconify-icon icon="{{ $isActive ? 'lucide:check-circle-2' : 'lucide:x-circle' }}"
                                class="text-sm {{ $isActive ? 'text-emerald-600' : 'text-slate-500' }}"></iconify-icon>
                            {{ ucfirst($course->status ?? 'unknown') }}
                            @if ($course->price !== null)
                                &bull; ${{ number_format((float) $course->price, 2) }} AUD Base
                            @endif
                        </span>
                    </div>
                </div>

                <!-- 4 QUICK MODULE JUMP CARDS -->
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- 01: Course Content (Emerald) -->
                    <a href="#course-content-module"
                        class="group flex flex-col justify-between rounded-xl border border-emerald-200/80 bg-emerald-50/40 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/80">
                        <div class="flex items-center justify-between">
                            <span
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                <iconify-icon icon="lucide:book-open" class="text-lg"></iconify-icon>
                            </span>
                            <span
                                class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 transition group-hover:translate-y-0.5">
                                01 &bull; Jump
                                <iconify-icon icon="lucide:arrow-down-to-line" class="text-sm"></iconify-icon>
                            </span>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-sm font-semibold text-slate-900">Course Content Module</h2>
                            <p class="mt-0.5 text-xs text-slate-600">
                                Modules ({{ $contentModules->count() }}) &amp; Lessons ({{ $contentLessonCount }})
                            </p>
                        </div>
                    </a>

                    <!-- 02: Quiz Module (Rose) -->
                    <a href="#course-quiz-module"
                        class="group flex flex-col justify-between rounded-xl border border-rose-200/80 bg-rose-50/40 p-4 transition hover:border-rose-300 hover:bg-rose-50/80">
                        <div class="flex items-center justify-between">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 text-rose-700">
                                <iconify-icon icon="lucide:help-circle" class="text-lg"></iconify-icon>
                            </span>
                            <span
                                class="inline-flex items-center gap-1 text-xs font-semibold text-rose-700 transition group-hover:translate-y-0.5">
                                02 &bull; Jump
                                <iconify-icon icon="lucide:arrow-down-to-line" class="text-sm"></iconify-icon>
                            </span>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-sm font-semibold text-slate-900">Quiz Module</h2>
                            <p class="mt-0.5 text-xs text-slate-600">
                                Modules ({{ $quizModules->count() }}) &amp; Lessons ({{ $quizLessonCount }})
                            </p>
                        </div>
                    </a>

                    <!-- 03: Tier Permissions (Amber) -->
                    <a href="#student-tier-permissions"
                        class="group flex flex-col justify-between rounded-xl border border-amber-200/80 bg-amber-50/40 p-4 transition hover:border-amber-300 hover:bg-amber-50/80">
                        <div class="flex items-center justify-between">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-800">
                                <iconify-icon icon="lucide:shield-check" class="text-lg"></iconify-icon>
                            </span>
                            <span
                                class="inline-flex items-center gap-1 text-xs font-semibold text-amber-800 transition group-hover:translate-y-0.5">
                                03 &bull; Jump
                                <iconify-icon icon="lucide:arrow-down-to-line" class="text-sm"></iconify-icon>
                            </span>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-sm font-semibold text-slate-900">Tier Permissions</h2>
                            <p class="mt-0.5 text-xs text-slate-600">
                                {{ $tiers->isEmpty() ? 'No tiers configured' : $tiers->pluck('name')->implode(', ') }}
                            </p>
                        </div>
                    </a>

                    <!-- 04: Course Documents (Sky) -->
                    <a href="#student-documents-module"
                        class="group flex flex-col justify-between rounded-xl border border-sky-200/80 bg-sky-50/40 p-4 transition hover:border-sky-300 hover:bg-sky-50/80">
                        <div class="flex items-center justify-between">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                                <iconify-icon icon="lucide:file-text" class="text-lg"></iconify-icon>
                            </span>
                            <span
                                class="inline-flex items-center gap-1 text-xs font-semibold text-sky-700 transition group-hover:translate-y-0.5">
                                04 &bull; Jump
                                <iconify-icon icon="lucide:arrow-down-to-line" class="text-sm"></iconify-icon>
                            </span>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-sm font-semibold text-slate-900">Course Documents</h2>
                            <p class="mt-0.5 text-xs text-slate-600">
                                {{ $documents->count() }} {{ \Illuminate\Support\Str::plural('file', $documents->count()) }}
                                &bull; PDFs &amp; manuals
                            </p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- COURSE SLOTS OVERVIEW -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Upcoming &amp; Active Training Slots</h2>
                        <p class="text-xs text-slate-500">Scheduled practical sessions and seat availability</p>
                    </div>
                    <a href="{{ role_route('role.course-slots.create', ['course' => $course->id]) }}"
                        class="inline-flex items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        + Add Course Slot
                    </a>
                </div>

                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr
                                    class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="px-5 py-3.5">Date &amp; Time</th>
                                    <th class="px-5 py-3.5">Location</th>
                                    <th class="px-5 py-3.5">Availability</th>
                                    <th class="px-5 py-3.5 text-right">Rate &amp; Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white text-sm">
                                @forelse ($slots as $slot)
                                    @php
                                        $seats = (int) $slot->available_seats;
                                        $timeLabel = collect([$slot->start_time, $slot->end_time])
                                            ->filter()
                                            ->map(fn ($time) => \Illuminate\Support\Carbon::parse($time)->format('g:i A'))
                                            ->implode(' – ');
                                    @endphp
                                    <tr class="transition hover:bg-slate-50/70">
                                        <td class="px-5 py-4 font-medium text-slate-900">
                                            {{ $slot->training_date?->format('D, M d') ?? '—' }}
                                            @if ($timeLabel !== '')
                                                &bull; {{ $timeLabel }}
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $slot->trainingCenter->name ?? '—' }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $seats > 0 ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-rose-600/20' }}">
                                                <span
                                                    class="h-1.5 w-1.5 rounded-full {{ $seats > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                                {{ $seats > 0 ? $seats . ' Seats Left' : 'Sold Out' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <a href="{{ role_route('role.course-slots.edit', ['course_slot' => $slot]) }}"
                                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-brand-300 hover:text-brand-700">
                                                Manage
                                                @if ($slot->price !== null)
                                                    &bull; ${{ number_format((float) $slot->price, 2) }}
                                                @endif
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">
                                            No training slots scheduled for this course yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SECTION 1: COURSE CONTENT MODULE -->
            <div id="course-content-module" class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Course Content Module</h2>
                        <p class="text-xs text-slate-500">Lessons, clinical walkthroughs, and practical guides</p>
                    </div>
                    <a href="{{ role_route('role.courses.contents.create', ['course' => $course->id]) }}"
                        class="inline-flex items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        + Add Content Module
                    </a>
                </div>

                <div class="mt-3 divide-y divide-slate-100">
                    @forelse ($contentModules as $module)
                        <div class="py-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span
                                        class="inline-flex h-6 min-w-6 items-center justify-center rounded-md border border-slate-200 bg-white px-1.5 text-xs font-semibold tabular-nums text-slate-600">
                                        {{ $loop->iteration }}
                                    </span>
                                    <p class="text-sm font-semibold text-slate-900">{{ $module->title }}</p>
                                    <span
                                        class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-600">
                                        {{ $module->lessons->count() }}
                                        {{ \Illuminate\Support\Str::plural('Lesson', $module->lessons->count()) }}
                                    </span>
                                </div>
                                <a href="{{ role_route('role.courses.contents.edit', ['course' => $course, 'module' => $module]) }}"
                                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    Edit
                                </a>
                            </div>

                            @if ($module->lessons->isNotEmpty())
                                <ul class="mt-2 space-y-1.5 pl-8">
                                    @foreach ($module->lessons as $lesson)
                                        <li class="flex items-center gap-2 text-sm text-slate-600">
                                            <iconify-icon icon="lucide:dot" class="text-base text-slate-400"></iconify-icon>
                                            {{ $lesson->title }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-2 pl-8 text-xs text-slate-400">No lessons in this module yet.</p>
                            @endif
                        </div>
                    @empty
                        <div class="py-10 text-center text-sm text-slate-500">
                            No content modules yet. Add a content module to organize lessons for this course.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- SECTION 2: COURSE QUIZ MODULE -->
            <div id="course-quiz-module" class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Course Quiz Module</h2>
                        <p class="text-xs text-slate-500">Assessment questions, grading weights, and reference answers</p>
                    </div>
                    <a href="{{ role_route('role.courses.quizzes.create', ['course' => $course->id]) }}"
                        class="inline-flex items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        + Add Quiz Module
                    </a>
                </div>

               <div class="mt-4 space-y-3">
    @forelse ($quizModules as $module)
        <div class="group rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900 shadow-2xs transition-colors hover:border-slate-300 dark:hover:border-white/20">
            {{-- Module Header --}}
            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-5">
                <div class="flex min-w-0 flex-wrap items-center gap-2.5">
                    <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-slate-200/90 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] px-2 text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-200">
                        {{ $loop->iteration }}
                    </span>

                    <h4 class="truncate text-sm font-semibold text-slate-900 dark:text-white">
                        {{ $module->title }}
                    </h4>

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                        <iconify-icon icon="lucide:book-open" class="text-xs text-slate-400 dark:text-slate-500"></iconify-icon>
                        <span>
                            {{ $module->lessons->count() }}
                            {{ \Illuminate\Support\Str::plural('Lesson', $module->lessons->count()) }}
                        </span>
                    </span>
                </div>

                <a
                    href="{{ role_route('role.courses.quizzes.edit', ['course' => $course, 'module' => $module]) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 shadow-2xs transition-colors hover:bg-slate-50 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white"
                >
                    <iconify-icon icon="lucide:pencil" class="text-xs text-slate-500 dark:text-slate-400"></iconify-icon>
                    <span>Edit</span>
                </a>
            </div>

            {{-- Lessons List --}}
            <div class="border-t border-slate-100 dark:border-white/[0.06] bg-slate-50/60 dark:bg-white/[0.015] px-4 py-3 sm:px-5 rounded-b-2xl">
                @if ($module->lessons->isNotEmpty())
                    <ul class="space-y-1.5">
                        @foreach ($module->lessons as $lesson)
                            <li class="flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-sm text-slate-700 dark:text-slate-300 transition-colors hover:bg-white dark:hover:bg-white/[0.04]">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400">
                                    <iconify-icon icon="lucide:file-check-2" class="text-xs"></iconify-icon>
                                </span>
                                <span class="truncate">{{ $lesson->title }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="flex items-center gap-2 px-1 py-0.5 text-xs text-slate-500 dark:text-slate-400">
                        <iconify-icon icon="lucide:info" class="text-sm text-slate-400 dark:text-slate-500"></iconify-icon>
                        <span>No lessons in this module yet.</span>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 bg-slate-50/50 dark:bg-white/[0.02] px-6 py-12 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 text-slate-400 dark:text-slate-500 shadow-2xs">
                <iconify-icon icon="lucide:layers" class="text-xl"></iconify-icon>
            </div>
            <p class="text-sm font-semibold text-slate-900 dark:text-white">No quiz modules yet</p>
            <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                Add a quiz module to organize assessments and lessons for this course.
            </p>
        </div>
    @endforelse
</div>
            </div>

            <!-- SECTION 3: VIEW / DOWNLOAD DOCUMENTS -->
            <div id="student-documents-module"
                class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Student Documents</h2>
                        <p class="text-xs text-slate-500">Downloadable PDF handouts and reference sheets by tier</p>
                    </div>
                    <a href="{{ role_route('role.course.documents.index', ['course' => $course->id]) }}"
                        class="inline-flex items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        + Upload Document
                    </a>
                </div>

                <div class="mt-3 divide-y divide-slate-100">
                    @forelse ($documents as $document)
                        @php $fileUrl = asset($document->file); @endphp
                        <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $document->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $document->formatted_size }}
                                    @if ($document->extension)
                                        &bull; {{ strtoupper($document->extension) }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ $fileUrl }}" target="_blank"
                                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                    View
                                </a>
                                <a href="{{ $fileUrl }}" download
                                    class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                                    Download
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-sm text-slate-500">
                            No documents uploaded for this course yet.
                        </div>
                    @endforelse
                </div>
            </div>

             <!-- SECTION 4: STUDENT TIER PERMISSIONS -->
            <div id="student-tier-permissions"
                class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Student Tier Permissions</h2>
                        <p class="text-xs text-slate-500">Access rules for Silver, Gold, and Premium enrollments</p>
                    </div>
                    <a href=""
                        class="inline-flex items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        + Create Permission
                    </a>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between">
                            <span class="rounded-md bg-slate-200 px-2.5 py-0.5 text-xs font-bold text-slate-800">
                                SILVER
                            </span>
                            <span class="text-xs font-medium text-slate-500">Base Tier</span>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-900">Core Modules &amp; Basic Quiz</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Access to introductory lessons, core CPR quiz, and standard emergency action poster.
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between">
                            <span
                                class="rounded-md bg-brand-50 px-2.5 py-0.5 text-xs font-bold text-brand-700 ring-1 ring-inset ring-brand-600/20">
                                GOLD
                            </span>
                            <span class="text-xs font-medium text-slate-500">Mid Tier</span>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-900">Silver + Practical Labs &amp; Checklists</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Unlocks emergency scenario modules, full quiz bank, and practical assessment checklists.
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between">
                            <span
                                class="rounded-md bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-800 ring-1 ring-inset ring-amber-600/20">
                                PREMIUM
                            </span>
                            <span class="text-xs font-medium text-slate-500">Full Access</span>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-900">Full Course, Case Studies &amp; Manuals</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Complete access to all modules, unlimited quiz attempts, and clinical field manuals.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

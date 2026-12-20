@extends('backend.layouts.app')

@section('content')
    <div class="min-h-screen w-full scroll-smooth bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            <!-- ADMIN PAGE HEADER -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 md:flex-row md:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-md bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700 ring-1 ring-inset ring-brand-600/20">
                                <iconify-icon icon="lucide:layers" class="text-sm"></iconify-icon>
                                Course Management
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                <iconify-icon icon="lucide:heart-pulse" class="text-sm text-brand-600"></iconify-icon>
                                HLTAID011 &bull; Provide First Aid &amp; CPR
                            </span>
                        </div>
                        <h1 class="mt-2.5 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                            Course Builder, Quizzes, Tiers &amp; Documents
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage lessons, assessments, student tier permissions, training slots, and study files.
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-3">
                        <span
                            class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800">
                            <iconify-icon icon="lucide:check-circle-2" class="text-sm text-emerald-600"></iconify-icon>
                            Published &bull; $135 AUD Base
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
                            <p class="mt-0.5 text-xs text-slate-600">3 modules &bull; Lessons &amp; guides</p>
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
                            <p class="mt-0.5 text-xs text-slate-600">2 Quiz Modules &bull; Assessments</p>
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
                            <p class="mt-0.5 text-xs text-slate-600">Silver, Gold &amp; Premium access</p>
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
                            <p class="mt-0.5 text-xs text-slate-600">2 files &bull; PDFs &amp; manuals</p>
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
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4 font-medium text-slate-900">
                                        Sat, Dec 19 &bull; 9:00 AM &ndash; 4:30 PM
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        Downtown Medical Campus
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            3 Seats Left
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="#book"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-brand-300 hover:text-brand-700">
                                            Manage &bull; $145
                                        </a>
                                    </td>
                                </tr>

                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4 font-medium text-slate-900">
                                        Mon, Dec 21 &bull; 5:30 PM &ndash; 10:00 PM
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        Northside Simulation Lab
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            6 Seats Open
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="#book"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-brand-300 hover:text-brand-700">
                                            Manage &bull; $95
                                        </a>
                                    </td>
                                </tr>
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
                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">1. Scene Safety &amp; DRSABCD Action Plan</p>
                            <p class="mt-0.5 text-xs text-slate-500">Video Lesson &bull; 14 mins &bull; Silver &amp; Above
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="#"
                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">2. Adult &amp; Child CPR + AED Pad Placement
                            </p>
                            <p class="mt-0.5 text-xs text-slate-500">Practical Guide &bull; 22 mins &bull; Gold &amp; Above
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="#"
                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">3. Trauma Case Studies &amp; Paramedic
                                Walkthroughs</p>
                            <p class="mt-0.5 text-xs text-slate-500">Case Study &bull; 28 mins &bull; Premium Only</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="#"
                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                        </div>
                    </div>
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

                <div class="mt-3 divide-y divide-slate-100">
                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Q1. Target chest compression rate for adult
                                CPR?</p>
                            <p class="mt-0.5 text-xs text-slate-500">10 Points &bull; Answer: 100&ndash;120
                                compressions/min</p>
                        </div>
                        <a href="#"
                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Q2. Pediatric AED pad placement &amp; safety
                                check</p>
                            <p class="mt-0.5 text-xs text-slate-500">15 Points &bull; Answer: Anterior-posterior or
                                pediatric pads</p>
                        </div>
                        <a href="#"
                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>
                    </div>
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
                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">DRSABCD Emergency Action Chart.pdf</p>
                            <p class="mt-0.5 text-xs text-slate-500">1.8 MB &bull; Silver Tier</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="#"
                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                View
                            </a>
                            <a href="#"
                                class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                                Download
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Paramedic Clinical Field Manual.pdf</p>
                            <p class="mt-0.5 text-xs text-slate-500">6.4 MB &bull; Premium Tier</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="#"
                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                View
                            </a>
                            <a href="#"
                                class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                                Download
                            </a>
                        </div>
                    </div>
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
                    <a href="{{ role_route('role.courses.permissions.create', ['course' => $course->id]) }}"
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

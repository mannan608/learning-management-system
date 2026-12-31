@extends('student.layouts.app')

@section('content')
    <main x-data="courseDetailPage()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- 1. Breadcrumb & Top Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('student.dashboard') }}"
                    class="inline-flex items-center gap-1.5 hover:text-[#182F5A] transition">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    Back to Dashboard
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-400">My Courses</span>
                <span class="text-slate-300">/</span>
                <span class="font-semibold text-[#182F5A]" x-text="course.code"></span>
            </nav>

            <div class="flex items-center gap-2.5">
                <a :href="course.resourcesUrl"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white ring-1 ring-slate-200 hover:bg-slate-50 text-xs font-semibold text-[#182F5A] transition">
                    <iconify-icon icon="lucide:folder-down" class="text-sm text-[#1968b2]"></iconify-icon>
                    All Materials
                </a>
                <button @click="resumeNextLesson()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#182F5A] hover:bg-[#1968b2] text-white text-xs font-semibold shadow-sm transition">
                    <iconify-icon icon="lucide:play" class="text-sm text-[#e4ba70]"></iconify-icon>
                    Resume Learning
                </button>
            </div>
        </div>

        <!-- 2. Course Hero Header -->
        <section
            class="relative overflow-hidden rounded-3xl bg-[#182F5A] text-white shadow-xl shadow-[#182F5A]/15 ring-1 ring-white/10">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_15%_20%,rgba(42,178,224,0.28),transparent_48%),radial-gradient(circle_at_90%_80%,rgba(228,186,112,0.22),transparent_45%)]">
            </div>
            <div class="absolute inset-0 opacity-[0.06]"
                style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 28px 28px;">
            </div>

            <div class="relative z-10 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold uppercase tracking-wider text-[#e4ba70]"
                            x-text="course.code"></span>
                        <span class="px-2.5 py-1 rounded-md bg-[#2ab2e0]/20 text-[#9ce3fa] text-[11px] font-semibold"
                            x-text="course.tier"></span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                            :class="course.status === 'completed' ? 'bg-[#70bf47]/20 text-[#b7ea9c]' :
                                'bg-white/10 text-slate-200'">
                            <span class="w-1.5 h-1.5 rounded-full"
                                :class="course.status === 'completed' ? 'bg-[#70bf47]' : 'bg-[#e4ba70]'"></span>
                            <span x-text="course.status === 'completed' ? 'Completed' : 'In Progress'"></span>
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight" x-text="course.title"></h1>
                    <p class="text-sm text-slate-200/90 max-w-2xl leading-relaxed" x-text="course.description"></p>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-1 text-xs text-slate-200">
                        <span class="inline-flex items-center gap-1.5">
                            <iconify-icon icon="lucide:user-check" class="text-sm text-[#e4ba70]"></iconify-icon>
                            Trainer: <strong class="text-white" x-text="course.trainer"></strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <iconify-icon icon="lucide:clock" class="text-sm text-[#2ab2e0]"></iconify-icon>
                            Duration: <strong class="text-white" x-text="course.duration"></strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <iconify-icon icon="lucide:calendar" class="text-sm text-[#70bf47]"></iconify-icon>
                            Enrolled: <strong class="text-white" x-text="course.enrolledDate"></strong>
                        </span>
                    </div>
                </div>

                <!-- Course Completion Card -->
                <div class="lg:col-span-4">
                    <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/15 p-5 space-y-3.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-200">Overall
                                Completion</span>
                            <span class="text-2xl font-bold text-[#e4ba70]" x-text="course.progress + '%'"></span>
                        </div>
                        <div class="w-full h-2.5 bg-white/15 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-700"
                                :class="course.progress === 100 ? 'bg-[#70bf47]' :
                                    'bg-gradient-to-r from-[#e4ba70] to-[#2ab2e0]'"
                                :style="`width: ${course.progress}%`"></div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-200 pt-1">
                            <span x-text="`${completedLessonsCount}/${totalLessonsCount} lessons done`"></span>
                            <span x-text="`${completedQuizzesCount}/${totalQuizzesCount} quizzes passed`"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Course Stats Strip -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            <div class="bg-white rounded-2xl p-4 ring-1 ring-slate-900/5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                    <iconify-icon icon="lucide:layers" class="text-2xl"></iconify-icon>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Enrolment Documents </p>
                    <p class="text-xl font-bold text-[#182F5A]">5</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 ring-1 ring-slate-900/5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#2ab2e0]/15 text-[#155b9d] flex items-center justify-center shrink-0">
                    <iconify-icon icon="lucide:file-check-2" class="text-2xl"></iconify-icon>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Requirement Files</p>
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="text-2xl font-bold text-[#182F5A] leading-none tabular-nums">
                            4<span class="text-base font-medium text-slate-400">/5</span>
                        </p>
                        <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-600/20">
                            Pending
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 ring-1 ring-slate-900/5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#e4ba70]/25 text-amber-800 flex items-center justify-center shrink-0">
                    <iconify-icon icon="lucide:help-circle" class="text-2xl"></iconify-icon>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Task</p>
                    <div class="mt-1 flex items-center gap-2 flex-wrap">
                        <p class="text-2xl font-bold text-[#182F5A] leading-none tabular-nums">2</p>
                        <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20">
                            Pending
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 ring-1 ring-slate-900/5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#70bf47]/15 text-[#4d932b] flex items-center justify-center shrink-0">
                    <iconify-icon icon="lucide:award" class="text-2xl"></iconify-icon>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Certificate</p>
                    <p class="text-sm font-bold text-[#182F5A]"
                        x-text="course.certificateReady ? 'Ready to Download' : 'Locked'"></p>
                </div>
            </div>
        </section>

        <!-- 4. Main Layout: Modules & Lessons Curriculum + Course Info Sidebar -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 lg:gap-7 items-start">

            <!-- Left 2 Columns: Content & Quiz Module Cards -->
            <section class="xl:col-span-2 space-y-5">
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-[#182F5A] tracking-tight">Course Curriculum</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Browse all Content and Quiz modules. Select a module to jump
                        straight into its lessons or assessment.</p>
                </div>

                <div class="grid grid-cols-1 gap-5 items-start">

                    <!-- Card 1: Course Content -->
                    <div @click="window.location.href = '{{ route('student.course.content', ['courseId' => $course->id]) }}'"
                        class="bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm overflow-hidden cursor-pointer">
                        <div
                            class="px-5 py-4 bg-gradient-to-r from-[#182F5A] to-[#1968b2] text-white flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-white/15 text-[#9ce3fa] flex items-center justify-center shrink-0">
                                    <iconify-icon icon="lucide:book-open" class="text-xl"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold leading-tight">Course Content</h3>
                                    <p class="text-[11px] text-slate-200/90"
                                        x-text="`${contentModules.length} modules • ${contentLessonsCount} lessons`"></p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-white/15 text-[11px] font-bold"
                                x-text="`${completedContentModulesCount}/${contentModules.length}`"></span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <template x-for="(mod, idx) in contentModules" :key="mod.id">
                                <div
                                    class="p-4 sm:p-5 hover:bg-slate-50/70 transition flex items-center justify-between gap-3.5">
                                    <div class="min-w-0 space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#1968b2]/10 text-[#1968b2]"
                                                x-text="`Module ${idx + 1}`"></span>
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                                                <iconify-icon icon="lucide:layers"
                                                    class="text-xs text-slate-400"></iconify-icon>
                                                <span x-text="`${mod.lessons.length} lessons`"></span>
                                            </span>
                                            <span x-show="moduleCompletedCount(mod) === mod.lessons.length"
                                                class="inline-flex items-center gap-1 text-[10px] font-bold text-[#4d932b] bg-[#70bf47]/15 px-1.5 py-0.5 rounded-md">
                                                <iconify-icon icon="lucide:check" class="text-[10px]"></iconify-icon>
                                                Done
                                            </span>
                                        </div>

                                        <h4 @click.stop="window.location.href = '{{ route('student.course.content', ['courseId' => $course->id]) }}?module_id=' + (idx + 1)"
                                            class="text-sm font-bold text-[#182F5A] leading-snug cursor-pointer hover:text-[#1968b2] transition"
                                            x-text="mod.title"></h4>

                                        <div class="flex items-center gap-2 pt-0.5">
                                            <div
                                                class="flex-1 max-w-[140px] h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-500"
                                                    :class="moduleCompletedCount(mod) === mod.lessons.length ? 'bg-[#70bf47]' :
                                                        'bg-[#1968b2]'"
                                                    :style="`width: ${mod.lessons.length ? Math.round((moduleCompletedCount(mod) / mod.lessons.length) * 100) : 0}%`">
                                                </div>
                                            </div>
                                            <span class="text-[11px] font-semibold text-slate-500"
                                                x-text="`${moduleCompletedCount(mod)}/${mod.lessons.length}`"></span>
                                        </div>
                                    </div>

                                    <a @click.stop :href="'{{ route('student.course.content', ['courseId' => $course->id]) }}?module_id=' + (idx + 1)"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#182F5A] hover:bg-[#1968b2] text-white text-xs font-semibold shrink-0 shadow-sm transition">
                                        <iconify-icon icon="lucide:book-open-check"
                                            class="text-sm text-[#e4ba70]"></iconify-icon>
                                        Read
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Card 2: Course Quiz -->
                    <div class="bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
                        <div
                            class="px-5 py-4 bg-gradient-to-r from-[#182F5A] to-[#2c4d82] text-white flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-[#e4ba70]/20 text-[#e4ba70] flex items-center justify-center shrink-0">
                                    <iconify-icon icon="lucide:clipboard-check" class="text-xl"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold leading-tight">Course Quiz</h3>
                                    <p class="text-[11px] text-slate-200/90"
                                        x-text="`${quizModules.length} modules • ${quizLessonsCount} assessments`"></p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#e4ba70]/20 text-[#e4ba70] text-[11px] font-bold"
                                x-text="`${completedQuizModulesCount}/${quizModules.length}`"></span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <template x-for="(mod, idx) in quizModules" :key="mod.id">
                                <div @click="window.location.href = '{{ route('student.quiz-module', ['courseId' => $course->id, 'moduleId' => '__MODULE_ID__']) }}'.replace('__MODULE_ID__', mod.id)"
                                    class="p-4 sm:p-5 hover:bg-amber-50/30 transition flex items-center justify-between gap-3.5 cursor-pointer">
                                    <div class="min-w-0 space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#e4ba70]/25 text-amber-900"
                                                x-text="`Quiz ${idx + 1}`"></span>
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                                                <iconify-icon icon="lucide:help-circle"
                                                    class="text-xs text-amber-700"></iconify-icon>
                                                <span x-text="`${mod.lessons.length} items`"></span>
                                            </span>
                                            <span x-show="moduleCompletedCount(mod) === mod.lessons.length"
                                                class="inline-flex items-center gap-1 text-[10px] font-bold text-[#4d932b] bg-[#70bf47]/15 px-1.5 py-0.5 rounded-md">
                                                <iconify-icon icon="lucide:check" class="text-[10px]"></iconify-icon>
                                                Passed
                                            </span>
                                        </div>

                                        <h4 class="text-sm font-bold text-[#182F5A] leading-snug" x-text="mod.title"></h4>

                                        <div class="flex items-center gap-2 pt-0.5">
                                            <div
                                                class="flex-1 max-w-[140px] h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-500"
                                                    :class="moduleCompletedCount(mod) === mod.lessons.length ? 'bg-[#70bf47]' :
                                                        'bg-[#e4ba70]'"
                                                    :style="`width: ${mod.lessons.length ? Math.round((moduleCompletedCount(mod) / mod.lessons.length) * 100) : 0}%`">
                                                </div>
                                            </div>
                                            <span class="text-[11px] font-semibold text-slate-500"
                                                x-text="`${moduleCompletedCount(mod)}/${mod.lessons.length}`"></span>
                                        </div>
                                    </div>

                                    <a @click.stop :href="'{{ route('student.quiz-module', ['courseId' => $course->id, 'moduleId' => '__MODULE_ID__']) }}'.replace('__MODULE_ID__', mod.id)"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#e4ba70] hover:bg-[#d8ab5b] text-[#182F5A] text-xs font-bold shrink-0 shadow-sm transition">
                                        <iconify-icon icon="lucide:external-link" class="text-sm"></iconify-icon>
                                        Open
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Right Sidebar: Course Information, Materials & Certificate -->
            <aside class="space-y-5">
                <!-- Course Details Card -->
                <div class="bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm p-5 space-y-4">
                    <h2 class="text-base font-bold text-[#182F5A] flex items-center gap-2">
                        <iconify-icon icon="lucide:info" class="text-base text-[#1968b2]"></iconify-icon>
                        Course Information
                    </h2>

                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <dt class="text-slate-500">Course Code</dt>
                            <dd class="font-bold text-[#182F5A]" x-text="course.code"></dd>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <dt class="text-slate-500">Package Tier</dt>
                            <dd class="font-semibold text-[#155b9d]" x-text="course.tier"></dd>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <dt class="text-slate-500">Delivery Mode</dt>
                            <dd class="font-semibold text-[#182F5A]" x-text="course.deliveryMode"></dd>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <dt class="text-slate-500">Passing Score</dt>
                            <dd class="font-semibold text-[#182F5A]" x-text="course.passingScore"></dd>
                        </div>
                        <div class="flex items-center justify-between py-1">
                            <dt class="text-slate-500">Order Reference</dt>
                            <dd class="font-mono font-semibold text-slate-700" x-text="course.orderId"></dd>
                        </div>
                    </dl>
                </div>

                <!-- Study Materials -->
                <div class="bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm p-5 space-y-3.5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-[#182F5A] flex items-center gap-2">
                            <iconify-icon icon="lucide:folder-open" class="text-base text-[#1968b2]"></iconify-icon>
                            Study Materials
                        </h2>
                        <span class="text-[11px] font-semibold text-slate-400"
                            x-text="`${course.materials.length} files`"></span>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="file in course.materials" :key="file.name">
                            <a :href="file.url"
                                class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50/80 hover:bg-slate-100/80 ring-1 ring-slate-200/70 transition group">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-[#eb1d26]/10 text-[#eb1d26] flex items-center justify-center shrink-0">
                                        <iconify-icon icon="lucide:file-text" class="text-base"></iconify-icon>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-[#182F5A] truncate group-hover:text-[#1968b2]"
                                            x-text="file.name"></p>
                                        <p class="text-[10px] text-slate-500" x-text="file.meta"></p>
                                    </div>
                                </div>
                                <iconify-icon icon="lucide:download"
                                    class="text-sm text-slate-400 group-hover:text-[#1968b2] shrink-0"></iconify-icon>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Certificate Status -->
                <div class="rounded-2xl bg-gradient-to-br from-[#182F5A] to-[#15457a] p-5 text-white space-y-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-white/10 text-[#e4ba70] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:award" class="text-xl"></iconify-icon>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold">Course Certificate</h3>
                            <p class="text-[11px] text-slate-300"
                                x-text="course.certificateReady ? 'Issued and ready to download' : 'Complete all modules & quizzes to unlock'">
                            </p>
                        </div>
                    </div>

                    <template x-if="course.certificateReady">
                        <a :href="course.certificateUrl"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#e4ba70] hover:bg-[#d8ab5b] text-[#182F5A] text-xs font-bold transition">
                            <iconify-icon icon="lucide:download" class="text-sm"></iconify-icon>
                            Download Certificate (PDF)
                        </a>
                    </template>
                    <template x-if="!course.certificateReady">
                        <div
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-white/10 text-slate-300 text-xs font-semibold">
                            <iconify-icon icon="lucide:lock" class="text-sm"></iconify-icon>
                            <span x-text="`${course.progress}% Completed`"></span>
                        </div>
                    </template>
                </div>
            </aside>
        </div>

    </main>
@endsection


    <script>
        function courseDetailPage() {
            return {
                course: {
                    code: @js($course->code),
                    tier: 'Enrolled',
                    title: @js($course->name),
                    description: @js($course->description ?? ''),
                    status: 'in_progress',
                    progress: 63,
                    quizScore: '92%',
                    trainer: @js($course->trainers->pluck('name')->join(', ') ?: 'Not assigned'),
                    duration: @js($course->duration ?? 'Not specified'),
                    enrolledDate: @js($enrollment->enrolled_at?->format('M j, Y') ?? '—'),
                    deliveryMode: 'Blended (Online + Practical)',
                    passingScore: '80% Minimum',
                    orderId: '#ORD-9041',
                    certificateReady: false,
                    certificateUrl: '#',
                    resourcesUrl: '#materials',
                    materials: [{
                            name: 'Student Handbook 2026.pdf',
                            meta: 'PDF • 2.4 MB',
                            url: '#'
                        },
                        {
                            name: 'CPR Quick Reference Sheet.pdf',
                            meta: 'PDF • 1.1 MB',
                            url: '#'
                        },
                        {
                            name: 'Emergency Action Plan.pdf',
                            meta: 'PDF • 920 KB',
                            url: '#'
                        }
                    ]
                },
                modules: [{
                        id: 1,
                        type: 'content',
                        title: 'DRSABCD Action Plan & Scene Safety',
                        url: '#',
                        lessons: [{
                                id: 101,
                                title: 'Assessing Danger & Response',
                                format: 'Video + Reading',
                                duration: '12 min',
                                completed: true,
                                url: '#'
                            },
                            {
                                id: 102,
                                title: 'Calling Emergency Services',
                                format: 'Interactive Guide',
                                duration: '8 min',
                                completed: true,
                                url: '#'
                            },
                            {
                                id: 103,
                                title: 'Airway & Breathing Checks',
                                format: 'Video Lesson',
                                duration: '15 min',
                                completed: true,
                                url: '#'
                            }
                        ]
                    },
                    {
                        id: 2,
                        type: 'quiz',
                        title: 'Module 1 Checkpoint Assessment',
                        url: '#',
                        lessons: [{
                                id: 201,
                                title: 'DRSABCD Knowledge Quiz',
                                format: 'MCQ Quiz',
                                duration: '10 min',
                                completed: true,
                                score: '95%',
                                url: '#'
                            },
                            {
                                id: 202,
                                title: 'Scenario Triage Check',
                                format: 'Case Quiz',
                                duration: '12 min',
                                completed: false,
                                score: null,
                                url: '#'
                            }
                        ]
                    },
                    {
                        id: 3,
                        type: 'content',
                        title: 'CPR & Defibrillator (AED) Operations',
                        url: '#',
                        lessons: [{
                                id: 301,
                                title: 'Adult & Child Compression Technique',
                                format: 'Video Lesson',
                                duration: '18 min',
                                completed: true,
                                url: '#'
                            },
                            {
                                id: 302,
                                title: 'Pad Placement & AED Prompts',
                                format: 'Slide Deck',
                                duration: '10 min',
                                completed: false,
                                url: '#'
                            },
                            {
                                id: 303,
                                title: 'Post-Resuscitation Care',
                                format: 'Reading',
                                duration: '7 min',
                                completed: false,
                                url: '#'
                            }
                        ]
                    },
                    {
                        id: 4,
                        type: 'quiz',
                        title: 'Final CPR & Emergency Quiz',
                        url: '#',
                        lessons: [{
                            id: 401,
                            title: 'Final Theory Exam',
                            format: 'Proctored Quiz',
                            duration: '25 min',
                            completed: false,
                            score: null,
                            url: '#'
                        }]
                    }
                ],
                get contentModules() {
                    return this.modules.filter(m => m.type === 'content');
                },
                get quizModules() {
                    return this.modules.filter(m => m.type === 'quiz');
                },
                get contentLessonsCount() {
                    return this.contentModules.reduce((sum, m) => sum + m.lessons.length, 0);
                },
                get quizLessonsCount() {
                    return this.quizModules.reduce((sum, m) => sum + m.lessons.length, 0);
                },
                get totalLessonsCount() {
                    return this.modules.reduce((sum, m) => sum + m.lessons.length, 0);
                },
                get completedLessonsCount() {
                    return this.modules.reduce((sum, m) => sum + m.lessons.filter(l => l.completed).length, 0);
                },
                get totalQuizzesCount() {
                    return this.quizLessonsCount;
                },
                get completedQuizzesCount() {
                    return this.quizModules.reduce((sum, m) => sum + m.lessons.filter(l => l.completed).length, 0);
                },
                get completedModulesCount() {
                    return this.modules.filter(m => m.lessons.length > 0 && m.lessons.every(l => l.completed)).length;
                },
                get completedContentModulesCount() {
                    return this.contentModules.filter(m => m.lessons.length > 0 && m.lessons.every(l => l.completed))
                        .length;
                },
                get completedQuizModulesCount() {
                    return this.quizModules.filter(m => m.lessons.length > 0 && m.lessons.every(l => l.completed))
                        .length;
                },
                moduleCompletedCount(module) {
                    return module.lessons.filter(l => l.completed).length;
                },
                resumeNextLesson() {
                    for (const mod of this.modules) {
                        const next = mod.lessons.find(l => !l.completed);
                        if (next) {
                            window.location.href = next.url;
                            return;
                        }
                    }
                }
            }
        }
    </script>


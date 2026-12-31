@extends('student.layouts.fullscreen-layout')

@section('content')
    <div x-data="elearningWorkspace()" x-init="init()" class="min-h-screen bg-slate-50 text-slate-900">

        <!-- Sticky Workspace Top Bar (Navigation + Live Progress) -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <!-- Left: Back to Dashboard & Breadcrumb -->
                <div class="flex items-center gap-3 min-w-0">
                    <a href="{{ route('student.dashboard') }}"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200/80 hover:text-[#182F5A] transition-colors shrink-0">
                        <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>

                    <span class="h-5 w-px bg-slate-200 hidden sm:block"></span>

                    <nav class="hidden md:flex items-center gap-2 text-xs text-slate-500 min-w-0">
                        <span class="truncate" x-text="moduleData.code"></span>
                        <iconify-icon icon="lucide:chevron-right" class="text-xs text-slate-400 shrink-0"></iconify-icon>
                        <span class="truncate font-semibold text-[#182F5A]" x-text="moduleData.title"></span>
                    </nav>

                    <!-- Mobile Curriculum Drawer Toggle -->
                    <button type="button" @click="mobileCurriculumOpen = !mobileCurriculumOpen"
                        class="lg:hidden inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
                        <iconify-icon :icon="mobileCurriculumOpen ? 'lucide:x' : 'lucide:panel-left'"
                            class="text-sm"></iconify-icon>
                        <span x-text="mobileCurriculumOpen ? 'Hide Lessons' : 'Lessons'"></span>
                    </button>
                </div>

                <!-- Right: Progress Pill & Status -->
                <div class="flex items-center gap-4 shrink-0">
                    <div class="hidden sm:flex items-center gap-3">
                        <div class="text-right leading-tight">
                            <p class="text-[11px] font-medium text-slate-500">Overall Progress</p>
                            <p class="text-xs font-bold text-[#182F5A] tabular-nums">
                                <span x-text="completedCount"></span>/<span x-text="lessons.length"></span> Lessons
                                (<span x-text="progressPercent"></span>%)
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </header>

        <!-- Main Split Workspace -->
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- LEFT SIDE: Module Overview, Stats & Sequential Lesson Rail -->
                <aside :class="mobileCurriculumOpen ? 'block' : 'hidden lg:block'"
                    class="lg:col-span-4 xl:col-span-3 lg:sticky lg:top-22 space-y-4">

                    <!-- Module Header Card -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="p-5 bg-gradient-to-br from-[#182F5A] via-[#1c3668] to-[#0f1f3d] text-white">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-white/10 text-[#e4ba70] ring-1 ring-inset ring-white/15">
                                    <iconify-icon icon="lucide:layers" class="text-xs"></iconify-icon>
                                    <span x-text="moduleData.code"></span>
                                </span>
                                <span class="text-xs font-medium text-white/80 flex items-center gap-1">
                                    <iconify-icon icon="lucide:clock" class="text-xs text-[#e4ba70]"></iconify-icon>
                                    <span x-text="moduleData.duration"></span>
                                </span>
                            </div>

                            <h1 class="text-base sm:text-lg font-bold leading-snug tracking-tight"
                                x-text="moduleData.title"></h1>


                            <!-- Progress Bar -->
                            <div class="mt-1 pt-1 border-t border-white/10">
                                <div class="flex items-center justify-between text-xs mb-2">
                                    <span class="text-white/75 font-medium">Completion</span>
                                    <span class="font-bold text-[#e4ba70] tabular-nums"
                                        x-text="progressPercent + '%'"></span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-white/15 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-[#e4ba70] to-amber-300 transition-all duration-500"
                                        :style="`width: ${progressPercent}%`"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Connected Sequential Lesson Rail -->
                        <div class="p-3">
                            <div class="px-2 py-1.5 flex items-center justify-between mb-1">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Curriculum
                                </span>
                                <span class="text-[11px] font-medium text-slate-500"
                                    x-text="progressPercent === 100 ? 'All unlocked' : 'In sequence'"></span>
                            </div>

                            <div class="relative space-y-1.5 max-h-[440px] overflow-y-auto pr-1">
                                <template x-for="(lesson, index) in lessons" :key="lesson.id">
                                    <button type="button" @click="selectLesson(index)" :disabled="!isUnlocked(index)"
                                        :aria-current="currentIndex === index ? 'step' : null"
                                        :class="[
                                            currentIndex === index ?
                                            'bg-[#182F5A] text-white border-[#182F5A] shadow-[0_6px_18px_-6px_rgba(24,47,90,0.45)]' :
                                            isUnlocked(index) ?
                                            'bg-white text-slate-800 border-slate-200/80 hover:bg-slate-50/90 hover:border-slate-300' :
                                            'bg-slate-50/80 text-slate-400 border-slate-200/60 cursor-not-allowed opacity-80'
                                        ]"
                                        class="group relative w-full text-left p-3 rounded-xl border flex items-start gap-3 overflow-hidden select-none transform-gpu transition-[background-color,border-color,color,box-shadow] duration-200 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e4ba70] focus-visible:ring-offset-1">

                                        <!-- Left Active Indicator Bar (zero layout shift) -->
                                        <span aria-hidden="true"
                                            :class="currentIndex === index ? 'scale-y-100 opacity-100' : 'scale-y-0 opacity-0'"
                                            class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#e4ba70] origin-center transition-transform duration-200 ease-out"></span>

                                        <!-- Fixed-size Step Badge (no x-if reflow) -->
                                        <div :class="[
                                            currentIndex === index ?
                                            'bg-[#e4ba70] text-[#182F5A] border-transparent' :
                                            lesson.completed ?
                                            'bg-emerald-50 text-emerald-600 border-emerald-600/20' :
                                            isUnlocked(index) ?
                                            'bg-[#182F5A]/10 text-[#182F5A] border-[#182F5A]/15 group-hover:bg-[#182F5A]/15' :
                                            'bg-slate-200/70 text-slate-400 border-transparent'
                                        ]"
                                            class="w-7 h-7 rounded-lg border flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold transition-colors duration-200 ease-out">
                                            <iconify-icon x-show="lesson.completed" icon="lucide:check"
                                                class="text-sm"></iconify-icon>
                                            <iconify-icon x-show="!lesson.completed && !isUnlocked(index)"
                                                icon="lucide:lock" class="text-xs"></iconify-icon>
                                            <span x-show="!lesson.completed && isUnlocked(index)" x-text="index + 1"
                                                class="tabular-nums leading-none"></span>
                                        </div>

                                        <!-- Lesson Metadata -->
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span :class="currentIndex === index ? 'text-white/75' : 'text-slate-400'"
                                                    class="text-[10px] font-semibold uppercase tracking-wider tabular-nums transition-colors duration-200"
                                                    x-text="`Lesson ${String(index + 1).padStart(2, '0')}`"></span>

                                                <span
                                                    :class="[
                                                        currentIndex === index ?
                                                        'bg-white/15 text-[#e4ba70]' :
                                                        lesson.completed ?
                                                        'bg-emerald-50 text-emerald-700' :
                                                        isUnlocked(index) ?
                                                        'bg-amber-50 text-amber-700' :
                                                        'bg-slate-100 text-slate-400'
                                                    ]"
                                                    class="px-1.5 py-0.5 rounded text-[10px] font-semibold leading-none transition-colors duration-200"
                                                    x-text="lesson.completed ? 'Done' : (isUnlocked(index) ? 'Ready' : 'Locked')"></span>
                                            </div>

                                            <p :class="currentIndex === index ? 'text-white' : (isUnlocked(index) ?
                                                'text-slate-900 group-hover:text-[#182F5A]' : 'text-slate-400')"
                                                class="text-xs sm:text-[13px] font-semibold truncate leading-snug transition-colors duration-200"
                                                x-text="lesson.title"></p>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Helpful Student Quick Actions Card -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Quick Actions</p>
                        <a href="{{ route('student.dashboard') }}"
                            class="w-full inline-flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200/70 transition-colors">
                            <span class="inline-flex items-center gap-2">
                                <iconify-icon icon="lucide:layout-dashboard" class="text-sm text-[#182F5A]"></iconify-icon>
                                Return to Dashboard
                            </span>
                            <iconify-icon icon="lucide:arrow-up-right" class="text-xs text-slate-400"></iconify-icon>
                        </a>
                        <div
                            class="flex items-start gap-2.5 px-3 py-2.5 rounded-xl bg-amber-50/70 border border-amber-200/60">
                            <iconify-icon icon="lucide:info" class="text-sm text-amber-700 mt-0.5 shrink-0"></iconify-icon>
                            <p class="text-[11px] text-amber-900 leading-relaxed">
                                Complete each lesson confirmation to unlock the next unit. Completed lessons remain
                                replayable anytime.
                            </p>
                        </div>
                    </div>
                </aside>

                <!-- RIGHT SIDE: Active Lesson Stage -->
                <main class="lg:col-span-8 xl:col-span-9 space-y-5">
                    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden"
                        x-data="{ activeTab: 'content', personalNote: '' }">

                        <!-- Subtle Top Accent Progress Line -->
                        <div class="h-1 w-full bg-slate-100">
                            <div class="h-full bg-gradient-to-r from-[#182F5A] via-[#e4ba70] to-emerald-500 transition-all duration-500"
                                :style="`width: ${((currentIndex + 1) / lessons.length) * 100}%`"></div>
                        </div>

                        <!-- Lesson Header -->
                        <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-slate-200/80">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div class="space-y-2.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#182F5A]/10 text-[#182F5A] tabular-nums">
                                            Lesson <span x-text="currentIndex + 1"></span> of <span
                                                x-text="lessons.length"></span>
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-600">
                                            <iconify-icon icon="lucide:book-open"
                                                class="text-xs text-slate-500"></iconify-icon>
                                            <span x-text="currentLesson.type"></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                                            <iconify-icon icon="lucide:clock"
                                                class="text-xs text-slate-400"></iconify-icon>
                                            <span x-text="currentLesson.duration"></span>
                                        </span>
                                        <template x-if="currentLesson.completed">
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                <iconify-icon icon="lucide:check-circle-2" class="text-xs"></iconify-icon>
                                                Completed &bull; Replayable
                                            </span>
                                        </template>
                                    </div>

                                    <h2 class="text-2xl sm:text-[28px] font-bold text-[#182F5A] tracking-tight leading-tight"
                                        x-text="currentLesson.title"></h2>
                                </div>

                                <!-- Quick Status Pill -->
                                <div class="shrink-0">
                                    <span
                                        :class="currentLesson.completed ?
                                            'bg-emerald-50 text-emerald-700 border-emerald-200' :
                                            'bg-amber-50 text-amber-800 border-amber-200'"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-semibold">
                                        <iconify-icon
                                            :icon="currentLesson.completed ? 'lucide:shield-check' : 'lucide:circle-dot'"
                                            class="text-sm"></iconify-icon>
                                        <span x-text="currentLesson.completed ? 'Verified' : 'In Progress'"></span>
                                    </span>
                                </div>
                            </div>

                            <!-- Informative Section Tabs -->
                            <div class="mt-6 flex items-center gap-1 border-b border-slate-200 -mb-[21px] sm:-mb-[25px]">
                                <button type="button" @click="activeTab = 'content'"
                                    :class="activeTab === 'content'
                                        ?
                                        'border-[#182F5A] text-[#182F5A]' :
                                        'border-transparent text-slate-500 hover:text-slate-800'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 transition-colors">
                                    <iconify-icon icon="lucide:file-text" class="text-sm"></iconify-icon>
                                    Lesson Content
                                </button>
                                <button type="button" @click="activeTab = 'takeaways'"
                                    :class="activeTab === 'takeaways'
                                        ?
                                        'border-[#182F5A] text-[#182F5A]' :
                                        'border-transparent text-slate-500 hover:text-slate-800'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 transition-colors">
                                    <iconify-icon icon="lucide:list-checks" class="text-sm"></iconify-icon>
                                    Summary & Takeaways
                                </button>
                                <button type="button" @click="activeTab = 'notes'"
                                    :class="activeTab === 'notes'
                                        ?
                                        'border-[#182F5A] text-[#182F5A]' :
                                        'border-transparent text-slate-500 hover:text-slate-800'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 transition-colors">
                                    <iconify-icon icon="lucide:notebook-pen" class="text-sm"></iconify-icon>
                                    My Notes
                                </button>
                            </div>
                        </div>

                        <!-- Lesson Body -->
                        <div class="px-6 py-7 sm:px-8 sm:py-8">

                            <!-- TAB 1: Lesson Content -->
                            <div x-show="activeTab === 'content'" class="space-y-6 max-w-4xl">
                                <!-- Key Learning Objective -->
                                <div
                                    class="rounded-xl border border-[#e4ba70]/60 bg-gradient-to-r from-[#e4ba70]/15 to-amber-50/40 p-4 sm:p-5 border-l-4 border-l-[#e4ba70]">
                                    <div class="flex items-start gap-3.5">
                                        <div
                                            class="w-9 h-9 rounded-lg bg-[#e4ba70]/30 text-amber-950 flex items-center justify-center shrink-0">
                                            <iconify-icon icon="lucide:target" class="text-lg"></iconify-icon>
                                        </div>
                                        <div>
                                            <h3 class="text-xs font-bold uppercase tracking-wider text-amber-950">
                                                Key Learning Objective
                                            </h3>
                                            <p class="mt-1 text-sm text-slate-700 leading-relaxed"
                                                x-text="currentLesson.objective"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Prose Content -->
                                <div class="space-y-4 text-slate-700 leading-[1.75] text-[15px] sm:text-base">
                                    <template x-for="(paragraph, pIdx) in currentLesson.paragraphs"
                                        :key="pIdx">
                                        <p x-text="paragraph"></p>
                                    </template>
                                </div>

                                <!-- Core Takeaways -->
                                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5 sm:p-6">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <h3 class="text-sm font-bold text-[#182F5A] flex items-center gap-2">
                                            <iconify-icon icon="lucide:sparkles"
                                                class="text-base text-[#e4ba70]"></iconify-icon>
                                            Core Takeaways
                                        </h3>
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums"
                                            x-text="currentLesson.takeaways.length + ' key points'"></span>
                                    </div>
                                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <template x-for="(point, idx) in currentLesson.takeaways" :key="idx">
                                            <li
                                                class="flex items-start gap-2.5 p-3 rounded-xl bg-white border border-slate-200/70 text-sm text-slate-700">
                                                <iconify-icon icon="lucide:check-circle-2"
                                                    class="text-base text-emerald-600 mt-0.5 shrink-0"></iconify-icon>
                                                <span x-text="point"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>

                            <!-- TAB 2: Summary & Takeaways -->
                            <div x-show="activeTab === 'takeaways'" x-cloak class="space-y-5 max-w-4xl">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lesson
                                            Type</p>
                                        <p class="mt-1 text-sm font-bold text-[#182F5A]" x-text="currentLesson.type"></p>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                            Estimated Time</p>
                                        <p class="mt-1 text-sm font-bold text-[#182F5A]" x-text="currentLesson.duration">
                                        </p>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Status
                                        </p>
                                        <p class="mt-1 text-sm font-bold"
                                            :class="currentLesson.completed ? 'text-emerald-700' : 'text-amber-700'"
                                            x-text="currentLesson.completed ? 'Completed' : 'Pending Review'"></p>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-slate-200/80 p-5">
                                    <h3 class="text-sm font-bold text-[#182F5A] mb-3">Checklist Before Moving On</h3>
                                    <ul class="space-y-2.5">
                                        <template x-for="(point, idx) in currentLesson.takeaways" :key="idx">
                                            <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                                <iconify-icon icon="lucide:check-square"
                                                    class="text-base text-[#182F5A] mt-0.5 shrink-0"></iconify-icon>
                                                <span x-text="point"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>

                            <!-- TAB 3: Personal Notes -->
                            <div x-show="activeTab === 'notes'" x-cloak class="space-y-3 max-w-4xl">
                                <label class="block text-sm font-bold text-[#182F5A]">Scratchpad Notes</label>
                                <p class="text-xs text-slate-500">Jot down reminders or evidence ideas while studying this
                                    lesson.</p>
                                <textarea x-model="personalNote" rows="6" placeholder="Write your notes for this lesson..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 p-4 text-sm text-slate-800 focus:bg-white focus:border-[#182F5A] focus:ring-[#182F5A] transition-colors"></textarea>
                            </div>

                            <!-- Knowledge Check Confirmation Card -->
                            <div class="mt-8 max-w-4xl rounded-2xl border transition-all p-5"
                                :class="(currentLesson.acknowledged || currentLesson.completed) ?
                                'border-emerald-200 bg-emerald-50/50' :
                                'border-slate-200 bg-slate-50/60'">
                                <label class="flex items-start gap-3.5 cursor-pointer select-none">
                                    <input type="checkbox" x-model="currentLesson.acknowledged"
                                        class="mt-0.5 h-5 w-5 rounded-md border-slate-300 text-[#182F5A] focus:ring-[#182F5A]">
                                    <div>
                                        <span class="block text-sm font-semibold text-slate-900">
                                            Confirm Lesson Completion
                                        </span>
                                        <span class="block text-xs text-slate-600 mt-0.5">
                                            I have read and understood this lesson and am ready to proceed to the next
                                            requirement.
                                        </span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Bottom Action Footer -->
                        <div
                            class="px-6 py-4 sm:px-8 bg-slate-50/90 border-t border-slate-200/80 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                            <button type="button" @click="prevLesson()" :disabled="currentIndex === 0"
                                :class="currentIndex === 0 ? 'opacity-40 cursor-not-allowed' :
                                    'hover:bg-white hover:border-slate-300'"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-200 transition-all">
                                <iconify-icon icon="lucide:chevron-left" class="text-base"></iconify-icon>
                                <span>Previous Lesson</span>
                            </button>

                            <button type="button" @click="completeAndUnlockNext()"
                                :disabled="!currentLesson.acknowledged && !currentLesson.completed"
                                :class="(!currentLesson.acknowledged && !currentLesson.completed) ?
                                'bg-slate-200 text-slate-400 cursor-not-allowed' :
                                'bg-[#182F5A] hover:bg-[#122344] text-white shadow-sm'"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all">
                                <iconify-icon :icon="currentLesson.completed ? 'lucide:check-circle-2' : 'lucide:unlock'"
                                    class="text-base text-[#e4ba70]"></iconify-icon>
                                <span
                                    x-text="currentLesson.completed
                                            ? (hasNext ? 'Next Lesson' : 'Module Completed')
                                            : (hasNext ? 'Complete & Unlock Next' : 'Complete Module')"></span>
                                <iconify-icon x-show="hasNext" icon="lucide:arrow-right"
                                    class="text-base"></iconify-icon>
                            </button>
                        </div>
                    </article>
                </main>
            </div>
        </div>
    </div>

    <script>
        function elearningWorkspace() {
            return {
                mobileCurriculumOpen: false,
                currentIndex: 0,
                moduleData: {
                    code: 'MODULE 01',
                    title: 'Assessment Planning & Compliance',
                    duration: '45 mins',
                    summary: 'Understand unit requirements, evidence gathering, and sequential competency verification.'
                },
                lessons: [{
                        id: 1,
                        title: 'Introduction to Unit Competency',
                        duration: '10 min',
                        type: 'Reading',
                        completed: false,
                        acknowledged: false,
                        objective: 'Identify the core knowledge and performance outcomes required before attempting assessment tasks.',
                        paragraphs: [
                            'Competency-based training focuses on verified workplace capability rather than passive attendance. Every unit maps directly to industry standards and documented evidence.',
                            'Before starting practical submissions, review the assessment criteria so your documentation aligns with assessor expectations.'
                        ],
                        takeaways: [
                            'All knowledge criteria must be met prior to final sign-off.',
                            'Keep copies of supporting records in a structured portfolio.'
                        ]
                    },
                    {
                        id: 2,
                        title: 'Risk & Policy Alignment',
                        duration: '15 min',
                        type: 'Case Study',
                        completed: false,
                        acknowledged: false,
                        objective: 'Connect organizational policies and procedures to real-world student and client scenarios.',
                        paragraphs: [
                            'Policies define non-negotiable boundaries for privacy, safety, and duty of care. In assessments, referencing the exact procedure demonstrates applied judgment.',
                            'Always verify you are using the current version of a template before uploading evidence.'
                        ],
                        takeaways: [
                            'Map each task to its governing policy reference.',
                            'Document exceptions and escalation paths clearly.'
                        ]
                    },
                    {
                        id: 3,
                        title: 'Evidence Collection & Verification',
                        duration: '12 min',
                        type: 'Guide',
                        completed: false,
                        acknowledged: false,
                        objective: 'Ensure submitted files satisfy validity, sufficiency, authenticity, and currency rules.',
                        paragraphs: [
                            'Strong submissions are concise, legible, and clearly labeled. Avoid bundling unrelated files into a single unindexed archive.',
                            'Use standardized templates whenever provided so assessors can verify compliance rapidly.'
                        ],
                        takeaways: [
                            'Check file naming and completeness before submission.',
                            'Address assessor feedback directly on revision rounds.'
                        ]
                    },
                    {
                        id: 4,
                        title: 'Final Readiness & Sign-Off',
                        duration: '8 min',
                        type: 'Checklist',
                        completed: false,
                        acknowledged: false,
                        objective: 'Confirm all prerequisites are complete so your record can advance toward certification.',
                        paragraphs: [
                            'Once all lessons in this module are completed, you retain permanent read-only access to revisit any section during revision.',
                            'Proceed to your final unit check once all required tasks show verified status.'
                        ],
                        takeaways: [
                            'Completed lessons remain unlocked for future review.',
                            'Module completion updates your overall course progress.'
                        ]
                    }
                ],
                init() {
                    const saved = localStorage.getItem('module_1_progress');
                    if (saved) {
                        try {
                            const parsed = JSON.parse(saved);
                            this.lessons.forEach((l, i) => {
                                if (parsed[i]) {
                                    l.completed = !!parsed[i].completed;
                                    l.acknowledged = !!parsed[i].acknowledged;
                                }
                            });
                        } catch (e) {}
                    }
                },
                persist() {
                    const payload = this.lessons.map(l => ({
                        completed: l.completed,
                        acknowledged: l.acknowledged
                    }));
                    localStorage.setItem('module_1_progress', JSON.stringify(payload));
                },
                get currentLesson() {
                    return this.lessons[this.currentIndex];
                },
                get hasNext() {
                    return this.currentIndex < this.lessons.length - 1;
                },
                get completedCount() {
                    return this.lessons.filter(l => l.completed).length;
                },
                get progressPercent() {
                    return Math.round((this.completedCount / this.lessons.length) * 100);
                },
                isUnlocked(index) {
                    if (index === 0) return true;
                    return this.lessons[index - 1].completed || this.lessons[index].completed;
                },
                selectLesson(index) {
                    if (!this.isUnlocked(index)) return;
                    this.currentIndex = index;
                    this.mobileCurriculumOpen = false;
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                },
                prevLesson() {
                    if (this.currentIndex > 0) {
                        this.currentIndex--;
                    }
                },
                completeAndUnlockNext() {
                    const current = this.currentLesson;
                    if (!current.acknowledged && !current.completed) return;

                    current.completed = true;
                    current.acknowledged = true;
                    this.persist();

                    if (this.hasNext) {
                        this.currentIndex++;
                    }
                }
            };
        }
    </script>
@endsection

@extends('student.layouts.fullscreen-layout')

@section('content')
<div
    x-data="elearningWorkspace()"
    x-init="init()"
    class="min-h-[calc(100vh-4rem)] bg-slate-50/70 text-slate-900"
>


    <!-- Main Split Workspace -->
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- LEFT SIDE: Module Information, Progress & Sequential Lesson Rail -->
            <aside
                :class="mobileCurriculumOpen ? 'block' : 'hidden lg:block'"
                class="lg:col-span-4 xl:col-span-4 lg:sticky lg:top-22 space-y-4"
            >
                <!-- Module Info & Progress Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="p-5 bg-gradient-to-br from-[#182F5A] via-[#1c3668] to-[#122344] text-white">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/10 text-[#e4ba70] ring-1 ring-inset ring-white/15">
                                <iconify-icon icon="lucide:layers" class="text-xs"></iconify-icon>
                                <span x-text="moduleData.code"></span>
                            </span>
                            <span class="text-xs font-medium text-white/75 flex items-center gap-1">
                                <iconify-icon icon="lucide:clock" class="text-sm text-[#e4ba70]"></iconify-icon>
                                <span x-text="moduleData.duration"></span>
                            </span>
                        </div>

                        <h2 class="text-lg font-bold leading-snug" x-text="moduleData.title"></h2>
                        <p class="mt-1.5 text-xs text-white/75 leading-relaxed" x-text="moduleData.summary"></p>

                        <!-- Module Progress Bar -->
                        <div class="mt-5 pt-4 border-t border-white/10">
                            <div class="flex items-center justify-between text-xs mb-2">
                                <span class="font-medium text-white/80">Module Progress</span>
                                <span class="font-bold text-[#e4ba70] tabular-nums" x-text="progressPercent + '%'"></span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-white/15 overflow-hidden">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-[#e4ba70] to-amber-300 transition-all duration-500"
                                    :style="`width: ${progressPercent}%`"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Module Meta -->
                    <div class="grid grid-cols-2 divide-x divide-slate-200/80 border-b border-slate-200/80 bg-slate-50/60">
                        <div class="px-4 py-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Pass Threshold</p>
                            <p class="text-sm font-bold text-[#182F5A] mt-0.5 tabular-nums">100% Required</p>
                        </div>
                        <div class="px-4 py-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Unlock Rule</p>
                            <p class="text-sm font-bold text-[#182F5A] mt-0.5">Sequential</p>
                        </div>
                    </div>

                    <!-- Lesson List -->
                    <div class="p-3">
                        <div class="px-2 py-1.5 flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Module Lessons
                            </span>
                            <span class="text-[11px] font-medium text-slate-500 tabular-nums">
                                <span x-text="completedCount"></span> of <span x-text="lessons.length"></span> done
                            </span>
                        </div>

                        <div class="mt-1 space-y-1.5 max-h-[460px] overflow-y-auto pr-1">
                            <template x-for="(lesson, index) in lessons" :key="lesson.id">
                                <button
                                    type="button"
                                    @click="selectLesson(index)"
                                    :disabled="!isUnlocked(index)"
                                    :class="[
                                        currentIndex === index
                                            ? 'bg-[#182F5A] text-white shadow-sm ring-1 ring-[#182F5A]'
                                            : isUnlocked(index)
                                                ? 'bg-white hover:bg-slate-50 text-slate-800 border border-slate-200/70'
                                                : 'bg-slate-50/90 text-slate-400 border border-slate-200/50 cursor-not-allowed'
                                    ]"
                                    class="w-full text-left p-3.5 rounded-xl transition-all duration-150 flex items-start gap-3"
                                >
                                    <!-- State Badge -->
                                    <div
                                        :class="[
                                            currentIndex === index
                                                ? 'bg-white/15 text-[#e4ba70]'
                                                : lesson.completed
                                                    ? 'bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-600/20'
                                                    : isUnlocked(index)
                                                        ? 'bg-[#182F5A]/10 text-[#182F5A]'
                                                        : 'bg-slate-200/70 text-slate-400'
                                        ]"
                                        class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                                    >
                                        <iconify-icon
                                            :icon="lesson.completed ? 'lucide:check-circle-2' : (isUnlocked(index) ? 'lucide:play' : 'lucide:lock')"
                                            class="text-base"
                                        ></iconify-icon>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span
                                                :class="currentIndex === index ? 'text-white/70' : 'text-slate-400'"
                                                class="text-[11px] font-semibold uppercase tracking-wider tabular-nums"
                                                x-text="`Lesson 0${index + 1}`"
                                            ></span>
                                            <span
                                                :class="[
                                                    currentIndex === index
                                                        ? 'bg-[#e4ba70]/20 text-[#e4ba70]'
                                                        : lesson.completed
                                                            ? 'bg-emerald-50 text-emerald-700'
                                                            : isUnlocked(index)
                                                                ? 'bg-amber-50 text-amber-700'
                                                                : 'bg-slate-100 text-slate-400'
                                                ]"
                                                class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                                x-text="lesson.completed ? 'Completed' : (isUnlocked(index) ? 'Unlocked' : 'Locked')"
                                            ></span>
                                        </div>

                                        <p
                                            :class="currentIndex === index ? 'text-white' : (isUnlocked(index) ? 'text-slate-900' : 'text-slate-400')"
                                            class="text-sm font-semibold mt-0.5 truncate"
                                            x-text="lesson.title"
                                        ></p>

                                        <div
                                            :class="currentIndex === index ? 'text-white/65' : 'text-slate-400'"
                                            class="flex items-center gap-2 text-[11px] mt-1"
                                        >
                                            <span class="inline-flex items-center gap-1">
                                                <iconify-icon icon="lucide:clock" class="text-xs"></iconify-icon>
                                                <span x-text="lesson.duration"></span>
                                            </span>
                                            <span>&bull;</span>
                                            <span x-text="lesson.type"></span>
                                        </div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- RIGHT SIDE: Active Lesson Content Stage -->
            <main class="lg:col-span-8 xl:col-span-8 space-y-5">
                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <!-- Lesson Top Meta -->
                    <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#182F5A]/10 text-[#182F5A] tabular-nums">
                                    Lesson <span x-text="currentIndex + 1"></span> of <span x-text="lessons.length"></span>
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                                    <iconify-icon icon="lucide:clock" class="text-sm text-slate-400"></iconify-icon>
                                    <span x-text="currentLesson.duration"></span>
                                </span>
                                <template x-if="currentLesson.completed">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <iconify-icon icon="lucide:check" class="text-xs"></iconify-icon>
                                        Completed &bull; Replayable Anytime
                                    </span>
                                </template>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-[#182F5A] tracking-tight" x-text="currentLesson.title"></h2>
                        </div>

                        <!-- Reading Progress Pill -->
                        <div class="shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/70">
                            <iconify-icon icon="lucide:book-open" class="text-base text-[#182F5A]"></iconify-icon>
                            <span class="text-xs font-semibold text-slate-700" x-text="currentLesson.type"></span>
                        </div>
                    </div>

                    <!-- Lesson Body -->
                    <div class="px-6 py-7 sm:px-8 sm:py-8 space-y-6">
                        <!-- Callout -->
                        <div class="rounded-xl border border-[#e4ba70]/50 bg-[#e4ba70]/10 p-4 sm:p-5 flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-lg bg-[#e4ba70]/25 text-amber-900 flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:lightbulb" class="text-lg"></iconify-icon>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-amber-900">Key Learning Objective</h3>
                                <p class="mt-1 text-sm text-slate-700 leading-relaxed" x-text="currentLesson.objective"></p>
                            </div>
                        </div>

                        <!-- Prose Sections -->
                        <div class="space-y-4 text-slate-700 leading-relaxed text-[15px] sm:text-base">
                            <template x-for="(paragraph, pIdx) in currentLesson.paragraphs" :key="pIdx">
                                <p x-text="paragraph"></p>
                            </template>
                        </div>

                        <!-- Key Takeaways Grid -->
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5">
                            <h3 class="text-sm font-bold text-[#182F5A] flex items-center gap-2 mb-3">
                                <iconify-icon icon="lucide:list-checks" class="text-base text-[#182F5A]"></iconify-icon>
                                Core Takeaways
                            </h3>
                            <ul class="space-y-2.5">
                                <template x-for="(point, idx) in currentLesson.takeaways" :key="idx">
                                    <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                        <iconify-icon icon="lucide:check-circle-2" class="text-base text-emerald-600 mt-0.5 shrink-0"></iconify-icon>
                                        <span x-text="point"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <!-- Knowledge Check Confirmation -->
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <label class="flex items-start gap-3 cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    x-model="currentLesson.acknowledged"
                                    class="mt-1 h-4 w-4 rounded border-slate-300 text-[#182F5A] focus:ring-[#182F5A]"
                                >
                                <span class="text-sm text-slate-700">
                                    I have read and understood this lesson and am ready to confirm completion.
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Bottom Action Footer -->
                    <div class="px-6 py-4 sm:px-8 bg-slate-50/80 border-t border-slate-200/80 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <button
                            type="button"
                            @click="prevLesson()"
                            :disabled="currentIndex === 0"
                            :class="currentIndex === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-white hover:border-slate-300'"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-200 transition-all"
                        >
                            <iconify-icon icon="lucide:chevron-left" class="text-base"></iconify-icon>
                            <span>Previous Lesson</span>
                        </button>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button
                                type="button"
                                @click="completeAndUnlockNext()"
                                :disabled="!currentLesson.acknowledged && !currentLesson.completed"
                                :class="(!currentLesson.acknowledged && !currentLesson.completed)
                                    ? 'bg-slate-300 text-slate-500 cursor-not-allowed'
                                    : 'bg-[#182F5A] hover:bg-[#122344] text-white shadow-sm'"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all"
                            >
                                <iconify-icon
                                    :icon="currentLesson.completed ? 'lucide:check-circle-2' : 'lucide:unlock'"
                                    class="text-base text-[#e4ba70]"
                                ></iconify-icon>
                                <span x-text="currentLesson.completed
                                    ? (hasNext ? 'Completed — Go to Next Lesson' : 'Module Completed')
                                    : (hasNext ? 'Complete & Unlock Next Lesson' : 'Complete Module')"></span>
                                <iconify-icon x-show="hasNext" icon="lucide:arrow-right" class="text-base"></iconify-icon>
                            </button>
                        </div>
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
        lessons: [
            {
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
            window.scrollTo({ top: 0, behavior: 'smooth' });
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
@extends('student.layouts.app')

@section('content')
    @php
        // Remove this block once passing real $quizzes from your controller
        $quizzes = collect([
            (object) [
                'id' => 1,
                'title' => 'DRSABCD Emergency Response Check',
                'description' => 'Verify your recall of hazard checks, response sequences, and emergency call priorities under HLTAID011.',
                'questions_count' => 15,
                'time_limit_minutes' => 20,
                'passing_score' => 80,
                'userAttempts' => collect([
                    (object) ['status' => 'completed', 'percentage' => 93],
                    (object) ['status' => 'completed', 'percentage' => 73],
                ]),
            ],
            (object) [
                'id' => 2,
                'title' => 'CPR Compression & AED Safety Quiz',
                'description' => 'Test your knowledge of adult, child, and infant chest compressions, depth targets, and defibrillator pads.',
                'questions_count' => 12,
                'time_limit_minutes' => 15,
                'passing_score' => 85,
                'userAttempts' => collect([]),
            ],
            (object) [
                'id' => 3,
                'title' => 'Infection Control & PPE Standards',
                'description' => 'Review hand hygiene steps, glove removal order, and bloodborne pathogen precautions.',
                'questions_count' => 10,
                'time_limit_minutes' => null,
                'passing_score' => 75,
                'userAttempts' => collect([
                    (object) ['status' => 'completed', 'percentage' => 60],
                ]),
            ],
            (object) [
                'id' => 4,
                'title' => 'Anaphylaxis & Asthma Action Plans',
                'description' => 'Scenario questions covering spacer techniques, adrenaline auto-injectors, and post-exposure observation.',
                'questions_count' => 18,
                'time_limit_minutes' => 25,
                'passing_score' => 80,
                'userAttempts' => collect([
                    (object) ['status' => 'completed', 'percentage' => 89],
                ]),
            ],
        ]);

        $totalQuizzes = $quizzes->count();
        $completedQuizzes = $quizzes->filter(fn ($q) => $q->userAttempts->where('status', 'completed')->count() > 0)->count();
        $passedQuizzes = $quizzes->filter(function ($q) {
            $best = $q->userAttempts->where('status', 'completed')->max('percentage');
            return $best !== null && $best >= $q->passing_score;
        })->count();
        $notStartedQuizzes = $totalQuizzes - $completedQuizzes;
    @endphp

    <div class="min-h-screen bg-slate-50/80"
         x-data="{
            filter: 'all',
            search: '',
            matches(title, description, state) {
                const q = this.search.trim().toLowerCase();
                const matchesSearch = !q || title.toLowerCase().includes(q) || description.toLowerCase().includes(q);
                if (!matchesSearch) return false;
                if (this.filter === 'all') return true;
                return state === this.filter;
            }
         }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#1968b2]">
                        <iconify-icon icon="lucide:graduation-cap" class="text-sm"></iconify-icon>
                        <span>Knowledge Checks</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] tracking-tight">
                        Available Quizzes
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        Test your knowledge, meet competency thresholds, and track your best scores.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-2 rounded-full bg-white border border-slate-200 shadow-xs text-xs font-semibold text-slate-600">
                    <iconify-icon icon="lucide:clipboard-check" class="text-sm text-[#1968b2]"></iconify-icon>
                    <span>{{ $totalQuizzes }} {{ Str::plural('Quiz', $totalQuizzes) }}</span>
                </div>
            </div>

            @if ($totalQuizzes > 0)
                {{-- Summary Strip --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#182F5A]/5 text-[#182F5A] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:file-question" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Total Quizzes</p>
                            <p class="text-xl font-bold text-[#182F5A] leading-tight tabular-nums">{{ $totalQuizzes }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#e4ba70]/20 text-amber-700 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:circle-dot" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Not Started</p>
                            <p class="text-xl font-bold text-slate-900 leading-tight tabular-nums">{{ $notStartedQuizzes }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:history" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Attempted</p>
                            <p class="text-xl font-bold text-slate-900 leading-tight tabular-nums">{{ $completedQuizzes }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#70bf47]/15 text-emerald-700 flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:trophy" class="text-xl"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500 truncate">Passed</p>
                            <p class="text-xl font-bold text-slate-900 leading-tight tabular-nums">{{ $passedQuizzes }}</p>
                        </div>
                    </div>
                </div>

                {{-- Filter Tabs & Search --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                    <div class="inline-flex items-center p-1 bg-slate-200/60 rounded-xl overflow-x-auto">
                        <button type="button"
                                @click="filter = 'all'"
                                :class="filter === 'all' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            All ({{ $totalQuizzes }})
                        </button>
                        <button type="button"
                                @click="filter = 'pending'"
                                :class="filter === 'pending' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            Not Started ({{ $notStartedQuizzes }})
                        </button>
                        <button type="button"
                                @click="filter = 'passed'"
                                :class="filter === 'passed' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            Passed ({{ $passedQuizzes }})
                        </button>
                        <button type="button"
                                @click="filter = 'retry'"
                                :class="filter === 'retry' ? 'bg-white text-[#182F5A] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all cursor-pointer">
                            Needs Retry
                        </button>
                    </div>
                </div>

                {{-- Quiz Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($quizzes as $quiz)
                        @php
                            $userAttempts = $quiz->userAttempts->where('status', 'completed');
                            $bestScore = $userAttempts->max('percentage');
                            $attemptCount = $userAttempts->count();
                            $hasPassed = $bestScore !== null && $bestScore >= $quiz->passing_score;
                            $state = $bestScore === null ? 'pending' : ($hasPassed ? 'passed' : 'retry');
                        @endphp

                        <article
                            x-show="matches(@js($quiz->title), @js($quiz->description ?? ''), '{{ $state }}')"
                            x-transition.opacity.duration.150ms
                            class="group bg-white rounded-2xl border border-slate-200/90 hover:border-slate-300 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden">
                            {{-- Card Header --}}
                            <div class="p-6 pb-5 flex-1">
                                <div class="flex items-start justify-between gap-3 mb-4">
                                    <div class="w-11 h-11 rounded-xl bg-[#182F5A]/5 border border-[#182F5A]/10 text-[#182F5A] flex items-center justify-center text-sm font-bold tracking-wide shrink-0">
                                        {{ strtoupper(substr($quiz->title, 0, 2)) }}
                                    </div>

                                    @if ($bestScore !== null)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border tabular-nums {{ $hasPassed ? 'bg-emerald-50 text-emerald-700 border-emerald-200/80' : 'bg-rose-50 text-rose-700 border-rose-200/80' }}">
                                            <iconify-icon icon="{{ $hasPassed ? 'lucide:trophy' : 'lucide:alert-circle' }}" class="text-sm"></iconify-icon>
                                            <span>Best {{ $bestScore }}%</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200/80">
                                            <iconify-icon icon="lucide:circle-dashed" class="text-sm"></iconify-icon>
                                            <span>New</span>
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base sm:text-lg font-bold text-[#182F5A] group-hover:text-[#1968b2] transition-colors leading-snug">
                                    {{ $quiz->title }}
                                </h3>

                                @if ($quiz->description)
                                    <p class="mt-1.5 text-sm text-slate-500 leading-relaxed line-clamp-2">
                                        {{ $quiz->description }}
                                    </p>
                                @endif
                            </div>

                            {{-- Metrics Strip --}}
                            <div class="px-6 py-3.5 bg-slate-50/80 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                                <div>
                                    <p class="text-sm font-bold text-[#182F5A] tabular-nums">{{ $quiz->questions_count }}</p>
                                    <p class="text-[11px] font-medium text-slate-500">Questions</p>
                                </div>
                                <div class="border-x border-slate-200/70">
                                    <p class="text-sm font-bold text-[#182F5A] tabular-nums inline-flex items-center justify-center gap-1">
                                        @if ($quiz->time_limit_minutes)
                                            {{ $quiz->time_limit_minutes }}m
                                        @else
                                            <iconify-icon icon="lucide:infinity" class="text-base text-slate-600"></iconify-icon>
                                        @endif
                                    </p>
                                    <p class="text-[11px] font-medium text-slate-500">Time Limit</p>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#182F5A] tabular-nums">{{ $quiz->passing_score }}%</p>
                                    <p class="text-[11px] font-medium text-slate-500">Pass Mark</p>
                                </div>
                            </div>

                            {{-- Footer --}}
                            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div class="text-xs font-medium text-slate-500">
                                    @if ($attemptCount > 0)
                                        <span class="inline-flex items-center gap-1.5 tabular-nums">
                                            <iconify-icon icon="lucide:rotate-ccw" class="text-sm text-slate-400"></iconify-icon>
                                            <span>{{ $attemptCount }} {{ Str::plural('attempt', $attemptCount) }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-slate-400">
                                            <iconify-icon icon="lucide:clock" class="text-sm"></iconify-icon>
                                            <span>Not attempted</span>
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ '#' /* route('student.quizzes.show', $quiz) */ }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1968b2] hover:bg-[#155b9d] active:scale-[0.98] transition-all shrink-0">
                                    <span>{{ $attemptCount > 0 ? 'Retake' : 'Start Quiz' }}</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-sm"></iconify-icon>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination (restore $quizzes->links() when using LengthAwarePaginator) --}}
                @if (method_exists($quizzes, 'links'))
                    <div class="mt-8">
                        {{ $quizzes->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 sm:p-16 text-center">
                    <div class="mx-auto w-14 h-14 rounded-2xl bg-[#182F5A]/5 text-[#1968b2] flex items-center justify-center mb-4">
                        <iconify-icon icon="lucide:clipboard-x" class="text-3xl"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-[#182F5A] mb-1.5">No quizzes available</h3>
                    <p class="text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">
                        Check back later for new assessments or practice checks.
                    </p>
                </div>
            @endif

        </div>
    </div>
@endsection
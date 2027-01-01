@extends('frontend.pages.student.layouts.app')

@section('content')
    @php
        // Remove this block once passing real $attempt, $quiz, $questions, $question, $currentIndex, and $previousAnswer from your controller
        $quiz = (object) [
            'title' => 'DRSABCD Emergency Response Check',
            'time_limit_minutes' => 20,
            'passing_score' => 80,
        ];

        $attempt = (object) [
            'id' => 104,
            'attempt_number' => 2,
            'remaining_seconds' => 18 * 60 + 42, // null for untimed
        ];

        $questions = collect([
            (object) ['id' => 1, 'answered' => true],
            (object) ['id' => 2, 'answered' => false],
            (object) ['id' => 3, 'answered' => false],
            (object) ['id' => 4, 'answered' => false],
            (object) ['id' => 5, 'answered' => false],
        ]);

        $currentIndex = 1; // 0-based (Question 2 of 5)

        $question = (object) [
            'id' => 2,
            'question_text' => 'When approaching a collapsed worker on a shop floor, which actions are required before starting chest compressions?',
            'points' => 2,
            'multiple_choice' => true,
            'isMultipleChoice' => fn () => true,
            'options' => collect([
                (object) ['id' => 11, 'option_text' => 'Check for hazards (D) and assess responsiveness by talk and touch (R).'],
                (object) ['id' => 12, 'option_text' => 'Send for help / call 000 (S) and open the airway (A).'],
                (object) ['id' => 13, 'option_text' => 'Administer oral fluids immediately to restore blood pressure.'],
                (object) ['id' => 14, 'option_text' => 'Check for normal breathing (B) before starting CPR (C).'],
            ]),
        ];

        $previousAnswer = (object) [
            'selected_options' => [11],
        ];

        $totalQuestions = $questions->count();
        $isMultipleChoice = $question->isMultipleChoice();
        $isLastQuestion = $currentIndex >= $totalQuestions - 1;
        $progressPercent = $totalQuestions > 0 ? round((($currentIndex + 1) / $totalQuestions) * 100) : 0;
        $initialSelected = old('options', $previousAnswer->selected_options ?? []);
    @endphp

    <div class="min-h-screen bg-slate-50/80"
         x-data="{
            isMultiple: @js($isMultipleChoice),
            selected: @js(array_map('strval', (array) $initialSelected)),
            submitting: false,
            remaining: @js($attempt->remaining_seconds ?? null),
            timerInterval: null,
            init() {
                if (this.remaining !== null && this.remaining > 0) {
                    this.timerInterval = setInterval(() => {
                        if (this.remaining > 0) {
                            this.remaining--;
                        } else {
                            clearInterval(this.timerInterval);
                            this.$refs.answerForm?.submit();
                        }
                    }, 1000);
                }
            },
            formatTimer(sec) {
                if (sec === null) return 'No limit';
                const m = Math.floor(sec / 60);
                const s = sec % 60;
                return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
            },
            toggleOption(val) {
                const key = String(val);
                if (this.isMultiple) {
                    const idx = this.selected.indexOf(key);
                    if (idx > -1) {
                        this.selected.splice(idx, 1);
                    } else {
                        this.selected.push(key);
                    }
                } else {
                    this.selected = [key];
                }
            },
            isChecked(val) {
                return this.selected.includes(String(val));
            }
         }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

            {{-- Top Quiz Session Bar --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs px-5 py-4 mb-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#1968b2]">
                            <iconify-icon icon="lucide:clipboard-check" class="text-sm"></iconify-icon>
                            <span class="truncate">{{ $quiz->title }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                            Attempt #{{ $attempt->attempt_number ?? 1 }} · Pass mark {{ $quiz->passing_score }}%
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @if ($attempt->remaining_seconds !== null)
                            <div :class="remaining <= 120 ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-slate-50 text-[#182F5A] border-slate-200'"
                                 class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl border text-xs sm:text-sm font-bold tabular-nums transition-colors">
                                <iconify-icon icon="lucide:timer" :class="remaining <= 120 ? 'text-rose-500 animate-pulse' : 'text-[#1968b2]'" class="text-base"></iconify-icon>
                                <span x-text="formatTimer(remaining)"></span>
                            </div>
                        @endif

                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#182F5A]/5 text-[#182F5A] text-xs sm:text-sm font-bold tabular-nums">
                            <span>{{ $currentIndex + 1 }}</span>
                            <span class="text-slate-400 font-medium">/ {{ $totalQuestions }}</span>
                        </div>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div class="mt-4">
                    <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-[#1968b2] transition-all duration-300"
                             style="width: {{ $progressPercent }}%"></div>
                    </div>

                    {{-- Question Step Dots --}}
                    <div class="flex items-center gap-1.5 mt-3 overflow-x-auto pb-1">
                        @foreach ($questions as $idx => $qItem)
                            @php
                                $isCurrent = $idx === $currentIndex;
                                $isAnswered = !empty($qItem->answered);
                            @endphp
                            <span class="h-2 flex-1 min-w-[18px] rounded-full transition-colors
                                {{ $isCurrent ? 'bg-[#182F5A]' : ($isAnswered ? 'bg-[#70bf47]/70' : 'bg-slate-200') }}"
                                  title="Question {{ $idx + 1 }}"></span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Main Question Card --}}
            <article class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="p-6 sm:p-8">

                    {{-- Question Header --}}
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                        <div class="space-y-2 max-w-3xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#1968b2]/10 text-[#1968b2] tabular-nums">
                                    <iconify-icon icon="lucide:help-circle" class="text-sm"></iconify-icon>
                                    <span>Question {{ $currentIndex + 1 }} of {{ $totalQuestions }}</span>
                                </span>

                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $isMultipleChoice ? 'bg-amber-50 text-amber-800 border-amber-200/80' : 'bg-slate-100 text-slate-600 border-slate-200/80' }}">
                                    <iconify-icon icon="{{ $isMultipleChoice ? 'lucide:check-square' : 'lucide:circle-dot' }}" class="text-sm"></iconify-icon>
                                    <span>{{ $isMultipleChoice ? 'Select all that apply' : 'Single choice' }}</span>
                                </span>
                            </div>

                            <h2 class="text-lg sm:text-2xl font-bold text-[#182F5A] leading-snug">
                                {{ $question->question_text }}
                            </h2>
                        </div>

                        @if (!empty($question->points))
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/70 text-xs font-semibold text-slate-600 tabular-nums shrink-0">
                                <iconify-icon icon="lucide:award" class="text-sm text-[#e4ba70]"></iconify-icon>
                                <span>{{ $question->points }} {{ Str::plural('pt', $question->points) }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Inline JS Feedback --}}
                    <div data-quiz-feedback
                         class="hidden mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 flex items-center gap-2">
                    </div>

                    {{-- Answer Form --}}
                    <form x-ref="answerForm"
                          action="{{ '#' /* route('student.quiz.submit', $attempt) */ }}"
                          method="POST"
                          data-quiz-answer-form
                          @submit="submitting = true">
                        @csrf
                        <input type="hidden" name="question_id" value="{{ $question->id }}">

                        <div class="space-y-3">
                            @foreach ($question->options as $oIndex => $option)
                                @php
                                    $optId = (string) $option->id;
                                    $letter = chr(65 + $oIndex); // A, B, C, D...
                                @endphp

                                <label @click.prevent="toggleOption('{{ $optId }}')"
                                       :class="isChecked('{{ $optId }}')
                                            ? 'border-[#1968b2] bg-sky-50/60 ring-2 ring-[#1968b2]/15'
                                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/70'"
                                       class="group relative flex items-start gap-4 p-4 sm:p-5 rounded-2xl border-2 cursor-pointer transition-all duration-150">

                                    <div class="flex items-center gap-3 shrink-0 mt-0.5">
                                        @if ($isMultipleChoice)
                                            <input type="checkbox"
                                                   name="options[]"
                                                   value="{{ $option->id }}"
                                                   :checked="isChecked('{{ $optId }}')"
                                                   class="sr-only">
                                            <span :class="isChecked('{{ $optId }}') ? 'bg-[#1968b2] border-[#1968b2] text-white' : 'bg-white border-slate-300 text-transparent group-hover:border-[#1968b2]/60'"
                                                  class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition-colors">
                                                <iconify-icon icon="lucide:check" class="text-xs"></iconify-icon>
                                            </span>
                                        @else
                                            <input type="radio"
                                                   name="options[]"
                                                   value="{{ $option->id }}"
                                                   :checked="isChecked('{{ $optId }}')"
                                                   class="sr-only">
                                            <span :class="isChecked('{{ $optId }}') ? 'border-[#1968b2]' : 'border-slate-300 group-hover:border-[#1968b2]/60'"
                                                  class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors">
                                                <span :class="isChecked('{{ $optId }}') ? 'scale-100 bg-[#1968b2]' : 'scale-0 bg-transparent'"
                                                      class="w-2.5 h-2.5 rounded-full transition-transform"></span>
                                            </span>
                                        @endif

                                        <span :class="isChecked('{{ $optId }}') ? 'bg-[#182F5A] text-white border-[#182F5A]' : 'bg-slate-100 text-slate-600 border-slate-200/80'"
                                              class="w-7 h-7 rounded-lg border text-xs font-bold flex items-center justify-center transition-colors">
                                            {{ $letter }}
                                        </span>
                                    </div>

                                    <span :class="isChecked('{{ $optId }}') ? 'text-[#182F5A] font-semibold' : 'text-slate-700 font-medium'"
                                          class="text-sm sm:text-base leading-relaxed flex-1">
                                        {{ $option->option_text }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @error('options')
                            <p class="mt-3 text-sm font-medium text-rose-600 flex items-center gap-1.5">
                                <iconify-icon icon="lucide:alert-circle" class="text-base shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror

                        {{-- Footer Actions --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-8 pt-6 border-t border-slate-100">
                            <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-500">
                                <iconify-icon icon="lucide:shield-check" class="text-base text-[#70bf47] shrink-0"></iconify-icon>
                                <span>Your answer is saved before moving to the next question.</span>
                            </div>

                            <div class="flex items-center justify-end gap-3">
                                <span x-show="selected.length > 0"
                                      x-cloak
                                      class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold tabular-nums">
                                    <span x-text="selected.length"></span> selected
                                </span>

                                <button type="submit"
                                        :disabled="submitting"
                                        :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-[#155b9d] active:scale-[0.99] cursor-pointer'"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#1968b2] text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-xs transition-all">
                                    <iconify-icon :icon="submitting ? 'lucide:loader-2' : '{{ $isLastQuestion ? 'lucide:check-circle-2' : 'lucide:arrow-right' }}'"
                                                  :class="submitting ? 'animate-spin' : ''"
                                                  class="text-base"></iconify-icon>
                                    <span x-text="submitting ? 'Saving...' : '{{ $isLastQuestion ? 'Complete Quiz' : 'Save & Next' }}'"></span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </article>

        </div>
    </div>
@endsection
@extends('backend.layouts.app')

@section('content')
    <div x-data="questionBuilder()" class="max-w-4xl mx-auto px-4 sm:px-6 py-4 md:py-6 space-y-6">
        {{-- Back Navigation --}}
        <a href="{{ role_route('role.quizzes.questions.index', ['quiz' => $quiz]) }}"
            class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors group">
            <iconify-icon icon="lucide:arrow-left"
                class="text-sm transition-transform duration-150 group-hover:-translate-x-0.5"></iconify-icon>
            <span>Back to Questions</span>
        </a>

        {{-- Card Container --}}
        <div
            class="overflow-hidden rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 shadow-xs">

            {{-- Header --}}
            <div
                class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200/80 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.02] px-6 sm:px-8 py-5">
                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 ring-1 ring-inset ring-brand-200/80 dark:ring-brand-800/60">
                        <iconify-icon icon="lucide:file-question" class="text-xl"></iconify-icon>
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-white">
                            New Question
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                            Adding to <span class="font-medium text-slate-700 dark:text-slate-200">{{ $quiz->title }}</span>
                        </p>
                    </div>
                </div>

                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 dark:border-white/10 bg-white dark:bg-white/[0.04] px-3 py-1 text-xs font-medium text-slate-600 dark:text-slate-300 tabular-nums">
                    <iconify-icon icon="lucide:layers" class="text-xs text-slate-400"></iconify-icon>
                    <span x-text="options.length + ' options'"></span>
                </span>
            </div>

            <form action="{{ role_route('role.quizzes.questions.store', ['quiz' => $quiz]) }}" method="POST"
                class="p-6 sm:p-8 space-y-7" id="question-form">
                @csrf

                {{-- Question Text --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="question_text"
                            class="block text-sm font-medium text-slate-800 dark:text-slate-200">
                            Question Text <span class="text-rose-500">*</span>
                        </label>
                        <span class="inline-flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500">
                            <iconify-icon icon="lucide:file-text" class="text-xs"></iconify-icon>
                            <span>Markdown supported</span>
                        </span>
                    </div>
                    <textarea id="question_text" name="question_text" rows="3" required
                        class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-4 py-3 text-sm text-slate-900 dark:text-white/90 placeholder:text-slate-400 dark:placeholder:text-slate-500 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors"
                        placeholder="What would you like to ask your students?">{{ old('question_text') }}</textarea>
                    @error('question_text')
                        <p class="flex items-center gap-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">
                            <iconify-icon icon="lucide:circle-alert" class="text-sm shrink-0"></iconify-icon>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Type & Points Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label for="question-type"
                            class="block text-sm font-medium text-slate-800 dark:text-slate-200">
                            Question Type
                        </label>
                        <div class="relative">
                            <iconify-icon icon="lucide:list-checks"
                                class="text-base text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></iconify-icon>
                            <select name="type" id="question-type" x-model="questionType" @change="handleTypeChange()"
                                class="h-11 w-full appearance-none rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 pl-10 pr-10 text-sm text-slate-900 dark:text-white/90 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors cursor-pointer">
                                <option value="single_choice" {{ old('type') === 'single_choice' ? 'selected' : '' }}>
                                    Single Choice
                                </option>
                                <option value="multiple_choice" {{ old('type') === 'multiple_choice' ? 'selected' : '' }}>
                                    Multiple Choice
                                </option>
                                <option value="true_false" {{ old('type') === 'true_false' ? 'selected' : '' }}>
                                    True / False
                                </option>
                            </select>
                            <iconify-icon icon="lucide:chevron-down"
                                class="text-base text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></iconify-icon>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="points" class="block text-sm font-medium text-slate-800 dark:text-slate-200">
                            Points
                        </label>
                        <div class="relative">
                            <iconify-icon icon="lucide:sparkles"
                                class="text-base text-amber-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></iconify-icon>
                            <input id="points" type="number" name="points" value="{{ old('points', 1) }}" min="1"
                                required
                                class="h-11 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 pl-10 pr-12 text-sm text-slate-900 dark:text-white/90 tabular-nums shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors">
                            <span
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-400 dark:text-slate-500 pointer-events-none">
                                pts
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Explanation --}}
                <div class="space-y-2">
                    <label for="explanation" class="block text-sm font-medium text-slate-800 dark:text-slate-200">
                        Explanation
                        <span class="ml-1 text-xs font-normal text-slate-400 dark:text-slate-500">
                            — shown after quiz completion (optional)
                        </span>
                    </label>
                    <textarea id="explanation" name="explanation" rows="2"
                        class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-4 py-3 text-sm text-slate-900 dark:text-white/90 placeholder:text-slate-400 dark:placeholder:text-slate-500 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors"
                        placeholder="Explain why the correct answer is right...">{{ old('explanation') }}</textarea>
                </div>

                {{-- Options Section --}}
                <div class="space-y-3.5 pt-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-800 dark:text-slate-200">
                                Answer Options
                            </label>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"
                                x-text="questionType === 'multiple_choice'
                                    ? 'Select all options that are correct.'
                                    : 'Select the single correct answer.'">
                            </p>
                        </div>

                        <button type="button" @click="addOption()" x-show="questionType !== 'true_false'"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-brand-200 dark:border-brand-800/60 bg-brand-50 dark:bg-brand-950/50 px-3.5 py-2 text-xs font-semibold text-brand-700 dark:text-brand-300 hover:bg-brand-100 dark:hover:bg-brand-900/50 transition-colors cursor-pointer">
                            <iconify-icon icon="lucide:plus" class="text-sm"></iconify-icon>
                            <span>Add Option</span>
                        </button>
                    </div>

                    <div class="space-y-2.5" id="options-container">
                        <template x-for="(option, index) in options" :key="index">
                            <div class="group flex items-center gap-3 rounded-xl border px-3.5 py-2.5 transition-all duration-150"
                                :class="option.is_correct
                                    ? 'bg-emerald-50/70 dark:bg-emerald-950/35 border-emerald-300/90 dark:border-emerald-700/60 ring-1 ring-emerald-500/15'
                                    : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700'">

                                {{-- Hidden input ensures is_correct submits reliably for radio/checkbox --}}
                                <input type="hidden" :name="`options[${index}][is_correct]`"
                                    :value="option.is_correct ? 1 : 0">

                                {{-- Selection Indicator --}}
                                <button type="button" @click="toggleCorrect(index)"
                                    :aria-pressed="option.is_correct"
                                    :aria-label="option.is_correct ? 'Unmark as correct' : 'Mark as correct'"
                                    class="flex h-5 w-5 shrink-0 items-center justify-center border-2 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500/30 cursor-pointer"
                                    :class="[
                                        questionType === 'multiple_choice' ? 'rounded-md' : 'rounded-full',
                                        option.is_correct
                                            ? 'border-emerald-600 bg-emerald-600 text-white'
                                            : 'border-slate-300 dark:border-slate-600 hover:border-emerald-500'
                                    ]">
                                    <iconify-icon x-show="option.is_correct" icon="lucide:check"
                                        class="text-xs"></iconify-icon>
                                </button>

                                {{-- Option Input --}}
                                <div class="flex-1 min-w-0">
                                    <input type="text" :name="`options[${index}][text]`" x-model="option.text"
                                        required :readonly="questionType === 'true_false'"
                                        class="w-full border-0 bg-transparent p-0 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-0"
                                        :class="questionType === 'true_false' ? 'cursor-default font-medium' : ''"
                                        :placeholder="questionType === 'true_false' ? '' : `Option ${index + 1}`">
                                </div>

                                {{-- Correct Badge --}}
                                <span x-show="option.is_correct" x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-90"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-100 dark:bg-emerald-900/60 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 ring-1 ring-inset ring-emerald-600/15">
                                    <iconify-icon icon="lucide:circle-check" class="text-xs"></iconify-icon>
                                    <span>Correct</span>
                                </span>

                                {{-- Remove Button --}}
                                <button type="button" @click="removeOption(index)"
                                    x-show="questionType !== 'true_false' && options.length > 2"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/15 opacity-100 sm:opacity-75 sm:group-hover:opacity-100 sm:focus:opacity-100 transition-all cursor-pointer"
                                    title="Remove option">
                                    <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
                                </button>
                            </div>
                        </template>
                    </div>

                    {{-- Minimum Options Warning --}}
                    <div x-show="showMinWarning" x-cloak x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="flex items-center gap-2 rounded-xl border border-amber-200 dark:border-amber-800/50 bg-amber-50 dark:bg-amber-950/40 px-4 py-2.5 text-xs font-medium text-amber-700 dark:text-amber-300">
                        <iconify-icon icon="lucide:triangle-alert" class="text-sm shrink-0"></iconify-icon>
                        <span>Minimum 2 options are required.</span>
                    </div>

                    @error('options')
                        <p class="flex items-center gap-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">
                            <iconify-icon icon="lucide:circle-alert" class="text-sm shrink-0"></iconify-icon>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Footer Actions --}}
                <div
                    class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-6 border-t border-slate-200/80 dark:border-white/10">
                    <p class="hidden sm:inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                        <iconify-icon icon="lucide:info" class="text-sm text-slate-400 dark:text-slate-500"></iconify-icon>
                        <span>You can reorder questions later from the bank.</span>
                    </p>

                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ role_route('role.quizzes.questions.index', ['quiz' => $quiz]) }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                            <iconify-icon icon="lucide:x" class="text-base text-slate-400 dark:text-slate-500"></iconify-icon>
                            <span>Cancel</span>
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-brand-500 to-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs ring-1 ring-inset ring-white/20 hover:from-brand-600 hover:to-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 active:scale-[0.99] transition-all cursor-pointer">
                            <iconify-icon icon="lucide:check" class="text-base"></iconify-icon>
                            <span>Save Question</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function questionBuilder() {
            const oldOptions = @json(old('options'));
            const oldType = @json(old('type', 'single_choice'));

            return {
                questionType: oldType,
                showMinWarning: false,
                options: oldOptions && oldOptions.length > 0
                    ? oldOptions.map((opt) => ({
                        text: opt.text ?? '',
                        is_correct: Boolean(Number(opt.is_correct))
                    }))
                    : [
                        { text: '', is_correct: true },
                        { text: '', is_correct: false },
                        { text: '', is_correct: false },
                        { text: '', is_correct: false }
                    ],

                handleTypeChange() {
                    if (this.questionType === 'true_false') {
                        this.options = [
                            { text: 'True', is_correct: true },
                            { text: 'False', is_correct: false }
                        ];
                    } else {
                        if (this.options.length === 2 && this.options[0].text === 'True' && this.options[1].text === 'False') {
                            this.options = [
                                { text: '', is_correct: true },
                                { text: '', is_correct: false },
                                { text: '', is_correct: false },
                                { text: '', is_correct: false }
                            ];
                        }
                        if (this.questionType === 'single_choice') {
                            const firstCorrect = this.options.findIndex((o) => o.is_correct);
                            this.options.forEach((opt, i) => {
                                opt.is_correct = i === (firstCorrect !== -1 ? firstCorrect : 0);
                            });
                        }
                    }
                },

                toggleCorrect(index) {
                    if (this.questionType === 'multiple_choice') {
                        this.options[index].is_correct = !this.options[index].is_correct;
                    } else {
                        this.options.forEach((opt, i) => {
                            opt.is_correct = i === index;
                        });
                    }
                },

                addOption() {
                    this.options.push({ text: '', is_correct: false });
                },

                removeOption(index) {
                    if (this.options.length <= 2) {
                        this.showMinWarning = true;
                        setTimeout(() => this.showMinWarning = false, 3000);
                        return;
                    }
                    const wasCorrect = this.options[index].is_correct;
                    this.options.splice(index, 1);

                    // Ensure at least one option remains selected for single choice
                    if (this.questionType === 'single_choice' && wasCorrect && !this.options.some((o) => o.is_correct)) {
                        this.options[0].is_correct = true;
                    }
                }
            };
        }
    </script>
@endpush
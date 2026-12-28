@extends('backend.layouts.app')

@section('content')
    <div x-data="questionBuilder()" class="max-w-4xl mx-auto px-4 sm:px-6 py-4 md:py-6 space-y-6">
        {{-- Back Navigation --}}
        <a href="{{ role_route('role.quizzes.questions.index', ['quiz' => $quiz]) }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors group">
            <span class="iconify w-4 h-4 transition-transform duration-150 group-hover:-translate-x-0.5"
                data-icon="lucide:arrow-left"></span>
            <span>Back to Questions</span>
        </a>

        {{-- Card Container --}}
        <div
            class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/90 dark:border-white/10 shadow-xs overflow-hidden">

            {{-- Header --}}
            <div
                class="px-6 sm:px-8 py-5 border-b border-gray-200/80 dark:border-white/10 bg-gray-50/70 dark:bg-white/[0.02] flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 ring-1 ring-inset ring-brand-200/70 dark:ring-brand-800/60">
                        <span class="iconify w-5 h-5" data-icon="lucide:help-circle"></span>
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900 dark:text-white tracking-tight">
                            New Question
                        </h1>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">
                            Build your question, assign points, and define the answer options.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ role_route('role.quizzes.questions.store', ['quiz' => $quiz]) }}" method="POST"
                class="p-6 sm:p-8 space-y-7" id="question-form">
                @csrf

                {{-- Question Text --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="question_text"
                            class="block text-sm font-medium text-gray-800 dark:text-gray-200">
                            Question Text <span class="text-red-500">*</span>
                        </label>
                        <span class="inline-flex items-center gap-1 text-xs text-gray-400 dark:text-gray-500">
                            <span class="iconify w-3.5 h-3.5" data-icon="lucide:file-text"></span>
                            Markdown supported
                        </span>
                    </div>
                    <textarea id="question_text" name="question_text" rows="3" required
                        class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-3 text-sm text-gray-900 dark:text-white/90 placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors"
                        placeholder="What would you like to ask your students?">{{ old('question_text') }}</textarea>
                    @error('question_text')
                        <p class="text-xs font-medium text-red-600 dark:text-red-400 flex items-center gap-1.5">
                            <span class="iconify w-3.5 h-3.5 shrink-0" data-icon="lucide:alert-circle"></span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Type & Points Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label for="question-type"
                            class="block text-sm font-medium text-gray-800 dark:text-gray-200">
                            Question Type
                        </label>
                        <div class="relative">
                            <span
                                class="iconify w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                data-icon="lucide:list-checks"></span>
                            <select name="type" id="question-type" x-model="questionType" @change="handleTypeChange()"
                                class="h-11 w-full appearance-none rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-10 pr-10 text-sm text-gray-900 dark:text-white/90 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors">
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
                            <span
                                class="iconify w-4 h-4 text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                data-icon="lucide:chevron-down"></span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="points" class="block text-sm font-medium text-gray-800 dark:text-gray-200">
                            Points
                        </label>
                        <div class="relative">
                            <span
                                class="iconify w-4 h-4 text-amber-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                data-icon="lucide:award"></span>
                            <input id="points" type="number" name="points" value="{{ old('points', 1) }}" min="1"
                                required
                                class="h-11 w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-10 pr-12 text-sm text-gray-900 dark:text-white/90 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors">
                            <span
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-gray-400 dark:text-gray-500 pointer-events-none">
                                pts
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Explanation --}}
                <div class="space-y-2">
                    <label for="explanation" class="block text-sm font-medium text-gray-800 dark:text-gray-200">
                        Explanation
                        <span class="text-xs font-normal text-gray-400 dark:text-gray-500 ml-1">
                            — shown after quiz completion (optional)
                        </span>
                    </label>
                    <textarea id="explanation" name="explanation" rows="2"
                        class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-3 text-sm text-gray-900 dark:text-white/90 placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-colors"
                        placeholder="Explain why the correct answer is right...">{{ old('explanation') }}</textarea>
                </div>

                {{-- Options Section --}}
                <div class="space-y-3.5 pt-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-800 dark:text-gray-200">
                                Answer Options
                            </label>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5"
                                x-text="questionType === 'multiple_choice'
                                    ? 'Select all options that are correct.'
                                    : 'Select the single correct answer.'">
                            </p>
                        </div>

                        <button type="button" @click="addOption()" x-show="questionType !== 'true_false'"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 dark:border-brand-800/60 bg-brand-50 dark:bg-brand-950/50 px-3.5 py-2 text-xs font-semibold text-brand-700 dark:text-brand-300 hover:bg-brand-100 dark:hover:bg-brand-900/50 transition-colors">
                            <span class="iconify w-3.5 h-3.5" data-icon="lucide:plus"></span>
                            <span>Add Option</span>
                        </button>
                    </div>

                    <div class="space-y-2.5" id="options-container">
                        <template x-for="(option, index) in options" :key="index">
                            <div class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 border transition-all duration-150"
                                :class="option.is_correct
                                    ? 'bg-emerald-50/60 dark:bg-emerald-950/30 border-emerald-300/80 dark:border-emerald-700/60 ring-1 ring-emerald-500/10'
                                    : 'bg-white dark:bg-gray-950 border-gray-200 dark:border-gray-800 hover:border-gray-300 dark:hover:border-gray-700'">

                                {{-- Hidden input ensures is_correct submits reliably for radio/checkbox --}}
                                <input type="hidden" :name="`options[${index}][is_correct]`"
                                    :value="option.is_correct ? 1 : 0">

                                {{-- Selection Indicator --}}
                                <button type="button" @click="toggleCorrect(index)"
                                    :aria-pressed="option.is_correct"
                                    :aria-label="option.is_correct ? 'Unmark as correct' : 'Mark as correct'"
                                    class="flex h-5 w-5 shrink-0 items-center justify-center border-2 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                                    :class="[
                                        questionType === 'multiple_choice' ? 'rounded-md' : 'rounded-full',
                                        option.is_correct
                                            ? 'border-emerald-600 bg-emerald-600 text-white'
                                            : 'border-gray-300 dark:border-gray-600 hover:border-emerald-500'
                                    ]">
                                    <span x-show="option.is_correct" class="iconify w-3 h-3"
                                        data-icon="lucide:check"></span>
                                </button>

                                {{-- Option Input --}}
                                <div class="flex-1 min-w-0">
                                    <input type="text" :name="`options[${index}][text]`" x-model="option.text"
                                        required :readonly="questionType === 'true_false'"
                                        class="w-full bg-transparent border-0 p-0 text-sm text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-none focus:ring-0"
                                        :class="questionType === 'true_false' ? 'cursor-default font-medium' : ''"
                                        :placeholder="questionType === 'true_false' ? '' : `Option ${index + 1}`">
                                </div>

                                {{-- Correct Badge --}}
                                <span x-show="option.is_correct" x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-90"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="inline-flex shrink-0 items-center gap-1 rounded-md bg-emerald-100 dark:bg-emerald-900/50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300">
                                    <span class="iconify w-3 h-3" data-icon="lucide:check-circle-2"></span>
                                    Correct
                                </span>

                                {{-- Remove Button --}}
                                <button type="button" @click="removeOption(index)"
                                    x-show="questionType !== 'true_false' && options.length > 2"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 dark:hover:bg-red-500/15 hover:text-red-600 dark:hover:text-red-400 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 sm:focus:opacity-100 transition-all"
                                    title="Remove option">
                                    <span class="iconify w-4 h-4" data-icon="lucide:trash-2"></span>
                                </button>
                            </div>
                        </template>
                    </div>

                    {{-- Minimum Options Warning --}}
                    <div x-show="showMinWarning" x-cloak x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="flex items-center gap-2 rounded-xl border border-amber-200 dark:border-amber-800/40 bg-amber-50 dark:bg-amber-950/40 px-4 py-2.5 text-xs font-medium text-amber-700 dark:text-amber-300">
                        <span class="iconify w-4 h-4 shrink-0" data-icon="lucide:alert-triangle"></span>
                        <span>Minimum 2 options are required.</span>
                    </div>

                    @error('options')
                        <p class="text-xs font-medium text-red-600 dark:text-red-400 flex items-center gap-1.5">
                            <span class="iconify w-3.5 h-3.5 shrink-0" data-icon="lucide:alert-circle"></span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Footer Actions --}}
                <div
                    class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-6 border-t border-gray-200/80 dark:border-white/10">
                    <a href="{{ role_route('role.quizzes.questions.index', ['quiz' => $quiz]) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500/40 active:scale-[0.99] transition-all">
                        <span class="iconify w-4 h-4" data-icon="lucide:check"></span>
                        <span>Save Question</span>
                    </button>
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
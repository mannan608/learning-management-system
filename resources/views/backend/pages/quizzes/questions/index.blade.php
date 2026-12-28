@extends('backend.layouts.app')

@section('content')
<div
    class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6"
    x-data="{
        deleteUrl: '',
        deleteLabel: '',
        showDeleteModal: false,
        openDelete(url, label) {
            this.deleteUrl = url;
            this.deleteLabel = label;
            this.showDeleteModal = true;
        },
        closeDelete() {
            this.showDeleteModal = false;
            this.deleteUrl = '';
            this.deleteLabel = '';
        }
    }"
    @keydown.escape.window="closeDelete()"
>
    {{-- Delete Confirmation Modal --}}
    <div
        x-show="showDeleteModal"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[99999]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-question-title"
    >
        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-xs" @click="closeDelete()"></div>
        <div class="relative flex min-h-full items-center justify-center p-4">
            <div
                x-show="showDeleteModal"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.stop
                class="w-full max-w-md rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-2xl"
            >
                <div class="flex items-start gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 ring-1 ring-inset ring-red-200/80 dark:ring-red-800/60">
                        <span class="iconify w-5 h-5" data-icon="lucide:alert-triangle"></span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 id="delete-question-title" class="text-base font-semibold text-slate-900 dark:text-white">
                            Delete Question?
                        </h2>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            This will permanently remove
                            <span class="font-medium text-slate-900 dark:text-slate-100" x-text="deleteLabel ? '“' + deleteLabel + '”' : 'this question'"></span>
                            and its answer options.
                        </p>
                    </div>
                </div>

                <form :action="deleteUrl" method="POST" class="mt-6 flex items-center justify-end gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button
                        type="button"
                        @click="closeDelete()"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-red-700 transition-colors"
                    >
                        <span class="iconify w-4 h-4" data-icon="lucide:trash-2"></span>
                        <span>Delete Question</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <a
                href="{{ role_route('role.quizzes.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors group"
            >
                <span class="iconify w-4 h-4 transition-transform duration-150 group-hover:-translate-x-0.5" data-icon="lucide:arrow-left"></span>
                <span>Back to Quizzes</span>
            </a>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white">
                {{ $quiz->title }}
            </h1>
        </div>

        <a
            href="{{ role_route('role.quizzes.questions.create', ['quiz' => $quiz]) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 dark:bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-slate-800 dark:hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-slate-500/40 transition-colors"
        >
            <span class="iconify w-4 h-4" data-icon="lucide:plus"></span>
            <span>Add Question</span>
        </a>
    </div>

    {{-- Main Card --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900 shadow-xs">
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-slate-200/80 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.02]">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900/5 dark:bg-white/10 text-slate-700 dark:text-slate-200">
                    <span class="iconify w-4 h-4" data-icon="lucide:list-checks"></span>
                </span>
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>All Questions</span>
                    <span class="inline-flex items-center justify-center rounded-full bg-slate-200/80 dark:bg-white/10 px-2.5 py-0.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                        {{ $quiz->questions->count() }}
                    </span>
                </h2>
            </div>

            <div class="flex items-center gap-2 text-xs sm:text-sm">
                <span class="text-slate-500 dark:text-slate-400">Total points:</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 dark:bg-amber-950/50 px-3 py-1 text-xs font-semibold text-amber-700 dark:text-amber-300 ring-1 ring-inset ring-amber-600/20 dark:ring-amber-500/30">
                    <span class="iconify w-3.5 h-3.5 text-amber-500" data-icon="lucide:sparkles"></span>
                    <span>{{ $quiz->totalPoints() }} pts</span>
                </span>
            </div>
        </div>

        {{-- Questions List --}}
        @if($quiz->questions->count() > 0)
            <div id="questions-list" class="divide-y divide-slate-100 dark:divide-white/[0.06]" x-data="questionManager()">
                @foreach($quiz->questions as $index => $question)
                    <div
                        class="question-item group relative px-6 py-5 hover:bg-slate-50/80 dark:hover:bg-white/[0.02] transition-colors"
                        data-id="{{ $question->id }}"
                    >
                        <div class="flex items-start gap-4">
                            {{-- Drag Handle --}}
                            <div
                                class="drag-handle mt-1 shrink-0 cursor-grab active:cursor-grabbing rounded-md p-1 text-slate-300 hover:bg-slate-100 hover:text-slate-500 dark:text-slate-600 dark:hover:bg-white/10 dark:hover:text-slate-300 transition-colors"
                                title="Drag to reorder"
                            >
                                <span class="iconify w-4 h-4" data-icon="lucide:grip-vertical"></span>
                            </div>

                            {{-- Question Number --}}
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 dark:bg-white/10 text-xs font-bold text-slate-700 dark:text-slate-200 ring-1 ring-inset ring-slate-200/70 dark:ring-white/10">
                                {{ $index + 1 }}
                            </div>

                            {{-- Content --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 leading-relaxed">
                                            {{ $question->question_text }}
                                        </p>

                                        <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 dark:bg-white/[0.06] px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300">
                                                <span class="iconify w-3.5 h-3.5 text-slate-400" data-icon="lucide:tag"></span>
                                                <span>{{ str_replace('_', ' ', $question->type) }}</span>
                                            </span>

                                            <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-50 dark:bg-amber-950/50 px-2.5 py-1 text-xs font-medium text-amber-700 dark:text-amber-300">
                                                <span class="iconify w-3.5 h-3.5 text-amber-500" data-icon="lucide:award"></span>
                                                <span>{{ $question->points }} pts</span>
                                            </span>

                                            <span class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 dark:bg-blue-950/50 px-2.5 py-1 text-xs font-medium text-blue-700 dark:text-blue-300">
                                                <span class="iconify w-3.5 h-3.5 text-blue-500" data-icon="lucide:align-left"></span>
                                                <span>{{ $question->options->count() }} options</span>
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200/70 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.02] p-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 sm:focus-within:opacity-100 transition-opacity">
                                        <a
                                            href="{{ role_route('role.quizzes.questions.edit', ['quiz' => $quiz, 'question' => $question]) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-white/10 hover:text-slate-900 dark:hover:text-white transition-colors"
                                            title="Edit Question"
                                        >
                                            <span class="iconify w-4 h-4" data-icon="lucide:pencil"></span>
                                        </a>

                                        <button
                                            type="button"
                                            @click="openDelete(
                                                {{ \Illuminate\Support\Js::from(role_route('role.quizzes.questions.destroy', ['quiz' => $quiz, 'question' => $question])) }},
                                                {{ \Illuminate\Support\Js::from(\Illuminate\Support\Str::limit($question->question_text, 70)) }}
                                            )"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 dark:text-slate-400 hover:bg-red-50 dark:hover:bg-red-500/15 hover:text-red-600 dark:hover:text-red-400 transition-colors"
                                            title="Delete Question"
                                        >
                                            <span class="iconify w-4 h-4" data-icon="lucide:trash-2"></span>
                                        </button>
                                    </div>
                                </div>

                                {{-- Options Preview --}}
                                @if($question->options->count() > 0)
                                    <div class="mt-3.5 flex flex-wrap gap-1.5">
                                        @foreach($question->options as $option)
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $option->is_correct
                                                    ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-300 dark:ring-emerald-500/30'
                                                    : 'bg-slate-50 text-slate-600 ring-slate-200/80 dark:bg-white/[0.03] dark:text-slate-400 dark:ring-white/10' }}"
                                            >
                                                @if($option->is_correct)
                                                    <span class="iconify w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400 shrink-0" data-icon="lucide:check-circle-2"></span>
                                                @else
                                                    <span class="iconify w-3.5 h-3.5 text-slate-400 dark:text-slate-500 shrink-0" data-icon="lucide:circle"></span>
                                                @endif
                                                <span>{{ $option->option_text }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 dark:bg-white/10 text-slate-400 dark:text-slate-500">
                    <span class="iconify w-8 h-8" data-icon="lucide:help-circle"></span>
                </div>
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">No questions yet</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Add your first question to start building this quiz.
                </p>
                <a
                    href="{{ role_route('role.quizzes.questions.create', ['quiz' => $quiz]) }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-slate-900 dark:bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 dark:hover:bg-brand-700 transition-colors"
                >
                    <span class="iconify w-4 h-4" data-icon="lucide:plus"></span>
                    <span>Add Question</span>
                </a>
            </div>
        @endif
    </div>

    {{-- Publish Banner --}}
    @if($quiz->status === 'draft' && $quiz->questions->count() > 0)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-emerald-200/80 dark:border-emerald-800/60 bg-gradient-to-r from-emerald-50 to-emerald-50/50 dark:from-emerald-950/50 dark:to-emerald-950/20 p-5 shadow-xs">
            <div class="flex items-center gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400">
                    <span class="iconify w-5 h-5" data-icon="lucide:rocket"></span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-200">Ready to publish?</p>
                    <p class="text-sm text-emerald-800/80 dark:text-emerald-300/80">
                        This quiz has <strong class="font-semibold text-emerald-950 dark:text-emerald-100">{{ $quiz->questions->count() }}</strong> questions and is ready to go live.
                    </p>
                </div>
            </div>

            <form action="{{ role_route('role.quizzes.publish', ['quiz' => $quiz]) }}" method="POST" class="shrink-0">
                @csrf
                <button
                    type="submit"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-700 transition-colors"
                >
                    <span class="iconify w-4 h-4" data-icon="lucide:globe"></span>
                    <span>Publish Quiz</span>
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
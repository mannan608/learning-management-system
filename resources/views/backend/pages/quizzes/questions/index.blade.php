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
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs" @click="closeDelete()"></div>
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
                class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-2xl"
            >
                <div class="flex items-start gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 ring-1 ring-inset ring-rose-200/80 dark:ring-rose-800/60">
                        <iconify-icon icon="lucide:triangle-alert" class="text-xl"></iconify-icon>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 id="delete-question-title" class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">
                            Delete Question?
                        </h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                            This will permanently remove
                            <span class="font-semibold text-slate-900 dark:text-slate-100" x-text="deleteLabel ? '“' + deleteLabel + '”' : 'this question'"></span>
                            and all of its answer options.
                        </p>
                    </div>
                </div>

                <form :action="deleteUrl" method="POST" class="mt-6 flex items-center justify-end gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button
                        type="button"
                        @click="closeDelete()"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 transition-colors cursor-pointer"
                    >
                        <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                        <span>Delete Question</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Top Navigation & Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div class="space-y-1.5">
            <a
                href="{{ role_route('role.quizzes.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors group"
            >
                <iconify-icon icon="lucide:arrow-left" class="text-sm transition-transform duration-150 group-hover:-translate-x-0.5"></iconify-icon>
                <span>Back to Quizzes</span>
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    {{ $quiz->title }}
                </h1>
                @php
                    $statusStyles = match($quiz->status) {
                        'published' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-300 dark:ring-emerald-500/30',
                        'archived' => 'bg-slate-100 text-slate-600 ring-slate-500/20 dark:bg-slate-800 dark:text-slate-400 dark:ring-slate-600/40',
                        default => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-950/50 dark:text-amber-300 dark:ring-amber-500/30',
                    };
                @endphp
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusStyles }}">
                    <iconify-icon
                        icon="{{ $quiz->status === 'published' ? 'lucide:circle-check' : ($quiz->status === 'archived' ? 'lucide:folder-archive' : 'lucide:file-clock') }}"
                        class="text-xs"
                    ></iconify-icon>
                    <span>{{ ucfirst($quiz->status ?? 'draft') }}</span>
                </span>
            </div>
        </div>

        <a
            href="{{ role_route('role.quizzes.questions.create', ['quiz' => $quiz]) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-brand-500 to-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs ring-1 ring-inset ring-white/20 hover:from-brand-600 hover:to-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-slate-950 transition-all"
        >
            <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
            <span>Add Question</span>
        </a>
    </div>

    {{-- Summary Strip --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
        <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 px-4 py-3.5 shadow-2xs">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-950/50 text-violet-600 dark:text-violet-400">
                <iconify-icon icon="lucide:file-question" class="text-lg"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Questions</p>
                <p class="text-base font-semibold text-slate-900 dark:text-white tabular-nums">{{ $quiz->questions->count() }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 px-4 py-3.5 shadow-2xs">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400">
                <iconify-icon icon="lucide:sparkles" class="text-lg"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Points</p>
                <p class="text-base font-semibold text-slate-900 dark:text-white tabular-nums">{{ $quiz->totalPoints() }} pts</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 px-4 py-3.5 shadow-2xs">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 dark:bg-sky-950/50 text-sky-600 dark:text-sky-400">
                <iconify-icon icon="lucide:list-checks" class="text-lg"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Options</p>
                <p class="text-base font-semibold text-slate-900 dark:text-white tabular-nums">{{ $quiz->questions->sum(fn($q) => $q->options->count()) }}</p>
            </div>
        </div>
    </div>

    {{-- Main Card --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 shadow-xs">
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-slate-200/80 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.02]">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200/80 dark:border-white/10 bg-white dark:bg-white/[0.04] text-slate-700 dark:text-slate-200">
                    <iconify-icon icon="lucide:list-ordered" class="text-sm"></iconify-icon>
                </span>
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Question Bank</h2>
            </div>

            <span class="text-xs text-slate-500 dark:text-slate-400">
                Correct answers are highlighted in green
            </span>
        </div>

        {{-- Questions List --}}
        @if($quiz->questions->count() > 0)
            <div id="questions-list" class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                @foreach($quiz->questions as $index => $question)
                    <div
                        class="question-item group relative px-6 py-5 hover:bg-slate-50/80 dark:hover:bg-white/[0.02] transition-colors"
                        data-id="{{ $question->id }}"
                    >
                        <div class="flex items-start gap-4">
                            {{-- Question Number --}}
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-100/80 dark:bg-white/[0.06] text-xs font-semibold text-slate-700 dark:text-slate-200 tabular-nums">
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
                                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200/70 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300 capitalize">
                                                <iconify-icon icon="lucide:tag" class="text-xs text-slate-400 dark:text-slate-500"></iconify-icon>
                                                <span>{{ str_replace('_', ' ', $question->type) }}</span>
                                            </span>

                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/50 px-2.5 py-1 text-xs font-medium text-amber-700 dark:text-amber-300 ring-1 ring-inset ring-amber-600/15 dark:ring-amber-500/25 tabular-nums">
                                                <iconify-icon icon="lucide:award" class="text-xs text-amber-500"></iconify-icon>
                                                <span>{{ $question->points }} pts</span>
                                            </span>

                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-sky-50 dark:bg-sky-950/50 px-2.5 py-1 text-xs font-medium text-sky-700 dark:text-sky-300 ring-1 ring-inset ring-sky-600/15 dark:ring-sky-500/25 tabular-nums">
                                                <iconify-icon icon="lucide:align-left" class="text-xs text-sky-500"></iconify-icon>
                                                <span>{{ $question->options->count() }} options</span>
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.02] p-1 opacity-100 sm:opacity-80 sm:group-hover:opacity-100 sm:focus-within:opacity-100 transition-opacity">
                                        <a
                                            href="{{ role_route('role.quizzes.questions.edit', ['quiz' => $quiz, 'question' => $question]) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/15 hover:scale-105 active:scale-95 transition-all"
                                            title="Edit Question"
                                        >
                                            <iconify-icon icon="lucide:square-pen" class="text-base"></iconify-icon>
                                        </a>

                                        <button
                                            type="button"
                                            @click="openDelete(
                                                {{ \Illuminate\Support\Js::from(role_route('role.quizzes.questions.destroy', ['quiz' => $quiz, 'question' => $question])) }},
                                                {{ \Illuminate\Support\Js::from(\Illuminate\Support\Str::limit($question->question_text, 70)) }}
                                            )"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/15 hover:scale-105 active:scale-95 transition-all cursor-pointer"
                                            title="Delete Question"
                                        >
                                            <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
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
                                                    <iconify-icon icon="lucide:circle-check" class="text-sm text-emerald-600 dark:text-emerald-400 shrink-0"></iconify-icon>
                                                @else
                                                    <iconify-icon icon="lucide:circle" class="text-sm text-slate-400 dark:text-slate-500 shrink-0"></iconify-icon>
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
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl border border-slate-200/80 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] text-slate-400 dark:text-slate-500 ring-4 ring-slate-100/70 dark:ring-white/[0.03]">
                    <iconify-icon icon="lucide:help-circle" class="text-3xl"></iconify-icon>
                </div>
                <h3 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">No questions yet</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Add your first question to start building this quiz.
                </p>
                <a
                    href="{{ role_route('role.quizzes.questions.create', ['quiz' => $quiz]) }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-b from-brand-500 to-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs ring-1 ring-inset ring-white/20 hover:from-brand-600 hover:to-brand-700 transition-all"
                >
                    <iconify-icon icon="lucide:plus" class="text-base"></iconify-icon>
                    <span>Add Question</span>
                </a>
            </div>
        @endif
    </div>

    {{-- Publish Banner --}}
    @if($quiz->status === 'draft' && $quiz->questions->count() > 0)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-emerald-200/90 dark:border-emerald-800/60 bg-gradient-to-r from-emerald-50/90 via-emerald-50/60 to-teal-50/50 dark:from-emerald-950/60 dark:via-emerald-950/35 dark:to-teal-950/25 p-5 shadow-xs">
            <div class="flex items-center gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 dark:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/15 dark:ring-emerald-400/20">
                    <iconify-icon icon="lucide:rocket" class="text-xl"></iconify-icon>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-200">Ready to publish?</p>
                    <p class="text-sm text-emerald-800/85 dark:text-emerald-300/85">
                        This quiz has <strong class="font-semibold text-emerald-950 dark:text-emerald-100 tabular-nums">{{ $quiz->questions->count() }}</strong> questions ({{ $quiz->totalPoints() }} pts) and is ready to go live.
                    </p>
                </div>
            </div>

            <form action="{{ role_route('role.quizzes.publish', ['quiz' => $quiz]) }}" method="POST" class="shrink-0">
                @csrf
                <button
                    type="submit"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-slate-950 transition-colors cursor-pointer"
                >
                    <iconify-icon icon="lucide:send" class="text-base"></iconify-icon>
                    <span>Publish Quiz</span>
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
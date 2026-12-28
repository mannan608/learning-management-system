@php
    use Illuminate\Support\Str;

    $collection =
        $items instanceof \Illuminate\Pagination\AbstractPaginator ? $items->getCollection() : collect($items);

    $tableRowData = $collection
        ->map(function ($quiz) {
            return [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'slug' => $quiz->slug,
                'creator_name' => $quiz->creator?->name ?? 'Unknown',
                'questions_count' => $quiz->questions_count ?? 0,
                'attempts_count' => $quiz->attempts_count ?? 0,
                'status' => $quiz->status,
                'created_at' => $quiz->created_at?->format('M d, Y') ?? '-',
            ];
        })
        ->values();

    $role = request()->route('role');
@endphp

<div x-data="{
    rows: {{ \Illuminate\Support\Js::from($tableRowData) }},
    quizBaseUrl: {{ \Illuminate\Support\Js::from(url('/' . $role . '/quizzes')) }},
    showDeleteModal: false,
    rowToDelete: null,

    openDeleteModal(row) {
        this.rowToDelete = row;
        this.showDeleteModal = true;
    },

    closeDeleteModal() {
        this.showDeleteModal = false;
        this.rowToDelete = null;
    },

    confirmDelete() {
        if (!this.rowToDelete) return;
        this.$refs.deleteForm.submit();
    },
}" @keydown.escape.window="closeDeleteModal()" class="space-y-4">
    {{-- Hidden Delete Form --}}
    <form x-ref="deleteForm" :action="rowToDelete ? (quizBaseUrl + '/' + rowToDelete.id) : '#'" method="POST"
        class="hidden">
        @csrf
        @method('DELETE')
    </form>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" x-cloak x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 z-[99999]" role="dialog" aria-modal="true"
        aria-labelledby="delete-quiz-modal-title">
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs" @click="closeDeleteModal()"></div>

        <div class="relative flex min-h-full items-center justify-center p-4">
            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95" @click.stop
                class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 ring-1 ring-inset ring-rose-200/80 dark:ring-rose-800/60">
                            <iconify-icon icon="lucide:triangle-alert" class="text-xl"></iconify-icon>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 id="delete-quiz-modal-title"
                                class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">
                                Delete Quiz?
                            </h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                This action cannot be undone. This will permanently delete
                                <span class="font-semibold text-slate-900 dark:text-slate-100"
                                    x-text="rowToDelete ? '“' + rowToDelete.title + '”' : ''"></span>
                                and all associated questions and attempts.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-2.5">
                        <button type="button" @click="closeDeleteModal()"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="button" @click="confirmDelete()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 transition-colors cursor-pointer">
                            <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                            <span>Delete Quiz</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Card --}}
    <div
        class="overflow-hidden rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-slate-900 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.03]">
                        <th
                            class="px-6 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Quiz
                        </th>
                        <th
                            class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Questions
                        </th>
                        <th
                            class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Attempts
                        </th>
                        <th
                            class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Status
                        </th>
                        <th
                            class="px-4 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Created
                        </th>
                        <th
                            class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                    {{-- Empty State --}}
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto max-w-sm">
                                    <div
                                        class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-200/80 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] text-slate-500 dark:text-slate-400 ring-4 ring-slate-100/70 dark:ring-white/[0.03]">
                                        <iconify-icon icon="lucide:clipboard-list" class="text-2xl"></iconify-icon>
                                    </div>

                                    <h3 class="text-sm font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                                        No quizzes yet
                                    </h3>

                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Create your first quiz to start building assessments and tracking student
                                        attempts.
                                    </p>

                                    <div class="mt-5 flex items-center justify-center">
                                        <a href="{{ role_route('role.quizzes.create') }}"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-brand-700 transition-colors">
                                            <iconify-icon icon="lucide:plus" class="text-sm"></iconify-icon>
                                            <span>Create Quiz</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </template>

                    {{-- Rows --}}
                    <template x-for="row in rows" :key="row.id">
                        <tr class="group transition-colors hover:bg-slate-50/80 dark:hover:bg-white/[0.03]">
                            {{-- Quiz --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100"
                                            x-text="row.title"></p>
                                        <p
                                            class="mt-0.5 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">

                                            <span class="truncate" x-text="row.creator_name"></span>
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Questions --}}
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200/70 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300 tabular-nums">
                                    <iconify-icon icon="lucide:help-circle"
                                        class="text-xs text-slate-400 dark:text-slate-500"></iconify-icon>
                                    <span x-text="row.questions_count"></span>
                                </span>
                            </td>

                            {{-- Attempts --}}
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200/70 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300 tabular-nums">
                                    <iconify-icon icon="lucide:users"
                                        class="text-xs text-slate-400 dark:text-slate-500"></iconify-icon>
                                    <span x-text="row.attempts_count"></span>
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
                                    :class="{
                                        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-950/50 dark:text-amber-300 dark:ring-amber-500/30': row
                                            .status === 'draft',
                                        'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-300 dark:ring-emerald-500/30': row
                                            .status === 'published',
                                        'bg-slate-100 text-slate-600 ring-slate-500/20 dark:bg-slate-800 dark:text-slate-400 dark:ring-slate-600/40': row
                                            .status === 'archived'
                                    }">
                                    <iconify-icon
                                        :icon="row.status === 'published' ? 'lucide:circle-check' : (row
                                            .status === 'draft' ? 'lucide:file-clock' : 'lucide:archive')"
                                        class="text-xs"></iconify-icon>
                                    <span
                                        x-text="row.status ? row.status.charAt(0).toUpperCase() + row.status.slice(1) : ''"></span>
                                </span>
                            </td>

                            {{-- Created --}}
                            <td
                                class="px-4 py-4 text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 tabular-nums">
                                    <iconify-icon icon="lucide:calendar"
                                        class="text-xs text-slate-400 dark:text-slate-500"></iconify-icon>
                                    <span x-text="row.created_at"></span>
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div
                                    class="inline-flex items-center justify-end gap-1 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.02] p-1">
                                    {{-- Publish (Draft Only) --}}
                                    <template x-if="row.status === 'draft'">
                                        <form :action="quizBaseUrl + '/' + row.id + '/publish'" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit" title="Publish Quiz"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-500/15 hover:scale-105 active:scale-95 transition-all cursor-pointer">
                                                <iconify-icon icon="lucide:send" class="text-base"></iconify-icon>
                                            </button>
                                        </form>
                                    </template>

                                    {{-- Archive (Published Only) --}}
                                    <template x-if="row.status === 'published'">
                                        <form :action="quizBaseUrl + '/' + row.id + '/archive'" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit" title="Archive Quiz"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-200/70 dark:hover:bg-white/10 hover:scale-105 active:scale-95 transition-all cursor-pointer">
                                                <iconify-icon icon="lucide:folder-archive"
                                                    class="text-base"></iconify-icon>
                                            </button>
                                        </form>
                                    </template>

                                    {{-- Questions --}}
                                    <a :href="quizBaseUrl + '/' + row.id + '/questions'" title="Manage Questions"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-violet-600 dark:text-violet-400 hover:bg-violet-50 dark:hover:bg-violet-500/15 hover:scale-105 active:scale-95 transition-all">
                                        <iconify-icon icon="lucide:file-question" class="text-base"></iconify-icon>
                                    </a>

                                    {{-- Edit --}}
                                    <a :href="quizBaseUrl + '/' + row.id + '/edit'" title="Edit Quiz"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/15 hover:scale-105 active:scale-95 transition-all">
                                        <iconify-icon icon="lucide:square-pen" class="text-base"></iconify-icon>
                                    </a>

                                    {{-- Delete --}}
                                    <button type="button" @click="openDeleteModal(row)" title="Delete Quiz"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/15 hover:scale-105 active:scale-95 transition-all cursor-pointer">
                                        <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($items instanceof \Illuminate\Pagination\AbstractPaginator && $items->hasPages())
            <div
                class="border-t border-slate-200/80 dark:border-white/10 bg-slate-50/50 dark:bg-white/[0.02] px-5 py-3.5">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>

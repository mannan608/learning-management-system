@php
    use Illuminate\Support\Str;

    $collection = $items instanceof \Illuminate\Pagination\AbstractPaginator
        ? $items->getCollection()
        : collect($items);

    $tableRowData = $collection
        ->map(function ($quiz) {
            return [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'slug' => $quiz->slug,
                'creator_name' => $quiz->creator?->name ?? 'Unknown',
                'questions_count' => $quiz->questions_count ?? 0,               
                'status' => $quiz->status,
                'created_at' => $quiz->created_at?->format('M d, Y') ?? '-',
            ];
        })
        ->values();

    $role = request()->route('role');
@endphp

<div
    x-data="{
        tableRowData: {{ \Illuminate\Support\Js::from($tableRowData) }},
        quizBaseUrl: {{ \Illuminate\Support\Js::from(url('/' . $role . '/quizzes')) }},
        search: '',
        statusFilter: 'all',
        showDeleteModal: false,
        rowToDelete: null,

        get filteredRows() {
            return this.tableRowData.filter((row) => {
                const matchesStatus = this.statusFilter === 'all' || row.status === this.statusFilter;
                const q = this.search.trim().toLowerCase();
                const matchesQuery = !q
                    || (row.title && row.title.toLowerCase().includes(q))
                    || (row.creator_name && row.creator_name.toLowerCase().includes(q));
                return matchesStatus && matchesQuery;
            });
        },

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
    }"
    @keydown.escape.window="closeDeleteModal()"
    class="space-y-4"
>
    {{-- Hidden Delete Form --}}
    <form
        x-ref="deleteForm"
        :action="rowToDelete ? (quizBaseUrl + '/' + rowToDelete.id) : '#'"
        method="POST"
        class="hidden"
    >
        @csrf
        @method('DELETE')
    </form>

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
        aria-labelledby="delete-quiz-modal-title"
    >
        <div
            class="absolute inset-0 bg-gray-950/60 backdrop-blur-xs"
            @click="closeDeleteModal()"
        ></div>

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
                class="w-full max-w-md rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-2xl overflow-hidden"
            >
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 ring-1 ring-inset ring-red-200/70 dark:ring-red-800/60">
                            <span class="iconify w-5 h-5" data-icon="lucide:alert-triangle"></span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 id="delete-quiz-modal-title" class="text-base font-semibold text-gray-900 dark:text-white">
                                Delete Quiz?
                            </h2>
                            <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                This action cannot be undone. This will permanently delete
                                <span
                                    class="font-medium text-gray-900 dark:text-gray-100"
                                    x-text="rowToDelete ? '“' + rowToDelete.title + '”' : ''"
                                ></span>
                                and its associated data.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-2.5">
                        <button
                            type="button"
                            @click="closeDeleteModal()"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            type="button"
                            @click="confirmDelete()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition-colors"
                        >
                            <span class="iconify w-4 h-4" data-icon="lucide:trash-2"></span>
                            <span>Delete Quiz</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200/90 dark:border-white/10 bg-white dark:bg-gray-900 shadow-xs">
        {{-- Toolbar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-3.5 border-b border-gray-200/80 dark:border-white/10 bg-gray-50/50 dark:bg-white/[0.02]">
            <div class="relative w-full sm:max-w-xs">
                <span class="iconify w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" data-icon="lucide:search"></span>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Search quiz or creator..."
                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-950 pl-9 pr-8 py-1.5 text-sm text-gray-900 dark:text-gray-100 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors"
                />
                <button
                    type="button"
                    x-show="search.length > 0"
                    @click="search = ''"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                    aria-label="Clear search"
                >
                    <span class="iconify w-3.5 h-3.5" data-icon="lucide:x"></span>
                </button>
            </div>

            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                <template x-for="tab in [
                    { key: 'all', label: 'All' },
                    { key: 'published', label: 'Published' },
                    { key: 'draft', label: 'Draft' },
                    { key: 'archived', label: 'Archived' }
                ]" :key="tab.key">
                    <button
                        type="button"
                        @click="statusFilter = tab.key"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition-colors"
                        :class="statusFilter === tab.key
                            ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900 shadow-2xs'
                            : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/70 dark:hover:bg-white/10'"
                        x-text="tab.label"
                    ></button>
                </template>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200/80 dark:border-white/10 bg-gray-50/70 dark:bg-white/[0.03]">
                        <th class="px-6 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Quiz</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Questions</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Attempts</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Created</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-white/[0.06]">
                    {{-- Empty State --}}
                    <template x-if="filteredRows.length === 0">
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500">
                                    <span class="iconify w-6 h-6" data-icon="lucide:clipboard-list"></span>
                                </div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    <span x-text="tableRowData.length === 0 ? 'No quizzes yet' : 'No matching quizzes'"></span>
                                </p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    <span x-text="tableRowData.length === 0 ? 'Create your first quiz to start building assessments.' : 'Try adjusting your search query or status filter.'"></span>
                                </p>
                            </td>
                        </tr>
                    </template>

                    {{-- Rows --}}
                    <template x-for="row in filteredRows" :key="row.id">
                        <tr class="group hover:bg-gray-50/90 dark:hover:bg-white/[0.03] transition-colors">
                            {{-- Quiz --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-xs font-bold tracking-wide text-white shadow-xs"
                                        x-text="row.title ? row.title.substring(0, 2).toUpperCase() : 'QZ'"
                                    ></div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100" x-text="row.title"></p>
                                        <p class="mt-0.5 flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                            <span class="iconify w-3.5 h-3.5 text-gray-400" data-icon="lucide:user"></span>
                                            <span x-text="row.creator_name"></span>
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Questions --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-gray-100/80 dark:bg-white/[0.06] px-2.5 py-1 text-xs font-medium text-gray-700 dark:text-gray-300">
                                    <span class="iconify w-3.5 h-3.5 text-gray-400 dark:text-gray-500" data-icon="lucide:help-circle"></span>
                                    <span x-text="row.questions_count"></span>
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
                                    :class="{
                                        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-950/50 dark:text-amber-300 dark:ring-amber-500/30': row.status === 'draft',
                                        'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-300 dark:ring-emerald-500/30': row.status === 'published',
                                        'bg-gray-100 text-gray-600 ring-gray-500/20 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-600/40': row.status === 'archived'
                                    }"
                                >
                                    <span
                                        class="iconify w-3.5 h-3.5"
                                        :data-icon="row.status === 'published' ? 'lucide:check-circle-2' : (row.status === 'draft' ? 'lucide:file-clock' : 'lucide:archive')"
                                    ></span>
                                    <span x-text="row.status ? row.status.charAt(0).toUpperCase() + row.status.slice(1) : ''"></span>
                                </span>
                            </td>

                            {{-- Created --}}
                            <td class="px-4 py-4 text-xs font-medium text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="iconify w-3.5 h-3.5 text-gray-400" data-icon="lucide:calendar"></span>
                                    <span x-text="row.created_at"></span>
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1 rounded-xl border border-gray-200/70 dark:border-white/10 bg-gray-50/70 dark:bg-white/[0.02] p-1">
                                    {{-- Publish (Draft Only) --}}
                                    <template x-if="row.status === 'draft'">
                                        <form :action="quizBaseUrl + '/' + row.id + '/publish'" method="POST" class="inline">
                                            @csrf
                                            <button
                                                type="submit"
                                                title="Publish Quiz"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-500/15 transition-colors"
                                            >
                                                Publish
                                                <span class="iconify w-4 h-4" data-icon="lucide:globe"></span>
                                            </button>
                                        </form>
                                    </template>

                                   {{-- Questions --}}
                                    <a
                                        :href="quizBaseUrl + '/' + row.id + '/questions'"
                                        title="Manage Questions"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-500/15 transition-colors"
                                    >
                                        <span class="iconify w-4 h-4" data-icon="lucide:list-checks"></span>
                                        Set Questions
                                    </a>

                                    {{-- Edit --}}
                                    <a
                                        :href="quizBaseUrl + '/' + row.id + '/edit'"
                                        title="Edit Quiz"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/15 transition-colors"
                                    >
                                        <span class="iconify w-4 h-4" data-icon="lucide:pencil"></span>
                                    </a>

                                   

                                    {{-- Delete --}}
                                    <button
                                        type="button"
                                        @click="openDeleteModal(row)"
                                        title="Delete Quiz"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/15 transition-colors"
                                    >
                                        <span class="iconify w-4 h-4" data-icon="lucide:trash-2"></span>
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
            <div class="px-5 py-3.5 border-t border-gray-200/80 dark:border-white/10 bg-gray-50/40 dark:bg-white/[0.02]">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
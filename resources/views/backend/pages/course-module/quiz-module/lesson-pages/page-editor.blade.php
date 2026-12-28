@extends('backend.layouts.app')

@section('content')
<div x-data="lessonPageBuilder({
        initialContent: @js(old('content', $page?->content ?? '')),
        initialStatus: @js(old('status', $page?->status ?? 'draft'))
     })"
     class="mx-auto max-w-7xl space-y-6 pb-12">

@if (session('success'))
    <div x-data="{ show: true, timer: null }"
         x-init="timer = setTimeout(() => show = false, 3500)"
         @mouseenter="clearTimeout(timer)"
         @mouseleave="timer = setTimeout(() => show = false, 1500)"
         x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1">
        <x-ui.alert variant="success" title="" :message="session('success')" />
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true, timer: null }"
         x-init="timer = setTimeout(() => show = false, 4000)"
         @mouseenter="clearTimeout(timer)"
         @mouseleave="timer = setTimeout(() => show = false, 1500)"
         x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1">
        <x-ui.alert variant="error" title="" :message="session('error')" />
    </div>
@endif

    {{-- Top Navigation & Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="space-y-2">
            {{-- Breadcrumb / Back --}}
            <div class="flex items-center gap-2 text-xs font-medium text-neutral-500">
                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-neutral-600 transition hover:bg-neutral-100 hover:text-neutral-900">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    Back
                </a>
                <span class="text-neutral-300">/</span>
                <span class="truncate max-w-[180px]" title="{{ $module->title }}">{{ $module->title }}</span>
                <span class="text-neutral-300">/</span>
                <span class="font-semibold text-neutral-800 truncate max-w-[200px]" title="{{ $lesson->title }}">{{ $lesson->title }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-neutral-900 sm:text-3xl">
                    Quiz Lesson Builder
                </h1>

                {{-- Dynamic Status Badge --}}
                <span :class="status === 'published'
                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
                        : 'bg-amber-50 text-amber-700 ring-amber-600/20'"
                      class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset transition-colors">
                    <span :class="status === 'published' ? 'bg-emerald-500' : 'bg-amber-500'"
                          class="h-1.5 w-1.5 rounded-full"></span>
                    <span x-text="status === 'published' ? 'Published' : 'Draft'"></span>
                </span>
            </div>
        </div>

        {{-- Top Quick Actions --}}
        <div class="flex items-center gap-2">
            <button type="button"
                    @click="copyCode()"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-neutral-200 bg-white px-3.5 py-2 text-xs font-semibold text-neutral-700 shadow-sm transition hover:bg-neutral-50 hover:text-neutral-900">
                <iconify-icon :icon="copied ? 'lucide:check' : 'lucide:copy'"
                              :class="copied ? 'text-emerald-600' : 'text-neutral-500'"
                              class="text-sm"></iconify-icon>
                <span x-text="copied ? 'Copied!' : 'Copy HTML'"></span>
            </button>

            <button type="submit"
                    form="lesson-page-form"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                <iconify-icon icon="lucide:save" class="text-sm"></iconify-icon>
                Save Changes
            </button>
        </div>
    </div>

    {{-- Main Editor Form Card --}}
    <form id="lesson-page-form"
          method="POST"
          action="{{ role_route('role.courses.lessons.page.update', ['course' => $course, 'module' => $module, 'lesson' => $lesson]) }}"
          class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm">
        @csrf
        @method('PUT')

        {{-- Card Header & Controls --}}
        <div class="flex flex-col gap-4 border-b border-neutral-200 bg-neutral-50/70 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-600/10 text-brand-600 ring-1 ring-brand-600/20">
                    <iconify-icon icon="lucide:code-2" class="text-xl"></iconify-icon>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-neutral-900">
                        Custom HTML Lesson Page
                    </h2>
                    <p class="text-xs text-neutral-500">
                        Design the lesson layout using HTML and Tailwind CSS utility classes.
                    </p>
                </div>
            </div>

            {{-- View Mode Switcher & Status Dropdown --}}
            <div class="flex flex-wrap items-center gap-3">
                {{-- Mode Tabs --}}
                <div class="inline-flex rounded-xl bg-neutral-200/70 p-1">
                    <button type="button"
                            @click="viewMode = 'code'"
                            :class="viewMode === 'code' ? 'bg-white text-neutral-900 shadow-sm' : 'text-neutral-600 hover:text-neutral-900'"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                        <iconify-icon icon="lucide:terminal" class="text-sm"></iconify-icon>
                        Code
                    </button>
                    <button type="button"
                            @click="viewMode = 'split'"
                            :class="viewMode === 'split' ? 'bg-white text-neutral-900 shadow-sm' : 'text-neutral-600 hover:text-neutral-900'"
                            class="hidden items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition md:inline-flex">
                        <iconify-icon icon="lucide:columns-2" class="text-sm"></iconify-icon>
                        Split
                    </button>
                    <button type="button"
                            @click="viewMode = 'preview'"
                            :class="viewMode === 'preview' ? 'bg-white text-neutral-900 shadow-sm' : 'text-neutral-600 hover:text-neutral-900'"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                        <iconify-icon icon="lucide:eye" class="text-sm"></iconify-icon>
                        Preview
                    </button>
                </div>

                {{-- Status Select --}}
                <div class="relative">
                    <select name="status"
                            x-model="status"
                            class="appearance-none rounded-xl border border-neutral-300 bg-white py-2 pl-3.5 pr-9 text-xs font-semibold text-neutral-800 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                    <iconify-icon icon="lucide:chevron-down"
                                  class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm text-neutral-500"></iconify-icon>
                </div>
            </div>
        </div>

        {{-- Quick Snippet Toolbar --}}
        <div x-show="viewMode !== 'preview'"
             class="flex flex-wrap items-center gap-2 border-b border-neutral-200 bg-white px-5 py-2.5">
            <span class="mr-1 inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-neutral-400">
                <iconify-icon icon="lucide:sparkles" class="text-xs"></iconify-icon>
                Insert
            </span>

            <button type="button"
                    @click="insertSnippet('card')"
                    class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1 text-xs font-medium text-neutral-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                + Section Card
            </button>
            <button type="button"
                    @click="insertSnippet('callout')"
                    class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1 text-xs font-medium text-neutral-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                + Info Callout
            </button>
            <button type="button"
                    @click="insertSnippet('heading')"
                    class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1 text-xs font-medium text-neutral-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                + Heading & Text
            </button>
            <button type="button"
                    @click="insertSnippet('list')"
                    class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1 text-xs font-medium text-neutral-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                + Checklist
            </button>
        </div>

        {{-- Editor & Live Preview Workspace --}}
        <div :class="viewMode === 'split' ? 'grid md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-neutral-200' : 'block'"
             class="min-h-[540px]">

            {{-- Code Editor Pane --}}
            <div x-show="viewMode === 'code' || viewMode === 'split'"
                 class="flex flex-col bg-neutral-950">

                {{-- IDE Window Top Bar --}}
                <div class="flex items-center justify-between border-b border-neutral-800/80 bg-neutral-900/90 px-4 py-2">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500/80"></span>
                        <span class="ml-2 font-mono text-[11px] text-neutral-400">lesson-page.html</span>
                    </div>
                    <span class="font-mono text-[11px] text-neutral-500">HTML / Tailwind</span>
                </div>

                {{-- Textarea --}}
                <textarea x-ref="editor"
                          x-model="content"
                          name="content"
                          rows="22"
                          spellcheck="false"
                          placeholder="<div class='space-y-6'>&#10;    <section class='rounded-2xl border border-neutral-200 bg-white p-6'>&#10;        <h2 class='text-2xl font-bold text-neutral-900'>Important Instructions</h2>&#10;        <p class='mt-2 text-neutral-600'>Write your lesson content here.</p>&#10;    </section>&#10;</div>"
                          class="w-full flex-1 resize-y border-0 bg-neutral-950 p-5 font-mono text-sm leading-6 text-emerald-300 placeholder:text-neutral-600 focus:outline-none focus:ring-0"></textarea>

                {{-- Editor Status Bar --}}
                <div class="flex items-center justify-between border-t border-neutral-800/80 bg-neutral-900/60 px-4 py-2 font-mono text-[11px] text-neutral-400">
                    <div class="flex items-center gap-4">
                        <span x-text="`${lineCount} lines`"></span>
                        <span x-text="`${content.length} chars`"></span>
                    </div>
                    <span class="text-neutral-500">UTF-8</span>
                </div>
            </div>

            {{-- Live Preview Pane --}}
            <div x-show="viewMode === 'preview' || viewMode === 'split'"
                 class="flex flex-col bg-neutral-100/80">
                <div class="flex items-center justify-between border-b border-neutral-200 bg-white px-4 py-2">
                    <div class="flex items-center gap-1.5 text-xs font-semibold text-neutral-600">
                        <iconify-icon icon="lucide:monitor" class="text-sm text-brand-600"></iconify-icon>
                        Live Preview
                    </div>
                    <span class="text-[11px] text-neutral-400">Renders your current draft</span>
                </div>

                <div class="flex-1 overflow-auto p-6">
                    <template x-if="content.trim().length > 0">
                        <div class="mx-auto max-w-none rounded-xl border border-dashed border-neutral-300 bg-white p-6 shadow-sm"
                             x-html="content"></div>
                    </template>
                    <template x-if="content.trim().length === 0">
                        <div class="flex h-full min-h-[300px] flex-col items-center justify-center rounded-xl border border-dashed border-neutral-300 bg-white/60 p-8 text-center">
                            <iconify-icon icon="lucide:layout-template" class="text-4xl text-neutral-300"></iconify-icon>
                            <p class="mt-3 text-sm font-semibold text-neutral-600">No HTML content yet</p>
                            <p class="mt-1 text-xs text-neutral-400">Start typing in the editor or click a snippet button above.</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Validation Error --}}
        @error('content')
            <div class="flex items-center gap-2 border-t border-red-200 bg-red-50 px-5 py-3 text-sm font-medium text-red-700">
                <iconify-icon icon="lucide:alert-circle" class="text-base"></iconify-icon>
                {{ $message }}
            </div>
        @enderror

        {{-- Card Footer --}}
        <div class="flex flex-col gap-3 border-t border-neutral-200 bg-neutral-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2 text-xs text-neutral-500">
                <iconify-icon icon="lucide:info" class="text-sm text-neutral-400"></iconify-icon>
                <span>You can use HTML and Tailwind utility classes. Save your page before previewing live.</span>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ url()->previous() }}"
                   class="rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm font-semibold text-neutral-700 transition hover:bg-neutral-50">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                    <iconify-icon icon="lucide:check-circle-2" class="text-base"></iconify-icon>
                    Save Lesson Page
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Alpine.js Helper --}}
<script>
    function lessonPageBuilder({ initialContent, initialStatus }) {
        return {
            content: initialContent || '',
            status: initialStatus || 'draft',
            viewMode: 'code', // 'code' | 'split' | 'preview'
            copied: false,

            get lineCount() {
                return this.content ? this.content.split('\n').length : 1;
            },

            copyCode() {
                if (!this.content) return;
                navigator.clipboard.writeText(this.content);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },

            insertSnippet(type) {
                const snippets = {
                    card: `<section class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm">\n    <h2 class="text-xl font-bold text-neutral-900">Section Title</h2>\n    <p class="mt-2 text-sm leading-relaxed text-neutral-600">Write your lesson content here.</p>\n</section>\n`,
                    callout: `<div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">\n    <strong class="font-semibold">Note:</strong> Add an important reminder or quiz instruction here.\n</div>\n`,
                    heading: `<div class="space-y-2">\n    <h3 class="text-lg font-bold text-neutral-900">Key Concept</h3>\n    <p class="text-sm text-neutral-600">Explain the concept clearly for students.</p>\n</div>\n`,
                    list: `<ul class="list-disc space-y-2 pl-5 text-sm text-neutral-700">\n    <li>First requirement or step</li>\n    <li>Second requirement or step</li>\n    <li>Third requirement or step</li>\n</ul>\n`
                };

                const textarea = this.$refs.editor;
                const snippet = snippets[type] || '';

                if (textarea) {
                    const start = textarea.selectionStart;
                    const end = textarea.selectionEnd;
                    this.content = this.content.substring(0, start) + snippet + this.content.substring(end);
                    this.$nextTick(() => {
                        textarea.focus();
                        textarea.selectionStart = textarea.selectionEnd = start + snippet.length;
                    });
                } else {
                    this.content += '\n' + snippet;
                }
            }
        }
    }
</script>
@endsection

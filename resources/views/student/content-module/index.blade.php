@extends('student.layouts.app')

@php
    $modules = collect([
        [
            'id' => 1,
            'code' => 'AP',
            'module_label' => 'Module 01',
            'qualification' => 'ICT50220',
            'title' => 'Assessment Planning',
            'header_title' => 'AP - Assessment Planning',
            'policies_label' => 'AP – Policies & Procedures',
            'templates_label' => 'AP – Templates',
            'policies' => [
                [
                    'title' => 'AP5 – Management of Falls Policy and Procedure',
                    'meta' => 'Policy Document',
                    'url' =>
                        'https://liacollege.edu.au/student/course/view/ap5-management-of-falls-policy-and-procedure',
                ],
                [
                    'title' => 'AP4 – Individualised Plans Policy and Procedure',
                    'meta' => 'Policy Document',
                    'url' =>
                        'https://liacollege.edu.au/student/course/view/ap4-individualised-plans-policy-and-procedure',
                ],
            ],
            'templates' => [
                [
                    'title' => 'AP T4 - Falls Risk Assessment Tool',
                    'meta' => 'Downloadable Template',
                    'url' => 'https://liacollege.edu.au/student/rows/5/download',
                ],
            ],
        ],
        [
            'id' => 2,
            'code' => 'DC',
            'module_label' => 'Module 02',
            'qualification' => 'ICT50220',
            'title' => 'Dignity and Choice',
            'header_title' => 'DC - Dignity and Choice',
            'policies_label' => 'DC – Policies & Procedures',
            'templates_label' => 'DC – Templates',
            'policies' => [
                [
                    'title' => 'DC3 – Privacy and Confidentiality Policy and Procedure',
                    'meta' => 'Policy Document',
                    'url' =>
                        'https://liacollege.edu.au/student/course/view/dc3-privacy-and-confidentiality-policy-and-procedure',
                ],
                [
                    'title' => 'DC2 – Choice and Independence Policy and Procedure',
                    'meta' => 'Policy Document',
                    'url' =>
                        'https://liacollege.edu.au/student/course/view/dc2-choice-and-independence-policy-and-procedure',
                ],
            ],
            'templates' => [
                [
                    'title' => 'DC T3 - Self-Care Plan',
                    'meta' => 'Downloadable Template',
                    'url' => 'https://liacollege.edu.au/student/rows/8/download',
                ],
            ],
        ],
    ]);

    $requestedModuleId = request()->query('module_id');
    $visibleModules =
        $requestedModuleId !== null && $requestedModuleId !== ''
            ? $modules->where('id', (int) $requestedModuleId)->values()
            : $modules->values();

    $showModuleTabs = $visibleModules->count() > 1;
@endphp

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        @if ($visibleModules->isEmpty())
            <div
                class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white px-6 py-12 sm:px-10 sm:py-14 text-center shadow-sm">
                {{-- Subtle top accent bar --}}
                <div
                    class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-500/30 via-brand-600 to-brand-500/30">
                </div>

                <div class="mx-auto max-w-md">
                    {{-- Icon badge --}}
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-inset ring-brand-500/15">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0011.15 11.15zM10 8v4m0 3h.01" />
                        </svg>
                    </div>

                    <span
                        class="mt-4 inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-slate-600">
                        Module Filter
                    </span>

                    <h3 class="mt-2.5 text-lg font-semibold tracking-tight text-slate-900">
                        No module found
                    </h3>

                    <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
                        We couldn&rsquo;t find a matching module for your selection. It may have been moved, renamed, or
                        filtered out.
                    </p>

                    <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="{{ url()->current() }}"
                            class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-700 active:scale-[0.99] transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                            </svg>
                            View All Modules
                        </a>

                        @if (request()->has('module_id'))
                            <a href="{{ url()->previous() }}"
                                class="inline-flex w-full sm:w-auto items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                                Go Back
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @else
            {{-- Module Quick-Jump Tabs (only shown when more than 1 module is visible) --}}
            @if ($showModuleTabs)
                <div id="module-tabs" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
                    @foreach ($visibleModules as $module)
                        @php
                            $policyCount = count($module['policies'] ?? []);
                            $templateCount = count($module['templates'] ?? []);
                        @endphp
                        <button type="button" onclick="scrollToModule({{ $module['id'] }})"
                            data-module-id="{{ $module['id'] }}"
                            class="module-tab group w-full text-left p-4 sm:p-5 bg-white border border-slate-200/80 rounded-2xl shadow-sm hover:border-brand-500/60 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus-visible:ring-0 focus-visible:ring-brand-500/40">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                                    <span class="font-bold text-sm tracking-wide">{{ $module['code'] }}</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3
                                        class="font-semibold text-slate-900 group-hover:text-brand-600 transition-colors text-base sm:text-lg truncate">
                                        {{ $module['title'] }}
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $policyCount }} {{ \Illuminate\Support\Str::plural('Policy', $policyCount) }}
                                        &bull;
                                        {{ $templateCount }}
                                        {{ \Illuminate\Support\Str::plural('Template', $templateCount) }}
                                    </p>
                                </div>

                                <div
                                    class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 group-hover:bg-brand-50 group-hover:text-brand-600 flex items-center justify-center shrink-0 transition-colors">
                                    <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Module Sections --}}
            <div class="flex flex-col gap-8">
                @foreach ($visibleModules as $module)
                    @php
                        $policies = $module['policies'] ?? [];
                        $templates = $module['templates'] ?? [];
                        $totalResources = count($policies) + count($templates);
                    @endphp

                    <section id="module-{{ $module['id'] }}" data-module-id="{{ $module['id'] }}"
                        class="module-section scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all duration-300">

                        {{-- Section Header --}}
                        <div class="bg-gradient-to-r from-brand-600 to-brand-500 px-5 py-5 sm:px-7">
                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <span
                                        class="inline-block text-[11px] font-semibold uppercase tracking-wider text-white/80 mb-1">
                                        {{ $module['module_label'] }} &bull; {{ $module['qualification'] }}
                                    </span>
                                    <h2 class="font-bold text-white text-lg sm:text-xl truncate">
                                        {{ $module['header_title'] }}
                                    </h2>
                                </div>
                                <span
                                    class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white backdrop-blur-sm shrink-0">
                                    {{ $totalResources }}
                                    {{ \Illuminate\Support\Str::plural('Resource', $totalResources) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7 space-y-6">
                            {{-- Policies & Procedures Group --}}
                            @if (count($policies) > 0)
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h3
                                            class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                            </svg>
                                            {{ $module['policies_label'] }}
                                        </h3>
                                        <span class="text-xs text-slate-400">
                                            {{ count($policies) }}
                                            {{ \Illuminate\Support\Str::plural('file', count($policies)) }}
                                        </span>
                                    </div>

                                    <div
                                        class="rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden bg-white">
                                        @foreach ($policies as $policy)
                                            <a href="{{ $policy['url'] }}" target="_blank" rel="noopener noreferrer"
                                                class="group flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50/80 transition-colors">
                                                <div class="flex items-center gap-3.5 min-w-0">
                                                    <div
                                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                                        </svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p
                                                            class="text-sm sm:text-base font-medium text-slate-800 group-hover:text-brand-600 transition-colors leading-snug">
                                                            {{ $policy['title'] }}
                                                        </p>
                                                        <p class="text-xs text-slate-400 mt-0.5">
                                                            {{ $policy['meta'] ?? 'Policy Document' }} &bull; Opens in new
                                                            tab
                                                        </p>
                                                    </div>
                                                </div>
                                                <span
                                                    class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 opacity-80 group-hover:opacity-100 shrink-0">
                                                    View
                                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                    </svg>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Templates Group --}}
                            @if (count($templates) > 0)
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h3
                                            class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            {{ $module['templates_label'] }}
                                        </h3>
                                        <span class="text-xs text-slate-400">
                                            {{ count($templates) }}
                                            {{ \Illuminate\Support\Str::plural('file', count($templates)) }}
                                        </span>
                                    </div>

                                    <div
                                        class="rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden bg-slate-50/40">
                                        @foreach ($templates as $template)
                                            <div
                                                class="group flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50 transition-colors">
                                                <div class="flex items-center gap-3.5 min-w-0">
                                                    <div
                                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p
                                                            class="text-sm sm:text-base font-medium text-slate-800 leading-snug">
                                                            {{ $template['title'] }}
                                                        </p>
                                                        <p class="text-xs text-slate-400 mt-0.5">
                                                            {{ $template['meta'] ?? 'Downloadable Template' }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="shrink-0 sm:pl-4">
                                                    <a href="{{ $template['url'] }}" target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-brand-600 active:scale-[0.99] transition-all focus:outline-none focus-visible:ring-0 focus-visible:ring-brand-500 focus-visible:ring-offset-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                        </svg>
                                                        Download
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        function scrollToModule(moduleId) {
            const target = document.getElementById(`module-${moduleId}`);
            if (!target) return;

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            target.scrollIntoView({
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
                block: 'start',
            });

            setActiveModuleTab(moduleId);

            // Brief visual highlight so the user immediately sees which module they jumped to
            target.classList.add('ring-0', 'ring-brand-500/40', 'border-brand-500/50');
            window.clearTimeout(target._highlightTimer);
            target._highlightTimer = window.setTimeout(() => {
                target.classList.remove('ring-0', 'ring-brand-500/40', 'border-brand-500/50');
            }, 1300);
        }

        function setActiveModuleTab(moduleId) {
            document.querySelectorAll('.module-tab').forEach((tab) => {
                const isActive = String(tab.dataset.moduleId) === String(moduleId);
                tab.classList.toggle('border-brand-500', isActive);
                tab.classList.toggle('ring-0', isActive);
                tab.classList.toggle('ring-brand-500/25', isActive);
                tab.classList.toggle('bg-brand-50/30', isActive);
                tab.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('.module-tab');
            const sections = document.querySelectorAll('.module-section');

            if (!tabs.length || !sections.length) return;

            // Keep active tab synced as the student scrolls manually
            const observer = new IntersectionObserver(
                (entries) => {
                    const visible = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    if (visible.length > 0) {
                        const activeId = visible[0].target.dataset.moduleId;
                        setActiveModuleTab(activeId);
                    }
                }, {
                    rootMargin: '-120px 0px -60% 0px',
                    threshold: 0.05,
                }
            );

            sections.forEach((section) => observer.observe(section));
        });
    </script>
@endpush

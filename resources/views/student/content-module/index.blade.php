@extends('student.layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        
        <!-- Category Quick-Jump Tabs -->
        <div id="category-tabs" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
            <button onclick="scrollToCategory(1)" data-category-id="1"
                class="category-tab group w-full text-left p-4 sm:p-5 bg-white border border-slate-200/80 rounded-2xl shadow-sm hover:border-brand-500/60 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-0 focus:ring-brand-500/40">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                        <span class="font-bold text-sm tracking-wide">AP</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 class="font-semibold text-slate-900 group-hover:text-brand-600 transition-colors text-base sm:text-lg truncate">
                            Assessment Planning
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            2 Policies &bull; 1 Template
                        </p>
                    </div>

                    <div class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 group-hover:bg-brand-50 group-hover:text-brand-600 flex items-center justify-center shrink-0 transition-colors">
                        <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </button>

            <button onclick="scrollToCategory(2)" data-category-id="2"
                class="category-tab group w-full text-left p-4 sm:p-5 bg-white border border-slate-200/80 rounded-2xl shadow-sm hover:border-brand-500/60 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-0 focus:ring-brand-500/40">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                        <span class="font-bold text-sm tracking-wide">DC</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 class="font-semibold text-slate-900 group-hover:text-brand-600 transition-colors text-base sm:text-lg truncate">
                            Dignity and Choice
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            2 Policies &bull; 1 Template
                        </p>
                    </div>

                    <div class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 group-hover:bg-brand-50 group-hover:text-brand-600 flex items-center justify-center shrink-0 transition-colors">
                        <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </button>
        </div>

        <!-- Module Sections -->
        <div class="flex flex-col gap-8">
            <!-- Category 1: AP -->
            <section id="category-1" class="category-section scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <!-- Section Header -->
                <div class="bg-gradient-to-r from-brand-600 to-brand-500 px-5 py-5 sm:px-7">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-white/80 mb-1">
                                Module 01 &bull; ICT50220
                            </span>
                            <h2 class="font-bold text-white text-lg sm:text-xl truncate">
                                AP - Assessment Planning
                            </h2>
                        </div>
                        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white backdrop-blur-sm">
                            3 Resources
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-7 space-y-6">
                    <!-- Policies & Procedures Group -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                </svg>
                                AP – Policies &amp; Procedures
                            </h3>
                            <span class="text-xs text-slate-400">2 files</span>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden bg-white">
                            <a href="https://liacollege.edu.au/student/course/view/ap5-management-of-falls-policy-and-procedure"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50/80 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm sm:text-base font-medium text-slate-800 group-hover:text-brand-600 transition-colors leading-snug">
                                            AP5 – Management of Falls Policy and Procedure
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">Policy Document &bull; Opens in new tab</p>
                                    </div>
                                </div>
                                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 opacity-80 group-hover:opacity-100 shrink-0">
                                    View
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </span>
                            </a>

                            <a href="https://liacollege.edu.au/student/course/view/ap4-individualised-plans-policy-and-procedure"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50/80 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm sm:text-base font-medium text-slate-800 group-hover:text-brand-600 transition-colors leading-snug">
                                            AP4 – Individualised Plans Policy and Procedure
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">Policy Document &bull; Opens in new tab</p>
                                    </div>
                                </div>
                                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 opacity-80 group-hover:opacity-100 shrink-0">
                                    View
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Templates Group -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                AP – Templates
                            </h3>
                            <span class="text-xs text-slate-400">1 file</span>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden bg-slate-50/40">
                            <div class="group flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm sm:text-base font-medium text-slate-800 leading-snug">
                                            AP T4 - Falls Risk Assessment Tool
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">Downloadable Template</p>
                                    </div>
                                </div>

                                <div class="shrink-0 sm:pl-4">
                                    <a href="https://liacollege.edu.au/student/rows/5/download" target="_blank"
                                        class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-brand-600 active:scale-[0.99] transition-all focus:outline-none focus:ring-0 focus:ring-brand-500 focus:ring-offset-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Category 2: DC -->
            <section id="category-2" class="category-section scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <!-- Section Header -->
                <div class="bg-gradient-to-r from-brand-600 to-brand-500 px-5 py-5 sm:px-7">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-white/80 mb-1">
                                Module 02 &bull; ICT50220
                            </span>
                            <h2 class="font-bold text-white text-lg sm:text-xl truncate">
                                DC - Dignity and Choice
                            </h2>
                        </div>
                        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white backdrop-blur-sm">
                            3 Resources
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-7 space-y-6">
                    <!-- Policies & Procedures Group -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                </svg>
                                DC – Policies &amp; Procedures
                            </h3>
                            <span class="text-xs text-slate-400">2 files</span>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden bg-white">
                            <a href="https://liacollege.edu.au/student/course/view/dc3-privacy-and-confidentiality-policy-and-procedure"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50/80 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm sm:text-base font-medium text-slate-800 group-hover:text-brand-600 transition-colors leading-snug">
                                            DC3 – Privacy and Confidentiality Policy and Procedure
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">Policy Document &bull; Opens in new tab</p>
                                    </div>
                                </div>
                                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 opacity-80 group-hover:opacity-100 shrink-0">
                                    View
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </span>
                            </a>

                            <a href="https://liacollege.edu.au/student/course/view/dc2-choice-and-independence-policy-and-procedure"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50/80 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm sm:text-base font-medium text-slate-800 group-hover:text-brand-600 transition-colors leading-snug">
                                            DC2 – Choice and Independence Policy and Procedure
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">Policy Document &bull; Opens in new tab</p>
                                    </div>
                                </div>
                                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 opacity-80 group-hover:opacity-100 shrink-0">
                                    View
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Templates Group -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                DC – Templates
                            </h3>
                            <span class="text-xs text-slate-400">1 file</span>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden bg-slate-50/40">
                            <div class="group flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-4 py-3.5 sm:px-5 sm:py-4 hover:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm sm:text-base font-medium text-slate-800 leading-snug">
                                            DC T3 - Self-Care Plan
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">Downloadable Template</p>
                                    </div>
                                </div>

                                <div class="shrink-0 sm:pl-4">
                                    <a href="https://liacollege.edu.au/student/rows/8/download" target="_blank"
                                        class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-brand-600 active:scale-[0.99] transition-all focus:outline-none focus:ring-0 focus:ring-brand-500 focus:ring-offset-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const moduleId = new URLSearchParams(window.location.search).get('module_id');

            if (!moduleId) return;

            document.querySelectorAll('.category-tab, .category-section').forEach((element) => {
                const elementId = element.dataset.categoryId || element.id.replace('category-', '');
                element.classList.toggle('hidden', elementId !== moduleId);
            });
        });

        function scrollToCategory(id) {
        const target = document.getElementById(`category-${id}`);
        if (!target) return;

        // Smooth scroll to the section (respects your existing scroll-mt-24 class)
        target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        // Optional: update active ring on the clicked tab
        document.querySelectorAll('.category-tab').forEach(tab => {
            const isActive = tab.dataset.categoryId === String(id);
            tab.classList.toggle('border-brand-500', isActive);
            tab.classList.toggle('ring-0', isActive);
            tab.classList.toggle('ring-brand-500/30', isActive);
        });

        // Optional: brief highlight pulse on the target section
        target.classList.add('ring-0', 'ring-brand-500/40');
        setTimeout(() => {
            target.classList.remove('ring-0', 'ring-brand-500/40');
        }, 1200);
    }
    </script>
@endpush

@extends('student.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm mb-6">
        <a href="#" class="inline-flex items-center gap-1.5 text-slate-500 hover:text-[#182F5A] transition-colors">
            <iconify-icon icon="lucide:home" class="text-[15px] text-slate-400"></iconify-icon>
            <span>My Enrolments</span>
        </a>

        <iconify-icon icon="lucide:chevron-right" class="text-sm text-slate-300"></iconify-icon>

        <a href="#" class="text-slate-500 hover:text-[#182F5A] transition-colors truncate max-w-[200px] sm:max-w-xs">
            Diploma of Information Technology-ICT50220
        </a>

        <iconify-icon icon="lucide:chevron-right" class="text-sm text-slate-300"></iconify-icon>

        <span class="text-[#182F5A] font-semibold truncate">
            basic-first-aid-part-1
        </span>
    </nav>

    <!-- Main Card -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-[0_2px_12px_-4px_rgba(24,47,90,0.06)] overflow-hidden">

        <!-- Header -->
        <div class="relative px-6 py-7 sm:px-9 sm:py-8 bg-gradient-to-br from-[#182F5A] via-[#1c3668] to-[#234482] text-white overflow-hidden">
            <!-- Subtle decorative glow -->
            <div class="pointer-events-none absolute -right-16 -top-16 w-56 h-56 rounded-full bg-[#e4ba70]/10 blur-3xl"></div>

            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-13 h-13 sm:w-14 sm:h-14 rounded-2xl bg-white/10 ring-1 ring-white/20 backdrop-blur-sm flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:laptop" class="text-2xl text-[#e4ba70]"></iconify-icon>
                    </div>

                    <div class="min-w-0">
                       
                        <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-white leading-tight">
                            eLearning Module Launch
                        </h1>
                        <span class="inline-flex text-sm text-white">
                                basic-first-aid-part-1
                            </span>
                    </div>
                </div>

                <div class="shrink-0">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-white/10 text-white ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <iconify-icon icon="lucide:clock" class="text-sm text-[#e4ba70]"></iconify-icon>
                        Self-Paced
                    </span>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="px-6 py-7 sm:px-9 sm:py-8 space-y-6">

            <!-- Quick Overview Strip -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="flex items-center gap-3.5 p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                    <div class="w-10 h-10 rounded-lg bg-[#182F5A]/8 text-[#182F5A] flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:target" class="text-xl"></iconify-icon>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Required Score</p>
                        <p class="text-base font-bold text-[#182F5A] tabular-nums">100% to Pass</p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                    <div class="w-10 h-10 rounded-lg bg-sky-500/10 text-sky-700 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:book-open-check" class="text-xl"></iconify-icon>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Assessment Type</p>
                        <p class="text-base font-bold text-[#182F5A]">Knowledge Check</p>
                    </div>
                </div>

              
            </div>

            <!-- Instructions Box -->
            <div class="rounded-2xl border border-amber-200/75 bg-amber-50/40 p-5 sm:p-6">
                <div class="flex items-center gap-2 mb-2.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100/90 text-amber-800 text-[11px] font-semibold uppercase tracking-wider ring-1 ring-inset ring-amber-600/20">
                        <iconify-icon icon="lucide:info" class="text-xs"></iconify-icon>
                        Important Instructions
                    </span>
                </div>
                <p class="text-slate-700 text-sm sm:text-[15px] leading-relaxed">
                    This online learning module tests the knowledge components of the unit of competency you are enrolled in. Please ensure you complete all sections to achieve the required <strong class="font-semibold text-[#182F5A]">100% pass mark</strong>.
                </p>
            </div>

            <!-- 3-Step Guide -->
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3.5">
                    How it works
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-[#182F5A] text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                        <p class="text-sm text-slate-600 leading-snug">
                            Click <strong class="font-semibold text-slate-800">Launch Module</strong> to open in a new tab.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-[#182F5A]/10 text-[#182F5A] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <p class="text-sm text-slate-600 leading-snug">
                            Complete the self-paced lessons and assessment.
                        </p>
                    </div>
                 
                </div>
            </div>

        </div>

        <!-- Action Footer -->
        <div class="px-6 py-5 sm:px-9 bg-slate-50/70 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
            <button type="button" onclick="window.location='#'"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2
                       bg-white hover:bg-slate-100/80 text-slate-600 hover:text-[#182F5A]
                       border border-slate-200/90 font-medium text-sm
                       px-5 py-3 rounded-xl transition-colors duration-200
                       focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                <iconify-icon icon="lucide:arrow-left" class="text-base"></iconify-icon>
                <span>Go Back</span>
            </button>

            <a href="https://liacollege.edu.au/student/e-learning-portal/lessons?course=1&amp;module=module-one"
                target="_blank" rel="noopener noreferrer"
                class="group w-full sm:w-auto inline-flex items-center justify-center gap-2.5
                       bg-[#182F5A] hover:bg-[#122344] active:scale-[0.99]
                       text-white font-semibold text-sm sm:text-[15px]
                       px-7 py-3 rounded-xl shadow-sm hover:shadow-md
                       transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#182F5A] focus:ring-offset-2">
                <iconify-icon icon="lucide:play-circle" class="text-lg text-[#e4ba70]"></iconify-icon>
                <span>Launch eLearning Module</span>
                <iconify-icon icon="lucide:arrow-up-right"
                    class="text-base transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></iconify-icon>
            </a>
        </div>

    </div>
</div>
@endsection
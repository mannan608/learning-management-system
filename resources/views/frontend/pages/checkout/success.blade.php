@extends('frontend.layouts.app')

@section('content')
    <div class="relative min-h-screen w-full overflow-hidden bg-gradient-to-br from-rose-50/70 via-white to-sky-50/80 px-4 py-10 sm:px-6 lg:px-8">

        <!-- Soft Ambient Background Glows -->
        <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-emerald-300/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-sky-300/25 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-[calc(100vh-5rem)] max-w-2xl items-center justify-center">
            <div class="w-full overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-2xl shadow-emerald-950/10">

                <!-- Vibrant Success Header -->
                <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-teal-600 to-sky-600 px-6 py-12 text-center sm:px-8 sm:py-14">
                    <div class="pointer-events-none absolute -top-16 -right-16 h-56 w-56 rounded-full bg-amber-300/20 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-white/15 blur-2xl"></div>

                    <div class="relative z-10">
                        <!-- Confirmation Badge -->
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-white backdrop-blur-xs">
                            <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                            Enrollment Received · Payment {{ ucfirst($enrollment->latestPayment?->status ?? 'pending') }}
                        </span>

                        <!-- Big Checkmark Icon -->
                        <div class="mx-auto mt-6 mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-white shadow-xl shadow-emerald-950/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-11 w-11 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.75" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                            Enrollment received
                        </h1>
                        <p class="mt-2.5 text-base font-medium text-emerald-50 sm:text-lg">
                            Your selected training seat has been reserved. Payment remains pending until it is confirmed.
                        </p>
                    </div>
                </div>

                <!-- Content Body -->
                <div class="px-6 py-8 sm:px-8 sm:py-10">

                    <!-- Booking Summary Card -->
                    <div class="rounded-2xl border-2 border-emerald-100 bg-gradient-to-br from-emerald-50/50 via-white to-sky-50/50 p-6 shadow-xs">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <span class="inline-block rounded-md bg-emerald-100 px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-emerald-800">
                                    {{ $enrollment->courseSlot->course->code ?: 'COURSE' }}
                                </span>
                                <p class="mt-1.5 text-lg font-black text-slate-900 sm:text-xl">
                                    {{ $enrollment->courseSlot->course->name }}
                                </p>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Booking ID</p>
                                <p class="mt-0.5 font-mono text-base font-extrabold text-emerald-700">
                                    #{{ $enrollment->reference }}
                                </p>
                            </div>
                        </div>

                        <div class="my-5 h-px bg-slate-200/80"></div>

                        <div class="grid grid-cols-1 gap-5 text-sm sm:grid-cols-2">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Date</p>
                                    <p class="mt-0.5 font-bold text-slate-800">{{ $enrollment->courseSlot->training_date?->format('l, d F Y') ?? 'Date TBA' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Time</p>
                                    <p class="mt-0.5 font-bold text-slate-800">
                                        {{ $enrollment->courseSlot->start_time ? \Carbon\Carbon::parse($enrollment->courseSlot->start_time)->format('g:i A') : '' }}
                                        @if ($enrollment->courseSlot->start_time && $enrollment->courseSlot->end_time) &ndash; @endif
                                        {{ $enrollment->courseSlot->end_time ? \Carbon\Carbon::parse($enrollment->courseSlot->end_time)->format('g:i A') : '' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Location</p>
                                    <p class="mt-0.5 font-bold leading-snug text-slate-800">
                                        {{ $enrollment->courseSlot->trainingCenter?->name ?? 'Training Centre' }}<br>
                                        @if ($enrollment->courseSlot->trainingCenter?->address)
                                            <span class="text-xs font-medium text-slate-500">{{ $enrollment->courseSlot->trainingCenter->address }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Amount Due</p>
                                    <p class="mt-0.5 text-base font-black text-emerald-700">${{ number_format((float) $enrollment->line_total, 2) }} AUD</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation & Pre-Class Checklist -->
                    <div class="mt-6 rounded-2xl border border-amber-200/80 bg-amber-50/70 p-4 text-left">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-amber-900">
                            What Happens Next
                        </p>
                        <ul class="mt-2 space-y-1.5 text-xs font-medium text-amber-950">
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Enrollment reference <span class="font-bold">{{ $enrollment->reference }}</span> is saved for {{ $enrollment->student->user->email }}. Payment method: {{ str($enrollment->latestPayment?->payment_method ?? '')->replace('_', ' ')->title() }}.
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Your payment is currently pending; the training center will confirm it according to the selected payment method.
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Receipt reference: {{ $enrollment->receipt?->receipt_number ?? 'Being prepared' }}.
                            </li>
                        </ul>
                    </div>

                     <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col gap-3.5 sm:flex-row">
                        <a href="#"
                            class="flex-1 rounded-2xl bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-6 py-4 text-center text-sm font-extrabold text-white shadow-lg shadow-rose-500/25 transition-all hover:-translate-y-0.5 hover:brightness-110 active:scale-[0.99]">
                            Go to Student Dashboard
                        </a>

                        <a href="#"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-6 py-4 text-center text-sm font-extrabold text-slate-800 transition-all hover:border-emerald-400 hover:bg-emerald-50/50 hover:text-emerald-800 active:scale-[0.99]">
                            <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download Tax Receipt
                        </a>
                    </div>

                    <!-- Secondary Navigation Link -->
                    <div class="mt-7 text-center">
                        <a href="{{ route('courses') }}"
                            class="inline-flex items-center gap-1.5 text-sm font-bold text-sky-700 transition hover:text-rose-600">
                            <span>&larr;</span>
                            <span>Browse More First Aid Courses</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

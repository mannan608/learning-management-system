@extends('frontend.layouts.app')

@section('content')
    <div class="w-full bg-gradient-to-br from-rose-50/70 via-slate-50 to-sky-50/70 py-10 px-4 sm:px-6 lg:px-8">

        <!-- Main Container -->
        <div class="mx-auto max-w-3xl">

            <!-- Return Student Notice -->
            @if (!$isLoggedIn)
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50/90 p-4 shadow-xs">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm font-medium text-amber-900">
                    If you are a returning student, please
                    <a href="{{ route('login') }}" class="font-bold underline decoration-amber-400 underline-offset-2 hover:text-amber-700">
                        log in first
                    </a>
                    to access your existing profile before proceeding.
                </p>
            </div>
            @else
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-900">
                You are signed in as {{ $student?->first_name ?: auth()->user()->name }}. Your student profile will be used for this enrollment.
            </div>
            @endif

            <!-- Main Enrolment Card -->
            <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-xl">

                <!-- Header Section -->
                <div class="relative overflow-hidden bg-gradient-to-r from-slate-950 via-blue-950 to-slate-900 px-6 py-8 sm:px-8 sm:py-10">
                    <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-rose-500/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-emerald-400/15 blur-3xl"></div>

                    <div class="relative z-10">
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-emerald-300">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Training Enrolment
                            </span>
                            <span class="rounded-full bg-rose-500/20 border border-rose-400/30 px-3 py-1 text-xs font-bold text-rose-200">
                                {{ $slot->available_seats }} {{ \Illuminate\Support\Str::plural('Spot', $slot->available_seats) }} Remaining
                            </span>
                        </div>

                        <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                            {{ $course->code }} &mdash; {{ $course->name }} ({{ $coursePrice }})
                        </h1>

                        <p class="mt-2 text-xs font-bold tracking-wide text-amber-300 sm:text-sm">
                            Slot: {{ $slotLabel }}
                        </p>

                        <div class="mt-4 flex items-center gap-3 text-slate-200">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 bg-white/10">
                                <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold">{{ $slot->trainingCenter?->name ?? 'Training Centre' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <div class="space-y-8 px-6 py-8 sm:px-8">

                    <!-- Required Notice -->
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                        <span>All fields marked with <span class="font-bold text-rose-600">*</span> are required to complete your application</span>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                            <p class="font-bold">Please correct the following and submit again:</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('checkout.submit') }}" class="space-y-7">
                        @csrf

                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <input type="hidden" name="slot_id" value="{{ $slot->id }}">

                    @guest
                    <!-- Name Fields -->
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-800">
                                    First Name <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="First name" required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-800">
                                    Surname <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Surname" required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-800">
                                Date of Birth <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                        </div>

                        <!-- Email Fields -->
                        <div class="space-y-5">
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-800">
                                    E-mail Address <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="email address" required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">

                                <div class="mt-2 flex items-start gap-2.5 rounded-xl border border-amber-200/80 bg-amber-50/70 p-3">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <p class="text-xs leading-relaxed text-amber-900">
                                        <span class="font-bold">Important!</span> Enter your own personal e-mail address rather than a shared address. If you have trained with us before, verify your name and date of birth match your record, or
                                        <a href="#" class="font-bold underline decoration-amber-400 underline-offset-2 hover:text-amber-700">contact us</a>
                                        for help.
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-800">
                                    Enter E-mail Again <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email_confirmation" value="{{ old('email_confirmation') }}" placeholder="email address again" required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                            </div>
                        </div>

                        <!-- Mobile Phone -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-800">
                                Mobile Phone Number <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="mobile number" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                        </div>

                        <!-- USI -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-800">
                                U.S.I. <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="usi" value="{{ old('usi') }}" placeholder="USI" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                            <p class="mt-2 text-xs text-slate-500">
                                If you do not yet have your USI,
                                <a href="#" class="font-bold text-sky-600 underline decoration-sky-300 underline-offset-2 hover:text-sky-700">
                                    click here to create one
                                </a>.
                            </p>
                        </div>

                    @endguest

                        <!-- Voucher Code & Purchase Order Ref -->
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Voucher Code <span class="font-normal text-slate-400">(optional)</span>
                                </label>
                                <input type="text" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="voucher code"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-sky-500 focus:bg-white focus:ring-0 focus:ring-sky-500/20 focus:outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Purchase Order Ref. <span class="font-normal text-slate-400">(optional)</span>
                                </label>
                                <input type="text" name="purchase_order_ref" value="{{ old('purchase_order_ref') }}" placeholder="p.o. reference"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-sky-500 focus:bg-white focus:ring-0 focus:ring-sky-500/20 focus:outline-none">
                            </div>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="pt-1">
                            <label class="group flex cursor-pointer items-start gap-3">
                                <div class="relative mt-0.5 shrink-0">
                                    <input type="checkbox" name="terms" value="1" class="peer sr-only" required @checked(old('terms'))>
                                    <div class="flex h-5 w-5 items-center justify-center rounded-md border-2 border-slate-300 bg-white transition-all duration-200 group-hover:border-rose-400 peer-checked:border-rose-600 peer-checked:bg-rose-600 peer-focus:ring-0 peer-focus:ring-rose-500/30">
                                    </div>
                                    <svg class="pointer-events-none absolute top-1/2 left-1/2 hidden h-3 w-3 -translate-x-1/2 -translate-y-1/2 text-white peer-checked:block"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-sm leading-relaxed text-slate-700">
                                    I have read and agree to the
                                    <a href="#" class="font-bold text-rose-600 underline decoration-rose-300 underline-offset-2 hover:text-rose-700">
                                        Terms and Conditions
                                    </a>
                                </span>
                            </label>
                        </div>

                        <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

                        <!-- Payment Details -->
                        <div class="space-y-5">
                            <div class="flex items-center gap-2">
                                <span class="h-5 w-1 rounded-full bg-gradient-to-b from-rose-600 to-emerald-500"></span>
                                <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Payment Details</h2>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 via-teal-50/70 to-sky-50/60 p-5">
                                <div class="flex items-center gap-3.5">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">Amount Due</p>
                                    <p class="text-2xl font-black text-slate-900">${{ number_format((float) ($slot->price ?? $course->sale_price ?? $course->price ?? 0), 2) }} AUD</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-extrabold text-emerald-800">
                                    Due now
                                </span>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-800">
                                    Payment Method <span class="text-rose-500">*</span>
                                </label>
                                <select name="payment_method" required
                                    class="w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 transition focus:border-rose-500 focus:bg-white focus:ring-0 focus:ring-rose-500/20 focus:outline-none">
                                    <option value="" disabled @selected(old('payment_method') === null)>Select payment method</option>
                                    <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                                    <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                                </select>
                                <p class="text-xs text-slate-500">Enrollment and payment are recorded as pending until the selected payment is confirmed.</p>
                            </div>
                        </div>

                        <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

                        <!-- Actions -->
                        <div class="flex flex-col items-stretch justify-between gap-4 pt-2 sm:flex-row sm:items-center">
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-8 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-rose-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:brightness-110 active:scale-[0.99]">
                                <span>Submit Enrollment</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </button>

                            <div class="flex items-center justify-center gap-2 text-sm text-slate-500 sm:justify-end">
                                <span>Already enrolled?</span>
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-bold text-sky-700 transition hover:text-rose-600">
                                    Sign In
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection

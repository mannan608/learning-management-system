@extends('backend.layouts.app')

@section('content')
    <div x-data="studentEnrollmentForm({
        selectedCourseId: {{ \Illuminate\Support\Js::from((string) old('course_id', $selectedCourseId ?? '')) }},
        selectedSlotId: {{ \Illuminate\Support\Js::from((string) old('slot_id', $selectedSlotId ?? '')) }},
        submitting: false,
    })" @submit="submitting = true" class="max-w-5xl mx-auto space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                    {{ $student ? 'Update Student Enrollment' : 'New Student Enrollment' }}
                </h1>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Manage student identity, USI details, course schedule, and payment preferences.
                </p>
            </div>

            <a href="{{ role_route('role.students.index') }}"
                class="inline-flex items-center gap-1.5 self-start sm:self-auto rounded-lg border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 px-3.5 py-2 text-xs font-medium text-gray-700 dark:text-gray-200 shadow-2xs hover:bg-gray-50 dark:hover:bg-white/[0.04] transition-colors">
                <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                <span>Back to Students</span>
            </a>
        </div>

        {{-- Form Card --}}
        <form method="POST" action="{{ role_route('role.students.store') }}">
            @csrf
        <div
            class="overflow-hidden rounded-2xl border border-gray-200/90 dark:border-white/10 bg-white dark:bg-gray-900 shadow-xs divide-y divide-gray-200/80 dark:divide-white/10">

            {{-- Section 1: Student Information --}}
            <section class="p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 ring-1 ring-inset ring-brand-200/70 dark:ring-brand-800/60">
                        <iconify-icon icon="lucide:user-round" class="text-base"></iconify-icon>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Student Information</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Core contact details and USI verification.</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Full Name --}}
                    <div>
                        <label for="full_name"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Full Name</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}" placeholder="Enter full name"
                            class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                        @error('full_name')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Email Address</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="student@example.com"
                            class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                        @error('email')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Phone</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input id="phone" name="phone" type="text" required value="{{ old('phone') }}" placeholder="Enter phone number"
                            class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                        @error('phone')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Date of Birth --}}
                    <div>
                        <label for="date_of_birth"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Date of Birth</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input id="date_of_birth" name="date_of_birth" type="date" required value="{{ old('date_of_birth') }}"
                            class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm text-gray-900 dark:text-white shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                        @error('date_of_birth')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label for="gender"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Gender</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="gender" name="gender" required
                                class="block w-full appearance-none rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-4 pr-10 py-2.5 text-sm text-gray-900 dark:text-white shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                                <option value="">Select Gender</option>
                                <option value="male" @selected(old('gender') === 'male')>Male</option>
                                <option value="female" @selected(old('gender') === 'female')>Female</option>
                                <option value="other" @selected(old('gender') === 'other')>Other</option>
                                <option value="prefer_not_to_say" @selected(old('gender') === 'prefer_not_to_say')>Prefer not to say</option>
                            </select>
                        </div>
                        @error('gender')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- USI --}}
                    <div >
                        <label for="usi"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>USI</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input id="usi" name="usi" type="text" required value="{{ old('usi') }}"
                            placeholder="Enter Unique Student Identifier"
                            class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                        @error('usi')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Section 2: Course Selection --}}
            <section class="p-6 sm:p-8 space-y-5 bg-gray-50/40 dark:bg-white/[0.015]">
                <div class="flex items-center gap-3">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 ring-1 ring-inset ring-blue-200/70 dark:ring-blue-800/60">
                        <iconify-icon icon="lucide:graduation-cap" class="text-base"></iconify-icon>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Course Selection</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Choose a course to load available intake slots.
                        </p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Course --}}
                    <div class="md:col-span-2">
                        <label for="course_id"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Course</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="course_id" name="course_id" x-model="selectedCourseId" required
                                @change="updateSlots()"
                                class="block w-full appearance-none rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-4 pr-10 py-2.5 text-sm text-gray-900 dark:text-white shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                                <option value="">Select Course</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('course_id')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Course Slot --}}
                    <div id="checkout_slot_container" x-show="hasCourse" x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0" class="md:col-span-2">
                        <label for="slot_id"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Course Slot</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="slot_id" name="slot_id" x-model="selectedSlotId" :required="hasCourse" :disabled="!hasCourse"
                                class="block w-full appearance-none rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-4 pr-10 py-2.5 text-sm text-gray-900 dark:text-white shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                                <option value="">Select Course Slot</option>
                                <template x-for="slot in slots" :key="slot.id">
                                    <option :value="slot.id" x-text="slot.title + ' — ' + String(slot.training_date).slice(0, 10)"></option>
                                </template>
                            </select>
                        </div>
                        @error('slot_id')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Section 3: Payment --}}
            <section class="p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 ring-1 ring-inset ring-emerald-200/70 dark:ring-emerald-800/60">
                        <iconify-icon icon="lucide:credit-card" class="text-base"></iconify-icon>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Payment Details</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Select the payment method used for this
                            enrollment.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="payment_method"
                            class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <span>Payment Method</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="payment_method" name="payment_method" required
                                class="block w-full appearance-none rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-4 pr-10 py-2.5 text-sm text-gray-900 dark:text-white shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                                <option value="">Select payment method</option>
                                <option value="visa" @selected(old('payment_method') === 'visa')>Visa</option>
                                <option value="mastercard" @selected(old('payment_method') === 'mastercard')>Mastercard</option>
                                <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                            </select>
                        </div>
                        @error('payment_method')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                    <!-- Voucher Code -->
                    <div>
                        <label class="mb-1.5 flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Voucher Code <span class="text-slate-400 font-normal">(if you have one)</span>
                        </label>
                        <input type="text" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="voucher code"
                            class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-colors">
                    </div>
                </div>
            </section>

            {{-- Footer Actions --}}
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 bg-gray-50/70 dark:bg-white/[0.02] px-6 py-4 sm:px-8">
                <a href="{{ role_route('role.students.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    Cancel
                </a>

                <button type="submit" :disabled="submitting"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 disabled:opacity-60 disabled:cursor-not-allowed transition-colors">
                    <iconify-icon x-show="submitting" x-cloak icon="lucide:loader-2"
                        class="text-base animate-spin"></iconify-icon>
                    <span x-text="submitting ? 'Saving...' : '{{ $student ? 'Update Student' : 'Submit' }}'"></span>
                </button>
            </div>
        </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function studentEnrollmentForm(initial) {
            return {
                selectedCourseId: initial.selectedCourseId || '',
                selectedSlotId: initial.selectedSlotId || '',
                slotsByCourse: @json($slotsByCourse),
                slots: [],
                submitting: false,

                init() {
                    this.updateSlots(false);
                },

                get hasCourse() {
                    return String(this.selectedCourseId).trim().length > 0;
                },

                updateSlots(reset = true) {
                    this.slots = this.slotsByCourse[this.selectedCourseId] || [];
                    if (reset) this.selectedSlotId = '';
                },
            };
        }
    </script>
@endpush

@extends('student.layouts.app')

@section('content')
    <div x-data="studentCheckoutWorkspace()" x-init="init()" class="min-h-screen bg-slate-50 text-slate-900">

        <!-- Sticky Top Bar -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <a href="{{ route('student.dashboard') }}"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200/80 hover:text-[#182F5A] transition-colors duration-150 shrink-0">
                        <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                        <span>Dashboard</span>
                    </a>
                    <span class="h-5 w-px bg-slate-200 hidden sm:block"></span>
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base font-bold text-[#182F5A] truncate">
                            Enrollment &amp; Checkout
                        </h1>
                        <p class="hidden sm:block text-[11px] text-slate-500 truncate">
                            Manage active enrollments, verify prerequisites, and complete tuition checkout
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#182F5A]/10 text-[#182F5A] tabular-nums">
                        <iconify-icon icon="lucide:graduation-cap" class="text-sm"></iconify-icon>
                        <span x-text="enrolledCourses.length"></span> Enrolled
                    </span>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-7">

            <!-- Informative KPI Strip -->
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Enrolled Courses</span>
                        <iconify-icon icon="lucide:book-open-check" class="text-base text-[#182F5A]"></iconify-icon>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-[#182F5A] tabular-nums" x-text="enrolledCourses.length"></p>
                    <p class="mt-1 text-xs text-slate-500">Active &amp; lifetime replayable</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Avg. Completion</span>
                        <iconify-icon icon="lucide:trending-up" class="text-base text-emerald-600"></iconify-icon>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums" x-text="averageProgress + '%'"></p>
                    <p class="mt-1 text-xs text-slate-500">Across all active units</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selected for
                            Checkout</span>
                        <iconify-icon icon="lucide:shopping-bag" class="text-base text-[#e4ba70]"></iconify-icon>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-[#182F5A] tabular-nums" x-text="selectedCourses.length"></p>
                    <p class="mt-1 text-xs text-slate-500">Ready for instant activation</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Estimated Total</span>
                        <iconify-icon icon="lucide:receipt" class="text-base text-slate-600"></iconify-icon>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums" x-text="formatMoney(grandTotal)"></p>
                    <p class="mt-1 text-xs text-emerald-700 font-medium" x-show="discountAmount > 0">
                        Saving <span x-text="formatMoney(discountAmount)"></span>
                    </p>
                    <p class="mt-1 text-xs text-slate-500" x-show="discountAmount === 0">Includes applicable tax</p>
                </div>
            </section>

            <!-- Split Grid: Left Enrolled Courses & Catalog | Right Checkout Panel -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

                <!-- LEFT: Enrolled Course List & Optional Add-ons -->
                <section class="lg:col-span-7 xl:col-span-8 space-y-6">

                    <!-- Enrolled Courses Card -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div
                            class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-bold text-[#182F5A]">My Enrolled Courses</h2>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Track progress, download certificates, and resume your current competency modules.
                                </p>
                            </div>

                            <!-- Filter Tabs -->
                            <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200/70 self-start">
                                <button type="button" @click="enrollmentFilter = 'all'"
                                    :class="enrollmentFilter === 'all' ? 'bg-white text-[#182F5A] shadow-sm' :
                                        'text-slate-600 hover:text-slate-900'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-[background-color,color,box-shadow] duration-150">
                                    All
                                </button>
                                <button type="button" @click="enrollmentFilter = 'in_progress'"
                                    :class="enrollmentFilter === 'in_progress' ? 'bg-white text-[#182F5A] shadow-sm' :
                                        'text-slate-600 hover:text-slate-900'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-[background-color,color,box-shadow] duration-150">
                                    In Progress
                                </button>
                                <button type="button" @click="enrollmentFilter = 'completed'"
                                    :class="enrollmentFilter === 'completed' ? 'bg-white text-[#182F5A] shadow-sm' :
                                        'text-slate-600 hover:text-slate-900'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-[background-color,color,box-shadow] duration-150">
                                    Completed
                                </button>
                            </div>
                        </div>

                        <!-- Course List -->
                        <div class="divide-y divide-slate-200/70">
                            <template x-for="course in filteredEnrolledCourses" :key="course.id">
                                <div class="p-5 sm:p-6 hover:bg-slate-50/60 transition-colors duration-150">
                                    <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                                        <!-- Thumbnail / Code Badge -->
                                        <div
                                            class="w-full sm:w-32 h-24 rounded-xl bg-gradient-to-br from-[#182F5A] to-[#0f1f3d] text-white p-3.5 flex flex-col justify-between shrink-0">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#e4ba70]"
                                                x-text="course.code"></span>
                                            <span class="text-xs font-semibold text-white/90 tabular-nums"
                                                x-text="course.lessonsCount + ' Lessons'"></span>
                                        </div>

                                        <!-- Details -->
                                        <div class="min-w-0 flex-1 space-y-2.5">
                                            <div class="flex flex-wrap items-start justify-between gap-2">
                                                <div>
                                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                                        <span
                                                            :class="course.progress === 100 ?
                                                                'bg-emerald-50 text-emerald-700 border-emerald-200' :
                                                                'bg-amber-50 text-amber-800 border-amber-200'"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border"
                                                            x-text="course.progress === 100 ? 'Completed' : 'In Progress'"></span>
                                                        <span class="text-[11px] text-slate-500">
                                                            Cohort: <strong class="text-slate-700"
                                                                x-text="course.cohort"></strong>
                                                        </span>
                                                    </div>
                                                    <h3 class="text-base font-bold text-[#182F5A] leading-snug"
                                                        x-text="course.title"></h3>
                                                    <p class="text-xs text-slate-500 mt-0.5">
                                                        Instructor: <span class="text-slate-700 font-medium"
                                                            x-text="course.instructor"></span>
                                                        &bull; Enrolled <span x-text="course.enrolledAt"></span>
                                                    </p>
                                                </div>

                                                <div class="text-right">
                                                    <span class="text-xs font-bold text-[#182F5A] tabular-nums"
                                                        x-text="course.progress + '%'"></span>
                                                    <p class="text-[10px] text-slate-400">Complete</p>
                                                </div>
                                            </div>

                                            <!-- Progress Bar -->
                                            <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-500"
                                                    :class="course.progress === 100 ? 'bg-emerald-500' : 'bg-[#182F5A]'"
                                                    :style="`width: ${course.progress}%`"></div>
                                            </div>

                                            <!-- Actions & Metadata Footer -->
                                            <div class="pt-1 flex flex-wrap items-center justify-between gap-3">
                                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                                    <span class="inline-flex items-center gap-1">
                                                        <iconify-icon icon="lucide:clock"
                                                            class="text-slate-400"></iconify-icon>
                                                        <span x-text="course.duration"></span>
                                                    </span>
                                                    <span class="inline-flex items-center gap-1">
                                                        <iconify-icon icon="lucide:file-check-2"
                                                            class="text-slate-400"></iconify-icon>
                                                        <span x-text="course.invoiceCode"></span>
                                                    </span>
                                                </div>

                                                <div class="flex items-center gap-2">
                                                    <template x-if="course.progress === 100">
                                                        <a :href="course.certificateUrl"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-colors">
                                                            <iconify-icon icon="lucide:award"
                                                                class="text-sm"></iconify-icon>
                                                            Certificate
                                                        </a>
                                                    </template>
                                                    <a :href="course.workspaceUrl"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-[#182F5A] hover:bg-[#122344] transition-colors">
                                                        <iconify-icon icon="lucide:play-circle"
                                                            class="text-sm text-[#e4ba70]"></iconify-icon>
                                                        <span
                                                            x-text="course.progress === 100 ? 'Review Course' : 'Continue Learning'"></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Empty State -->
                            <div x-show="filteredEnrolledCourses.length === 0" x-cloak
                                class="px-6 py-14 sm:px-10 text-center">
                                <div class="max-w-md mx-auto flex flex-col items-center">
                                    <!-- Layered Icon Badge -->
                                    <div class="relative mb-4">
                                        <div
                                            class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#182F5A]/10 to-slate-100 border border-slate-200/80 flex items-center justify-center shadow-inner">
                                            <iconify-icon icon="lucide:folder-search"
                                                class="text-3xl text-[#182F5A]/70"></iconify-icon>
                                        </div>
                                        <span
                                            class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-white border border-slate-200 shadow-sm flex items-center justify-center text-amber-600">
                                            <iconify-icon icon="lucide:sparkles" class="text-xs"></iconify-icon>
                                        </span>
                                    </div>

                                    <!-- Contextual Copy -->
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 mb-2">
                                        Empty View
                                    </span>
                                    <h3 class="text-base font-bold text-[#182F5A] tracking-tight">
                                        No matching enrolled courses
                                    </h3>
                                    <p class="mt-1.5 text-xs sm:text-sm text-slate-500 leading-relaxed">
                                        No courses match
                                        <span x-show="searchQuery.trim()" class="font-semibold text-slate-700"
                                            x-text="`“${searchQuery.trim()}”`"></span>
                                        <span x-show="searchQuery.trim() && enrollmentFilter !== 'all'"> in </span>
                                        <span x-show="enrollmentFilter !== 'all'" class="font-semibold text-slate-700"
                                            x-text="enrollmentFilter === 'completed' ? 'Completed' : 'In Progress'"></span>.
                                        Reset your filters or explore additional modules below.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Modules Available for Checkout -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-bold text-[#182F5A]">Add Courses to Checkout</h2>
                                <p class="text-xs text-slate-500">Select additional units to bundle and save on tuition.
                                </p>
                            </div>
                            <span class="text-xs font-semibold text-[#182F5A] tabular-nums"
                                x-text="selectedCourses.length + ' selected'"></span>
                        </div>

                        <div class="divide-y divide-slate-200/70">
                            <template x-for="item in availableCourses" :key="item.id">
                                <label :class="isSelected(item.id) ? 'bg-[#182F5A]/[0.03]' : 'hover:bg-slate-50/70'"
                                    class="flex items-start sm:items-center justify-between gap-4 p-5 cursor-pointer transition-colors duration-150">
                                    <div class="flex items-start gap-3.5 min-w-0">
                                        <input type="checkbox" :checked="isSelected(item.id)"
                                            @change="toggleCourse(item.id)"
                                            class="mt-1 sm:mt-0 h-4 w-4 rounded border-slate-300 text-[#182F5A] focus:ring-[#182F5A]">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span
                                                    class="text-[11px] font-bold text-[#182F5A] bg-[#182F5A]/10 px-2 py-0.5 rounded"
                                                    x-text="item.code"></span>
                                                <span class="text-xs text-slate-500" x-text="item.duration"></span>
                                                <span class="text-xs text-slate-400">&bull;</span>
                                                <span class="text-xs text-slate-500" x-text="item.level"></span>
                                            </div>
                                            <p class="text-sm font-bold text-slate-900 mt-1" x-text="item.title"></p>
                                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1" x-text="item.summary">
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right shrink-0">
                                        <p class="text-sm font-bold text-[#182F5A] tabular-nums"
                                            x-text="formatMoney(item.price)"></p>
                                        <span class="text-[11px] font-medium"
                                            :class="isSelected(item.id) ? 'text-emerald-700' : 'text-slate-400'"
                                            x-text="isSelected(item.id) ? 'In Checkout' : 'Select'"></span>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>
                </section>

                <!-- RIGHT: Sticky Checkout & Payment Panel -->
                <aside class="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-22 space-y-4">
                    <form @submit.prevent="submitCheckout()"
                        class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

                        <!-- Header -->
                        <div class="px-6 py-5 bg-gradient-to-br from-[#182F5A] to-[#0f1f3d] text-white">
                            <div class="flex items-center justify-between">
                                <h2 class="text-base font-bold">Order Summary</h2>
                                <span class="text-xs font-semibold text-[#e4ba70] tabular-nums"
                                    x-text="selectedCourses.length + ' item(s)'"></span>
                            </div>
                            <p class="text-xs text-white/75 mt-1">
                                Instant LMS access &amp; downloadable tax invoice upon payment.
                            </p>
                        </div>

                        <div class="p-6 space-y-5">
                            <!-- Selected Items -->
                            <div class="space-y-3 max-h-56 overflow-y-auto pr-1">
                                <template x-for="item in selectedCourses" :key="item.id">
                                    <div
                                        class="flex items-start justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 truncate" x-text="item.title"></p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">
                                                <span x-text="item.code"></span> &bull; <span
                                                    x-text="item.duration"></span>
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-xs font-bold text-[#182F5A] tabular-nums"
                                                x-text="formatMoney(item.price)"></span>
                                            <button type="button" @click="toggleCourse(item.id)"
                                                class="text-slate-400 hover:text-rose-600 transition-colors"
                                                aria-label="Remove course">
                                                <iconify-icon icon="lucide:x" class="text-sm"></iconify-icon>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <div x-show="selectedCourses.length === 0" x-cloak
                                    class="p-4 rounded-xl border border-dashed border-slate-300 text-center text-xs text-slate-500">
                                    No new courses selected. Select a course on the left to checkout.
                                </div>
                            </div>

                            <!-- Promo Code -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                                    Promo / Scholarship Code
                                </label>
                                <div class="flex gap-2">
                                    <input type="text" x-model="promoCode" placeholder="e.g. COHORT10"
                                        class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium uppercase focus:border-[#182F5A] focus:ring-1 focus:ring-[#182F5A]">
                                    <button type="button" @click="applyPromo()"
                                        class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-[#182F5A] transition-colors">
                                        Apply
                                    </button>
                                </div>
                                <p x-show="promoMessage" x-text="promoMessage"
                                    :class="promoValid ? 'text-emerald-700' : 'text-rose-600'"
                                    class="text-[11px] font-medium mt-1.5"></p>
                            </div>

                            <!-- Payment Method Selector -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                                    Payment Method
                                </label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button type="button" @click="paymentMethod = 'card'"
                                        :class="paymentMethod === 'card' ?
                                            'border-[#182F5A] bg-[#182F5A]/5 text-[#182F5A]' :
                                            'border-slate-200 text-slate-600 hover:bg-slate-50'"
                                        class="p-2.5 rounded-xl border text-center transition-colors">
                                        <iconify-icon icon="lucide:credit-card"
                                            class="text-base mx-auto block"></iconify-icon>
                                        <span class="text-[11px] font-semibold mt-1 block">Card</span>
                                    </button>
                                    <button type="button" @click="paymentMethod = 'mobile'"
                                        :class="paymentMethod === 'mobile' ?
                                            'border-[#182F5A] bg-[#182F5A]/5 text-[#182F5A]' :
                                            'border-slate-200 text-slate-600 hover:bg-slate-50'"
                                        class="p-2.5 rounded-xl border text-center transition-colors">
                                        <iconify-icon icon="lucide:smartphone"
                                            class="text-base mx-auto block"></iconify-icon>
                                        <span class="text-[11px] font-semibold mt-1 block">Mobile Pay</span>
                                    </button>
                                    <button type="button" @click="paymentMethod = 'sponsor'"
                                        :class="paymentMethod === 'sponsor' ?
                                            'border-[#182F5A] bg-[#182F5A]/5 text-[#182F5A]' :
                                            'border-slate-200 text-slate-600 hover:bg-slate-50'"
                                        class="p-2.5 rounded-xl border text-center transition-colors">
                                        <iconify-icon icon="lucide:building-2"
                                            class="text-base mx-auto block"></iconify-icon>
                                        <span class="text-[11px] font-semibold mt-1 block">Sponsor</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Cost Breakdown -->
                            <div class="pt-4 border-t border-slate-200/80 space-y-2 text-xs">
                                <div class="flex justify-between text-slate-600">
                                    <span>Subtotal</span>
                                    <span class="font-semibold tabular-nums" x-text="formatMoney(subtotal)"></span>
                                </div>
                                <div class="flex justify-between text-emerald-700" x-show="discountAmount > 0">
                                    <span>Discount</span>
                                    <span class="font-semibold tabular-nums"
                                        x-text="'-' + formatMoney(discountAmount)"></span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Estimated Tax (5%)</span>
                                    <span class="font-semibold tabular-nums" x-text="formatMoney(taxAmount)"></span>
                                </div>
                                <div class="pt-2.5 border-t border-slate-200 flex justify-between items-baseline">
                                    <span class="text-sm font-bold text-[#182F5A]">Total Due</span>
                                    <span class="text-xl font-bold text-[#182F5A] tabular-nums"
                                        x-text="formatMoney(grandTotal)"></span>
                                </div>
                            </div>

                            <!-- Terms Confirmation -->
                            <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" x-model="acceptedTerms"
                                    class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#182F5A] focus:ring-[#182F5A]">
                                <span class="text-[11px] text-slate-600 leading-relaxed">
                                    I agree to the enrollment terms, sequential assessment policy, and 14-day refund
                                    eligibility.
                                </span>
                            </label>

                            <!-- Submit CTA -->
                            <button type="submit"
                                :disabled="selectedCourses.length === 0 || !acceptedTerms || processing"
                                :class="(selectedCourses.length === 0 || !acceptedTerms || processing) ?
                                'bg-slate-200 text-slate-400 cursor-not-allowed' :
                                'bg-[#182F5A] hover:bg-[#122344] text-white shadow-sm'"
                                class="w-full py-3 px-5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-[background-color,color,box-shadow] duration-150">
                                <iconify-icon :icon="processing ? 'lucide:loader-2' : 'lucide:lock'"
                                    :class="processing ? 'animate-spin' : 'text-[#e4ba70]'"
                                    class="text-base"></iconify-icon>
                                <span
                                    x-text="processing ? 'Processing Enrollment...' : ('Complete Checkout • ' + formatMoney(grandTotal))"></span>
                            </button>
                        </div>
                    </form>
                </aside>
            </div>
        </main>
    </div>
@endsection

<script>
    function studentCheckoutWorkspace() {
        return {
            searchQuery: '',
            enrollmentFilter: 'all',
            promoCode: '',
            promoValid: false,
            promoMessage: '',
            discountRate: 0,
            paymentMethod: 'card',
            acceptedTerms: true,
            processing: false,

            enrolledCourses: [{
                    id: 1,
                    code: 'CMP-101',
                    title: 'Assessment Planning & Compliance',
                    instructor: 'Dr. Sarah Rahman',
                    cohort: '2026-Q4',
                    duration: '45 mins',
                    lessonsCount: 4,
                    progress: 100,
                    enrolledAt: 'Nov 12, 2026',
                    invoiceCode: 'INV-2026-8841',
                    workspaceUrl: '#',
                    certificateUrl: '#',
                },
                {
                    id: 2,
                    code: 'CMP-204',
                    title: 'Evidence Collection & Verification',
                    instructor: 'Prof. David Chen',
                    cohort: '2026-Q4',
                    duration: '2h 10m',
                    lessonsCount: 8,
                    progress: 62,
                    enrolledAt: 'Dec 02, 2026',
                    invoiceCode: 'INV-2026-9012',
                    workspaceUrl: '#',
                    certificateUrl: '#',
                },
            ],

            availableCourses: [{
                    id: 101,
                    code: 'CMP-301',
                    title: 'Workplace Moderation & Audit Readiness',
                    summary: 'Prepare portfolios, sampling plans, and moderation logs for external verification.',
                    duration: '3h 30m',
                    level: 'Intermediate',
                    price: 120,
                },
                {
                    id: 102,
                    code: 'CMP-305',
                    title: 'Advanced Risk & Policy Governance',
                    summary: 'Practical frameworks for policy alignment and corrective action tracking.',
                    duration: '2h 45m',
                    level: 'Advanced',
                    price: 95,
                },
            ],

            selectedIds: [101],

            init() {},

            get filteredEnrolledCourses() {
                const q = this.searchQuery.trim().toLowerCase();
                return this.enrolledCourses.filter((c) => {
                    const matchesFilter =
                        this.enrollmentFilter === 'all' ||
                        (this.enrollmentFilter === 'completed' && c.progress === 100) ||
                        (this.enrollmentFilter === 'in_progress' && c.progress < 100);
                    const matchesQuery = !q ||
                        c.title.toLowerCase().includes(q) ||
                        c.code.toLowerCase().includes(q) ||
                        c.instructor.toLowerCase().includes(q);
                    return matchesFilter && matchesQuery;
                });
            },

            get averageProgress() {
                if (!this.enrolledCourses.length) return 0;
                const total = this.enrolledCourses.reduce((sum, c) => sum + c.progress, 0);
                return Math.round(total / this.enrolledCourses.length);
            },

            get selectedCourses() {
                return this.availableCourses.filter((c) => this.selectedIds.includes(c.id));
            },

            isSelected(id) {
                return this.selectedIds.includes(id);
            },

            toggleCourse(id) {
                this.selectedIds = this.isSelected(id) ?
                    this.selectedIds.filter((x) => x !== id) :
                    [...this.selectedIds, id];
            },

            get subtotal() {
                return this.selectedCourses.reduce((sum, c) => sum + c.price, 0);
            },

            get discountAmount() {
                return Number((this.subtotal * this.discountRate).toFixed(2));
            },

            get taxAmount() {
                return Number(((this.subtotal - this.discountAmount) * 0.05).toFixed(2));
            },

            get grandTotal() {
                return Math.max(0, Number((this.subtotal - this.discountAmount + this.taxAmount).toFixed(2)));
            },

            applyPromo() {
                const code = this.promoCode.trim().toUpperCase();
                if (code === 'COHORT10') {
                    this.discountRate = 0.10;
                    this.promoValid = true;
                    this.promoMessage = '10% cohort discount applied.';
                } else {
                    this.discountRate = 0;
                    this.promoValid = false;
                    this.promoMessage = 'Invalid or expired code.';
                }
            },

            formatMoney(val) {
                return new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: 'USD'
                }).format(val);
            },

            submitCheckout() {
                if (!this.selectedCourses.length || !this.acceptedTerms) return;
                this.processing = true;
                // POST selectedIds, paymentMethod, promoCode to your Laravel checkout endpoint
                setTimeout(() => {
                    this.processing = false;
                }, 900);
            },
        };
    }
</script>

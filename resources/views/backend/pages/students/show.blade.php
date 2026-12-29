@extends('backend.layouts.app')

@section('content')
   <div x-data="studentProfileDummy()" class="bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
        {{-- Toast Notification --}}
        <div x-show="showToast" x-cloak x-transition
            class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-xl bg-brand-500 px-4 py-3 text-sm font-medium text-white shadow-lg">
            <iconify-icon icon="solar:check-circle-bold" class="text-lg text-[#70bf47]"></iconify-icon>
            <span x-text="toastMessage"></span>
        </div>

        <div class="mx-auto max-w-7xl space-y-6">
            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <nav class="mb-1 flex items-center gap-2 text-xs font-medium text-slate-500">
                        <a href="#students" class="transition hover:text-[#1968b2]">Students</a>
                        <iconify-icon icon="solar:alt-arrow-right-linear" class="text-sm"></iconify-icon>
                        <span class="text-brand-500">Aarav Sharma</span>
                    </nav>
                    <h1 class="text-2xl font-bold tracking-tight text-brand-500">Student Enrollments &amp; Compliance</h1>
                </div>
            </div>

            {{-- Hero Summary Card --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="h-24 bg-gradient-to-r from-brand-500 via-[#155b9d] to-[#1968b2]"></div>
                <div class="px-6 pb-6">
                    <div class="-mt-12 flex flex-col gap-5 sm:flex-row sm:items-end justify-between">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                            {{-- Avatar --}}
                            <div
                                class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl border-4 border-white bg-brand-500 text-2xl font-bold text-white shadow-md">
                                {{ strtoupper(substr($student->first_name ?? 'A', 0, 1) . substr($student->last_name ?? 'S', 0, 1)) }}
                            </div>

                            <div class="space-y-1 pb-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="text-xl font-bold text-brand-500">
                                        {{ $student->full_name ?? 'Aarav Sharma' }}
                                    </h2>
                                    {{-- Dynamic Status Badge --}}
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold capitalize"
                                        :class="{
                                            'bg-[#70bf47]/15 text-[#49872b]': currentStatus === 'active' ||
                                                currentStatus === 'enrolled',
                                            'bg-[#2ab2e0]/15 text-[#14799c]': currentStatus === 'assessment',
                                            'bg-[#e4ba70]/25 text-[#8a611c]': currentStatus === 'pending',
                                            'bg-[#eb1d26]/10 text-[#b8141c]': currentStatus === 'on_hold' ||
                                                currentStatus === 'withdrawn'
                                        }">
                                        <span class="h-1.5 w-1.5 rounded-full"
                                            :class="{
                                                'bg-[#70bf47]': currentStatus === 'active' ||
                                                    currentStatus === 'enrolled',
                                                'bg-[#2ab2e0]': currentStatus === 'assessment',
                                                'bg-[#e4ba70]': currentStatus === 'pending',
                                                'bg-[#eb1d26]': currentStatus === 'on_hold' ||
                                                    currentStatus === 'withdrawn'
                                            }"></span>
                                        <span x-text="currentStatus.replace('_', ' ')"></span>
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500">
                                    <span class="inline-flex items-center gap-1.5">
                                        <iconify-icon icon="solar:user-id-linear"
                                            class="text-base text-slate-400"></iconify-icon>
                                        ID: <strong
                                            class="font-medium text-slate-700">{{ $student->student_code ?? 'STU-2026-0482' }}</strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <iconify-icon icon="solar:letter-linear"
                                            class="text-base text-slate-400"></iconify-icon>
                                        {{ $student->email ?? 'aarav.sharma@example.com' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <iconify-icon icon="solar:phone-linear"
                                            class="text-base text-slate-400"></iconify-icon>
                                        {{ $student->phone ?? '+61 412 345 678' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">

                            {{-- Edit --}}
                            <a href=""
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#1968b2] text-white shadow-sm transition hover:bg-[#155b9d]"
                                title="Edit Student">
                                <iconify-icon icon="lucide:square-pen" class="text-lg"></iconify-icon>
                            </a>

                            {{-- View --}}
                            <a href=""
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 shadow-sm transition hover:border-[#1968b2] hover:bg-[#1968b2]/5 hover:text-[#1968b2] dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                title="View Student">
                                <iconify-icon icon="lucide:eye" class="text-lg"></iconify-icon>
                            </a>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Course-Wise Enrollments --}}
            <div class="space-y-4">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <h3 class="text-base font-bold text-brand-500">Enrollment Informations</h3>
                    <span class="text-xs font-medium text-slate-500">Every action below is scoped to a single
                        enrollment</span>
                </div>

                <template x-for="enrollment in enrollments" :key="enrollment.id">
                    <div class="rounded-2xl border bg-white shadow-sm transition"
                        :class="activeEnrollmentId === enrollment.id ? 'border-[#1968b2]' :
                            'border-slate-200'">
                        {{-- Enrollment Header & Action Buttons --}}
                        <div
                            class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md bg-[#1968b2]/10 px-2.5 py-0.5 text-xs font-bold text-[#1968b2]"
                                        x-text="enrollment.code"></span>
                                    <span
                                        class="rounded-full bg-[#70bf47]/15 px-2.5 py-0.5 text-xs font-semibold text-[#49872b]"
                                        x-text="enrollment.payment_status"></span>
                                    <span
                                        class="rounded-full bg-[#2ab2e0]/15 px-2.5 py-0.5 text-xs font-semibold capitalize text-[#14799c]"
                                        x-text="enrollment.status"></span>

                                </div>
                                <h4 class=" mt-3 text-lg font-bold text-brand-500" x-text="enrollment.course_name"></h4>

                            </div>

                            <button type="button"
                                @click="activeEnrollmentId = enrollment.id; openModal('enrollmentStatus', enrollment)"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-[#1968b2] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#155b9d]">
                                <iconify-icon icon="solar:refresh-linear" class="text-base"></iconify-icon>
                                Enroll Status
                            </button>
                        </div>

                        {{-- Slot, Trainer & Progress Row --}}
                        <div class="grid grid-cols-1 gap-3 bg-slate-50/70 px-5 py-3.5 md:grid-cols-3">
                            <div class="flex items-start gap-2.5 rounded-xl bg-white p-3 ring-1 ring-slate-200/80">
                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#2ab2e0]/15 text-[#14799c]">
                                    <iconify-icon icon="solar:calendar-mark-bold-duotone" class="text-base"></iconify-icon>
                                </div>
                                <div class="min-w-0 text-xs">
                                    <p class="text-slate-400" x-text="'Slot • ' + enrollment.slot_name"></p>
                                    <p class="font-semibold text-brand-500"
                                        x-text="enrollment.slot_days + ' • ' + enrollment.slot_time"></p>
                                    <p class="text-slate-500" x-text="enrollment.room_or_link"></p>
                                </div>
                            </div>

                            <div class="flex items-start gap-2.5 rounded-xl bg-white p-3 ring-1 ring-slate-200/80">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-xs font-bold text-white"
                                    x-text="initials(enrollment.trainer_name)"></div>
                                <div class="min-w-0 text-xs">
                                    <p class="text-slate-400">Trainer / Assessor</p>
                                    <p class="truncate font-semibold text-brand-500" x-text="enrollment.trainer_name"></p>
                                    <p class="truncate text-slate-500" x-text="enrollment.trainer_email"></p>
                                </div>
                            </div>

                            <div class="flex flex-col justify-center rounded-xl bg-white p-3 ring-1 ring-slate-200/80">
                                <div class="mb-1.5 flex items-center justify-between text-xs font-semibold">
                                    <span class="text-slate-500" x-text="enrollment.stage"></span>
                                    <span class="text-brand-500" x-text="enrollment.progress + '%'"></span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-[#1968b2]"
                                        :style="'width: ' + enrollment.progress + '%'"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Expandable Course Workspace --}}
                        <div x-show="activeEnrollmentId === enrollment.id" x-cloak x-transition class="p-5">
                            <div class="mb-4 flex flex-wrap gap-2 border-b border-slate-200 pb-3">
                                <button type="button" @click="enrollmentTab = 'documents'"
                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                    :class="enrollmentTab === 'documents' ? 'bg-brand-500 text-white' :
                                        'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                    x-text="'Enrolment Documents (' + enrollment.documents.length + ')'"></button>
                                <button type="button" @click="enrollmentTab = 'requirements'"
                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                    :class="enrollmentTab === 'requirements' ? 'bg-brand-500 text-white' :
                                        'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                    x-text="'Course Requirements (' + enrollment.requirements.length + ')'"></button>
                            </div>

                            {{-- Tab: Enrolment Documents --}}
                            <div x-show="enrollmentTab === 'documents'" class="space-y-2.5">
                                <template x-for="docType in docTypes" :key="docType">
                                    <div
                                        class="flex flex-col gap-2 rounded-xl border border-slate-200 p-3.5 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#1968b2]/10 text-[#1968b2]">
                                                <iconify-icon icon="solar:document-text-bold-duotone"
                                                    class="text-lg"></iconify-icon>
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-brand-500" x-text="docType"></p>
                                                <p class="text-xs text-slate-500"
                                                    x-text="findDoc(enrollment, docType) ? (findDoc(enrollment, docType).file_name + ' • ' + findDoc(enrollment, docType).uploaded_at) : 'No file uploaded yet'">
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                                :class="findDoc(enrollment, docType) ? 'bg-[#70bf47]/15 text-[#49872b]' :
                                                    'bg-slate-100 text-slate-500'"
                                                x-text="findDoc(enrollment, docType) ? findDoc(enrollment, docType).status : 'Missing'"></span>
                                            <button type="button"
                                                @click="openModal('enrollmentDoc', enrollment, { docType })"
                                                class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-[#1968b2] transition hover:bg-[#1968b2]/5"
                                                x-text="findDoc(enrollment, docType) ? 'Replace' : 'Upload'"></button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Tab: Course Requirements --}}
                            <div x-show="enrollmentTab === 'requirements'" x-cloak class="space-y-2.5">
                                <template x-for="req in enrollment.requirements" :key="req.id">
                                    <div
                                        class="flex flex-col gap-2 rounded-xl border border-slate-200 p-3.5 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-brand-500">
                                                <span x-text="req.title"></span>
                                                <span x-show="req.required"
                                                    class="ml-1 text-xs font-medium text-[#eb1d26]">*Required</span>
                                            </p>
                                            <p class="text-xs text-slate-500"
                                                x-text="req.file_name || 'Awaiting admin upload'"></p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                                :class="req.status === 'Verified' ? 'bg-[#70bf47]/15 text-[#49872b]' :
                                                    'bg-[#e4ba70]/25 text-[#8a611c]'"
                                                x-text="req.status"></span>

                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>


        </div>

        <div x-show="modal === 'enrollmentStatus'" x-cloak @keydown.escape.window="closeModal()"
            class="fixed inset-0 z-[99999] flex items-center justify-center bg-brand-500/50 p-4 backdrop-blur-xs">

            <div @click.away="closeModal()" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900">

                {{-- Header --}}
                <div>
                    <h3 class="text-lg font-bold text-brand-500 dark:text-white">
                        Update Enrollment Status
                    </h3>

                    <p class="mt-1 text-xs text-slate-500"
                        x-text="targetEnrollment ? targetEnrollment.code + ' — ' + targetEnrollment.course_name : ''">
                    </p>
                </div>

                <div class="mt-5 space-y-4">

                    {{-- Enrollment Status --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Enrollment Status
                        </label>

                        <select x-model="draftEnrollmentStatus"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <option value="pending">Pending</option>
                            <option value="enrolled">Enrolled</option>
                            <option value="completed">Completed</option>
                            <option value="cancel">Cancel</option>
                            <option value="reject">Reject</option>
                        </select>
                    </div>

                    {{-- Additional Fields: Pending --}}
                    <div x-show="draftEnrollmentStatus === 'pending'" x-transition
                        class="space-y-4 rounded-xl border border-amber-200 bg-amber-50/50 p-4 dark:border-amber-900/50 dark:bg-amber-900/10">

                        <p class="text-xs font-bold uppercase tracking-wide text-amber-700 dark:text-amber-400">
                            Payment & Permission Details
                        </p>

                        {{-- Paid Amount --}}
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Paid Amount (AUD)
                            </label>

                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-500">
                                    $
                                </span>

                                <input type="number" x-model="paidAmount" min="0" step="0.01"
                                    placeholder="0.00"
                                    class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-8 pr-3 text-sm focus:border-[#1968b2] focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            </div>
                        </div>

                        {{-- Course Permission Role --}}
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Course Permission Role
                            </label>

                            <select x-model="coursePermissionRoleId"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#1968b2] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">

                                <option value="">Select Permission Role</option>

                                <template x-for="role in coursePermissionRoles" :key="role.id">
                                    <option :value="role.id" x-text="role.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4 dark:border-gray-800">
                        <button type="button" @click="closeModal()"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>

                        <button type="button" @click="saveEnrollmentStatus()"
                            class="rounded-lg bg-[#1968b2] px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#155b9d]">
                            Update
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <div x-show="modal === 'enrollmentDoc'" x-cloak @keydown.escape.window="closeModal()"
            class="fixed inset-0 z-[99999] flex items-center justify-center bg-brand-500/50 p-4 backdrop-blur-xs">
            <div @click.away="closeModal()" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-brand-500">Upload Enrolment Document</h3>
                <p class="mt-1 text-xs text-slate-500"
                    x-text="targetEnrollment ? targetEnrollment.code + ' — ' + targetEnrollment.course_name : ''"></p>
                <div class="mt-4 space-y-4">
                    <select x-model="selectedDocType"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <template x-for="docType in docTypes" :key="docType">
                            <option :value="docType" x-text="docType"></option>
                        </template>
                    </select>
                    <input type="file" x-ref="docInput" accept=".pdf,.jpg,.jpeg,.png"
                        class="block w-full rounded-lg border border-dashed border-slate-300 bg-slate-50 px-3 py-3 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#1968b2] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="closeModal()"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                        <button type="button" @click="saveEnrollmentDoc()"
                            class="rounded-lg bg-[#1968b2] px-4 py-2 text-sm font-semibold text-white">Upload</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

    @push('scripts')
        <script>
            function studentProfileDummy() {
                return {
                    activeEnrollmentId: 101,
                    enrollmentTab: 'documents',
                    showStudentInfo: false,
                    modal: null,
                    targetEnrollment: null,
                    draftEnrollmentStatus: 'enrolled',
                    selectedDocType: 'Enrolment Documents',
                    requirementTitle: '',
                    toastMessage: '',
                    showToast: false,
                    docTypes: [
                        'Enrolment Documents',
                        'Confirmation Letter',
                        'Signed Terms',
                        'Academic Transcript',
                        'Certificate',
                    ],
                    enrollments: [{
                        id: 101,
                        code: 'BSB50120',
                        course_name: 'Diploma of Business',
                        institution: 'Australian Institute of Business & Technology',
                        intake: 'Feb 2027',
                        status: 'enrolled',
                        payment_status: 'Deposit Paid',
                        stage: 'COE Issued',
                        progress: 75,
                        slot_name: 'Evening Cohort B',
                        slot_days: 'Tue & Thu',
                        slot_time: '6:00 PM – 9:00 PM AEST',
                        room_or_link: 'Room 4B / Zoom',
                        trainer_name: 'David Miller',
                        trainer_email: 'd.miller@example.edu.au',
                        documents: [{
                                type: 'Enrolment Documents',
                                file_name: 'Enrolment_Form_BSB50120.pdf',
                                uploaded_at: '15 Oct 2026',
                                status: 'Verified'
                            },
                            {
                                type: 'Confirmation Letter',
                                file_name: 'COE_9948271A.pdf',
                                uploaded_at: '18 Oct 2026',
                                status: 'Verified'
                            },
                        ],
                        requirements: [{
                                id: 1,
                                title: 'Passport Copy',
                                required: true,
                                file_name: 'Passport_Aarav.pdf',
                                status: 'Verified'
                            },
                            {
                                id: 2,
                                title: 'USI / English Evidence',
                                required: true,
                                file_name: null,
                                status: 'Missing'
                            },
                        ],
                        assessments: [{
                            id: 1,
                            title: 'LLN & Pre-Training Review',
                            submitted_at: '22 Oct 2026',
                            reviewer: 'Sarah Jenkins',
                            status: 'In Review'
                        }, ],
                    }],
                    initials(name) {
                        return (name || 'TR').split(' ').map(p => p[0]).join('').slice(0, 2).toUpperCase();
                    },
                    findDoc(enrollment, type) {
                        return enrollment.documents.find(d => d.type === type) || null;
                    },
                    pendingRequirementsCount(enrollment) {
                        return enrollment.requirements.filter(r => r.status !== 'Verified').length;
                    },
                    openModal(type, enrollment = null, extra = {}) {
                        this.targetEnrollment = enrollment;
                        if (enrollment) this.draftEnrollmentStatus = enrollment.status;
                        if (extra.docType) this.selectedDocType = extra.docType;
                        this.requirementTitle = extra.requirementTitle || '';
                        this.assessmentTitle = '';
                        this.modal = type;
                    },
                    closeModal() {
                        this.modal = null;
                    },

                    notify(msg) {
                        this.toastMessage = msg;
                        this.showToast = true;
                        setTimeout(() => this.showToast = false, 3000);
                    },
                };
            }
        </script>
    @endpush
@endsection
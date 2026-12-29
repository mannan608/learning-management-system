@extends('backend.layouts.app')

@section('content')
<div
    x-data="studentDetailsPage()"
    x-init="init()"
    class="space-y-6 pb-10"
>
    <!-- Toast Notification -->
    <div
        x-cloak
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 rounded-xl bg-[#182F5A] px-4 py-3 text-sm font-medium text-white shadow-xl"
    >
        <iconify-icon icon="lucide:check-circle-2" class="text-lg text-[#70bf47]"></iconify-icon>
        <span x-text="toast.message"></span>
    </div>

    <!-- Page Header / Student Summary Card -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="h-20 bg-gradient-to-r from-[#182F5A] via-[#1968b2] to-[#2ab2e0]"></div>
        <div class="px-5 pb-6 sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between -mt-10">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div
                        class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border-4 border-white bg-[#182F5A] text-2xl font-bold text-white shadow-md"
                        x-text="initials"
                    ></div>
                    <div class="pb-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-xl font-bold text-slate-900 sm:text-2xl" x-text="fullName"></h1>
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Active Student
                            </span>
                        </div>
                        <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-medium text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <iconify-icon icon="lucide:id-card" class="text-sm text-[#1968b2]"></iconify-icon>
                                <span x-text="form.student_id"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5" x-show="form.usi">
                                <iconify-icon icon="lucide:shield-check" class="text-sm text-[#1968b2]"></iconify-icon>
                                USI: <span class="font-semibold text-slate-700" x-text="form.usi"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <iconify-icon icon="lucide:mail" class="text-sm text-[#1968b2]"></iconify-icon>
                                <span x-text="form.user.email"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5" x-show="form.mobile_phone">
                                <iconify-icon icon="lucide:phone" class="text-sm text-[#1968b2]"></iconify-icon>
                                <span x-text="(form.mobile_phone_country ? form.mobile_phone_country + ' ' : '') + form.mobile_phone"></span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Jump Buttons -->
                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        <iconify-icon icon="lucide:calendar" class="text-sm text-slate-400"></iconify-icon>
                        DOB: <span x-text="formatDate(form.date_of_birth)"></span>
                    </span>
                </div>
            </div>

            <!-- Section Anchor Tabs -->
            <div class="mt-6 flex gap-2 overflow-x-auto border-t border-slate-100 pt-4">
                <template x-for="section in sections" :key="section.key">
                    <a
                        :href="'#section-' + section.key"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition"
                        :class="editingSection === section.key
                            ? 'border-[#1968b2] bg-[#1968b2]/10 text-[#1968b2]'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                    >
                        <iconify-icon :icon="section.icon" class="text-sm"></iconify-icon>
                        <span x-text="section.label"></span>
                    </a>
                </template>
            </div>
        </div>
    </div>

    <!-- All Sections -->
    <div class="space-y-5">
        <template x-for="section in sections" :key="section.key">
            <section
                :id="'section-' + section.key"
                class="scroll-mt-6 overflow-hidden rounded-2xl border bg-white shadow-sm transition"
                :class="editingSection === section.key ? 'border-[#1968b2] ring-4 ring-[#1968b2]/10' : 'border-slate-200'"
            >
                <!-- Section Header -->
                <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl transition"
                            :class="editingSection === section.key ? 'bg-[#1968b2] text-white' : 'bg-[#1968b2]/10 text-[#1968b2]'"
                        >
                            <iconify-icon :icon="section.icon" class="text-lg"></iconify-icon>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900" x-text="section.label"></h2>
                            <p class="text-xs text-slate-500" x-text="section.description"></p>
                        </div>
                    </div>

                    <!-- Edit Trigger Button -->
                    <div class="flex items-center gap-2">
                        <template x-if="editingSection !== section.key">
                            <button
                                type="button"
                                @click="startEdit(section.key)"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#182F5A] shadow-xs transition hover:border-[#1968b2] hover:bg-[#1968b2] hover:text-white"
                            >
                                <iconify-icon icon="lucide:pencil" class="text-sm"></iconify-icon>
                                Edit Section
                            </button>
                        </template>
                        <template x-if="editingSection === section.key">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                <iconify-icon icon="lucide:edit-3" class="text-xs"></iconify-icon>
                                Editing Mode
                            </span>
                        </template>
                    </div>
                </div>

                <!-- VIEW MODE -->
                <div x-show="editingSection !== section.key" class="p-5 sm:p-6">
                    <dl class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="field in visibleFields(section.key, form)" :key="field.key">
                            <div
                                class="rounded-xl border border-slate-100 bg-slate-50/50 px-3.5 py-2.5"
                                :class="field.full ? 'sm:col-span-2 lg:col-span-3' : ''"
                            >
                                <dt class="flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    <span x-text="field.label"></span>
                                </dt>
                                <dd class="mt-1 text-sm font-medium text-slate-800">
                                    <!-- Boolean Badge -->
                                    <template x-if="field.type === 'checkbox' || typeof getValue(form, field.key) === 'boolean'">
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                            :class="getValue(form, field.key)
                                                ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20'
                                                : 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/10'"
                                        >
                                            <iconify-icon
                                                :icon="getValue(form, field.key) ? 'lucide:check' : 'lucide:minus'"
                                                class="text-xs"
                                            ></iconify-icon>
                                            <span x-text="getValue(form, field.key) ? 'Yes' : 'No'"></span>
                                        </span>
                                    </template>

                                    <!-- Regular Text / Formatted Value -->
                                    <template x-if="field.type !== 'checkbox' && typeof getValue(form, field.key) !== 'boolean'">
                                        <span
                                            :class="isEmpty(getValue(form, field.key)) ? 'italic text-slate-400 font-normal' : 'capitalize-first'"
                                            x-text="displayValue(field, form)"
                                        ></span>
                                    </template>
                                </dd>
                            </div>
                        </template>
                    </dl>
                </div>

                <!-- EDIT MODE (FORM) -->
                <form
                    x-show="editingSection === section.key"
                    x-cloak
                    @submit.prevent="submitSection(section.key)"
                >
                    <div class="p-5 sm:p-6">
                        <div class="grid grid-cols-1 gap-x-5 gap-y-5 sm:grid-cols-2">
                            <template x-for="field in visibleFields(section.key, draft)" :key="field.key">
                                <div :class="field.full ? 'sm:col-span-2' : ''">
                                    <label class="mb-1.5 flex items-center gap-1 text-xs font-semibold text-slate-700">
                                        <span x-text="field.label"></span>
                                        <span x-show="field.required" class="text-rose-500">*</span>
                                        <span x-show="field.readonly" class="ml-auto inline-flex items-center gap-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-500">
                                            <iconify-icon icon="lucide:lock" class="text-[10px]"></iconify-icon>
                                            Read-only
                                        </span>
                                    </label>

                                    <!-- Select -->
                                    <template x-if="field.type === 'select'">
                                        <div class="relative">
                                            <select
                                                :value="getValue(draft, field.key) ?? ''"
                                                @change="setValue(draft, field.key, $event.target.value)"
                                                :required="field.required || false"
                                                :disabled="field.readonly || false"
                                                class="w-full appearance-none rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 pr-10 text-sm text-slate-800 outline-none transition focus:border-[#1968b2] focus:ring-4 focus:ring-[#1968b2]/10 disabled:bg-slate-100 disabled:text-slate-500"
                                            >
                                                <option value="">Select an option</option>
                                                <template x-for="option in field.options" :key="optionValue(option)">
                                                    <option
                                                        :value="optionValue(option)"
                                                        :selected="String(getValue(draft, field.key) ?? '') === String(optionValue(option))"
                                                        x-text="optionLabel(option)"
                                                    ></option>
                                                </template>
                                            </select>
                                            <iconify-icon icon="lucide:chevron-down" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-base text-slate-400"></iconify-icon>
                                        </div>
                                    </template>

                                    <!-- Radio Group -->
                                    <template x-if="field.type === 'radio'">
                                        <div class="flex flex-wrap gap-2.5">
                                            <template x-for="option in field.options" :key="String(optionValue(option))">
                                                <label
                                                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3.5 py-2.5 text-sm font-medium transition"
                                                    :class="String(getValue(draft, field.key)) === String(optionValue(option))
                                                        ? 'border-[#1968b2] bg-[#1968b2]/5 text-[#182F5A]'
                                                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                                                >
                                                    <input
                                                        type="radio"
                                                        :name="section.key + '_' + field.key"
                                                        :value="optionValue(option)"
                                                        :checked="String(getValue(draft, field.key)) === String(optionValue(option))"
                                                        @change="setValue(draft, field.key, optionValue(option))"
                                                        class="h-4 w-4 border-slate-300 text-[#1968b2] focus:ring-[#1968b2]"
                                                    >
                                                    <span class="capitalize" x-text="optionLabel(option)"></span>
                                                </label>
                                            </template>
                                        </div>
                                    </template>

                                    <!-- Checkbox -->
                                    <template x-if="field.type === 'checkbox'">
                                        <label
                                            class="flex min-h-[42px] cursor-pointer items-center gap-3 rounded-xl border px-3.5 py-2.5 transition"
                                            :class="Boolean(getValue(draft, field.key))
                                                ? 'border-[#1968b2] bg-[#1968b2]/5'
                                                : 'border-slate-200 bg-slate-50/60 hover:bg-slate-50'"
                                        >
                                            <input
                                                type="checkbox"
                                                :checked="Boolean(getValue(draft, field.key))"
                                                @change="setValue(draft, field.key, $event.target.checked)"
                                                class="h-4 w-4 rounded border-slate-300 text-[#1968b2] focus:ring-[#1968b2]"
                                            >
                                            <span class="text-sm font-medium text-slate-700" x-text="field.checkboxLabel || 'Yes'"></span>
                                        </label>
                                    </template>

                                    <!-- Textarea -->
                                    <template x-if="field.type === 'textarea'">
                                        <textarea
                                            :value="getValue(draft, field.key) ?? ''"
                                            @input="setValue(draft, field.key, $event.target.value)"
                                            :placeholder="field.placeholder || 'Enter ' + field.label.toLowerCase()"
                                            :required="field.required || false"
                                            rows="3"
                                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#1968b2] focus:ring-4 focus:ring-[#1968b2]/10"
                                        ></textarea>
                                    </template>

                                    <!-- Standard Inputs -->
                                    <template x-if="!['select', 'radio', 'checkbox', 'textarea'].includes(field.type)">
                                        <input
                                            :type="field.type || 'text'"
                                            :value="getValue(draft, field.key) ?? ''"
                                            @input="setValue(draft, field.key, $event.target.value)"
                                            :placeholder="field.placeholder || 'Enter ' + field.label.toLowerCase()"
                                            :required="field.required || false"
                                            :readonly="field.readonly || false"
                                            :disabled="field.readonly || false"
                                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#1968b2] focus:ring-4 focus:ring-[#1968b2]/10 read-only:bg-slate-100 read-only:text-slate-500 disabled:bg-slate-100"
                                        >
                                    </template>

                                    <p x-show="field.help" class="mt-1.5 flex items-center gap-1 text-xs text-slate-400">
                                        <iconify-icon icon="lucide:info" class="text-xs"></iconify-icon>
                                        <span x-text="field.help"></span>
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <p class="flex items-center gap-1.5 text-xs text-slate-500">
                            <iconify-icon icon="lucide:shield-check" class="text-sm text-[#70bf47]"></iconify-icon>
                            Changes are saved locally for preview (no backend connected).
                        </p>
                        <div class="flex flex-col-reverse gap-2 sm:flex-row">
                            <button
                                type="button"
                                @click="cancelEdit()"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                            >
                                <iconify-icon icon="lucide:x" class="text-base"></iconify-icon>
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1968b2] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#155b9d] focus:outline-none focus:ring-4 focus:ring-[#1968b2]/25"
                            >
                                <iconify-icon icon="lucide:save" class="text-base"></iconify-icon>
                                Submit Update
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </template>
    </div>
</div>

@push('scripts')
<script>
    function studentDetailsPage() {
        const initial = {
            id: 3,
            user_id: 6,
            student_id: 'STU-000003',
            date_of_birth: '1998-09-03',
            usi: 'THOMAS123',
            alternate_email: '',
            home_phone_country: '+61',
            home_phone: '',
            work_phone_country: '+61',
            work_phone: '',
            mobile_phone_country: '+61',
            mobile_phone: '9678895186',
            title: 'Mr',
            first_name: 'Thomas',
            middle_name: '',
            last_name: 'Brown',
            name_commonly_known_as: '',
            gender: 'male',
            country_of_birth: 'Australia',
            city_of_birth: '',
            indigenous_status: '',
            citizenship_status: 'Australian Citizen',
            main_language_spoken_at_home: 'English',
            has_disability: false,
            disability_description: '',
            residential_unit_no: '',
            residential_building_name: '',
            residential_street_no: '12',
            residential_street_name: 'King Street',
            residential_city: 'Sydney',
            residential_state: 'NSW',
            residential_post_code: '2000',
            residential_country: 'Australia',
            postal_same_as_residential: true,
            postal_unit_no: '',
            postal_building_name: '',
            postal_street_no: '',
            postal_street_name: '',
            postal_po_box: '',
            postal_city: '',
            postal_state: '',
            postal_post_code: '',
            postal_country: '',
            attending_secondary_school: false,
            school_type: '',
            highest_school_level: 'Year 12',
            school_completion_year: '2016',
            qualifications_completed: '',
            employment_status: 'Employed',
            industry: '',
            occupation_category: '',
            reason_for_course: '',
            ncver_consent: true,
            user: {
                id: 6,
                name: 'Thomas Brown',
                email: 'thomas.brown@example.com',
                phone: '9678895186'
            }
        };

        return {
            form: JSON.parse(JSON.stringify(initial)),
            draft: JSON.parse(JSON.stringify(initial)),
            editingSection: null,
            toast: { show: false, message: '' },
            toastTimer: null,

            sections: [
                { key: 'identity', label: 'Identity & Demographics', description: 'Personal details, USI, birth & citizenship information', icon: 'lucide:user-round-check' },
                { key: 'contact', label: 'Contact & Account', description: 'Email addresses and phone numbers', icon: 'lucide:contact-round' },
                { key: 'residential', label: 'Residential Address', description: 'Current home street address', icon: 'lucide:house' },
                { key: 'postal', label: 'Postal Address', description: 'Mailing address and PO Box details', icon: 'lucide:mail-open' },
                { key: 'education', label: 'Education & Employment', description: 'Schooling, work status & NCVER consent', icon: 'lucide:graduation-cap' }
            ],

            fields: {
                identity: [
                    { key: 'student_id', label: 'Student ID', readonly: true },
                    { key: 'user_id', label: 'User ID', type: 'number', readonly: true },
                    { key: 'title', label: 'Title', type: 'select', options: ['Mr', 'Mrs', 'Ms', 'Miss', 'Dr', 'Prof'] },
                    { key: 'first_name', label: 'First Name', required: true },
                    { key: 'middle_name', label: 'Middle Name' },
                    { key: 'last_name', label: 'Last Name', required: true },
                    { key: 'name_commonly_known_as', label: 'Preferred / Known Name' },
                    { key: 'gender', label: 'Gender', type: 'radio', options: ['male', 'female', 'non-binary', 'other'] },
                    { key: 'date_of_birth', label: 'Date of Birth', type: 'date' },
                    { key: 'usi', label: 'Unique Student Identifier (USI)', help: 'Enter the student’s 10-character USI.' },
                    { key: 'country_of_birth', label: 'Country of Birth' },
                    { key: 'city_of_birth', label: 'City of Birth' },
                    { key: 'indigenous_status', label: 'Indigenous Status', type: 'select', options: ['Aboriginal', 'Torres Strait Islander', 'Both Aboriginal and Torres Strait Islander', 'Neither', 'Prefer not to say'] },
                    { key: 'citizenship_status', label: 'Citizenship Status', type: 'select', options: ['Australian Citizen', 'Permanent Resident', 'New Zealand Citizen', 'Temporary Visa', 'Other'] },
                    { key: 'main_language_spoken_at_home', label: 'Main Language Spoken at Home' },
                    { key: 'has_disability', label: 'Disability', type: 'checkbox', checkboxLabel: 'Student has a disability' },
                    { key: 'disability_description', label: 'Disability Description', type: 'textarea', full: true, showWhen: (data) => Boolean(data.has_disability) }
                ],

                contact: [
                    { key: 'user.id', label: 'Account User ID', type: 'number', readonly: true },
                    { key: 'user.email', label: 'Account Email', type: 'email', required: true },
                    { key: 'alternate_email', label: 'Alternate Email', type: 'email' },
                    { key: 'user.phone', label: 'Account Phone', type: 'tel' },
                    { key: 'mobile_phone_country', label: 'Mobile Country Code', placeholder: 'e.g. +61' },
                    { key: 'mobile_phone', label: 'Mobile Phone', type: 'tel' },
                    { key: 'home_phone_country', label: 'Home Country Code', placeholder: 'e.g. +61' },
                    { key: 'home_phone', label: 'Home Phone', type: 'tel' },
                    { key: 'work_phone_country', label: 'Work Country Code', placeholder: 'e.g. +61' },
                    { key: 'work_phone', label: 'Work Phone', type: 'tel' }
                ],

                residential: [
                    { key: 'residential_unit_no', label: 'Unit / Apartment Number' },
                    { key: 'residential_building_name', label: 'Building Name' },
                    { key: 'residential_street_no', label: 'Street Number' },
                    { key: 'residential_street_name', label: 'Street Name' },
                    { key: 'residential_city', label: 'City / Suburb', required: true },
                    { key: 'residential_state', label: 'State / Province' },
                    { key: 'residential_post_code', label: 'Post Code' },
                    { key: 'residential_country', label: 'Country', type: 'select', options: ['Australia', 'Bangladesh', 'New Zealand', 'United Kingdom', 'United States', 'Other'], required: true }
                ],

                postal: [
                    { key: 'postal_same_as_residential', label: 'Same as Residential Address', type: 'checkbox', checkboxLabel: 'Yes, use residential address for mail', full: true },
                    { key: 'postal_unit_no', label: 'Unit / Apartment Number', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_building_name', label: 'Building Name', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_street_no', label: 'Street Number', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_street_name', label: 'Street Name', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_po_box', label: 'PO Box', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_city', label: 'City / Suburb', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_state', label: 'State / Province', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_post_code', label: 'Post Code', showWhen: (data) => !data.postal_same_as_residential },
                    { key: 'postal_country', label: 'Country', type: 'select', options: ['Australia', 'Bangladesh', 'New Zealand', 'United Kingdom', 'United States', 'Other'], showWhen: (data) => !data.postal_same_as_residential }
                ],

                education: [
                    { key: 'attending_secondary_school', label: 'Currently Attending Secondary School', type: 'radio', options: [{ value: true, label: 'Yes' }, { value: false, label: 'No' }] },
                    { key: 'school_type', label: 'School Type', type: 'select', options: ['Government', 'Catholic', 'Independent', 'Other', 'Not applicable'] },
                    { key: 'highest_school_level', label: 'Highest School Level Completed', type: 'select', options: ['Year 10', 'Year 11', 'Year 12', 'Other'] },
                    { key: 'school_completion_year', label: 'School Completion Year', type: 'number' },
                    { key: 'qualifications_completed', label: 'Qualifications Completed', type: 'textarea', full: true },
                    { key: 'employment_status', label: 'Employment Status', type: 'select', options: ['Employed', 'Self-employed', 'Unemployed', 'Not in the labour force', 'Not stated'] },
                    { key: 'industry', label: 'Industry' },
                    { key: 'occupation_category', label: 'Occupation Category', type: 'select', options: ['Managers', 'Professionals', 'Technicians and Trades Workers', 'Community and Personal Service Workers', 'Clerical and Administrative Workers', 'Sales Workers', 'Machinery Operators and Drivers', 'Labourers', 'Other'] },
                    { key: 'reason_for_course', label: 'Main Reason for Undertaking the Course', type: 'select', options: ['To get a job', 'To develop my existing business', 'To start my own business', 'To try a different career', 'To get a better job or promotion', 'For personal interest or self-development', 'Other'], full: true },
                    { key: 'ncver_consent', label: 'NCVER Consent', type: 'checkbox', checkboxLabel: 'I consent to the collection and use of my information by NCVER', full: true }
                ]
            },

            get fullName() {
                return [this.form.title, this.form.first_name, this.form.middle_name, this.form.last_name]
                    .filter(Boolean).join(' ') || this.form.user.name;
            },

            get initials() {
                return ((this.form.first_name?.[0] || '') + (this.form.last_name?.[0] || '')).toUpperCase() || 'ST';
            },

            init() {
                this.draft = JSON.parse(JSON.stringify(this.form));
            },

            visibleFields(sectionKey, data) {
                return (this.fields[sectionKey] || []).filter(field => {
                    return typeof field.showWhen === 'function' ? field.showWhen(data) : true;
                });
            },

            startEdit(sectionKey) {
                this.draft = JSON.parse(JSON.stringify(this.form));
                this.editingSection = sectionKey;
            },

            cancelEdit() {
                this.draft = JSON.parse(JSON.stringify(this.form));
                this.editingSection = null;
            },

            submitSection(sectionKey) {
                this.form = JSON.parse(JSON.stringify(this.draft));
                this.editingSection = null;
                const section = this.sections.find(s => s.key === sectionKey);
                this.showToast((section?.label || 'Section') + ' updated successfully.');
            },

            optionValue(option) {
                return typeof option === 'object' && option !== null ? option.value : option;
            },

            optionLabel(option) {
                return typeof option === 'object' && option !== null ? option.label : option;
            },

            getValue(object, path) {
                return path.split('.').reduce((value, key) => value?.[key], object);
            },

            setValue(object, path, value) {
                const keys = path.split('.');
                const lastKey = keys.pop();
                const target = keys.reduce((current, key) => {
                    if (!current[key]) current[key] = {};
                    return current[key];
                }, object);
                target[lastKey] = value;
            },

            isEmpty(value) {
                return value === null || value === undefined || value === '';
            },

            displayValue(field, data) {
                const val = this.getValue(data, field.key);
                if (this.isEmpty(val)) return 'Not provided';
                if (field.type === 'date') return this.formatDate(val);
                if (field.type === 'radio') {
                    const match = (field.options || []).find(o => String(this.optionValue(o)) === String(val));
                    return match ? this.optionLabel(match) : val;
                }
                return val;
            },

            formatDate(dateStr) {
                if (!dateStr) return 'Not provided';
                const date = new Date(dateStr + 'T00:00:00');
                return isNaN(date) ? dateStr : date.toLocaleDateString('en-AU', { day: '2-digit', month: 'short', year: 'numeric' });
            },

            showToast(message) {
                this.toast.message = message;
                this.toast.show = true;
                clearTimeout(this.toastTimer);
                this.toastTimer = setTimeout(() => {
                    this.toast.show = false;
                }, 2800);
            }
        };
    }
</script>
@endpush
@endsection
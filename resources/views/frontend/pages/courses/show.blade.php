@extends('frontend.layouts.app')

@section('content')
    <div
        x-data="{
            activeTab: 'modules',
            selectedSlot: 'sat-dec-19',
            seatQty: 1,
            openFaq: 1,
            slots: {
                'sat-dec-19': {
                    label: 'Sat, 19 Dec • 9:00 AM – 2:30 PM',
                    venue: 'Sydney CBD Training Center',
                    address: 'Level 4, 210 George Street, Sydney NSW',
                    spots: '4 spots left',
                    urgent: true,
                    price: 135
                },
                'mon-dec-21': {
                    label: 'Mon, 21 Dec • 9:30 AM – 3:00 PM',
                    venue: 'Parramatta Medical Hub',
                    address: 'Suite 12, 85 Macquarie St, Parramatta NSW',
                    spots: '7 spots open',
                    urgent: false,
                    price: 135
                },
                'wed-dec-23': {
                    label: 'Wed, 23 Dec • 5:30 PM – 8:30 PM (Evening)',
                    venue: 'Melbourne Central Campus',
                    address: '340 Collins Street, Melbourne VIC',
                    spots: '3 spots left',
                    urgent: true,
                    price: 135
                }
            },
            faqs: [
                {
                    id: 1,
                    q: 'How long does the online pre-study take to complete?',
                    a: 'Most learners complete the self-paced online theory in 2.5 to 3.5 hours. Your progress saves automatically, so you can pause and resume on your phone, tablet, or laptop anytime before your practical session.'
                },
                {
                    id: 2,
                    q: 'When will I receive my HLTAID011 certificate?',
                    a: 'Upon successfully completing the online theory and hands-on practical assessment, your nationally recognised PDF Statement of Attainment is emailed to you on the same day—ready to share with your employer.'
                },
                {
                    id: 3,
                    q: 'What is the difference between HLTAID011 and HLTAID009?',
                    a: 'HLTAID011 (Provide First Aid) includes HLTAID009 (Provide CPR) plus comprehensive emergency response skills for bleeding, burns, fractures, asthma, anaphylaxis, and medical conditions. HLTAID011 is valid for 3 years, while the CPR component should be refreshed annually.'
                },
                {
                    id: 4,
                    q: 'Can I reschedule my class date if something comes up?',
                    a: 'Yes. You can transfer to another upcoming session at no extra cost up to 24 hours before your scheduled start time through your student portal or by contacting our support team.'
                }
            ],
            get totalPrice() {
                return (this.slots[this.selectedSlot].price * this.seatQty).toFixed(2);
            }
        }"
        class="min-h-screen w-full bg-slate-50 pb-24 text-slate-800"
    >
        <!-- TOP COURSE HEADER BANNER -->
        <section class="relative overflow-hidden bg-[#182F5A] pt-10 pb-14 text-white lg:pt-14 lg:pb-16">
            <!-- Subtle Background Glows -->
            <div class="pointer-events-none absolute -top-32 right-0 h-96 w-96 rounded-full bg-[#2ab2e0]/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-10 h-80 w-80 rounded-full bg-[#1968b2]/30 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb -->
                <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-300">
                    <a href="#" class="transition hover:text-[#2ab2e0]">Home</a>
                    <iconify-icon icon="lucide:chevron-right" class="text-slate-500"></iconify-icon>
                    <a href="#courses" class="transition hover:text-[#2ab2e0]">Courses</a>
                    <iconify-icon icon="lucide:chevron-right" class="text-slate-500"></iconify-icon>
                    <span class="text-white">HLTAID011 — Provide First Aid &amp; CPR</span>
                </nav>

                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#1968b2] px-3 py-1 text-xs font-bold uppercase tracking-wider text-white">
                                <iconify-icon icon="lucide:shield-check" class="text-sm text-[#2ab2e0]"></iconify-icon>
                                HLTAID011
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#70bf47]/40 bg-[#70bf47]/15 px-3 py-1 text-xs font-semibold text-[#9ee079]">
                                <iconify-icon icon="lucide:award" class="text-sm"></iconify-icon>
                                Nationally Recognised Training
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full border border-[#e4ba70]/40 bg-[#e4ba70]/15 px-3 py-1 text-xs font-semibold text-[#e4ba70]">
                                <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                Most Popular Workplace Course
                            </span>
                        </div>

                        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Provide First Aid &amp; CPR
                        </h1>

                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                            Build practical emergency response confidence for workplaces, community clubs, and everyday life. Complete short online theory before class, then train in realistic scenarios with experienced paramedics.
                        </p>

                        <!-- Key Course Highlights Strip -->
                        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#2ab2e0]">
                                    <iconify-icon icon="lucide:clock" class="text-sm"></iconify-icon>
                                    Duration
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-white">Online + 5.5 Hrs</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#70bf47]">
                                    <iconify-icon icon="lucide:calendar-check" class="text-sm"></iconify-icon>
                                    Validity
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-white">3 Yrs (CPR 1 Yr)</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#e4ba70]">
                                    <iconify-icon icon="lucide:file-badge-2" class="text-sm"></iconify-icon>
                                    Certificate
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-white">Same-Day PDF</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-300">
                                    <iconify-icon icon="lucide:tag" class="text-sm"></iconify-icon>
                                    Course Fee
                                </div>
                                <p class="mt-1.5 text-base font-extrabold text-white">$135 AUD</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Anchor Navigation Card (Desktop) -->
                    <div class="hidden rounded-2xl border border-white/15 bg-white/5 p-5 backdrop-blur-md lg:col-span-4 lg:block">
                        <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#2ab2e0]">
                            <iconify-icon icon="lucide:compass" class="text-sm"></iconify-icon>
                            On This Page
                        </p>
                        <ul class="mt-3 space-y-1 text-sm font-medium text-slate-200">
                            <li>
                                <a href="#syllabus" class="group flex items-center justify-between rounded-xl px-3 py-2.5 transition hover:bg-white/10 hover:text-white">
                                    <span>Syllabus &amp; Practical Skills</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-[#2ab2e0]"></iconify-icon>
                                </a>
                            </li>
                            <li>
                                <a href="#requirements" class="group flex items-center justify-between rounded-xl px-3 py-2.5 transition hover:bg-white/10 hover:text-white">
                                    <span>Inclusions &amp; Requirements</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-[#2ab2e0]"></iconify-icon>
                                </a>
                            </li>
                            <li>
                                <a href="#sessions" class="group flex items-center justify-between rounded-xl px-3 py-2.5 transition hover:bg-white/10 hover:text-white">
                                    <span>Upcoming Class Dates</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-[#2ab2e0]"></iconify-icon>
                                </a>
                            </li>
                            <li>
                                <a href="#faq" class="group flex items-center justify-between rounded-xl px-3 py-2.5 transition hover:bg-white/10 hover:text-white">
                                    <span>Student FAQs</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-[#2ab2e0]"></iconify-icon>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- MAIN 12-COLUMN CONTENT GRID -->
        <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- LEFT 8 COLUMNS: DETAILED COURSE INFORMATION -->
                <div class="space-y-8 lg:col-span-8">

                    <!-- SYLLABUS & LEARNING TABS -->
                    <section id="syllabus" class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-end">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#1968b2]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#1968b2]">
                                    <iconify-icon icon="lucide:book-open" class="text-xs"></iconify-icon>
                                    Course Curriculum
                                </span>
                                <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#182F5A]">
                                    What You Will Learn &amp; Practice
                                </h2>
                            </div>
                        </div>

                        <!-- Interactive Tabs -->
                        <div class="mt-6 inline-flex flex-wrap gap-1 rounded-2xl border border-slate-200/80 bg-slate-100/80 p-1">
                            <button
                                type="button"
                                @click="activeTab = 'modules'"
                                :class="activeTab === 'modules' ? 'bg-white text-[#182F5A] shadow-sm' : 'text-slate-600 hover:text-[#182F5A]'"
                                class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition sm:text-sm">
                                <iconify-icon icon="lucide:layers" class="text-sm"></iconify-icon>
                                Practical Modules (4)
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'online'"
                                :class="activeTab === 'online' ? 'bg-white text-[#182F5A] shadow-sm' : 'text-slate-600 hover:text-[#182F5A]'"
                                class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition sm:text-sm">
                                <iconify-icon icon="lucide:laptop" class="text-sm"></iconify-icon>
                                Online Pre-Study
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'assessment'"
                                :class="activeTab === 'assessment' ? 'bg-white text-[#182F5A] shadow-sm' : 'text-slate-600 hover:text-[#182F5A]'"
                                class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition sm:text-sm">
                                <iconify-icon icon="lucide:clipboard-check" class="text-sm"></iconify-icon>
                                Assessment &amp; Cert
                            </button>
                        </div>

                        <!-- Tab 1: Practical Modules -->
                        <div x-show="activeTab === 'modules'" x-transition class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="group rounded-2xl border border-slate-200/80 bg-slate-50/50 p-5 transition hover:border-[#1968b2]/40 hover:bg-white hover:shadow-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1968b2]/10 text-[#1968b2]">
                                        <iconify-icon icon="lucide:heart-pulse" class="text-xl"></iconify-icon>
                                    </div>
                                    <span class="rounded-full bg-[#1968b2]/10 px-2.5 py-0.5 text-[11px] font-bold text-[#1968b2]">Hands-On</span>
                                </div>
                                <h3 class="mt-3.5 text-sm font-bold text-[#182F5A] sm:text-base">CPR &amp; Defibrillator (AED)</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Perform continuous chest compressions on adult, child, and infant manikins, deliver rescue breaths safely, and operate an AED.
                                </p>
                            </div>

                            <div class="group rounded-2xl border border-slate-200/80 bg-slate-50/50 p-5 transition hover:border-[#1968b2]/40 hover:bg-white hover:shadow-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2ab2e0]/15 text-[#155b9d]">
                                        <iconify-icon icon="lucide:wind" class="text-xl"></iconify-icon>
                                    </div>
                                    <span class="rounded-full bg-[#2ab2e0]/15 px-2.5 py-0.5 text-[11px] font-bold text-[#155b9d]">Hands-On</span>
                                </div>
                                <h3 class="mt-3.5 text-sm font-bold text-[#182F5A] sm:text-base">Airway &amp; Choking Care</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Recognize mild versus severe airway blockages and apply back blows and chest thrusts accurately across age groups.
                                </p>
                            </div>

                            <div class="group rounded-2xl border border-slate-200/80 bg-slate-50/50 p-5 transition hover:border-[#1968b2]/40 hover:bg-white hover:shadow-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#70bf47]/15 text-[#498d26]">
                                        <iconify-icon icon="lucide:bandage" class="text-xl"></iconify-icon>
                                    </div>
                                    <span class="rounded-full bg-[#70bf47]/15 px-2.5 py-0.5 text-[11px] font-bold text-[#498d26]">Scenario</span>
                                </div>
                                <h3 class="mt-3.5 text-sm font-bold text-[#182F5A] sm:text-base">Bleeding, Burns &amp; Fractures</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Apply direct pressure, tourniquets, and bandages for severe bleeding; manage thermal/chemical burns, sprains, and shock positions.
                                </p>
                            </div>

                            <div class="group rounded-2xl border border-slate-200/80 bg-slate-50/50 p-5 transition hover:border-[#1968b2]/40 hover:bg-white hover:shadow-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e4ba70]/25 text-[#8a6523]">
                                        <iconify-icon icon="lucide:syringe" class="text-xl"></iconify-icon>
                                    </div>
                                    <span class="rounded-full bg-[#e4ba70]/25 px-2.5 py-0.5 text-[11px] font-bold text-[#8a6523]">Action Plans</span>
                                </div>
                                <h3 class="mt-3.5 text-sm font-bold text-[#182F5A] sm:text-base">Asthma &amp; Anaphylaxis</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Administer asthma reliever puffers with spacers and practice EpiPen trainers for severe allergies, seizures, chest pain, and stroke.
                                </p>
                            </div>
                        </div>

                        <!-- Tab 2: Online Pre-Study -->
                        <div x-show="activeTab === 'online'" x-transition style="display: none;" class="mt-6 rounded-2xl border border-[#2ab2e0]/30 bg-[#2ab2e0]/5 p-6">
                            <h3 class="text-base font-extrabold text-[#182F5A]">Self-Paced Online Theory Before Class</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Complete interactive digital modules from your phone, tablet, or laptop before attending your practical workshop. Most students finish in roughly 2.5 to 3.5 hours at their own pace.
                            </p>
                            <ul class="mt-5 space-y-3 text-sm font-medium text-slate-700">
                                <li class="flex items-center gap-3">
                                    <iconify-icon icon="lucide:check-circle-2" class="shrink-0 text-lg text-[#1968b2]"></iconify-icon>
                                    <span>Instant portal login emailed immediately after booking</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <iconify-icon icon="lucide:check-circle-2" class="shrink-0 text-lg text-[#1968b2]"></iconify-icon>
                                    <span>Save progress anytime and resume seamlessly on any device</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <iconify-icon icon="lucide:check-circle-2" class="shrink-0 text-lg text-[#1968b2]"></iconify-icon>
                                    <span>Short knowledge checks prepare you for hands-on practice</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Tab 3: Assessment & Certification -->
                        <div x-show="activeTab === 'assessment'" x-transition style="display: none;" class="mt-6 rounded-2xl border border-[#70bf47]/30 bg-[#70bf47]/5 p-6">
                            <h3 class="text-base font-extrabold text-[#182F5A]">Practical Observation &amp; Same-Day Certificate</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Assessment takes place naturally during your practical session through guided emergency scenarios—including 2 minutes of uninterrupted CPR on an adult manikin placed on the floor.
                            </p>
                            <ul class="mt-5 space-y-3 text-sm font-medium text-slate-700">
                                <li class="flex items-center gap-3">
                                    <iconify-icon icon="lucide:check-circle-2" class="shrink-0 text-lg text-[#70bf47]"></iconify-icon>
                                    <span>Statement of Attainment issued digitally on the same day</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <iconify-icon icon="lucide:check-circle-2" class="shrink-0 text-lg text-[#70bf47]"></iconify-icon>
                                    <span>Recorded directly to your Unique Student Identifier (USI)</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <iconify-icon icon="lucide:check-circle-2" class="shrink-0 text-lg text-[#70bf47]"></iconify-icon>
                                    <span>HLTAID011 valid for 3 years; annual CPR refresher recommended every 12 months</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- ENTRY REQUIREMENTS & WHAT IS INCLUDED -->
                    <section id="requirements" class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#70bf47]/15 text-[#498d26]">
                                    <iconify-icon icon="lucide:package-check" class="text-xl"></iconify-icon>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#498d26]">Included in Fee</span>
                                    <h3 class="text-base font-extrabold text-[#182F5A]">Everything Provided in Class</h3>
                                </div>
                            </div>
                            <ul class="mt-5 space-y-3 text-sm text-slate-600">
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:check" class="mt-0.5 shrink-0 text-base text-[#70bf47]"></iconify-icon>
                                    <span>Individual CPR manikins, AED trainers &amp; bandage kits</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:check" class="mt-0.5 shrink-0 text-base text-[#70bf47]"></iconify-icon>
                                    <span>Interactive online learner portal &amp; digital workbook</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:check" class="mt-0.5 shrink-0 text-base text-[#70bf47]"></iconify-icon>
                                    <span>Same-day PDF Statement of Attainment</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:check" class="mt-0.5 shrink-0 text-base text-[#70bf47]"></iconify-icon>
                                    <span>Free date transfer up to 24 hours before class</span>
                                </li>
                            </ul>
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1968b2]/10 text-[#1968b2]">
                                    <iconify-icon icon="lucide:user-check" class="text-xl"></iconify-icon>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#1968b2]">Before You Attend</span>
                                    <h3 class="text-base font-extrabold text-[#182F5A]">Student Requirements</h3>
                                </div>
                            </div>
                            <ul class="mt-5 space-y-3 text-sm text-slate-600">
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:info" class="mt-0.5 shrink-0 text-base text-[#1968b2]"></iconify-icon>
                                    <span>Valid Unique Student Identifier (USI) number</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:info" class="mt-0.5 shrink-0 text-base text-[#1968b2]"></iconify-icon>
                                    <span>Photo ID on arrival for identity verification</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:info" class="mt-0.5 shrink-0 text-base text-[#1968b2]"></iconify-icon>
                                    <span>Ability to perform 2 minutes of floor CPR on a manikin</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <iconify-icon icon="lucide:info" class="mt-0.5 shrink-0 text-base text-[#1968b2]"></iconify-icon>
                                    <span>Comfortable clothing &amp; closed-toe shoes</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- UPCOMING SESSIONS LIST -->
                    <section id="sessions" class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#2ab2e0]/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#155b9d]">
                                    <iconify-icon icon="lucide:calendar" class="text-xs"></iconify-icon>
                                    Live Class Schedule
                                </span>
                                <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#182F5A]">
                                    Upcoming HLTAID011 Sessions
                                </h2>
                            </div>
                            <p class="text-xs font-medium text-slate-500">Select a row to update your booking summary</p>
                        </div>

                        <div class="mt-6 space-y-3">
                            <template x-for="(slot, key) in slots" :key="key">
                                <div
                                    @click="selectedSlot = key"
                                    :class="selectedSlot === key ? 'border-[#1968b2] bg-[#1968b2]/[0.03] ring-1 ring-[#1968b2]' : 'border-slate-200/80 hover:border-[#1968b2]/40 bg-white'"
                                    class="flex cursor-pointer flex-col justify-between gap-4 rounded-2xl border p-4 transition sm:flex-row sm:items-center sm:p-5">
                                    <div class="flex items-start gap-3.5">
                                        <div
                                            :class="selectedSlot === key ? 'border-[#1968b2] bg-[#1968b2] text-white' : 'border-slate-300 bg-white text-transparent'"
                                            class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border transition">
                                            <iconify-icon icon="lucide:check" class="text-xs"></iconify-icon>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-[#182F5A]" x-text="slot.label"></p>
                                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                                <span class="inline-flex items-center gap-1 font-medium text-slate-600">
                                                    <iconify-icon icon="lucide:map-pin" class="text-[#1968b2]"></iconify-icon>
                                                    <span x-text="slot.venue"></span>
                                                </span>
                                                <span
                                                    :class="slot.urgent ? 'text-[#eb1d26] bg-[#eb1d26]/10' : 'text-[#498d26] bg-[#70bf47]/15'"
                                                    class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 font-bold"
                                                    x-text="slot.spots">
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-4 pl-8 sm:justify-end sm:pl-0">
                                        <span class="text-lg font-extrabold text-[#182F5A]" x-text="'$' + slot.price"></span>
                                        <span
                                            :class="selectedSlot === key ? 'bg-[#1968b2] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                            class="rounded-xl px-4 py-2 text-xs font-bold transition">
                                            <span x-text="selectedSlot === key ? 'Selected' : 'Select'"></span>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>

                    <!-- STUDENT FAQs ACCORDION -->
                    <section id="faq" class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#1968b2]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#1968b2]">
                            <iconify-icon icon="lucide:help-circle" class="text-xs"></iconify-icon>
                            Got Questions?
                        </span>
                        <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#182F5A]">
                            Frequently Asked Questions
                        </h2>

                        <div class="mt-6 divide-y divide-slate-100 rounded-2xl border border-slate-200/80">
                            <template x-for="faq in faqs" :key="faq.id">
                                <div>
                                    <button
                                        type="button"
                                        @click="openFaq = (openFaq === faq.id ? null : faq.id)"
                                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-bold text-[#182F5A] transition hover:bg-slate-50 sm:text-base">
                                        <span x-text="faq.q"></span>
                                        <iconify-icon
                                            icon="lucide:chevron-down"
                                            :class="openFaq === faq.id ? 'rotate-180 text-[#1968b2]' : 'text-slate-400'"
                                            class="shrink-0 text-lg transition-transform duration-200">
                                        </iconify-icon>
                                    </button>
                                    <div
                                        x-show="openFaq === faq.id"
                                        x-transition
                                        class="px-5 pb-4 text-sm leading-relaxed text-slate-600"
                                        x-text="faq.a">
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>

                </div>

                <!-- RIGHT 4 COLUMNS: STICKY ENROLMENT SUMMARY CARD -->
                <aside class="lg:col-span-4 lg:sticky lg:top-6">
                    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-lg shadow-slate-200/60">
                        <div class="bg-[#182F5A] px-6 py-5 text-white">
                            <div class="flex items-center justify-between">
                                <span class="rounded-md bg-white/15 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#2ab2e0]">
                                    HLTAID011
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-[#9ee079]">
                                    <iconify-icon icon="lucide:zap" class="text-xs"></iconify-icon>
                                    Instant Confirmation
                                </span>
                            </div>
                            <div class="mt-3 flex items-baseline justify-between">
                                <h2 class="text-lg font-extrabold">Book Your Spot</h2>
                                <div>
                                    <span class="text-2xl font-extrabold">$135</span>
                                    <span class="text-xs font-medium text-slate-300">/ person</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-6">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Select Session
                                </label>
                                <select
                                    x-model="selectedSlot"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-xs font-semibold text-[#182F5A] transition focus:border-[#1968b2] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1968b2]/15 sm:text-sm">
                                    <option value="sat-dec-19">Sat, 19 Dec • Sydney CBD (4 left)</option>
                                    <option value="mon-dec-21">Mon, 21 Dec • Parramatta (7 open)</option>
                                    <option value="wed-dec-23">Wed, 23 Dec • Melbourne Evening (3 left)</option>
                                </select>
                            </div>

                            <!-- Interactive Seat Stepper -->
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Seats</p>
                                    <p class="text-xs text-slate-500" x-text="seatQty === 1 ? '1 participant' : seatQty + ' participants'"></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="if (seatQty > 1) seatQty--"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-[#182F5A] shadow-xs transition hover:border-[#1968b2] disabled:opacity-40"
                                        :disabled="seatQty <= 1">
                                        <iconify-icon icon="lucide:minus" class="text-sm"></iconify-icon>
                                    </button>
                                    <span class="w-6 text-center text-sm font-extrabold text-[#182F5A]" x-text="seatQty"></span>
                                    <button
                                        type="button"
                                        @click="if (seatQty < 10) seatQty++"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-[#182F5A] shadow-xs transition hover:border-[#1968b2] disabled:opacity-40"
                                        :disabled="seatQty >= 10">
                                        <iconify-icon icon="lucide:plus" class="text-sm"></iconify-icon>
                                    </button>
                                </div>
                            </div>

                            <!-- Selected Session Summary Box -->
                            <div class="rounded-2xl border border-[#1968b2]/20 bg-[#1968b2]/5 p-4 text-xs">
                                <p class="font-bold text-[#182F5A]" x-text="slots[selectedSlot].label"></p>
                                <p class="mt-1 font-medium text-slate-600" x-text="slots[selectedSlot].venue"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="slots[selectedSlot].address"></p>
                                <div class="mt-3 flex items-center justify-between border-t border-[#1968b2]/15 pt-3 text-sm">
                                    <span class="font-semibold text-slate-600">Total Fee</span>
                                    <span class="text-base font-extrabold text-[#182F5A]" x-text="'$' + totalPrice + ' AUD'"></span>
                                </div>
                            </div>

                            <a
                                href="#"
                                class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1968b2] px-6 py-4 text-sm font-bold text-white shadow-md shadow-[#1968b2]/25 transition hover:-translate-y-0.5 hover:bg-[#155b9d]">
                                <span>Proceed to Enrolment</span>
                                <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                            </a>

                            <!-- Trust Indicators -->
                            <div class="flex items-center justify-center gap-4 border-t border-slate-100 pt-4 text-[11px] font-medium text-slate-500">
                                <span class="inline-flex items-center gap-1">
                                    <iconify-icon icon="lucide:lock" class="text-[#70bf47]"></iconify-icon>
                                    Secure Checkout
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <iconify-icon icon="lucide:refresh-cw" class="text-[#1968b2]"></iconify-icon>
                                    Free Transfer
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Group Booking Card -->
                    <div class="mt-4 flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#2ab2e0]/15 text-[#155b9d]">
                            <iconify-icon icon="lucide:users" class="text-xl"></iconify-icon>
                        </div>
                        <div class="text-xs">
                            <p class="font-bold text-[#182F5A]">Booking for 6+ staff?</p>
                            <a href="#" class="font-semibold text-[#1968b2] hover:underline">Request a workplace group quote &rarr;</a>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </div>
@endsection
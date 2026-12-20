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
                    spots: '4 spots left',
                    price: 135
                },
                'mon-dec-21': {
                    label: 'Mon, 21 Dec • 9:30 AM – 3:00 PM',
                    venue: 'Parramatta Medical Hub',
                    spots: '7 spots open',
                    price: 135
                },
                'wed-dec-23': {
                    label: 'Wed, 23 Dec • 5:30 PM – 8:30 PM (Evening)',
                    venue: 'Melbourne Central Campus',
                    spots: '3 spots left',
                    price: 135
                }
            },
            get totalPrice() {
                return (this.slots[this.selectedSlot].price * this.seatQty).toFixed(2);
            }
        }"
        class="min-h-screen w-full bg-gradient-to-br from-rose-50/70 via-white to-sky-50/80 pb-20"
    >
        <!-- TOP COURSE HEADER BANNER -->
        <section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 pt-10 pb-14 text-white lg:pt-14 lg:pb-16">
            <div class="pointer-events-none absolute -top-24 left-1/4 h-80 w-80 rounded-full bg-rose-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/4 h-80 w-80 rounded-full bg-emerald-400/15 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb -->
                <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-300">
                    <a href="#" class="transition hover:text-emerald-300">Home</a>
                    <span>/</span>
                    <a href="#courses" class="transition hover:text-emerald-300">Courses</a>
                    <span>/</span>
                    <span class="text-rose-300">HLTAID011 — Provide First Aid &amp; CPR</span>
                </nav>

                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="rounded-lg bg-rose-600 px-3 py-1 text-xs font-black uppercase tracking-wider text-white shadow-sm">
                                HLTAID011
                            </span>
                            <span class="rounded-full border border-emerald-400/30 bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-300">
                                Nationally Recognised Training
                            </span>
                            <span class="rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold text-amber-200">
                                ★ Most Popular Workplace Course
                            </span>
                        </div>

                        <h1 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Provide First Aid &amp; CPR
                        </h1>

                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                            Gain practical emergency response skills for workplaces, community clubs, and everyday life. Complete short online theory before class, then practice real-world scenarios with active paramedics.
                        </p>

                        <!-- Key Course Highlights Strip -->
                        <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Duration</p>
                                <p class="mt-1 text-sm font-extrabold text-white">Online + 5.5 Hrs</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">Validity</p>
                                <p class="mt-1 text-sm font-extrabold text-white">3 Yrs (CPR 1 Yr)</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Certificate</p>
                                <p class="mt-1 text-sm font-extrabold text-white">Same-Day PDF</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-300">Course Fee</p>
                                <p class="mt-1 text-base font-black text-white">$135 AUD</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Anchor Card on Right of Hero (Desktop) -->
                    <div class="hidden rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-md lg:col-span-4 lg:block">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-300">On This Page</p>
                        <ul class="mt-3 space-y-2.5 text-sm font-semibold text-slate-100">
                            <li>
                                <a href="#syllabus" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 transition hover:bg-white/10 hover:text-emerald-300">
                                    <span>Syllabus &amp; Practical Skills</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                            <li>
                                <a href="#requirements" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 transition hover:bg-white/10 hover:text-sky-300">
                                    <span>Entry &amp; Equipment Info</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                            <li>
                                <a href="#sessions" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 transition hover:bg-white/10 hover:text-amber-300">
                                    <span>Upcoming Class Dates</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                            <li>
                                <a href="#faq" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 transition hover:bg-white/10 hover:text-rose-300">
                                    <span>Student FAQs</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- MAIN 12-COLUMN CONTENT GRID -->
        <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12">

                <!-- LEFT 8 COLUMNS: DETAILED COURSE INFORMATION -->
                <div class="space-y-10 lg:col-span-8">

                    <!-- SYLLABUS & LEARNING TABS -->
                    <section id="syllabus" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-center">
                            <div>
                                <span class="inline-block rounded-full bg-rose-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-rose-700">
                                    Course Curriculum
                                </span>
                                <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-900">
                                    What You Will Learn &amp; Practice
                                </h2>
                            </div>
                        </div>

                        <!-- Interactive Tabs -->
                        <div class="mt-6 inline-flex flex-wrap gap-1.5 rounded-2xl border border-slate-200 bg-slate-100 p-1.5">
                            <button
                                type="button"
                                @click="activeTab = 'modules'"
                                :class="activeTab === 'modules' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-700 hover:bg-white'"
                                class="rounded-xl px-4 py-2 text-xs font-extrabold sm:text-sm transition-all">
                                Practical Modules (6)
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'online'"
                                :class="activeTab === 'online' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-700 hover:bg-white'"
                                class="rounded-xl px-4 py-2 text-xs font-extrabold sm:text-sm transition-all">
                                Online Pre-Study
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'assessment'"
                                :class="activeTab === 'assessment' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-700 hover:bg-white'"
                                class="rounded-xl px-4 py-2 text-xs font-extrabold sm:text-sm transition-all">
                                Assessment &amp; Cert
                            </button>
                        </div>

                        <!-- Tab 1: Practical Modules -->
                        <div x-show="activeTab === 'modules'" x-transition class="mt-6 space-y-4">
                            <div class="rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-extrabold text-slate-900 sm:text-base">1. Cardiopulmonary Resuscitation (CPR) &amp; AED</h3>
                                    <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-extrabold text-rose-700">Hands-On</span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Perform continuous chest compressions on adult, child, and infant manikins, deliver rescue breaths safely, and operate an Automated External Defibrillator (AED).
                                </p>
                            </div>

                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-extrabold text-slate-900 sm:text-base">2. Airway Obstruction &amp; Choking Management</h3>
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-extrabold text-emerald-800">Hands-On</span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Recognize mild versus severe airway blockages and apply back blows and chest thrusts accurately across age groups.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-amber-100 bg-amber-50/50 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-extrabold text-slate-900 sm:text-base">3. Bleeding Control, Shock, Burns &amp; Fractures</h3>
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-extrabold text-amber-900">Scenario</span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Apply direct pressure, tourniquets, and bandages for severe bleeding; manage thermal/chemical burns, sprains, dislocations, and shock positions.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-sky-100 bg-sky-50/50 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-extrabold text-slate-900 sm:text-base">4. Asthma, Anaphylaxis, Seizures &amp; Medical Emergencies</h3>
                                    <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-extrabold text-sky-800">Action Plans</span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Administer asthma reliever puffers with spacers and practice auto-injector (EpiPen) trainers for severe allergic reactions, chest pain, stroke, and diabetes.
                                </p>
                            </div>
                        </div>

                        <!-- Tab 2: Online Pre-Study -->
                        <div x-show="activeTab === 'online'" x-transition style="display: none;" class="mt-6 rounded-2xl border border-sky-200 bg-sky-50/50 p-6">
                            <h3 class="text-base font-black text-slate-900">Self-Paced Online Theory Before Class</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Complete interactive digital modules from your phone, tablet, or laptop before attending your practical workshop. Most students finish in roughly 2.5 to 3.5 hours at their own pace.
                            </p>
                            <ul class="mt-4 space-y-2 text-xs font-bold text-slate-700 sm:text-sm">
                                <li class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-sky-600"></span>
                                    Instant login sent via email immediately after booking
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-sky-600"></span>
                                    Save progress anytime and resume on any device
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-sky-600"></span>
                                    Short knowledge checks prepare you for hands-on practice
                                </li>
                            </ul>
                        </div>

                        <!-- Tab 3: Assessment & Certification -->
                        <div x-show="activeTab === 'assessment'" x-transition style="display: none;" class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50/50 p-6">
                            <h3 class="text-base font-black text-slate-900">Practical Observation &amp; Same-Day Certificate</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Assessment takes place naturally during your practical session through guided emergency scenarios—including 2 minutes of uninterrupted CPR on an adult manikin placed on the floor.
                            </p>
                            <ul class="mt-4 space-y-2 text-xs font-bold text-slate-700 sm:text-sm">
                                <li class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                                    Statement of Attainment issued digitally on the same day
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                                    Recorded to your Unique Student Identifier (USI)
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                                    HLTAID011 valid for 3 years; annual CPR refresher recommended every 12 months
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- ENTRY REQUIREMENTS & WHAT IS INCLUDED -->
                    <section id="requirements" class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="rounded-3xl border-2 border-emerald-200 bg-white p-6 shadow-xs">
                            <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-emerald-800">
                                Included in Fee
                            </span>
                            <h3 class="mt-3 text-lg font-black text-slate-900">Everything Provided in Class</h3>
                            <ul class="mt-4 space-y-2.5 text-sm font-medium text-slate-600">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-600"></span>
                                    <span>Individual CPR manikins, AED trainers &amp; bandage kits</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-600"></span>
                                    <span>Interactive online learner portal &amp; digital workbook</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-600"></span>
                                    <span>Same-day PDF Statement of Attainment</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-600"></span>
                                    <span>Free date transfer up to 24 hours before class</span>
                                </li>
                            </ul>
                        </div>

                        <div class="rounded-3xl border-2 border-amber-200 bg-white p-6 shadow-xs">
                            <span class="inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-amber-900">
                                Before You Attend
                            </span>
                            <h3 class="mt-3 text-lg font-black text-slate-900">Student Requirements</h3>
                            <ul class="mt-4 space-y-2.5 text-sm font-medium text-slate-600">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>
                                    <span>Valid Unique Student Identifier (USI) number</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>
                                    <span>Photo ID on arrival for identity verification</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>
                                    <span>Ability to perform 2 minutes of floor CPR on a manikin</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>
                                    <span>Comfortable clothing &amp; closed-toe shoes</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- UPCOMING SESSIONS LIST -->
                    <section id="sessions" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <span class="inline-block rounded-full bg-sky-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-sky-800">
                            Live Class Schedule
                        </span>
                        <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-900">
                            Upcoming HLTAID011 Sessions
                        </h2>
                        <p class="mt-1.5 text-sm text-slate-600">
                            Click a session to select it in the booking card or jump straight to enrolment.
                        </p>

                        <div class="mt-6 space-y-3.5">
                            <div
                                @click="selectedSlot = 'sat-dec-19'"
                                :class="selectedSlot === 'sat-dec-19' ? 'border-rose-500 bg-rose-50/50 ring-2 ring-rose-500/20' : 'border-slate-200 hover:border-rose-300'"
                                class="flex cursor-pointer flex-col justify-between gap-4 rounded-2xl border-2 p-4 transition sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-sm font-extrabold text-slate-900">Sat, 19 Dec &bull; 9:00 AM &ndash; 2:30 PM</p>
                                    <p class="mt-0.5 text-xs font-semibold text-slate-600">Sydney CBD Training Center &bull; <span class="text-rose-600 font-bold">4 spots left</span></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-base font-black text-slate-900">$135</span>
                                    <a href="#" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-extrabold text-white transition hover:bg-rose-700">
                                        Enrol Now
                                    </a>
                                </div>
                            </div>

                            <div
                                @click="selectedSlot = 'mon-dec-21'"
                                :class="selectedSlot === 'mon-dec-21' ? 'border-emerald-500 bg-emerald-50/50 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-emerald-300'"
                                class="flex cursor-pointer flex-col justify-between gap-4 rounded-2xl border-2 p-4 transition sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-sm font-extrabold text-slate-900">Mon, 21 Dec &bull; 9:30 AM &ndash; 3:00 PM</p>
                                    <p class="mt-0.5 text-xs font-semibold text-slate-600">Parramatta Medical Hub &bull; <span class="text-emerald-700 font-bold">7 spots open</span></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-base font-black text-slate-900">$135</span>
                                    <a href="#" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white transition hover:bg-emerald-700">
                                        Enrol Now
                                    </a>
                                </div>
                            </div>

                            <div
                                @click="selectedSlot = 'wed-dec-23'"
                                :class="selectedSlot === 'wed-dec-23' ? 'border-amber-500 bg-amber-50/50 ring-2 ring-amber-500/20' : 'border-slate-200 hover:border-amber-300'"
                                class="flex cursor-pointer flex-col justify-between gap-4 rounded-2xl border-2 p-4 transition sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-sm font-extrabold text-slate-900">Wed, 23 Dec &bull; 5:30 PM &ndash; 8:30 PM (Evening)</p>
                                    <p class="mt-0.5 text-xs font-semibold text-slate-600">Melbourne Central Campus &bull; <span class="text-amber-700 font-bold">3 spots left</span></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-base font-black text-slate-900">$135</span>
                                    <a href="#" class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-extrabold text-slate-950 transition hover:bg-amber-400">
                                        Enrol Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- COURSE FAQ ACCORDION -->
                    <section id="faq" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <span class="inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-amber-900">
                            Common Questions
                        </span>
                        <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-900">
                            Frequently Asked Questions
                        </h2>

                        <div class="mt-6 divide-y divide-slate-200">
                            <div class="py-4">
                                <button
                                    type="button"
                                    @click="openFaq = openFaq === 1 ? null : 1"
                                    class="flex w-full items-center justify-between text-left text-sm font-extrabold text-slate-900 sm:text-base">
                                    <span>Will I get my certificate on the same day?</span>
                                    <span class="ml-4 text-lg font-black text-rose-600" x-text="openFaq === 1 ? '−' : '+'"></span>
                                </button>
                                <p x-show="openFaq === 1" x-transition class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Yes. Once your online theory is finished and you successfully complete the practical assessment, your digital certificate is issued on the same day.
                                </p>
                            </div>

                            <div class="py-4">
                                <button
                                    type="button"
                                    @click="openFaq = openFaq === 2 ? null : 2"
                                    class="flex w-full items-center justify-between text-left text-sm font-extrabold text-slate-900 sm:text-base">
                                    <span>Do I need a USI before enrolling?</span>
                                    <span class="ml-4 text-lg font-black text-rose-600" x-text="openFaq === 2 ? '−' : '+'"></span>
                                </button>
                                <p x-show="openFaq === 2" x-transition style="display: none;" class="mt-2 text-sm leading-relaxed text-slate-600">
                                    A USI is required before your nationally recognised certificate can be released. You can enter it during checkout or add it before completion.
                                </p>
                            </div>

                            <div class="py-4">
                                <button
                                    type="button"
                                    @click="openFaq = openFaq === 3 ? null : 3"
                                    class="flex w-full items-center justify-between text-left text-sm font-extrabold text-slate-900 sm:text-base">
                                    <span>Can I reschedule if my plans change?</span>
                                    <span class="ml-4 text-lg font-black text-rose-600" x-text="openFaq === 3 ? '−' : '+'"></span>
                                </button>
                                <p x-show="openFaq === 3" x-transition style="display: none;" class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Yes, you can move to another available date or venue at no extra charge when requested at least 24 hours before your scheduled session.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- RIGHT 4 COLUMNS: STICKY ENROLMENT SUMMARY CARD -->
                <aside class="lg:col-span-4 lg:sticky lg:top-6">
                    <div class="overflow-hidden rounded-3xl border-2 border-slate-200 bg-white shadow-xl">
                        <div class="bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-6 py-5 text-white">
                            <div class="flex items-center justify-between">
                                <span class="rounded-md bg-white/20 px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider">
                                    HLTAID011
                                </span>
                                <span class="text-xs font-bold text-amber-100">Instant Confirmation</span>
                            </div>
                            <div class="mt-3 flex items-baseline justify-between">
                                <h2 class="text-lg font-black">Book Your Spot</h2>
                                <span class="text-2xl font-black">$135 <span class="text-xs font-bold text-rose-100">/ person</span></span>
                            </div>
                        </div>

                        <div class="space-y-4 p-6">
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">
                                    Select Session
                                </label>
                                <select
                                    x-model="selectedSlot"
                                    class="mt-1.5 w-full rounded-xl border-2 border-slate-200 bg-slate-50 px-3.5 py-3 text-xs font-bold text-slate-900 focus:border-rose-500 focus:bg-white focus:outline-none sm:text-sm">
                                    <option value="sat-dec-19">Sat, 19 Dec • Sydney CBD (4 left)</option>
                                    <option value="mon-dec-21">Mon, 21 Dec • Parramatta (7 open)</option>
                                    <option value="wed-dec-23">Wed, 23 Dec • Melbourne Evening (3 left)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">
                                    Number of Seats
                                </label>
                                <select
                                    x-model.number="seatQty"
                                    class="mt-1.5 w-full rounded-xl border-2 border-slate-200 bg-slate-50 px-3.5 py-3 text-xs font-bold text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none sm:text-sm">
                                    <option value="1">1 Seat</option>
                                    <option value="2">2 Seats</option>
                                    <option value="3">3 Seats</option>
                                    <option value="4">4 Seats</option>
                                    <option value="5">5 Seats</option>
                                </select>
                            </div>

                            <!-- Selected Session Summary Box -->
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 text-xs">
                                <p class="font-extrabold text-emerald-900" x-text="slots[selectedSlot].label"></p>
                                <p class="mt-1 font-semibold text-slate-700" x-text="slots[selectedSlot].venue"></p>
                                <div class="mt-3 flex items-center justify-between border-t border-emerald-200/80 pt-2.5 text-sm">
                                    <span class="font-bold text-slate-700">Total Fee</span>
                                    <span class="font-black text-emerald-800" x-text="'$' + totalPrice + ' AUD'"></span>
                                </div>
                            </div>

                            <a
                                href="#"
                                class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-6 py-4 text-sm font-black text-white shadow-lg shadow-rose-500/25 transition hover:-translate-y-0.5 hover:brightness-110">
                                <span>Proceed to Enrolment</span>
                                <span>&rarr;</span>
                            </a>

                            <p class="text-center text-[11px] font-medium text-slate-500">
                                Need 6+ seats for your workplace?
                                <a href="#" class="font-bold text-sky-700 underline">Request a group quote</a>.
                            </p>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </div>
@endsection
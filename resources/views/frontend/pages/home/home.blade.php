@extends('frontend.layouts.app')

@section('content')
    <div x-data="{
        activeCategory: 'all',
        selectedFormat: 'blended',
        videoModal: false,
        courses: [{
                id: 1,
                title: 'Standard First Aid & CPR/AED Level C',
                category: 'healthcare',
                badge: 'Most Popular',
                duration: '14 Hours (Blended)',
                certification: '3-Year Nationally Recognized',
                price: '$145',
                description: 'Comprehensive life-saving training covering cardiovascular emergencies, airway obstruction, wound care, and AED operation.',
                features: ['Adult, Child & Infant CPR', 'AED Certification Included', 'WSIB & OSHA Compliant']
            },
            {
                id: 2,
                title: 'Basic Life Support (BLS) for Providers',
                category: 'healthcare',
                badge: 'Clinical Standard',
                duration: '4.5 Hours In-Person',
                certification: '1-Year Healthcare Provider',
                price: '$95',
                description: 'High-performance team resuscitation, bag-valve-mask ventilation, and critical clinical emergency protocols.',
                features: ['2-Rescuer Dynamics', 'High-Quality Chest Compressions', 'Airway Management']
            },
            {
                id: 3,
                title: 'Corporate Workplace Safety & Emergency',
                category: 'corporate',
                badge: 'Group Training',
                duration: '8 Hours On-Site',
                certification: '3-Year Workplace Certified',
                price: '$120',
                description: 'Tailored on-site emergency response training designed to keep your office, warehouse, or industrial team compliant.',
                features: ['On-Site Instructor Dispatch', 'Custom Hazard Assessment', 'Digital Compliance Certificates']
            },
            {
                id: 4,
                title: 'Emergency Childcare & Pediatric First Aid',
                category: 'community',
                badge: 'Parent & Educator',
                duration: '8 Hours (Blended)',
                certification: '3-Year Childcare Approved',
                price: '$115',
                description: 'Specialized emergency response for infants and children, including choking relief, anaphylaxis, and sudden illness.',
                features: ['Infant Choking & CPR', 'EpiPen & Asthma Protocols', 'Daycare Licensing Approved']
            },
            {
                id: 5,
                title: 'CPR/AED Level C & Choking Response',
                category: 'community',
                badge: 'Express Course',
                duration: '5 Hours In-Person',
                certification: '3-Year Certified',
                price: '$85',
                description: 'Focused, hands-on resuscitation training teaching confident, immediate response during cardiac arrest emergencies.',
                features: ['Real-Time Feedback Manikins', 'AED Pad Placement Mastery', 'Same-Day Digital Card']
            },
            {
                id: 6,
                title: 'First Aid & CPR Recertification',
                category: 'corporate',
                badge: 'Renewal',
                duration: '6.5 Hours In-Person',
                certification: '3-Year Extension',
                price: '$105',
                description: 'Fast-paced skills validation and updated guideline briefing for individuals holding a current, unexpired certificate.',
                features: ['Updated AHA/Red Cross Guidelines', 'Rapid Practical Assessment', 'Instant Certificate Renewal']
            }
        ],
        get filteredCourses() {
            if (this.activeCategory === 'all') return this.courses;
            return this.courses.filter(course => course.category === this.activeCategory);
        }
    }"
        class="bg-brand-25 text-brand-900 antialiased selection:bg-secondary-500 selection:text-brand-950">


        @include('frontend.pages.home.hero')

        <!-- ACCREDITATION & COMPLIANCE BAR -->
        <section class="border-b border-rose-100 bg-gradient-to-r from-rose-50/70 via-white to-sky-50/70 py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="text-center text-xs font-extrabold uppercase tracking-[0.2em] text-rose-600">
                    Recognized &amp; Accepted Nationwide By Leading Regulatory &amp; Healthcare Institutions
                </p>
                <div class="mt-6 grid grid-cols-2 items-center justify-items-center gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    @php
                        $complianceBadges = [
                            [
                                'label' => 'AHA Guidelines',
                                'wrap' => 'border-rose-200 bg-white hover:border-rose-400',
                                'icon' => 'text-rose-600',
                                'text' => 'text-slate-900',
                            ],
                            [
                                'label' => 'OSHA 1910.151',
                                'wrap' => 'border-sky-200 bg-white hover:border-sky-400',
                                'icon' => 'text-sky-600',
                                'text' => 'text-slate-900',
                            ],
                            [
                                'label' => 'HSI Approved',
                                'wrap' => 'border-emerald-200 bg-white hover:border-emerald-400',
                                'icon' => 'text-emerald-600',
                                'text' => 'text-slate-900',
                            ],
                            [
                                'label' => 'EMS Continuing Ed',
                                'wrap' => 'border-amber-200 bg-white hover:border-amber-400',
                                'icon' => 'text-amber-600',
                                'text' => 'text-slate-900',
                            ],
                            [
                                'label' => 'Joint Commission',
                                'wrap' => 'border-indigo-200 bg-white hover:border-indigo-400',
                                'icon' => 'text-indigo-600',
                                'text' => 'text-slate-900',
                            ],
                        ];
                    @endphp

                    @foreach ($complianceBadges as $badge)
                        <div
                            class="flex w-full items-center justify-center gap-2.5 rounded-xl border {{ $badge['wrap'] }} px-4 py-3 shadow-xs transition-all">
                            <svg class="h-5 w-5 shrink-0 {{ $badge['icon'] }}" fill="none" viewBox="0 0 24 24"
                                stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                            <span
                                class="text-sm font-extrabold tracking-tight {{ $badge['text'] }}">{{ $badge['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

           <!-- UPCOMING TRAINING SCHEDULE TABLE -->
        <section id="schedule" class="border-t border-sky-100 bg-gradient-to-b from-sky-50/70 to-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span
                            class="inline-block rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-emerald-800">
                            Live Seat Availability
                        </span>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">
                            Upcoming Training Sessions
                        </h2>
                    </div>
                    <p class="text-sm font-semibold text-slate-600">
                        All equipment, pocket masks, and digital manuals included.
                    </p>
                </div>

                <div class="mt-10 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr
                                    class="border-b border-slate-200 bg-gradient-to-r from-rose-50 via-amber-50/60 to-emerald-50 text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                    <th class="px-6 py-4">Course Title</th>
                                    <th class="px-6 py-4">Date &amp; Time</th>
                                    <th class="px-6 py-4">Location</th>
                                    <th class="px-6 py-4">Availability</th>
                                    <th class="px-6 py-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <tr class="transition-colors hover:bg-rose-50/40">
                                    <td class="px-6 py-5">
                                        <p class="font-extrabold text-slate-900">Standard First Aid &amp; CPR/AED Level C
                                        </p>
                                        <span class="text-xs font-medium text-slate-500">Blended Format &bull; 3-Year
                                            Cert</span>
                                    </td>
                                    <td class="px-6 py-5 font-semibold text-slate-800">
                                        Sat, Dec 19 &bull; 9:00 AM &ndash; 4:30 PM
                                    </td>
                                    <td class="px-6 py-5 font-medium text-slate-600">
                                        Downtown Medical Campus
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 px-3 py-1 text-xs font-extrabold text-rose-700">
                                            <span class="h-2 w-2 rounded-full bg-rose-600"></span>
                                            3 Seats Left
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="#book"
                                            class="inline-flex items-center rounded-xl bg-rose-600 px-4 py-2 text-xs font-extrabold text-white shadow-xs transition-colors hover:bg-rose-700">
                                            Book &bull; $145
                                        </a>
                                    </td>
                                </tr>

                                <tr class="transition-colors hover:bg-emerald-50/40">
                                    <td class="px-6 py-5">
                                        <p class="font-extrabold text-slate-900">Basic Life Support (BLS) Provider</p>
                                        <span class="text-xs font-medium text-slate-500">In-Person &bull; Healthcare
                                            Standard</span>
                                    </td>
                                    <td class="px-6 py-5 font-semibold text-slate-800">
                                        Mon, Dec 21 &bull; 5:30 PM &ndash; 10:00 PM
                                    </td>
                                    <td class="px-6 py-5 font-medium text-slate-600">
                                        Northside Simulation Lab
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-extrabold text-emerald-800">
                                            <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                                            6 Seats Open
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="#book"
                                            class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white shadow-xs transition-colors hover:bg-emerald-700">
                                            Book &bull; $95
                                        </a>
                                    </td>
                                </tr>

                                <tr class="transition-colors hover:bg-amber-50/40">
                                    <td class="px-6 py-5">
                                        <p class="font-extrabold text-slate-900">Emergency Childcare &amp; Pediatric First
                                            Aid</p>
                                        <span class="text-xs font-medium text-slate-500">Blended Format &bull; Infant &amp;
                                            Child</span>
                                    </td>
                                    <td class="px-6 py-5 font-semibold text-slate-800">
                                        Sun, Dec 27 &bull; 9:30 AM &ndash; 5:00 PM
                                    </td>
                                    <td class="px-6 py-5 font-medium text-slate-600">
                                        West End Training Suite
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-900">
                                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                            2 Seats Left
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="#book"
                                            class="inline-flex items-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-extrabold text-slate-950 shadow-xs transition-colors hover:bg-amber-400">
                                            Book &bull; $115
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- INTERACTIVE COURSE CATALOG SECTION -->
        <section id="courses" class="bg-gradient-to-b from-white via-sky-50/40 to-rose-50/40 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <!-- Section Header + Filter Pills -->
                <div class="flex flex-col gap-8">
                    <div class="max-w-4xl">
                        <span
                            class="inline-block rounded-full bg-rose-100 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-rose-700">
                            Accredited Curriculum
                        </span>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">
                            Certification Programs Built for
                            <span
                                class="bg-gradient-to-r from-rose-600 via-orange-500 to-amber-500 bg-clip-text text-transparent">
                                Real Emergencies
                            </span>
                        </h2>
                        <p class="mt-4 text-base font-medium text-slate-600">
                            Select your sector below to find the exact compliance level required for your profession,
                            workplace, or family.
                        </p>
                    </div>

                    <!-- Alpine Filter Tabs -->
                    <div class="inline-flex flex-wrap gap-1 rounded-2xl border w-fit border-slate-200 bg-white p-1.5">
                        <button type="button" @click="activeCategory = 'all'"
                            :class="activeCategory === 'all' ?
                                'bg-gradient-to-r from-rose-600 to-orange-500 text-white' :
                                'text-slate-700 hover:bg-rose-50 hover:text-rose-700'"
                            class="rounded-xl px-4 py-2 text-sm font-bold transition-all">
                            All Programs
                        </button>
                        <button type="button" @click="activeCategory = 'healthcare'"
                            :class="activeCategory === 'healthcare' ? 'bg-emerald-600 text-white' :
                                'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700'"
                            class="rounded-xl px-4 py-2 text-sm font-bold transition-all">
                            Healthcare &amp; BLS
                        </button>
                        <button type="button" @click="activeCategory = 'corporate'"
                            :class="activeCategory === 'corporate' ? 'bg-sky-600 text-white' :
                                'text-slate-700 hover:bg-sky-50 hover:text-sky-700'"
                            class="rounded-xl px-4 py-2 text-sm font-bold transition-all">
                            Corporate &amp; OSHA
                        </button>
                        <button type="button" @click="activeCategory = 'community'"
                            :class="activeCategory === 'community' ? 'bg-amber-500 text-slate-950' :
                                'text-slate-700 hover:bg-amber-50 hover:text-amber-800'"
                            class="rounded-xl px-4 py-2 text-sm font-bold transition-all">
                            Parents &amp; Community
                        </button>
                    </div>
                </div>

                <!-- Courses Grid -->
                <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <template x-for="(course, idx) in filteredCourses" :key="course.id">
                        <div
                            :class="[
                                'group flex flex-col justify-between rounded-2xl border bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl',
                                idx % 3 === 0 ? 'border-emerald-200/90 hover:border-emerald-500' : '',
                                idx % 3 === 1 ? 'border-rose-200/90 hover:border-rose-500' : '',
                                idx % 3 === 2 ? 'border-amber-200/90 hover:border-amber-500' : ''
                            ]">
                            <div>
                                <!-- Top Badge & Price -->
                                <div class="flex items-center justify-between gap-2">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full px-3 py-1 text-xs font-extrabold',
                                            idx % 3 === 0 ? 'bg-emerald-100 text-emerald-800' : '',
                                            idx % 3 === 1 ? 'bg-rose-100 text-rose-800' : '',
                                            idx % 3 === 2 ? 'bg-amber-100 text-amber-900' : ''
                                        ]"
                                        x-text="course.badge"></span>
                                    <span
                                        :class="[
                                            'text-2xl font-black',
                                            idx % 3 === 0 ? 'text-emerald-700' : '',
                                            idx % 3 === 1 ? 'text-rose-600' : '',
                                            idx % 3 === 2 ? 'text-amber-600' : ''
                                        ]"
                                        x-text="course.price"></span>
                                </div>

                                <!-- Title -->
                                <h3 class="mt-5 text-xl font-extrabold text-slate-900 transition-colors group-hover:text-rose-600"
                                    x-text="course.title"></h3>

                                <!-- Metadata Pills -->
                                <div class="mt-3 flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500">
                                    <span class="flex items-center gap-1">
                                        <svg class="h-4 w-4 text-sky-600" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span x-text="course.duration"></span>
                                    </span>
                                    <span>&bull;</span>
                                    <span class="flex items-center gap-1">
                                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span x-text="course.certification"></span>
                                    </span>
                                </div>

                                <!-- Description -->
                                <p class="mt-4 text-sm leading-relaxed text-slate-600" x-text="course.description"></p>

                                <!-- Key Modules -->
                                <ul class="mt-6 space-y-2.5 border-t border-slate-100 pt-5">
                                    <template x-for="feature in course.features" :key="feature">
                                        <li class="flex items-center gap-2.5 text-xs font-bold text-slate-700">
                                            <span
                                                class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                                <svg class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                            </span>
                                            <span x-text="feature"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Card Action -->
                            <div class="mt-8 pt-2">
                                <a href="#schedule"
                                    :class="[
                                        'flex w-full items-center justify-center rounded-xl px-5 py-3 text-sm font-extrabold text-white shadow-sm transition-all',
                                        idx % 3 === 0 ? 'bg-emerald-600 hover:bg-emerald-700' : '',
                                        idx % 3 === 1 ? 'bg-rose-600 hover:bg-rose-700' : '',
                                        idx % 3 === 2 ? 'bg-amber-500 text-slate-950 hover:bg-amber-400' : ''
                                    ]">
                                    View Dates &amp; Register
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- WHY TRAIN WITH US (BENTO VALUE PROPOSITION) -->
        <section
            class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 py-20 text-white lg:py-28">
            <div class="pointer-events-none absolute -top-24 left-1/4 h-80 w-80 rounded-full bg-rose-500/20 blur-3xl"></div>
            <div
                class="pointer-events-none absolute -bottom-24 right-1/4 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl">
            </div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <span
                        class="inline-block rounded-full bg-emerald-400/15 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-emerald-300">
                        The Clinical Advantage
                    </span>
                    <h2 class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Taught by Active First Responders, Not Script Readers
                    </h2>
                    <p class="mt-4 text-base text-slate-300">
                        Muscle memory saves lives under high adrenaline. Our simulation-first approach replaces boring
                        slideshows with realistic emergency scenarios.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-6 md:grid-cols-3">
                    <!-- Feature 1: Rose/Coral -->
                    <div
                        class="rounded-2xl border border-rose-400/30 bg-white/5 p-8 backdrop-blur-sm transition hover:border-rose-400/60">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-orange-500 text-white shadow-lg shadow-rose-500/25">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-xl font-extrabold text-white">Smart QCPR Feedback Manikins</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            Practice on Bluetooth-connected clinical manikins that measure compression depth, recoil, and
                            rate in real time so you know your CPR works.
                        </p>
                    </div>

                    <!-- Feature 2: Sky/Cyan -->
                    <div
                        class="rounded-2xl border border-sky-400/30 bg-white/5 p-8 backdrop-blur-sm transition hover:border-sky-400/60">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-lg shadow-sky-500/25">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-xl font-extrabold text-white">Instant Digital Certification</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            Never wait weeks for paperwork. Receive your verifiable digital certificate and Apple/Google
                            Wallet card before you leave the classroom.
                        </p>
                    </div>

                    <!-- Feature 3: Emerald/Teal -->
                    <div
                        class="rounded-2xl border border-emerald-400/30 bg-white/5 p-8 backdrop-blur-sm transition hover:border-emerald-400/60">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 text-slate-950 shadow-lg shadow-emerald-500/25">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-xl font-extrabold text-white">Flexible Blended Learning</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            Complete self-paced interactive theory online from any device, cutting your in-person classroom
                            time in half without sacrificing hands-on mastery.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS & LEARNING FORMAT TOGGLE -->
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">

                    <!-- Left Column: Interactive Format Switcher -->
                    <div class="lg:col-span-6">
                        <span
                            class="inline-block rounded-full bg-sky-100 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-sky-800">
                            Seamless Enrollment
                        </span>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">
                            Choose How You Want to Get Certified
                        </h2>
                        <p class="mt-4 text-base font-medium text-slate-600">
                            Whether you prefer a fast-track blended format or traditional full-day classroom instruction,
                            both paths award the exact same 3-year credential.
                        </p>

                        <!-- Format Toggle Switch -->
                        <div
                            class="mt-8 inline-flex flex-wrap gap-1 rounded-2xl border border-slate-200 bg-slate-100 p-1.5">
                            <button type="button" @click="selectedFormat = 'blended'"
                                :class="selectedFormat === 'blended' ? 'bg-emerald-600 text-white shadow' :
                                    'text-slate-700 hover:text-slate-950'"
                                class="rounded-xl px-5 py-2.5 text-sm font-bold transition-all">
                                Blended (Online + 1 Day)
                            </button>
                            <button type="button" @click="selectedFormat = 'inperson'"
                                :class="selectedFormat === 'inperson' ? 'bg-sky-600 text-white shadow' :
                                    'text-slate-700 hover:text-slate-950'"
                                class="rounded-xl px-5 py-2.5 text-sm font-bold transition-all">
                                100% In-Person Classroom
                            </button>
                        </div>

                        <!-- Dynamic Format Details -->
                        <div
                            class="mt-8 rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 via-white to-sky-50/60 p-6 shadow-xs">
                            <div x-show="selectedFormat === 'blended'" x-transition>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="text-lg font-extrabold text-slate-900">Blended Learning Pathway</h4>
                                    <span
                                        class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-extrabold text-emerald-800">Saves
                                        50% Class Time</span>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Complete 6&ndash;7 hours of interactive modules at home at your own pace, followed by a
                                    single 7-hour practical skills workshop with our paramedics.
                                </p>
                            </div>

                            <div x-show="selectedFormat === 'inperson'" x-transition style="display: none;">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="text-lg font-extrabold text-slate-900">Traditional Classroom Pathway</h4>
                                    <span
                                        class="rounded-full bg-sky-100 px-3 py-1 text-xs font-extrabold text-sky-800">Zero
                                        Pre-Course Work</span>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Show up ready to learn. All theory, group discussions, and hands-on emergency
                                    simulations are completed across two consecutive instructor-led days.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: 3-Step Timeline -->
                    <div class="lg:col-span-6">
                        <div class="space-y-6">
                            <div class="flex gap-5 rounded-2xl border border-sky-100 bg-sky-50/40 p-6 shadow-xs">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-600 text-lg font-black text-white shadow-sm">
                                    01
                                </div>
                                <div>
                                    <h3 class="text-lg font-extrabold text-slate-900">Select Your Course &amp; Date</h3>
                                    <p class="mt-1 text-sm text-slate-600">
                                        Reserve your seat online in 60 seconds with instant calendar confirmation and
                                        pre-course access.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-5 rounded-2xl border border-amber-100 bg-amber-50/40 p-6 shadow-xs">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-lg font-black text-slate-950 shadow-sm">
                                    02
                                </div>
                                <div>
                                    <h3 class="text-lg font-extrabold text-slate-900">Hands-On Practical Workshop</h3>
                                    <p class="mt-1 text-sm text-slate-600">
                                        Practice CPR compressions, AED deployment, bleeding control, and choking maneuvers
                                        in small, supportive cohorts.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-5 rounded-2xl border border-emerald-300 bg-emerald-50/70 p-6 shadow-sm">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-lg font-black text-white shadow-sm">
                                    03
                                </div>
                                <div>
                                    <h3 class="text-lg font-extrabold text-slate-900">Download Your Official Certificate
                                    </h3>
                                    <p class="mt-1 text-sm text-slate-700">
                                        Walk out certified. Access your official PDF certificate and employer verification
                                        QR code immediately upon completion.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>     

        <!-- CORPORATE ON-SITE TRAINING BANNER CTA -->
        <section class="bg-white py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-8 py-14 text-white shadow-2xl shadow-rose-500/25 sm:px-14 lg:py-20">
                    <div
                        class="pointer-events-none absolute -right-16 -top-16 h-80 w-80 rounded-full bg-amber-300/25 blur-3xl">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-20 -left-16 h-72 w-72 rounded-full bg-emerald-300/20 blur-3xl">
                    </div>

                    <div class="relative grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-8">
                            <span
                                class="inline-block rounded-full bg-white/20 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-white backdrop-blur-xs">
                                Private Group Sessions (6 to 200+ Staff)
                            </span>
                            <h2 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">
                                Need Workplace First Aid Compliance at Your Facility?
                            </h2>
                            <p class="mt-4 max-w-2xl text-base font-medium text-rose-50">
                                We bring our instructors, manikins, and AED trainers directly to your office, school, or job
                                site&mdash;tailored to your industry hazards and shift schedule.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row lg:col-span-4 lg:justify-end">
                            <button type="button" @click="videoModal = true"
                                class="inline-flex items-center justify-center rounded-2xl bg-white px-7 py-4 text-base font-black text-rose-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-emerald-50 hover:text-emerald-800">
                                Request Group Quote
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CORPORATE QUOTE MODAL (ALPINE.JS) -->
        <div x-show="videoModal" x-transition.opacity style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-brand-950/80 p-4 backdrop-blur-sm">
            <div @click.away="videoModal = false"
                class="w-full max-w-lg rounded-2xl border border-brand-700 bg-white p-8 shadow-2xl">
                <div class="flex items-center justify-between border-b border-brand-100 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-secondary-700">On-Site Training</span>
                        <h3 class="text-xl font-extrabold text-brand-600">Request a Private Group Quote</h3>
                    </div>
                    <button @click="videoModal = false"
                        class="rounded-lg p-1.5 text-brand-400 hover:bg-brand-50 hover:text-brand-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="videoModal = false" class="mt-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-600">Organization /
                            Company Name</label>
                        <input type="text" required placeholder="Acme Logistics Inc."
                            class="mt-1.5 w-full rounded-xl border border-brand-200 px-4 py-2.5 text-sm text-brand-900 focus:border-brand-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-brand-600">Work
                                Email</label>
                            <input type="email" required placeholder="safety@company.com"
                                class="mt-1.5 w-full rounded-xl border border-brand-200 px-4 py-2.5 text-sm text-brand-900 focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-brand-600">Estimated
                                Participants</label>
                            <select
                                class="mt-1.5 w-full rounded-xl border border-brand-200 px-4 py-2.5 text-sm text-brand-900 focus:border-brand-500 focus:outline-none">
                                <option>6 – 12 Participants</option>
                                <option>13 – 24 Participants</option>
                                <option>25 – 50 Participants</option>
                                <option>50+ Participants</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-600">Preferred Course
                            Level</label>
                        <select
                            class="mt-1.5 w-full rounded-xl border border-brand-200 px-4 py-2.5 text-sm text-brand-900 focus:border-brand-500 focus:outline-none">
                            <option>Standard First Aid & CPR/AED Level C</option>
                            <option>Emergency First Aid & CPR/AED</option>
                            <option>Basic Life Support (BLS) Healthcare</option>
                            <option>Childcare & Pediatric First Aid</option>
                        </select>
                    </div>

                    <div class="pt-3">
                        <button type="submit"
                            class="w-full rounded-xl bg-brand-500 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-brand-600">
                            Send Custom Proposal Request
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

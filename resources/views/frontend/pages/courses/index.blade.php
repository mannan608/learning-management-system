@extends('frontend.layouts.app')

@section('content')
    <div
        x-data="{
            search: '',
            selectedCategory: 'all',
            selectedLocation: 'all',
            sortBy: 'popular',
            categories: [
                { id: 'all', label: 'All Courses' },
                { id: 'first-aid', label: 'First Aid' },
                { id: 'cpr', label: 'CPR' },
                { id: 'childcare', label: 'Childcare & Education' },
                { id: 'workplace', label: 'Workplace Safety' }
            ],
            locations: ['all', 'Sydney CBD', 'Parramatta', 'Melbourne Central', 'Online Only'],
            courses: [
                {
                    code: 'HLTAID011',
                    title: 'Provide First Aid & CPR',
                    category: 'first-aid',
                    badge: 'Most Popular',
                    badgeType: 'gold',
                    description: 'Complete workplace-approved first aid training covering CPR, AED, bleeding, burns, asthma, and anaphylaxis emergencies.',
                    duration: 'Online + 5.5 Hrs',
                    durationMinutes: 330,
                    validity: '3 Yrs (CPR 1 Yr)',
                    price: 135,
                    nextDate: 'Sat, 19 Dec • 9:00 AM',
                    location: 'Sydney CBD',
                    spotsLeft: 4,
                    popularRank: 1,
                    url: @js(isset($courseUrls['HLTAID011']) ? route('course.show', $courseUrls['HLTAID011']) : '#')
                },
                {
                    code: 'HLTAID009',
                    title: 'Provide Cardiopulmonary Resuscitation (CPR)',
                    category: 'cpr',
                    badge: 'Fast Express',
                    badgeType: 'cyan',
                    description: 'Annual CPR refresher teaching life-saving chest compressions, rescue breathing, and AED operation for adults and infants.',
                    duration: 'Online + 2 Hrs',
                    durationMinutes: 120,
                    validity: '1 Year',
                    price: 65,
                    nextDate: 'Mon, 21 Dec • 8:30 AM',
                    location: 'Parramatta',
                    spotsLeft: 9,
                    popularRank: 2,
                    url: @js(isset($courseUrls['HLTAID009']) ? route('course.show', $courseUrls['HLTAID009']) : '#')
                },
                {
                    code: 'HLTAID012',
                    title: 'Provide First Aid in an Education and Care Setting',
                    category: 'childcare',
                    badge: 'ACECQA Approved',
                    badgeType: 'green',
                    description: 'Designed for childcare workers, teachers, and parents covering paediatric CPR, asthma, anaphylaxis, and injury response.',
                    duration: 'Online + 6 Hrs',
                    durationMinutes: 360,
                    validity: '3 Yrs (CPR 1 Yr)',
                    price: 155,
                    nextDate: 'Tue, 22 Dec • 9:00 AM',
                    location: 'Melbourne Central',
                    spotsLeft: 3,
                    popularRank: 3,
                    url: @js(isset($courseUrls['HLTAID012']) ? route('course.show', $courseUrls['HLTAID012']) : '#')
                },
                {
                    code: 'UETDRRF004',
                    title: 'Perform Rescue from a Live LV Panel (LVR)',
                    category: 'workplace',
                    badge: 'Electrical Industry',
                    badgeType: 'blue',
                    description: 'Essential low-voltage switchboard rescue and CPR training for electricians and licensed tradespeople.',
                    duration: 'Online + 3.5 Hrs',
                    durationMinutes: 210,
                    validity: '1 Year',
                    price: 125,
                    nextDate: 'Wed, 23 Dec • 1:00 PM',
                    location: 'Parramatta',
                    spotsLeft: 6,
                    popularRank: 4,
                    url: @js(isset($courseUrls['UETDRRF004']) ? route('course.show', $courseUrls['UETDRRF004']) : '#')
                },
                {
                    code: 'HLTAID014',
                    title: 'Provide Advanced First Aid',
                    category: 'first-aid',
                    badge: 'Advanced',
                    badgeType: 'blue',
                    description: 'Comprehensive clinical first aid skills for workplace emergency response officers, lifeguards, and team leaders.',
                    duration: 'Online + 12 Hrs',
                    durationMinutes: 720,
                    validity: '3 Years',
                    price: 295,
                    nextDate: 'Sat, 26 Dec • 8:30 AM',
                    location: 'Sydney CBD',
                    spotsLeft: 8,
                    popularRank: 5,
                    url: @js(isset($courseUrls['HLTAID014']) ? route('course.show', $courseUrls['HLTAID014']) : '#')
                },
                {
                    code: '22556VIC',
                    title: 'Management of Asthma Risks & Emergencies',
                    category: 'childcare',
                    badge: '100% Online',
                    badgeType: 'green',
                    description: 'Learn to recognise asthma triggers, develop risk-minimisation plans, and administer emergency reliever medication.',
                    duration: '3 Hrs Self-Paced',
                    durationMinutes: 180,
                    validity: '3 Years',
                    price: 75,
                    nextDate: 'Start Immediately',
                    location: 'Online Only',
                    spotsLeft: 25,
                    popularRank: 6,
                    url: @js(isset($courseUrls['22556VIC']) ? route('course.show', $courseUrls['22556VIC']) : '#')
                }
            ],
            get filteredCourses() {
                let list = this.courses.filter(course => {
                    const q = this.search.trim().toLowerCase();
                    const matchesSearch = !q ||
                        course.title.toLowerCase().includes(q) ||
                        course.code.toLowerCase().includes(q) ||
                        course.description.toLowerCase().includes(q);
                    const matchesCategory = this.selectedCategory === 'all' || course.category === this.selectedCategory;
                    const matchesLocation = this.selectedLocation === 'all' || course.location === this.selectedLocation;
                    return matchesSearch && matchesCategory && matchesLocation;
                });

                if (this.sortBy === 'price-asc') {
                    list = [...list].sort((a, b) => a.price - b.price);
                } else if (this.sortBy === 'price-desc') {
                    list = [...list].sort((a, b) => b.price - a.price);
                } else if (this.sortBy === 'duration') {
                    list = [...list].sort((a, b) => a.durationMinutes - b.durationMinutes);
                } else {
                    list = [...list].sort((a, b) => a.popularRank - b.popularRank);
                }

                return list;
            },
            resetFilters() {
                this.search = '';
                this.selectedCategory = 'all';
                this.selectedLocation = 'all';
                this.sortBy = 'popular';
            }
        }"
        class="min-h-screen w-full bg-slate-50 pb-24 text-slate-800"
    >
        <!-- HERO BANNER -->
        <section class="relative overflow-hidden bg-[#182F5A] pt-12 pb-16 text-white lg:pt-16 lg:pb-20">
            <div class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full bg-[#2ab2e0]/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-12 h-80 w-80 rounded-full bg-[#1968b2]/30 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-slate-300">
                    <a href="#" class="transition hover:text-[#2ab2e0]">Home</a>
                    <iconify-icon icon="lucide:chevron-right" class="text-slate-500"></iconify-icon>
                    <span class="text-white">All Courses</span>
                </nav>

                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#70bf47]/40 bg-[#70bf47]/15 px-3 py-1 text-xs font-semibold text-[#9ee079]">
                        <iconify-icon icon="lucide:award" class="text-sm"></iconify-icon>
                        Nationally Recognised Training
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                        First Aid &amp; CPR Courses
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-slate-200 sm:text-lg">
                        Choose from flexible blended workshops, annual CPR refreshers, and specialist workplace qualifications with same-day digital certificates.
                    </p>
                </div>

                <!-- Trust Highlights Strip -->
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-semibold text-slate-200 sm:text-sm">
                    <span class="inline-flex items-center gap-2">
                        <iconify-icon icon="lucide:check-circle-2" class="text-base text-[#70bf47]"></iconify-icon>
                        Same-Day PDF Certificate
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <iconify-icon icon="lucide:check-circle-2" class="text-base text-[#2ab2e0]"></iconify-icon>
                        Active Paramedic Trainers
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <iconify-icon icon="lucide:check-circle-2" class="text-base text-[#e4ba70]"></iconify-icon>
                        Free 24-Hr Date Transfers
                    </span>
                </div>
            </div>
        </section>

        <!-- SEARCH & FILTER BAR (Overlaps Hero Slightly) -->
        <div class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-4 shadow-lg shadow-slate-200/60 sm:p-5">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                    <!-- Search Input -->
                    <div class="relative md:col-span-5">
                        <iconify-icon icon="lucide:search" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-lg text-slate-400"></iconify-icon>
                        <input
                            type="text"
                            x-model="search"
                            placeholder="Search by course name or code (e.g. HLTAID011)..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pr-4 pl-10 text-sm font-medium text-[#182F5A] placeholder-slate-400 transition focus:border-[#1968b2] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1968b2]/15"
                        >
                    </div>

                    <!-- Location Filter -->
                    <div class="relative md:col-span-4">
                        <iconify-icon icon="lucide:map-pin" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-lg text-[#1968b2]"></iconify-icon>
                        <select
                            x-model="selectedLocation"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pr-8 pl-10 text-sm font-semibold text-[#182F5A] transition focus:border-[#1968b2] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1968b2]/15"
                        >
                            <template x-for="loc in locations" :key="loc">
                                <option :value="loc" x-text="loc === 'all' ? 'All Locations & Online' : loc"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Sort Filter -->
                    <div class="relative md:col-span-3">
                        <iconify-icon icon="lucide:arrow-up-down" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-base text-slate-400"></iconify-icon>
                        <select
                            x-model="sortBy"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pr-8 pl-10 text-sm font-semibold text-[#182F5A] transition focus:border-[#1968b2] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1968b2]/15"
                        >
                            <option value="popular">Sort: Most Popular</option>
                            <option value="price-asc">Price: Low to High</option>
                            <option value="price-desc">Price: High to Low</option>
                            <option value="duration">Shortest Duration</option>
                        </select>
                    </div>
                </div>

                <!-- Category Pills -->
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <template x-for="cat in categories" :key="cat.id">
                            <button
                                type="button"
                                @click="selectedCategory = cat.id"
                                :class="selectedCategory === cat.id
                                    ? 'bg-[#182F5A] text-white shadow-sm'
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-[#182F5A]'"
                                class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                                x-text="cat.label"
                            ></button>
                        </template>
                    </div>

                    <p class="text-xs font-semibold text-slate-500">
                        Showing <span class="font-extrabold text-[#182F5A]" x-text="filteredCourses.length"></span>
                        <span x-text="filteredCourses.length === 1 ? 'course' : 'courses'"></span>
                    </p>
                </div>
            </div>
        </div>

        <!-- COURSE GRID -->
        <section class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div x-show="filteredCourses.length > 0" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="course in filteredCourses" :key="course.code">
                    <article
                        @click="if (course.url !== '#') window.location.href = course.url"
                        @keydown.enter="if (course.url !== '#') window.location.href = course.url"
                        :tabindex="course.url !== '#' ? 0 : -1"
                        :role="course.url !== '#' ? 'link' : null"
                        :aria-label="'View details for ' + course.title"
                        :class="course.url !== '#' ? 'cursor-pointer' : ''"
                        class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-[#1968b2]/40 hover:shadow-xl hover:shadow-slate-200/70">
                        <!-- Card Top Accent Strip -->
                        <div>
                           
                            <div class="p-6">
                                <!-- Code + Badge -->
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="rounded-lg bg-[#182F5A]/5 px-2.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#182F5A]" x-text="course.code"></span>

                                    <span
                                        :class="{
                                            'bg-[#e4ba70]/25 text-[#8a6523]': course.badgeType === 'gold',
                                            'bg-[#2ab2e0]/15 text-[#155b9d]': course.badgeType === 'cyan',
                                            'bg-[#70bf47]/15 text-[#498d26]': course.badgeType === 'green',
                                            'bg-[#1968b2]/10 text-[#1968b2]': course.badgeType === 'blue'
                                        }"
                                        class="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                                        x-text="course.badge"
                                    ></span>
                                </div>

                                <!-- Title & Description -->
                                <h2 class="mt-4 text-lg font-extrabold leading-snug text-[#182F5A] transition group-hover:text-[#1968b2]" x-text="course.title"></h2>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600" x-text="course.description"></p>

                                <!-- Meta Pills -->
                                <div class="mt-5 grid grid-cols-2 gap-2.5 text-xs font-semibold text-slate-600">
                                    <div class="flex items-center gap-1.5 rounded-xl bg-slate-50 px-3 py-2">
                                        <iconify-icon icon="lucide:clock" class="shrink-0 text-sm text-[#1968b2]"></iconify-icon>
                                        <span class="truncate" x-text="course.duration"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5 rounded-xl bg-slate-50 px-3 py-2">
                                        <iconify-icon icon="lucide:calendar-check" class="shrink-0 text-sm text-[#70bf47]"></iconify-icon>
                                        <span class="truncate" x-text="course.validity"></span>
                                    </div>
                                </div>

                                <!-- Next Session Info -->
                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                                    <div>
                                        <p class="font-medium text-slate-400">Next Session</p>
                                        <p class="mt-0.5 font-bold text-[#182F5A]" x-text="course.nextDate"></p>
                                    </div>
                                    <span
                                        :class="course.spotsLeft <= 4 ? 'bg-[#eb1d26]/10 text-[#eb1d26]' : 'bg-[#70bf47]/15 text-[#498d26]'"
                                        class="rounded-full px-2.5 py-1 text-[11px] font-bold"
                                        x-text="course.location === 'Online Only' ? 'Open Anytime' : (course.spotsLeft + ' spots left')"
                                    ></span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer: Price + Actions -->
                        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-6 py-4">
                            <div>
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">From</span>
                                <p class="text-xl font-extrabold text-[#182F5A]">
                                    <span x-text="'$' + course.price"></span>
                                    <span class="text-xs font-semibold text-slate-500">AUD</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a
                                    :href="course.url"
                                    class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-[#182F5A] transition hover:border-[#1968b2] hover:text-[#1968b2]"
                                >
                                    Details
                                </a>
                                <a
                                    :href="course.url"
                                    class="inline-flex items-center gap-1 rounded-xl bg-[#1968b2] px-4 py-2 text-xs font-bold text-white shadow-sm shadow-[#1968b2]/25 transition hover:bg-[#155b9d]"
                                >
                                    <span>Book</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-sm"></iconify-icon>
                                </a>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <!-- EMPTY STATE -->
            <div
                x-show="filteredCourses.length === 0"
                style="display: none;"
                class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center"
            >
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <iconify-icon icon="lucide:search-x" class="text-2xl"></iconify-icon>
                </div>
                <h3 class="mt-4 text-lg font-extrabold text-[#182F5A]">No matching courses found</h3>
                <p class="mt-1 text-sm text-slate-500">Try clearing your search or selecting a different category or location.</p>
                <button
                    type="button"
                    @click="resetFilters()"
                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#1968b2] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#155b9d]"
                >
                    <iconify-icon icon="lucide:rotate-ccw" class="text-sm"></iconify-icon>
                    Reset All Filters
                </button>
            </div>
        </section>

        <!-- WORKPLACE / GROUP TRAINING BANNER -->
        <section class="mx-auto mt-14 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-[#182F5A] p-8 text-white shadow-lg sm:p-10 lg:flex lg:items-center lg:justify-between lg:gap-8">
                <div class="pointer-events-none absolute -right-16 -bottom-16 h-64 w-64 rounded-full bg-[#2ab2e0]/20 blur-3xl"></div>

                <div class="relative max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#2ab2e0]">
                        <iconify-icon icon="lucide:users" class="text-sm"></iconify-icon>
                        Workplace Group Training
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Need to train 6 or more staff members?
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300 sm:text-base">
                        We deliver onsite First Aid &amp; CPR workshops directly at your workplace with flexible scheduling and discounted group pricing.
                    </p>
                </div>

                <div class="relative mt-6 flex shrink-0 flex-wrap gap-3 lg:mt-0">
                    <a
                        href="#"
                        class="inline-flex items-center gap-2 rounded-2xl bg-[#70bf47] px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:brightness-110"
                    >
                        <span>Request Group Quote</span>
                        <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection

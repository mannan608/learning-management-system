{{-- HERO SECTION --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('heroBooking', (courses, defaultCourseId) => ({
            courses,
            selectedCourse: String(defaultCourseId),
            selectedLocation: '',
            selectedSlotId: '',

            init() {
                this.resetLocation();
                this.$watch('selectedCourse', () => this.resetLocation());
                this.$watch('selectedLocation', () => this.resetSlot());
            },
            get course() {
                return this.courses[this.selectedCourse] ?? {};
            },
            get locations() {
                return [...new Set((this.course.slots ?? []).map(s => s.location))];
            },
            get slots() {
                return (this.course.slots ?? []).filter(s => s.location === this
                    .selectedLocation);
            },
            get slot() {
                return this.slots.find(s => s.id === this.selectedSlotId) ?? null;
            },
            get canBook() {
                return Boolean(this.course.isOpen && this.slot);
            },

            pickSlot(item) {
                this.selectedLocation = item.location;
                // Wait for the venue watcher to run before choosing the slot.
                this.$nextTick(() => this.selectedSlotId = item.id);
            },
            resetLocation() {
                this.selectedLocation = this.locations[0] ?? '';
                this.resetSlot();
            },
            resetSlot() {
                this.selectedSlotId = this.slots[0]?.id ?? '';
            },
        }));
    });
</script>

<section x-data="heroBooking(@js($heroData), @js($heroDefaultCourseId))" aria-labelledby="hero-title"
    class="relative overflow-hidden bg-gradient-to-br from-rose-50/90 via-white to-sky-50/90 pt-4 pb-12 lg:pt-6 lg:pb-16">
    <div aria-hidden="true">
        <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-rose-300/30 blur-3xl"></div>
        <div
            class="pointer-events-none absolute top-1/3 left-1/2 h-[450px] w-[450px] -translate-x-1/2 rounded-full bg-emerald-200/35 blur-3xl">
        </div>
        <div class="pointer-events-none absolute -bottom-24 right-0 h-96 w-96 rounded-full bg-sky-300/35 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Trust ribbon --}}
        <div
            class="mb-10 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-rose-200/80 bg-white/90 px-5 py-3  backdrop-blur-md">
            <div class="flex items-center gap-2.5">
                <span
                    class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-rose-600 to-red-500 text-white shadow-sm shadow-rose-500/30">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z" />
                    </svg>
                </span>
                <span class="text-xs font-extrabold uppercase tracking-wider text-rose-700">First
                    Aid Training</span>
            </div>
            <ul class="hidden sm:flex flex-wrap items-center gap-2.5 text-xs font-bold">
                @foreach ([['Same-Day PDF Certificate', 'bg-emerald-50 border-emerald-200 text-emerald-700', 'bg-emerald-500'], ['Hands-On Manikin Practice', 'bg-sky-50 border-sky-200 text-sky-700', 'bg-sky-500'], ['Practical, Focused Classes', 'bg-amber-50 border-amber-200 text-amber-800', 'bg-amber-500']] as [$label, $pill, $dot])
                    <li class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 {{ $pill }}">
                        <span class="h-2 w-2 rounded-full {{ $dot }}"
                            aria-hidden="true"></span>{{ $label }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-10">
            {{-- Left column --}}
            <div class="lg:col-span-7">
                <h1 id="hero-title"
                    class="text-4xl font-black tracking-tight text-slate-900 sm:text-5xl lg:text-[3.45rem] leading-[1.1]">
                    Learn Real-World
                    <span
                        class="bg-gradient-to-r from-rose-600 via-red-500 to-orange-500 bg-clip-text text-transparent">First
                        Aid &amp; CPR</span>
                    <span class="block sm:inline">With <span
                            class="underline decoration-emerald-400 decoration-4 underline-offset-4">Confidence.</span></span>
                </h1>
                <p class="mt-5 max-w-2xl text-lg font-medium leading-relaxed text-slate-600">
                    Practical, supportive certification taught by active paramedics and emergency medics. Complete short
                    online theory at home, then master hands-on skills in class.
                </p>

                {{-- Course cards --}}
                <div class="mt-8">
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-500">1. Choose a course to
                        preview hands-on skills</p>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                        @forelse ($heroCourses as $course)
                            <button type="button" @click="selectedCourse = '{{ $course['id'] }}'"
                                :aria-pressed="selectedCourse === '{{ $course['id'] }}'"
                                :class="selectedCourse === '{{ $course['id'] }}' ? '{{ $course['theme']['active'] }}' :
                                    '{{ $course['theme']['inactive'] }}'"
                                class="flex flex-col items-start rounded-2xl border p-4 text-left transition-all duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">
                                <span class="flex w-full items-center justify-between">
                                    <span
                                        class="rounded-lg {{ $course['theme']['codeBg'] }} px-2.5 py-0.5 text-[11px] font-extrabold shadow-sm">{{ $course['code'] }}</span>
                                    <span
                                        class="text-base font-black {{ $course['theme']['priceText'] }}">{{ $course['price'] }}</span>
                                </span>
                                <span
                                    class="mt-2.5 text-sm font-extrabold leading-snug text-slate-900">{{ $course['name'] }}</span>
                                <span
                                    class="mt-1 text-[11px] font-bold {{ $course['theme']['hintText'] }}">{{ $course['hint'] }}</span>
                            </button>
                        @empty
                            <p class="text-sm font-medium text-slate-600 sm:col-span-3">New course dates are coming
                                soon.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Course snapshot --}}
                {{-- Course snapshot (uses the heroBooking Alpine scope) --}}
                <div :class="course.cardBorder" x-show="course.name"
                    class="mt-4 rounded-2xl border p-5 shadow-md transition-all duration-300">
                    {{-- Header --}}
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h3 class="text-base font-black tracking-tight text-[#182F5A]" x-text="course.name"></h3>
                            <span :class="course.badgeBg"
                                class="inline-flex shrink-0 items-center gap-1 rounded-full border px-3 py-0.5 text-xs font-extrabold">
                                <span class="opacity-75">AUD</span>
                                <span x-text="course.price"></span>
                            </span>
                        </div>

                        {{-- One centre: top-right corner --}}
                        <template x-if="locations.length === 1">
                            <div
                                class="flex items-center gap-2 rounded-xl border border-[#1968b2]/15 bg-[#1968b2]/[0.04] px-3 py-1.5 text-right">
                                <iconify-icon icon="lucide:building-2" class="text-base text-[#1968b2]"
                                    aria-hidden="true"></iconify-icon>
                                <div class="leading-tight">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Training
                                        Center</p>
                                    <p class="text-xs font-extrabold text-[#182F5A]"
                                        x-text="course.centers?.[0]?.name ?? locations[0]"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <p class="mt-2 line-clamp-2 text-xs font-medium leading-relaxed text-slate-600"
                        x-text="course.tagline"></p>

                    <div class="mt-3.5 border-t border-slate-200/80 pt-3.5">
                        {{-- Two or more centres: full block --}}
                        <div x-show="locations.length > 1" x-cloak class="mb-3.5">
                            <div class="flex items-center justify-between">
                                <p class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#182F5A]">
                                    <iconify-icon icon="lucide:building-2" class="text-sm text-[#1968b2]"
                                        aria-hidden="true"></iconify-icon>
                                    <span>Training Centers</span>
                                </p>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600"
                                    x-text="`${(course.centers ?? []).length} locations`"></span>
                            </div>

                            <ul class="mt-2 flex flex-wrap gap-2">
                                <template x-for="center in (course.centers ?? [])" :key="center.id">
                                    <li
                                        class="min-w-[190px] flex-1 rounded-xl border border-slate-200/90 bg-slate-50/70 px-3.5 py-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-xs font-extrabold text-[#182F5A]" x-text="center.name"></p>
                                            <span
                                                class="rounded-full bg-[#70bf47]/15 px-2 py-0.5 text-[10px] font-bold text-[#3f7a20]"
                                                x-text="`${center.slotsCount} ${center.slotsCount === 1 ? 'Slot' : 'Slots'}`"></span>
                                        </div>
                                        <p x-show="center.sessions"
                                            class="mt-1 inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                                            <iconify-icon icon="lucide:clock" class="text-[#2ab2e0]"
                                                aria-hidden="true"></iconify-icon>
                                            <span x-text="center.sessions"></span>
                                        </p>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <ul x-show="course.includes_cpr?.length" class="flex flex-wrap gap-2">
                            <template x-for="item in (course.includes_cpr ?? [])" :key="item">
                                <li
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200/90 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 shadow-sm">
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Footer --}}
                    <div
                        class="mt-4 flex flex-col gap-3 border-t border-slate-200/80 pt-3.5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                            <iconify-icon icon="lucide:info" class="shrink-0 text-sm text-[#1968b2]"
                                aria-hidden="true"></iconify-icon>
                            <span>Note: Price may vary by slot and training center.</span>
                        </p>
                        <a :href="course.url"
                            class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-[#1968b2] to-[#155b9d] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:from-[#155b9d] hover:to-[#182F5A] focus:outline-none focus:ring-2 focus:ring-[#2ab2e0]/50">
                            <span>View More Details</span>
                            <iconify-icon icon="lucide:arrow-right" class="text-sm" aria-hidden="true"></iconify-icon>
                        </a>
                    </div>
                </div>

                {{-- 3-step journey --}}
                <ol class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach ([['Book Online', 'Pick date & venue', 'border-sky-200/80 bg-sky-50/80', 'bg-sky-600 text-white'], ['Practical Class', 'Hands-on simulation', 'border-amber-200/80 bg-amber-50/80', 'bg-amber-500 text-slate-950'], ['Certified Today', 'Instant digital card', 'border-emerald-200/80 bg-emerald-50/80', 'bg-emerald-600 text-white']] as [$title, $text, $card, $number])
                        <li class="flex items-center gap-3 rounded-xl border p-3 {{ $card }}">
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-xs font-black shadow-sm {{ $number }}">{{ $loop->iteration }}</span>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">{{ $title }}</p>
                                <p class="text-[11px] font-medium text-slate-600">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Right column: booking card --}}
            <div class="lg:col-span-5">
                <div
                    class="relative overflow-hidden rounded-3xl border border-white bg-white shadow-2xl shadow-rose-950/10">
                    <div class="relative h-56 w-full overflow-hidden bg-slate-900">
                        <img :src="course.image"
                            :alt="`${course.name ?? 'Course'} training`" width="900"
                            height="600" fetchpriority="high" class="h-full w-full object-cover object-center">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-rose-950/25 to-transparent">
                        </div>
                        <div
                            class="absolute top-4 right-4 flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 shadow-md backdrop-blur-md">
                            <span :class="course.pillBg" class="h-2.5 w-2.5 rounded-full motion-safe:animate-ping"
                                aria-hidden="true"></span>
                            <span class="text-xs font-extrabold text-slate-900">Paramedic-Led Training</span>
                        </div>
                        <div class="absolute bottom-4 left-5 right-5 flex items-end justify-between gap-3">
                            <div>
                                <span :class="course.pillBg"
                                    class="inline-block rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider">Instant
                                    Seat Finder</span>
                                <h2 class="mt-1 text-xl font-black text-white">Find a Class Near You</h2>
                            </div>
                            <span :class="course.pillBg"
                                class="rounded-2xl px-4 py-1.5 text-lg font-black shadow-lg transition-colors duration-300"
                                x-text="course.price"></span>
                        </div>
                    </div>

                    <div class="bg-white p-6 sm:p-7">
                        <form action="{{ route('checkout.index') }}" method="GET" class="space-y-4">
                            <div>
                                <label for="hero-course"
                                    class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">Selected
                                    Course</label>
                                <select id="hero-course" name="course_id" x-model="selectedCourse"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-3 text-sm font-bold text-slate-900 focus:border-rose-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500/30">
                                    @foreach ($heroCourses as $course)
                                        <option value="{{ $course['id'] }}" @selected($course['id'] == $heroDefaultCourseId)>
                                            {{ $course['code'] }} — {{ $course['name'] }} ({{ $course['price'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="hero-venue"
                                    class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">Training
                                    Venue</label>
                                <select id="hero-venue" x-model="selectedLocation" :disabled="!locations.length"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-3 text-sm font-bold text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500/30">
                                    <template x-for="location in locations" :key="location">
                                        <option :value="location" :selected="location === selectedLocation"
                                            x-text="location"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="hero-slot"
                                        class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">Available
                                        Sessions</label>
                                    <span x-show="slot" aria-live="polite"
                                        class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-extrabold text-rose-700"
                                        x-text="slot ? `${slot.seats} ${slot.seats === 1 ? 'spot' : 'spots'} left` : ''"></span>
                                </div>
                                <select id="hero-slot" name="slot_id" x-model="selectedSlotId"
                                    :disabled="!slots.length"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-3 text-sm font-bold text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                                    <template x-for="item in slots" :key="item.id">
                                        <option :value="item.id" :selected="item.id === selectedSlotId"
                                            x-text="item.label"></option>
                                    </template>
                                </select>
                                <p x-show="!slots.length" x-cloak class="mt-2 text-xs font-medium text-slate-600">No
                                    sessions are open for booking right now. Please choose another course.</p>
                            </div>

                            <div class="pt-2">
                                <button type="submit" :disabled="!canBook"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-6 py-4 text-base font-black text-white shadow-xl shadow-rose-500/30 transition-all hover:-translate-y-0.5 hover:brightness-110 disabled:pointer-events-none disabled:opacity-50">
                                    <span
                                        x-text="course.isOpen === false ? 'Enrolment Closed' : 'Reserve My Seat Now'">Reserve
                                        My Seat Now</span>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                        stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </button>
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs">
                                <span class="font-medium text-slate-500">Booking for 6+ staff?</span>
                                <button type="button" @click="videoModal = true"
                                    class="font-extrabold text-sky-700 underline decoration-emerald-500 decoration-2 underline-offset-4 hover:text-rose-600">Request
                                    On-Site Group Quote →</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

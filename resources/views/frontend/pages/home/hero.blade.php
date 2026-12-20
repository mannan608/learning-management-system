<!-- HERO SECTION (VIBRANT LIGHT MEDICAL & EMERGENCY PALETTE) -->
<section 
    x-data="{
        selectedCourse: 'hltaid011',
        selectedLocation: 'Sydney CBD Training Center',
        selectedDate: 'Sat, 19 Dec • 9:00 AM',
        courses: {
            'hltaid011': {
                code: 'HLTAID011',
                name: 'Provide First Aid & CPR',
                tagline: 'The complete workplace & everyday emergency standard.',
                duration: 'Online Theory + 5.5 Hrs Practical',
                validity: '3 Years (CPR 12 Months)',
                price: '$135',
                badgeBg: 'bg-emerald-100 text-emerald-700 border-emerald-200',
                cardBorder: 'border-emerald-500 bg-gradient-to-br from-emerald-50 via-teal-50/70 to-white shadow-emerald-500/15',
                pillBg: 'bg-emerald-600 text-white',
                skills: ['CPR & AED Defibrillation', 'Bleeding, Burns & Fractures', 'Asthma & Anaphylaxis']
            },
            'hltaid009': {
                code: 'HLTAID009',
                name: 'Provide CPR Express',
                tagline: 'Essential annual resuscitation & AED refresher.',
                duration: 'Online Theory + 2 Hrs Practical',
                validity: '12 Months Accredited',
                price: '$65',
                badgeBg: 'bg-rose-100 text-rose-700 border-rose-200',
                cardBorder: 'border-rose-500 bg-gradient-to-br from-rose-50 via-red-50/70 to-white shadow-rose-500/15',
                pillBg: 'bg-rose-600 text-white',
                skills: ['Adult, Child & Infant CPR', 'AED Pad Placement & Shock', 'Unconscious Casualty Care']
            },
            'hltaid012': {
                code: 'HLTAID012',
                name: 'Childcare & Education First Aid',
                tagline: 'ACECQA approved for educators, teachers & parents.',
                duration: 'Online Theory + 6 Hrs Practical',
                validity: '3 Years Accredited',
                price: '$155',
                badgeBg: 'bg-amber-100 text-amber-800 border-amber-200',
                cardBorder: 'border-amber-500 bg-gradient-to-br from-amber-50 via-orange-50/70 to-white shadow-amber-500/15',
                pillBg: 'bg-amber-500 text-slate-950',
                skills: ['Infant Choking & CPR', 'EpiPen & Anaphylaxis Action', 'Childhood Asthma & Febrile']
            }
        }
    }"
    class="relative overflow-hidden bg-gradient-to-br from-rose-50/90 via-white to-sky-50/90 pt-4 pb-12 lg:pt-6 lg:pb-16"
>
    <!-- Colorful Ambient Mesh Blobs -->
    <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-rose-300/30 blur-3xl"></div>
    <div class="pointer-events-none absolute top-1/3 left-1/2 h-[450px] w-[450px] -translate-x-1/2 rounded-full bg-emerald-200/35 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 right-0 h-96 w-96 rounded-full bg-sky-300/35 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Top Colorful Accreditation & Trust Ribbon -->
        <div class="mb-10 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-rose-200/80 bg-white/90 px-5 py-3 shadow-sm backdrop-blur-md">
            <div class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-rose-600 to-red-500 text-white shadow-sm shadow-rose-500/30">
                    <!-- First Aid Cross Icon -->
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                    </svg>
                </span>
                <span class="text-xs font-extrabold uppercase tracking-wider text-rose-700">
                    Nationally Recognised First Aid Training
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Same-Day PDF Certificate
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 border border-sky-200 px-3 py-1 text-sky-700">
                    <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                    100% Hands-On Manikin Practice
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-amber-800">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    Zero Boring Lectures
                </span>
            </div>
        </div>

        <!-- Main Asymmetric 12-Column Grid -->
        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-10">
            
            <!-- LEFT COLUMN (7 Cols) -->
            <div class="lg:col-span-7">
                <h1 class="text-4xl font-black tracking-tight text-slate-900 sm:text-5xl lg:text-[3.45rem] leading-[1.1]">
                    Learn Real-World 
                    <span class="bg-gradient-to-r from-rose-600 via-red-500 to-orange-500 bg-clip-text text-transparent">
                        First Aid & CPR
                    </span> 
                    <span class="block sm:inline">
                        With <span class="underline decoration-emerald-400 decoration-4 underline-offset-4">Confidence.</span>
                    </span>
                </h1>

                <p class="mt-5 max-w-2xl text-lg font-medium leading-relaxed text-slate-600">
                    Fast, practical, and stress-free certification taught by active paramedics and emergency medics. Complete short online theory at home, then master hands-on skills in class.
                </p>

                <!-- Color-Coded Course Selector Cards -->
                <div class="mt-8">
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-500">
                        1. Choose a course to preview hands-on skills:
                    </p>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                        
                        <!-- Card 1: Emerald (Workplace First Aid) -->
                        <button 
                            type="button"
                            @click="selectedCourse = 'hltaid011'"
                            :class="selectedCourse === 'hltaid011' 
                                ? 'border-emerald-500 bg-gradient-to-br from-emerald-50 to-teal-50 shadow-lg shadow-emerald-500/15 ring-2 ring-emerald-500/30 -translate-y-0.5' 
                                : 'border-slate-200/90 bg-white/90 hover:border-emerald-400 hover:bg-emerald-50/40'"
                            class="flex flex-col items-start rounded-2xl border p-4 text-left transition-all duration-200">
                            <div class="flex w-full items-center justify-between">
                                <span class="rounded-lg bg-emerald-600 px-2.5 py-0.5 text-[11px] font-extrabold text-white shadow-sm">HLTAID011</span>
                                <span class="text-base font-black text-emerald-700">$135</span>
                            </div>
                            <span class="mt-2.5 text-sm font-extrabold leading-snug text-slate-900">First Aid & CPR</span>
                            <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                ★ Most Popular
                            </span>
                        </button>

                        <!-- Card 2: Rose/Red (CPR Express) -->
                        <button 
                            type="button"
                            @click="selectedCourse = 'hltaid009'"
                            :class="selectedCourse === 'hltaid009' 
                                ? 'border-rose-500 bg-gradient-to-br from-rose-50 to-red-50 shadow-lg shadow-rose-500/15 ring-2 ring-rose-500/30 -translate-y-0.5' 
                                : 'border-slate-200/90 bg-white/90 hover:border-rose-400 hover:bg-rose-50/40'"
                            class="flex flex-col items-start rounded-2xl border p-4 text-left transition-all duration-200">
                            <div class="flex w-full items-center justify-between">
                                <span class="rounded-lg bg-rose-600 px-2.5 py-0.5 text-[11px] font-extrabold text-white shadow-sm">HLTAID009</span>
                                <span class="text-base font-black text-rose-700">$65</span>
                            </div>
                            <span class="mt-2.5 text-sm font-extrabold leading-snug text-slate-900">Provide CPR</span>
                            <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-bold text-rose-700">
                                ⚡ 2-Hr Express
                            </span>
                        </button>

                        <!-- Card 3: Amber/Orange (Childcare First Aid) -->
                        <button 
                            type="button"
                            @click="selectedCourse = 'hltaid012'"
                            :class="selectedCourse === 'hltaid012' 
                                ? 'border-amber-500 bg-gradient-to-br from-amber-50 to-orange-50 shadow-lg shadow-amber-500/15 ring-2 ring-amber-500/30 -translate-y-0.5' 
                                : 'border-slate-200/90 bg-white/90 hover:border-amber-400 hover:bg-amber-50/40'"
                            class="flex flex-col items-start rounded-2xl border p-4 text-left transition-all duration-200">
                            <div class="flex w-full items-center justify-between">
                                <span class="rounded-lg bg-amber-500 px-2.5 py-0.5 text-[11px] font-extrabold text-slate-950 shadow-sm">HLTAID012</span>
                                <span class="text-base font-black text-amber-700">$155</span>
                            </div>
                            <span class="mt-2.5 text-sm font-extrabold leading-snug text-slate-900">Childcare First Aid</span>
                            <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-bold text-amber-700">
                                ✔ ACECQA Approved
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Dynamic Course Snapshot Box (Color-Synced with Selected Course) -->
                <div 
                    :class="courses[selectedCourse].cardBorder"
                    class="mt-4 rounded-2xl border p-5 shadow-md transition-all duration-300">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-3.5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-base font-black text-slate-900" x-text="courses[selectedCourse].name"></span>
                                <span :class="courses[selectedCourse].badgeBg" class="rounded-full border px-3 py-0.5 text-xs font-bold" x-text="courses[selectedCourse].duration"></span>
                            </div>
                            <p class="mt-1 text-xs font-medium text-slate-600" x-text="courses[selectedCourse].tagline"></p>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Certificate Validity</span>
                            <span class="text-xs font-extrabold text-slate-800" x-text="courses[selectedCourse].validity"></span>
                        </div>
                    </div>

                    <!-- Practical Skills Pills -->
                    <div class="mt-3.5 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-extrabold text-slate-700 mr-1">You'll master:</span>
                        <template x-for="skill in courses[selectedCourse].skills" :key="skill">
                            <span class="inline-flex items-center gap-1.5 rounded-xl bg-white border border-slate-200/90 px-3 py-1.5 text-xs font-bold text-slate-800 shadow-xs">
                                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </span>
                                <span x-text="skill"></span>
                            </span>
                        </template>
                    </div>
                </div>

                <!-- Vibrant 3-Step Visual Journey Cards -->
                <div class="mt-7 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="flex items-center gap-3 rounded-xl border border-sky-200/80 bg-sky-50/80 p-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sky-600 text-xs font-black text-white shadow-sm">1</span>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Book Online</p>
                            <p class="text-[11px] font-medium text-slate-600">Pick date & venue</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-amber-200/80 bg-amber-50/80 p-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-xs font-black text-slate-950 shadow-sm">2</span>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Practical Class</p>
                            <p class="text-[11px] font-medium text-slate-600">Hands-on simulation</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-emerald-200/80 bg-emerald-50/80 p-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-xs font-black text-white shadow-sm">3</span>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Certified Today</p>
                            <p class="text-[11px] font-medium text-slate-600">Instant digital card</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN (5 Cols): Colorful Booking Card -->
            <div class="lg:col-span-5">
                <div class="relative rounded-3xl border border-white bg-white shadow-2xl shadow-rose-950/10 overflow-hidden">
                    
                    <!-- Top Visual Banner Image -->
                    <div class="relative h-56 w-full overflow-hidden bg-slate-900">
                        <img 
                            src="https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=80" 
                            alt="Instructor guiding student through CPR chest compressions" 
                            class="h-full w-full object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-rose-950/25 to-transparent"></div>
                        
                        <!-- Top Right Floating Badge -->
                        <div class="absolute top-4 right-4 flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 shadow-md backdrop-blur-md">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-600 animate-ping"></span>
                            <span class="text-xs font-extrabold text-slate-900">Paramedic-Led Training</span>
                        </div>

                        <!-- Bottom Image Caption & Dynamic Color Price Tag -->
                        <div class="absolute bottom-4 left-5 right-5 flex items-end justify-between">
                            <div>
                                <span class="inline-block rounded-md bg-rose-600 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                    Instant Seat Finder
                                </span>
                                <h2 class="mt-1 text-xl font-black text-white">Find a Class Near You</h2>
                            </div>
                            <span 
                                :class="courses[selectedCourse].pillBg"
                                class="rounded-2xl px-4 py-1.5 text-lg font-black shadow-lg transition-colors duration-300" 
                                x-text="courses[selectedCourse].price">
                            </span>
                        </div>
                    </div>

                    <!-- Colorful Interactive Quick-Book Form -->
                    <div class="p-6 sm:p-7 bg-white">
                        <form action="#schedule" method="GET" class="space-y-4">
                            <!-- Course Dropdown -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">Selected Course</label>
                                <select 
                                    x-model="selectedCourse"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-3 text-sm font-bold text-slate-900 focus:border-rose-500 focus:bg-white focus:outline-none">
                                    <option value="hltaid011">HLTAID011 — Provide First Aid & CPR ($135)</option>
                                    <option value="hltaid009">HLTAID009 — Provide CPR Express ($65)</option>
                                    <option value="hltaid012">HLTAID012 — Childcare & Education First Aid ($155)</option>
                                </select>
                            </div>

                            <!-- Location Selector -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">Training Venue</label>
                                <select 
                                    x-model="selectedLocation"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-3 text-sm font-bold text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none">
                                    <option>Sydney CBD Training Center</option>
                                    <option>Parramatta Medical Hub</option>
                                    <option>Melbourne Central Campus</option>
                                    <option>Brisbane Southbank Suite</option>
                                    <option>On-Site at My Workplace (Group)</option>
                                </select>
                            </div>

                            <!-- Next Available Session Selector -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">Next Available Date</label>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-extrabold text-rose-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                        4 Spots Left
                                    </span>
                                </div>
                                <select 
                                    x-model="selectedDate"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-3 text-sm font-bold text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none">
                                    <option>Sat, 19 Dec • 9:00 AM – 2:30 PM</option>
                                    <option>Mon, 21 Dec • 9:30 AM – 3:00 PM</option>
                                    <option>Wed, 23 Dec • 5:30 PM – 8:30 PM (Evening)</option>
                                </select>
                            </div>

                            <!-- High-Energy Gradient CTA Button -->
                            <div class="pt-2">
                                <a href="{{route('checkout')}}" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-rose-600 via-red-600 to-orange-500 px-6 py-4 text-base font-black text-white shadow-xl shadow-rose-500/30 transition-all hover:brightness-110 hover:-translate-y-0.5">
                                    <span>Reserve My Seat Now</span>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>

                            <!-- Secondary Workplace Link -->
                            <div class="flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs">
                                <span class="font-medium text-slate-500">Booking for 6+ staff?</span>
                                <button type="button" @click="videoModal = true" class="font-extrabold text-sky-700 underline decoration-emerald-500 decoration-2 underline-offset-4 hover:text-rose-600">
                                    Request On-Site Group Quote →
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
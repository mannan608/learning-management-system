@extends('student.layouts.app')

@section('content')
    <main x-data="studentDashboard()" class="max-w-7xl mx-auto space-y-6">

        <!-- 1. Modern Split-Glass Welcome Banner -->
        <section
            class="relative overflow-hidden rounded-3xl bg-[#182F5A] text-white shadow-xl shadow-[#182F5A]/15 ring-1 ring-white/10">
            <!-- Ambient Mesh & Grid -->
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_18%_25%,rgba(42,178,224,0.28),transparent_48%),radial-gradient(circle_at_88%_75%,rgba(228,186,112,0.22),transparent_45%)]">
            </div>
            <div class="absolute inset-0 opacity-[0.06]"
                style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 28px 28px;">
            </div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 p-6 sm:p-8 items-center">
                <!-- Left Greeting & CTAs -->
                <div class="lg:col-span-7 space-y-4">
                    @php
                        $hour = now()->hour;
                        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
                        $firstName = explode(' ', auth()->user()->name ?? 'Alex')[0];
                    @endphp

                    <div class="flex flex-wrap items-center gap-2.5">
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#e4ba70] backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-[#70bf47] animate-pulse"></span>
                            Student Workspace &bull; 2026
                        </span>
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/20 text-[11px] font-medium text-slate-200">
                            <iconify-icon icon="lucide:sparkles" class="text-sm text-[#2ab2e0]"></iconify-icon>
                            <span x-text="`${activeCourses.length} Active`"></span>
                        </span>
                    </div>

                    <div class="space-y-1.5">
                        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight leading-tight">
                            {{ $greeting }}, <span class="text-[#e4ba70]">{{ $firstName }}</span>
                        </h1>
                        <p class="text-slate-200/90 text-sm sm:text-base max-w-xl leading-relaxed">
                            Keep your momentum going—finish your remaining modules, attend upcoming sessions, or complete
                            your pending checkouts.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#enrolled-courses"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#e4ba70] hover:bg-[#d8ab5b] text-[#182F5A] font-bold text-sm shadow-sm transition hover:-translate-y-0.5">
                            <iconify-icon icon="lucide:play" class="text-base"></iconify-icon>
                            Resume Learning
                        </a>
                        <a href="#checkout-courses"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold text-sm backdrop-blur-sm transition">
                            <iconify-icon icon="lucide:shopping-bag" class="text-base text-[#2ab2e0]"></iconify-icon>
                            Pending Checkouts
                            <span x-show="checkoutCourses.length > 0"
                                class="px-1.5 py-0.5 text-[10px] font-extrabold rounded-md bg-white text-[#182F5A]"
                                x-text="checkoutCourses.length"></span>
                        </a>
                    </div>
                </div>

                <!-- Right Frosted Snapshot Card -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/15 p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-200">Learning
                                Snapshot</span>
                            <iconify-icon icon="lucide:graduation-cap" class="text-xl text-[#e4ba70]"></iconify-icon>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5">
                            <div class="rounded-xl bg-[#182F5A]/55 border border-white/10 p-3">
                                <p class="text-[10px] uppercase tracking-wide text-slate-300">Active</p>
                                <p class="text-xl font-bold text-white mt-0.5" x-text="activeCourses.length"></p>
                            </div>
                            <div class="rounded-xl bg-[#182F5A]/55 border border-white/10 p-3">
                                <p class="text-[10px] uppercase tracking-wide text-slate-300">Completed</p>
                                <p class="text-xl font-bold text-[#70bf47] mt-0.5" x-text="completedCourses.length"></p>
                            </div>
                            <div class="rounded-xl bg-[#182F5A]/55 border border-white/10 p-3">
                                <p class="text-[10px] uppercase tracking-wide text-slate-300">Quiz Avg</p>
                                <p class="text-xl font-bold text-[#e4ba70] mt-0.5" x-text="averageQuizScore + '%'"></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-white/10 text-xs">
                            <span class="text-slate-200 inline-flex items-center gap-1.5">
                                <iconify-icon icon="lucide:award" class="text-base text-[#70bf47]"></iconify-icon>
                                <span
                                    x-text="`${totalCertificates} Certificate${totalCertificates === 1 ? '' : 's'} earned`"></span>
                            </span>
                            <span class="font-semibold text-[#e4ba70]"
                                x-text="'$' + checkoutTotal.toFixed(2) + ' due'"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Main Content Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 lg:gap-7">
            <!-- Left 2 Columns: Courses (Active / Completed Tabs Only) -->
            <section id="enrolled-courses" class="xl:col-span-2 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#182F5A] tracking-tight">My Courses</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Click any course card to view tasks, study materials, and
                            certificates.</p>
                    </div>

                    <!-- Tabs: Active & Completed only -->
                    <div class="inline-flex p-1 bg-slate-100 rounded-xl self-start sm:self-auto ring-1 ring-slate-200/70">
                        <button @click="courseTab = 'active'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                            :class="courseTab === 'active' ? 'bg-white text-[#182F5A] shadow-sm' :
                                'text-slate-500 hover:text-[#182F5A]'">
                            <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                            <span>Active</span>
                            <span class="px-1.5 py-0.2 rounded-md text-[10px] font-bold bg-[#1968b2]/10 text-[#1968b2]"
                                x-text="activeCourses.length"></span>
                        </button>

                        <button @click="courseTab = 'completed'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                            :class="courseTab === 'completed' ? 'bg-white text-[#182F5A] shadow-sm' :
                                'text-slate-500 hover:text-[#182F5A]'">
                            <iconify-icon icon="lucide:check-circle-2" class="text-sm"></iconify-icon>
                            <span>Completed</span>
                            <span class="px-1.5 py-0.2 rounded-md text-[10px] font-bold bg-[#70bf47]/15 text-[#4d932b]"
                                x-text="completedCourses.length"></span>
                        </button>
                    </div>
                </div>

                <!-- Course Cards Grid -->
                <div class="grid grid-cols-1 gap-4" :class="visibleCourses.length === 1 ? 'md:grid-cols-1' : 'md:grid-cols-2'">
                    <div x-show="visibleCourses.length === 0" x-cloak
                        class="md:col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                        <iconify-icon :icon="courseTab === 'completed' ? 'lucide:check-circle-2' : 'lucide:book-open'"
                            class="text-3xl text-slate-300"></iconify-icon>
                        <h3 class="mt-3 text-sm font-bold text-[#182F5A]"
                            x-text="courseTab === 'completed' ? 'No completed courses yet' : 'No active courses yet'"></h3>
                        <p class="mt-1 text-xs text-slate-500"
                            x-text="courseTab === 'completed' ? 'Your completed courses will appear here.' : 'Your active enrollments will appear here.'"></p>
                    </div>
                    <template x-for="course in visibleCourses" :key="course.id">
                        <article @click="window.location.href = '{{ route('student.enroll-course', ['courseId' => '__COURSE_ID__']) }}'.replace('__COURSE_ID__', course.id)"
                            class="group cursor-pointer bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm hover:shadow-md hover:ring-[#1968b2]/35 transition-all flex flex-col overflow-hidden">
                       
                            <div class="p-5 flex-1 flex flex-col gap-4">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span
                                                class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide"
                                                :class="course.status === 'completed' ? 'bg-[#70bf47]/15 text-[#4d932b]' :
                                                    'bg-[#1968b2]/10 text-[#1968b2]'"
                                                x-text="course.code"></span>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold"
                                                :class="tierBadgeClass(course.tier)" x-text="course.tier"></span>
                                        </div>
                                        <span class="text-[11px] font-semibold"
                                            :class="course.status === 'completed' ? 'text-[#4d932b]' : 'text-slate-400'"
                                            x-text="course.status === 'completed' ? 'Completed' : 'Active'"></span>
                                    </div>
                                    <h3 class="text-base font-bold text-[#182F5A] group-hover:text-[#1968b2] transition leading-snug"
                                        x-text="course.title"></h3>
                                </div>

                                <!-- Progress -->
                                <div>
                                    <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                                        <span class="text-slate-500"
                                            x-text="`${course.completedModules}/${course.totalModules} Modules`"></span>
                                        <span :class="course.progress === 100 ? 'text-[#4d932b]' : 'text-[#182F5A]'"
                                            x-text="course.progress + '%'"></span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-700"
                                            :class="course.progress === 100 ? 'bg-[#70bf47]' :
                                                'bg-gradient-to-r from-[#1968b2] to-[#2ab2e0]'"
                                            :style="`width: ${course.progress}%`"></div>
                                    </div>
                                </div>

                                <!-- Compact Course-wise Stats -->
                                <div class="grid grid-cols-3 gap-2 pt-1">
                                    <div class="rounded-xl bg-slate-50 p-2.5 text-center">
                                        <p class="text-[10px] font-semibold text-slate-500 uppercase">Quiz Avg</p>
                                        <p class="text-sm font-bold text-[#182F5A] mt-0.5" x-text="course.quizScore"></p>
                                    </div>
                                    <div class="rounded-xl bg-slate-50 p-2.5 text-center">
                                        <p class="text-[10px] font-semibold text-slate-500 uppercase">Tasks</p>
                                        <p class="text-sm font-bold mt-0.5"
                                            :class="course.pendingCount > 0 ? 'text-[#eb1d26]' : 'text-[#4d932b]'"
                                            x-text="course.pendingCount > 0 ? `${course.pendingCount} Left` : 'Done'"></p>
                                    </div>
                                    <div class="rounded-xl bg-slate-50 p-2.5 text-center">
                                        <p class="text-[10px] font-semibold text-slate-500 uppercase">Materials</p>
                                        <p class="text-sm font-bold text-[#182F5A] mt-0.5"
                                            x-text="course.resources.length"></p>
                                    </div>
                                </div>

                                <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                                        <iconify-icon icon="lucide:award"
                                            :class="course.certificateCount > 0 ? 'text-[#70bf47]' : 'text-slate-300'"
                                            class="text-base"></iconify-icon>
                                        <span
                                            x-text="course.certificateCount > 0 ? 'Certificate Ready' : 'Certificate Locked'"></span>
                                    </div>
                                    <span
                                        class="inline-flex items-center gap-1 text-xs font-bold text-[#1968b2] group-hover:translate-x-0.5 transition">
                                        Details
                                        <iconify-icon icon="lucide:arrow-right" class="text-sm"></iconify-icon>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </section>

            <!-- Right Column: Upcoming Events & Trainer Support -->
            <aside class="space-y-5">
                <div class="bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <iconify-icon icon="lucide:calendar" class="text-base text-[#1968b2]"></iconify-icon>
                            <h2 class="text-base font-bold text-[#182F5A]">Upcoming Events</h2>
                            <span class="px-1.5 py-0.5 text-[10px] font-bold bg-[#2ab2e0]/15 text-[#1968b2] rounded-md"
                                x-text="events.length"></span>
                        </div>
                        <a href="#" class="text-xs font-semibold text-[#1968b2] hover:underline">Calendar</a>
                    </div>

                    <div class="space-y-3">
                        <template x-for="event in events" :key="event.id">
                            <div
                                class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/80 ring-1 ring-slate-100 hover:bg-white hover:ring-slate-200 transition">
                                <div class="w-11 h-11 rounded-xl flex flex-col items-center justify-center shrink-0 leading-none"
                                    :class="event.urgent ? 'bg-[#eb1d26]/10 text-[#eb1d26]' : 'bg-[#1968b2]/10 text-[#1968b2]'">
                                    <span class="text-[9px] font-bold uppercase tracking-wide"
                                        x-text="event.month"></span>
                                    <span class="text-sm font-bold mt-0.5" x-text="event.day"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-[#182F5A] truncate" x-text="event.title"></p>
                                    <p class="text-xs text-slate-500 mt-0.5" x-text="event.course"></p>
                                    <div class="mt-1.5 flex items-center gap-2 text-[11px] font-medium text-slate-500">
                                        <span class="inline-flex items-center gap-1">
                                            <iconify-icon icon="lucide:clock" class="text-xs"></iconify-icon>
                                            <span x-text="event.time"></span>
                                        </span>
                                        <span
                                            class="px-1.5 py-0.5 rounded bg-white ring-1 ring-slate-200 text-[10px] font-semibold"
                                            x-text="event.type"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
           
            </aside>
        </div>

        <!-- 3. Checkout Courses Only (No tabs, no enrolled courses) -->
        <section id="checkout-courses" class="bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-[#e4ba70]/20 text-amber-800 flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:shopping-cart" class="text-xl"></iconify-icon>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#182F5A] tracking-tight">Checkout Courses</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Courses awaiting payment to unlock enrollment.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-[#182F5A] bg-slate-100 px-3 py-1.5 rounded-lg self-start sm:self-auto"
                    x-text="`${checkoutCourses.length} Pending • $${checkoutTotal.toFixed(2)}`"></span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                            <th class="py-3.5 px-5 sm:px-6">Course</th>
                            <th class="py-3.5 px-4">Order ID</th>
                            <th class="py-3.5 px-4">Date</th>
                            <th class="py-3.5 px-4">Amount</th>
                            <th class="py-3.5 px-5 sm:px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <template x-for="item in checkoutCourses" :key="item.id">
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-5 sm:px-6">
                                    <p class="font-semibold text-[#182F5A]" x-text="item.courseTitle"></p>
                                    <p class="text-xs text-slate-500" x-text="`${item.code} • ${item.tier}`"></p>
                                </td>
                                <td class="py-4 px-4 font-mono text-xs text-slate-600" x-text="item.id"></td>
                                <td class="py-4 px-4 text-xs text-slate-600 whitespace-nowrap" x-text="item.date"></td>
                                <td class="py-4 px-4 font-bold text-[#182F5A] whitespace-nowrap" x-text="item.amount">
                                </td>
                                <td class="py-4 px-5 sm:px-6 text-right whitespace-nowrap">
                                    <a :href="item.checkoutUrl"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#182F5A] hover:bg-[#1968b2] text-white text-xs font-semibold shadow-sm transition">
                                        Complete Checkout
                                        <iconify-icon icon="lucide:arrow-right" class="text-sm"></iconify-icon>
                                    </a>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
@endsection

@push('scripts')
    <script>
        function studentDashboard() {
            return {
                courseTab: 'active',
                selectedCourse: null,
                drawerTab: 'overview',
                courses: @js($enrollments->map(fn ($enrollment) => [
                    'id' => $enrollment->courseSlot?->course?->id,
                    'code' => $enrollment->courseSlot?->course?->code ?? 'Course',
                    'tier' => 'Enrolled',
                    'title' => $enrollment->courseSlot?->course?->name ?? 'Course',
                    'completedModules' => 0,
                    'totalModules' => $enrollment->courseSlot?->course?->modules?->count() ?? 0,
                    'progress' => 0,
                    'status' => 'in_progress',
                    'quizScore' => '—',
                    'pendingCount' => 0,
                    'certificateCount' => 0,
                    'resources' => [],
                ])->filter(fn ($course) => $course['id'] !== null)->unique('id')->values()),
                /* courses: [{
                        id: 1,
                        code: 'HLTAID011',
                        tier: 'Gold Tier',
                        title: 'Provide First Aid & CPR',
                        completedModules: 5,
                        totalModules: 8,
                        progress: 63,
                        status: 'in_progress',
                        url: '#',
                        quizScore: '92%',
                        quizMeta: 'Top 10% • Last 5 quizzes',
                        pendingCount: 2,
                        pendingMeta: 'Due Jan 2 • 1 Practical, 1 Quiz',
                        certificateCount: 0,
                        certificateUrl: '#',
                        tasks: [{
                                title: 'CPR Practical Workshop',
                                due: 'Due Jan 2, 2027',
                                done: false
                            },
                            {
                                title: 'Module 6 Theory Quiz',
                                due: 'Due Jan 5, 2027',
                                done: false
                            },
                            {
                                title: 'Emergency Response Quiz',
                                due: 'Completed Dec 20',
                                done: true
                            }
                        ],
                        resources: [{
                                name: 'Student Handbook.pdf',
                                size: 'PDF • 2.4 MB',
                                url: '#'
                            },
                            {
                                name: 'CPR Quick Reference.pdf',
                                size: 'PDF • 1.1 MB',
                                url: '#'
                            }
                        ]
                    },
                    {
                        id: 2,
                        code: 'HLTAID009',
                        tier: 'Silver Tier',
                        title: 'Provide Cardiopulmonary Resuscitation',
                        completedModules: 4,
                        totalModules: 4,
                        progress: 100,
                        status: 'completed',
                        url: '#',
                        quizScore: '96%',
                        quizMeta: 'Top 5% • All quizzes passed',
                        pendingCount: 0,
                        pendingMeta: 'All tasks completed',
                        certificateCount: 1,
                        certificateUrl: '#',
                        tasks: [{
                                title: 'Final CPR Assessment',
                                due: 'Completed Nov 29',
                                done: true
                            },
                            {
                                title: 'AED Usage Quiz',
                                due: 'Completed Nov 28',
                                done: true
                            }
                        ],
                        resources: [{
                                name: 'CPR Manual 2026.pdf',
                                size: 'PDF • 3.2 MB',
                                url: '#'
                            },
                            {
                                name: 'Assessment Checklist.pdf',
                                size: 'PDF • 840 KB',
                                url: '#'
                            }
                        ]
                    },
                    {
                        id: 3,
                        code: 'WHS-101',
                        tier: 'Premium',
                        title: 'Workplace Health & Safety Essentials',
                        completedModules: 2,
                        totalModules: 5,
                        progress: 40,
                        status: 'in_progress',
                        url: '#',
                        quizScore: '88%',
                        quizMeta: 'Good • Last 2 quizzes',
                        pendingCount: 1,
                        pendingMeta: 'Due Jan 10 • 1 Quiz',
                        certificateCount: 0,
                        certificateUrl: '#',
                        tasks: [{
                                title: 'Hazard Identification Quiz',
                                due: 'Due Jan 10, 2027',
                                done: false
                            },
                            {
                                title: 'Intro to WHS Legislation',
                                due: 'Completed Dec 15',
                                done: true
                            }
                        ],
                        resources: [{
                            name: 'WHS Policy Guide.pdf',
                            size: 'PDF • 1.8 MB',
                            url: '#'
                        }]
                    }
                ], */
                events: [{
                        id: 1,
                        month: 'Jan',
                        day: '02',
                        title: 'CPR Practical Workshop',
                        course: 'HLTAID011 • Live Session',
                        time: '10:00 AM',
                        type: 'Practical',
                        urgent: true
                    },
                    {
                        id: 2,
                        month: 'Jan',
                        day: '08',
                        title: 'Emergency Theory Q&A',
                        course: 'HLTAID011 • Zoom Webinar',
                        time: '2:00 PM',
                        type: 'Online',
                        urgent: false
                    }
                ],
                checkoutCourses: [{
                    id: '#ORD-9055',
                    code: 'HLTAID012',
                    tier: 'Premium',
                    courseTitle: 'First Aid in an Education & Care Setting',
                    date: 'Dec 29, 2026',
                    amount: '$179.00',
                    price: 179,
                    checkoutUrl: '#'
                }],
                get activeCourses() {
                    return this.courses.filter(c => c.status === 'in_progress');
                },
                get completedCourses() {
                    return this.courses.filter(c => c.status === 'completed');
                },
                get visibleCourses() {
                    return this.courseTab === 'completed' ? this.completedCourses : this.activeCourses;
                },
                get checkoutTotal() {
                    return this.checkoutCourses.reduce((sum, item) => sum + item.price, 0);
                },
                get averageQuizScore() {
                    const nums = this.courses.map(c => parseInt(c.quizScore) || 0);
                    return nums.length ? Math.round(nums.reduce((a, b) => a + b, 0) / nums.length) : 0;
                },
                get totalCertificates() {
                    return this.courses.reduce((sum, c) => sum + c.certificateCount, 0);
                },
               
                tierBadgeClass(tier) {
                    const map = {
                        'Gold Tier': 'bg-[#e4ba70]/25 text-amber-800',
                        'Silver Tier': 'bg-slate-100 text-slate-600',
                        'Premium': 'bg-[#2ab2e0]/15 text-[#155b9d]'
                    };
                    return map[tier] || 'bg-slate-100 text-slate-600';
                }
            }
        }
    </script>
@endpush

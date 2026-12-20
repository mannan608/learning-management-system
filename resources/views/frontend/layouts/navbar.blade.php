<header class="fixed top-0 left-0 w-full z-50 border-0  bg-white backdrop-blur-md shadow-sm dark:bg-neutral-900/95">

    <div class="bg-brand-100">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 flex items-center justify-between h-10 text-xs">
            <div class="flex items-center gap-2">
                <span class="text-brand-500 text-xs font-medium hidden sm:inline">Nationally Recognised Australian
                    Qualifications accredited by AQF</span>
                <span class="text-brand-500 text-xs font-bold inline sm:hidden">RTO : 8524</span>
            </div>
            <div class="flex items-center gap-4 text-brand-500 font-bold">
                <a href="#">How IT Work</a> |
                <a href="#">Contact With Expert</a>
                {{-- <span class=" items-center gap-1  font-semibold hidden sm:flex">
                        <iconify-icon icon="lucide:badge-check" class="text-base text-green-600"></iconify-icon>
                        Nationally Recognised</span> --}}
                {{-- @include('frontend.layouts.language-selector') --}}
            </div>
        </div>
    </div>

    <nav class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-18 md:h-20">
            <!-- Mobile Menu Button -->
            <button id="menuBtn" type="button" aria-label="Toggle navigation menu" aria-controls="mobileMenu"
                aria-expanded="false"
                class="flex h-10 w-10 border border-brand-500 items-center justify-center rounded-lg text-slate-700 transition hover:bg-slate-100 lg:hidden">

                <svg id="menuOpenIcon" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>

                <svg id="menuCloseIcon" class="hidden h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
            <!-- Logo -->
            <div class="w-11 sm:w-12 md:w-14 lg:w-16">
                <a href="/" class="flex items-center gap-2 font-semibold">
                    <img src="{{ asset('images/logo.png') }}" alt="" class="w-40 h-auto lg:w-auto">
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center gap-4 md:gap-6 lg:gap-8 text-[13px] font-bold uppercase">
                {{-- about --}}
                <a href="#"
                    class="relative transition-all duration-300
                            {{ request()->routeIs('about') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                            after:absolute after:left-0 after:-bottom-1.5
                            after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300">
                    About Us
                </a>

                {{-- Industry --}}
                <a href="#" id="dropdownHoverButton" data-dropdown-toggle="industryDropdownHover"
                    data-dropdown-trigger="hover"
                    class="flex items-center relative transition-all duration-300
                        {{ request()->routeIs('courses.*') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                        after:absolute after:left-0 after:-bottom-1.5
                        after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300"
                    type="button">
                    Qualifications
                    <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">

                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 9-7 7-7-7" />

                    </svg>
                </a>


                {{-- Industry Dropdown --}}
                <div id="industryDropdownHover"
                    class="z-10 hidden top-full left-0 w-full bg-white shadow-xl capitalize ">

                    <div
                        class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-5 md:py-6 text-[#1C2826] font-sans antialiased">


                        <div class="grid gap-x-6 lg:gap-x-8 grid-cols-1 md:grid-cols-2 border-t border-brand-300 pt-4">


                            <a href="#"
                                class="group/item relative flex items-start gap-3.5 p-3 rounded-xl border border-transparent bg-slate-50/50 hover:bg-brand-50/40 hover:border-brand-200/60 transition-all duration-200">

                                <!-- industry Icon -->
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white shadow-sm border border-slate-200/60 text-brand-600 group-hover/item:bg-brand-600 group-hover/item:text-white group-hover/item:border-brand-600 transition-colors duration-200">
                                    <iconify-icon icon="lucide:user" class="text-xl"></iconify-icon>
                                </div>

                                <!-- industry Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <h4
                                            class="text-sm font-bold text-slate-900 group-hover/item:text-brand-600 transition-colors duration-200 truncate">
                                            Category name
                                        </h4>
                                        <iconify-icon icon="lucide:arrow-up-right"
                                            class="text-slate-400 group-hover/item:text-brand-600 text-sm shrink-0 transition-transform duration-200 group-hover/item:translate-x-0.5 group-hover/item:-translate-y-0.5"></iconify-icon>
                                    </div>
                                </div>
                            </a>

                        </div>

                    </div>

                </div>


                <a href="#"
                    class="relative transition-all duration-300
                        {{ request()->routeIs('patners') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                        after:absolute after:left-0 after:-bottom-1.5
                        after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300">
                    Our Partners
                </a>

                {{-- contact --}}
                <a href="#"
                    class="relative  transition-all duration-300
                            {{ request()->routeIs('contact') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                            after:absolute after:left-0 after:-bottom-1.5
                            after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300">
                    Contact Us
                </a>


            </div>

            <div class="hidden lg:flex items-center gap-4 lg:gap-6">
                <!-- Right Side -->
                <a href="#"
                    class="hidden lg:flex text-sm uppercase bg-brand-600 text-white px-4 py-2 lg:px-6 lg:py-2.5 rounded-lg font-medium hover:bg-brand-600 transition">
                    Check Your Eligibility
                </a>
            </div>
        </div>

    </nav>

    <!-- Mobile Menu -->

    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white shadow-xl">

        <div class="max-h-[calc(100vh-7rem)] overflow-y-auto px-4 py-5 sm:px-6">

            <div class="flex flex-col gap-2 text-sm font-bold" x-data="{ industryOpen: false, qualificationOpen: false }">

                {{-- About Us --}}
                <a href="#"
                    class="flex items-center justify-between rounded-xl px-4 py-1.5 text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">
                    About Us
                    <iconify-icon icon="lucide:arrow-up-right" class="text-base text-slate-400"></iconify-icon>
                </a>

                {{-- Contact Us --}}
                <a href="#"
                    class="mb-3 flex items-center justify-between rounded-xl px-4 py-1.5 text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">

                    Contact Us

                    <iconify-icon icon="lucide:arrow-up-right" class="text-base text-slate-400"></iconify-icon>
                </a>



                {{-- Eligibility CTA --}}
                <div class="pt-3">
                    <a href="#"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3.5 text-xs font-bold uppercase tracking-wide text-white shadow-md shadow-brand-600/20 transition hover:bg-brand-700">

                        Check Your Eligibility

                        <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                    </a>
                </div>

            </div>
        </div>
    </div>

</header>
<script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    const openIcon = document.getElementById('menuOpenIcon');
    const closeIcon = document.getElementById('menuCloseIcon');

    menuBtn.addEventListener('click', () => {
        const isOpening = mobileMenu.classList.contains('hidden');

        mobileMenu.classList.toggle('hidden');

        openIcon.classList.toggle('hidden', isOpening);
        closeIcon.classList.toggle('hidden', !isOpening);

        menuBtn.setAttribute('aria-expanded', isOpening);
    });
</script>

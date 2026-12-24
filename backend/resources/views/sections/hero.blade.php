<section id="home" class="relative w-full min-h-[92vh] overflow-hidden crisp-hero-paprika flex items-center pt-24 pb-16 lg:pb-20">
    {{-- Playful Subtle Pattern Accents --}}
    <div class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-[#ffd966]/20 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/4 h-72 w-72 rounded-full bg-[#1b110d]/15 blur-3xl"></div>

    <div class="relative z-10 max-w-[1480px] mx-auto w-full px-6 sm:px-10 lg:px-14">
        {{-- Flipped Asymmetric Composition (Visual Left on Desktop, Bold Headline Right — Distinct from Template!) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            {{-- Left Playful Circular Platter Visual + Floating Stickers --}}
            <div class="lg:col-span-6 order-2 lg:order-1 flex justify-center">
                <div class="relative w-full max-w-[490px]">
                    {{-- Soft Golden Offset Backing Circle --}}
                    <div class="absolute -inset-3 rounded-[3rem] bg-[#ffd966] -rotate-3 shadow-xl"></div>

                    {{-- Main Hero Dish Frame --}}
                    <div class="relative rounded-[2.6rem] overflow-hidden border-[6px] border-[#fff6e6] shadow-2xl rotate-1 hover:rotate-0 transition-transform duration-500">
                        <img src="{{ asset('assets/img/hero-chicken.jpg') }}"
                             alt="Crispbar Golden Fried Chicken"
                             class="w-full aspect-square object-cover object-center">
                    </div>

                    {{-- Floating Playful Stickers (Signature Fried-Chicken Style!) --}}
                    <div class="absolute -top-4 -left-3 sm:-left-6 -rotate-6 rounded-2xl bg-[#1b110d] text-[#ffd966] px-4 py-2.5 shadow-xl border-2 border-[#fff6e6]">
                        <p class="font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider">24H Buttermilk</p>
                    </div>

                    <div class="absolute -bottom-4 -right-2 sm:-right-5 rotate-3 rounded-2xl bg-[#fff6e6] text-[#1b110d] px-4 py-3 shadow-xl border-2 border-[#1b110d]">
                        <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#d64527]">Start From</p>
                        <p class="font-display text-lg font-extrabold leading-none mt-0.5">Rp 24K</p>
                    </div>
                </div>
            </div>

            {{-- Right Bold Two-Tone Headline (Template Spirit, Shifted Palette & Side) --}}
            <div class="lg:col-span-6 order-1 lg:order-2">
                <span class="inline-flex items-center gap-x-2 rounded-full bg-[#1b110d]/20 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.18em] text-[#ffd966] mb-5">
                    <i class="ri-fire-fill"></i>
                    <span>Purwokerto, Banyumas &middot; Freshly Fried</span>
                </span>

                <h1 class="font-display text-5xl sm:text-6xl lg:text-[4.6rem] font-extrabold leading-[0.98] tracking-tight mb-5">
                    <span class="text-[#1b110d] block">Crispy &amp;</span>
                    <span class="text-[#fff6e6] block">Spiced <span class="text-[#ffd966]">Fried</span></span>
                    <span class="text-[#fff6e6] block">Chicken</span>
                </h1>

                <p class="text-sm sm:text-base text-white/90 font-medium leading-relaxed max-w-lg mb-8">
                    Nikmati ayam goreng krispi paling garing dengan 11 rempah paprika asap pilihan. Renyah di luar, juicy di dalam — sekali gigit bikin nagih terus!
                </p>

                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="#menu"
                       class="inline-flex items-center gap-x-2 rounded-full bg-[#1b110d] px-7 py-3.5 text-xs sm:text-sm font-extrabold uppercase tracking-wider text-[#fff6e6] hover:bg-[#ffd966] hover:text-[#1b110d] transition-colors shadow-lg">
                        <span>Order Fried Chicken</span>
                        <i class="ri-arrow-right-line"></i>
                    </a>
                    <a href="#combos"
                       class="inline-flex items-center gap-x-2 rounded-full border-2 border-[#fff6e6]/80 px-6 py-3 text-xs sm:text-sm font-extrabold uppercase tracking-wider text-white hover:bg-[#fff6e6] hover:text-[#1b110d] transition-colors">
                        <span>See Combos</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

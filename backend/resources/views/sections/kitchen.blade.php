<section id="kitchen" class="scroll-mt-20 py-20 lg:py-24 crisp-section-mustard text-[#1b110d]">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            {{-- Left Editorial Story ("You'll Want To Try More Than One Bite" vibe!) --}}
            <div class="lg:col-span-6 reveal-item">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#9b2c15] mb-3">You&rsquo;ll Want To Try</p>
                <h2 class="font-display text-4xl sm:text-5xl font-extrabold leading-[1.04] tracking-tight text-[#1b110d] mb-5">
                    More Than<br>One Bite
                </h2>
                <p class="text-sm sm:text-base text-[#1b110d]/80 font-medium leading-relaxed max-w-lg mb-7">
                    Resep racikan dapur kami di Purwokerto dimulai dari ayam segar harian yang direndam buttermilk selama 24 jam, lalu dibalut tepung renyah berbumbu paprika asap dan digoreng saat dipesan.
                </p>

                <div class="grid grid-cols-3 gap-3 max-w-md mb-8">
                    @foreach ($spiceLevels as $sp)
                        <div class="rounded-2xl bg-[#fff6e6]/90 border-2 border-[#1b110d]/10 p-3.5">
                            <span class="text-[10px] font-extrabold text-[#d64527]">LVL {{ $sp['level'] }}</span>
                            <p class="font-display text-xs font-extrabold text-[#1b110d] mt-0.5">{{ $sp['name'] }}</p>
                        </div>
                    @endforeach
                </div>

                <a href="#menu"
                   class="inline-flex items-center gap-x-2 rounded-full bg-[#1b110d] px-7 py-3.5 text-xs sm:text-sm font-extrabold uppercase tracking-wider text-[#fff6e6] hover:bg-[#d64527] transition-colors shadow-md">
                    <span>Explore Our Menu</span>
                    <i class="ri-arrow-down-line"></i>
                </a>
            </div>

            {{-- Right Stacked Playful Photo Cards + Floating Badges --}}
            <div class="lg:col-span-6 reveal-item">
                <div class="relative grid grid-cols-2 gap-4 sm:gap-6 items-center">
                    <div class="relative -rotate-2 rounded-3xl overflow-hidden border-4 border-[#fff6e6] shadow-xl">
                        <img src="{{ asset('assets/img/wings.jpg') }}" alt="Crispy Glazed Wings" loading="lazy" class="w-full aspect-[4/5] object-cover">
                        <span class="absolute top-3 left-3 rounded-xl bg-[#fff6e6] px-3 py-1 text-[11px] font-extrabold text-[#1b110d] shadow">
                            Crispy &amp; Juicy
                        </span>
                    </div>

                    <div class="relative rotate-2 mt-8 rounded-3xl overflow-hidden border-4 border-[#fff6e6] shadow-xl">
                        <img src="{{ asset('assets/img/kitchen.jpg') }}" alt="Crispbar Kitchen" loading="lazy" class="w-full aspect-[4/5] object-cover">
                        <span class="absolute bottom-3 right-3 rounded-xl bg-[#1b110d] px-3 py-1.5 text-[11px] font-extrabold text-[#ffd966] shadow">
                            Banyumas Craft
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="combos" class="scroll-mt-20 relative py-24 lg:py-28 overflow-hidden crisp-hero-paprika text-white">
    {{-- Signature Giant Stacked Watermark Text (Inspired by Template's COMBO/COMBO/COMBO!) --}}
    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center overflow-hidden select-none leading-[0.86]">
        <span class="font-display text-[5.5rem] sm:text-[9.5rem] lg:text-[13rem] font-extrabold uppercase tracking-widest text-white/15">CRUNCH</span>
        <span class="font-display text-[5.5rem] sm:text-[9.5rem] lg:text-[13rem] font-extrabold uppercase tracking-widest text-[#ffd966]/20">CRUNCH</span>
        <span class="font-display text-[5.5rem] sm:text-[9.5rem] lg:text-[13rem] font-extrabold uppercase tracking-widest text-white/15">CRUNCH</span>
    </div>

    <div class="relative z-10 max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="text-center mb-12 reveal-item">
            <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[#ffd966] mb-2">Best Value Feast</p>
            <h2 class="font-display text-4xl sm:text-5xl font-extrabold text-[#1b110d]">
                Supreme <span class="text-[#fff6e6]">Combos</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach ($combos as $idx => $combo)
                <article class="reveal-item rounded-[2.2rem] bg-[#fff6e6] text-[#1b110d] border-4 border-[#1b110d] p-6 sm:p-7 shadow-2xl grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                    <div class="sm:col-span-5 relative">
                        <div class="rounded-3xl overflow-hidden border-4 border-[#f2a922] aspect-square shadow-lg">
                            <img src="{{ asset($combo['image']) }}" alt="{{ $combo['name'] }}" loading="lazy" class="w-full h-full object-cover">
                        </div>
                        <span class="absolute -bottom-3 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-2xl bg-[#1b110d] px-4 py-1.5 font-display text-base font-extrabold text-[#ffd966] shadow-lg">
                            Rp {{ number_format($combo['price'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="sm:col-span-7 pt-2 sm:pt-0">
                        <span class="inline-block rounded-full bg-[#d64527]/15 text-[#d64527] px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider mb-2.5">
                            Combo 0{{ $idx + 1 }} &middot; {{ $combo['tag'] }}
                        </span>
                        <h3 class="font-display text-2xl font-extrabold text-[#1b110d] mb-2">{{ $combo['name'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#1b110d]/70 leading-relaxed mb-5">{{ $combo['description'] }}</p>

                        <button type="button" data-add-bag="{{ $combo['id'] }}"
                                class="inline-flex items-center gap-x-2 rounded-full bg-[#1b110d] px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-[#fff6e6] hover:bg-[#d64527] transition-colors cursor-pointer">
                            <i class="ri-shopping-bag-3-line"></i>
                            <span>Order This Combo</span>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

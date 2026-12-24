<section id="menu" class="scroll-mt-20 py-24 lg:py-28 crisp-surface-cream text-[#1b110d]">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        {{-- Template-Inspired Centered Title + Category Filter --}}
        <div class="flex flex-col items-center text-center mb-12 reveal-item">
            <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#d64527] mb-2">Fresh From The Fryer</p>
            <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-[#1b110d] tracking-tight mb-6">
                The Crispiest &amp; <span class="text-[#d64527]">Most Bitten</span>
            </h2>

            <div class="flex flex-wrap justify-center gap-2">
                @foreach (['All', 'Signature', 'Wings', 'Burgers', 'Sides', 'Combos'] as $cat)
                    <button type="button"
                            data-menu-filter="{{ $cat }}"
                            class="menu-filter-btn rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-wider transition-colors cursor-pointer {{ $loop->first ? 'bg-[#1b110d] text-[#fff6e6]' : 'bg-[#f2a922]/25 text-[#1b110d] hover:bg-[#d64527] hover:text-white' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Playful Ribbon-Accent Menu Cards (Template Soul, Elevated!) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($menuItems as $item)
                <article data-menu-card
                         data-category="{{ $item['category'] }}"
                         class="reveal-item group relative rounded-[2rem] bg-white border-2 border-[#1b110d]/8 p-5 hover:border-[#d64527] hover:shadow-xl transition-all duration-300 flex flex-col">
                    {{-- Colored Ribbon Backing behind Dish Photo --}}
                    <div class="relative mb-5">
                        <div class="absolute inset-x-4 -bottom-2 top-5 rounded-3xl {{ $loop->even ? 'bg-[#f2a922]' : 'bg-[#d64527]' }} opacity-90 transition-transform duration-300 group-hover:scale-[1.03]"></div>
                        <div class="relative rounded-3xl overflow-hidden border-4 border-[#fff6e6] shadow-md aspect-[16/11]">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <span class="absolute top-3 left-3 rounded-full bg-[#1b110d] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#ffd966]">
                                {{ $item['tag'] }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col flex-1 pt-2">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#d64527] mb-1">{{ $item['spice'] }}</p>
                        <h3 class="font-display text-xl font-extrabold text-[#1b110d] mb-2">{{ $item['name'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#1b110d]/65 leading-relaxed mb-5 flex-1">{{ $item['description'] }}</p>

                        <div class="flex items-center justify-between pt-4 border-t border-[#1b110d]/10">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#1b110d]/45">{{ $item['category'] }}</p>
                                <span class="font-display text-xl font-extrabold text-[#1b110d]">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            </div>

                            <button type="button"
                                    data-add-bag="{{ $item['id'] }}"
                                    aria-label="Add {{ $item['name'] }} to box"
                                    class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#1b110d] text-[#ffd966] hover:bg-[#d64527] hover:text-white transition-colors shadow-md cursor-pointer">
                                <i class="ri-shopping-bag-3-line text-lg"></i>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<header id="header" class="fixed top-0 left-0 w-full z-50 bg-transparent transition-all duration-300">
    <nav class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14 h-16 lg:h-20 flex items-center justify-between">
        {{-- Original Brand Mark: CRISPBAR (5-click secret admin trigger) --}}
        <a href="#home" data-admin-trigger class="header-brand inline-flex items-center gap-x-2.5 text-white font-display font-extrabold text-lg tracking-[0.12em] uppercase hover:opacity-85 transition-opacity">
            <svg class="h-7 w-7" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                <rect width="28" height="28" rx="8" fill="#1b110d"/>
                <path d="M14.5 5C14.5 5 20.5 9.8 20.5 16C20.5 19.8 17.6 22.8 14 22.8C10.4 22.8 7.5 19.8 7.5 16C7.5 13 9.5 10.4 11 9C11 11 12.2 12 13 12C12.2 9.5 13 6.8 14.5 5Z" fill="#d64527"/>
                <path d="M14 13.5C15.5 15 16.5 16.8 16.5 18.6C16.5 20 15.4 21.2 14 21.2C12.6 21.2 11.5 20 11.5 18.6C11.5 16.8 12.5 15 14 13.5Z" fill="#ffd966"/>
            </svg>
            <span>CRISPBAR</span>
        </a>

        {{-- Desktop Navigation --}}
        <ul class="hidden lg:flex items-center gap-x-9">
            @foreach ($navLinks as $link)
                <li>
                    <a href="{{ $link['href'] }}"
                       data-nav-section="{{ $link['section'] }}"
                       class="nav-link relative py-1 text-white/90 font-bold text-xs uppercase tracking-[0.14em] hover:text-[#ffd966] transition-colors">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Right Actions --}}
        <div class="flex items-center gap-x-3">
            <button type="button"
                    id="bag-toggle"
                    aria-label="Open food order box"
                    class="relative inline-flex items-center gap-x-2 rounded-full bg-[#1b110d] px-4 py-2 text-xs font-extrabold text-[#fff6e6] hover:bg-[#321f18] transition-colors cursor-pointer shadow-md">
                <i class="ri-shopping-bag-3-line text-base"></i>
                <span class="hidden sm:inline">Box</span>
                <span id="bag-count" class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#ffd966] text-[#1b110d] px-1 text-[11px] font-extrabold">0</span>
            </button>

            <button type="button"
                    id="nav-toggle"
                    aria-label="Open navigation sidebar"
                    aria-expanded="false"
                    aria-controls="nav-sidebar"
                    class="header-menu-btn lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#1b110d]/20 text-white hover:bg-[#1b110d] transition-colors cursor-pointer">
                <i class="ri-menu-3-line text-xl"></i>
            </button>
        </div>
    </nav>
</header>

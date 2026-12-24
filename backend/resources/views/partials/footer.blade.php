<footer class="bg-[#d64527] text-white pb-20 lg:pb-0 border-t border-[#1b110d]/10">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14 py-14">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/20">
            <div class="md:col-span-4">
                <a href="#home" class="inline-flex items-center gap-x-2.5 text-white font-display font-extrabold text-xl tracking-[0.12em] uppercase mb-3">
                    <svg class="h-6 w-6" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <rect width="28" height="28" rx="8" fill="#1b110d"/>
                        <path d="M14.5 5C14.5 5 20.5 9.8 20.5 16C20.5 19.8 17.6 22.8 14 22.8C10.4 22.8 7.5 19.8 7.5 16C7.5 13 9.5 10.4 11 9C11 11 12.2 12 13 12C12.2 9.5 13 6.8 14.5 5Z" fill="#d64527"/>
                        <path d="M14 13.5C15.5 15 16.5 16.8 16.5 18.6C16.5 20 15.4 21.2 14 21.2C12.6 21.2 11.5 20 11.5 18.6C11.5 16.8 12.5 15 14 13.5Z" fill="#ffd966"/>
                    </svg>
                    <span>CRISPBAR</span>
                </a>
                <p class="text-sm text-white/85 max-w-xs leading-relaxed">
                    Buttermilk-brined crispy chicken &amp; smoked paprika spice house. Freshly fried daily in Purwokerto, Banyumas.
                </p>
            </div>

            <div class="md:col-span-3">
                <h4 class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#ffd966] mb-3.5">Social</h4>
                <div class="flex items-center gap-x-3">
                    @foreach ($socialLinks as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}"
                           class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#1b110d] text-[#fff6e6] hover:bg-[#ffd966] hover:text-[#1b110d] transition-colors">
                            <i class="{{ $social['icon'] }} text-lg"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="md:col-span-5">
                <h4 class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#ffd966] mb-3.5">Outlet Purwokerto</h4>
                <p class="text-sm text-white/90 font-medium">Jl. Gerilya Barat No. 19, Purwokerto, Banyumas, Jawa Tengah</p>
                <p class="text-xs text-white/75 mt-1">Buka Setiap Hari · 10:00 – 22:30 WIB · 100% Halal &amp; Fresh</p>
            </div>
        </div>

        <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/75">
            <p>&copy; {{ date('Y') }} CRISPBAR Kitchen. All rights reserved.</p>
            <span data-admin-trigger class="text-[11px] font-semibold tracking-[0.28em] text-white/45 hover:text-white transition-colors select-none cursor-default">nbL</span>
        </div>
    </div>
</footer>

{{-- Shared Backdrop --}}
<div id="sidebar-backdrop"
     class="fixed inset-0 z-50 bg-black/60 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-300">
</div>

{{-- Mobile Navigation Sidebar --}}
<aside id="nav-sidebar"
       aria-label="Mobile Navigation"
       class="fixed top-0 right-0 z-50 h-dvh w-[84%] max-w-[320px] bg-[#181310] text-[#faf4ea] border-l border-[#c9402a]/25 shadow-2xl translate-x-full transition-transform duration-300 ease-out flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
        <span class="font-display font-extrabold text-base tracking-[0.14em] uppercase">CRISPBAR</span>
        <button type="button" data-close-sidebar aria-label="Close menu" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 hover:bg-[#c9402a] hover:border-[#c9402a] transition-colors cursor-pointer">
            <i class="ri-close-large-line"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-6 py-6">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#e8a838] mb-4">Navigation</p>
        <ul class="space-y-1.5">
            @foreach ($navLinks as $link)
                <li>
                    <a href="{{ $link['href'] }}" class="sidebar-nav-link flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold text-[#faf4ea]/85 hover:bg-white/5 hover:text-white transition-colors">
                        <span>{{ $link['label'] }}</span>
                        <i class="ri-arrow-right-s-line opacity-60"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="px-6 py-5 border-t border-white/10 text-xs text-[#faf4ea]/45 flex items-center justify-between">
        <span>Purwokerto, Banyumas</span>
        <span class="tracking-[0.25em]">nbL</span>
    </div>
</aside>

{{-- Food Order Box Sidebar --}}
<aside id="bag-sidebar"
       aria-label="Food Order Box"
       class="fixed top-0 right-0 z-50 h-dvh w-full max-w-[410px] bg-[#faf4ea] text-[#181310] border-l border-[#181310]/10 shadow-2xl translate-x-full transition-transform duration-300 ease-out flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-[#181310]/10">
        <div>
            <h3 class="font-display text-base font-extrabold">Your Crunch Box</h3>
            <p class="text-xs text-[#181310]/55">Freshly fried upon confirmation</p>
        </div>
        <button type="button" data-close-sidebar aria-label="Close bag" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#181310]/15 hover:bg-[#181310] hover:text-[#faf4ea] transition-colors cursor-pointer">
            <i class="ri-close-large-line"></i>
        </button>
    </div>

    <div id="bag-items" class="flex-1 overflow-y-auto px-6 py-5 space-y-3.5">
        <p class="text-sm text-[#181310]/55">Belum ada menu di box Anda.</p>
    </div>

    <div class="border-t border-[#181310]/10 bg-[#efe5d5] px-6 py-5 space-y-3">
        <div class="flex items-center justify-between text-sm">
            <span class="font-medium text-[#181310]/70">Total</span>
            <span id="bag-total" class="font-display text-lg font-extrabold text-[#181310]">Rp 0</span>
        </div>

        <form id="bag-order-form" class="space-y-2.5">
            <input type="text" id="ord-name" required placeholder="Nama lengkap"
                   class="w-full rounded-xl border border-[#181310]/15 bg-white px-3.5 py-2.5 text-sm text-[#181310] placeholder:text-[#181310]/40 focus:border-[#c9402a] focus:outline-none">
            <input type="email" id="ord-email" required placeholder="Email konfirmasi"
                   class="w-full rounded-xl border border-[#181310]/15 bg-white px-3.5 py-2.5 text-sm text-[#181310] placeholder:text-[#181310]/40 focus:border-[#c9402a] focus:outline-none">
            <div class="grid grid-cols-2 gap-2.5">
                <input type="text" id="ord-phone" placeholder="WhatsApp"
                       class="w-full rounded-xl border border-[#181310]/15 bg-white px-3.5 py-2.5 text-sm text-[#181310] placeholder:text-[#181310]/40 focus:border-[#c9402a] focus:outline-none">
                <select id="ord-mode" class="w-full rounded-xl border border-[#181310]/15 bg-white px-3 py-2.5 text-sm text-[#181310] focus:border-[#c9402a] focus:outline-none">
                    <option value="Delivery">Delivery Purwokerto</option>
                    <option value="Pickup">Pickup Outlet</option>
                </select>
            </div>
            <input type="text" id="ord-address" placeholder="Alamat antar (Banyumas / Purwokerto)"
                   class="w-full rounded-xl border border-[#181310]/15 bg-white px-3.5 py-2.5 text-sm text-[#181310] placeholder:text-[#181310]/40 focus:border-[#c9402a] focus:outline-none">
            <div id="ord-feedback" class="hidden rounded-xl px-3.5 py-2.5 text-xs"></div>
            <button type="submit" id="ord-submit"
                    class="w-full rounded-full bg-[#c9402a] py-3 text-sm font-extrabold text-white hover:bg-[#181310] transition-colors cursor-pointer">
                Pesan Sekarang
            </button>
        </form>
    </div>
</aside>

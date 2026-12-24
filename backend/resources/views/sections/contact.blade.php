<section id="contact" class="scroll-mt-20 py-24 lg:py-28 crisp-surface-cream text-[#1b110d]">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            {{-- Left Playful Bold Typographic Block ("Flavor That Stays In The Mouth" vibe!) --}}
            <div class="lg:col-span-5 reveal-item">
                <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#d64527] mb-3">Outlet &amp; Catering</p>
                <h2 class="font-display text-4xl sm:text-5xl font-extrabold leading-[1.02] tracking-tight text-[#1b110d] mb-5">
                    <span class="text-[#d64527]">CRUNCH</span> THAT<br>STAYS IN<br>THE MOUTH
                </h2>
                <p class="text-sm sm:text-base text-[#1b110d]/70 leading-relaxed mb-8">
                    Pesan paket catering box untuk acara kampus, rapat kantor, atau pesta keluarga di area Purwokerto &amp; Banyumas — hangat dan tetap garing sampai tujuan.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-white border-2 border-[#1b110d]/10 p-4">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#d64527] mb-1">Location</p>
                        <p class="text-xs font-semibold text-[#1b110d]">Jl. Gerilya Barat No. 19, Purwokerto, Banyumas, Jawa Tengah</p>
                    </div>
                    <div class="rounded-2xl bg-white border-2 border-[#1b110d]/10 p-4">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#d64527] mb-1">Hours</p>
                        <p class="text-xs font-semibold text-[#1b110d]">Setiap Hari<br>10:00 – 22:30 WIB</p>
                    </div>
                </div>
            </div>

            {{-- Right Catering Form --}}
            <div class="lg:col-span-7 reveal-item">
                <form id="catering-form"
                      action="{{ route('orders.store') }}"
                      method="POST"
                      class="rounded-[2rem] border-4 border-[#1b110d] bg-white p-6 sm:p-8 shadow-[8px_8px_0_#f2a922] space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="cat-name" class="block text-xs font-extrabold uppercase tracking-wider text-[#1b110d]/70 mb-2">Nama Lengkap</label>
                            <input id="cat-name" name="customer_name" type="text" required placeholder="Nama Anda"
                                   class="w-full rounded-xl border-2 border-[#1b110d]/15 bg-[#fff6e6]/50 px-4 py-3 text-sm focus:border-[#d64527] focus:outline-none">
                        </div>
                        <div>
                            <label for="cat-email" class="block text-xs font-extrabold uppercase tracking-wider text-[#1b110d]/70 mb-2">Email</label>
                            <input id="cat-email" name="customer_email" type="email" required placeholder="you@example.com"
                                   class="w-full rounded-xl border-2 border-[#1b110d]/15 bg-[#fff6e6]/50 px-4 py-3 text-sm focus:border-[#d64527] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="cat-phone" class="block text-xs font-extrabold uppercase tracking-wider text-[#1b110d]/70 mb-2">WhatsApp</label>
                            <input id="cat-phone" name="phone" type="text" placeholder="0812..."
                                   class="w-full rounded-xl border-2 border-[#1b110d]/15 bg-[#fff6e6]/50 px-4 py-3 text-sm focus:border-[#d64527] focus:outline-none">
                        </div>
                        <div>
                            <label for="cat-address" class="block text-xs font-extrabold uppercase tracking-wider text-[#1b110d]/70 mb-2">Lokasi Acara</label>
                            <input id="cat-address" name="address" type="text" placeholder="Purwokerto / Banyumas"
                                   class="w-full rounded-xl border-2 border-[#1b110d]/15 bg-[#fff6e6]/50 px-4 py-3 text-sm focus:border-[#d64527] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="cat-notes" class="block text-xs font-extrabold uppercase tracking-wider text-[#1b110d]/70 mb-2">Detail Pesanan Catering</label>
                        <textarea id="cat-notes" name="notes" rows="3" required placeholder="Jumlah box, pilihan level pedas, tanggal acara..."
                                  class="w-full rounded-xl border-2 border-[#1b110d]/15 bg-[#fff6e6]/50 px-4 py-3 text-sm focus:border-[#d64527] focus:outline-none resize-none"></textarea>
                    </div>

                    <div id="cat-feedback" class="hidden rounded-xl px-4 py-3 text-xs"></div>

                    <button type="submit" id="cat-submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-x-2 rounded-full bg-[#d64527] px-8 py-3.5 text-sm font-extrabold uppercase tracking-wider text-white hover:bg-[#1b110d] transition-colors cursor-pointer">
                        <span>Kirim Permintaan Catering</span>
                        <i class="ri-arrow-right-line"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

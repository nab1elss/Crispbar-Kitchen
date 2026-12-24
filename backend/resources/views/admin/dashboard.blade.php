<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — CRISPBAR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">
    @vite(['src/css/app.css'])
</head>
<body class="min-h-screen skillet-surface-dark text-[#faf4ea] font-sans antialiased">
    <header class="sticky top-0 z-40 bg-[#181310]/90 backdrop-blur-md border-b border-[#c9402a]/25">
        <div class="max-w-[1480px] mx-auto px-6 sm:px-10 h-16 flex items-center justify-between">
            <div class="flex items-center gap-x-3">
                <svg class="h-6 w-6" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <path d="M14.5 3C14.5 3 22 9 22 16.5C22 21 18.4 24.5 14 24.5C9.6 24.5 6 21 6 16.5C6 12.8 8.5 9.6 10.2 7.8C10.2 10.2 11.8 11.5 12.8 11.5C11.8 8.4 12.8 5.2 14.5 3Z" fill="#c9402a"/>
                    <path d="M14 13C15.8 15 17 17 17 19.2C17 21 15.6 22.5 14 22.5C12.4 22.5 11 21 11 19.2C11 17 12.2 15 14 13Z" fill="#e8a838"/>
                </svg>
                <span class="font-display font-extrabold text-sm sm:text-base tracking-[0.14em] uppercase">CRISPBAR</span>
                <span class="rounded-full bg-[#e8a838]/20 text-[#e8a838] px-2.5 py-0.5 text-[11px] font-bold">Admin</span>
            </div>

            <div class="flex items-center gap-x-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-x-1.5 rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-semibold hover:bg-white hover:text-[#181310] transition-colors">
                    <i class="ri-external-link-line"></i>
                    <span class="hidden sm:inline">Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-x-1.5 rounded-full bg-[#c9402a] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-rose-600 transition-colors cursor-pointer">
                        <i class="ri-logout-box-r-line"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-[1480px] mx-auto px-6 sm:px-10 py-10 space-y-10">
        @if (session('status'))
            <div class="rounded-2xl bg-emerald-500/15 border border-emerald-400/35 px-5 py-3.5 text-sm text-emerald-200 font-medium">
                {{ session('status') }}
            </div>
        @endif

        <section class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl bg-[#221b17]/90 border border-[#c9402a]/20 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#faf4ea]/50">Total Masuk</p>
                <p class="font-display text-3xl font-extrabold mt-2">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-2xl bg-[#221b17]/90 border border-[#c9402a]/20 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#faf4ea]/50">Baru</p>
                <p class="font-display text-3xl font-extrabold mt-2 text-[#e8a838]">{{ $stats['new_count'] }}</p>
            </div>
            <div class="rounded-2xl bg-[#221b17]/90 border border-[#c9402a]/20 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#faf4ea]/50">Pesanan Menu</p>
                <p class="font-display text-3xl font-extrabold mt-2">{{ $stats['food_orders'] }}</p>
            </div>
            <div class="rounded-2xl bg-[#221b17]/90 border border-[#c9402a]/20 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#faf4ea]/50">Catering</p>
                <p class="font-display text-3xl font-extrabold mt-2">{{ $stats['catering'] }}</p>
            </div>
        </section>

        <section class="rounded-3xl bg-[#221b17]/90 border border-[#c9402a]/20 overflow-hidden">
            <div class="px-6 py-5 border-b border-white/10">
                <h2 class="font-display text-lg font-extrabold">Pesanan Dapur &amp; Catering</h2>
                <p class="text-xs text-[#faf4ea]/50">Semua pesanan dari Crunch Box dan form Catering CRISPBAR</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white/[0.03] text-[11px] uppercase tracking-wider text-[#faf4ea]/55">
                        <tr>
                            <th class="px-6 py-3.5">Kode</th>
                            <th class="px-6 py-3.5">Pelanggan</th>
                            <th class="px-6 py-3.5">Tipe</th>
                            <th class="px-6 py-3.5">Detail</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($orders as $o)
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-6 py-4 font-bold whitespace-nowrap">
                                    {{ $o->order_code }}
                                    <div class="text-[11px] font-normal text-[#faf4ea]/45">{{ $o->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $o->customer_name }}</p>
                                    <p class="text-xs text-[#faf4ea]/55">{{ $o->customer_email }}</p>
                                    @if ($o->phone)
                                        <p class="text-xs text-[#faf4ea]/45">{{ $o->phone }}</p>
                                    @endif
                                    @if ($o->address)
                                        <p class="text-xs text-[#faf4ea]/45 mt-0.5">{{ $o->address }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase {{ $o->type === 'order' ? 'bg-[#e8a838]/20 text-[#e8a838]' : 'bg-[#c9402a]/25 text-[#ff8e7a]' }}">
                                        {{ $o->type === 'order' ? 'Order · ' . ($o->delivery_mode ?? 'Delivery') : 'Catering' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs max-w-md space-y-1">
                                    @if ($o->notes)
                                        <p class="text-[#faf4ea]/80">{{ $o->notes }}</p>
                                    @endif
                                    @if (! empty($o->items_json))
                                        @foreach ($o->items_json as $it)
                                            <div class="text-[#faf4ea]/75">&bull; {{ $it['name'] ?? '-' }} &times; {{ $it['qty'] ?? 1 }}</div>
                                        @endforeach
                                        <p class="font-bold text-[#e8a838] pt-1">Total: Rp {{ number_format($o->total_amount, 0, ',', '.') }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.orders.update', $o) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-white/20 bg-[#2d231d] px-2.5 py-1.5 text-xs font-semibold text-white">
                                            @foreach (['new' => 'New', 'cooking' => 'Cooking', 'delivering' => 'Delivering', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label)
                                                <option value="{{ $val }}" @selected($o->status === $val)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.orders.destroy', $o) }}" onsubmit="return confirm('Hapus pesanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-rose-400 hover:bg-rose-500/15 cursor-pointer" title="Hapus">
                                            <i class="ri-delete-bin-6-line"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-[#faf4ea]/45">Belum ada pesanan dapur atau permintaan catering.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="pt-4 pb-8 flex items-center justify-between text-xs text-[#faf4ea]/40">
            <span>CRISPBAR Admin &middot; Purwokerto, Banyumas, Jawa Tengah</span>
            <span class="tracking-[0.28em]">nbL</span>
        </footer>
    </main>
</body>
</html>

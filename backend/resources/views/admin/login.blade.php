<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — CRISPBAR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['src/css/app.css'])
</head>
<body class="min-h-screen skillet-surface-dark text-[#faf4ea] font-sans antialiased flex flex-col justify-between p-6">
    <div class="max-w-md w-full mx-auto my-auto">
        <div class="rounded-3xl bg-[#221b17]/95 border border-[#c9402a]/30 shadow-2xl p-8">
            <div class="flex items-center gap-x-2.5 mb-6">
                <svg class="h-6 w-6" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <path d="M14.5 3C14.5 3 22 9 22 16.5C22 21 18.4 24.5 14 24.5C9.6 24.5 6 21 6 16.5C6 12.8 8.5 9.6 10.2 7.8C10.2 10.2 11.8 11.5 12.8 11.5C11.8 8.4 12.8 5.2 14.5 3Z" fill="#c9402a"/>
                    <path d="M14 13C15.8 15 17 17 17 19.2C17 21 15.6 22.5 14 22.5C12.4 22.5 11 21 11 19.2C11 17 12.2 15 14 13Z" fill="#e8a838"/>
                </svg>
                <span class="font-display font-extrabold text-base tracking-[0.14em] uppercase">CRISPBAR Admin</span>
            </div>

            <h1 class="font-display text-2xl font-extrabold text-white mb-1">Masuk Dashboard</h1>
            <p class="text-xs text-[#faf4ea]/55 mb-6">Kelola pesanan crispy box &amp; permintaan catering.</p>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-500/15 border border-rose-400/35 px-4 py-3 text-xs text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#faf4ea]/70 mb-1.5">Email Admin</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', 'admin@crispbar.id') }}"
                           class="w-full rounded-xl border border-white/15 bg-white/[0.05] px-4 py-3 text-sm text-white focus:border-[#e8a838] focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#faf4ea]/70 mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••"
                           class="w-full rounded-xl border border-white/15 bg-white/[0.05] px-4 py-3 text-sm text-white focus:border-[#e8a838] focus:outline-none">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-[#faf4ea]/65 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-white/30 bg-transparent">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="w-full rounded-full bg-[#c9402a] py-3 text-sm font-extrabold text-white hover:bg-[#e8a838] hover:text-[#181310] transition-colors cursor-pointer">
                    Masuk ke Admin
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-[#faf4ea]/50">
                <a href="{{ route('home') }}" class="hover:text-white">&larr; Kembali ke Website</a>
                <span class="tracking-[0.25em] opacity-60">nbL</span>
            </div>
        </div>
    </div>
</body>
</html>

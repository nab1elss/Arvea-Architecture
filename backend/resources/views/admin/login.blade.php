<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — ARVÉA Studio</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['src/css/app.css'])
</head>
<body class="min-h-screen arch-surface-wood text-white font-sans antialiased flex flex-col justify-between p-6">
    <div class="max-w-md w-full mx-auto my-auto">
        <div class="rounded-3xl bg-[#15110e]/95 border border-[#d6b48c]/20 shadow-2xl p-8">
            <div class="flex items-center gap-x-2.5 mb-6">
                <svg class="h-6 w-6 text-[#d6b48c]" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <path d="M4 23L14 4L24 23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.5 18H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span class="font-display font-bold text-base tracking-[0.2em] uppercase">ARVÉA Admin</span>
            </div>

            <h1 class="text-2xl font-bold text-white mb-1">Masuk Dashboard</h1>
            <p class="text-xs text-white/55 mb-6">Kelola konsultasi proyek &amp; reservasi edisi studio.</p>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-500/15 border border-rose-400/35 px-4 py-3 text-xs text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-white/70 mb-1.5">Email Admin</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', 'admin@arvea-atelier.com') }}"
                           class="w-full rounded-xl border border-[#d6b48c]/20 bg-white/[0.04] px-4 py-3 text-sm text-white focus:border-[#d6b48c] focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-white/70 mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••"
                           class="w-full rounded-xl border border-[#d6b48c]/20 bg-white/[0.04] px-4 py-3 text-sm text-white focus:border-[#d6b48c] focus:outline-none">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-white/65 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-white/30 bg-transparent">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="w-full rounded-full bg-[#d6b48c] py-3 text-sm font-bold text-[#110e0b] hover:bg-[#e5c7a3] transition-colors cursor-pointer">
                    Masuk ke Admin
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-white/50">
                <a href="{{ route('home') }}" class="hover:text-white">&larr; Kembali ke Website</a>
                <span class="tracking-[0.25em] opacity-60">nbL</span>
            </div>
        </div>
    </div>
</body>
</html>

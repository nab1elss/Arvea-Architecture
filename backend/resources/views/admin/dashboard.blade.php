<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — ARVÉA Studio</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">
    @vite(['src/css/app.css'])
</head>
<body class="min-h-screen arch-surface-wood text-white font-sans antialiased">
    {{-- Top Admin Bar --}}
    <header class="sticky top-0 z-40 bg-[#110e0b]/90 backdrop-blur-md border-b border-[#d6b48c]/15">
        <div class="max-w-[1480px] mx-auto px-6 sm:px-10 h-16 flex items-center justify-between">
            <div class="flex items-center gap-x-3">
                <svg class="h-6 w-6 text-[#d6b48c]" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <path d="M4 23L14 4L24 23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.5 18H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span class="font-display font-bold text-sm sm:text-base tracking-[0.2em] uppercase">ARVÉA</span>
                <span class="rounded-full bg-[#d6b48c]/15 text-[#d6b48c] px-2.5 py-0.5 text-[11px] font-bold">Admin</span>
            </div>

            <div class="flex items-center gap-x-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-x-1.5 rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-semibold hover:bg-white hover:text-black transition-colors">
                    <i class="ri-external-link-line"></i>
                    <span class="hidden sm:inline">Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-x-1.5 rounded-full bg-[#d6b48c] px-3.5 py-1.5 text-xs font-bold text-[#110e0b] hover:bg-rose-500 hover:text-white transition-colors cursor-pointer">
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

        {{-- Summary Stats --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl bg-[#15110e]/90 border border-[#d6b48c]/15 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-white/50">Total Masuk</p>
                <p class="text-3xl font-bold mt-2">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-2xl bg-[#15110e]/90 border border-[#d6b48c]/15 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-white/50">Baru / Belum Dibaca</p>
                <p class="text-3xl font-bold mt-2 text-[#d6b48c]">{{ $stats['new_count'] }}</p>
            </div>
            <div class="rounded-2xl bg-[#15110e]/90 border border-[#d6b48c]/15 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-white/50">Konsultasi Proyek</p>
                <p class="text-3xl font-bold mt-2">{{ $stats['consultations'] }}</p>
            </div>
            <div class="rounded-2xl bg-[#15110e]/90 border border-[#d6b48c]/15 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-white/50">Reservasi Store</p>
                <p class="text-3xl font-bold mt-2">{{ $stats['store_orders'] }}</p>
            </div>
        </section>

        {{-- Inquiries & Reservations Table --}}
        <section class="rounded-3xl bg-[#15110e]/90 border border-[#d6b48c]/15 overflow-hidden">
            <div class="px-6 py-5 border-b border-[#d6b48c]/15">
                <h2 class="text-lg font-bold">Pesan Konsultasi &amp; Reservasi Store</h2>
                <p class="text-xs text-white/50">Semua data dari form Contact dan Studio Bag ARVÉA</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white/[0.03] text-[11px] uppercase tracking-wider text-white/55">
                        <tr>
                            <th class="px-6 py-3.5">Ref</th>
                            <th class="px-6 py-3.5">Klien</th>
                            <th class="px-6 py-3.5">Tipe</th>
                            <th class="px-6 py-3.5">Detail / Pesan</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($inquiries as $item)
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-6 py-4 font-bold whitespace-nowrap">
                                    {{ sprintf('ARC-%04d', $item->id) }}
                                    <div class="text-[11px] font-normal text-white/45">{{ $item->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $item->name }}</p>
                                    <p class="text-xs text-white/55">{{ $item->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase {{ $item->type === 'store_order' ? 'bg-[#d6b48c]/20 text-[#d6b48c]' : 'bg-white/10 text-white/85' }}">
                                        {{ $item->type === 'store_order' ? 'Store Order' : 'Consultation' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 max-w-md">
                                    <p class="font-semibold text-xs text-[#d6b48c] mb-1">{{ $item->subject }}</p>
                                    <p class="text-xs text-white/75 leading-relaxed">{{ $item->message }}</p>
                                    @if (! empty($item->items_json))
                                        <div class="mt-2 text-[11px] text-white/55 space-y-0.5">
                                            @foreach ($item->items_json as $prod)
                                                <div>&bull; {{ $prod['name'] ?? '-' }} &times; {{ $prod['qty'] ?? 1 }} (${{ $prod['price'] ?? 0 }})</div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.inquiries.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-[#d6b48c]/25 bg-[#1d1712] px-2.5 py-1.5 text-xs font-semibold text-white">
                                            @foreach (['new' => 'New', 'contacted' => 'Contacted', 'in_progress' => 'In Progress', 'archived' => 'Archived'] as $val => $label)
                                                <option value="{{ $val }}" @selected(($item->status ?? 'new') === $val)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.inquiries.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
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
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-white/45">Belum ada konsultasi atau reservasi yang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="pt-4 pb-8 flex items-center justify-between text-xs text-white/40">
            <span>ARVÉA Admin &middot; Purwokerto, Banyumas, Jawa Tengah</span>
            <span class="tracking-[0.28em]">nbL</span>
        </footer>
    </main>
</body>
</html>

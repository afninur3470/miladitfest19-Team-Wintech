<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kurir — KitaPrint Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Bricolage Grotesque"', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: 'var(--brand)',
                            light: 'var(--brand-light)',
                            dark: 'var(--brand-dark)',
                            deep: 'var(--brand-deep)',
                        },
                        accent: {
                            DEFAULT: 'var(--accent)',
                            warm: 'var(--accent-warm)',
                            soft: 'var(--accent-soft)',
                        },
                        surface: {
                            DEFAULT: 'var(--surface)',
                            card: 'var(--surface-card)',
                            muted: 'var(--surface-muted)',
                        },
                        ink: {
                            DEFAULT: 'var(--ink)',
                            muted: 'var(--ink-muted)',
                        },
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #10B981;
            --brand-light: #14B8A6;
            --brand-dark: #065F46;
            --brand-deep: #064E3B;
            --accent: #FBBF24;
            --accent-warm: #F59E0B;
            --accent-soft: #FEF3C7;
            --surface: #F4FBF7;
            --surface-card: #FFFFFF;
            --surface-muted: #ECFDF5;
            --ink: #0F172A;
            --ink-muted: #64748B;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--surface);
            color: var(--ink);
        }

        .font-display {
            font-family: 'Bricolage Grotesque', sans-serif;
        }

        .font-mono-tech {
            font-family: 'JetBrains Mono', monospace;
        }

        .bg-yellow-bright {
            background-image: linear-gradient(135deg, #FEF08A 0%, #FBBF24 55%, #F59E0B 100%);
        }

        #courierMap {
            height: 320px;
            width: 100%;
            z-index: 10;
        }

        .kurir-tab.is-active {
            background-image: linear-gradient(135deg, #FEF08A 0%, #FBBF24 55%, #F59E0B 100%);
            color: #064E3B;
            font-weight: 800;
        }
    </style>
</head>
<body class="bg-surface text-ink antialiased selection:bg-amber-300 selection:text-emerald-950 overflow-x-hidden">

    @php
        $statsData = $stats ?? [
            'available_count' => 0,
            'active_count' => 0,
            'completed_count' => 0,
            'total_earnings' => 0,
        ];
        $availableList = $availableDeliveries ?? collect();
        $activeList = $activeDeliveries ?? collect();
        $completedList = $completedDeliveries ?? collect();
        $suspended = (bool) ($isSuspended ?? false);
        $verif = $verification ?? null;

        $mapPoints = $availableList->concat($activeList)->map(function ($item) {
            return [
                'order_code' => $item->order_code ?? '-',
                'status' => $item->order_status ?? ($item->status ?? 'available'),
                'store_name' => $item->store_name ?? 'Gerai',
                'pickup_address' => $item->pickup_address ?? ($item->store_address ?? ''),
                'delivery_address' => $item->delivery_address ?? '',
                'lat' => isset($item->delivery_lat) && $item->delivery_lat !== null ? (float) $item->delivery_lat : (isset($item->store_lat) && $item->store_lat !== null ? (float) $item->store_lat : 0.5702),
                'lng' => isset($item->delivery_lng) && $item->delivery_lng !== null ? (float) $item->delivery_lng : (isset($item->store_lng) && $item->store_lng !== null ? (float) $item->store_lng : 101.4255),
            ];
        })->values();
    @endphp

    <!-- Top Navigation Bar -->
    <nav id="siteNav" aria-label="Navigasi Dashboard Kurir" class="sticky top-0 z-40 bg-white/90 backdrop-blur-xl border-b border-emerald-900/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 font-display font-extrabold text-base sm:text-lg tracking-tight text-ink group">
                    <span class="w-9 h-9 rounded-xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shadow-xs ring-1 ring-amber-300/60">
                        <svg viewBox="0 0 28 28" class="w-5 h-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M8 7V4.5C8 3.94772 8.44772 3.5 9 3.5H19C19.5523 3.5 20 3.94772 20 4.5V7" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <rect x="4" y="7" width="20" height="10" rx="2.5" fill="currentColor" />
                            <circle cx="20" cy="10.5" r="1.2" fill="#FEF9C3" />
                            <path d="M8 14.5H20V22.5C20 23.0523 19.5523 23.5 19 23.5H9C8.44772 23.5 8 23.0523 8 22.5V14.5Z" fill="#FFFFFF" stroke="currentColor" stroke-width="1.8" />
                        </svg>
                    </span>
                    <span>KitaPrint <span class="text-[#059669]">Express</span></span>
                </a>
                <span class="hidden md:inline-flex items-center bg-yellow-bright/25 text-[#064E3B] border border-amber-300/80 text-xs font-bold px-2.5 py-0.5 rounded-full">
                    {{ auth()->user()->name ?? 'Kurir' }}
                    @if(!empty($verif->plate_number))
                        &bull; <span class="font-mono-tech ml-1">{{ $verif->plate_number }}</span>
                    @endif
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('landing') }}" class="min-h-[38px] inline-flex items-center justify-center bg-yellow-bright hover:brightness-105 text-[#064E3B] font-extrabold px-4 py-1.5 rounded-xl text-xs sm:text-sm transition-all">
                    Beranda
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="min-h-[38px] inline-flex items-center justify-center text-slate-600 hover:text-rose-700 hover:bg-rose-50 px-3 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="bg-gradient-to-br from-[#064E3B] via-[#059669] to-[#14B8A6] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-16">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 bg-yellow-bright text-[#064E3B] font-mono-tech text-[11px] font-extrabold px-3 py-1 rounded-full shadow-2xs">
                    <span>DASHBOARD KURIR</span>
                    <span>&bull;</span>
                    <span>{{ $suspended ? 'AKUN DIBEKUKAN' : 'ARMADA AKTIF' }}</span>
                </div>
                <h1 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight">
                    Antar Dokumen Cetak Tepat Waktu
                </h1>
                <p class="text-xs sm:text-sm text-emerald-50/95 max-w-2xl">
                    Ambil tugas, lalu klik tombol tahap pengiriman secara bergantian: Sudah Dijemput &rarr; Sedang Diantar &rarr; Sudah Diantar (unggah bukti foto sampai).
                </p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-14 space-y-6">

        @if($suspended)
            <div class="bg-rose-50 border-2 border-rose-300 text-rose-900 rounded-2xl p-4 sm:p-5 text-xs sm:text-sm font-bold">
                Akun kurir Anda sedang dibekukan oleh Admin. Anda tidak dapat mengambil tugas pengiriman baru sampai akun diaktifkan kembali.
            </div>
        @endif

        @if(session('success'))
            <div class="flex items-center justify-between bg-white border-l-4 border-[#10B981] text-emerald-950 px-5 py-3.5 rounded-xl border border-slate-200/80 text-sm font-medium">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-700 font-bold px-2 py-0.5 cursor-pointer">&#10005;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="flex items-center justify-between bg-white border-l-4 border-rose-500 text-rose-900 px-5 py-3.5 rounded-xl border border-rose-200 text-sm font-medium">
                <span>{{ $errors->first() }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 font-bold px-2 py-0.5 cursor-pointer">&#10005;</button>
            </div>
        @endif

        <!-- 4 KPI Cards -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Tugas Tersedia</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">
                    {{ $statsData['available_count'] }}
                </div>
                <div class="text-xs text-ink-muted mt-1">Siap diambil kurir</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Pesanan Aktif</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">
                    {{ $statsData['active_count'] }}
                </div>
                <div class="text-xs text-ink-muted mt-1">Belum completed</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Riwayat (Completed)</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-[#065F46] mt-1">
                    {{ $statsData['completed_count'] }}
                </div>
                <div class="text-xs text-ink-muted mt-1">Sudah berstatus completed</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-amber-800">Total Pendapatan</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-amber-700 mt-1">
                    Rp{{ number_format($statsData['total_earnings'], 0, ',', '.') }}
                </div>
                <div class="text-xs text-ink-muted mt-1">Pesanan completed</div>
            </div>
        </div>

        <!-- Peta Titik Jemput & Pengantaran -->
        <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                    Peta Rute Pengantaran
                </span>
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                    Titik Jemput Gerai &amp; Tujuan Konsumen
                </h2>
                <p class="text-xs text-ink-muted mt-0.5">
                    Menampilkan lokasi tugas pengiriman yang tersedia maupun yang sedang aktif.
                </p>
            </div>
            <div id="courierMap"></div>
        </section>

        <!-- Navigasi Tab Kurir -->
        <div class="grid sm:grid-cols-3 gap-2.5 bg-white p-2 rounded-2xl border border-slate-200/90 shadow-xs">
            <button type="button" data-kurir-tab="tersedia" onclick="switchKurirTab('tersedia')" class="kurir-tab min-h-[44px] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-700 hover:bg-surface transition cursor-pointer flex items-center justify-between">
                <span>Tugas Tersedia</span>
                <span class="font-mono-tech text-xs font-extrabold px-2 py-0.5 rounded-full bg-surface-muted text-[#065F46]">{{ $availableList->count() }}</span>
            </button>
            <button type="button" data-kurir-tab="aktif" onclick="switchKurirTab('aktif')" class="kurir-tab min-h-[44px] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-700 hover:bg-surface transition cursor-pointer flex items-center justify-between">
                <span>Pesanan Aktif</span>
                <span class="font-mono-tech text-xs font-extrabold px-2 py-0.5 rounded-full bg-surface-muted text-[#065F46]">{{ $activeList->count() }}</span>
            </button>
            <button type="button" data-kurir-tab="riwayat" onclick="switchKurirTab('riwayat')" class="kurir-tab min-h-[44px] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-700 hover:bg-surface transition cursor-pointer flex items-center justify-between">
                <span>Riwayat (Completed)</span>
                <span class="font-mono-tech text-xs font-extrabold px-2 py-0.5 rounded-full bg-surface-muted text-[#065F46]">{{ $completedList->count() }}</span>
            </button>
        </div>

        <!-- TAB 1: TUGAS TERSEDIA -->
        <section id="kurir-panel-tersedia" class="kurir-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-7 space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink">Tugas Pengantaran Tersedia</h2>
                <p class="text-xs text-ink-muted mt-0.5">Klik "Ambil Tugas" untuk mengubah status pesanan menjadi Diproses dan mulai menjemput.</p>
            </div>

            <div class="space-y-3.5">
                @forelse($availableList as $item)
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono-tech font-extrabold text-sm text-[#065F46]">{{ $item->order_code }}</span>
                                @if(!empty($item->is_express))
                                    <span class="font-mono-tech text-[10px] font-extrabold bg-yellow-bright text-[#064E3B] px-2 py-0.5 rounded">KILAT</span>
                                @endif
                                <span class="font-mono-tech text-xs font-bold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full">
                                    Ongkir Kurir: Rp{{ number_format((int) ($item->courier_earning ?? 2000), 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="text-xs sm:text-sm font-bold text-ink">
                                Jemput di: {{ $item->store_name }} <span class="font-normal text-ink-muted">({{ $item->pickup_address ?? $item->store_address }})</span>
                            </div>
                            <div class="text-xs text-slate-700">
                                Antar ke: <strong>{{ $item->delivery_address }}</strong>
                                @if(!empty($item->customer_name))
                                    &bull; Konsumen: {{ $item->customer_name }}
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('kurir.deliveries.accept', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" {{ $suspended ? 'disabled' : '' }} class="bg-yellow-bright hover:brightness-105 disabled:opacity-50 text-[#064E3B] font-extrabold px-4 py-2.5 rounded-xl text-xs sm:text-sm transition cursor-pointer disabled:cursor-not-allowed">
                                Ambil Tugas
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs sm:text-sm text-ink-muted bg-surface rounded-xl border border-dashed border-slate-200">
                        Belum ada tugas pengantaran yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- TAB 2: PESANAN AKTIF KURIR (TOMBOL MUNCUL BERGANTIAN) -->
        <section id="kurir-panel-aktif" class="kurir-panel hidden bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-7 space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink">Pesanan Aktif Kurir</h2>
                <p class="text-xs text-ink-muted mt-0.5">Tombol muncul bergantian: Sudah Dijemput &rarr; Sedang Diantar &rarr; Sudah Diantar (unggah bukti foto sampai).</p>
            </div>

            <div class="space-y-3.5">
                @forelse($activeList as $item)
                    @php
                        $ordStatus = strtolower((string) ($item->order_status ?? 'diproses'));
                        $statusBadge = match ($ordStatus) {
                            'sudah_dijemput_kurir' => 'Sudah Dijemput Kurir',
                            'sedang_diantar' => 'Sedang Diantar',
                            default => 'Diproses',
                        };
                        $isPickedUpOrLater = in_array($ordStatus, ['sudah_dijemput_kurir', 'sedang_diantar'], true);
                        $isSedangDiantar = $ordStatus === 'sedang_diantar';
                    @endphp
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech font-extrabold text-sm text-[#065F46]">{{ $item->order_code }}</span>
                                    <span class="font-mono-tech text-[11px] font-extrabold uppercase bg-yellow-bright text-[#064E3B] px-2.5 py-0.5 rounded-full">
                                        {{ $statusBadge }}
                                    </span>
                                </div>
                                <div class="text-xs sm:text-sm font-bold text-ink">
                                    Gerai: {{ $item->store_name }} &rarr; Tujuan: {{ $item->delivery_address }}
                                </div>
                                <div class="text-xs text-ink-muted">
                                    Konsumen: <strong class="text-ink">{{ $item->customer_name ?? '-' }}</strong>
                                    @if(!empty($item->customer_phone))
                                        &bull; WA: <span class="font-mono-tech text-ink">{{ $item->customer_phone }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if(!$isPickedUpOrLater)
                                    <form action="{{ route('kurir.deliveries.status', $item->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="picked_up">
                                        <button type="submit" {{ $suspended ? 'disabled' : '' }} class="bg-[#065F46] hover:bg-[#059669] text-white font-extrabold px-4 py-2 rounded-xl text-xs transition cursor-pointer">
                                            Sudah Dijemput
                                        </button>
                                    </form>
                                @elseif(!$isSedangDiantar)
                                    <form action="{{ route('kurir.deliveries.status', $item->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="sedang_diantar">
                                        <button type="submit" {{ $suspended ? 'disabled' : '' }} class="bg-amber-400 hover:bg-amber-500 text-[#064E3B] font-extrabold px-4 py-2 rounded-xl text-xs transition cursor-pointer">
                                            Sedang Diantar
                                        </button>
                                    </form>
                                @else
                                    <button type="button" {{ $suspended ? 'disabled' : '' }} onclick="openDeliveryProofBox('proofBox-{{ $item->id }}')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold px-4 py-2 rounded-xl text-xs transition cursor-pointer">
                                        Sudah Diantar
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if($isSedangDiantar)
                            <form id="proofBox-{{ $item->id }}" action="{{ route('kurir.deliveries.status', $item->id) }}" method="POST" enctype="multipart/form-data" class="hidden bg-white border border-emerald-500/25 rounded-xl p-3.5 flex flex-wrap items-center justify-between gap-3">
                                @csrf
                                <input type="hidden" name="status" value="delivered">
                                <div class="space-y-1 flex-1 min-w-[220px]">
                                    <label class="font-mono-tech block text-[10px] font-bold uppercase text-[#065F46]">
                                        Masukkan Bukti Foto Pesanan Sudah Sampai
                                    </label>
                                    <input type="file" name="delivery_proof_photo" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-yellow-bright file:text-[#064E3B] cursor-pointer">
                                </div>
                                <button type="submit" {{ $suspended ? 'disabled' : '' }} class="bg-[#065F46] hover:bg-[#059669] text-white font-extrabold px-4 py-2.5 rounded-xl text-xs transition cursor-pointer">
                                    Kirim Foto &amp; Selesaikan
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-xs sm:text-sm text-ink-muted bg-surface rounded-xl border border-dashed border-slate-200">
                        Belum ada pesanan aktif yang sedang ditangani.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- TAB 3: RIWAYAT (HANYA PESANAN COMPLETED) -->
        <section id="kurir-panel-riwayat" class="kurir-panel hidden bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-7 space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink">Riwayat Pengiriman (Completed)</h2>
                <p class="text-xs text-ink-muted mt-0.5">Hanya pesanan yang sudah berstatus completed yang tampil di riwayat.</p>
            </div>

            <div class="space-y-3.5">
                @forelse($completedList as $item)
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono-tech font-extrabold text-sm text-[#065F46]">{{ $item->order_code }}</span>
                                <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full">
                                    COMPLETED
                                </span>
                            </div>
                            <div class="text-xs sm:text-sm font-bold text-ink">
                                {{ $item->store_name }} &rarr; {{ $item->delivery_address }}
                            </div>
                            @if(!empty($item->delivery_proof_url))
                                <div class="pt-1">
                                    <a href="{{ $item->delivery_proof_url }}" target="_blank" class="text-xs font-bold text-[#059669] underline">
                                        Lihat Bukti Foto Sampai &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="font-mono-tech text-xs sm:text-sm font-extrabold text-[#065F46]">
                            +Rp{{ number_format((int) ($item->courier_earning ?? 2000), 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs sm:text-sm text-ink-muted bg-surface rounded-xl border border-dashed border-slate-200">
                        Belum ada riwayat pengiriman yang berstatus completed.
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    <script>
        const MAP_POINTS = @json($mapPoints);

        function switchKurirTab(tabName) {
            document.querySelectorAll('.kurir-panel').forEach(p => p.classList.add('hidden'));
            const activePanel = document.getElementById('kurir-panel-' + tabName);
            if (activePanel) activePanel.classList.remove('hidden');

            document.querySelectorAll('.kurir-tab').forEach(btn => {
                btn.classList.toggle('is-active', btn.getAttribute('data-kurir-tab') === tabName);
            });
        }

        function openDeliveryProofBox(boxId) {
            const el = document.getElementById(boxId);
            if (el) {
                el.classList.remove('hidden');
                const fileInput = el.querySelector('input[type="file"]');
                if (fileInput) fileInput.focus();
            }
        }

        function initCourierMap() {
            const mapEl = document.getElementById('courierMap');
            if (!mapEl || typeof L === 'undefined') return;

            const defaultLat = MAP_POINTS.length > 0 && MAP_POINTS[0].lat ? MAP_POINTS[0].lat : 0.5702;
            const defaultLng = MAP_POINTS.length > 0 && MAP_POINTS[0].lng ? MAP_POINTS[0].lng : 101.4255;

            const courierMap = L.map('courierMap').setView([defaultLat, defaultLng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(courierMap);

            MAP_POINTS.forEach(pt => {
                if (!pt.lat || !pt.lng) return;
                L.marker([pt.lat, pt.lng])
                    .addTo(courierMap)
                    .bindPopup(`<strong>${pt.order_code}</strong><br>${pt.store_name}<br><span style="font-size:12px;">${pt.delivery_address || pt.pickup_address}</span>`);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            switchKurirTab('tersedia');
            initCourierMap();
        });
    </script>
</body>
</html>
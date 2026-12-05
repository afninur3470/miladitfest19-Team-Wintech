<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — KitaPrint Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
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
    </style>
</head>
<body class="bg-surface text-ink antialiased selection:bg-amber-300 selection:text-emerald-950 overflow-x-hidden">

    <!-- Top Navigation Bar -->
    <nav class="sticky top-0 z-40 bg-white/90 backdrop-blur-xl border-b border-emerald-900/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 font-display font-extrabold text-base sm:text-lg tracking-tight text-ink group shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shadow-xs ring-1 ring-amber-300/60 transition-transform duration-200 group-hover:scale-105">
                        <svg viewBox="0 0 28 28" class="w-5 h-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M8 7V4.5C8 3.94772 8.44772 3.5 9 3.5H19C19.5523 3.5 20 3.94772 20 4.5V7" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <rect x="4" y="7" width="20" height="10" rx="2.5" fill="currentColor" />
                            <circle cx="20" cy="10.5" r="1.2" fill="#FEF9C3" />
                            <path d="M8 14.5H20V22.5C20 23.0523 19.5523 23.5 19 23.5H9C8.44772 23.5 8 23.0523 8 22.5V14.5Z" fill="#FFFFFF" stroke="currentColor" stroke-width="1.8" />
                            <path d="M11 18H17M11 20.5H15" stroke="#059669" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span>KitaPrint <span class="text-[#059669]">Express</span></span>
                </a>
                <span class="hidden md:inline-flex items-center bg-yellow-bright/25 text-[#064E3B] border border-amber-300/80 text-xs font-bold px-2.5 py-0.5 rounded-full truncate">
                    {{ auth()->user()->name }} • <span class="font-mono-tech ml-1">ADMIN</span>
                </span>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('landing') }}" class="min-h-[38px] inline-flex items-center justify-center bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] font-extrabold px-4 py-1.5 rounded-xl text-xs sm:text-sm shadow-xs transition-all">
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

    @php
        use Illuminate\Support\Carbon;

        $usersList = $users ?? collect();
        $storesList = $stores ?? collect();
        $reportsList = $reports ?? collect();

        // 1. Rincian Total Pengguna per Role (Admin tidak dihitung, tanpa nama akun)
        $mitraUsers = $usersList->filter(fn ($u) => strtolower((string) ($u->role ?? '')) === 'mitra');
        $kurirUsers = $usersList->filter(fn ($u) => strtolower((string) ($u->role ?? '')) === 'kurir');
        $customerUsers = $usersList->filter(fn ($u) => strtolower((string) ($u->role ?? '')) === 'customer');

        $roleCounts = [
            'mitra' => $mitraUsers->count(),
            'kurir' => $kurirUsers->count(),
            'customer' => $customerUsers->count(),
        ];

        $totalNonAdminUsers = $roleCounts['mitra'] + $roleCounts['kurir'] + $roleCounts['customer'];

        // 2. Antrean Verifikasi Terpisah (status = pending)
        $pendingMitra = $mitraUsers->filter(fn ($u) => strtolower((string) ($u->status ?? '')) === 'pending')->values();
        $pendingKurir = $kurirUsers->filter(fn ($u) => strtolower((string) ($u->status ?? '')) === 'pending')->values();
        $storesByOwner = $storesList->keyBy('user_id');

        // 3. Riwayat Verifikasi Terpisah (status = active / rejected)
        $verifiedMitraHistory = $mitraUsers
            ->filter(fn ($u) => in_array(strtolower((string) ($u->status ?? '')), ['active', 'rejected'], true))
            ->sortByDesc(fn ($u) => $u->updated_at ?? $u->created_at)
            ->values();

        $verifiedKurirHistory = $kurirUsers
            ->filter(fn ($u) => in_array(strtolower((string) ($u->status ?? '')), ['active', 'rejected'], true))
            ->sortByDesc(fn ($u) => $u->updated_at ?? $u->created_at)
            ->values();

        $totalVerifiedHistory = $verifiedMitraHistory->count() + $verifiedKurirHistory->count();

        $formatVerifiedTime = function ($timestamp): string {
            if (empty($timestamp)) {
                return '-';
            }
            try {
                return Carbon::parse($timestamp)
                    ->timezone('Asia/Jakarta')
                    ->locale('id')
                    ->translatedFormat('d F Y, H:i') . ' WIB';
            } catch (\Throwable $e) {
                return (string) $timestamp;
            }
        };

        // 4. Data Grafik Pendaftaran Mitra & Kurir (Per Hari, Minggu, Bulan, Tahun)
        $now = Carbon::now();

        $parseCreated = function ($u) {
            if (empty($u->created_at)) {
                return null;
            }
            try {
                return Carbon::parse($u->created_at);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $mitraDates = $mitraUsers->map($parseCreated)->filter();
        $kurirDates = $kurirUsers->map($parseCreated)->filter();

        // Per Hari (7 hari terakhir)
        $dailyLabels = [];
        $dailyMitra = [];
        $dailyKurir = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $key = $day->format('Y-m-d');
            $dailyLabels[] = $day->format('d M');
            $dailyMitra[] = $mitraDates->filter(fn ($d) => $d->format('Y-m-d') === $key)->count();
            $dailyKurir[] = $kurirDates->filter(fn ($d) => $d->format('Y-m-d') === $key)->count();
        }

        // Per Minggu (6 minggu terakhir)
        $weeklyLabels = [];
        $weeklyMitra = [];
        $weeklyKurir = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = $now->copy()->subWeeks($i)->startOfWeek();
            $end = $start->copy()->endOfWeek();
            $weeklyLabels[] = $start->format('d/m') . '–' . $end->format('d/m');
            $weeklyMitra[] = $mitraDates->filter(fn ($d) => $d->between($start, $end))->count();
            $weeklyKurir[] = $kurirDates->filter(fn ($d) => $d->between($start, $end))->count();
        }

        // Per Bulan (12 bulan terakhir)
        $monthlyLabels = [];
        $monthlyMitra = [];
        $monthlyKurir = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $key = $month->format('Y-m');
            $monthlyLabels[] = $month->format('M Y');
            $monthlyMitra[] = $mitraDates->filter(fn ($d) => $d->format('Y-m') === $key)->count();
            $monthlyKurir[] = $kurirDates->filter(fn ($d) => $d->format('Y-m') === $key)->count();
        }

        // Per Tahun (5 tahun terakhir)
        $yearlyLabels = [];
        $yearlyMitra = [];
        $yearlyKurir = [];
        for ($i = 4; $i >= 0; $i--) {
            $year = (int) $now->copy()->subYears($i)->format('Y');
            $yearlyLabels[] = (string) $year;
            $yearlyMitra[] = $mitraDates->filter(fn ($d) => (int) $d->format('Y') === $year)->count();
            $yearlyKurir[] = $kurirDates->filter(fn ($d) => (int) $d->format('Y') === $year)->count();
        }

        $registrationChartData = [
            'daily' => ['labels' => $dailyLabels, 'mitra' => $dailyMitra, 'kurir' => $dailyKurir],
            'weekly' => ['labels' => $weeklyLabels, 'mitra' => $weeklyMitra, 'kurir' => $weeklyKurir],
            'monthly' => ['labels' => $monthlyLabels, 'mitra' => $monthlyMitra, 'kurir' => $monthlyKurir],
            'yearly' => ['labels' => $yearlyLabels, 'mitra' => $yearlyMitra, 'kurir' => $yearlyKurir],
        ];
    @endphp

    <!-- Hero Banner -->
    <header class="bg-gradient-to-br from-[#064E3B] via-[#059669] to-[#14B8A6] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-16">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 bg-yellow-bright text-[#064E3B] font-mono-tech text-[11px] font-extrabold px-3 py-1 rounded-full shadow-2xs">
                    <span>DASHBOARD ADMIN</span>
                    <span>•</span>
                    <span>VERIFIKASI, LAPORAN & STATISTIK</span>
                </div>
                <h1 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight">
                    Panel Kontrol Platform KitaPrint Express
                </h1>
                <p class="text-xs sm:text-sm text-emerald-50/95 max-w-2xl">
                    Kelola antrean verifikasi Mitra & Kurir, cek riwayat verifikasi dan laporan customer, serta pantau statistik pendaftar.
                </p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-14 space-y-6">

        <!-- KPI Grid (3 Kartu Bersih, Semua Langsung Bisa Diklik) -->
        <div class="grid sm:grid-cols-3 gap-4">
            <button
                type="button"
                onclick="toggleKpiPanel('userBreakdownPanel', this)"
                aria-expanded="false"
                class="kpi-card-btn text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer"
            >
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Total Pengguna</div>
                    <div class="font-mono-tech text-3xl sm:text-4xl font-extrabold text-ink mt-1.5">{{ $totalNonAdminUsers }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </button>

            <button
                type="button"
                onclick="toggleKpiPanel('verificationHistoryPanel', this)"
                aria-expanded="false"
                class="kpi-card-btn text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer"
            >
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Riwayat Verifikasi</div>
                    <div class="font-mono-tech text-3xl sm:text-4xl font-extrabold text-ink mt-1.5">{{ $totalVerifiedHistory }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </button>

            <button
                type="button"
                onclick="toggleKpiPanel('reportsPanel', this)"
                aria-expanded="false"
                class="kpi-card-btn text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer"
            >
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Laporan Masuk</div>
                    <div class="font-mono-tech text-3xl sm:text-4xl font-extrabold text-rose-600 mt-1.5">{{ $reportsList->count() }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 9v4M12 17h.01" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </button>
        </div>

        <!-- Panel 1: Detail Total Pengguna (Muncul saat kartu Total Pengguna diklik) -->
        <section id="userBreakdownPanel" class="kpi-detail-panel hidden bg-white rounded-2xl p-5 sm:p-6 border border-emerald-500/30 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Rincian Total Pengguna
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-1.5">
                        Jumlah Akun Terdaftar Berdasarkan Peran
                    </h2>
                </div>
                <button type="button" onclick="closeAllKpiPanels()" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                    Tutup ✕
                </button>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="bg-surface border border-slate-200/90 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="font-mono-tech text-[11px] font-bold uppercase text-[#065F46]">Mitra Terdaftar</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">{{ $roleCounts['mitra'] }}</div>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full">MITRA</span>
                </div>

                <div class="bg-surface border border-slate-200/90 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="font-mono-tech text-[11px] font-bold uppercase text-amber-800">Kurir Terdaftar</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">{{ $roleCounts['kurir'] }}</div>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full">KURIR</span>
                </div>

                <div class="bg-surface border border-slate-200/90 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="font-mono-tech text-[11px] font-bold uppercase text-slate-600">Customer Terdaftar</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">{{ $roleCounts['customer'] }}</div>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-sky-100 text-sky-800 px-2.5 py-1 rounded-full">CUSTOMER</span>
                </div>
            </div>
        </section>

        <!-- Panel 2: Riwayat Verifikasi Admin (Muncul saat kartu Riwayat Verifikasi diklik) -->
        <section id="verificationHistoryPanel" class="kpi-detail-panel hidden bg-white rounded-2xl p-5 sm:p-6 border border-emerald-500/30 shadow-xs space-y-5">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Riwayat Verifikasi Admin
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-1.5">
                        Daftar Akun Mitra & Kurir yang Telah Diverifikasi
                    </h2>
                </div>
                <button type="button" onclick="closeAllKpiPanels()" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                    Tutup ✕
                </button>
            </div>

            <div class="grid lg:grid-cols-2 gap-5">
                <!-- Riwayat Verifikasi Mitra -->
                <div class="bg-surface/60 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/70">
                        <h3 class="font-display font-extrabold text-sm sm:text-base text-[#065F46]">
                            Riwayat Verifikasi Mitra Toko
                        </h3>
                        <span class="font-mono-tech text-[11px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full">
                            {{ $verifiedMitraHistory->count() }} Akun
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                        @forelse($verifiedMitraHistory as $vm)
                            @php
                                $storeItem = $storesByOwner[$vm->id] ?? null;
                                $isApproved = strtolower((string) ($vm->status ?? '')) === 'active';
                                $verifiedTimestamp = $storeItem->updated_at ?? $vm->updated_at ?? $vm->created_at;
                            @endphp
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 space-y-1.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-ink truncate">{{ $vm->name }}</div>
                                        <div class="text-xs text-ink-muted truncate">{{ $vm->email }}</div>
                                        @if($storeItem)
                                            <div class="text-xs font-semibold text-[#065F46] mt-0.5 truncate">
                                                Gerai: {{ $storeItem->name }}
                                            </div>
                                        @endif
                                    </div>
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shrink-0 {{ $isApproved ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $isApproved ? 'Disetujui' : 'Ditolak' }}
                                    </span>
                                </div>
                                <div class="font-mono-tech text-[11px] text-slate-600 pt-1 border-t border-slate-100">
                                    Diverifikasi: <strong class="text-ink">{{ $formatVerifiedTime($verifiedTimestamp) }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="p-5 text-center text-ink-muted text-xs bg-white rounded-xl border border-slate-200/70">
                                Belum ada riwayat verifikasi Mitra Toko.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Riwayat Verifikasi Kurir -->
                <div class="bg-surface/60 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/70">
                        <h3 class="font-display font-extrabold text-sm sm:text-base text-amber-800">
                            Riwayat Verifikasi Kurir
                        </h3>
                        <span class="font-mono-tech text-[11px] font-extrabold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                            {{ $verifiedKurirHistory->count() }} Akun
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                        @forelse($verifiedKurirHistory as $vk)
                            @php
                                $isApproved = strtolower((string) ($vk->status ?? '')) === 'active';
                                $verifiedTimestamp = $vk->updated_at ?? $vk->created_at;
                            @endphp
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 space-y-1.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-ink truncate">{{ $vk->name }}</div>
                                        <div class="text-xs text-ink-muted truncate">{{ $vk->email }}{{ !empty($vk->phone) ? ' • ' . $vk->phone : '' }}</div>
                                    </div>
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shrink-0 {{ $isApproved ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $isApproved ? 'Disetujui' : 'Ditolak' }}
                                    </span>
                                </div>
                                <div class="font-mono-tech text-[11px] text-slate-600 pt-1 border-t border-slate-100">
                                    Diverifikasi: <strong class="text-ink">{{ $formatVerifiedTime($verifiedTimestamp) }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="p-5 text-center text-ink-muted text-xs bg-white rounded-xl border border-slate-200/70">
                                Belum ada riwayat verifikasi Kurir.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <!-- Panel 3: Daftar Laporan Masuk (Muncul saat kartu Laporan Masuk diklik) -->
        <section id="reportsPanel" class="kpi-detail-panel hidden bg-white rounded-2xl p-5 sm:p-6 border border-emerald-500/30 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Laporan Customer
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-1.5">
                        Daftar Laporan Masalah Masuk
                    </h2>
                </div>
                <button type="button" onclick="closeAllKpiPanels()" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                    Tutup ✕
                </button>
            </div>

            <div class="space-y-3">
                @forelse($reportsList as $rep)
                    <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono-tech text-xs font-extrabold text-[#065F46]">
                                {{ $rep->order_code ?? ('Laporan #' . $rep->id) }} • {{ $rep->reason ?? ($rep->category ?? 'Aduan') }}
                            </span>
                            <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                                {{ $rep->status ?? 'open' }}
                            </span>
                        </div>
                        <div class="text-xs text-ink-muted">
                            Pelapor: <strong>{{ $rep->reporter_name ?? 'Customer' }}</strong>
                            @if(!empty($rep->reported_name))
                                → Terlapor: <strong>{{ $rep->reported_name }}</strong> ({{ strtoupper($rep->reported_role ?? ($rep->reported_role_db ?? '')) }})
                            @endif
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 pt-1">{{ $rep->description ?? '' }}</p>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada laporan masalah yang masuk.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="flex items-center justify-between bg-white border-l-4 border-[#10B981] text-emerald-950 px-5 py-3.5 rounded-xl border border-slate-200/80 text-sm font-medium">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-700 font-bold px-2 py-0.5 cursor-pointer">✕</button>
            </div>
        @endif
        @if($errors->any())
            <div class="flex items-center justify-between bg-white border-l-4 border-rose-500 text-rose-900 px-5 py-3.5 rounded-xl border border-rose-200 text-sm font-medium">
                <span>{{ $errors->first() }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 font-bold px-2 py-0.5 cursor-pointer">✕</button>
            </div>
        @endif

        <!-- 1. ANTREAN VERIFIKASI TERPISAH: MITRA & KURIR -->
        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Antrean Verifikasi Mitra -->
            <section class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                            Antrean Mitra
                        </span>
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-2 tracking-tight">
                            Permintaan Verifikasi Mitra Toko
                        </h2>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                        {{ $pendingMitra->count() }} Pending
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($pendingMitra as $pm)
                        @php $storeOwned = $storesByOwner[$pm->id] ?? null; @endphp
                        <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-3">
                            <div>
                                <div class="font-bold text-sm text-ink">{{ $pm->name }}</div>
                                <div class="text-xs text-ink-muted">{{ $pm->email }}{{ !empty($pm->phone) ? ' • ' . $pm->phone : '' }}</div>
                                @if($storeOwned)
                                    <div class="text-xs text-[#065F46] font-semibold mt-1">
                                        Gerai: {{ $storeOwned->name }} — {{ $storeOwned->address }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <form action="{{ route('admin.users.status', $pm->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="bg-[#065F46] hover:bg-[#059669] text-white font-bold px-3.5 py-1.5 rounded-lg text-xs cursor-pointer">
                                        Setujui Mitra
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.status', $pm->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 border border-rose-200 font-bold px-3.5 py-1.5 rounded-lg text-xs transition-colors cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-ink-muted text-xs sm:text-sm bg-surface rounded-xl border border-slate-200/70">
                            Tidak ada permintaan verifikasi Mitra yang menunggu saat ini.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Antrean Verifikasi Kurir -->
            <section class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                            Antrean Kurir
                        </span>
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-2 tracking-tight">
                            Permintaan Verifikasi Kurir
                        </h2>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                        {{ $pendingKurir->count() }} Pending
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($pendingKurir as $pk)
                        <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-3">
                            <div>
                                <div class="font-bold text-sm text-ink">{{ $pk->name }}</div>
                                <div class="text-xs text-ink-muted">{{ $pk->email }}{{ !empty($pk->phone) ? ' • ' . $pk->phone : '' }}</div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <form action="{{ route('admin.users.status', $pk->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="bg-yellow-bright hover:brightness-105 text-[#064E3B] font-extrabold px-3.5 py-1.5 rounded-lg text-xs cursor-pointer">
                                        Setujui Kurir
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.status', $pk->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 border border-rose-200 font-bold px-3.5 py-1.5 rounded-lg text-xs transition-colors cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-ink-muted text-xs sm:text-sm bg-surface rounded-xl border border-slate-200/70">
                            Tidak ada permintaan verifikasi Kurir yang menunggu saat ini.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- 2. LAPORAN STATISTIK (GRAFIK PENDAFTARAN AKUN MITRA & KURIR) -->
        <section class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Laporan Statistik
                    </span>
                    <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                        Grafik Pendaftaran Akun Mitra & Kurir
                    </h2>
                    <p id="chartSubtitle" class="text-xs text-ink-muted mt-0.5">
                        Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 7 hari terakhir.
                    </p>
                </div>

                <div class="inline-flex flex-wrap items-center gap-1.5 bg-surface p-1.5 rounded-xl border border-slate-200/80">
                    <button type="button" data-period="daily" onclick="switchChartPeriod('daily')" class="chart-period-btn bg-yellow-bright text-[#064E3B] font-extrabold px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                        Per Hari
                    </button>
                    <button type="button" data-period="weekly" onclick="switchChartPeriod('weekly')" class="chart-period-btn text-slate-600 hover:text-ink font-bold px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                        Per Minggu
                    </button>
                    <button type="button" data-period="monthly" onclick="switchChartPeriod('monthly')" class="chart-period-btn text-slate-600 hover:text-ink font-bold px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                        Per Bulan
                    </button>
                    <button type="button" data-period="yearly" onclick="switchChartPeriod('yearly')" class="chart-period-btn text-slate-600 hover:text-ink font-bold px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                        Per Tahun
                    </button>
                </div>
            </div>

            <div class="relative h-72 w-full">
                <canvas id="registrationChart"></canvas>
            </div>
        </section>

    </main>

    <script>
        const REGISTRATION_DATA = @json($registrationChartData);
        const PERIOD_SUBTITLES = {
            daily: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 7 hari terakhir.',
            weekly: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 6 minggu terakhir.',
            monthly: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 12 bulan terakhir.',
            yearly: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 5 tahun terakhir.',
        };

        let registrationChartInstance = null;

        function closeAllKpiPanels() {
            document.querySelectorAll('.kpi-detail-panel').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.kpi-card-btn').forEach(b => b.setAttribute('aria-expanded', 'false'));
        }

        function toggleKpiPanel(panelId, btnEl) {
            const target = document.getElementById(panelId);
            if (!target) return;
            const willOpen = target.classList.contains('hidden');

            closeAllKpiPanels();

            if (willOpen) {
                target.classList.remove('hidden');
                if (btnEl) btnEl.setAttribute('aria-expanded', 'true');
                target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function renderRegistrationChart(periodKey) {
            const ctx = document.getElementById('registrationChart');
            if (!ctx || !window.Chart) return;

            const dataset = REGISTRATION_DATA[periodKey] || REGISTRATION_DATA.daily;
            const subtitleEl = document.getElementById('chartSubtitle');
            if (subtitleEl && PERIOD_SUBTITLES[periodKey]) {
                subtitleEl.textContent = PERIOD_SUBTITLES[periodKey];
            }

            if (registrationChartInstance) {
                registrationChartInstance.destroy();
            }

            registrationChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dataset.labels,
                    datasets: [
                        {
                            label: 'Mitra Mendaftar',
                            data: dataset.mitra,
                            backgroundColor: '#059669',
                            borderRadius: 8,
                            maxBarThickness: 32,
                        },
                        {
                            label: 'Kurir Mendaftar',
                            data: dataset.kurir,
                            backgroundColor: '#F59E0B',
                            borderRadius: 8,
                            maxBarThickness: 32,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 10,
                                font: {
                                    family: '"Plus Jakarta Sans", sans-serif',
                                    size: 12,
                                    weight: '600',
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { family: '"JetBrains Mono", monospace', size: 11 },
                            },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                font: { family: '"JetBrains Mono", monospace', size: 11 },
                            },
                            grid: {
                                color: 'rgba(15, 23, 42, 0.06)',
                            },
                        },
                    },
                },
            });
        }

        function switchChartPeriod(periodKey) {
            document.querySelectorAll('.chart-period-btn').forEach(btn => {
                const active = btn.getAttribute('data-period') === periodKey;
                btn.classList.toggle('bg-yellow-bright', active);
                btn.classList.toggle('text-[#064E3B]', active);
                btn.classList.toggle('font-extrabold', active);
                btn.classList.toggle('text-slate-600', !active);
                btn.classList.toggle('font-bold', !active);
            });
            renderRegistrationChart(periodKey);
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderRegistrationChart('daily');
        });
    </script>
</body>
</html>
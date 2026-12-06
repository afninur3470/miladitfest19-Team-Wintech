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
        $courierVerificationsList = $courierVerifications ?? collect();
        $reportsList = $reports ?? collect();

        $isMitraRole = function ($u): bool {
            $r = strtolower(trim((string) ($u->role ?? '')));
            return in_array($r, ['mitra', 'store_partner', 'partner', 'mitra_toko', 'toko'], true);
        };

        $isKurirRole = function ($u): bool {
            $r = strtolower(trim((string) ($u->role ?? '')));
            return in_array($r, ['kurir', 'courier'], true);
        };

        $isCustomerRole = function ($u): bool {
            $r = strtolower(trim((string) ($u->role ?? '')));
            return in_array($r, ['customer', 'konsumen', 'user'], true);
        };

        $mitraUsers = $usersList->filter($isMitraRole)->values();
        $kurirUsers = $usersList->filter($isKurirRole)->values();
        $customerUsers = $usersList->filter($isCustomerRole)->values();

        $pendingStatuses = ['pending', 'pending_verification', 'unverified', 'inactive', 'waiting', ''];
        $approvedStatuses = ['active', 'verified', 'approved'];

        $pendingMitra = $mitraUsers->filter(function ($u) use ($pendingStatuses) {
            $st = strtolower(trim((string) ($u->status ?? '')));
            return in_array($st, $pendingStatuses, true);
        })->sortByDesc('id')->values();

        $pendingKurir = $kurirUsers->filter(function ($u) use ($pendingStatuses) {
            $st = strtolower(trim((string) ($u->status ?? '')));
            return in_array($st, $pendingStatuses, true);
        })->sortByDesc('id')->values();

        $approvedMitra = $mitraUsers->filter(function ($u) use ($approvedStatuses) {
            $st = strtolower(trim((string) ($u->status ?? '')));
            return in_array($st, $approvedStatuses, true);
        })->values();

        $approvedKurir = $kurirUsers->filter(function ($u) use ($approvedStatuses) {
            $st = strtolower(trim((string) ($u->status ?? '')));
            return in_array($st, $approvedStatuses, true);
        })->values();

        $roleCounts = [
            'mitra' => $approvedMitra->count(),
            'kurir' => $approvedKurir->count(),
            'customer' => $customerUsers->count(),
        ];

        $totalNonAdminUsers = $roleCounts['mitra'] + $roleCounts['kurir'] + $roleCounts['customer'];

        $storesByOwner = collect();
        foreach ($storesList as $st) {
            $ownerKey = $st->user_id ?? ($st->owner_id ?? ($st->owner_key ?? null));
            if (!empty($ownerKey)) {
                $storesByOwner->put((string) $ownerKey, $st);
            }
        }

        $courierByUser = collect();
        foreach ($courierVerificationsList as $cv) {
            if (!empty($cv->user_id)) {
                $courierByUser->put((string) $cv->user_id, $cv);
            }
        }

        $makeMediaUrl = function ($path) {
            if (empty($path)) return null;
            if (str_starts_with((string) $path, 'http')) return $path;
            $clean = ltrim(preg_replace('#^/?storage/#', '', (string) $path), '/');
            return \Illuminate\Support\Facades\Route::has('media.public')
                ? route('media.public', ['path' => $clean])
                : asset('storage/' . $clean);
        };

        $verifiedMitraHistory = $mitraUsers
            ->filter(fn ($u) => in_array(strtolower(trim((string) ($u->status ?? ''))), ['active', 'rejected', 'suspended'], true))
            ->sortByDesc(fn ($u) => $u->updated_at ?? $u->created_at)
            ->values();

        $verifiedKurirHistory = $kurirUsers
            ->filter(fn ($u) => in_array(strtolower(trim((string) ($u->status ?? ''))), ['active', 'rejected', 'suspended'], true))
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
                    <span>PEMERIKSAAN PERSYARATAN & VERIFIKASI</span>
                </div>
                <h1 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight">
                    Panel Kontrol Platform KitaPrint Express
                </h1>
                <p class="text-xs sm:text-sm text-emerald-50/95 max-w-2xl">
                    Periksa persyaratan pendaftaran Mitra dan Kurir yang masuk, lalu putuskan untuk diverifikasi atau ditolak. Akun terhitung sebagai Mitra/Kurir aktif setelah diverifikasi admin.
                </p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-14 space-y-6">

        <!-- KPI Grid -->
        <div class="grid sm:grid-cols-3 gap-4">
            <button
                type="button"
                onclick="toggleKpiPanel('userBreakdownPanel', this)"
                aria-expanded="false"
                class="kpi-card-btn text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer"
            >
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Total Pengguna Terverifikasi</div>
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
                    <div class="text-xs font-bold text-[#065F46]">Riwayat Keputusan</div>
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

        <!-- Panel 1: Detail Total Pengguna -->
        <section id="userBreakdownPanel" class="kpi-detail-panel hidden bg-white rounded-2xl p-5 sm:p-6 border border-emerald-500/30 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Rincian Total Pengguna
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-1.5">
                        Jumlah Akun Terverifikasi Berdasarkan Peran
                    </h2>
                </div>
                <button type="button" onclick="closeAllKpiPanels()" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                    Tutup ✕
                </button>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="bg-surface border border-slate-200/90 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="font-mono-tech text-[11px] font-bold uppercase text-[#065F46]">Mitra Terverifikasi</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">{{ $roleCounts['mitra'] }}</div>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full">MITRA</span>
                </div>

                <div class="bg-surface border border-slate-200/90 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="font-mono-tech text-[11px] font-bold uppercase text-amber-800">Kurir Terverifikasi</div>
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

        <!-- Panel 2: Riwayat Keputusan Verifikasi + Kelola Pembekuan & Pembukaan Kembali Akun -->
        <section id="verificationHistoryPanel" class="kpi-detail-panel hidden bg-white rounded-2xl p-5 sm:p-6 border border-emerald-500/30 shadow-xs space-y-5">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Riwayat Keputusan Verifikasi
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-1.5">
                        Daftar Akun Mitra & Kurir yang Telah Diverifikasi atau Ditolak
                    </h2>
                    <p class="text-xs text-ink-muted mt-0.5">
                        Jika ada laporan dari customer terkait akun Mitra atau Kurir bermasalah, analisis laporan terlebih dahulu lalu gunakan tombol Non-aktifkan Akun di bagian bawah untuk membekukan akun, atau Buka Kembali Akun jika masalah sudah selesai.
                    </p>
                </div>
                <button type="button" onclick="closeAllKpiPanels()" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                    Tutup ✕
                </button>
            </div>

            <div class="grid lg:grid-cols-2 gap-5">
                <div class="bg-surface/60 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/70">
                        <h3 class="font-display font-extrabold text-sm sm:text-base text-[#065F46]">
                            Riwayat Keputusan Mitra Toko
                        </h3>
                        <span class="font-mono-tech text-[11px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full">
                            {{ $verifiedMitraHistory->count() }} Akun
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                        @forelse($verifiedMitraHistory as $vm)
                            @php
                                $storeItem = $storesByOwner[(string) $vm->id] ?? null;
                                $stVal = strtolower(trim((string) ($vm->status ?? '')));
                                $verifiedTimestamp = $storeItem->updated_at ?? $vm->updated_at ?? $vm->created_at;
                                $badgeClass = match ($stVal) {
                                    'active' => 'bg-emerald-100 text-emerald-800',
                                    'suspended' => 'bg-amber-100 text-amber-900',
                                    default => 'bg-rose-100 text-rose-800',
                                };
                                $badgeLabel = match ($stVal) {
                                    'active' => 'Terverifikasi',
                                    'suspended' => 'Dibekukan',
                                    default => 'Ditolak',
                                };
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
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shrink-0 {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </div>
                                <div class="font-mono-tech text-[11px] text-slate-600 pt-1 border-t border-slate-100">
                                    Diputuskan: <strong class="text-ink">{{ $formatVerifiedTime($verifiedTimestamp) }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="p-5 text-center text-ink-muted text-xs bg-white rounded-xl border border-slate-200/70">
                                Belum ada riwayat keputusan Mitra Toko.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-surface/60 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/70">
                        <h3 class="font-display font-extrabold text-sm sm:text-base text-amber-800">
                            Riwayat Keputusan Kurir
                        </h3>
                        <span class="font-mono-tech text-[11px] font-extrabold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                            {{ $verifiedKurirHistory->count() }} Akun
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                        @forelse($verifiedKurirHistory as $vk)
                            @php
                                $stVal = strtolower(trim((string) ($vk->status ?? '')));
                                $verifiedTimestamp = $vk->updated_at ?? $vk->created_at;
                                $badgeClass = match ($stVal) {
                                    'active' => 'bg-emerald-100 text-emerald-800',
                                    'suspended' => 'bg-amber-100 text-amber-900',
                                    default => 'bg-rose-100 text-rose-800',
                                };
                                $badgeLabel = match ($stVal) {
                                    'active' => 'Terverifikasi',
                                    'suspended' => 'Dibekukan',
                                    default => 'Ditolak',
                                };
                            @endphp
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 space-y-1.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-ink truncate">{{ $vk->name }}</div>
                                        <div class="text-xs text-ink-muted truncate">{{ $vk->email }}{{ !empty($vk->phone) ? ' • ' . $vk->phone : '' }}</div>
                                    </div>
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shrink-0 {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </div>
                                <div class="font-mono-tech text-[11px] text-slate-600 pt-1 border-t border-slate-100">
                                    Diputuskan: <strong class="text-ink">{{ $formatVerifiedTime($verifiedTimestamp) }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="p-5 text-center text-ink-muted text-xs bg-white rounded-xl border border-slate-200/70">
                                Belum ada riwayat keputusan Kurir.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah Verifikasi: Pembekuan & Pembukaan Kembali Akun Mitra / Kurir -->
            @php
                $manageablePartnerAccounts = $mitraUsers->concat($kurirUsers)
                    ->filter(fn ($u) => in_array(strtolower(trim((string) ($u->status ?? ''))), ['active', 'suspended'], true))
                    ->values();
            @endphp
            <div class="pt-4 border-t border-slate-200/80 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-md">
                            Tindak Lanjut Laporan Customer
                        </span>
                        <h3 class="font-display font-extrabold text-sm sm:text-base text-ink mt-1">
                            Pembekuan & Pembukaan Kembali Akun Mitra / Kurir
                        </h3>
                    </div>
                    @if($reportsList->count() > 0)
                        <button type="button" onclick="openReportsFromHistory()" class="text-xs font-bold text-[#065F46] hover:underline cursor-pointer">
                            Lihat {{ $reportsList->count() }} Laporan Customer untuk Dianalisis →
                        </button>
                    @endif
                </div>

                @if($manageablePartnerAccounts->count() > 0)
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($manageablePartnerAccounts as $acc)
                            @php
                                $isMitraAcc = $isMitraRole($acc);
                                $accStore = $isMitraAcc ? ($storesByOwner[(string) $acc->id] ?? null) : null;
                                $accLabel = $acc->name . ($accStore ? ' (' . $accStore->name . ')' : ' (' . ($isMitraAcc ? 'Mitra' : 'Kurir') . ')');
                                $isSuspended = strtolower(trim((string) ($acc->status ?? ''))) === 'suspended';
                            @endphp
                            <div class="bg-surface border border-slate-200/90 rounded-xl p-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-bold text-xs sm:text-sm text-ink truncate">{{ $acc->name }}</div>
                                    <div class="text-[11px] text-ink-muted truncate">
                                        {{ strtoupper($isMitraAcc ? 'Mitra' : 'Kurir') }}{{ $accStore ? ' • ' . $accStore->name : '' }}
                                        @if($isSuspended)
                                            <span class="font-mono-tech font-bold text-amber-800">• DIBEKUKAN</span>
                                        @endif
                                    </div>
                                </div>
                                @if($isSuspended)
                                    <button
                                        type="button"
                                        onclick='openReopenModal({{ $acc->id }}, @json($accLabel))'
                                        class="shrink-0 bg-[#065F46] hover:bg-[#059669] text-white font-bold px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer"
                                    >
                                        Buka Kembali Akun
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        onclick='openFreezeModal({{ $acc->id }}, @json($accLabel))'
                                        class="shrink-0 bg-rose-600 hover:bg-rose-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs transition-colors cursor-pointer"
                                    >
                                        Non-aktifkan Akun
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 text-center text-xs text-ink-muted bg-surface rounded-xl border border-slate-200/70">
                        Belum ada akun Mitra atau Kurir yang dapat dikelola statusnya.
                    </div>
                @endif
            </div>
        </section>

        <!-- Panel 3: Daftar Laporan Masuk -->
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

        <!-- 1. PEMERIKSAAN PERSYARATAN & KEPUTUSAN VERIFIKASI / TOLAK: MITRA & KURIR -->
        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Pendaftaran & Persyaratan Mitra -->
            <section class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                            Persyaratan Mitra
                        </span>
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-2 tracking-tight">
                            Periksa & Putuskan Pendaftaran Mitra Toko
                        </h2>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
                        {{ $pendingMitra->count() }} Menunggu
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($pendingMitra as $pm)
                        @php $storeOwned = $storesByOwner[(string) $pm->id] ?? null; @endphp
                        <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-sm text-ink">{{ $pm->name }}</div>
                                    <div class="text-xs text-ink-muted">{{ $pm->email }}{{ !empty($pm->phone) ? ' • ' . $pm->phone : '' }}</div>
                                </div>
                                <span class="font-mono-tech text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                                    Menunggu Verifikasi
                                </span>
                            </div>

                            <div class="bg-white border border-slate-200/80 rounded-lg p-3 text-xs space-y-1 text-slate-700">
                                <div class="font-mono-tech text-[10px] font-bold uppercase text-[#065F46]">Data Persyaratan Gerai:</div>
                                <div><strong>Nama Gerai:</strong> {{ $storeOwned->name ?? '-' }}</div>
                                <div><strong>Alamat Gerai:</strong> {{ $storeOwned->address ?? '-' }}</div>
                                @if(!empty($storeOwned->landmark))
                                    <div><strong>Patokan:</strong> {{ $storeOwned->landmark }}</div>
                                @endif
                                @if(!empty($storeOwned->operating_hours))
                                    <div><strong>Jam Operasional:</strong> {{ $storeOwned->operating_hours }}</div>
                                @endif
                                @if(!empty($storeOwned->payout_account))
                                    <div><strong>Rekening / E-Wallet:</strong> {{ $storeOwned->payout_account }}</div>
                                @endif
                                @if(!empty($storeOwned->latitude) || !empty($storeOwned->longitude))
                                    <div class="font-mono-tech text-[11px] text-slate-600">
                                        <strong>Koordinat:</strong> {{ $storeOwned->latitude ?? '-' }}, {{ $storeOwned->longitude ?? '-' }}
                                    </div>
                                @endif
                                @php
                                    $rawKtp = $storeOwned->ktp_photo_path ?? ($storeOwned->ktp_photo ?? null);
                                    $rawStore = $storeOwned->store_photo_path ?? ($storeOwned->store_photo ?? null);
                                    $rawSelfie = $storeOwned->selfie_ktp_photo ?? ($storeOwned->selfie_ktp_photo_path ?? null);
                                @endphp
                                <div class="flex flex-wrap gap-3 pt-1">
                                    @if($url = $makeMediaUrl($rawKtp))
                                        <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Lihat KTP →</a>
                                    @endif
                                    @if($url = $makeMediaUrl($rawStore))
                                        <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Lihat Foto Gerai →</a>
                                    @endif
                                    @if($url = $makeMediaUrl($rawSelfie))
                                        <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Lihat Selfie KTP →</a>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <form action="{{ route('admin.users.status', $pm->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="bg-[#065F46] hover:bg-[#059669] text-white font-bold px-3.5 py-1.5 rounded-lg text-xs cursor-pointer">
                                        Verifikasi Mitra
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
                            Tidak ada pendaftaran Mitra Toko yang menunggu verifikasi saat ini.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Pendaftaran & Persyaratan Kurir -->
            <section class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                            Persyaratan Kurir
                        </span>
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-2 tracking-tight">
                            Periksa & Putuskan Pendaftaran Kurir
                        </h2>
                    </div>
                    <span class="font-mono-tech text-xs font-extrabold bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                        {{ $pendingKurir->count() }} Menunggu
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($pendingKurir as $pk)
                        @php
                            $courierInfo = $courierByUser[(string) $pk->id] ?? null;
                            $rawKurirKtp = $courierInfo->ktp_photo_path ?? ($courierInfo->ktp_photo ?? null);
                            $rawKurirSim = $courierInfo->sim_photo_path ?? ($courierInfo->sim_photo ?? null);
                            $rawKurirFormal = $courierInfo->formal_photo_path ?? ($courierInfo->formal_photo ?? ($courierInfo->selfie_photo ?? null));
                            $rawKurirSelfie = $courierInfo->selfie_ktp_photo_path ?? ($courierInfo->selfie_ktp_photo ?? null);
                        @endphp
                        <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-sm text-ink">{{ $pk->name }}</div>
                                    <div class="text-xs text-ink-muted">{{ $pk->email }}{{ !empty($pk->phone) ? ' • ' . $pk->phone : '' }}</div>
                                </div>
                                <span class="font-mono-tech text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                                    Menunggu Verifikasi
                                </span>
                            </div>

                            <div class="bg-white border border-slate-200/80 rounded-lg p-3 text-xs space-y-1.5 text-slate-700">
                                <div class="font-mono-tech text-[10px] font-bold uppercase text-amber-800">Data & Berkas Persyaratan Kurir:</div>
                                <div><strong>No. HP / WhatsApp:</strong> {{ $pk->phone ?? ($courierInfo->phone ?? '-') }}</div>
                                @if($courierInfo)
                                    <div><strong>Kendaraan:</strong> {{ $courierInfo->vehicle_type ?? '-' }} {{ !empty($courierInfo->vehicle_plate ?? ($courierInfo->plate_number ?? null)) ? '(' . ($courierInfo->vehicle_plate ?? $courierInfo->plate_number) . ')' : '' }}</div>
                                    @if(!empty($courierInfo->nik))
                                        <div class="font-mono-tech"><strong>NIK:</strong> {{ $courierInfo->nik }}</div>
                                    @endif
                                    @if(!empty($courierInfo->sim_number))
                                        <div class="font-mono-tech"><strong>No. SIM:</strong> {{ $courierInfo->sim_number }}</div>
                                    @endif
                                    @if(!empty($courierInfo->emergency_contact))
                                        <div><strong>Kontak Darurat:</strong> {{ $courierInfo->emergency_contact }}</div>
                                    @endif
                                    @if(!empty($courierInfo->address))
                                        <div><strong>Alamat:</strong> {{ $courierInfo->address }}</div>
                                    @endif

                                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                                        <div class="font-mono-tech text-[10px] font-bold uppercase text-[#065F46]">Berkas Foto Wajib Diperiksa:</div>
                                        <div class="flex flex-wrap gap-3">
                                            @if($url = $makeMediaUrl($rawKurirKtp))
                                                <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Foto KTP →</a>
                                            @endif
                                            @if($url = $makeMediaUrl($rawKurirSim))
                                                <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Foto SIM →</a>
                                            @endif
                                            @if($url = $makeMediaUrl($rawKurirFormal))
                                                <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Foto Diri / Formal →</a>
                                            @endif
                                            @if($url = $makeMediaUrl($rawKurirSelfie))
                                                <a href="{{ $url }}" target="_blank" class="font-bold text-[#059669] hover:underline">Selfie Pegang KTP →</a>
                                            @endif
                                        </div>

                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1">
                                            @foreach([
                                                ['label' => 'KTP', 'raw' => $rawKurirKtp],
                                                ['label' => 'SIM', 'raw' => $rawKurirSim],
                                                ['label' => 'Foto Diri', 'raw' => $rawKurirFormal],
                                                ['label' => 'Selfie KTP', 'raw' => $rawKurirSelfie],
                                            ] as $docItem)
                                                @php $thumbUrl = $makeMediaUrl($docItem['raw']); @endphp
                                                @if($thumbUrl)
                                                    <a href="{{ $thumbUrl }}" target="_blank" class="group block rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                                                        <img src="{{ $thumbUrl }}" alt="{{ $docItem['label'] }}" class="h-16 w-full object-cover group-hover:scale-105 transition-transform">
                                                        <span class="block text-[10px] font-bold text-center py-0.5 text-slate-700 bg-white">{{ $docItem['label'] }}</span>
                                                    </a>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="text-ink-muted">Terdaftar via akun Kurir (periksa profil & kontak sebelum memutuskan).</div>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <form action="{{ route('admin.users.status', $pk->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="bg-yellow-bright hover:brightness-105 text-[#064E3B] font-extrabold px-3.5 py-1.5 rounded-lg text-xs cursor-pointer">
                                        Verifikasi Kurir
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
                            Tidak ada pendaftaran Kurir yang menunggu verifikasi saat ini.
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

    <!-- Modal Konfirmasi Bekukan Akun (Ya / Tidak) -->
    <div id="freezeConfirmModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full border border-slate-200 shadow-xl p-6 space-y-4">
            <div class="space-y-1.5">
                <span class="font-mono-tech inline-block text-[10px] font-extrabold uppercase tracking-wider text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-md">
                    Konfirmasi Pembekuan Akun
                </span>
                <h3 class="font-display text-lg font-extrabold text-ink">
                    Anda yakin ingin bekukan akun?
                </h3>
                <p id="freezeTargetLabel" class="text-xs sm:text-sm font-bold text-[#065F46]"></p>
                <p class="text-xs text-ink-muted leading-relaxed">
                    Akun yang dibekukan akan dinonaktifkan sementara dari layanan platform setelah Anda menganalisis laporan customer.
                </p>
            </div>

            <form id="freezeAccountForm" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                @csrf
                <input type="hidden" name="status" value="suspended">
                <button
                    type="button"
                    onclick="closeFreezeModal()"
                    class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition-colors cursor-pointer"
                >
                    Tidak
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs sm:text-sm transition-colors cursor-pointer"
                >
                    Ya
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Buka Kembali Akun (Ya / Tidak) -->
    <div id="reopenConfirmModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full border border-slate-200 shadow-xl p-6 space-y-4">
            <div class="space-y-1.5">
                <span class="font-mono-tech inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#065F46] bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-md">
                    Konfirmasi Pembukaan Akun
                </span>
                <h3 class="font-display text-lg font-extrabold text-ink">
                    Anda yakin ingin membuka akun kembali?
                </h3>
                <p id="reopenTargetLabel" class="text-xs sm:text-sm font-bold text-[#065F46]"></p>
                <p class="text-xs text-ink-muted leading-relaxed">
                    Status akun akan diaktifkan kembali sehingga pemilik akun dapat masuk dan beroperasi normal di platform.
                </p>
            </div>

            <form id="reopenAccountForm" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                @csrf
                <input type="hidden" name="status" value="active">
                <button
                    type="button"
                    onclick="closeReopenModal()"
                    class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition-colors cursor-pointer"
                >
                    Tidak
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-[#065F46] hover:bg-[#059669] text-white font-extrabold text-xs sm:text-sm transition-colors cursor-pointer"
                >
                    Ya
                </button>
            </form>
        </div>
    </div>

    <script>
        const REGISTRATION_DATA = @json($registrationChartData);
        const STATUS_UPDATE_URL_TEMPLATE = @json(route('admin.users.status', ['userId' => '__USER_ID__']));
        const PERIOD_SUBTITLES = {
            daily: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 7 hari terakhir.',
            weekly: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 6 minggu terakhir.',
            monthly: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 12 bulan terakhir.',
            yearly: 'Menampilkan jumlah pendaftaran akun Mitra dan Kurir dalam 5 tahun terakhir.',
        };

        let registrationChartInstance = null;

        function openFreezeModal(userId, accountLabel) {
            const modal = document.getElementById('freezeConfirmModal');
            const form = document.getElementById('freezeAccountForm');
            const labelEl = document.getElementById('freezeTargetLabel');
            if (!modal || !form) return;

            form.action = STATUS_UPDATE_URL_TEMPLATE.replace('__USER_ID__', String(userId));
            if (labelEl) {
                labelEl.textContent = accountLabel || '';
            }
            modal.classList.remove('hidden');
        }

        function closeFreezeModal() {
            const modal = document.getElementById('freezeConfirmModal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function openReopenModal(userId, accountLabel) {
            const modal = document.getElementById('reopenConfirmModal');
            const form = document.getElementById('reopenAccountForm');
            const labelEl = document.getElementById('reopenTargetLabel');
            if (!modal || !form) return;

            form.action = STATUS_UPDATE_URL_TEMPLATE.replace('__USER_ID__', String(userId));
            if (labelEl) {
                labelEl.textContent = accountLabel || '';
            }
            modal.classList.remove('hidden');
        }

        function closeReopenModal() {
            const modal = document.getElementById('reopenConfirmModal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function openReportsFromHistory() {
            closeAllKpiPanels();
            const repPanel = document.getElementById('reportsPanel');
            if (repPanel) {
                repPanel.classList.remove('hidden');
                repPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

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
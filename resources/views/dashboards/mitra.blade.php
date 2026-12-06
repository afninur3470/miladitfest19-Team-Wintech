<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mitra — KitaPrint Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        @keyframes panelIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mitra-panel {
            animation: panelIn 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .period-btn.is-active {
            background-image: linear-gradient(135deg, #FEF08A 0%, #FBBF24 65%, #F59E0B 100%);
            color: #064E3B;
            font-weight: 800;
            box-shadow: 0 6px 16px -6px rgba(245, 158, 11, 0.55);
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
                    {{ auth()->user()->name }} • <span class="font-mono-tech ml-1">MITRA</span>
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
        $currentStore = $store ?? null;
        $isStoreOpen = !empty($currentStore->is_open);
        $ordersCollection = $orders ?? collect();
        $nonCodMethods = ['qris', 'dana', 'ovo', 'shopeepay'];
        $activeStatuses = ['pending', 'pending_payment', 'paid', 'process', 'processing', 'diproses', 'sudah_dijemput_kurir', 'sedang_diantar'];

        $resolvePrintAmount = function ($o): int {
            if (isset($o->print_only_amount) && is_numeric($o->print_only_amount)) {
                return max(0, (int) $o->print_only_amount);
            }
            if (isset($o->print_subtotal) && is_numeric($o->print_subtotal)) {
                return max(0, (int) $o->print_subtotal);
            }
            $total = isset($o->total_amount) && is_numeric($o->total_amount) ? (int) $o->total_amount : 0;
            $ongkir = isset($o->delivery_fee) && is_numeric($o->delivery_fee) ? (int) $o->delivery_fee : 0;
            return max(0, $total - $ongkir);
        };

        $isPendingRefundOrder = function ($o) use ($nonCodMethods): bool {
            if (strtolower((string) ($o->status ?? '')) !== 'rejected') {
                return false;
            }
            $payMethod = strtolower((string) ($o->payment_method ?? 'cod'));
            $isDigitalPaid = in_array($payMethod, $nonCodMethods, true) || !empty($o->payment_proof);
            $refundStatus = strtolower((string) ($o->refund_status_val ?? ($o->refund_status ?? 'waiting_refund')));

            return $isDigitalPaid && $refundStatus !== 'completed';
        };

        $activeOrders = $ordersCollection->filter(function ($o) use ($activeStatuses, $isPendingRefundOrder) {
            $status = strtolower((string) ($o->status ?? ''));
            return in_array($status, $activeStatuses, true) || $isPendingRefundOrder($o);
        });

        $historyOrders = $ordersCollection->filter(function ($o) use ($isPendingRefundOrder) {
            $status = strtolower((string) ($o->status ?? ''));
            if ($status === 'completed') {
                return true;
            }
            if ($status === 'rejected') {
                return !$isPendingRefundOrder($o);
            }
            return false;
        });

        $pricingsCollection = $pricings ?? collect();
        $reviewsCollection = $storeReviews ?? collect();
        $avgRatingValue = (float) ($averageStoreRating ?? ($currentStore->rating ?? 0));
        $payCfg = $paymentConfig ?? [
            'enabled' => ['cod', 'qris', 'dana', 'ovo', 'shopeepay'],
            'qris_info' => '',
            'qris_image' => '',
            'dana_number' => '',
            'ovo_number' => '',
            'shopeepay_number' => '',
        ];
        $enabledMethods = $payCfg['enabled'] ?? ['cod', 'qris', 'dana', 'ovo', 'shopeepay'];
        $paymentCatalog = [
            'cod' => 'COD (Bayar di Tempat / Gerai)',
            'qris' => 'QRIS',
            'dana' => 'E-Wallet — DANA',
            'ovo' => 'E-Wallet — OVO',
            'shopeepay' => 'E-Wallet — ShopeePay',
        ];
        $summary = $salesSummary ?? [
            'day' => 0,
            'week' => 0,
            'month' => 0,
            'year' => 0,
        ];
        $bindingPrices = [
            'staple' => ['label' => 'Staples', 'default' => $bindings['staple'] ?? 1000],
            'softcover' => ['label' => 'Jilid Softcover', 'default' => $bindings['softcover'] ?? 5000],
            'spiral' => ['label' => 'Jilid Spiral', 'default' => $bindings['spiral'] ?? 7000],
            'hardcover' => ['label' => 'Jilid Hardcover', 'default' => $bindings['hardcover'] ?? 15000],
        ];
        $salesChartPayload = $salesChart ?? [
            'day' => ['label' => 'Hari Ini (Per 3 Jam)', 'labels' => ['00:00', '03:00', '06:00', '09:00', '12:00', '15:00', '18:00', '21:00'], 'values' => [0, 0, 0, 0, 0, 0, 0, 0]],
            'week' => ['label' => '7 Hari Terakhir', 'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'], 'values' => [0, 0, 0, 0, 0, 0, 0]],
            'month' => ['label' => '30 Hari Terakhir (Per Pekan)', 'labels' => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'], 'values' => [0, 0, 0, 0]],
            'year' => ['label' => '12 Bulan Terakhir', 'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], 'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]],
        ];
    @endphp

    <!-- Hero Banner -->
    <header class="bg-gradient-to-br from-[#064E3B] via-[#059669] to-[#14B8A6] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-16">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 bg-yellow-bright text-[#064E3B] font-mono-tech text-[11px] font-extrabold px-3 py-1 rounded-full shadow-2xs">
                        <span>DASBOR MITRA</span>
                        <span>•</span>
                        <span>PRODUKSI & PENDAPATAN GERAI</span>
                    </div>
                    <h1 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight">
                        {{ $currentStore->name ?? 'Gerai Fotokopi Mitra' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-50/95 max-w-2xl">
                        Kelola toko, gambar QRIS & nomor pembayaran, tarif cetak, konfirmasi pesanan masuk, lihat riwayat & ulasan customer, dan pantau total pendapatan print gerai.
                    </p>
                </div>

                @if($currentStore)
                    <form action="{{ route('mitra.store.toggle') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="h-11 inline-flex items-center gap-3 pl-4 pr-2 rounded-xl bg-white text-[#064E3B] shadow-md ring-1 ring-black/5 hover:bg-emerald-50 active:scale-[0.98] transition-all cursor-pointer">
                            <span class="flex items-center gap-2 text-xs sm:text-sm font-extrabold">
                                <span class="w-2.5 h-2.5 rounded-full {{ $isStoreOpen ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                <span>{{ $isStoreOpen ? 'Toko Buka' : 'Toko Tutup' }}</span>
                            </span>
                            <span class="font-mono-tech text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg bg-yellow-bright text-[#064E3B]">
                                {{ $isStoreOpen ? 'Tutup' : 'Buka' }}
                            </span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-14 space-y-6">

        <!-- 1 Baris Rapi: Profil & Kelola Toko + 3 Kartu Aksi Utama -->
        <div class="grid lg:grid-cols-12 gap-5 items-stretch">
            <button type="button" onclick="openMitraMenu('toko')" class="lg:col-span-4 text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/60 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center gap-4 cursor-pointer">
                <div class="w-16 h-16 rounded-2xl bg-yellow-bright text-[#064E3B] font-display font-extrabold text-xl flex items-center justify-center shrink-0 shadow-2xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2 py-0.5 rounded-md">
                            Kelola Toko & Harga
                        </span>
                        @if($currentStore)
                            <span class="font-mono-tech text-[10px] font-extrabold px-2 py-0.5 rounded-md {{ $isStoreOpen ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                {{ $isStoreOpen ? 'BUKA' : 'TUTUP' }}
                            </span>
                        @endif
                    </div>
                    <h2 class="font-display font-extrabold text-base sm:text-lg text-ink truncate mt-1">
                        {{ auth()->user()->name }}
                    </h2>
                    <p class="text-xs text-ink-muted truncate">
                        {{ $currentStore->address ?? 'Alamat gerai belum diatur' }}
                    </p>
                </div>
            </button>

            <div class="lg:col-span-8 grid sm:grid-cols-3 gap-4">
                <button type="button" onclick="openMitraMenu('cetak')" class="text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/60 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-3 cursor-pointer">
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-[#065F46] truncate">Antrean Cetak</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">
                            {{ $activeOrders->count() }}
                        </div>
                        <div class="mt-1.5 text-xs font-semibold text-amber-700 truncate">
                            Konfirmasi cetak →
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                        <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                            <rect x="6" y="14" width="12" height="7" rx="1" />
                        </svg>
                    </div>
                </button>

                <button type="button" onclick="openMitraMenu('riwayat')" class="text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/60 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-3 cursor-pointer">
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-[#065F46] truncate">Riwayat Pesanan</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">
                            {{ $historyOrders->count() }}
                        </div>
                        <div class="mt-1.5 text-xs font-semibold text-amber-700 truncate">
                            Lihat riwayat →
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                        <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                            <path d="M9 12h6M9 16h4" stroke-linecap="round" />
                        </svg>
                    </div>
                </button>

                <button type="button" onclick="openMitraMenu('ulasan')" class="text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/60 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-3 cursor-pointer">
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-[#065F46] truncate">Rating & Ulasan</div>
                        <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1 flex items-center gap-1.5">
                            <span class="text-amber-500">★</span>
                            <span>{{ number_format($avgRatingValue, 1) }}</span>
                        </div>
                        <div class="mt-1.5 text-xs font-semibold text-amber-700 truncate">
                            {{ $reviewsCollection->count() }} ulasan masuk →
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs font-mono-tech font-extrabold text-lg">
                        ★
                    </div>
                </button>
            </div>
        </div>

        <!-- Alerts -->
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

        <!-- CABANG 1: KELOLA TOKO & HARGA -->
        <section id="panel-toko" class="mitra-panel bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-6">
            <div class="pb-3 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Kelola Toko & Harga
                    </span>
                    <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                        Atur Status Buka/Tutup, Tarif A4/A5 (B/W & Warna), Jilid & Tujuan Pembayaran
                    </h2>
                </div>
            </div>

            <div class="bg-amber-50/60 border border-amber-300/80 rounded-2xl p-4 sm:p-5 space-y-4">
                <div>
                    <h3 class="font-display font-extrabold text-sm text-[#064E3B]">Metode Pembayaran, Gambar QRIS & Nomor Tujuan Gerai</h3>
                    <p class="text-xs text-ink-muted mt-0.5">
                        Centang metode pembayaran yang aktif, unggah gambar QRIS gerai, serta isi nomor tujuan DANA/OVO/ShopeePay untuk customer.
                    </p>
                </div>

                <form action="{{ route('mitra.payment-methods.save') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                        @foreach($paymentCatalog as $code => $label)
                            @php $checked = in_array($code, $enabledMethods, true); @endphp
                            <label class="flex items-center gap-2 bg-white border border-slate-200 hover:border-[#059669] rounded-xl px-3 py-2.5 text-xs font-bold text-ink cursor-pointer transition-colors">
                                <input
                                    type="checkbox"
                                    name="payment_methods[]"
                                    value="{{ $code }}"
                                    @checked($checked)
                                    class="w-4 h-4 accent-[#065F46] rounded"
                                >
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3.5 pt-1">
                        <div>
                            <label class="font-mono-tech block text-[10px] font-bold uppercase text-slate-600 mb-1">Nomor DANA</label>
                            <input type="text" name="dana_number" value="{{ $payCfg['dana_number'] ?? '' }}" placeholder="0812xxxxxxxx (a.n. Gerai)" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3 py-2 text-xs font-mono-tech outline-none">
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[10px] font-bold uppercase text-slate-600 mb-1">Nomor OVO</label>
                            <input type="text" name="ovo_number" value="{{ $payCfg['ovo_number'] ?? '' }}" placeholder="0812xxxxxxxx (a.n. Gerai)" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3 py-2 text-xs font-mono-tech outline-none">
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[10px] font-bold uppercase text-slate-600 mb-1">Nomor ShopeePay</label>
                            <input type="text" name="shopeepay_number" value="{{ $payCfg['shopeepay_number'] ?? '' }}" placeholder="0812xxxxxxxx (a.n. Gerai)" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3 py-2 text-xs font-mono-tech outline-none">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-12 gap-4 items-center bg-white border border-slate-200/80 rounded-xl p-3.5">
                        <div class="md:col-span-5 space-y-1">
                            <label class="font-mono-tech block text-[10px] font-bold uppercase text-slate-600">Upload Gambar QRIS Gerai (JPG/PNG/WEBP)</label>
                            <input type="file" name="qris_image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yellow-bright file:text-[#064E3B] hover:file:brightness-105 cursor-pointer">
                        </div>

                        <div class="md:col-span-5 space-y-1">
                            <label class="font-mono-tech block text-[10px] font-bold uppercase text-slate-600">Keterangan / Nama Merchant QRIS</label>
                            <input type="text" name="qris_info" value="{{ $payCfg['qris_info'] ?? '' }}" placeholder="Contoh: QRIS Gerai Fotokopi" class="w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3 py-2 text-xs outline-none">
                        </div>

                        <div class="md:col-span-2 flex flex-col items-center justify-center">
                            @if(!empty($payCfg['qris_image']))
                                <a href="{{ $payCfg['qris_image'] }}" target="_blank" class="block">
                                    <img
                                        src="{{ $payCfg['qris_image'] }}"
                                        alt="QRIS Gerai"
                                        onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='{{ asset('storage/qris/' . basename(parse_url($payCfg['qris_image'], PHP_URL_PATH) ?? '')) }}';}"
                                        class="w-16 h-16 object-cover rounded-lg border border-slate-200"
                                    >
                                </a>
                                <span class="text-[10px] font-bold text-[#059669] mt-1">QRIS Aktif</span>
                            @else
                                <div class="w-16 h-16 rounded-lg border border-dashed border-slate-300 bg-surface flex items-center justify-center text-[10px] text-ink-muted text-center px-1">
                                    Belum ada QRIS
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] font-extrabold px-4 py-2 rounded-xl text-xs shadow-2xs transition-all cursor-pointer">
                            Simpan Pembayaran & QRIS
                        </button>
                    </div>
                </form>
            </div>

            <form id="pricingSaveForm" action="{{ route('mitra.pricing.save') }}" method="POST" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @csrf
                <div>
                    <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Ukuran Kertas</label>
                    <select name="paper_size" id="pricingPaperSelect" class="w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none">
                        <option value="A4">A4</option>
                        <option value="A5">A5</option>
                        <option value="F4">F4</option>
                    </select>
                </div>
                <div>
                    <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Mode Warna</label>
                    <select name="color_mode" id="pricingColorSelect" class="w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none">
                        <option value="bw">B/W (Hitam Putih)</option>
                        <option value="color">Warna (Full Color)</option>
                    </select>
                </div>
                <div>
                    <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Sisi Cetak</label>
                    <select name="print_side" id="pricingSideSelect" class="w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none">
                        <option value="single">1 Sisi</option>
                        <option value="double">2 Sisi (Bolak-Balik)</option>
                    </select>
                </div>
                <div>
                    <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tarif Cetak / Hal (Rp)</label>
                    <input type="number" name="price_per_page" id="pricingAmountInput" min="100" value="500" required class="font-mono-tech w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2.5 text-sm outline-none">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full min-h-[42px] bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] font-extrabold py-2.5 px-4 rounded-xl text-sm shadow-2xs transition-all cursor-pointer">
                        Simpan Tarif
                    </button>
                </div>
            </form>

            <div class="grid md:grid-cols-2 gap-4 pt-2">
                <div class="bg-surface rounded-xl p-4 border border-slate-200/80 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-display font-extrabold text-sm text-[#065F46]">Daftar Tarif Kertas Aktif</h3>
                        <span class="font-mono-tech text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded">
                            Klik untuk ubah
                        </span>
                    </div>
                    @forelse ($pricingsCollection as $price)
                        <button
                            type="button"
                            onclick="fillPricingForm('{{ $price->paper_size }}', '{{ $price->color_mode }}', '{{ $price->print_side }}', {{ (int) $price->price_per_page }})"
                            class="w-full text-left flex items-center justify-between gap-2 bg-white hover:bg-amber-50/70 px-3.5 py-2 rounded-lg border border-slate-200/70 hover:border-amber-300 text-xs transition-colors cursor-pointer"
                        >
                            <span class="font-semibold text-ink">
                                {{ $price->paper_size }} • {{ $price->color_mode === 'bw' ? 'B/W (Hitam Putih)' : 'Warna' }} ({{ $price->print_side === 'single' ? '1 Sisi' : '2 Sisi' }})
                            </span>
                            <span class="font-mono-tech font-bold text-[#065F46] shrink-0">
                                Rp{{ number_format($price->price_per_page, 0, ',', '.') }}/hal →
                            </span>
                        </button>
                    @empty
                        <p class="text-xs text-ink-muted">Belum ada tarif tersimpan. Gunakan form di atas untuk mengatur tarif A4/A5 B/W dan Warna.</p>
                    @endforelse
                </div>

                <div class="bg-surface rounded-xl p-4 border border-slate-200/80 space-y-3">
                    <h3 class="font-display font-extrabold text-sm text-[#065F46]">Standar Tarif Jilid Gerai</h3>
                    <form action="{{ route('mitra.binding.save') }}" method="POST" class="space-y-2 text-xs">
                        @csrf
                        @foreach ($bindingPrices as $key => $item)
                            <div class="flex items-center justify-between gap-3 bg-white px-3.5 py-2 rounded-lg border border-slate-200/70">
                                <label for="binding_{{ $key }}" class="font-medium text-ink">{{ $item['label'] }}</label>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="font-mono-tech text-slate-500">Rp</span>
                                    <input
                                        type="number"
                                        id="binding_{{ $key }}"
                                        name="bindings[{{ $key }}]"
                                        value="{{ $item['default'] }}"
                                        min="0"
                                        step="500"
                                        required
                                        class="font-mono-tech font-bold text-[#065F46] w-24 text-right bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-md px-2 py-1 outline-none"
                                    >
                                </div>
                            </div>
                        @endforeach

                        <button type="submit" class="w-full mt-2 bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] font-extrabold py-2 px-3 rounded-xl text-xs shadow-2xs transition-all cursor-pointer">
                            Simpan Tarif Jilid
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- CABANG 2: ANTREAN CETAK & PESANAN AKTIF (TERMASUK PESANAN DITOLAK YANG BELUM REFUND) -->
        <section id="panel-cetak" class="mitra-panel hidden bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="pb-3 border-b border-slate-100">
                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-surface-muted px-2.5 py-1 rounded-md">
                    Antrean Cetak & Pesanan Aktif
                </span>
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                    Konfirmasi Pesanan Masuk, Unduh PDF & Penyelesaian Refund
                </h2>
                <p class="text-xs text-ink-muted mt-0.5">
                    Pendapatan yang masuk ke toko hanya dari nilai cetak (tanpa ongkir kurir). Pesanan yang ditolak dan belum selesai refund tetap berada di sini sampai refund selesai.
                </p>
            </div>

            <div class="space-y-3">
                @forelse ($activeOrders as $order)
                    @php
                        $paymentMethod = strtolower((string) ($order->payment_method ?? 'cod'));
                        $isQueueOrder = in_array(strtolower((string) $order->status), ['pending', 'pending_payment', 'paid'], true);
                        $isWaitingRefund = $isPendingRefundOrder($order);
                        $rejectMsgs = $order->reject_messages ?? collect();
                        $printOnlyValue = $resolvePrintAmount($order);
                        $responseDeadlineIso = $order->response_deadline_iso ?? (
                            !empty($order->created_at)
                                ? \Illuminate\Support\Carbon::parse($order->created_at)->addMinutes(10)->toIso8601String()
                                : null
                        );
                    @endphp
                    <div class="bg-surface border {{ $isWaitingRefund ? 'border-rose-300' : 'border-slate-200/90' }} rounded-xl p-4 space-y-3">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech font-bold text-[#065F46]">{{ $order->order_code }}</span>
                                    <span class="text-xs font-semibold text-ink">• {{ $order->customer_name ?? 'Konsumen' }}</span>
                                    <span class="text-[11px] font-semibold text-ink-muted">
                                        ({{ ($order->delivery_type ?? 'self_pickup') === 'courier' ? 'Serah Terima Kurir' : 'Pemesan Self-Pick' }})
                                    </span>
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-white border border-slate-200 text-slate-700 px-2 py-0.5 rounded">
                                        {{ strtoupper($order->payment_method ?? 'COD') }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-xs">
                                    <span class="font-mono-tech font-bold text-ink">
                                        Pendapatan Cetak: Rp{{ number_format($printOnlyValue, 0, ',', '.') }}
                                    </span>
                                    @if(!empty($order->file_path))
                                        @if(!empty($order->pdf_expired))
                                            <span class="font-mono-tech text-[11px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded">
                                                🔒 PDF Terkunci (> 10 Menit)
                                            </span>
                                        @else
                                            <a href="{{ route('mitra.orders.document', $order->id) }}" target="_blank" class="font-bold text-[#059669] hover:underline">
                                                Unduh PDF ({{ $order->original_filename ?? 'Dokumen' }}) ↓
                                            </a>
                                        @endif
                                    @endif
                                    @if(!empty($order->payment_proof_url))
                                        <a href="{{ $order->payment_proof_url }}" target="_blank" class="font-bold text-amber-700 hover:underline">
                                            Lihat Bukti Bayar →
                                        </a>
                                    @endif
                                </div>

                                @if($isQueueOrder && !empty($responseDeadlineIso))
                                    <div class="text-[11px] font-mono-tech font-bold text-amber-800" data-response-deadline="{{ $responseDeadlineIso }}">
                                        Batas respon toko: 10 menit sejak pesanan masuk
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if($isWaitingRefund)
                                    <span class="font-mono-tech inline-block bg-rose-100 text-rose-800 px-2.5 py-1 rounded-full text-xs font-extrabold uppercase">
                                        Ditolak • Menunggu Refund
                                    </span>
                                    <button type="button" onclick="toggleCancelChat('cancelChat-{{ $order->id }}')" class="bg-white hover:bg-rose-50 border border-rose-300 text-rose-700 px-3 py-1.5 rounded-lg text-xs font-extrabold transition-colors cursor-pointer">
                                        💬 Room Chat Refund
                                    </button>
                                @else
                                    <span class="font-mono-tech inline-block bg-yellow-bright text-[#064E3B] px-2.5 py-1 rounded-full text-xs font-extrabold uppercase">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                @endif

                                @if($isQueueOrder)
                                    <div class="flex items-center gap-1.5">
                                        <form action="{{ route('mitra.orders.confirm', $order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" name="action" value="accept" class="bg-[#065F46] hover:bg-[#059669] text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer">
                                                Terima
                                            </button>
                                        </form>
                                        <button
                                            type="button"
                                            onclick="openRejectReasonModal('{{ route('mitra.orders.confirm', $order->id) }}', '{{ $order->order_code }}', '{{ strtoupper($paymentMethod) }}')"
                                            class="bg-rose-600 hover:bg-rose-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer"
                                        >
                                            Tolak
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($isWaitingRefund)
                            <div id="cancelChat-{{ $order->id }}" class="hidden bg-white border border-rose-200 rounded-2xl overflow-hidden shadow-xs">
                                <div class="px-4 py-3 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-full bg-yellow-bright text-[#064E3B] font-mono-tech text-xs font-extrabold flex items-center justify-center">
                                            MT
                                        </span>
                                        <div>
                                            <div class="font-display font-extrabold text-xs sm:text-sm">
                                                Room Chat Refund Mitra • <span class="font-mono-tech">{{ $order->order_code }}</span>
                                            </div>
                                            <div class="text-[11px] text-emerald-100">
                                                Pesanan tetap di Antrean Aktif sampai toko klik tombol Dana Refund Sudah Selesai
                                            </div>
                                        </div>
                                    </div>

                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase text-[#064E3B] bg-yellow-bright px-3 py-1 rounded-full">
                                        Menunggu Refund Selesai
                                    </span>
                                </div>

                                <div class="p-4 bg-[#F8FAFC] space-y-3 max-h-64 overflow-y-auto text-xs">
                                    @forelse($rejectMsgs as $msg)
                                        @php $isFromStore = in_array($msg->sender_role, ['mitra', 'system'], true); @endphp
                                        <div class="flex flex-col {{ $isFromStore ? 'items-end' : 'items-start' }}">
                                            <span class="font-mono-tech text-[10px] font-bold text-slate-500 mb-1 px-1">
                                                {{ $msg->sender_role === 'system' ? 'Sistem' : ($isFromStore ? 'Anda (Toko)' : 'Customer (' . ($order->customer_name ?? 'Pemesan') . ')') }}
                                            </span>
                                            <div class="max-w-[85%] sm:max-w-[75%] px-3.5 py-2.5 rounded-2xl whitespace-pre-line leading-relaxed shadow-2xs {{ $isFromStore ? 'bg-[#065F46] text-white rounded-tr-sm font-medium' : 'bg-white border border-amber-300 text-slate-800 rounded-tl-sm font-semibold' }}">
                                                {{ $msg->message }}
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-xs text-ink-muted text-center py-3">
                                            Belum ada pesan pembatalan tercatat.
                                        </div>
                                    @endforelse
                                </div>

                                <div class="p-3.5 bg-white border-t border-slate-200 space-y-2.5">
                                    <form action="{{ route('mitra.orders.reject-message', $order->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                        @csrf
                                        <textarea name="message" rows="2" required placeholder="Kirim pesan ke customer (misal: konfirmasi nomor refund)..." class="flex-1 bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3 py-2 text-xs outline-none"></textarea>
                                        <button type="submit" class="bg-[#065F46] hover:bg-[#059669] text-white px-4 py-2 rounded-xl text-xs font-bold shrink-0 cursor-pointer">
                                            Kirim Pesan
                                        </button>
                                    </form>

                                    <form action="{{ route('mitra.orders.refund-complete', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-yellow-bright hover:brightness-105 text-[#064E3B] px-4 py-2.5 rounded-xl text-xs font-extrabold cursor-pointer">
                                            Dana Refund Sudah Selesai — Pindahkan ke Riwayat
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Tidak ada pesanan aktif saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- CABANG 3: RIWAYAT PESANAN (HANYA COMPLETED & REJECTED YANG SUDAH SELESAI REFUND) -->
        <section id="panel-riwayat" class="mitra-panel hidden bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="pb-3 border-b border-slate-100">
                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                    Riwayat Pesanan
                </span>
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                    Riwayat Pesanan Selesai & Ditolak (Refund Tuntas)
                </h2>
                <p class="text-xs text-ink-muted mt-0.5">
                    Berisi pesanan selesai serta pesanan ditolak yang pengembalian dananya sudah dikonfirmasi selesai oleh toko.
                </p>
            </div>

            <div class="space-y-3">
                @forelse ($historyOrders as $order)
                    @php
                        $rejectMsgs = $order->reject_messages ?? collect();
                        $printOnlyValue = $resolvePrintAmount($order);
                    @endphp
                    <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-3">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech font-bold text-[#065F46]">{{ $order->order_code }}</span>
                                    <span class="text-xs font-semibold text-ink">• {{ $order->customer_name ?? 'Konsumen' }}</span>
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-white border border-slate-200 text-slate-700 px-2 py-0.5 rounded">
                                        {{ strtoupper($order->payment_method ?? 'COD') }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-xs">
                                    <span class="font-mono-tech font-bold text-ink">
                                        Pendapatan Cetak: Rp{{ number_format($printOnlyValue, 0, ',', '.') }}
                                    </span>
                                    @if(!empty($order->file_path))
                                        @if(!empty($order->pdf_expired))
                                            <span class="font-mono-tech text-[11px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded">
                                                🔒 PDF Terkunci (> 10 Menit)
                                            </span>
                                        @else
                                            <a href="{{ route('mitra.orders.document', $order->id) }}" target="_blank" class="font-bold text-[#059669] hover:underline">
                                                Unduh PDF ({{ $order->original_filename ?? 'Dokumen' }}) ↓
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono-tech inline-block px-2.5 py-1 rounded-full text-xs font-extrabold uppercase {{ $order->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-yellow-bright text-[#064E3B]' }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>

                                @if($order->status === 'rejected')
                                    <button type="button" onclick="toggleCancelChat('cancelChat-{{ $order->id }}')" class="bg-white hover:bg-rose-50 border border-rose-300 text-rose-700 px-3 py-1.5 rounded-lg text-xs font-extrabold transition-colors cursor-pointer">
                                        💬 Lihat Arsip Pembatalan
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if($order->status === 'rejected')
                            <div id="cancelChat-{{ $order->id }}" class="hidden bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
                                <div class="px-4 py-3 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-full bg-yellow-bright text-[#064E3B] font-mono-tech text-xs font-extrabold flex items-center justify-center">
                                            MT
                                        </span>
                                        <div>
                                            <div class="font-display font-extrabold text-xs sm:text-sm">
                                                Arsip Pembatalan • <span class="font-mono-tech">{{ $order->order_code }}</span>
                                            </div>
                                            <div class="text-[11px] text-emerald-100">
                                                Proses selesai • Sesi room chat telah berakhir
                                            </div>
                                        </div>
                                    </div>

                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-white/20 text-white px-2.5 py-1 rounded-full">
                                        Sesi Berakhir
                                    </span>
                                </div>

                                <div class="p-4 bg-[#F8FAFC] space-y-3 max-h-60 overflow-y-auto text-xs">
                                    @forelse($rejectMsgs as $msg)
                                        @php $isFromStore = in_array($msg->sender_role, ['mitra', 'system'], true); @endphp
                                        <div class="flex flex-col {{ $isFromStore ? 'items-end' : 'items-start' }}">
                                            <span class="font-mono-tech text-[10px] font-bold text-slate-500 mb-1 px-1">
                                                {{ $msg->sender_role === 'system' ? 'Sistem' : ($isFromStore ? 'Anda (Toko)' : 'Customer (' . ($order->customer_name ?? 'Pemesan') . ')') }}
                                            </span>
                                            <div class="max-w-[85%] sm:max-w-[75%] px-3.5 py-2.5 rounded-2xl whitespace-pre-line leading-relaxed shadow-2xs {{ $isFromStore ? 'bg-[#065F46] text-white rounded-tr-sm font-medium' : 'bg-white border border-amber-300 text-slate-800 rounded-tl-sm font-semibold' }}">
                                                {{ $msg->message }}
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-xs text-ink-muted text-center py-3">
                                            Belum ada pesan pembatalan tercatat.
                                        </div>
                                    @endforelse
                                </div>

                                <div class="px-4 py-3 bg-emerald-50 border-t border-emerald-200 text-xs font-bold text-[#065F46]">
                                    Dana refund telah diselesaikan. Sesi room chat telah berakhir.
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada riwayat pesanan.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- CABANG 4: RATING & ULASAN CUSTOMER UNTUK TOKO -->
        <section id="panel-ulasan" class="mitra-panel hidden bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="pb-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Rating & Ulasan Customer
                    </span>
                    <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                        Semua Rating Bintang & Ulasan Masuk Toko
                    </h2>
                    <p class="text-xs text-ink-muted mt-0.5">
                        Nilai rating ini otomatis dihitung ke rating bintang toko pada katalog customer.
                    </p>
                </div>
                <div class="bg-surface border border-amber-300/80 rounded-xl px-4 py-2.5 text-right">
                    <div class="font-mono-tech text-[10px] font-bold uppercase text-[#065F46]">Rating Katalog Saat Ini</div>
                    <div class="font-mono-tech text-lg font-extrabold text-amber-600">
                        ★ {{ number_format($avgRatingValue, 2) }} / 5.00
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                @forelse ($reviewsCollection as $rev)
                    <div class="bg-surface border border-slate-200/90 rounded-xl p-4 space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-display font-extrabold text-sm text-ink">{{ $rev->customer_name ?? 'Konsumen' }}</span>
                                @if(!empty($rev->order_code))
                                    <span class="font-mono-tech text-[11px] font-bold text-[#065F46] bg-white border border-slate-200 px-2 py-0.5 rounded">
                                        {{ $rev->order_code }}
                                    </span>
                                @endif
                            </div>
                            <span class="font-mono-tech text-xs font-extrabold text-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full">
                                {{ str_repeat('★', (int) ($rev->rating ?? 5)) }}{{ str_repeat('☆', max(0, 5 - (int) ($rev->rating ?? 5))) }} ({{ (int) ($rev->rating ?? 5) }}/5)
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            {{ $rev->comment ?: 'Tidak ada catatan ulasan tertulis.' }}
                        </p>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada rating dan ulasan dari customer untuk toko ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- TOTAL PENDAPATAN PENJUALAN & GRAFIK DI BAGIAN BAWAH -->
        <section id="salesAnalyticsSection" class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Total Pendapatan Print
                    </span>
                    <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                        Ringkasan & Grafik Pendapatan Print Gerai (Tanpa Ongkir)
                    </h2>
                    <p id="salesPeriodSubtitle" class="text-xs text-ink-muted mt-0.5">
                        Akumulasi pendapatan cetak gerai per hari, minggu, bulan, dan tahun (ongkir kurir tidak dihitung).
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full md:w-auto">
                    <button type="button" data-period="day" onclick="changeSalesPeriod('day')" class="period-btn is-active min-h-[36px] px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-surface transition-all cursor-pointer">
                        Sehari
                    </button>
                    <button type="button" data-period="week" onclick="changeSalesPeriod('week')" class="period-btn min-h-[36px] px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-surface transition-all cursor-pointer">
                        Seminggu
                    </button>
                    <button type="button" data-period="month" onclick="changeSalesPeriod('month')" class="period-btn min-h-[36px] px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-surface transition-all cursor-pointer">
                        Sebulan
                    </button>
                    <button type="button" data-period="year" onclick="changeSalesPeriod('year')" class="period-btn min-h-[36px] px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-surface transition-all cursor-pointer">
                        Pertahun
                    </button>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-surface rounded-xl p-4 border border-slate-200/80">
                    <div class="text-xs font-semibold text-ink-muted">Total Print Hari Ini</div>
                    <div class="font-mono-tech text-lg sm:text-xl font-extrabold text-[#065F46] mt-1">
                        Rp{{ number_format($summary['day'], 0, ',', '.') }}
                    </div>
                </div>
                <div class="bg-surface rounded-xl p-4 border border-slate-200/80">
                    <div class="text-xs font-semibold text-ink-muted">Total Print 7 Hari</div>
                    <div class="font-mono-tech text-lg sm:text-xl font-extrabold text-[#065F46] mt-1">
                        Rp{{ number_format($summary['week'], 0, ',', '.') }}
                    </div>
                </div>
                <div class="bg-surface rounded-xl p-4 border border-slate-200/80">
                    <div class="text-xs font-semibold text-ink-muted">Total Print 30 Hari</div>
                    <div class="font-mono-tech text-lg sm:text-xl font-extrabold text-[#065F46] mt-1">
                        Rp{{ number_format($summary['month'], 0, ',', '.') }}
                    </div>
                </div>
                <div class="bg-gradient-to-br from-amber-50/90 to-surface-muted/70 rounded-xl p-4 border border-amber-300">
                    <div class="text-xs font-bold text-[#064E3B]">Total Print Tahun Ini</div>
                    <div class="font-mono-tech text-lg sm:text-xl font-extrabold text-ink mt-1">
                        Rp{{ number_format($summary['year'], 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="bg-surface rounded-xl p-4 border border-slate-200/80 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold text-ink-muted">Total Print Periode Terpilih</div>
                        <div id="salesPeriodTotal" class="font-mono-tech text-xl sm:text-2xl font-extrabold text-[#065F46] mt-0.5">
                            Rp0
                        </div>
                    </div>
                    <span id="salesPeriodBadge" class="font-mono-tech text-[11px] font-bold bg-yellow-bright text-[#064E3B] px-2.5 py-1 rounded-full shrink-0">
                        SEHARI
                    </span>
                </div>

                <div class="bg-surface rounded-xl p-4 border border-slate-200/80 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold text-ink-muted">Rata-Rata per Titik Waktu</div>
                        <div id="salesPeriodAvg" class="font-mono-tech text-xl sm:text-2xl font-extrabold text-ink mt-0.5">
                            Rp0
                        </div>
                    </div>
                    <span class="font-mono-tech text-[11px] font-bold bg-surface-muted text-[#065F46] px-2.5 py-1 rounded-full shrink-0">
                        RUPIAH (IDR)
                    </span>
                </div>
            </div>

            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="salesChartCanvas"></canvas>
            </div>
        </section>

    </main>

    <!-- MODAL PILIHAN ALASAN PENOLAKAN PESANAN -->
    <div id="rejectReasonModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex items-center justify-between">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider bg-yellow-bright text-[#064E3B] px-2 py-0.5 rounded">
                        Tolak Pesanan
                    </span>
                    <h3 class="font-display font-extrabold text-base mt-1">
                        Pilih Alasan Penolakan <span id="rejectModalOrderCode" class="font-mono-tech"></span>
                    </h3>
                </div>
                <button type="button" onclick="closeRejectReasonModal()" class="text-white/80 hover:text-white text-lg font-bold px-2 cursor-pointer">✕</button>
            </div>

            <form id="rejectReasonForm" action="" method="POST" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="action" value="reject">

                <div class="space-y-2">
                    <label class="flex items-center gap-2.5 bg-surface border border-slate-200 hover:border-[#059669] rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-ink cursor-pointer">
                        <input type="radio" name="reject_reason" value="Toko sedang ramai" checked onchange="toggleCustomRejectInput()" class="w-4 h-4 accent-[#065F46]">
                        <span>Toko sedang ramai</span>
                    </label>
                    <label class="flex items-center gap-2.5 bg-surface border border-slate-200 hover:border-[#059669] rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-ink cursor-pointer">
                        <input type="radio" name="reject_reason" value="Listrik padam" onchange="toggleCustomRejectInput()" class="w-4 h-4 accent-[#065F46]">
                        <span>Listrik padam</span>
                    </label>
                    <label class="flex items-center gap-2.5 bg-surface border border-slate-200 hover:border-[#059669] rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-ink cursor-pointer">
                        <input type="radio" name="reject_reason" value="Printer rusak" onchange="toggleCustomRejectInput()" class="w-4 h-4 accent-[#065F46]">
                        <span>Printer rusak</span>
                    </label>
                    <label class="flex items-center gap-2.5 bg-surface border border-slate-200 hover:border-[#059669] rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-ink cursor-pointer">
                        <input type="radio" name="reject_reason" value="other" id="rejectReasonOtherRadio" onchange="toggleCustomRejectInput()" class="w-4 h-4 accent-[#065F46]">
                        <span>Alasan lainnya (tulis sendiri)</span>
                    </label>
                </div>

                <div id="customRejectReasonWrapper" class="hidden">
                    <label for="customRejectReasonInput" class="font-mono-tech block text-[10px] font-bold uppercase text-slate-600 mb-1">
                        Masukkan Alasan Penolakan
                    </label>
                    <textarea
                        name="custom_reject_reason"
                        id="customRejectReasonInput"
                        rows="3"
                        placeholder="Tuliskan alasan toko menolak pesanan..."
                        class="w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none"
                    ></textarea>
                </div>

                <p id="rejectModalRefundHint" class="hidden text-[11px] bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-3.5 py-2.5 leading-relaxed">
                    Pesanan dibayar via <strong id="rejectModalPayMethod"></strong>. Setelah ditolak, room chat refund akan langsung terbuka di Antrean Aktif dan pesanan baru masuk ke Riwayat setelah refund diselesaikan.
                </p>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeRejectReasonModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-surface cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-extrabold px-4 py-2 rounded-xl text-xs shadow-2xs cursor-pointer">
                        Konfirmasi Tolak Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const SALES_CHART_DATA = @json($salesChartPayload);
        const INITIAL_PANEL = @json(session('open_panel', 'toko'));
        const INITIAL_CHAT_ORDER_ID = @json(session('open_chat_order_id'));
        let salesChartInstance = null;

        function formatRupiah(num) {
            return 'Rp' + Number(num || 0).toLocaleString('id-ID');
        }

        function fillPricingForm(paperSize, colorMode, printSide, pricePerPage) {
            const form = document.getElementById('pricingSaveForm');
            if (!form) return;

            const paperEl = document.getElementById('pricingPaperSelect');
            const colorEl = document.getElementById('pricingColorSelect');
            const sideEl = document.getElementById('pricingSideSelect');
            const priceEl = document.getElementById('pricingAmountInput');

            if (paperEl) paperEl.value = paperSize;
            if (colorEl) colorEl.value = colorMode;
            if (sideEl) sideEl.value = printSide;
            if (priceEl) {
                priceEl.value = Number(pricePerPage || 500);
                priceEl.focus();
            }

            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function openRejectReasonModal(actionUrl, orderCode, payMethod) {
            const modal = document.getElementById('rejectReasonModal');
            const form = document.getElementById('rejectReasonForm');
            const codeEl = document.getElementById('rejectModalOrderCode');
            const hintEl = document.getElementById('rejectModalRefundHint');
            const methodEl = document.getElementById('rejectModalPayMethod');
            const customInput = document.getElementById('customRejectReasonInput');

            if (!modal || !form) return;
            form.action = actionUrl;
            if (codeEl) codeEl.textContent = orderCode ? '(' + orderCode + ')' : '';

            const firstRadio = form.querySelector('input[name="reject_reason"]');
            if (firstRadio) firstRadio.checked = true;
            if (customInput) customInput.value = '';
            toggleCustomRejectInput();

            const digitalMethods = ['QRIS', 'DANA', 'OVO', 'SHOPEEPAY'];
            const isDigital = digitalMethods.includes(String(payMethod || '').toUpperCase());
            if (hintEl && methodEl) {
                methodEl.textContent = payMethod;
                hintEl.classList.toggle('hidden', !isDigital);
            }

            modal.classList.remove('hidden');
        }

        function closeRejectReasonModal() {
            const modal = document.getElementById('rejectReasonModal');
            if (modal) modal.classList.add('hidden');
        }

        function toggleCustomRejectInput() {
            const otherRadio = document.getElementById('rejectReasonOtherRadio');
            const wrapper = document.getElementById('customRejectReasonWrapper');
            const input = document.getElementById('customRejectReasonInput');
            if (!otherRadio || !wrapper || !input) return;

            const isOther = otherRadio.checked;
            wrapper.classList.toggle('hidden', !isOther);
            input.required = isOther;
            if (isOther) input.focus();
        }

        function initSalesChart() {
            const canvas = document.getElementById('salesChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            const ctx = canvas.getContext('2d');
            const initial = SALES_CHART_DATA.day;

            salesChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: initial.labels,
                    datasets: [{
                        label: 'Total Pendapatan Print (Rp)',
                        data: initial.values,
                        backgroundColor: '#059669',
                        hoverBackgroundColor: '#F59E0B',
                        borderRadius: 8,
                        maxBarThickness: 36,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Total Print: ' + formatRupiah(context.parsed.y);
                                },
                            },
                        },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'Rp' + Number(value).toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                },
            });

            changeSalesPeriod('day');
        }

        function changeSalesPeriod(periodKey) {
            const dataset = SALES_CHART_DATA[periodKey] || SALES_CHART_DATA.day;
            const values = dataset.values || [];
            const total = values.reduce((acc, val) => acc + Number(val || 0), 0);
            const avg = values.length > 0 ? Math.round(total / values.length) : 0;

            document.querySelectorAll('.period-btn').forEach(btn => {
                const isActive = btn.getAttribute('data-period') === periodKey;
                btn.classList.toggle('is-active', isActive);
                btn.classList.toggle('text-slate-600', !isActive);
                btn.classList.toggle('hover:bg-surface', !isActive);
            });

            const badgeMap = {
                day: 'SEHARI',
                week: 'SEMINGGU',
                month: 'SEBULAN',
                year: 'PERTAHUN',
            };

            const subtitleEl = document.getElementById('salesPeriodSubtitle');
            const totalEl = document.getElementById('salesPeriodTotal');
            const avgEl = document.getElementById('salesPeriodAvg');
            const badgeEl = document.getElementById('salesPeriodBadge');

            if (subtitleEl) subtitleEl.textContent = 'Rentang waktu: ' + dataset.label;
            if (totalEl) totalEl.textContent = formatRupiah(total);
            if (avgEl) avgEl.textContent = formatRupiah(avg);
            if (badgeEl) badgeEl.textContent = badgeMap[periodKey] || periodKey.toUpperCase();

            if (salesChartInstance) {
                salesChartInstance.data.labels = dataset.labels;
                salesChartInstance.data.datasets[0].data = values;
                salesChartInstance.update();
            }
        }

        function updateResponseCountdowns() {
            const els = document.querySelectorAll('[data-response-deadline]');
            const now = Date.now();
            els.forEach(el => {
                const deadlineMs = Date.parse(el.getAttribute('data-response-deadline'));
                if (Number.isNaN(deadlineMs)) return;
                const diffSec = Math.floor((deadlineMs - now) / 1000);
                if (diffSec <= 0) {
                    el.textContent = 'Waktu respon 10 menit habis — otomatis ditolak sistem';
                } else {
                    const mins = Math.floor(diffSec / 60);
                    const secs = diffSec % 60;
                    el.textContent = `Sisa waktu respon toko: ${mins}m ${String(secs).padStart(2, '0')}d`;
                }
            });
        }

        function toggleCancelChat(boxId) {
            const el = document.getElementById(boxId);
            if (el) {
                el.classList.toggle('hidden');
            }
        }

        function openMitraMenu(menuName) {
            document.querySelectorAll('.mitra-panel').forEach(p => p.classList.add('hidden'));
            const target = document.getElementById('panel-' + menuName);
            if (target) {
                target.classList.remove('hidden');
                target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            initSalesChart();
            openMitraMenu(INITIAL_PANEL || 'toko');

            if (INITIAL_CHAT_ORDER_ID) {
                const chatBox = document.getElementById('cancelChat-' + INITIAL_CHAT_ORDER_ID);
                if (chatBox) {
                    chatBox.classList.remove('hidden');
                    chatBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }

            updateResponseCountdowns();
            setInterval(updateResponseCountdowns, 1000);
        });
    </script>
</body>
</html>
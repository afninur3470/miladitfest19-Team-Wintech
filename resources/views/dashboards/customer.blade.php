<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Konsumen — KitaPrint Express</title>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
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

        #customerMap {
            height: 380px;
            width: 100%;
            z-index: 10;
        }

        #deliveryPinMap {
            height: 250px;
            width: 100%;
            z-index: 10;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 14px;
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

        .tab-panel {
            animation: panelIn 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            .tab-panel {
                animation: none !important;
            }
            .reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-surface text-ink antialiased selection:bg-amber-300 selection:text-emerald-950 overflow-x-hidden">

    <!-- Top Navigation Bar -->
    <nav id="siteNav" aria-label="Navigasi Dashboard Konsumen" class="sticky top-0 z-40 bg-white/90 backdrop-blur-xl border-b border-emerald-900/10 transition-shadow duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" aria-label="Beranda KitaPrint Express" class="flex items-center gap-2.5 font-display font-extrabold text-base sm:text-lg tracking-tight text-ink group">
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
                <span class="hidden md:inline-flex items-center bg-yellow-bright/25 text-[#064E3B] border border-amber-300/80 text-xs font-bold px-2.5 py-0.5 rounded-full">
                    {{ auth()->user()->name ?? 'Konsumen' }} &bull; <span class="font-mono-tech ml-1">&le; 3 KM</span>
                </span>
            </div>

            <div class="flex items-center gap-2">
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
        $storesCollection = $stores ?? collect();
        $pricingsCollection = $pricings ?? collect();
        $ordersCollection = $orders ?? collect();
        $splitBillsCollection = $splitBills ?? collect();
        $nonCodMethods = ['qris', 'dana', 'ovo', 'shopeepay'];

        $verifiedStores = $storesCollection->filter(function ($s) {
            if (isset($s->is_verified)) {
                return (bool) $s->is_verified;
            }
            if (isset($s->verification_status)) {
                $vStatus = strtolower((string) ($s->verification_status->value ?? $s->verification_status));
                return in_array($vStatus, ['verified', 'approved'], true);
            }
            if (isset($s->status)) {
                $statusVal = strtolower((string) ($s->status->value ?? $s->status));
                return in_array($statusVal, ['verified', 'approved', 'active'], true);
            }
            return true;
        })->values();

        $bindingsMap = $storeBindings ?? [];
        $paymentConfigsMap = $storePaymentConfigs ?? [];

        $storesPayload = $verifiedStores->map(function ($s) use ($pricingsCollection, $bindingsMap, $paymentConfigsMap) {
            $storePrices = ($pricingsCollection[$s->id] ?? collect())->map(function ($p) {
                return [
                    'paper_size' => $p->paper_size,
                    'color_mode' => $p->color_mode,
                    'print_side' => $p->print_side,
                    'price_per_page' => (int) $p->price_per_page,
                ];
            })->values();

            $storeBind = $bindingsMap[$s->id] ?? [
                'staple' => 1000,
                'softcover' => 5000,
                'spiral' => 7000,
                'hardcover' => 15000,
            ];

            $payCfg = $paymentConfigsMap[$s->id] ?? [
                'enabled' => ['cod', 'qris', 'dana', 'ovo', 'shopeepay'],
                'qris_info' => '',
                'qris_image' => '',
                'dana_number' => '',
                'ovo_number' => '',
                'shopeepay_number' => '',
            ];

            return [
                'id' => $s->id,
                'name' => $s->name,
                'address' => $s->address,
                'is_open' => (bool) $s->is_open,
                'rating' => (float) ($s->rating ?? 5.0),
                'latitude' => (float) $s->latitude,
                'longitude' => (float) $s->longitude,
                'pricings' => $storePrices,
                'bindings' => $storeBind,
                'payment_config' => $payCfg,
            ];
        })->values();

        $isPendingRefundOrder = function ($o) use ($nonCodMethods): bool {
            if (strtolower((string) ($o->status ?? '')) !== 'rejected') {
                return false;
            }
            $payMethod = strtolower((string) ($o->payment_method ?? 'cod'));
            $isDigitalPaid = in_array($payMethod, $nonCodMethods, true) || !empty($o->payment_proof);
            $refundStatus = strtolower((string) ($o->refund_status_val ?? ($o->refund_status ?? 'waiting_refund')));

            return $isDigitalPaid && $refundStatus !== 'completed';
        };

        $firstOpenStore = $verifiedStores->firstWhere('is_open', true) ?? $verifiedStores->first();

        $activeOrders = $ordersCollection->filter(function ($o) use ($isPendingRefundOrder) {
            $status = strtolower((string) ($o->status ?? ''));
            return !in_array($status, ['completed', 'cancelled', 'rejected'], true) || $isPendingRefundOrder($o);
        });

        $historyOrders = $ordersCollection->filter(function ($o) use ($isPendingRefundOrder) {
            $status = strtolower((string) ($o->status ?? ''));
            if (in_array($status, ['completed', 'cancelled'], true)) {
                return true;
            }
            if ($status === 'rejected') {
                return !$isPendingRefundOrder($o);
            }
            return false;
        });

        $mitraReportOrders = $ordersCollection->filter(fn ($o) => !empty($o->mitra_target_id) && empty($o->already_reported_mitra))->values();
        $kurirReportOrders = $ordersCollection->filter(fn ($o) => !empty($o->kurir_target_id) && empty($o->already_reported_kurir))->values();
        $receipt = session('latest_receipt');
        $initialTab = session('active_customer_tab', 'explore');

        $formatOrderStatusLabel = function (?string $status): string {
            return match (strtolower((string) $status)) {
                'diproses' => 'Diproses',
                'sudah_dijemput_kurir' => 'Sudah Dijemput Kurir',
                'sedang_diantar' => 'Sedang Diantar',
                'completed' => 'Completed',
                default => str_replace('_', ' ', (string) $status),
            };
        };

        $formatOrderDateTimeFull = function ($order): string {
            $rawDate = $order->created_at ?? ($order->updated_at ?? null);
            if (empty($rawDate)) {
                return '-';
            }
            try {
                $dt = \Carbon\Carbon::parse($rawDate)->timezone('Asia/Jakarta');
                $bulanIndo = [
                    1 => 'Januari',
                    2 => 'Februari',
                    3 => 'Maret',
                    4 => 'April',
                    5 => 'Mei',
                    6 => 'Juni',
                    7 => 'Juli',
                    8 => 'Agustus',
                    9 => 'September',
                    10 => 'Oktober',
                    11 => 'November',
                    12 => 'Desember',
                ];
                $tgl = $dt->format('d');
                $bln = $bulanIndo[(int) $dt->format('n')] ?? $dt->format('m');
                $thn = $dt->format('Y');
                $jam = $dt->format('H:i');
                return "{$tgl} {$bln} {$thn} • Pukul {$jam} WIB";
            } catch (\Throwable $e) {
                return (string) $rawDate;
            }
        };

        $resolveDeliveryProofUrls = function ($order): array {
            $rawProof = $order->delivery_proof_photo
                ?? ($order->delivery_proof_path
                ?? ($order->proof_photo
                ?? ($order->proof_path
                ?? ($order->photo_path
                ?? ($order->delivery_proof_url ?? null)))));

            if (empty($rawProof)) {
                return ['primary' => null, 'fallback' => null];
            }

            if (str_starts_with((string) $rawProof, 'http://') || str_starts_with((string) $rawProof, 'https://')) {
                return ['primary' => (string) $rawProof, 'fallback' => null];
            }

            $cleanProof = ltrim(preg_replace('#^/?(storage|public)/#', '', (string) $rawProof), '/');
            $primaryUrl = \Illuminate\Support\Facades\Route::has('media.public')
                ? route('media.public', ['path' => $cleanProof])
                : asset('storage/' . $cleanProof);
            $fallbackUrl = asset('storage/' . $cleanProof);

            return [
                'primary' => $primaryUrl,
                'fallback' => $primaryUrl !== $fallbackUrl ? $fallbackUrl : null,
            ];
        };
    @endphp

    <!-- Hero Dashboard Banner -->
    <header class="bg-gradient-to-br from-[#064E3B] via-[#059669] to-[#14B8A6] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-16">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 bg-yellow-bright text-[#064E3B] font-mono-tech text-[11px] font-extrabold px-3 py-1 rounded-full shadow-2xs">
                        <span>DASHBOARD KONSUMEN</span>
                        <span>&bull;</span>
                        <span>RADIUS MAKS. 3 KM</span>
                    </div>
                    <h1 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight">
                        Cetak Dokumen Lokal, Lebih Cepat
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-50/95 max-w-2xl">
                        Pilih gerai fotokopi terverifikasi yang sedang buka dalam radius maksimal 3 km, unggah berkas, lihat QRIS / nomor tujuan gerai, unggah bukti bayar, dan terima struk pesanan.
                    </p>
                </div>

                <!-- Tombol Terpisah Laporkan Mitra Toko & Laporkan Kurir -->
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <button type="button" onclick="openSeparatedReport('mitra')" class="min-h-[38px] inline-flex items-center justify-center bg-white/15 hover:bg-rose-600 border border-white/30 text-white font-bold px-3.5 py-2 rounded-xl text-xs transition cursor-pointer">
                        Laporkan Mitra Toko
                    </button>
                    <button type="button" onclick="openSeparatedReport('kurir')" class="min-h-[38px] inline-flex items-center justify-center bg-white/15 hover:bg-amber-400 hover:text-[#064E3B] border border-white/30 text-white font-bold px-3.5 py-2 rounded-xl text-xs transition cursor-pointer">
                        Laporkan Kurir
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-14 space-y-6">

        <!-- KPI Summary Row -->
        <div class="reveal is-visible grid sm:grid-cols-3 gap-4">
            <button type="button" onclick="goToNearestStoreCatalog()" class="text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer">
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Gerai dalam Radius 3 KM</div>
                    <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1" id="withinRadiusCount">
                        {{ $verifiedStores->count() }}
                    </div>
                    <div class="mt-1.5 text-xs font-semibold text-amber-700">
                        Lihat gerai terdekat &rarr;
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 21s7-5.373 7-11a7 7 0 1 0-14 0c0 5.627 7 11 7 11Z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                </div>
            </button>

            <button type="button" onclick="goToActiveOrders()" class="text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer">
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Pesanan Aktif</div>
                    <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">
                        {{ $activeOrders->count() }}
                    </div>
                    <div class="mt-1.5 text-xs font-semibold text-amber-700">
                        {{ $activeOrders->count() > 0 ? 'Cek pesanan berlangsung &rarr;' : 'Belum ada pesanan berlangsung' }}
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

            <button type="button" onclick="goToCompletedHistory()" class="text-left bg-white hover:bg-gradient-to-br hover:from-white hover:to-amber-50/70 rounded-2xl p-5 border border-amber-300/80 shadow-xs hover:shadow-sm transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-between gap-4 cursor-pointer">
                <div>
                    <div class="text-xs font-bold text-[#065F46]">Riwayat Pesanan</div>
                    <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">
                        {{ $historyOrders->count() }}
                    </div>
                    <div class="mt-1.5 text-xs font-semibold text-amber-700">
                        Buka riwayat pesanan &rarr;
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-yellow-bright text-[#064E3B] flex items-center justify-center shrink-0 shadow-2xs">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </button>
        </div>

        <!-- Form Terpisah Laporan Mitra / Kurir -->
        <div id="separatedReportArea" class="hidden bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <h2 id="separatedReportTitle" class="font-display font-extrabold text-base sm:text-lg text-ink">
                    Kirim Laporan ke Admin
                </h2>
                <button type="button" onclick="document.getElementById('separatedReportArea').classList.add('hidden')" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                    Tutup &#10005;
                </button>
            </div>

            <div id="separatedFormMitra" class="hidden">
                @if($mitraReportOrders->count() > 0 && Route::has('customer.orders.report'))
                    <form id="formSeparateMitra" action="{{ route('customer.orders.report', $mitraReportOrders->first()->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="target_role" value="mitra">
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Pilih Pesanan &amp; Mitra Toko</label>
                            <select onchange="document.getElementById('formSeparateMitra').action = this.value" class="w-full bg-surface border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none">
                                @foreach($mitraReportOrders as $mo)
                                    <option value="{{ route('customer.orders.report', $mo->id) }}">{{ $mo->order_code }} &mdash; {{ $mo->store_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Alasan Laporan</label>
                            <select name="reason" required class="w-full bg-surface border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none">
                                <option value="Kualitas cetak buruk / salah">Kualitas cetak buruk / salah</option>
                                <option value="Kendala refund / pembatalan">Kendala refund / pembatalan</option>
                                <option value="Pelayanan tidak sesuai">Pelayanan tidak sesuai</option>
                                <option value="Masalah lainnya">Masalah lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Keterangan Masalah</label>
                            <textarea name="description" rows="3" required placeholder="Jelaskan masalah pada mitra toko..." class="w-full bg-surface border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none"></textarea>
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Lampiran Bukti (Opsional)</label>
                            <input type="file" name="evidence_photo" accept="image/jpeg,image/png,image/webp" class="w-full bg-surface border border-slate-200 rounded-xl px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-extrabold px-5 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                            Kirim Laporan Mitra ke Admin
                        </button>
                    </form>
                @else
                    <p class="text-xs sm:text-sm text-ink-muted">Tidak ada pesanan mitra toko yang dapat dilaporkan saat ini.</p>
                @endif
            </div>

            <div id="separatedFormKurir" class="hidden">
                @if($kurirReportOrders->count() > 0 && Route::has('customer.orders.report'))
                    <form id="formSeparateKurir" action="{{ route('customer.orders.report', $kurirReportOrders->first()->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="target_role" value="kurir">
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Pilih Pesanan &amp; Kurir</label>
                            <select onchange="document.getElementById('formSeparateKurir').action = this.value" class="w-full bg-surface border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none">
                                @foreach($kurirReportOrders as $ko)
                                    <option value="{{ route('customer.orders.report', $ko->id) }}">{{ $ko->order_code }} &mdash; {{ $ko->courier_name ?? 'Kurir Pesanan' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Alasan Laporan</label>
                            <select name="reason" required class="w-full bg-surface border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none">
                                <option value="Pesanan tidak diantar">Pesanan tidak diantar</option>
                                <option value="Pengantaran sangat terlambat">Pengantaran sangat terlambat</option>
                                <option value="Dokumen rusak saat diantar">Dokumen rusak saat diantar</option>
                                <option value="Masalah lainnya">Masalah lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Keterangan Masalah</label>
                            <textarea name="description" rows="3" required placeholder="Jelaskan masalah pengantaran kurir..." class="w-full bg-surface border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm outline-none"></textarea>
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700 mb-1">Lampiran Bukti (Opsional)</label>
                            <input type="file" name="evidence_photo" accept="image/jpeg,image/png,image/webp" class="w-full bg-surface border border-slate-200 rounded-xl px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-[#064E3B] font-extrabold px-5 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                            Kirim Laporan Kurir ke Admin
                        </button>
                    </form>
                @else
                    <p class="text-xs sm:text-sm text-ink-muted">Tidak ada pesanan kurir yang dapat dilaporkan saat ini.</p>
                @endif
            </div>
        </div>

        <!-- Flash Alerts -->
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

        <!-- Struk Pesanan Setelah Konfirmasi -->
        @if($receipt)
            <section id="orderReceiptCard" class="bg-white rounded-2xl border-2 border-[#059669]/40 shadow-xs p-5 sm:p-7 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-dashed border-slate-200">
                    <div>
                        <span class="font-mono-tech text-[10px] font-extrabold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                            Struk Pesanan Resmi
                        </span>
                        <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2">
                            Kode Pesanan: <span class="font-mono-tech text-[#065F46]">{{ $receipt['order_code'] }}</span>
                        </h2>
                        <p class="text-xs text-ink-muted">{{ $receipt['created_at'] }} &bull; {{ $receipt['store_name'] }}</p>
                    </div>
                    <button type="button" onclick="window.print()" class="bg-surface hover:bg-surface-muted border border-slate-200 text-[#065F46] font-bold px-3.5 py-2 rounded-xl text-xs cursor-pointer">
                        Cetak Struk
                    </button>
                </div>

                <div class="grid sm:grid-cols-2 gap-3 text-xs bg-surface p-4 rounded-xl border border-slate-200/80">
                    <div><span class="text-ink-muted">Gerai:</span> <strong class="text-ink">{{ $receipt['store_name'] }}</strong></div>
                    <div><span class="text-ink-muted">Metode Pembayaran:</span> <strong class="font-mono-tech text-[#065F46]">{{ $receipt['payment_method'] }}</strong></div>
                    <div><span class="text-ink-muted">Dokumen:</span> <strong class="text-ink">{{ $receipt['filename'] }}</strong></div>
                    <div><span class="text-ink-muted">Bukti Pembayaran:</span> <strong class="text-ink">{{ $receipt['has_proof'] ? 'Terunggah ke Mitra' : 'Belum diunggah / COD' }}</strong></div>
                    <div><span class="text-ink-muted">Spesifikasi:</span> <strong class="font-mono-tech text-ink">{{ $receipt['total_pages'] }} hal &times; {{ $receipt['copies'] }} salinan ({{ $receipt['paper_size'] }}, {{ strtoupper($receipt['color_mode']) }}, {{ $receipt['print_side'] }}, jilid: {{ $receipt['binding_type'] }})</strong></div>
                    <div><span class="text-ink-muted">Pengambilan:</span> <strong class="text-ink">{{ $receipt['delivery_type'] === 'courier' ? 'Antar Kurir (' . $receipt['delivery_address'] . ')' : 'Ambil Mandiri di Gerai' }}</strong></div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-dashed border-slate-200 text-sm">
                    <div class="text-xs text-ink-muted space-y-0.5">
                        <div>Subtotal Cetak: <span class="font-mono-tech font-semibold text-ink">Rp{{ number_format($receipt['print_subtotal'], 0, ',', '.') }}</span> &bull; Ongkir: <span class="font-mono-tech font-semibold text-ink">Rp{{ number_format($receipt['delivery_fee'], 0, ',', '.') }}</span></div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-ink-muted block">Total Dibayarkan / Ditagihkan</span>
                        <span class="font-mono-tech text-xl sm:text-2xl font-extrabold text-[#065F46]">Rp{{ number_format($receipt['total_amount'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </section>
        @endif

        <!-- Splitbill Banner -->
        @if($splitBillsCollection->where('status', 'unpaid')->count() > 0)
            <div class="bg-white border border-amber-300 rounded-2xl p-5 shadow-xs">
                <h2 class="font-display font-extrabold text-ink text-sm sm:text-base mb-3">
                    Tagihan Patungan Cetak (Splitbill) Menunggu Pembayaran
                </h2>
                <div class="space-y-2.5">
                    @foreach($splitBillsCollection->where('status', 'unpaid') as $bill)
                        <div class="flex flex-wrap justify-between items-center gap-3 bg-surface p-3.5 rounded-xl border border-slate-200/80">
                            <span class="text-sm text-slate-700">
                                Pesanan <strong class="font-mono-tech text-[#065F46]">{{ $bill->order_code }}</strong> &mdash; Bagian Anda: <strong class="font-mono-tech text-amber-700">Rp{{ number_format($bill->amount_due, 0, ',', '.') }}</strong>
                            </span>
                            <form action="{{ route('customer.split.pay', $bill->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] px-4 py-2 rounded-lg text-xs font-extrabold transition-all cursor-pointer">
                                    Bayar Patungan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- TAB 1 (DEFAULT): STATUS BERLANGSUNG, PETA GEOGRAFIS 3 KM & KATALOG -->
        <section id="panel-explore" class="tab-panel reveal is-visible space-y-6">
            <div id="activeOrdersBox" class="hidden bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-4">
                <div class="pb-2.5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div>
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                            Status Berlangsung
                        </span>
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-ink mt-2 tracking-tight">
                            Pesanan Aktif &amp; Proses Refund Berlangsung
                        </h2>
                        <p class="text-xs text-ink-muted mt-0.5">
                            Pesanan yang ditolak dan sedang menunggu pengembalian dana tetap berada di sini sampai pihak toko menyelesaikan refund.
                        </p>
                    </div>
                    <button type="button" onclick="document.getElementById('activeOrdersBox').classList.add('hidden')" class="text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Tutup &#10005;
                    </button>
                </div>

                @if($activeOrders->count() > 0)
                    <div class="space-y-4">
                        @foreach($activeOrders as $order)
                            @php
                                $isWaitingRefund = $isPendingRefundOrder($order);
                                $rejectMsgs = $order->reject_messages ?? collect();
                            @endphp
                            <div class="border {{ $isWaitingRefund ? 'border-rose-300' : 'border-slate-200/90' }} bg-surface rounded-xl p-4 space-y-3">
                                <div class="flex flex-wrap justify-between items-center gap-3">
                                    <div>
                                        <span class="font-mono-tech font-bold text-[#065F46]">{{ $order->order_code }}</span>
                                        <span class="text-xs text-ink-muted ml-2">&bull; {{ $order->store_name }}</span>
                                        <div class="font-mono-tech text-xs font-bold text-ink mt-1">
                                            Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }} &bull; Metode: {{ strtoupper($order->payment_method ?? 'COD') }}
                                        </div>
                                        <div class="text-[11px] text-ink-muted mt-0.5">
                                            Waktu Pesanan: <span class="font-mono-tech font-semibold text-slate-700">{{ $formatOrderDateTimeFull($order) }}</span>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        @if($isWaitingRefund)
                                            <span class="font-mono-tech bg-rose-100 text-rose-800 px-3 py-1 rounded-full text-xs font-extrabold uppercase">
                                                Ditolak &bull; Menunggu Refund
                                            </span>
                                            <button type="button" onclick="toggleCancelChat('activeCustomerCancelChat-{{ $order->id }}')" class="bg-white hover:bg-amber-50 border border-amber-300 text-[#064E3B] px-3 py-1.5 rounded-lg text-xs font-extrabold transition-colors cursor-pointer">
                                                Room Chat Refund
                                            </button>
                                        @else
                                            <span class="font-mono-tech bg-yellow-bright text-[#064E3B] px-3 py-1 rounded-full text-xs font-extrabold uppercase">
                                                {{ $formatOrderStatusLabel($order->status) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if($isWaitingRefund)
                                    <div id="activeCustomerCancelChat-{{ $order->id }}" class="bg-white border border-rose-200 rounded-2xl overflow-hidden shadow-xs">
                                        <div class="px-4 py-3 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-8 h-8 rounded-full bg-yellow-bright text-[#064E3B] font-mono-tech text-xs font-extrabold flex items-center justify-center">
                                                    CS
                                                </span>
                                                <div>
                                                    <div class="font-display font-extrabold text-xs sm:text-sm">
                                                        Room Chat Refund &bull; <span class="font-mono-tech">{{ $order->order_code }}</span>
                                                    </div>
                                                    <div class="text-[11px] text-emerald-100">
                                                        Masukkan nomor rekening atau e-wallet untuk pengembalian dana. Sesi tetap aktif sampai toko menyelesaikan refund.
                                                    </div>
                                                </div>
                                            </div>

                                            <span class="font-mono-tech text-[10px] font-extrabold uppercase text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-full">
                                                Menunggu Refund Selesai
                                            </span>
                                        </div>

                                        <div class="p-4 bg-[#F8FAFC] space-y-3 max-h-60 overflow-y-auto text-xs">
                                            @forelse($rejectMsgs as $msg)
                                                @php $isFromStore = in_array($msg->sender_role, ['mitra', 'system'], true); @endphp
                                                <div class="flex flex-col {{ $isFromStore ? 'items-start' : 'items-end' }}">
                                                    <span class="font-mono-tech text-[10px] font-bold text-slate-500 mb-1 px-1">
                                                        {{ $msg->sender_role === 'system' ? 'Sistem' : ($isFromStore ? 'Toko (' . ($order->store_name ?? 'Gerai') . ')' : 'Anda') }}
                                                    </span>
                                                    <div class="max-w-[85%] px-3.5 py-2.5 rounded-2xl whitespace-pre-line leading-relaxed shadow-2xs {{ $isFromStore ? 'bg-white border border-amber-300 text-slate-800 rounded-tl-sm font-medium' : 'bg-[#065F46] text-white rounded-tr-sm font-semibold' }}">
                                                        {{ $msg->message }}
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="flex flex-col items-start">
                                                    <span class="font-mono-tech text-[10px] font-bold text-slate-500 mb-1 px-1">Sistem</span>
                                                    <div class="max-w-[85%] px-3.5 py-2.5 rounded-2xl whitespace-pre-line leading-relaxed shadow-2xs bg-white border border-amber-300 text-slate-800 rounded-tl-sm font-medium">
                                                        Mohon tunggu 1x24 jam untuk pengembalian dana anda. Silakan masukkan nomor rekening atau e-wallet (DANA/OVO/ShopeePay) di bawah untuk proses refund.
                                                    </div>
                                                </div>
                                            @endforelse
                                        </div>

                                        <form action="{{ route('customer.orders.reject-reply', $order->id) }}" method="POST" class="p-3.5 bg-white border-t border-slate-200 flex flex-wrap items-center gap-2">
                                            @csrf
                                            <select name="refund_channel" class="border border-slate-200 focus:border-[#059669] rounded-xl px-3 py-2 text-xs bg-surface font-bold outline-none">
                                                <option value="bank">Rekening Bank</option>
                                                <option value="dana">DANA</option>
                                                <option value="ovo">OVO</option>
                                                <option value="shopeepay">ShopeePay</option>
                                            </select>
                                            <input type="text" name="refund_account" required placeholder="Masukkan nomor rekening / e-wallet untuk refund..." class="flex-1 min-w-[200px] bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3 py-2 text-xs font-mono-tech outline-none">
                                            <button type="submit" class="bg-[#065F46] hover:bg-[#059669] text-white px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                                                Kirim Nomor Refund
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-ink-muted">
                        Belum ada pesanan yang sedang berlangsung saat ini.
                    </p>
                @endif
            </div>

            <div class="grid lg:grid-cols-12 gap-6 items-start">
                <!-- Map Column -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap justify-between items-start gap-3">
                        <div>
                            <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                                Peta Geografis &bull; Maks. 3 KM
                            </span>
                            <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                                Peta Lokasi Gerai Fotokopi
                            </h2>
                            <p class="text-xs text-ink-muted mt-0.5" id="locationStatusText">
                                Lingkaran hijau menunjukkan jangkauan maksimal 3 km. Klik peta atau geser pin biru.
                            </p>
                        </div>
                        <button type="button" onclick="detectUserGPS()" class="min-h-[38px] bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] font-extrabold px-3.5 py-2 rounded-xl text-xs shadow-2xs transition-all cursor-pointer">
                            Lokasi GPS Saya
                        </button>
                    </div>

                    <div id="customerMap"></div>

                    <div class="px-5 py-3 bg-surface border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <div class="flex flex-wrap items-center gap-3.5">
                            <span class="inline-flex items-center gap-1.5 font-medium"><span class="w-2.5 h-2.5 rounded-full bg-blue-600 inline-block"></span> Lokasi Anda</span>
                            <span class="inline-flex items-center gap-1.5 font-medium"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span> &le; 3 KM</span>
                            <span class="inline-flex items-center gap-1.5 font-medium"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span> &gt; 3 KM</span>
                        </div>
                        <span id="coordLabel" class="font-mono-tech text-[11px] text-slate-500">0.5702, 101.4255</span>
                    </div>
                </div>

                <!-- Nearest & Recommended Catalog Column -->
                <div id="catalogSection" class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-100">
                        <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                            Terdekat &amp; Rekomendasi
                        </span>
                        <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                            Katalog Gerai Fotokopi
                        </h2>
                        <p class="text-xs text-ink-muted mt-0.5">
                            Menampilkan gerai terverifikasi terdekat. Pesanan hanya bisa dibuat pada gerai yang sedang buka.
                        </p>
                    </div>

                    <input type="text" id="catalogSearch" oninput="renderStoreCatalog()" placeholder="Cari nama toko atau alamat..." class="w-full bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white focus:ring-2 focus:ring-emerald-500/20 rounded-xl px-3.5 py-2.5 text-sm outline-none transition-all">

                    <div id="catalogGrid" class="space-y-3.5 max-h-[420px] overflow-y-auto pr-1"></div>
                </div>
            </div>
        </section>

        <!-- PANEL BUAT PESANAN CETAK -->
        <section id="panel-pesan" class="tab-panel hidden bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-6">
            <div class="pb-5 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <span class="font-mono-tech text-[11px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                        Pemesanan Cetak
                    </span>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-ink mt-2 tracking-tight">Buat Pesanan Cetak Baru</h2>
                    <p class="text-sm text-ink-muted mt-0.5">Atur berkas dan spesifikasi cetak, lalu pilih metode pembayaran di bagian akhir sebelum konfirmasi.</p>
                </div>
                <button type="button" onclick="switchTab('explore')" class="min-h-[38px] inline-flex items-center px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-surface text-xs font-bold text-[#065F46] transition-colors cursor-pointer">
                    &larr; Kembali ke Peta &amp; Katalog
                </button>
            </div>

            <form action="{{ route('customer.orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="store_id" id="storeSelect" value="{{ $firstOpenStore->id ?? '' }}" required>
                <input type="hidden" name="delivery_lat" id="deliveryLatInput" value="">
                <input type="hidden" name="delivery_lng" id="deliveryLngInput" value="">

                <div class="bg-surface-muted/80 border border-[#059669]/25 rounded-2xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="space-y-0.5">
                        <div class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46]">Gerai Terpilih</div>
                        <div id="selectedStoreName" class="font-display font-extrabold text-base sm:text-lg text-ink">
                            {{ $firstOpenStore->name ?? 'Pilih Gerai yang Sedang Buka' }}
                        </div>
                        <div id="selectedStoreAddress" class="text-xs text-ink-muted">
                            {{ $firstOpenStore->address ?? '' }}
                        </div>
                    </div>
                    <span id="selectedStoreMeta" class="font-mono-tech text-xs font-bold bg-yellow-bright text-[#064E3B] px-3.5 py-1.5 rounded-full">
                        &le; 3 KM
                    </span>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div class="sm:col-span-2 lg:col-span-2 bg-surface border border-slate-200/90 rounded-2xl p-4 space-y-1.5">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-700">Unggah Dokumen (PDF, DOCX, PPTX)</label>
                        <input type="file" name="document" id="docInput" accept=".pdf,.doc,.docx,.ppt,.pptx" required class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs sm:text-sm file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-yellow-bright file:text-[#064E3B] hover:file:brightness-105 cursor-pointer">
                        <p id="docInfo" class="text-xs text-[#059669] font-medium">Halaman PDF terdeteksi otomatis saat file dipilih.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <div>
                            <label class="font-mono-tech block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jumlah Halaman</label>
                            <input type="number" name="total_pages" id="pagesInput" value="1" min="1" required class="font-mono-tech w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3 py-2.5 text-sm font-bold outline-none">
                        </div>
                        <div>
                            <label class="font-mono-tech block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jumlah Salinan</label>
                            <input type="number" name="copies" id="copiesInput" value="1" min="1" required class="font-mono-tech w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3 py-2.5 text-sm font-bold outline-none">
                        </div>
                    </div>

                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Ukuran Kertas</label>
                        <select name="paper_size" id="paperSelect" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none">
                            <option value="A4">A4</option>
                            <option value="F4">F4</option>
                            <option value="A5">A5</option>
                        </select>
                    </div>

                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Mode Warna</label>
                        <select name="color_mode" id="colorSelect" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none">
                            <option value="bw">Hitam Putih (Rp500/hal)</option>
                            <option value="color">Berwarna / Full Color (Rp1.500/hal)</option>
                        </select>
                    </div>

                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Sisi Cetak</label>
                        <select name="print_side" id="sideSelect" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none">
                            <option value="single">1 Sisi</option>
                            <option value="double">2 Sisi (Bolak-Balik)</option>
                        </select>
                    </div>

                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jenis Jilid</label>
                        <select name="binding_type" id="bindingSelect" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none">
                            <option value="none">Tanpa Jilid (Rp0)</option>
                            <option value="staple">Staples (+Rp1.000)</option>
                            <option value="softcover">Jilid Softcover (+Rp5.000)</option>
                            <option value="spiral">Jilid Spiral (+Rp7.000)</option>
                            <option value="hardcover">Jilid Hardcover (+Rp15.000)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Metode Pengambilan / Pengiriman</label>
                        <select name="delivery_type" id="deliverySelect" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none">
                            <option value="courier" id="courierDeliveryOption">Antar Kurir (Rp3.000 / km, maks. 3 km)</option>
                            <option value="self_pickup">Ambil Mandiri di Gerai (Rp0)</option>
                        </select>
                    </div>
                </div>

                <div id="addressBox" class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 space-y-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label for="deliveryAddressInput" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-700">
                                Alamat Lengkap Pengantaran Kurir
                            </label>
                            <p class="text-xs text-ink-muted mt-0.5">
                                Ongkir dihitung berdasarkan jarak dari gerai fotokopi ke titik antar (Rp3.000/km, maks. 3 km).
                            </p>
                        </div>
                        <button type="button" onclick="toggleDeliveryMap()" id="toggleDeliveryMapBtn" class="bg-white hover:bg-surface-muted border border-slate-200 text-[#065F46] font-bold px-3.5 py-2 rounded-xl text-xs transition-colors cursor-pointer">
                            Atur Pinpoint di Map (Opsional)
                        </button>
                    </div>

                    <input
                        type="text"
                        name="delivery_address"
                        id="deliveryAddressInput"
                        placeholder="Contoh: Jl. Yos Sudarso No. 45, Rumbai, Pekanbaru"
                        class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm outline-none"
                    >

                    <div id="storeToPinpointInfo" class="font-mono-tech text-xs font-bold text-[#065F46] bg-surface-muted border border-[#059669]/20 rounded-xl px-3 py-2">
                        Jarak dari gerai ke titik antar: &le; 1.00 km &bull; Ongkir: Rp3.000
                    </div>

                    <div id="deliveryPinMapWrapper" class="hidden space-y-2 pt-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                            <span>Klik pada peta atau geser pin untuk menentukan titik pengantaran (maks. 3 km dari gerai).</span>
                            <span id="deliveryPinCoordLabel" class="font-mono-tech text-[11px] text-[#065F46] font-semibold"></span>
                        </div>
                        <div id="deliveryPinMap" class="rounded-xl overflow-hidden border border-slate-200"></div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Patungan Cetak / Splitbill (Email Teman, Pisahkan Koma)</label>
                        <input type="text" name="split_emails" placeholder="teman1@email.com, teman2@email.com" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm outline-none">
                    </div>

                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4">
                        <label class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Catatan Tambahan untuk Gerai</label>
                        <input type="text" name="notes" placeholder="Contoh: Sampul depan warna hijau" class="w-full bg-white border border-slate-200 focus:border-[#059669] rounded-xl px-3.5 py-2.5 text-sm outline-none">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 bg-gradient-to-r from-surface-muted via-amber-50/70 to-amber-100/70 p-5 rounded-2xl border border-amber-300/70">
                    <label class="flex items-center gap-2.5 text-sm font-bold text-ink cursor-pointer">
                        <input type="checkbox" name="is_express" id="expressCheck" value="1" class="w-4 h-4 accent-[#065F46] rounded">
                        <span>Cetak Kilat / Prioritas (+Rp2.000)</span>
                    </label>
                    <div class="text-right">
                        <span class="text-xs text-ink-muted block">Estimasi Total (termasuk ongkir bila diantar kurir)</span>
                        <span id="estimateText" class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-[#065F46]">Rp3.500</span>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div>
                            <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                                Pembayaran Gerai
                            </span>
                            <label for="paymentMethodSelect" class="font-display block text-base sm:text-lg font-extrabold text-ink mt-1.5">
                                Pilih Metode Pembayaran
                            </label>
                        </div>
                        <select name="payment_method" id="paymentMethodSelect" required class="sm:w-72 bg-surface border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-bold text-ink outline-none transition-all">
                            <option value="cod">COD (Bayar di Tempat / Gerai)</option>
                            <option value="qris">QRIS</option>
                            <option value="dana">E-Wallet &mdash; DANA</option>
                            <option value="ovo">E-Wallet &mdash; OVO</option>
                            <option value="shopeepay">E-Wallet &mdash; ShopeePay</option>
                        </select>
                    </div>

                    <div class="bg-surface border border-slate-200/80 rounded-xl px-4 py-3 text-xs sm:text-sm flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono-tech text-[11px] font-bold uppercase text-[#065F46]">Tujuan:</span>
                        <span id="paymentDestinationText" class="font-mono-tech font-bold text-ink flex-1 text-left sm:ml-2">
                            Bayar langsung saat pesanan diterima / di gerai.
                        </span>
                    </div>

                    <div id="qrisPreviewContainer" class="hidden grid md:grid-cols-12 gap-5 items-start pt-1">
                        <div class="md:col-span-5 bg-surface border border-slate-200/90 rounded-2xl p-4 flex flex-col items-center justify-center space-y-3">
                            <a id="qrisFullLink" href="" target="_blank" class="block w-full max-w-[230px] rounded-xl overflow-hidden border border-slate-200 bg-white p-2 shadow-2xs">
                                <img id="qrisPreviewImage" src="" alt="Kode QRIS Gerai" class="w-full h-56 object-contain">
                            </a>
                            <a id="qrisOpenTabBtn" href="" target="_blank" class="text-[11px] font-bold text-[#065F46] hover:underline">
                                Buka Ukuran Penuh &rarr;
                            </a>
                        </div>

                        <div class="md:col-span-7 space-y-4">
                            <div class="bg-amber-50/70 border border-amber-200/90 rounded-2xl p-4 space-y-1">
                                <div class="font-display font-extrabold text-sm text-[#064E3B]">Cara Pembayaran QRIS</div>
                                <p class="text-xs text-slate-600 leading-relaxed">
1. Scan kode QRIS di samping menggunakan aplikasi mobile banking atau e-wallet.<br>
2. Pastikan nominal sesuai estimasi pesanan.<br>
3. Unggah bukti pembayaran pada kolom di bawah sebelum konfirmasi pesanan.
                                </p>
                            </div>

                            <div id="paymentProofBox" class="bg-surface border border-slate-200/90 rounded-2xl p-4 space-y-2">
                                <label for="paymentProofInput" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-700">
                                    Upload Bukti Pembayaran (JPG / PNG / WEBP)
                                </label>
                                <input type="file" name="payment_proof" id="paymentProofInput" accept="image/jpeg,image/png,image/webp" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-yellow-bright file:text-[#064E3B] hover:file:brightness-105 cursor-pointer">
                                <p class="text-[11px] text-ink-muted">
                                    Bukti pembayaran otomatis diteruskan ke antrean pesanan mitra.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div id="nonQrisProofContainer" class="bg-surface border border-slate-200/90 rounded-2xl p-4 space-y-2">
                        <label for="paymentProofInputFallback" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-slate-700">
                            Upload Bukti Pembayaran (Opsional untuk COD / Wajib setelah Transfer)
                        </label>
                        <input type="file" id="paymentProofInputFallback" accept="image/jpeg,image/png,image/webp" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-yellow-bright file:text-[#064E3B] hover:file:brightness-105 cursor-pointer">
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full bg-yellow-bright hover:brightness-105 active:scale-[0.99] text-[#064E3B] font-extrabold py-4 rounded-xl text-sm sm:text-base shadow-xs transition-all cursor-pointer">
                        Buat &amp; Konfirmasi Pesanan
                    </button>
                </div>
            </form>
        </section>

        <!-- RIWAYAT PESANAN -->
        <section id="panel-riwayat" class="tab-panel hidden bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-7 space-y-5">
            <div class="pb-3 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <span class="font-mono-tech text-[11px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                        Riwayat Pesanan
                    </span>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-ink mt-2 tracking-tight">Riwayat Pesanan</h2>
                </div>
                <button type="button" onclick="switchTab('explore')" class="min-h-[38px] inline-flex items-center justify-center bg-yellow-bright hover:brightness-105 active:scale-[0.98] text-[#064E3B] font-extrabold px-4 py-2 rounded-xl text-xs shadow-2xs transition-all cursor-pointer">
                    &larr; Kembali ke Peta &amp; Katalog
                </button>
            </div>

            <div class="space-y-4">
                @forelse($historyOrders as $order)
                    @php
                        $rev = $order->submitted_review ?? null;
                        $courierRev = $order->submitted_courier_review ?? null;
                        $isCompleted = strtolower((string) $order->status) === 'completed';
                        $payMethod = strtolower((string) ($order->payment_method ?? 'cod'));
                        $isDigitalPaid = in_array($payMethod, $nonCodMethods, true) || !empty($order->payment_proof);
                        $rejectMsgs = $order->reject_messages ?? collect();
                        $proofUrls = $resolveDeliveryProofUrls($order);
                        $proofSrc = $proofUrls['primary'];
                        $proofFallback = $proofUrls['fallback'];
                    @endphp
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200/70">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech font-extrabold text-sm text-[#065F46]">{{ $order->order_code }}</span>
                                    <span class="text-xs text-ink-muted">&bull;</span>
                                    <span class="font-display font-extrabold text-sm text-ink">{{ $order->store_name }}</span>
                                </div>
                                <div class="font-mono-tech text-xs font-bold text-slate-600">
                                    Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-slate-600">
                                    <span class="font-mono-tech text-[11px] font-bold uppercase text-[#065F46]">Tanggal &amp; Jam:</span>
                                    <span class="font-mono-tech font-semibold text-ink">{{ $formatOrderDateTimeFull($order) }}</span>
                                </div>
                            </div>

                            <span class="font-mono-tech px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $isCompleted ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $formatOrderStatusLabel($order->status) }}
                            </span>
                        </div>

                        @if($isCompleted)
                            @php
                                $storeRatingVal = null;
                                $storeCommentVal = '';
                                if (!empty($rev)) {
                                    $storeRatingVal = is_object($rev) ? ($rev->rating ?? null) : (is_array($rev) ? ($rev['rating'] ?? null) : $rev);
                                    $storeCommentVal = is_object($rev) ? ($rev->comment ?? '') : (is_array($rev) ? ($rev['comment'] ?? '') : '');
                                } elseif (!empty($order->store_rating)) {
                                    $storeRatingVal = $order->store_rating;
                                    $storeCommentVal = $order->store_review_comment ?? ($order->review_comment ?? '');
                                }
                                $hasStoreRated = !empty($storeRatingVal) && (int) $storeRatingVal > 0;

                                $rawCourierRev = $courierRev
                                    ?? ($order->courier_review
                                    ?? ($order->courier_rating_data ?? null));

                                $courierRatingVal = null;
                                $courierCommentVal = '';
                                if (!empty($rawCourierRev)) {
                                    $courierRatingVal = is_object($rawCourierRev)
                                        ? ($rawCourierRev->rating ?? ($rawCourierRev->courier_rating ?? null))
                                        : (is_array($rawCourierRev)
                                            ? ($rawCourierRev['rating'] ?? ($rawCourierRev['courier_rating'] ?? null))
                                            : $rawCourierRev);
                                    $courierCommentVal = is_object($rawCourierRev)
                                        ? ($rawCourierRev->comment ?? ($rawCourierRev->courier_comment ?? ''))
                                        : (is_array($rawCourierRev)
                                            ? ($rawCourierRev['comment'] ?? ($rawCourierRev['courier_comment'] ?? ''))
                                            : '');
                                }

                                if (empty($courierRatingVal)) {
                                    $courierRatingVal = $order->courier_rating
                                        ?? ($order->rating_kurir
                                        ?? ($order->delivery_rating ?? null));
                                }
                                if ($courierCommentVal === '') {
                                    $courierCommentVal = $order->courier_review_comment
                                        ?? ($order->courier_comment
                                        ?? ($order->ulasan_kurir ?? ''));
                                }

                                $hasCourierRated = !empty($courierRatingVal) && (int) $courierRatingVal > 0;
                                $hasCourierTarget = !empty($order->kurir_target_id) || !empty($order->courier_id) || !empty($order->delivery_id);

                                $needsStoreRating = !$hasStoreRated;
                                $needsCourierRating = $hasCourierTarget && !$hasCourierRated;
                                $hasAnySubmittedReview = $hasStoreRated || $hasCourierRated;
                            @endphp

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" onclick="toggleDeliveryProof('deliveryProofBox-{{ $order->id }}')" class="bg-white hover:bg-emerald-50 border border-[#059669]/40 text-[#065F46] px-3.5 py-2 rounded-xl text-xs font-extrabold transition-colors cursor-pointer">
                                    Lihat Bukti Pesanan Selesai
                                </button>

                                @if($needsStoreRating || $needsCourierRating)
                                    <button type="button" onclick="toggleRatingBox('ratingBox-{{ $order->id }}')" class="bg-white hover:bg-amber-50 border border-amber-300 text-[#064E3B] px-3.5 py-2 rounded-xl text-xs font-extrabold transition-colors cursor-pointer">
                                        Beri Ulasan
                                    </button>
                                @endif

                                @if($hasAnySubmittedReview)
                                    <button type="button" onclick="toggleRatingBox('submittedReviewBox-{{ $order->id }}')" class="bg-white hover:bg-amber-50 border border-amber-300 text-[#064E3B] px-3.5 py-2 rounded-xl text-xs font-extrabold transition-colors cursor-pointer">
                                        Lihat Ulasan
                                    </button>
                                @endif
                            </div>

                            <div id="deliveryProofBox-{{ $order->id }}" class="bg-white border border-emerald-500/25 rounded-xl p-3.5 space-y-2">
                                <span class="font-mono-tech block text-[10px] font-bold uppercase tracking-wider text-[#065F46]">
                                    Bukti Foto Pesanan Selesai Diantar
                                </span>
                                @if(!empty($proofSrc))
                                    <div class="space-y-2">
                                        <a href="{{ $proofSrc }}" target="_blank" class="inline-block">
                                            <img
                                                src="{{ $proofSrc }}"
                                                @if(!empty($proofFallback))
                                                    data-fallback="{{ $proofFallback }}"
                                                    onerror="if(this.dataset.fallback && this.src !== this.dataset.fallback){ this.src = this.dataset.fallback; }"
                                                @endif
                                                alt="Bukti Foto Pengantaran {{ $order->order_code }}"
                                                class="w-56 max-h-48 object-cover rounded-xl border border-slate-200 bg-slate-50"
                                            >
                                        </a>
                                        <div>
                                            <a href="{{ $proofSrc }}" target="_blank" class="text-xs font-bold text-[#065F46] hover:underline">
                                                Buka Foto Ukuran Penuh &rarr;
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-xs text-ink-muted">
                                        Foto bukti pengiriman belum tersedia pada data pesanan ini.
                                    </p>
                                @endif
                            </div>

                            @if($hasAnySubmittedReview)
                                <div id="submittedReviewBox-{{ $order->id }}" class="hidden space-y-2.5">
                                    @if($hasStoreRated)
                                        <div class="bg-white border border-amber-300/80 rounded-xl p-3.5 space-y-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46]">
                                                    Rating Toko ({{ $order->store_name }}) &bull; Sudah Dirating
                                                </span>
                                                <span class="font-mono-tech text-sm font-extrabold text-amber-500">
                                                    @for($s = 1; $s <= 5; $s++)
                                                        <span class="{{ $s <= (int) $storeRatingVal ? 'text-amber-400' : 'text-slate-300' }}">&#9733;</span>
                                                    @endfor
                                                    <span class="text-xs text-ink ml-1">{{ (int) $storeRatingVal }} Bintang</span>
                                                </span>
                                            </div>
                                            @if(!empty($storeCommentVal))
                                                <p class="text-xs sm:text-sm text-slate-700">{{ $storeCommentVal }}</p>
                                            @endif
                                        </div>
                                    @endif

                                    @if($hasCourierRated)
                                        <div class="bg-white border border-amber-300/80 rounded-xl p-3.5 space-y-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-amber-900">
                                                    Rating Kurir ({{ $order->courier_name ?? 'Kurir' }}) &bull; Sudah Dirating
                                                </span>
                                                <span class="font-mono-tech text-sm font-extrabold text-amber-500">
                                                    @for($s = 1; $s <= 5; $s++)
                                                        <span class="{{ $s <= (int) $courierRatingVal ? 'text-amber-400' : 'text-slate-300' }}">&#9733;</span>
                                                    @endfor
                                                    <span class="text-xs text-ink ml-1">{{ (int) $courierRatingVal }} Bintang</span>
                                                </span>
                                            </div>
                                            @if(!empty($courierCommentVal))
                                                <p class="text-xs sm:text-sm text-slate-700">{{ $courierCommentVal }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($needsStoreRating || $needsCourierRating)
                                <div id="ratingBox-{{ $order->id }}" class="hidden space-y-3">
                                    @if($needsStoreRating)
                                        <form action="{{ route('customer.orders.review', $order->id) }}" method="POST" data-star-form class="bg-white border border-slate-200/90 rounded-xl p-3.5 space-y-3">
                                            @csrf
                                            <input type="hidden" name="target" value="store">
                                            <div class="space-y-1">
                                                <span class="font-mono-tech block text-[10px] font-bold uppercase tracking-wider text-[#065F46]">
                                                    Beri Rating Toko ({{ $order->store_name }}) &bull; Klik Bintang 1&ndash;5
                                                </span>
                                                <div class="flex items-center gap-1" data-star-group>
                                                    <input type="hidden" name="rating" value="5" data-star-input>
                                                    @for($star = 1; $star <= 5; $star++)
                                                        <button
                                                            type="button"
                                                            data-star-btn="{{ $star }}"
                                                            onclick="selectStarRating(this, {{ $star }})"
                                                            aria-label="Beri {{ $star }} bintang untuk toko"
                                                            class="text-2xl leading-none text-amber-400 hover:scale-110 transition-transform cursor-pointer focus:outline-none"
                                                        >&#9733;</button>
                                                    @endfor
                                                    <span class="font-mono-tech text-xs font-extrabold text-amber-700 ml-2" data-star-label>5 / 5</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-col sm:flex-row gap-2">
                                                <input type="text" name="comment" placeholder="Tulis ulasan untuk toko..." class="flex-1 border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2 text-xs sm:text-sm bg-surface outline-none">
                                                <button type="submit" class="bg-[#065F46] hover:bg-[#059669] text-white px-4 py-2 rounded-xl text-xs font-bold transition-colors shrink-0 cursor-pointer">
                                                    Kirim Rating Toko
                                                </button>
                                            </div>
                                        </form>
                                    @endif

                                    @if($needsCourierRating)
                                        <form action="{{ route('customer.orders.review', $order->id) }}" method="POST" data-star-form class="bg-white border border-amber-300/80 rounded-xl p-3.5 space-y-3">
                                            @csrf
                                            <input type="hidden" name="target" value="courier">
                                            <div class="space-y-1">
                                                <span class="font-mono-tech block text-[10px] font-bold uppercase tracking-wider text-amber-900">
                                                    Beri Rating Kurir ({{ $order->courier_name ?? 'Kurir' }}) &bull; Klik Bintang 1&ndash;5
                                                </span>
                                                <div class="flex items-center gap-1" data-star-group>
                                                    <input type="hidden" name="rating" value="5" data-star-input>
                                                    @for($star = 1; $star <= 5; $star++)
                                                        <button
                                                            type="button"
                                                            data-star-btn="{{ $star }}"
                                                            onclick="selectStarRating(this, {{ $star }})"
                                                            aria-label="Beri {{ $star }} bintang untuk kurir"
                                                            class="text-2xl leading-none text-amber-400 hover:scale-110 transition-transform cursor-pointer focus:outline-none"
                                                        >&#9733;</button>
                                                    @endfor
                                                    <span class="font-mono-tech text-xs font-extrabold text-amber-700 ml-2" data-star-label>5 / 5</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-col sm:flex-row gap-2">
                                                <input type="text" name="comment" placeholder="Tulis ulasan untuk kurir..." class="flex-1 border border-slate-200 focus:border-[#059669] focus:bg-white rounded-xl px-3.5 py-2 text-xs sm:text-sm bg-surface outline-none">
                                                <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-[#064E3B] px-4 py-2 rounded-xl text-xs font-extrabold transition-colors shrink-0 cursor-pointer">
                                                    Kirim Rating Kurir
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        @elseif($order->status === 'rejected')
                            <div class="space-y-2.5">
                                <button type="button" onclick="toggleCancelChat('customerCancelChat-{{ $order->id }}')" class="bg-white hover:bg-amber-50 border border-amber-300 text-[#064E3B] px-3.5 py-2 rounded-xl text-xs font-extrabold transition-colors cursor-pointer">
                                    Lihat Arsip Pembatalan
                                </button>

                                <div id="customerCancelChat-{{ $order->id }}" class="hidden bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
                                    <div class="px-4 py-3 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-8 h-8 rounded-full bg-yellow-bright text-[#064E3B] font-mono-tech text-xs font-extrabold flex items-center justify-center">
                                                CS
                                            </span>
                                            <div>
                                                <div class="font-display font-extrabold text-xs sm:text-sm">
                                                    Arsip Pembatalan &bull; <span class="font-mono-tech">{{ $order->order_code }}</span>
                                                </div>
                                                <div class="text-[11px] text-emerald-100">
                                                    {{ $isDigitalPaid ? 'Refund selesai dilakukan &bull; Sesi ditutup' : 'Pesanan COD ditolak (tanpa pengembalian dana)' }}
                                                </div>
                                            </div>
                                        </div>

                                        <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-white/20 text-white px-2.5 py-1 rounded-full">
                                            Sesi Berakhir
                                        </span>
                                    </div>

                                    <div class="p-4 bg-[#F8FAFC] space-y-3 max-h-56 overflow-y-auto text-xs">
                                        @forelse($rejectMsgs as $msg)
                                            @php $isFromStore = in_array($msg->sender_role, ['mitra', 'system'], true); @endphp
                                            <div class="flex flex-col {{ $isFromStore ? 'items-start' : 'items-end' }}">
                                                <span class="font-mono-tech text-[10px] font-bold text-slate-500 mb-1 px-1">
                                                    {{ $msg->sender_role === 'system' ? 'Sistem' : ($isFromStore ? 'Toko (' . ($order->store_name ?? 'Gerai') . ')' : 'Anda') }}
                                                </span>
                                                <div class="max-w-[85%] px-3.5 py-2.5 rounded-2xl whitespace-pre-line leading-relaxed shadow-2xs {{ $isFromStore ? 'bg-white border border-amber-300 text-slate-800 rounded-tl-sm font-medium' : 'bg-[#065F46] text-white rounded-tr-sm font-semibold' }}">
                                                    {{ $msg->message }}
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-xs text-ink-muted text-center py-2">
                                                Tidak ada catatan percakapan pembatalan.
                                            </div>
                                        @endforelse
                                    </div>

                                    <div class="px-4 py-3 bg-emerald-50 border-t border-emerald-200 text-xs font-bold text-[#065F46]">
                                        {{ $isDigitalPaid ? 'Dana refund telah diselesaikan oleh toko. Silakan cek saldo rekening/e-wallet Anda.' : 'Pesanan COD telah dibatalkan.' }}
                                    </div>
                                </div>
                            </div>
                        @elseif($order->status === 'cancelled')
                            <div class="text-xs text-ink-muted">
                                Pesanan dibatalkan.
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-10 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada riwayat pesanan.
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    <script>
        const MAX_RADIUS_KM = 3.0;
        const STORES_DATA = @json($storesPayload);
        const INITIAL_TAB = @json($initialTab);
        const OPEN_ACTIVE_ORDERS_ON_LOAD = @json((bool) session('open_active_orders', false));
        const OPEN_ACTIVE_CHAT_ORDER_ID = @json(session('open_chat_order_id'));

        let userLat = 0.5702;
        let userLng = 101.4255;
        let map, userMarker, radiusCircle;
        let storeMarkersLayer = L.layerGroup();

        let deliveryMap = null;
        let deliveryMarker = null;

        const PAYMENT_LABELS = {
            cod: 'COD (Bayar di Tempat / Gerai)',
            qris: 'QRIS',
            dana: 'E-Wallet \u2014 DANA',
            ovo: 'E-Wallet \u2014 OVO',
            shopeepay: 'E-Wallet \u2014 ShopeePay',
        };

        function formatRp(num) {
            return 'Rp' + Number(num || 0).toLocaleString('id-ID');
        }

        function haversineKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }

        function getActiveStore() {
            const selectedId = document.getElementById('storeSelect').value;
            return STORES_DATA.find(s => String(s.id) === String(selectedId) && s.is_open)
                || STORES_DATA.find(s => s.is_open)
                || null;
        }

        function selectStarRating(btnEl, value) {
            const group = btnEl.closest('[data-star-group]');
            if (!group) return;
            const ratingNum = Math.min(5, Math.max(1, Number(value) || 5));
            const input = group.querySelector('[data-star-input]');
            const label = group.querySelector('[data-star-label]');
            if (input) input.value = ratingNum;
            if (label) label.textContent = `${ratingNum} / 5`;

            group.querySelectorAll('[data-star-btn]').forEach(b => {
                const idx = Number(b.getAttribute('data-star-btn'));
                const active = idx <= ratingNum;
                b.classList.toggle('text-amber-400', active);
                b.classList.toggle('text-slate-300', !active);
            });
        }

        function openSeparatedReport(role) {
            const area = document.getElementById('separatedReportArea');
            const titleEl = document.getElementById('separatedReportTitle');
            const mitraBox = document.getElementById('separatedFormMitra');
            const kurirBox = document.getElementById('separatedFormKurir');
            if (!area) return;

            area.classList.remove('hidden');
            if (role === 'kurir') {
                if (titleEl) titleEl.textContent = 'Laporkan Kurir ke Admin';
                if (kurirBox) kurirBox.classList.remove('hidden');
                if (mitraBox) mitraBox.classList.add('hidden');
            } else {
                if (titleEl) titleEl.textContent = 'Laporkan Mitra Toko ke Admin';
                if (mitraBox) mitraBox.classList.remove('hidden');
                if (kurirBox) kurirBox.classList.add('hidden');
            }
            area.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function updatePaymentDestinationDisplay() {
            const store = getActiveStore();
            const method = (document.getElementById('paymentMethodSelect').value || 'cod').toLowerCase();
            const textEl = document.getElementById('paymentDestinationText');
            const qrisBox = document.getElementById('qrisPreviewContainer');
            const qrisImg = document.getElementById('qrisPreviewImage');
            const qrisLink = document.getElementById('qrisFullLink');
            const qrisOpenTab = document.getElementById('qrisOpenTabBtn');
            const nonQrisBox = document.getElementById('nonQrisProofContainer');
            const mainProofInput = document.getElementById('paymentProofInput');
            const fallbackProofInput = document.getElementById('paymentProofInputFallback');
            if (!textEl) return;

            const cfg = (store && store.payment_config) ? store.payment_config : {};
            const hasQrisImage = Boolean(cfg.qris_image && String(cfg.qris_image).trim() !== '');
            const isQris = method === 'qris';

            if (qrisBox && qrisImg) {
                if (isQris && hasQrisImage) {
                    qrisImg.src = cfg.qris_image;
                    if (qrisLink) qrisLink.href = cfg.qris_image;
                    if (qrisOpenTab) qrisOpenTab.href = cfg.qris_image;
                    qrisBox.classList.remove('hidden');
                } else {
                    qrisImg.src = '';
                    qrisBox.classList.add('hidden');
                }
            }

            if (nonQrisBox) {
                nonQrisBox.classList.toggle('hidden', isQris && hasQrisImage);
            }

            if (mainProofInput && fallbackProofInput) {
                if (isQris && hasQrisImage) {
                    mainProofInput.setAttribute('name', 'payment_proof');
                    fallbackProofInput.removeAttribute('name');
                } else {
                    fallbackProofInput.setAttribute('name', 'payment_proof');
                    mainProofInput.removeAttribute('name');
                }
            }

            if (method === 'cod') {
                textEl.textContent = 'Bayar langsung saat pesanan diterima atau di gerai.';
            } else if (method === 'qris') {
                if (cfg.qris_info && hasQrisImage) {
                    textEl.textContent = `QRIS Gerai (${cfg.qris_info}) \u2014 Scan kode QR di bawah.`;
                } else if (hasQrisImage) {
                    textEl.textContent = 'Scan kode QRIS gerai di bawah.';
                } else if (cfg.qris_info) {
                    textEl.textContent = `QRIS Gerai: ${cfg.qris_info} (gambar QRIS belum diunggah gerai).`;
                } else {
                    textEl.textContent = 'Gambar / detail QRIS belum diatur oleh gerai.';
                }
            } else if (method === 'dana') {
                textEl.textContent = cfg.dana_number ? `No. DANA: ${cfg.dana_number}` : 'Nomor DANA belum diisi gerai.';
            } else if (method === 'ovo') {
                textEl.textContent = cfg.ovo_number ? `No. OVO: ${cfg.ovo_number}` : 'Nomor OVO belum diisi gerai.';
            } else if (method === 'shopeepay') {
                textEl.textContent = cfg.shopeepay_number ? `No. ShopeePay: ${cfg.shopeepay_number}` : 'Nomor ShopeePay belum diisi gerai.';
            }
        }

        function refreshPaymentMethodsForStore() {
            const store = getActiveStore();
            const select = document.getElementById('paymentMethodSelect');
            if (!select) return;

            const cfg = (store && store.payment_config) ? store.payment_config : {};
            const allowed = (Array.isArray(cfg.enabled) && cfg.enabled.length > 0)
                ? cfg.enabled
                : ['cod', 'qris', 'dana', 'ovo', 'shopeepay'];

            const prevValue = select.value;
            select.innerHTML = '';

            allowed.forEach(code => {
                const key = String(code).toLowerCase();
                if (!PAYMENT_LABELS[key]) return;
                const opt = document.createElement('option');
                opt.value = key;
                opt.textContent = PAYMENT_LABELS[key];
                select.appendChild(opt);
            });

            if (Array.from(select.options).some(o => o.value === prevValue)) {
                select.value = prevValue;
            }

            updatePaymentDestinationDisplay();
        }

        function refreshPricingOptionsForStore() {
            const store = getActiveStore();
            const paper = document.getElementById('paperSelect').value;
            const side = document.getElementById('sideSelect').value;
            const colorSelect = document.getElementById('colorSelect');
            const bindingSelect = document.getElementById('bindingSelect');

            const pricings = (store && Array.isArray(store.pricings)) ? store.pricings : [];
            const bindings = (store && store.bindings) ? store.bindings : {
                staple: 1000,
                softcover: 5000,
                spiral: 7000,
                hardcover: 15000,
            };

            function findPagePrice(mode) {
                const exact = pricings.find(p =>
                    String(p.paper_size).toUpperCase() === String(paper).toUpperCase() &&
                    String(p.color_mode).toLowerCase() === mode &&
                    String(p.print_side).toLowerCase() === String(side).toLowerCase()
                );
                if (exact) return Number(exact.price_per_page);

                const fallbackMode = pricings.find(p =>
                    String(p.paper_size).toUpperCase() === String(paper).toUpperCase() &&
                    String(p.color_mode).toLowerCase() === mode
                );
                if (fallbackMode) return Number(fallbackMode.price_per_page);

                const anyMode = pricings.find(p => String(p.color_mode).toLowerCase() === mode);
                if (anyMode) return Number(anyMode.price_per_page);

                return mode === 'color' ? 1500 : 500;
            }

            const bwRate = findPagePrice('bw');
            const colorRate = findPagePrice('color');

            Array.from(colorSelect.options).forEach(opt => {
                if (opt.value === 'bw') {
                    opt.textContent = `Hitam Putih (${formatRp(bwRate)}/hal)`;
                } else if (opt.value === 'color') {
                    opt.textContent = `Berwarna / Full Color (${formatRp(colorRate)}/hal)`;
                }
            });

            const bindingLabels = {
                none: 'Tanpa Jilid (Rp0)',
                staple: `Staples (+${formatRp(bindings.staple ?? 1000)})`,
                softcover: `Jilid Softcover (+${formatRp(bindings.softcover ?? 5000)})`,
                spiral: `Jilid Spiral (+${formatRp(bindings.spiral ?? 7000)})`,
                hardcover: `Jilid Hardcover (+${formatRp(bindings.hardcover ?? 15000)})`,
            };

            Array.from(bindingSelect.options).forEach(opt => {
                if (bindingLabels[opt.value]) {
                    opt.textContent = bindingLabels[opt.value];
                }
            });
        }

        function initMap() {
            map = L.map('customerMap').setView([userLat, userLng], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const userIcon = L.divIcon({
                className: '',
                html: '<div style="width:18px;height:18px;background:#2563eb;border:3px solid #fff;border-radius:9999px;box-shadow:0 2px 8px rgba(0,0,0,.35);"></div>',
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });

            userMarker = L.marker([userLat, userLng], { draggable: true, icon: userIcon })
                .addTo(map)
                .bindPopup('<strong>Lokasi Anda</strong><br>Geser pin atau klik peta untuk mengubah titik.');

            radiusCircle = L.circle([userLat, userLng], {
                radius: MAX_RADIUS_KM * 1000,
                color: '#065F46',
                fillColor: '#10b981',
                fillOpacity: 0.12,
                weight: 2
            }).addTo(map);

            storeMarkersLayer.addTo(map);

            userMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                updateUserPosition(pos.lat, pos.lng);
            });

            map.on('click', function (e) {
                updateUserPosition(e.latlng.lat, e.latlng.lng);
            });

            updateUserPosition(userLat, userLng);
            detectUserGPS();
        }

        function initDeliveryPinMap() {
            if (deliveryMap) {
                setTimeout(() => deliveryMap.invalidateSize(), 150);
                return;
            }

            const startLat = Number(document.getElementById('deliveryLatInput').value || userLat);
            const startLng = Number(document.getElementById('deliveryLngInput').value || userLng);

            deliveryMap = L.map('deliveryPinMap').setView([startLat, startLng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(deliveryMap);

            deliveryMarker = L.marker([startLat, startLng], { draggable: true }).addTo(deliveryMap);
            setDeliveryPinCoord(startLat, startLng);

            deliveryMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                setDeliveryPinCoord(pos.lat, pos.lng);
            });

            deliveryMap.on('click', function (e) {
                deliveryMarker.setLatLng([e.latlng.lat, e.latlng.lng]);
                setDeliveryPinCoord(e.latlng.lat, e.latlng.lng);
            });
        }

        function setDeliveryPinCoord(lat, lng) {
            document.getElementById('deliveryLatInput').value = lat.toFixed(6);
            document.getElementById('deliveryLngInput').value = lng.toFixed(6);
            const label = document.getElementById('deliveryPinCoordLabel');
            if (label) {
                label.textContent = `Pinpoint: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            }
            calculateEstimate();
        }

        function toggleDeliveryMap() {
            const wrapper = document.getElementById('deliveryPinMapWrapper');
            if (!wrapper) return;
            const willShow = wrapper.classList.contains('hidden');
            wrapper.classList.toggle('hidden', !willShow);
            if (willShow) {
                initDeliveryPinMap();
            }
        }

        function detectUserGPS() {
            if (!navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    updateUserPosition(pos.coords.latitude, pos.coords.longitude);
                    map.setView([pos.coords.latitude, pos.coords.longitude], 14);
                    document.getElementById('locationStatusText').textContent =
                        'Lokasi GPS terdeteksi. Lingkaran hijau menunjukkan batas layanan maksimal 3 km.';
                },
                () => {
                    document.getElementById('locationStatusText').textContent =
                        'Menggunakan titik default area kampus. Klik pada peta untuk memilih lokasi Anda.';
                },
                { timeout: 6000 }
            );
        }

        function updateUserPosition(lat, lng) {
            userLat = lat;
            userLng = lng;
            userMarker.setLatLng([lat, lng]);
            radiusCircle.setLatLng([lat, lng]);
            document.getElementById('coordLabel').textContent = lat.toFixed(5) + ', ' + lng.toFixed(5);
            if (!deliveryMarker) {
                document.getElementById('deliveryLatInput').value = lat.toFixed(6);
                document.getElementById('deliveryLngInput').value = lng.toFixed(6);
            }
            renderStoreCatalog();
        }

        function syncSelectedStoreDisplay(store) {
            if (!store || !store.is_open) return;
            const storeInput = document.getElementById('storeSelect');
            if (storeInput) storeInput.value = store.id;

            const nameEl = document.getElementById('selectedStoreName');
            const addrEl = document.getElementById('selectedStoreAddress');
            const metaEl = document.getElementById('selectedStoreMeta');

            if (nameEl) nameEl.textContent = store.name;
            if (addrEl) addrEl.textContent = store.address;
            if (metaEl) {
                metaEl.textContent = typeof store.distance === 'number'
                    ? `${store.distance.toFixed(2)} km \u2022 \u2605 ${store.rating.toFixed(1)}`
                    : `\u2605 ${store.rating.toFixed(1)}`;
            }

            refreshPaymentMethodsForStore();
            refreshPricingOptionsForStore();
            calculateEstimate();
        }

        function getEnrichedStores() {
            return STORES_DATA.map(store => {
                const dist = haversineKm(userLat, userLng, store.latitude, store.longitude);
                const withinRadius = dist <= MAX_RADIUS_KM;
                return { ...store, distance: dist, withinRadius };
            }).sort((a, b) => {
                if (a.withinRadius !== b.withinRadius) return a.withinRadius ? -1 : 1;
                return a.distance - b.distance;
            });
        }

        function renderStoreCatalog() {
            const query = (document.getElementById('catalogSearch').value || '').toLowerCase();
            storeMarkersLayer.clearLayers();

            const enriched = getEnrichedStores();
            const withinCount = enriched.filter(s => s.withinRadius).length;
            document.getElementById('withinRadiusCount').textContent = withinCount;

            const currentId = document.getElementById('storeSelect').value;
            const matchedStore = enriched.find(s => String(s.id) === String(currentId) && s.is_open)
                || enriched.find(s => s.withinRadius && s.is_open)
                || enriched.find(s => s.is_open);
            syncSelectedStoreDisplay(matchedStore);

            const grid = document.getElementById('catalogGrid');
            grid.innerHTML = '';

            const filtered = enriched.filter(s =>
                (s.name + ' ' + s.address).toLowerCase().includes(query)
            );

            if (filtered.length === 0) {
                grid.innerHTML = '<div class="text-center py-6 text-sm text-ink-muted">Tidak ada gerai terverifikasi yang cocok dengan pencarian.</div>';
                return;
            }

            filtered.forEach((store, index) => {
                const canOrder = store.withinRadius && store.is_open;
                const markerColor = store.withinRadius ? '#059669' : '#e11d48';
                const icon = L.divIcon({
                    className: '',
                    html: `<div style="background:${markerColor};color:#fff;font-weight:800;font-size:11px;padding:4px 8px;border-radius:9999px;border:2px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);white-space:nowrap;">${store.distance.toFixed(1)} km</div>`,
                    iconSize: [58, 26],
                    iconAnchor: [29, 13]
                });

                const popupAction = canOrder
                    ? `<button type="button" onclick="selectStoreAndOrder(${store.id})" style="margin-top:8px;background:#065F46;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-weight:700;font-size:12px;cursor:pointer;">Pesan di Sini</button>`
                    : !store.is_open
                        ? `<div style="margin-top:6px;color:#475569;font-weight:700;font-size:11px;">Toko Tutup \u2014 Tidak bisa memesan</div>`
                        : `<div style="margin-top:6px;color:#be123c;font-weight:700;font-size:11px;">Melebihi batas 3 km</div>`;

                L.marker([store.latitude, store.longitude], { icon })
                    .addTo(storeMarkersLayer)
                    .bindPopup(`<strong>${store.name}</strong><br><span style="font-size:12px;">${store.address}</span><br><span style="font-size:12px;font-weight:700;">Jarak: ${store.distance.toFixed(2)} km \u2022 \u2605 ${store.rating.toFixed(1)}</span><br>${popupAction}`);

                const isNearestTop = index === 0 && store.withinRadius;
                const priceRows = store.pricings.length > 0
                    ? store.pricings.map(p => `<div class="flex justify-between text-xs text-slate-600"><span>${p.paper_size} \u2022 ${p.color_mode.toUpperCase()} (${p.print_side})</span><span class="font-mono-tech font-bold text-[#065F46]">${formatRp(p.price_per_page)}/hal</span></div>`).join('')
                    : `<div class="flex justify-between text-xs text-slate-600"><span>A4 Hitam Putih</span><span class="font-mono-tech font-bold text-[#065F46]">Rp500/hal</span></div>
                       <div class="flex justify-between text-xs text-slate-600"><span>A4 Berwarna</span><span class="font-mono-tech font-bold text-[#065F46]">Rp1.500/hal</span></div>`;

                const card = document.createElement('div');
                card.className = `rounded-xl p-4 border transition-all duration-200 hover:-translate-y-0.5 ${
                    isNearestTop
                        ? 'bg-gradient-to-br from-amber-50/90 via-yellow-50/70 to-surface-muted/60 border-amber-300 shadow-2xs'
                        : canOrder
                            ? 'bg-white border-slate-200/90 hover:border-[#059669]/40'
                            : 'bg-slate-50/80 border-slate-200/70 opacity-75'
                }`;

                card.innerHTML = `
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            ${isNearestTop ? '<span class="font-mono-tech bg-yellow-bright text-[#064E3B] text-[10px] font-extrabold px-2 py-0.5 rounded">\u2605 PALING DEKAT</span>' : ''}
                            <span class="font-mono-tech text-[11px] font-bold px-2 py-0.5 rounded ${store.withinRadius ? 'bg-surface-muted text-[#065F46]' : 'bg-rose-100 text-rose-700'}">
                                ${store.distance.toFixed(2)} km
                            </span>
                        </div>
                        <span class="text-xs font-bold px-2 py-0.5 rounded ${store.is_open ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'}">
                            ${store.is_open ? 'Buka' : 'Tutup'}
                        </span>
                    </div>

                    <h3 class="font-display font-extrabold text-sm sm:text-base text-ink">${store.name}</h3>
                    <p class="text-xs text-ink-muted mt-0.5 leading-relaxed">${store.address}</p>
                    <div class="font-mono-tech text-xs font-bold text-amber-600 mt-1">\u2605 ${store.rating.toFixed(1)} / 5.0</div>

                    <div class="mt-3.5 pt-3 border-t border-slate-200/70 space-y-1">
                        ${priceRows}
                    </div>

                    <div class="mt-3.5 pt-3 border-t border-slate-200/70 flex gap-2">
                        <button type="button" onclick="focusStoreOnMap(${store.latitude}, ${store.longitude})" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-surface text-xs font-bold text-slate-700 transition-colors cursor-pointer">
                            Peta
                        </button>
                        ${
                            canOrder
                                ? `<button type="button" onclick="selectStoreAndOrder(${store.id})" class="flex-1 bg-yellow-bright hover:brightness-105 text-[#064E3B] font-extrabold py-1.5 rounded-lg text-xs transition-all cursor-pointer">Pesan di Gerai Ini</button>`
                                : !store.is_open
                                    ? `<button type="button" disabled class="flex-1 bg-slate-200 text-slate-500 font-bold py-1.5 rounded-lg text-xs cursor-not-allowed">Toko Tutup</button>`
                                    : `<button type="button" disabled class="flex-1 bg-slate-200 text-slate-500 font-bold py-1.5 rounded-lg text-xs cursor-not-allowed">&gt; 3 KM</button>`
                        }
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function goToNearestStoreCatalog() {
            switchTab('explore');
            renderStoreCatalog();
            const nearest = getEnrichedStores().find(s => s.withinRadius) || getEnrichedStores()[0];
            if (nearest && map) {
                map.setView([nearest.latitude, nearest.longitude], 15);
            }
            const catEl = document.getElementById('catalogSection');
            if (catEl) {
                const gridEl = document.getElementById('catalogGrid');
                if (gridEl) gridEl.scrollTop = 0;
                catEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function goToActiveOrders() {
            switchTab('explore');
            const box = document.getElementById('activeOrdersBox');
            if (box) {
                box.classList.remove('hidden');
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function goToCompletedHistory() {
            switchTab('riwayat');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function focusStoreOnMap(lat, lng) {
            map.setView([lat, lng], 16);
            document.getElementById('customerMap').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function selectStoreAndOrder(storeId) {
            const store = STORES_DATA.find(s => String(s.id) === String(storeId));
            if (!store || !store.is_open) return;
            const dist = haversineKm(userLat, userLng, store.latitude, store.longitude);
            syncSelectedStoreDisplay({ ...store, distance: dist });
            switchTab('pesan');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function switchTab(tabName) {
            try {
                localStorage.setItem('kitaprint_customer_tab', tabName);
            } catch (e) {}

            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            const activePanel = document.getElementById('panel-' + tabName);
            if (activePanel) {
                activePanel.classList.remove('hidden');
                activePanel.classList.add('is-visible');
            }

            if (tabName === 'explore' && map) {
                setTimeout(() => map.invalidateSize(), 150);
            }
            if (tabName === 'pesan' && deliveryMap) {
                setTimeout(() => deliveryMap.invalidateSize(), 150);
            }
        }

        document.getElementById('docInput').addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file) return;
            document.getElementById('docInfo').textContent = 'Berkas terpilih: ' + file.name;

            if (file.type === 'application/pdf' && window.pdfjsLib) {
                const arrayBuffer = await file.arrayBuffer();
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                document.getElementById('pagesInput').value = pdf.numPages;
                document.getElementById('docInfo').textContent = 'Berkas: ' + file.name + ' \u2022 Terdeteksi ' + pdf.numPages + ' halaman';
                calculateEstimate();
            }
        });

        function calculateEstimate() {
            const store = getActiveStore();
            const pages = parseInt(document.getElementById('pagesInput').value) || 1;
            const copies = parseInt(document.getElementById('copiesInput').value) || 1;
            const paper = document.getElementById('paperSelect').value;
            const mode = document.getElementById('colorSelect').value;
            const side = document.getElementById('sideSelect').value;
            const bindingType = document.getElementById('bindingSelect').value;

            const pricings = (store && Array.isArray(store.pricings)) ? store.pricings : [];
            const bindings = (store && store.bindings) ? store.bindings : {
                staple: 1000,
                softcover: 5000,
                spiral: 7000,
                hardcover: 15000,
            };

            const exact = pricings.find(p =>
                String(p.paper_size).toUpperCase() === String(paper).toUpperCase() &&
                String(p.color_mode).toLowerCase() === mode &&
                String(p.print_side).toLowerCase() === String(side).toLowerCase()
            );
            const fallbackMode = pricings.find(p =>
                String(p.paper_size).toUpperCase() === String(paper).toUpperCase() &&
                String(p.color_mode).toLowerCase() === mode
            );
            const anyMode = pricings.find(p => String(p.color_mode).toLowerCase() === mode);

            const colorRate = exact
                ? Number(exact.price_per_page)
                : fallbackMode
                    ? Number(fallbackMode.price_per_page)
                    : anyMode
                        ? Number(anyMode.price_per_page)
                        : (mode === 'color' ? 1500 : 500);

            const bindingFee = bindingType === 'none' ? 0 : Number(bindings[bindingType] ?? 0);

            let deliveryFee = 0;
            const deliveryType = document.getElementById('deliverySelect').value;
            const infoEl = document.getElementById('storeToPinpointInfo');
            const courierOptEl = document.getElementById('courierDeliveryOption');

            if (deliveryType === 'courier') {
                const rawLat = parseFloat(document.getElementById('deliveryLatInput').value);
                const rawLng = parseFloat(document.getElementById('deliveryLngInput').value);

                if (store && !Number.isNaN(rawLat) && !Number.isNaN(rawLng)) {
                    const distFromStore = haversineKm(store.latitude, store.longitude, rawLat, rawLng);
                    const tierKm = Math.min(3, Math.max(1, Math.ceil(distFromStore || 1)));
                    deliveryFee = tierKm * 3000;

                    if (infoEl) {
                        if (distFromStore > 3.0) {
                            infoEl.className = 'font-mono-tech text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2';
                            infoEl.textContent = `Jarak dari gerai ke titik antar: ${distFromStore.toFixed(2)} km (Melebihi batas maks. 3 km!)`;
                        } else {
                            infoEl.className = 'font-mono-tech text-xs font-bold text-[#065F46] bg-surface-muted border border-[#059669]/20 rounded-xl px-3 py-2';
                            infoEl.textContent = `Jarak dari gerai ke titik antar: ${distFromStore.toFixed(2)} km \u2022 Ongkir (${tierKm} km): ${formatRp(deliveryFee)}`;
                        }
                    }
                    if (courierOptEl) {
                        courierOptEl.textContent = `Antar Kurir (${distFromStore.toFixed(2)} km \u2022 +${formatRp(deliveryFee)})`;
                    }
                } else {
                    deliveryFee = 3000;
                    if (infoEl) {
                        infoEl.className = 'font-mono-tech text-xs font-bold text-[#065F46] bg-surface-muted border border-[#059669]/20 rounded-xl px-3 py-2';
                        infoEl.textContent = 'Jarak dari gerai ke titik antar: \u2264 1.00 km \u2022 Ongkir: Rp3.000';
                    }
                    if (courierOptEl) {
                        courierOptEl.textContent = 'Antar Kurir (Rp3.000 / km, maks. 3 km)';
                    }
                }
            } else {
                if (infoEl) {
                    infoEl.className = 'font-mono-tech text-xs font-bold text-[#065F46] bg-surface-muted border border-[#059669]/20 rounded-xl px-3 py-2';
                    infoEl.textContent = 'Ambil Mandiri di Gerai \u2022 Ongkir: Rp0';
                }
                if (courierOptEl) {
                    courierOptEl.textContent = 'Antar Kurir (Rp3.000 / km, maks. 3 km)';
                }
            }

            const expressFee = document.getElementById('expressCheck').checked ? 2000 : 0;

            const total = (pages * colorRate * copies) + (bindingFee * copies) + expressFee + deliveryFee;
            document.getElementById('estimateText').innerText = formatRp(total);
        }

        function toggleDeliveryProof(boxId) {
            const el = document.getElementById(boxId);
            if (el) {
                el.classList.toggle('hidden');
            }
        }

        function toggleRatingBox(boxId) {
            const el = document.getElementById(boxId);
            if (el) {
                el.classList.toggle('hidden');
            }
        }

        function toggleCancelChat(boxId) {
            const el = document.getElementById(boxId);
            if (el) {
                el.classList.toggle('hidden');
            }
        }

        document.getElementById('paymentMethodSelect').addEventListener('change', updatePaymentDestinationDisplay);

        ['pagesInput', 'copiesInput', 'paperSelect', 'colorSelect', 'sideSelect', 'bindingSelect', 'deliverySelect', 'expressCheck'].forEach(id => {
            document.getElementById(id).addEventListener('change', function () {
                if (id === 'paperSelect' || id === 'sideSelect') {
                    refreshPricingOptionsForStore();
                }
                document.getElementById('addressBox').classList.toggle('hidden', document.getElementById('deliverySelect').value !== 'courier');
                calculateEstimate();
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            initMap();
            let startTab = INITIAL_TAB;
            if (!startTab || startTab === 'explore') {
                try {
                    const savedTab = localStorage.getItem('kitaprint_customer_tab');
                    if (savedTab && ['explore', 'pesan', 'riwayat'].includes(savedTab)) {
                        startTab = savedTab;
                    }
                } catch (e) {}
            }
            if (OPEN_ACTIVE_ORDERS_ON_LOAD || OPEN_ACTIVE_CHAT_ORDER_ID) {
                startTab = 'explore';
            }
            switchTab(startTab || 'explore');
            refreshPaymentMethodsForStore();
            refreshPricingOptionsForStore();
            calculateEstimate();

            if (OPEN_ACTIVE_ORDERS_ON_LOAD || OPEN_ACTIVE_CHAT_ORDER_ID) {
                const box = document.getElementById('activeOrdersBox');
                if (box) {
                    box.classList.remove('hidden');
                }
                if (OPEN_ACTIVE_CHAT_ORDER_ID) {
                    const chatEl = document.getElementById('activeCustomerCancelChat-' + OPEN_ACTIVE_CHAT_ORDER_ID);
                    if (chatEl) {
                        chatEl.classList.remove('hidden');
                        chatEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else if (box) {
                    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }

            const navEl = document.getElementById('siteNav');
            if (navEl) {
                const syncNavScroll = () => {
                    navEl.classList.toggle('shadow-xs', window.scrollY > 12);
                };
                syncNavScroll();
                window.addEventListener('scroll', syncNavScroll, { passive: true });
            }
        });
    </script>
</body>
</html>
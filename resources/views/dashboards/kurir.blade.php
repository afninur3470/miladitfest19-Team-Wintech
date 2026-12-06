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
                    {{ auth()->user()->name }} &bull; <span class="font-mono-tech ml-1">KURIR</span>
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
        $statBox = $stats ?? [
            'available_count' => 0,
            'active_count' => 0,
            'completed_count' => 0,
            'total_earnings' => 0,
        ];
        $availList = $availableDeliveries ?? collect();
        $activeList = $activeDeliveries ?? collect();
        $completedList = $completedDeliveries ?? collect();

        $resolveJarakDanOngkir = function ($delivery): array {
            $rawDist = $delivery->distance_km
                ?? ($delivery->delivery_distance
                ?? ($delivery->distance
                ?? ($delivery->jarak_km
                ?? ($delivery->jarak ?? null))));

            $distKm = null;
            if ($rawDist !== null && $rawDist !== '' && is_numeric($rawDist)) {
                $distKm = max(0.0, (float) $rawDist);
            } else {
                $sLat = $delivery->store_latitude ?? ($delivery->store_lat ?? null);
                $sLng = $delivery->store_longitude ?? ($delivery->store_lng ?? null);
                $dLat = $delivery->delivery_latitude ?? ($delivery->delivery_lat ?? ($delivery->dest_lat ?? null));
                $dLng = $delivery->delivery_longitude ?? ($delivery->delivery_lng ?? ($delivery->dest_lng ?? null));

                if (is_numeric($sLat) && is_numeric($sLng) && is_numeric($dLat) && is_numeric($dLng)) {
                    $earthRadius = 6371.0;
                    $dLatRad = deg2rad((float) $dLat - (float) $sLat);
                    $dLngRad = deg2rad((float) $dLng - (float) $sLng);
                    $a = sin($dLatRad / 2) ** 2
                        + cos(deg2rad((float) $sLat)) * cos(deg2rad((float) $dLat)) * (sin($dLngRad / 2) ** 2);
                    $distKm = $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
                }
            }

            $rawFee = $delivery->calculated_earning
                ?? ($delivery->courier_earning
                ?? ($delivery->delivery_fee
                ?? ($delivery->shipping_fee
                ?? ($delivery->courier_fee
                ?? ($delivery->ongkir ?? null)))));

            if ($rawFee !== null && $rawFee !== '' && is_numeric($rawFee) && (int) $rawFee > 0) {
                $ongkir = (int) $rawFee;
            } elseif ($distKm !== null) {
                $tierKm = min(3, max(1, (int) ceil($distKm > 0 ? $distKm : 1)));
                $ongkir = $tierKm * 3000;
            } else {
                $ongkir = 3000;
            }

            if ($distKm !== null) {
                $jarakLabel = number_format($distKm, 2, '.', '') . ' km';
            } else {
                $estKm = max(1, (int) round($ongkir / 3000));
                $jarakLabel = '≤ ' . $estKm . '.00 km';
            }

            return [
                'jarak' => $jarakLabel,
                'ongkir' => $ongkir,
            ];
        };
    @endphp

    <!-- Hero Banner -->
    <header class="bg-gradient-to-br from-[#064E3B] via-[#059669] to-[#14B8A6] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-16">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 bg-yellow-bright text-[#064E3B] font-mono-tech text-[11px] font-extrabold px-3 py-1 rounded-full shadow-2xs">
                    <span>DASHBOARD KURIR</span>
                    <span>&bull;</span>
                    <span>PENGANTARAN CEPAT &le; 3 KM</span>
                </div>
                <h1 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight">
                    Manajemen Pengantaran Kurir
                </h1>
                <p class="text-xs sm:text-sm text-emerald-50/95 max-w-2xl">
                    Ambil tugas pengantaran tersedia, perbarui status penjemputan hingga selesai secara berurutan, dan unggah bukti foto saat pesanan tiba di customer.
                </p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-14 space-y-6">

        <!-- KPI Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Siap Diambil</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-ink mt-1">{{ $statBox['available_count'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Pengiriman Aktif</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $statBox['active_count'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Riwayat Selesai</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-[#065F46] mt-1">{{ $statBox['completed_count'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-amber-300/80 shadow-xs">
                <div class="text-xs font-bold text-[#065F46]">Total Pendapatan (Ongkir)</div>
                <div class="font-mono-tech text-2xl sm:text-3xl font-extrabold text-[#065F46] mt-1">
                    Rp{{ number_format((int) ($statBox['total_earnings'] ?? 0), 0, ',', '.') }}
                </div>
            </div>
        </div>

        @if(!empty($isSuspended))
            <div class="bg-rose-50 border-l-4 border-rose-600 text-rose-900 px-5 py-3.5 rounded-xl border border-rose-200 text-sm font-semibold">
                Akun kurir Anda sedang dibekukan oleh Admin. Anda tidak dapat mengambil tugas baru atau memperbarui status pengiriman.
            </div>
        @endif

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

        <!-- 1. DAFTAR PENGIRIMAN SIAP DIAMBIL -->
        <section class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#064E3B] bg-yellow-bright px-2.5 py-1 rounded-md">
                    Tugas Tersedia
                </span>
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                    Daftar Pengiriman Siap Diambil
                </h2>
            </div>

            <div class="space-y-3">
                @forelse($availList as $delivery)
                    @php
                        $infoTugas = $resolveJarakDanOngkir($delivery);
                    @endphp
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono-tech font-extrabold text-sm sm:text-base text-[#065F46]">{{ $delivery->order_code }}</span>
                                <span class="text-xs text-ink-muted">&bull; {{ $delivery->store_name ?? 'Gerai Mitra' }}</span>
                                @if(!empty($delivery->is_express))
                                    <span class="font-mono-tech text-[10px] font-extrabold uppercase bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full">
                                        KILAT
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs text-ink-muted">
                                Ambil di: <strong class="text-ink">{{ $delivery->store_address ?? '-' }}</strong>
                            </div>
                            <div class="text-xs text-ink-muted">
                                Tujuan: <strong class="text-ink">{{ $delivery->delivery_address ?? '-' }}</strong>
                                @if(!empty($delivery->customer_name))
                                    <span>({{ $delivery->customer_name }}{{ !empty($delivery->customer_phone) ? ' &bull; ' . $delivery->customer_phone : '' }})</span>
                                @endif
                            </div>

                            <!-- Keterangan Jarak & Ongkir -->
                            <div class="pt-1 flex flex-wrap items-center gap-2">
                                <span class="font-mono-tech inline-flex items-center gap-1.5 bg-surface-muted text-[#065F46] border border-[#059669]/25 px-3 py-1 rounded-lg text-xs font-extrabold">
                                    <span>Jarak:</span>
                                    <span>{{ $infoTugas['jarak'] }}</span>
                                </span>
                                <span class="font-mono-tech inline-flex items-center gap-1.5 bg-amber-100 text-[#064E3B] border border-amber-300 px-3 py-1 rounded-lg text-xs font-extrabold">
                                    <span>Ongkir:</span>
                                    <span>Rp{{ number_format($infoTugas['ongkir'], 0, ',', '.') }}</span>
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('kurir.deliveries.accept', $delivery->id) }}" method="POST" class="shrink-0">
                            @csrf
                            <button
                                type="submit"
                                @disabled(!empty($isSuspended))
                                class="w-full sm:w-auto px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all {{ !empty($isSuspended) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-yellow-bright hover:brightness-105 text-[#064E3B] cursor-pointer' }}"
                            >
                                Ambil Tugas
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada tugas pengiriman baru yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 2. PENGIRIMAN AKTIF -->
        <section class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                    Pengiriman Aktif
                </span>
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                    Update Status Penjemputan &amp; Bukti Foto Pengantaran
                </h2>
            </div>

            <div class="space-y-4">
                @forelse($activeList as $delivery)
                    @php
                        $deliveryStatus = strtolower((string) ($delivery->status ?? 'accepted'));
                        $isPickedUp = in_array($deliveryStatus, ['picked_up', 'sudah_dijemput', 'sudah_dijemput_kurir', 'sedang_diantar', 'on_the_way', 'delivered', 'completed'], true);
                        $isOnTheWay = in_array($deliveryStatus, ['sedang_diantar', 'on_the_way', 'delivered', 'completed'], true);
                        $isDelivered = in_array($deliveryStatus, ['delivered', 'completed'], true);
                        $infoAktif = $resolveJarakDanOngkir($delivery);

                        $statusBadgeLabel = match ($deliveryStatus) {
                            'picked_up', 'sudah_dijemput', 'sudah_dijemput_kurir' => 'SUDAH DIJEMPUT',
                            'sedang_diantar', 'on_the_way' => 'SEDANG DIANTAR',
                            'delivered', 'completed' => 'COMPLETED',
                            default => strtoupper(str_replace('_', ' ', $deliveryStatus)),
                        };
                    @endphp

                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-5 space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech font-extrabold text-sm sm:text-base text-[#065F46]">{{ $delivery->order_code }}</span>
                                    <span class="text-xs text-ink-muted">&bull; {{ $delivery->store_name ?? 'Gerai Mitra' }}</span>
                                </div>
                                <div class="text-xs text-ink-muted">
                                    Tujuan: <strong class="text-ink">{{ $delivery->delivery_address ?? '-' }}</strong>
                                    @if(!empty($delivery->customer_name))
                                        <span>({{ $delivery->customer_name }}{{ !empty($delivery->customer_phone) ? ' &bull; ' . $delivery->customer_phone : '' }})</span>
                                    @endif
                                </div>
                                <div class="pt-0.5 flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech inline-flex items-center gap-1.5 bg-surface-muted text-[#065F46] border border-[#059669]/25 px-3 py-1 rounded-lg text-xs font-extrabold">
                                        <span>Jarak:</span>
                                        <span>{{ $infoAktif['jarak'] }}</span>
                                    </span>
                                    <span class="font-mono-tech inline-flex items-center gap-1.5 bg-amber-100 text-[#064E3B] border border-amber-300 px-3 py-1 rounded-lg text-xs font-extrabold">
                                        <span>Ongkir:</span>
                                        <span>Rp{{ number_format($infoAktif['ongkir'], 0, ',', '.') }}</span>
                                    </span>
                                </div>
                            </div>

                            <span class="font-mono-tech text-[11px] font-extrabold uppercase bg-yellow-bright text-[#064E3B] px-3 py-1 rounded-full">
                                {{ $statusBadgeLabel }}
                            </span>
                        </div>

                        <div class="bg-white border border-slate-200/80 rounded-xl p-3.5 flex flex-wrap items-center gap-2.5">
                            <form action="{{ route('kurir.deliveries.status', $delivery->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="picked_up">
                                <button
                                    type="submit"
                                    @disabled($isPickedUp || !empty($isSuspended))
                                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ ($isPickedUp || !empty($isSuspended)) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-[#065F46] hover:bg-[#059669] text-white cursor-pointer' }}"
                                >
                                    {{ $isPickedUp ? '✓ Sudah Dijemput' : 'Sudah Dijemput' }}
                                </button>
                            </form>

                            <form action="{{ route('kurir.deliveries.status', $delivery->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="sedang_diantar">
                                <button
                                    type="submit"
                                    @disabled(!$isPickedUp || $isOnTheWay || !empty($isSuspended))
                                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ (!$isPickedUp || $isOnTheWay || !empty($isSuspended)) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-yellow-bright hover:brightness-105 text-[#064E3B] cursor-pointer' }}"
                                >
                                    {{ $isOnTheWay ? '✓ Sedang Diantar' : 'Sedang Diantar' }}
                                </button>
                            </form>

                            <button
                                type="button"
                                @disabled(!$isOnTheWay || $isDelivered || !empty($isSuspended))
                                onclick="openProofUploadModal('{{ route('kurir.deliveries.status', $delivery->id) }}', '{{ $delivery->order_code }}')"
                                class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ (!$isOnTheWay || $isDelivered || !empty($isSuspended)) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-[#065F46] hover:bg-[#059669] text-white cursor-pointer' }}"
                            >
                                {{ $isDelivered ? '✓ Sudah Diantar' : 'Sudah Diantar' }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada pengiriman aktif saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 3. RIWAYAT SELESAI -->
        <section class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-[#065F46] bg-surface-muted px-2.5 py-1 rounded-md">
                    Riwayat Selesai
                </span>
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-ink mt-2 tracking-tight">
                    Daftar Pengiriman Selesai
                </h2>
            </div>

            <div class="space-y-3">
                @forelse($completedList as $delivery)
                    @php
                        $rawProof = $delivery->delivery_proof_url
                            ?? ($delivery->delivery_proof_photo
                            ?? ($delivery->proof_photo
                            ?? ($delivery->proof_path
                            ?? ($delivery->photo_path ?? null))));

                        $proofUrl = null;
                        if (!empty($rawProof)) {
                            if (str_starts_with((string) $rawProof, 'http://') || str_starts_with((string) $rawProof, 'https://')) {
                                $proofUrl = $rawProof;
                            } else {
                                $cleanPath = ltrim(preg_replace('#^/?storage/#', '', (string) $rawProof), '/');
                                $proofUrl = route('media.public', ['path' => $cleanPath]);
                            }
                        }

                        $infoSelesai = $resolveJarakDanOngkir($delivery);

                        $rawRating = $delivery->courier_rating
                            ?? ($delivery->customer_rating
                            ?? ($delivery->rating ?? null));
                        $ratingValue = ($rawRating !== null && $rawRating !== '' && is_numeric($rawRating))
                            ? min(5, max(0, (int) $rawRating))
                            : null;

                        $reviewComment = trim((string) (
                            $delivery->courier_review_comment
                            ?? ($delivery->courier_comment
                            ?? ($delivery->review_comment
                            ?? ($delivery->rating_comment
                            ?? ($delivery->comment ?? ''))))
                        ));
                    @endphp
                    <div class="bg-surface border border-slate-200/90 rounded-2xl p-4 sm:p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-tech font-extrabold text-sm text-[#065F46]">{{ $delivery->order_code }}</span>
                                    <span class="text-xs text-ink-muted">&bull; {{ $delivery->store_name ?? 'Gerai Mitra' }}</span>
                                </div>
                                <div class="text-xs text-ink-muted">
                                    Tujuan: <strong class="text-ink">{{ $delivery->delivery_address ?? '-' }}</strong>
                                </div>
                                <div class="font-mono-tech text-xs font-bold text-[#065F46]">
                                    Jarak: {{ $infoSelesai['jarak'] }} &bull; Pendapatan (Ongkir): Rp{{ number_format($infoSelesai['ongkir'], 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if(!empty($proofUrl))
                                    <button
                                        type="button"
                                        onclick="openProofPreviewModal('{{ $proofUrl }}', '{{ $delivery->order_code }}')"
                                        class="bg-white hover:bg-emerald-50 border border-[#059669]/40 text-[#065F46] px-3 py-1.5 rounded-xl text-xs font-extrabold transition-colors cursor-pointer"
                                    >
                                        Lihat Bukti Foto
                                    </button>
                                @endif
                                <span class="font-mono-tech text-[11px] font-extrabold uppercase bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
                                    COMPLETED
                                </span>
                            </div>
                        </div>

                        @if($ratingValue !== null && $ratingValue > 0)
                            <div class="bg-white border border-amber-300/80 rounded-xl p-3.5 space-y-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider text-amber-900">
                                        Rating &amp; Ulasan Customer
                                    </span>
                                    <div class="flex items-center gap-1">
                                        @for($star = 1; $star <= 5; $star++)
                                            <span class="text-base leading-none {{ $star <= $ratingValue ? 'text-amber-400' : 'text-slate-300' }}">&#9733;</span>
                                        @endfor
                                        <span class="font-mono-tech text-xs font-extrabold text-amber-700 ml-1.5">
                                            {{ $ratingValue }} / 5 Bintang
                                        </span>
                                    </div>
                                </div>

                                @if($reviewComment !== '')
                                    <p class="text-xs sm:text-sm text-slate-700 pt-1">
                                        &ldquo;{{ $reviewComment }}&rdquo;
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-muted text-sm bg-surface rounded-xl border border-slate-200/70">
                        Belum ada pengiriman yang selesai.
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    <!-- Modal Upload Bukti Foto -->
    <div id="proofUploadModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex items-center justify-between">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider bg-yellow-bright text-[#064E3B] px-2 py-0.5 rounded">
                        Konfirmasi Selesai
                    </span>
                    <h3 class="font-display font-extrabold text-base mt-1">
                        Unggah Bukti Foto <span id="proofModalOrderCode" class="font-mono-tech"></span>
                    </h3>
                </div>
                <button type="button" onclick="closeProofUploadModal()" class="text-white/80 hover:text-white text-lg font-bold px-2 cursor-pointer">&#10005;</button>
            </div>

            <form id="proofUploadForm" action="" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="status" value="delivered">

                <div class="space-y-1.5">
                    <label for="proofPhotoInput" class="font-mono-tech block text-[11px] font-bold uppercase text-slate-700">
                        Foto Bukti Pengantaran (JPG / PNG / WEBP)
                    </label>
                    <input
                        type="file"
                        name="delivery_proof_photo"
                        id="proofPhotoInput"
                        accept="image/jpeg,image/png,image/webp"
                        capture="environment"
                        required
                        class="w-full bg-surface border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-yellow-bright file:text-[#064E3B] hover:file:brightness-105 cursor-pointer"
                    >
                    <p class="text-[11px] text-ink-muted">
                        Setelah foto diunggah, status pesanan otomatis berubah menjadi <strong>Completed</strong> di sisi Customer dan Toko.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeProofUploadModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-surface cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#065F46] hover:bg-[#059669] text-white font-extrabold px-4 py-2 rounded-xl text-xs shadow-2xs cursor-pointer">
                        Kirim Bukti &amp; Selesaikan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pratinjau Bukti Foto Selesai -->
    <div id="proofPreviewModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#064E3B] to-[#059669] text-white flex items-center justify-between">
                <div>
                    <span class="font-mono-tech text-[10px] font-bold uppercase tracking-wider bg-yellow-bright text-[#064E3B] px-2 py-0.5 rounded">
                        Bukti Pengantaran
                    </span>
                    <h3 class="font-display font-extrabold text-base mt-1">
                        Foto Bukti Selesai <span id="proofPreviewOrderCode" class="font-mono-tech"></span>
                    </h3>
                </div>
                <button type="button" onclick="closeProofPreviewModal()" class="text-white/80 hover:text-white text-lg font-bold px-2 cursor-pointer">&#10005;</button>
            </div>

            <div class="p-5 space-y-4">
                <div class="bg-surface border border-slate-200 rounded-xl p-2 flex items-center justify-center min-h-[220px]">
                    <img id="proofPreviewImage" src="" alt="Bukti Foto Pengantaran" class="max-h-80 w-auto object-contain rounded-lg">
                </div>

                <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                    <a id="proofPreviewNewTabLink" href="#" target="_blank" class="text-xs font-bold text-[#065F46] hover:underline">
                        Buka Ukuran Penuh &rarr;
                    </a>
                    <button type="button" onclick="closeProofPreviewModal()" class="px-4 py-2 rounded-xl bg-yellow-bright text-[#064E3B] text-xs font-extrabold cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openProofUploadModal(actionUrl, orderCode) {
            const modal = document.getElementById('proofUploadModal');
            const form = document.getElementById('proofUploadForm');
            const codeEl = document.getElementById('proofModalOrderCode');
            const inputEl = document.getElementById('proofPhotoInput');

            if (!modal || !form) return;
            form.action = actionUrl;
            if (codeEl) codeEl.textContent = orderCode ? '(' + orderCode + ')' : '';
            if (inputEl) inputEl.value = '';
            modal.classList.remove('hidden');
        }

        function closeProofUploadModal() {
            const modal = document.getElementById('proofUploadModal');
            if (modal) modal.classList.add('hidden');
        }

        function openProofPreviewModal(imageUrl, orderCode) {
            const modal = document.getElementById('proofPreviewModal');
            const img = document.getElementById('proofPreviewImage');
            const codeEl = document.getElementById('proofPreviewOrderCode');
            const linkEl = document.getElementById('proofPreviewNewTabLink');

            if (!modal || !img) return;
            img.src = imageUrl;
            if (codeEl) codeEl.textContent = orderCode ? '(' + orderCode + ')' : '';
            if (linkEl) linkEl.href = imageUrl;
            modal.classList.remove('hidden');
        }

        function closeProofPreviewModal() {
            const modal = document.getElementById('proofPreviewModal');
            const img = document.getElementById('proofPreviewImage');
            if (modal) modal.classList.add('hidden');
            if (img) img.src = '';
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KitaPrint Express — Platform Percetakan &amp; Kurir Lokal</title>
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
                    boxShadow: {
                        'brand-sm': '0 8px 24px -8px rgba(16, 185, 129, 0.22)',
                        'brand-lg': '0 24px 52px -14px rgba(6, 95, 70, 0.26)',
                        'amber-glow': '0 12px 30px -6px rgba(245, 158, 11, 0.45)',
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
            --brand-light: #2DD4BF;
            --brand-dark: #065F46;
            --brand-deep: #064E3B;
            --accent: #FBBF24;
            --accent-warm: #F59E0B;
            --accent-soft: #FEF3C7;
            --surface: #F4FBF7;
            --surface-card: #FFFFFF;
            --surface-muted: #D1FAE5;
            --ink: #0F172A;
            --ink-muted: #475569;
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

        .bg-dot-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.22) 1px, transparent 1px);
            background-size: 22px 22px;
        }

        .hero-photo-mask {
            -webkit-mask-image: linear-gradient(100deg, rgba(0, 0, 0, 0.35) 0%, rgba(0, 0, 0, 0.85) 52%, rgba(0, 0, 0, 0.98) 100%),
                               linear-gradient(to bottom, rgba(0, 0, 0, 1) 75%, rgba(0, 0, 0, 0.25) 100%);
            -webkit-mask-composite: source-in;
            mask-image: linear-gradient(100deg, rgba(0, 0, 0, 0.35) 0%, rgba(0, 0, 0, 0.85) 52%, rgba(0, 0, 0, 0.98) 100%),
                        linear-gradient(to bottom, rgba(0, 0, 0, 1) 75%, rgba(0, 0, 0, 0.25) 100%);
            mask-composite: intersect;
        }

        .marquee-mask {
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
        }

        .promo-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .promo-scroll::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.14);
            border-radius: 9999px;
        }
        .promo-scroll::-webkit-scrollbar-thumb {
            background: rgba(251, 191, 36, 0.75);
            border-radius: 9999px;
        }

        .promo-ticket {
            position: relative;
        }
        .promo-ticket::before,
        .promo-ticket::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 12px;
            height: 12px;
            border-radius: 9999px;
            background-color: var(--brand-dark);
            transform: translateY(-50%);
        }
        .promo-ticket::before {
            left: -6px;
        }
        .promo-ticket::after {
            right: -6px;
        }

        @keyframes ambientShiftA {
            0%, 100% { transform: translate3d(0px, 0px, 0) scale(1); }
            50% { transform: translate3d(38px, -24px, 0) scale(1.1); }
        }

        @keyframes ambientShiftB {
            0%, 100% { transform: translate3d(0px, 0px, 0) scale(1); }
            50% { transform: translate3d(-36px, 22px, 0) scale(1.08); }
        }

        @keyframes sheetCycle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }

        @keyframes marqueeRun {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        @keyframes stepEnter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes livePulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.45); opacity: 0.45; }
        }

        @keyframes sheenSweep {
            0% { transform: translateX(-140%) skewX(-18deg); }
            45%, 100% { transform: translateX(250%) skewX(-18deg); }
        }

        .ambient-a { animation: ambientShiftA 12s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
        .ambient-b { animation: ambientShiftB 14s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
        .sheet-cycle { animation: sheetCycle 3s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
        .marquee-run { display: flex; width: max-content; animation: marqueeRun 28s linear infinite; }
        .marquee-run:hover { animation-play-state: paused; }
        .step-enter { animation: stepEnter 0.28s cubic-bezier(0.22, 1, 0.36, 1); }
        .live-dot { animation: livePulse 1.9s ease-in-out infinite; }
        .cta-sheen { position: relative; overflow: hidden; }
        .cta-sheen::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 45%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.52), transparent);
            animation: sheenSweep 4s ease-in-out infinite;
        }

        #simResult { transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), color 0.22s ease; }

        .courier-switch-peer:checked + .courier-switch-track {
            background-color: var(--accent);
            border-color: #FEF08A;
        }
        .courier-switch-peer:checked + .courier-switch-track .courier-switch-thumb {
            transform: translateX(20px);
            background-color: var(--brand-dark);
        }

        .step-btn.is-active {
            background: linear-gradient(135deg, #FDE047 0%, #FBBF24 55%, #F59E0B 100%);
            color: #064E3B;
            border-color: #FFFFFF;
            box-shadow: 0 12px 26px -8px rgba(251, 191, 36, 0.55);
        }
        .step-btn.is-active .step-num { background-color: #064E3B; color: #FEF08A; }
        .step-btn.is-active .step-sub { color: rgba(6, 78, 59, 0.85); }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        .reveal-stagger-1 { transition-delay: 0.08s; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .ambient-a, .ambient-b, .sheet-cycle, .marquee-run, .step-enter, .live-dot, .cta-sheen::after {
                animation: none !important;
            }
            .reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="bg-surface text-ink antialiased selection:bg-amber-300 selection:text-emerald-950 overflow-x-hidden">

    @php
        $promoList = $promotions ?? collect();
        $resolvedHeroPhoto = $heroPrintPhoto ?? asset('images/printing-hero.jpg');
    @endphp

    <!-- Floating Glass Navbar -->
    <div id="siteNavWrapper" class="sticky top-3 sm:top-4 z-50 px-3 sm:px-6 lg:px-8 transition-all duration-300">
        <nav id="siteNav" aria-label="Navigasi utama" class="max-w-7xl mx-auto h-16 px-4 sm:px-6 rounded-2xl bg-[#065F46]/85 backdrop-blur-xl border border-white/25 text-white shadow-brand-sm flex items-center justify-between gap-3 transition-all duration-300">
            <a href="{{ route('landing') }}" aria-label="Beranda KitaPrint Express" class="min-h-[44px] flex items-center gap-3 group rounded-xl px-1.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-200 via-amber-300 to-amber-400 text-[#064E3B] flex items-center justify-center shadow-sm ring-1 ring-white/50 transition-transform duration-200 group-hover:-rotate-3 active:scale-95">
                    <svg viewBox="0 0 28 28" class="w-5 h-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M8 7V4.5C8 3.94772 8.44772 3.5 9 3.5H19C19.5523 3.5 20 3.94772 20 4.5V7" stroke="#064E3B" stroke-width="2" stroke-linecap="round" />
                        <rect x="4" y="7" width="20" height="10" rx="2.5" fill="#064E3B" />
                        <circle cx="20" cy="10.5" r="1.2" fill="#FEF08A" />
                        <path d="M8 14.5H20V22.5C20 23.0523 19.5523 23.5 19 23.5H9C8.44772 23.5 8 23.0523 8 22.5V14.5Z" fill="#FFFFFF" stroke="#064E3B" stroke-width="1.8" />
                        <path d="M11 18H17M11 20.5H15" stroke="#10B981" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="leading-none">
                    <span class="font-display font-extrabold text-base sm:text-lg tracking-tight text-white block">
                        KitaPrint <span class="text-amber-200">Express</span>
                    </span>
                    <span class="font-mono-tech text-[10px] uppercase tracking-widest text-emerald-100/85 mt-0.5 hidden sm:block">
                        Print &amp; Courier
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-2 sm:gap-2.5">
                @auth
                    @php
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'mitra' => route('mitra.dashboard'),
                            'kurir' => route('kurir.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="cta-sheen min-h-[44px] inline-flex items-center justify-center bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-95 text-[#064E3B] font-extrabold px-4 py-2 rounded-xl text-xs sm:text-sm shadow-amber-glow ring-1 ring-white/55 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="min-h-[44px] inline-flex items-center justify-center bg-white/15 hover:bg-rose-600/85 active:scale-95 border border-white/25 text-white px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="#jalan-masuk" class="cta-sheen min-h-[44px] inline-flex items-center justify-center bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-95 text-[#064E3B] font-extrabold px-4 sm:px-5 py-2 rounded-xl text-xs sm:text-sm shadow-amber-glow ring-1 ring-white/55 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Mulai
                    </a>
                @endauth
            </div>
        </nav>
    </div>

    <!-- Hero Section -->
    <header class="relative -mt-20 pt-28 pb-20 lg:pt-32 lg:pb-28 bg-gradient-to-br from-[#065F46] via-[#10B981] to-[#0D9488] text-white overflow-hidden">
        <!-- Print Shop Background Photo -->
        <img
            src="{{ $resolvedHeroPhoto }}"
            alt="Suasana ruang percetakan dan cetak dokumen KitaPrint Express"
            class="pointer-events-none select-none hero-photo-mask absolute inset-0 w-full h-full object-cover object-center opacity-50 scale-[1.02]"
            onerror="this.style.display='none'"
        >

        <!-- Emerald & Teal Gradient Overlay -->
        <div class="pointer-events-none select-none absolute inset-0 bg-gradient-to-r from-[#064E3B]/75 via-[#059669]/55 to-[#0D9488]/65"></div>
        <div class="pointer-events-none select-none absolute inset-0 bg-[radial-gradient(circle_at_16%_22%,rgba(254,240,138,0.22),transparent_46%),radial-gradient(circle_at_84%_24%,rgba(255,255,255,0.16),transparent_48%),radial-gradient(circle_at_55%_90%,rgba(6,78,59,0.55),transparent_62%)]"></div>
        <div class="pointer-events-none select-none absolute inset-0 bg-dot-pattern opacity-35"></div>

        <!-- Animated Ambient Blobs -->
        <div class="pointer-events-none select-none absolute -top-20 left-10 w-[420px] h-[420px] rounded-full bg-amber-200/20 blur-[115px] ambient-a"></div>
        <div class="pointer-events-none select-none absolute -bottom-24 right-8 w-[440px] h-[440px] rounded-full bg-teal-200/25 blur-[120px] ambient-b"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Left Hero Content -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 bg-[#064E3B]/55 backdrop-blur-md border border-white/25 text-amber-100 px-3.5 py-1.5 rounded-full text-xs font-medium shadow-2xs">
                    <span class="font-mono-tech font-bold text-amber-200">EXPRESS</span>
                    <span class="text-white/50">&bull;</span>
                    <span>Percetakan &amp; Kurir Lokal</span>
                </div>

                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.6rem] font-extrabold leading-[1.05] tracking-tight text-white">
                    Cetak Dokumen Tanpa Antre,
                    <span class="relative inline-block text-amber-200">
                        Diantar Langsung
                        <svg viewBox="0 0 260 14" class="w-full h-3 mt-0.5 text-amber-200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M4 10C72 3 185 3 256 10" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" />
                        </svg>
                    </span>
                    ke Lokasi Anda.
                </h1>

                <p class="text-white/95 text-base sm:text-lg max-w-xl leading-relaxed">
                    Unggah berkas <span class="font-mono-tech text-xs sm:text-sm bg-[#064E3B]/55 border border-white/25 px-2 py-0.5 rounded-md text-amber-100 font-semibold">PDF / DOCX / PPTX</span>, atur cetak &amp; jilid, bayar lewat <strong class="text-amber-200 font-semibold">E-Wallet atau Splitbill</strong>, lalu ambil sendiri atau antar kurir terdekat.
                </p>

                <!-- Primary & Secondary CTAs -->
                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="#jalan-masuk" class="cta-sheen min-h-[44px] inline-flex items-center justify-center gap-2 bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-95 text-[#064E3B] font-extrabold px-6 py-3 rounded-2xl text-sm shadow-amber-glow ring-1 ring-white/60 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <span>Mulai Cetak Sekarang</span>
                        <svg viewBox="0 0 20 20" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="M4 10h12M11 5l5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                    <a href="#simulasi" class="min-h-[44px] inline-flex items-center justify-center bg-[#064E3B]/55 hover:bg-[#064E3B]/75 active:scale-95 backdrop-blur-md border border-white/30 text-white font-bold px-5 py-3 rounded-2xl text-sm transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-200">
                        Hitung Estimasi Biaya
                    </a>
                </div>

                <!-- 3 Glass Stat Chips -->
                <div class="grid grid-cols-3 gap-3 pt-2 max-w-lg">
                    <div class="bg-[#064E3B]/55 hover:bg-[#064E3B]/70 backdrop-blur-md border border-white/25 hover:border-amber-200 rounded-2xl p-3.5 transition-all duration-200 hover:-translate-y-0.5">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-mono-tech text-sm sm:text-base font-bold text-amber-200">&le; 3 KM</span>
                            <svg viewBox="0 0 20 20" class="w-4 h-4 text-white/90 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M10 17s6-4.686 6-9.5a6 6 0 1 0-12 0C4 12.314 10 17 10 17Z" />
                                <circle cx="10" cy="7.5" r="2" />
                            </svg>
                        </div>
                        <div class="text-xs text-white/95 mt-1">Jangkauan lokal</div>
                    </div>

                    <div class="bg-[#064E3B]/55 hover:bg-[#064E3B]/70 backdrop-blur-md border border-white/25 hover:border-amber-200 rounded-2xl p-3.5 transition-all duration-200 hover:-translate-y-0.5">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-display text-sm sm:text-base font-extrabold text-white">Splitbill</span>
                            <svg viewBox="0 0 20 20" class="w-4 h-4 text-amber-200 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="7" cy="7" r="3" />
                                <circle cx="13" cy="13" r="3" />
                                <path d="M15 5 5 15" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="text-xs text-white/90 mt-1">Patungan mudah</div>
                    </div>

                    <div class="bg-[#064E3B]/55 hover:bg-[#064E3B]/70 backdrop-blur-md border border-white/25 hover:border-amber-200 rounded-2xl p-3.5 transition-all duration-200 hover:-translate-y-0.5">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-display text-sm sm:text-base font-extrabold text-amber-200">E-Wallet</span>
                            <svg viewBox="0 0 20 20" class="w-4 h-4 text-white/90 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="2.5" y="4.5" width="15" height="11" rx="2.5" />
                                <path d="M13 10h4.5v3H13a1.5 1.5 0 0 1 0-3Z" />
                            </svg>
                        </div>
                        <div class="text-xs text-white/95 mt-1">Transaksi cepat</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Layered Glass Printer Visual + Ticket Promo Card -->
            <div class="lg:col-span-6 relative z-10 space-y-5">
                <div class="relative bg-[#064E3B]/55 backdrop-blur-xl border border-white/30 rounded-3xl p-4 sm:p-5 shadow-brand-lg transition-all duration-300 hover:border-amber-200">
                    <svg viewBox="0 0 540 205" class="w-full h-auto rounded-2xl bg-gradient-to-b from-[#065F46]/90 to-[#0D9488]/90 border border-white/20" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi mesin cetak digital dan lembar dokumen keluar">
                        <defs>
                            <linearGradient id="printerBodyGrad" x1="144" y1="52" x2="396" y2="136" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FFFFFF" />
                                <stop offset="100%" stop-color="#ECFDF5" />
                            </linearGradient>
                            <linearGradient id="topDeckGrad" x1="146" y1="52" x2="394" y2="80" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#10B981" />
                                <stop offset="100%" stop-color="#065F46" />
                            </linearGradient>
                        </defs>

                        <circle cx="270" cy="102" r="95" fill="#FEF08A" fill-opacity="0.16" />
                        <circle cx="345" cy="64" r="56" fill="#2DD4BF" fill-opacity="0.22" />

                        <path d="M202 22H338L350 52H190L202 22Z" fill="#065F46" stroke="#FDE047" stroke-width="2" />
                        <rect x="216" y="12" width="108" height="40" rx="6" fill="#FFFFFF" stroke="#10B981" stroke-width="2" />
                        <rect x="230" y="21" width="48" height="5" rx="2.5" fill="#F59E0B" />
                        <rect x="230" y="31" width="78" height="3.5" rx="1.75" fill="#99F6E4" />
                        <rect x="230" y="39" width="60" height="3.5" rx="1.75" fill="#D1FAE5" />

                        <rect x="144" y="52" width="252" height="84" rx="16" fill="url(#printerBodyGrad)" stroke="#FDE047" stroke-width="2.5" />
                        <path d="M146 68C146 59.1634 153.163 52 162 52H378C386.837 52 394 59.1634 394 68V78H146V68Z" fill="url(#topDeckGrad)" />

                        <circle cx="348" cy="65" r="3.5" fill="#FEF08A" />
                        <circle cx="361" cy="65" r="3.5" fill="#5EEAD4" />
                        <circle cx="374" cy="65" r="3.5" fill="#FFFFFF" />

                        <rect x="184" y="100" width="172" height="12" rx="6" fill="#064E3B" />

                        <g class="sheet-cycle">
                            <rect x="200" y="106" width="140" height="74" rx="8" fill="#FFFFFF" stroke="#10B981" stroke-width="2.2" />
                            <rect x="214" y="118" width="42" height="24" rx="4" fill="#FEF3C7" stroke="#F59E0B" stroke-width="1.5" />
                            <circle cx="228" cy="128" r="4" fill="#10B981" />
                            <path d="M219 138L227 131L233 136L240 129L247 138H219Z" fill="#0D9488" />

                            <rect x="266" y="120" width="56" height="5.5" rx="2.75" fill="#065F46" />
                            <rect x="266" y="130" width="44" height="4.5" rx="2.25" fill="#F59E0B" />
                            <rect x="266" y="139" width="50" height="3.5" rx="1.75" fill="#CBD5E1" />

                            <rect x="214" y="152" width="112" height="4" rx="2" fill="#E2E8F0" />
                            <rect x="214" y="161" width="82" height="4" rx="2" fill="#99F6E4" />
                        </g>

                        <rect x="28" y="78" width="96" height="48" rx="12" fill="#065F46" stroke="#FDE047" stroke-width="1.8" />
                        <text x="76" y="99" text-anchor="middle" fill="#FEF08A" font-size="11" font-weight="700" font-family="JetBrains Mono, monospace">A4 / F4 / A3</text>
                        <text x="76" y="115" text-anchor="middle" fill="#ECFDF5" font-size="10" font-family="Plus Jakarta Sans, sans-serif">BW &amp; Color</text>

                        <rect x="416" y="78" width="96" height="48" rx="12" fill="#FFFFFF" stroke="#FDE047" stroke-width="2" />
                        <text x="464" y="99" text-anchor="middle" fill="#065F46" font-size="11" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Jilid &amp; Antar</text>
                        <text x="464" y="115" text-anchor="middle" fill="#B45309" font-size="10" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">Express</text>
                    </svg>
                </div>

                <div class="bg-[#064E3B]/75 backdrop-blur-xl border border-white/25 rounded-3xl p-5 sm:p-6 shadow-brand-lg space-y-3.5 transition-all duration-300 hover:border-amber-200">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-sm sm:text-base font-extrabold text-amber-200 tracking-tight">Promo Aktif</h2>
                        <span class="inline-flex items-center gap-1.5 font-mono-tech text-[10px] uppercase tracking-wider text-[#064E3B] bg-amber-300 px-2.5 py-1 rounded-full font-bold">
                            <span class="live-dot w-2 h-2 rounded-full bg-emerald-700 inline-block"></span>
                            <span>Live</span>
                        </span>
                    </div>

                    <div class="promo-scroll space-y-3 max-h-52 overflow-y-auto px-1.5 py-0.5">
                        @if($promoList->count() > 0)
                            @foreach($promoList as $promo)
                                <div class="promo-ticket bg-white text-ink rounded-2xl p-4 shadow-sm border border-amber-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                                    <div class="flex items-center justify-between gap-2 pb-2 mb-2 border-b border-dashed border-slate-200">
                                        <h3 class="font-extrabold text-[#065F46] text-xs sm:text-sm">{{ $promo->title }}</h3>
                                        @if($promo->badge_text)
                                            <span class="font-mono-tech bg-amber-300 text-[#064E3B] text-[10px] font-bold px-2.5 py-0.5 rounded-md shrink-0">
                                                {{ $promo->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-ink-muted leading-relaxed">{{ $promo->description }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="promo-ticket bg-white text-[#064E3B] rounded-2xl p-4 text-xs leading-relaxed shadow-sm border border-amber-200">
                                Geser ke bawah untuk melihat alur kerja interaktif, hitung estimasi biaya, dan langsung masuk ke akun Anda.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Marquee Strip with Edge Fade -->
    <div class="bg-gradient-to-r from-amber-200 via-amber-300 to-amber-200 text-[#064E3B] py-3.5 border-y border-emerald-500/15 overflow-hidden relative z-10">
        <div class="marquee-mask overflow-hidden">
            <div class="marquee-run gap-4 items-center font-mono-tech text-xs font-bold tracking-wider uppercase">
                @for($i = 0; $i < 2; $i++)
                    <span class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-sm border border-amber-400/30 px-4 py-1.5 rounded-full shadow-2xs transition-transform duration-200 hover:-translate-y-0.5">
                        <svg viewBox="0 0 16 16" class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 2h5l3 3v9H4V2Z" />
                            <path d="M9 2v3h3" />
                        </svg>
                        <span>UNGGAH DOKUMEN &amp; JILID</span>
                    </span>
                    <span class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-sm border border-amber-400/30 px-4 py-1.5 rounded-full shadow-2xs transition-transform duration-200 hover:-translate-y-0.5">
                        <svg viewBox="0 0 16 16" class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="2" y="3.5" width="12" height="9" rx="2" />
                            <path d="M10.5 8h3.5v2.5h-3.5a1.25 1.25 0 0 1 0-2.5Z" />
                        </svg>
                        <span>E-WALLET &amp; SPLITBILL</span>
                    </span>
                    <span class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-sm border border-amber-400/30 px-4 py-1.5 rounded-full shadow-2xs transition-transform duration-200 hover:-translate-y-0.5">
                        <svg viewBox="0 0 16 16" class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="4" cy="12" r="2" />
                            <circle cx="12" cy="12" r="2" />
                            <path d="M6 12h4M8 12V7l3-2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>ANTAR KURIR LOKAL</span>
                    </span>
                    <span class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-sm border border-amber-400/30 px-4 py-1.5 rounded-full shadow-2xs transition-transform duration-200 hover:-translate-y-0.5">
                        <svg viewBox="0 0 16 16" class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M8 2 3 4v4c0 3.3 2.1 5.6 5 6.5 2.9-.9 5-3.2 5-6.5V4l-5-2Z" />
                        </svg>
                        <span>LAYANAN TERKENDALI</span>
                    </span>
                @endfor
            </div>
        </div>
    </div>

    <!-- Section 1: Cara Kerja 3 Langkah -->
    <section id="alur-interaktif" class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-24 z-10">
        <div class="pointer-events-none select-none absolute top-10 right-6 w-80 h-80 rounded-full bg-teal-300/25 blur-[120px] ambient-a"></div>
        <div class="pointer-events-none select-none absolute bottom-6 left-8 w-72 h-72 rounded-full bg-amber-300/25 blur-[120px] ambient-b"></div>

        <div class="reveal relative mb-8 sm:mb-10">
            <span class="font-mono-tech inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-emerald-900 bg-surface-muted border border-emerald-500/25 px-3.5 py-1.5 rounded-full">
                <span class="live-dot w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Alur Singkat</span>
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-ink mt-3 tracking-tight">
                Cara Kerja 3 Langkah
            </h2>
        </div>

        <div class="reveal reveal-stagger-1 relative overflow-hidden bg-gradient-to-br from-[#059669] via-[#0D9488] to-[#065F46] text-white rounded-3xl border border-white/25 shadow-brand-lg p-6 sm:p-8 lg:p-10 space-y-6">
            <div class="pointer-events-none select-none absolute -top-24 -right-20 w-72 h-72 rounded-full bg-amber-200/25 blur-[110px] ambient-a"></div>

            <div class="relative z-10">
                <div role="tablist" aria-label="Langkah alur kerja KitaPrint Express" class="relative grid sm:grid-cols-3 gap-3 sm:gap-4">
                    <button type="button" role="tab" aria-selected="true" data-step-btn="1" onclick="selectStep(1)" class="step-btn min-h-[44px] text-left p-4 rounded-2xl border bg-white/15 hover:bg-white/20 text-white border-white/25 transition-all duration-200 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-200 cursor-pointer">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="step-num font-mono-tech text-xs font-bold px-2.5 py-0.5 rounded-md bg-white/20 text-amber-200 transition-colors">01</span>
                            <svg viewBox="0 0 20 20" class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M10 13V4m0 0-3 3m3-3 3 3M4 14v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="font-display font-bold text-base">Unggah &amp; Atur Cetak</div>
                        <div class="step-sub text-xs text-white/80 mt-0.5">Berkas, warna &amp; jilid</div>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-step-btn="2" onclick="selectStep(2)" class="step-btn min-h-[44px] text-left p-4 rounded-2xl border bg-white/15 hover:bg-white/20 text-white border-white/25 transition-all duration-200 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-200 cursor-pointer">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="step-num font-mono-tech text-xs font-bold px-2.5 py-0.5 rounded-md bg-white/20 text-amber-200 transition-colors">02</span>
                            <svg viewBox="0 0 20 20" class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="2.5" y="4.5" width="15" height="11" rx="2.5" />
                                <path d="M13 10h4.5v3H13a1.5 1.5 0 0 1 0-3Z" />
                            </svg>
                        </div>
                        <div class="font-display font-bold text-base">Bayar E-Wallet / Splitbill</div>
                        <div class="step-sub text-xs text-white/80 mt-0.5">Pembayaran praktis</div>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-step-btn="3" onclick="selectStep(3)" class="step-btn min-h-[44px] text-left p-4 rounded-2xl border bg-white/15 hover:bg-white/20 text-white border-white/25 transition-all duration-200 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-200 cursor-pointer">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="step-num font-mono-tech text-xs font-bold px-2.5 py-0.5 rounded-md bg-white/20 text-amber-200 transition-colors">03</span>
                            <svg viewBox="0 0 20 20" class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="5" cy="15" r="2" />
                                <circle cx="15" cy="15" r="2" />
                                <path d="M7 15h6M10 15V9l3.5-2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="font-display font-bold text-base">Cetak &amp; Pengantaran</div>
                        <div class="step-sub text-xs text-white/80 mt-0.5">Gerai &amp; kurir lokal</div>
                    </button>
                </div>
            </div>

            <div id="step-box-1" class="step-box step-enter relative z-10 bg-white/15 backdrop-blur-xl border border-white/25 rounded-2xl p-6 sm:p-7 grid md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-2.5">
                    <span class="font-mono-tech inline-block bg-amber-300 text-[#064E3B] text-xs font-bold px-3 py-1 rounded-full">Langkah 01</span>
                    <h3 class="font-display text-xl sm:text-2xl font-extrabold text-white">Pilih Berkas, Jumlah Halaman, Warna &amp; Jilid</h3>
                    <p class="text-sm text-white/95 leading-relaxed">
                        Unggah dokumen Anda, atur jumlah salinan, warna cetak, jenis jilid, dan metode ambil sendiri atau antar kurir.
                    </p>
                </div>
                <div class="md:col-span-4 bg-white/15 backdrop-blur-md border border-white/25 text-white rounded-2xl p-4 sm:p-5 text-xs space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-tech font-bold text-amber-200 uppercase">Opsi Cetak</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-300/25 border border-amber-200/50 text-amber-200 flex items-center justify-center">
                            <svg viewBox="0 0 20 20" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M6 7V4.5A1.5 1.5 0 0 1 7.5 3h5A1.5 1.5 0 0 1 14 4.5V7M5 13H3.5A1.5 1.5 0 0 1 2 11.5v-3A1.5 1.5 0 0 1 3.5 7h13A1.5 1.5 0 0 1 18 8.5v3a1.5 1.5 0 0 1-1.5 1.5H15M6 11h8v5.5a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V11Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-white/95">&bull; Hitam putih &amp; berwarna</div>
                    <div class="text-white/95">&bull; Staples, softcover, spiral &amp; hardcover</div>
                </div>
            </div>

            <div id="step-box-2" class="step-box step-enter hidden relative z-10 bg-white/15 backdrop-blur-xl border border-white/25 rounded-2xl p-6 sm:p-7 grid md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-2.5">
                    <span class="font-mono-tech inline-block bg-amber-300 text-[#064E3B] text-xs font-bold px-3 py-1 rounded-full">Langkah 02</span>
                    <h3 class="font-display text-xl sm:text-2xl font-extrabold text-white">Bayar via E-Wallet atau Patungan Splitbill</h3>
                    <p class="text-sm text-white/95 leading-relaxed">
                        Bayar langsung menggunakan saldo E-Wallet atau bagi tagihan bersama rekan melalui fitur Splitbill.
                    </p>
                </div>
                <div class="md:col-span-4 bg-white/15 backdrop-blur-md border border-white/25 text-white rounded-2xl p-4 sm:p-5 text-xs space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-tech font-bold text-amber-200 uppercase">Pembayaran</span>
                        <span class="w-8 h-8 rounded-xl bg-white/20 border border-white/40 text-amber-200 flex items-center justify-center">
                            <svg viewBox="0 0 20 20" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="2.5" y="4.5" width="15" height="11" rx="2.5" />
                                <path d="M2.5 8.5h15" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-white/95">&bull; Saldo E-Wallet praktis</div>
                    <div class="text-white/95">&bull; Patungan cetak otomatis</div>
                </div>
            </div>

            <div id="step-box-3" class="step-box step-enter hidden relative z-10 bg-white/15 backdrop-blur-xl border border-white/25 rounded-2xl p-6 sm:p-7 grid md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-2.5">
                    <span class="font-mono-tech inline-block bg-amber-300 text-[#064E3B] text-xs font-bold px-3 py-1 rounded-full">Langkah 03</span>
                    <h3 class="font-display text-xl sm:text-2xl font-extrabold text-white">Diproses &amp; Diantar ke Tujuan</h3>
                    <p class="text-sm text-white/95 leading-relaxed">
                        Dokumen dicetak sesuai pesanan lalu diantar kurir ke lokasi tujuan atau diambil langsung.
                    </p>
                </div>
                <div class="md:col-span-4 bg-white/15 backdrop-blur-md border border-white/25 text-white rounded-2xl p-4 sm:p-5 text-xs space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-tech font-bold text-amber-200 uppercase">Pengiriman</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-300/25 border border-amber-200/50 text-amber-200 flex items-center justify-center">
                            <svg viewBox="0 0 20 20" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M10 17s6-4.686 6-9.5a6 6 0 1 0-12 0C4 12.314 10 17 10 17Z" />
                                <circle cx="10" cy="7.5" r="2" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-white/95">&bull; Antar kurir lokal</div>
                    <div class="text-white/95">&bull; Ambil langsung di gerai</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Kalkulator Biaya -->
    <section id="simulasi" class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-24 z-10">
        <div class="pointer-events-none select-none absolute bottom-6 left-8 w-80 h-80 rounded-full bg-teal-300/25 blur-[120px] ambient-b"></div>
        <div class="pointer-events-none select-none absolute top-10 right-8 w-72 h-72 rounded-full bg-amber-300/25 blur-[120px] ambient-a"></div>

        <div class="reveal relative bg-white/90 backdrop-blur-xl rounded-3xl border border-emerald-500/15 shadow-brand-sm p-6 sm:p-10 lg:p-12 grid lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-5 space-y-3.5">
                <span class="font-mono-tech inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-900 bg-surface-muted border border-emerald-500/25 px-3.5 py-1.5 rounded-full">
                    <svg viewBox="0 0 16 16" class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="2.5" y="2" width="11" height="12" rx="2" />
                        <path d="M5 5h6M5 8h2M9 8h2M5 11h2M9 11h2" stroke-linecap="round" />
                    </svg>
                    <span>Kalkulator Biaya</span>
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-ink tracking-tight leading-tight">
                    Hitung Estimasi Biaya Cetak
                </h2>
                <p class="text-sm sm:text-base text-ink-muted leading-relaxed">
                    Atur jumlah halaman, salinan, warna, atau jilid untuk melihat perkiraan biaya secara langsung.
                </p>
                <div class="pt-2 flex flex-wrap gap-2 text-xs font-mono-tech text-emerald-900">
                    <span class="bg-surface-muted border border-emerald-500/20 px-3 py-1 rounded-lg">Layanan: Rp1.000</span>
                    <span class="bg-accent-soft border border-amber-400/40 text-amber-900 px-3 py-1 rounded-lg">Kurir: Rp3.000</span>
                </div>
            </div>

            <div class="reveal reveal-stagger-1 lg:col-span-7 bg-gradient-to-br from-[#059669] via-[#0D9488] to-[#065F46] text-white border border-white/25 rounded-3xl p-5 sm:p-7 shadow-brand-lg space-y-5">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="simPages" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-amber-200 mb-1.5">
                            Jumlah Halaman
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-700">
                                <svg viewBox="0 0 16 16" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path d="M4 2h5l3 3v9H4V2Z" />
                                </svg>
                            </span>
                            <input type="number" id="simPages" value="20" min="1" oninput="calcEstimate()" class="font-mono-tech w-full bg-white text-ink border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl pl-10 pr-3.5 py-2.5 text-sm font-semibold outline-none transition-all duration-200">
                        </div>
                    </div>

                    <div>
                        <label for="simCopies" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-amber-200 mb-1.5">
                            Jumlah Salinan
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-700">
                                <svg viewBox="0 0 16 16" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <rect x="5" y="2" width="8" height="10" rx="1.5" />
                                    <path d="M3 5v8a1 1 0 0 0 1 1h6" stroke-linecap="round" />
                                </svg>
                            </span>
                            <input type="number" id="simCopies" value="1" min="1" oninput="calcEstimate()" class="font-mono-tech w-full bg-white text-ink border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl pl-10 pr-3.5 py-2.5 text-sm font-semibold outline-none transition-all duration-200">
                        </div>
                    </div>

                    <div>
                        <label for="simColor" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-amber-200 mb-1.5">
                            Mode Warna
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-700">
                                <svg viewBox="0 0 16 16" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <circle cx="8" cy="8" r="5.5" />
                                    <circle cx="6.5" cy="6.5" r="1" fill="currentColor" />
                                    <circle cx="9.5" cy="6.5" r="1" fill="currentColor" />
                                    <circle cx="8" cy="9.5" r="1" fill="currentColor" />
                                </svg>
                            </span>
                            <select id="simColor" onchange="calcEstimate()" class="w-full bg-white text-ink border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl pl-10 pr-3.5 py-2.5 text-sm font-semibold outline-none transition-all duration-200">
                                <option value="500">Hitam Putih (Rp500/hal)</option>
                                <option value="1500">Berwarna (Rp1.500/hal)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="simBinding" class="font-mono-tech block text-[11px] font-bold uppercase tracking-wider text-amber-200 mb-1.5">
                            Jenis Jilid
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-700">
                                <svg viewBox="0 0 16 16" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path d="M3.5 3h9v10h-9zM6 3v10" />
                                </svg>
                            </span>
                            <select id="simBinding" onchange="calcEstimate()" class="w-full bg-white text-ink border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl pl-10 pr-3.5 py-2.5 text-sm font-semibold outline-none transition-all duration-200">
                                <option value="0">Tanpa Jilid (Rp0)</option>
                                <option value="1000">Staples (+Rp1.000)</option>
                                <option value="5000" selected>Softcover (+Rp5.000)</option>
                                <option value="7000">Spiral (+Rp7.000)</option>
                                <option value="15000">Hardcover (+Rp15.000)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-white/20">
                    <label for="simCourier" class="min-h-[44px] inline-flex items-center gap-3 text-xs sm:text-sm font-bold text-white cursor-pointer select-none">
                        <input type="checkbox" id="simCourier" checked onchange="calcEstimate()" class="courier-switch-peer sr-only">
                        <span class="courier-switch-track relative w-11 h-6 rounded-full bg-white/25 border border-white/40 transition-colors duration-200 shrink-0">
                            <span class="courier-switch-thumb absolute top-0.5 left-0.5 w-4.5 h-4.5 rounded-full bg-white shadow transition-transform duration-200"></span>
                        </span>
                        <span>Antar Kurir (+Rp3.000)</span>
                    </label>

                    <div class="sm:text-right bg-white px-5 py-3 rounded-2xl border-2 border-amber-300 shadow-lg">
                        <span class="font-mono-tech text-[10px] uppercase tracking-wider text-ink-muted block">Estimasi Biaya</span>
                        <span id="simResult" class="font-mono-tech text-2xl sm:text-3xl font-bold text-[#065F46] inline-block">Rp19.000</span>
                        <span class="font-mono-tech text-[10px] text-slate-500 block mt-0.5">Termasuk biaya layanan Rp1.000</span>
                    </div>
                </div>

                <p class="text-[11px] text-white/85 font-mono-tech">
                    Estimasi, harga final dapat berbeda sesuai kebijakan gerai dan jarak pengiriman.
                </p>
            </div>
        </div>
    </section>

    <!-- Section 3: CTA Akses Akun -->
    <section id="jalan-masuk" class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20 sm:pb-24 z-10">
        <div class="reveal relative overflow-hidden bg-gradient-to-br from-[#059669] via-[#10B981] to-[#14B8A6] text-white rounded-3xl p-8 sm:p-12 lg:p-14 shadow-brand-lg border border-white/30">
            <div class="pointer-events-none select-none absolute inset-0 bg-dot-pattern opacity-40"></div>
            <div class="pointer-events-none select-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-amber-200/30 blur-[115px] ambient-a"></div>
            <div class="pointer-events-none select-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-teal-200/30 blur-[120px] ambient-b"></div>

            <div class="relative z-10 grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="font-mono-tech inline-block bg-white text-[#065F46] text-xs font-bold uppercase px-3.5 py-1.5 rounded-full shadow-2xs">
                        Akses Akun
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight text-white">
                        Masuk atau Buat Akun untuk Mulai
                    </h2>
                    <p class="text-sm sm:text-base text-white/95 max-w-xl leading-relaxed">
                        Akses akun Anda untuk mencetak dokumen, mengelola pesanan, atau mengantarkan kiriman.
                    </p>
                </div>

                <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col gap-3.5">
                    @auth
                        <a href="{{ $dashRoute }}" class="cta-sheen min-h-[44px] w-full inline-flex items-center justify-center bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-95 text-[#064E3B] font-extrabold px-6 py-4 rounded-2xl text-sm sm:text-base shadow-amber-glow ring-1 ring-white/60 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="cta-sheen min-h-[44px] w-full inline-flex items-center justify-center bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-95 text-[#064E3B] font-extrabold px-6 py-4 rounded-2xl text-sm sm:text-base shadow-amber-glow ring-1 ring-white/60 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="min-h-[44px] w-full inline-flex items-center justify-center bg-white hover:bg-emerald-50 active:scale-95 text-[#065F46] font-extrabold px-6 py-4 rounded-2xl text-sm sm:text-base shadow-md transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-200">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#065F46] text-white/90 border-t border-white/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm">
            <div class="flex items-center gap-3">
                <span class="font-display font-extrabold text-white text-base">KitaPrint <span class="text-amber-200">Express</span></span>
                <span class="text-white/35">&bull;</span>
                <span class="text-white/85">Percetakan &amp; Kurir Lokal</span>
            </div>
            <p class="font-mono-tech text-xs text-white/85">
                &copy; {{ date('Y') }} KitaPrint Express. Seluruh hak cipta dilindungi.
            </p>
        </div>
    </footer>

    <script>
        function selectStep(stepNum) {
            document.querySelectorAll('.step-box').forEach(box => box.classList.add('hidden'));
            const activeBox = document.getElementById('step-box-' + stepNum);
            if (activeBox) activeBox.classList.remove('hidden');

            document.querySelectorAll('.step-btn').forEach(btn => {
                const isActive = parseInt(btn.getAttribute('data-step-btn')) === stepNum;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
        }

        function calcEstimate() {
            const pages = Math.max(1, parseInt(document.getElementById('simPages').value) || 1);
            const copies = Math.max(1, parseInt(document.getElementById('simCopies').value) || 1);
            const rate = parseInt(document.getElementById('simColor').value) || 500;
            const binding = parseInt(document.getElementById('simBinding').value) || 0;
            const courier = document.getElementById('simCourier').checked ? 3000 : 0;
            const fee = 1000;

            const total = (pages * rate * copies) + (binding * copies) + courier + fee;
            const resultEl = document.getElementById('simResult');
            resultEl.textContent = 'Rp' + total.toLocaleString('id-ID');
            resultEl.style.transform = 'scale(1.04)';
            setTimeout(() => {
                resultEl.style.transform = 'scale(1)';
            }, 160);
        }

        document.addEventListener('DOMContentLoaded', function () {
            selectStep(1);
            calcEstimate();

            const navEl = document.getElementById('siteNav');
            if (navEl) {
                const syncNavScroll = () => {
                    const scrolled = window.scrollY > 18;
                    navEl.classList.toggle('shadow-brand-lg', scrolled);
                    navEl.classList.toggle('shadow-brand-sm', !scrolled);
                    navEl.classList.toggle('bg-[#065F46]/95', scrolled);
                    navEl.classList.toggle('bg-[#065F46]/85', !scrolled);
                };
                syncNavScroll();
                window.addEventListener('scroll', syncNavScroll, { passive: true });
            }

            const revealEls = document.querySelectorAll('.reveal');
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!prefersReduced && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.14 });

                revealEls.forEach(el => observer.observe(el));
            } else {
                revealEls.forEach(el => el.classList.add('is-visible'));
            }
        });
    </script>
</body>
</html>
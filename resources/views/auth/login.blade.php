<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — KitaPrint Express</title>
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
                    boxShadow: {
                        'brand-lg': '0 24px 56px -14px rgba(5, 46, 34, 0.35)',
                        'amber-glow': '0 12px 28px -6px rgba(245, 158, 11, 0.42)',
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-display {
            font-family: 'Bricolage Grotesque', sans-serif;
        }

        .font-mono-tech {
            font-family: 'JetBrains Mono', monospace;
        }

        .bg-dot-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px);
            background-size: 22px 22px;
        }

        @keyframes ambientShiftA {
            0%, 100% {
                transform: translate3d(0px, 0px, 0) scale(1);
            }
            50% {
                transform: translate3d(34px, -22px, 0) scale(1.08);
            }
        }

        @keyframes ambientShiftB {
            0%, 100% {
                transform: translate3d(0px, 0px, 0) scale(1);
            }
            50% {
                transform: translate3d(-32px, 20px, 0) scale(1.07);
            }
        }

        @keyframes cardGlideIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes sheenSweep {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }
            45%, 100% {
                transform: translateX(250%) skewX(-18deg);
            }
        }

        .ambient-a {
            animation: ambientShiftA 12s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        .ambient-b {
            animation: ambientShiftB 14s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        .card-glide {
            animation: cardGlideIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .cta-sheen {
            position: relative;
            overflow: hidden;
        }

        .cta-sheen::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 45%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            animation: sheenSweep 4s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .ambient-a,
            .ambient-b,
            .card-glide,
            .cta-sheen::after {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#052E22] via-[#059669] to-[#0D9488] text-slate-900 antialiased selection:bg-amber-300 selection:text-emerald-950 relative overflow-x-hidden flex items-center justify-center p-4 sm:p-6">

    <!-- Background Mesh, Dots & Ambient Orbs -->
    <div class="pointer-events-none select-none fixed inset-0 bg-[radial-gradient(circle_at_18%_20%,rgba(254,240,138,0.24),transparent_45%),radial-gradient(circle_at_84%_80%,rgba(45,212,191,0.26),transparent_48%)]"></div>
    <div class="pointer-events-none select-none fixed inset-0 bg-dot-pattern opacity-35"></div>
    <div class="pointer-events-none select-none fixed -top-24 -left-20 w-[420px] h-[420px] rounded-full bg-amber-300/20 blur-[125px] ambient-a"></div>
    <div class="pointer-events-none select-none fixed -bottom-28 -right-20 w-[440px] h-[440px] rounded-full bg-teal-200/20 blur-[130px] ambient-b"></div>

    <!-- Centered Login Card -->
    <div class="relative z-10 w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-brand-lg border border-amber-300/80 ring-4 ring-white/15 p-7 sm:p-9 space-y-6 card-glide">

        <!-- Header -->
        <div class="flex items-center justify-between gap-3 pb-4 border-b border-emerald-900/10">
            <a href="{{ route('landing') }}" aria-label="Beranda KitaPrint Express" class="min-h-[44px] inline-flex items-center gap-3 group rounded-xl px-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-300 via-amber-400 to-amber-500 text-[#052E22] flex items-center justify-center shadow-sm ring-1 ring-amber-200 transition-transform duration-200 group-hover:-rotate-3 active:scale-95">
                    <svg viewBox="0 0 28 28" class="w-5 h-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M8 7V4.5C8 3.94772 8.44772 3.5 9 3.5H19C19.5523 3.5 20 3.94772 20 4.5V7" stroke="#052E22" stroke-width="2" stroke-linecap="round" />
                        <rect x="4" y="7" width="20" height="10" rx="2.5" fill="#052E22" />
                        <circle cx="20" cy="10.5" r="1.2" fill="#FEF08A" />
                        <path d="M8 14.5H20V22.5C20 23.0523 19.5523 23.5 19 23.5H9C8.44772 23.5 8 23.0523 8 22.5V14.5Z" fill="#FFFFFF" stroke="#052E22" stroke-width="1.8" />
                        <path d="M11 18H17M11 20.5H15" stroke="#059669" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="leading-none">
                    <span class="font-display font-extrabold text-base sm:text-lg tracking-tight text-[#052E22] block">
                        KitaPrint <span class="text-amber-500">Express</span>
                    </span>
                    <span class="font-mono-tech text-[10px] uppercase tracking-widest text-slate-400 mt-1 block">
                        Print &amp; Courier
                    </span>
                </div>
            </a>

            <a href="{{ route('landing') }}" class="min-h-[38px] inline-flex items-center justify-center text-xs font-bold text-emerald-900 hover:text-[#052E22] bg-emerald-50 hover:bg-amber-200/70 border border-emerald-200/80 px-3.5 py-1.5 rounded-xl transition-all duration-200 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                Beranda
            </a>
        </div>

        <div class="space-y-1.5">
            <span class="font-mono-tech inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-emerald-900 bg-emerald-50 border border-emerald-600/20 px-3 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                <span>Portal Masuk</span>
            </span>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[#052E22] tracking-tight pt-1">
                Masuk ke Akun
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Gunakan email dan kata sandi akun Anda.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-4 text-xs sm:text-sm font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-xs sm:text-sm font-semibold">
                {{ session('status') }}
            </div>
        @endif

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-xs sm:text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22] mb-1.5">
                    Email
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-700/75">
                        <svg viewBox="0 0 20 20" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="2.5" y="4" width="15" height="12" rx="2.5" />
                            <path d="m3.5 5.5 6.5 5 6.5-5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@email.com"
                        class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl pl-10 pr-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                    >
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22]">
                        Kata Sandi
                    </label>
                    <button
                        type="button"
                        onclick="togglePassword()"
                        id="togglePassBtn"
                        class="text-xs font-bold text-emerald-800 hover:text-amber-600 rounded-lg px-1.5 py-0.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 cursor-pointer"
                    >
                        Tampilkan
                    </button>
                </div>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-700/75">
                        <svg viewBox="0 0 20 20" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="9" width="12" height="8" rx="2" />
                            <path d="M6.5 9V6.5a3.5 3.5 0 1 1 7 0V9" stroke-linecap="round" />
                        </svg>
                    </span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan kata sandi"
                        class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl pl-10 pr-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                    >
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600 pt-0.5">
                <label class="min-h-[36px] inline-flex items-center gap-2.5 font-semibold cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-emerald-700 focus:ring-2 focus:ring-emerald-600">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="cta-sheen min-h-[48px] w-full bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-[0.98] text-[#052E22] font-extrabold py-3.5 px-6 rounded-2xl text-sm sm:text-base shadow-amber-glow border border-amber-300 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 cursor-pointer"
            >
                Masuk
            </button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-extrabold text-emerald-900 hover:text-amber-600 underline underline-offset-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 rounded">
                Daftar sekarang
            </a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.getElementById('togglePassBtn');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                btn.textContent = 'Tampilkan';
            }
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KitaPrint Express — Cetak Dokumen Cerdas, Cepat, dan Inklusif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .animate-float-slow { animation: floatSlow 5s ease-in-out infinite; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-amber-300 selection:text-emerald-950">

    @php
        $promoList = $promotions ?? collect();
        $storeList = $stores ?? collect();
    @endphp

    <!-- Navbar -->
    <nav class="sticky top-0 z-40 bg-emerald-950/95 backdrop-blur-md text-white shadow-md border-b border-emerald-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-300 to-amber-400 text-emerald-950 flex items-center justify-center font-black text-lg shadow-md transition-transform duration-300 group-hover:scale-105">
                    KP
                </div>
                <span class="font-extrabold text-xl tracking-tight">KitaPrint <span class="text-amber-300">Express</span></span>
            </a>

            <div class="hidden md:flex items-center gap-7 text-sm font-semibold text-emerald-100">
                <a href="#ekosistem" class="hover:text-amber-300 transition-colors">Ekosistem</a>
                <a href="#cara-kerja" class="hover:text-amber-300 transition-colors">Cara Kerja</a>
                <a href="#mitra" class="hover:text-amber-300 transition-colors">Mitra Toko</a>
            </div>

            <div class="flex items-center gap-2.5">
                @auth
                    @php
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'mitra' => route('mitra.dashboard'),
                            'kurir' => route('kurir.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow transition-all hover:-translate-y-0.5">
                        Dashboard {{ ucfirst(auth()->user()->role) }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-white/10 hover:bg-rose-600/80 text-white px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-emerald-100 hover:text-amber-300 font-bold text-xs sm:text-sm px-3.5 py-2 rounded-xl transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow transition-all hover:-translate-y-0.5">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-800 to-emerald-700 text-white">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-amber-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-24 w-96 h-96 rounded-full bg-emerald-400/15 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 backdrop-blur-sm text-amber-300 text-xs font-bold px-4 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                    <span>PLATFORM PERCETAKAN &amp; LOGISTIK DIGITAL</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold leading-[1.12] tracking-tight">
                    Cetak Dokumen <span class="text-amber-300">Cerdas, Cepat, dan Inklusif</span> dalam Satu Genggaman
                </h1>

                <p class="text-emerald-100/90 text-base sm:text-lg max-w-2xl leading-relaxed">
                    Unggah berkas PDF, DOCX, atau PPTX dari mana saja, hitung biaya cetak otomatis tanpa antre di gerai fotokopi, bayar lewat E-Wallet atau patungan Splitbill, lalu ambil sendiri atau antar kurir.
                </p>

                <div class="flex flex-wrap gap-3.5 pt-1">
                    <a href="{{ route('register') }}" class="bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold px-6 py-3.5 rounded-2xl shadow-lg shadow-amber-500/20 transition-all hover:-translate-y-0.5 text-sm sm:text-base">
                        Mulai Cetak / Gabung Mitra &rarr;
                    </a>
                    <a href="{{ route('login') }}" class="bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-sm text-white font-bold px-6 py-3.5 rounded-2xl transition-all hover:-translate-y-0.5 text-sm sm:text-base">
                        Masuk ke Akun
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/15 max-w-lg">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-amber-300">4 Peran</div>
                        <div class="text-xs text-emerald-100/80 mt-0.5">Terintegrasi penuh</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-white">Auto PDF</div>
                        <div class="text-xs text-emerald-100/80 mt-0.5">Hitung halaman instan</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-amber-300">E-Wallet</div>
                        <div class="text-xs text-emerald-100/80 mt-0.5">&amp; Patungan Splitbill</div>
                    </div>
                </div>
            </div>

            <!-- Live Promotions Card -->
            <div class="lg:col-span-5">
                <div class="animate-float-slow bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base sm:text-lg font-extrabold text-amber-300">Promo &amp; Penawaran Aktif</h2>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-100 bg-emerald-900/70 px-2.5 py-1 rounded-full">
                            Update Langsung
                        </span>
                    </div>

                    <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                        @if($promoList->count() > 0)
                            @foreach($promoList as $promo)
                                <div class="bg-white text-slate-800 rounded-2xl p-4 shadow-sm border border-emerald-100 transition-transform duration-200 hover:-translate-y-0.5">
                                    <div class="flex justify-between items-start gap-2 mb-1">
                                        <h3 class="font-extrabold text-emerald-950 text-sm sm:text-base">{{ $promo->title }}</h3>
                                        @if($promo->badge_text)
                                            <span class="bg-amber-100 text-amber-900 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shrink-0">
                                                {{ $promo->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $promo->description }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="bg-white/10 border border-white/15 rounded-2xl p-5 text-sm text-emerald-100">
                                Belum ada promo aktif saat ini. Daftar sekarang dan nikmati kemudahan cetak dokumen tanpa antre.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- 4 Roles Ecosystem -->
    <section id="ekosistem" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full">
                Ekosistem Terpadu
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">Satu Platform untuk Empat Peran</h2>
            <p class="text-slate-600 mt-2 text-sm sm:text-base">
                Dirancang untuk menghubungkan pengguna, gerai percetakan lokal, kurir pengantar, dan administrator sistem.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="group bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl border border-emerald-100 hover:border-emerald-300 transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-black mb-4 group-hover:bg-emerald-700 group-hover:text-white transition-colors">01</div>
                <h3 class="font-extrabold text-lg text-emerald-950 mb-2">Konsumen</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Unggah berkas, atur opsi cetak &amp; jilid, pilih gerai terdekat, bayar via E-Wallet atau Splitbill, lacak status, dan beri ulasan.
                </p>
            </div>

            <div class="group bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl border border-amber-200/80 hover:border-amber-400 transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-900 flex items-center justify-center font-black mb-4 group-hover:bg-amber-400 group-hover:text-emerald-950 transition-colors">02</div>
                <h3 class="font-extrabold text-lg text-emerald-950 mb-2">Mitra Toko</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Kelola katalog harga cetak, terima dan proses antrean pesanan masuk secara terstruktur, serta pantau pendapatan toko.
                </p>
            </div>

            <div class="group bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl border border-emerald-100 hover:border-emerald-300 transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-black mb-4 group-hover:bg-emerald-700 group-hover:text-white transition-colors">03</div>
                <h3 class="font-extrabold text-lg text-emerald-950 mb-2">Mitra Kurir</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Ambil tugas pengantaran dokumen dari gerai ke lokasi tujuan secara fleksibel dan terima komisi pengiriman.
                </p>
            </div>

            <div class="group bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl border border-amber-200/80 hover:border-amber-400 transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-900 flex items-center justify-center font-black mb-4 group-hover:bg-amber-400 group-hover:text-emerald-950 transition-colors">04</div>
                <h3 class="font-extrabold text-lg text-emerald-950 mb-2">Admin Sistem</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Verifikasi pendaftaran mitra toko &amp; kurir, kelola status pengguna, dan atur promo yang tampil di halaman utama.
                </p>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="cara-kerja" class="bg-amber-50/70 border-y border-amber-200/60 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-amber-900 bg-amber-200/80 px-3 py-1 rounded-full">
                    Alur Layanan
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">Cara Kerja KitaPrint Express</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-3xl border border-amber-200/70 shadow-sm">
                    <span class="inline-block bg-emerald-700 text-white text-xs font-extrabold px-3 py-1 rounded-full mb-3">Langkah 1</span>
                    <h3 class="font-extrabold text-lg text-emerald-950 mb-1.5">Unggah &amp; Atur Cetak</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pilih toko, unggah berkas dokumen, tentukan jumlah halaman, salinan, warna, jenis jilid, dan metode ambil atau antar kurir.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-amber-200/70 shadow-sm">
                    <span class="inline-block bg-amber-400 text-emerald-950 text-xs font-extrabold px-3 py-1 rounded-full mb-3">Langkah 2</span>
                    <h3 class="font-extrabold text-lg text-emerald-950 mb-1.5">Bayar E-Wallet / Splitbill</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Selesaikan pembayaran langsung dari saldo E-Wallet atau bagi tagihan otomatis ke rekan kelompok lewat fitur Splitbill.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-amber-200/70 shadow-sm">
                    <span class="inline-block bg-emerald-700 text-white text-xs font-extrabold px-3 py-1 rounded-full mb-3">Langkah 3</span>
                    <h3 class="font-extrabold text-lg text-emerald-950 mb-1.5">Cetak &amp; Terima Pesanan</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Toko mencetak pesanan Anda, kurir mengantarkan ke lokasi (atau Anda ambil langsung), lalu berikan penilaian setelah selesai.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partner Stores Showcase -->
    <section id="mitra" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full">
                    Jaringan Lokal
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Mitra Toko Percetakan</h2>
            </div>
            <a href="{{ route('register') }}" class="self-start sm:self-auto bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold px-4 py-2.5 rounded-xl shadow transition">
                Daftarkan Toko Anda
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($storeList as $store)
                <div class="group bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl border border-emerald-100 hover:border-emerald-300 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start gap-3">
                            <h3 class="font-extrabold text-lg text-emerald-950 group-hover:text-emerald-700 transition-colors">
                                {{ $store->name }}
                            </h3>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full shrink-0 {{ $store->is_open ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                <span class="w-2 h-2 rounded-full {{ $store->is_open ? 'bg-emerald-600 animate-pulse' : 'bg-rose-600' }}"></span>
                                {{ $store->is_open ? 'Buka' : 'Tutup' }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $store->address }}</p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center text-sm">
                        <span class="font-extrabold text-amber-600">
                            &#9733; {{ number_format($store->rating, 1) }} <span class="text-slate-400 font-normal text-xs">/ 5.0</span>
                        </span>
                        <a href="{{ route('login') }}" class="text-emerald-700 hover:text-emerald-950 font-extrabold transition-colors">
                            Pesan Sekarang &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="md:col-span-3 bg-white rounded-3xl p-8 text-center border border-slate-200 text-slate-500">
                    Belum ada mitra toko terdaftar.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-emerald-950 text-emerald-200 py-8 border-t border-emerald-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-center sm:text-left text-sm">
            <div>
                <p class="font-extrabold text-white">KitaPrint Express — Tim WinTech</p>
                <p class="text-xs text-emerald-300/80 mt-0.5">Sistem Informasi &bull; Fakultas Ilmu Komputer &bull; Universitas Lancang Kuning 2026</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <a href="{{ route('login') }}" class="hover:text-amber-300 transition-colors">Masuk</a>
                <span>&bull;</span>
                <a href="{{ route('register') }}" class="hover:text-amber-300 transition-colors">Daftar</a>
            </div>
        </div>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — KitaPrint Express</title>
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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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

        #regStoreMap {
            height: 260px;
            width: 100%;
            border-radius: 16px;
            z-index: 10;
            border: 2px solid rgba(251, 191, 36, 0.75);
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
<body class="min-h-screen bg-gradient-to-br from-[#052E22] via-[#059669] to-[#0D9488] text-slate-900 antialiased selection:bg-amber-300 selection:text-emerald-950 relative overflow-x-hidden flex items-center justify-center p-4 sm:p-6 lg:p-10">

    <!-- Background Mesh, Dots & Ambient Orbs -->
    <div class="pointer-events-none select-none fixed inset-0 bg-[radial-gradient(circle_at_18%_20%,rgba(254,240,138,0.24),transparent_45%),radial-gradient(circle_at_84%_80%,rgba(45,212,191,0.26),transparent_48%)]"></div>
    <div class="pointer-events-none select-none fixed inset-0 bg-dot-pattern opacity-35"></div>
    <div class="pointer-events-none select-none fixed -top-24 -left-20 w-[420px] h-[420px] rounded-full bg-amber-300/20 blur-[125px] ambient-a"></div>
    <div class="pointer-events-none select-none fixed -bottom-28 -right-20 w-[440px] h-[440px] rounded-full bg-teal-200/20 blur-[130px] ambient-b"></div>

    <!-- Centered Register Card -->
    <div class="relative z-10 w-full max-w-2xl bg-white/95 backdrop-blur-xl rounded-3xl shadow-brand-lg border border-amber-300/80 ring-4 ring-white/15 p-7 sm:p-9 space-y-6 card-glide">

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
                <span>Registrasi Akun</span>
            </span>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[#052E22] tracking-tight pt-1">
                Daftar Akun KitaPrint Express
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Pendaftaran Mitra Toko dan Kurir akan melalui verifikasi admin demi keamanan bersama.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-4 text-xs sm:text-sm font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form id="registerForm" action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="roleSelect" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22] mb-1.5">
                    Daftar Sebagai
                </label>
                <select
                    name="role"
                    id="roleSelect"
                    required
                    class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-900 outline-none transition-all duration-200"
                >
                    <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer (Pengguna Umum)</option>
                    <option value="mitra" {{ old('role') === 'mitra' ? 'selected' : '' }}>Mitra Toko Percetakan</option>
                    <option value="kurir" {{ old('role') === 'kurir' ? 'selected' : '' }}>Mitra Kurir</option>
                </select>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22] mb-1.5">
                        Nama Lengkap (Sesuai KTP)
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Nama lengkap Anda"
                        class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                    >
                </div>

                <div>
                    <label for="phone" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22] mb-1.5">
                        Nomor WhatsApp Aktif
                    </label>
                    <input
                        id="phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        required
                        class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                    >
                </div>
            </div>

            <div>
                <label for="email" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22] mb-1.5">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="nama@email.com"
                    class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                >
            </div>

            <!-- BLOK VERIFIKASI MITRA TOKO -->
            <div id="storeFields" class="hidden space-y-4 rounded-2xl border border-white/25 bg-gradient-to-br from-[#059669] via-[#0D9488] to-[#065F46] text-white p-5 sm:p-6 shadow-lg">
                <div class="space-y-1 pb-2.5 border-b border-white/20">
                    <span class="font-mono-tech inline-block bg-amber-300 text-[#064E3B] text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                        Verifikasi Mitra Toko
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-white">
                        Identitas Gerai, Foto &amp; Pinpoint Lokasi Peta
                    </h2>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="storeNameInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Nama Toko Percetakan *
                        </label>
                        <input
                            type="text"
                            name="store_name"
                            id="storeNameInput"
                            value="{{ old('store_name') }}"
                            placeholder="Contoh: Fotokopi Berkah Jaya"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                        >
                    </div>
                    <div>
                        <label for="operatingHoursInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Jam Operasional *
                        </label>
                        <input
                            type="text"
                            name="operating_hours"
                            id="operatingHoursInput"
                            value="{{ old('operating_hours', '08.00 - 21.00 WIB') }}"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                        >
                    </div>
                </div>

                <div>
                    <label for="storeAddressInput" class="block text-xs font-bold text-amber-200 mb-1">
                        Alamat Lengkap Toko *
                    </label>
                    <textarea
                        name="store_address"
                        id="storeAddressInput"
                        rows="2"
                        placeholder="Nama jalan, nomor ruko/rumah, RT/RW, kelurahan/kecamatan"
                        class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                    >{{ old('store_address') }}</textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="landmarkInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Patokan Lokasi *
                        </label>
                        <input
                            type="text"
                            name="landmark"
                            id="landmarkInput"
                            value="{{ old('landmark') }}"
                            placeholder="Contoh: Sebelah apotek / 200m gerbang kampus"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                        >
                    </div>
                    <div>
                        <label for="payoutAccountInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Rekening / E-Wallet Atas Nama Pemilik *
                        </label>
                        <input
                            type="text"
                            name="payout_account"
                            id="payoutAccountInput"
                            value="{{ old('payout_account') }}"
                            placeholder="Contoh: BRI 1234-5678 a.n. Nama Pemilik"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                        >
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="ktpPhotoInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Foto KTP Asli (Wajib) *
                        </label>
                        <input
                            type="file"
                            name="ktp_photo"
                            id="ktpPhotoInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                    </div>
                    <div>
                        <label for="storePhotoInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Foto Gerai Tampak Depan (Wajib) *
                        </label>
                        <input
                            type="file"
                            name="store_photo"
                            id="storePhotoInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                    </div>
                    <div>
                        <label for="selfieKtpInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Selfie Pegang KTP (Wajib) *
                        </label>
                        <input
                            type="file"
                            name="selfie_ktp_photo"
                            id="selfieKtpInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                    </div>
                    <div>
                        <label for="businessPermitInput" class="block text-xs font-bold text-white/90 mb-1">
                            Surat Izin Usaha (Opsional)
                        </label>
                        <input
                            type="file"
                            name="business_permit"
                            id="businessPermitInput"
                            accept="image/*,.pdf"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                    </div>
                </div>

                <!-- Pinpoint Lokasi Wajib di Peta -->
                <div class="space-y-2.5 pt-1">
                    <div class="flex flex-wrap justify-between items-center gap-2">
                        <label class="block text-xs font-bold text-amber-200">
                            Pinpoint Lokasi Gerai di Peta (Klik peta atau geser pin) *
                        </label>
                        <button
                            type="button"
                            onclick="useCurrentGPS()"
                            class="min-h-[36px] text-xs font-extrabold bg-amber-300 hover:bg-amber-200 active:scale-95 text-[#064E3B] px-3.5 py-1.5 rounded-xl shadow transition-all duration-200 cursor-pointer"
                        >
                            Ambil Lokasi GPS Saya
                        </button>
                    </div>
                    <div id="regStoreMap"></div>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="font-mono-tech text-white/85 block mb-1">Latitude</span>
                            <input
                                type="text"
                                name="latitude"
                                id="regLat"
                                value="{{ old('latitude', '0.5702000') }}"
                                readonly
                                class="w-full bg-white text-slate-900 border border-white/50 rounded-xl px-3 py-2 font-mono-tech font-semibold"
                            >
                        </div>
                        <div>
                            <span class="font-mono-tech text-white/85 block mb-1">Longitude</span>
                            <input
                                type="text"
                                name="longitude"
                                id="regLng"
                                value="{{ old('longitude', '101.4255000') }}"
                                readonly
                                class="w-full bg-white text-slate-900 border border-white/50 rounded-xl px-3 py-2 font-mono-tech font-semibold"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <!-- BLOK VERIFIKASI MITRA KURIR -->
            <div id="courierFields" class="hidden space-y-4 rounded-2xl border border-white/25 bg-gradient-to-br from-[#059669] via-[#0D9488] to-[#065F46] text-white p-5 sm:p-6 shadow-lg">
                <div class="space-y-1 pb-2.5 border-b border-white/20">
                    <span class="font-mono-tech inline-block bg-amber-300 text-[#064E3B] text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                        Identitas &amp; Keamanan Kurir
                    </span>
                    <h2 class="font-display text-base sm:text-lg font-extrabold text-white">
                        Verifikasi Identitas Diri, KTP, SIM, Alamat &amp; Foto Formal
                    </h2>
                    <p class="text-xs text-white/90">
                        Seluruh berkas wajib diisi akurat agar terhindar dari penyalahgunaan identitas dan penipuan pengiriman.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="courierNikInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Identitas Diri — NIK (16 Digit) *
                        </label>
                        <input
                            type="text"
                            name="nik"
                            id="courierNikInput"
                            value="{{ old('nik') }}"
                            maxlength="16"
                            placeholder="16 digit NIK sesuai KTP"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-mono-tech font-medium outline-none transition-all duration-200"
                        >
                    </div>
                    <div>
                        <label for="courierSimNumberInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Nomor SIM Aktif *
                        </label>
                        <input
                            type="text"
                            name="sim_number"
                            id="courierSimNumberInput"
                            value="{{ old('sim_number') }}"
                            placeholder="Nomor SIM C / SIM A"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-mono-tech font-medium outline-none transition-all duration-200"
                        >
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label for="courierVehicleTypeInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Jenis Kendaraan *
                        </label>
                        <select
                            name="vehicle_type"
                            id="courierVehicleTypeInput"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold outline-none transition-all duration-200"
                        >
                            <option value="Motor" {{ old('vehicle_type', 'Motor') === 'Motor' ? 'selected' : '' }}>Sepeda Motor</option>
                            <option value="Mobil" {{ old('vehicle_type') === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                        </select>
                    </div>
                    <div>
                        <label for="courierPlateInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Nomor Plat Kendaraan *
                        </label>
                        <input
                            type="text"
                            name="vehicle_plate"
                            id="courierPlateInput"
                            value="{{ old('vehicle_plate') }}"
                            placeholder="Contoh: BM 1234 XX"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm uppercase font-mono-tech font-semibold outline-none transition-all duration-200"
                        >
                    </div>
                    <div>
                        <label for="courierEmergencyInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Kontak Darurat (Keluarga) *
                        </label>
                        <input
                            type="text"
                            name="emergency_contact"
                            id="courierEmergencyInput"
                            value="{{ old('emergency_contact') }}"
                            placeholder="08xxxxxxxxxx (Wali/Keluarga)"
                            class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                        >
                    </div>
                </div>

                <div>
                    <label for="courierAddressInput" class="block text-xs font-bold text-amber-200 mb-1">
                        Alamat Lengkap Domisili (Wajib) *
                    </label>
                    <textarea
                        name="courier_address"
                        id="courierAddressInput"
                        rows="2"
                        placeholder="Alamat lengkap sesuai KTP / domisili aktif: jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota"
                        class="w-full bg-white text-slate-900 border border-white/50 focus:border-amber-300 focus:ring-2 focus:ring-amber-200 rounded-xl px-3.5 py-2.5 text-sm font-medium outline-none transition-all duration-200"
                    >{{ old('courier_address') }}</textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="courierKtpPhotoInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Foto KTP (Wajib) *
                        </label>
                        <input
                            type="file"
                            name="courier_ktp_photo"
                            id="courierKtpPhotoInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                    </div>

                    <div>
                        <label for="courierSimPhotoInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Foto SIM (Wajib) *
                        </label>
                        <input
                            type="file"
                            name="courier_sim_photo"
                            id="courierSimPhotoInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                    </div>

                    <div>
                        <label for="courierFormalPhotoInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Foto Formal (Wajib &bull; Maksimal 10 MB) *
                        </label>
                        <input
                            type="file"
                            name="formal_photo"
                            id="courierFormalPhotoInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                        <span id="formalPhotoInfo" class="block text-[11px] text-white/85 mt-1">
                            Format gambar, ukuran maks. 10 MB.
                        </span>
                    </div>

                    <div>
                        <label for="courierSelfieKtpInput" class="block text-xs font-bold text-amber-200 mb-1">
                            Selfie Pegang KTP (Anti-Penipuan) *
                        </label>
                        <input
                            type="file"
                            name="courier_selfie_ktp"
                            id="courierSelfieKtpInput"
                            accept="image/*"
                            class="w-full bg-white text-slate-800 border border-white/50 rounded-xl p-2 text-xs font-medium"
                        >
                        <span class="block text-[11px] text-white/85 mt-1">
                            Wajah dan KTP terlihat jelas dalam satu foto.
                        </span>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 bg-white/15 border border-white/25 rounded-xl p-3.5 text-xs text-white cursor-pointer">
                    <input
                        type="checkbox"
                        name="courier_declaration"
                        id="courierDeclarationInput"
                        value="1"
                        {{ old('courier_declaration') ? 'checked' : '' }}
                        class="mt-0.5 w-4 h-4 rounded accent-amber-300 shrink-0"
                    >
                    <span>
                        Saya menyatakan seluruh identitas diri, KTP, SIM, alamat lengkap, data kendaraan, dan foto formal adalah asli milik saya serta bersedia ditindak jika terjadi pelanggaran atau penipuan. *
                    </span>
                </label>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22]">
                            Kata Sandi
                        </label>
                        <button
                            type="button"
                            onclick="toggleRegPassword()"
                            id="toggleRegPassBtn"
                            class="text-xs font-bold text-emerald-800 hover:text-amber-600 rounded-lg px-1.5 py-0.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 cursor-pointer"
                        >
                            Tampilkan
                        </button>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Minimal 6 karakter"
                        class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="font-mono-tech block text-xs font-bold uppercase tracking-wider text-[#052E22] mb-1.5">
                        Konfirmasi Kata Sandi
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        placeholder="Ulangi kata sandi"
                        class="w-full bg-slate-50/90 focus:bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="cta-sheen min-h-[48px] w-full bg-gradient-to-r from-amber-300 via-amber-400 to-amber-500 hover:brightness-105 active:scale-[0.98] text-[#052E22] font-extrabold py-3.5 px-6 rounded-2xl text-sm sm:text-base shadow-amber-glow border border-amber-300 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 cursor-pointer"
            >
                Daftar Sekarang
            </button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-extrabold text-emerald-900 hover:text-amber-600 underline underline-offset-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 rounded">
                Masuk di sini
            </a>
        </div>
    </div>

    <script>
        const MAX_FORMAL_BYTES = 10 * 1024 * 1024; // 10 MB
        let regMap, regMarker;

        function initRegMap() {
            if (!window.L) return;
            if (regMap) {
                setTimeout(() => regMap.invalidateSize(), 150);
                return;
            }
            const lat = parseFloat(document.getElementById('regLat').value) || 0.5702;
            const lng = parseFloat(document.getElementById('regLng').value) || 101.4255;

            regMap = L.map('regStoreMap').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(regMap);

            regMarker = L.marker([lat, lng], { draggable: true }).addTo(regMap);

            regMarker.on('dragend', function (e) {
                const p = e.target.getLatLng();
                setPin(p.lat, p.lng);
            });

            regMap.on('click', function (e) {
                setPin(e.latlng.lat, e.latlng.lng);
            });

            setTimeout(() => regMap.invalidateSize(), 200);
        }

        function setPin(lat, lng) {
            if (regMarker) {
                regMarker.setLatLng([lat, lng]);
            }
            document.getElementById('regLat').value = lat.toFixed(7);
            document.getElementById('regLng').value = lng.toFixed(7);
        }

        function useCurrentGPS() {
            if (!navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition((pos) => {
                setPin(pos.coords.latitude, pos.coords.longitude);
                if (regMap) {
                    regMap.setView([pos.coords.latitude, pos.coords.longitude], 16);
                }
            });
        }

        function toggleRoleFields() {
            const role = document.getElementById('roleSelect').value;
            const isMitra = role === 'mitra';
            const isKurir = role === 'kurir';

            const storeBox = document.getElementById('storeFields');
            const courierBox = document.getElementById('courierFields');

            storeBox.classList.toggle('hidden', !isMitra);
            courierBox.classList.toggle('hidden', !isKurir);

            ['storeNameInput', 'storeAddressInput', 'landmarkInput', 'operatingHoursInput', 'payoutAccountInput', 'ktpPhotoInput', 'storePhotoInput', 'selfieKtpInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.required = isMitra;
            });

            ['courierNikInput', 'courierSimNumberInput', 'courierVehicleTypeInput', 'courierPlateInput', 'courierEmergencyInput', 'courierAddressInput', 'courierKtpPhotoInput', 'courierSimPhotoInput', 'courierFormalPhotoInput', 'courierSelfieKtpInput', 'courierDeclarationInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.required = isKurir;
            });

            if (isMitra) {
                initRegMap();
            }
        }

        function toggleRegPassword() {
            const pass = document.getElementById('password');
            const confirmPass = document.getElementById('password_confirmation');
            const btn = document.getElementById('toggleRegPassBtn');
            const nextType = pass.type === 'password' ? 'text' : 'password';
            pass.type = nextType;
            if (confirmPass) confirmPass.type = nextType;
            btn.textContent = nextType === 'text' ? 'Sembunyikan' : 'Tampilkan';
        }

        document.getElementById('courierFormalPhotoInput').addEventListener('change', function () {
            const info = document.getElementById('formalPhotoInfo');
            const file = this.files && this.files[0];
            if (!file) {
                info.textContent = 'Format gambar, ukuran maks. 10 MB.';
                info.className = 'block text-[11px] text-white/85 mt-1';
                return;
            }
            const mb = (file.size / (1024 * 1024)).toFixed(2);
            if (file.size > MAX_FORMAL_BYTES) {
                info.textContent = `Ukuran ${mb} MB melebihi batas maksimal 10 MB.`;
                info.className = 'block text-[11px] text-amber-200 font-bold mt-1';
                this.value = '';
            } else {
                info.textContent = `File dipilih: ${file.name} (${mb} MB)`;
                info.className = 'block text-[11px] text-amber-200 font-semibold mt-1';
            }
        });

        document.getElementById('registerForm').addEventListener('submit', function (e) {
            if (document.getElementById('roleSelect').value === 'kurir') {
                const formalInput = document.getElementById('courierFormalPhotoInput');
                const file = formalInput.files && formalInput.files[0];
                if (file && file.size > MAX_FORMAL_BYTES) {
                    e.preventDefault();
                    alert('Ukuran Foto Formal maksimal 10 MB.');
                }
            }
        });

        document.getElementById('roleSelect').addEventListener('change', toggleRoleFields);
        document.addEventListener('DOMContentLoaded', toggleRoleFields);
    </script>
</body>
</html>
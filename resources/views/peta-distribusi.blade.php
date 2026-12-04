<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Peta & Distribusi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet CSS untuk Peta Interaktif -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        emeraldDark: '#0b2b22',
                        emeraldCard: '#0c362b',
                        limeAccent: '#e2f13c',
                        mintSoft: '#dcf0cb',
                        bgLight: '#f2f4f3',
                    }
                }
            }
        }
    </script>
    <style>
        #peta-lumajang {
            height: 330px;
            width: 100%;
            border-radius: 1rem;
            z-index: 10;
        }
        .posko-marker-icon {
            background: transparent;
            border: none;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 14px;
            font-family: "Plus Jakarta Sans", sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#f2f4f3] text-emeraldDark font-sans antialiased flex flex-col relative overflow-x-hidden">

    <!-- Lapisan Gradasi Hijau Atas yang Menyatu ke #f2f4f3 -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[430px] bg-gradient-to-b from-[#07261d] via-[#124939] via-60% to-[#f2f4f3] -z-10"></div>

    <!-- HERO HEADER -->
    <div class="w-full pt-6 pb-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- 1. NAVBAR PILL -->
            <header class="bg-[#e8eeec]/95 backdrop-blur-md rounded-full px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-4 shadow-lg">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-emeraldDark">
                        RescuLuma
                    </a>

                    <nav class="hidden md:flex items-center gap-1.5">
                        <a href="{{ route('peta.distribusi') }}" class="flex items-center gap-2 bg-gradient-to-r from-[#e2f13c] to-[#d9f0a3] text-emeraldDark text-xs font-semibold px-4 py-2 rounded-full shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emeraldDark"></span>
                            <span>Peta & Distribusi</span>
                        </a>
                        <a href="{{ route('input.lapangan') }}" class="text-emeraldDark/75 hover:text-emeraldDark hover:bg-black/5 text-xs font-medium px-4 py-2 rounded-full transition">
                            Input Lapangan
                        </a>
                        <a href="{{ route('transparansi.posko') }}" class="text-emeraldDark/75 hover:text-emeraldDark hover:bg-black/5 text-xs font-medium px-4 py-2 rounded-full transition">
                            Transparansi & Posko Swadaya
                        </a>
                    </nav>
                </div>

                <!-- Status Sinkronisasi & Simulasi Blank Spot -->
                <div class="flex items-center gap-2.5">
                    <div id="status-badge" class="flex items-center gap-2 bg-gradient-to-r from-[#e2f13c] to-[#d9f0a3] text-emeraldDark text-xs font-semibold px-3.5 py-2 rounded-full transition">
                        <span id="status-dot" class="w-2 h-2 rounded-full bg-emerald-700"></span>
                        <span id="status-text">Online • Sinkron</span>
                    </div>

                    <button type="button" onclick="toggleBlankSpot()" class="flex items-center gap-3 bg-black/5 hover:bg-black/10 border border-black/10 text-emeraldDark text-xs font-medium pl-4 pr-2 py-1.5 rounded-full transition">
                        <span>Simulasi Blank Spot</span>
                        <span id="toggle-track" class="w-9 h-5 bg-black/20 rounded-full p-0.5 flex items-center transition-colors">
                            <span id="toggle-thumb" class="w-4 h-4 bg-white rounded-full shadow transform transition-transform"></span>
                        </span>
                    </button>
                </div>
            </header>

            <!-- 2. JUDUL HALAMAN -->
            <div class="mt-9 max-w-4xl text-white">
                <p class="text-[11px] font-semibold text-limeAccent/90 tracking-wide">
                    Kab. Lumajang • PBL PBO
                </p>
                <p class="text-[11px] text-gray-200/85 mt-1">
                    Tata Kelola Bencana, Logistik Posko & Transparansi Publik
                </p>

                <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight mt-2.5">
                    Pusat Kendali Logistik & Transparansi <br>
                    Kebencanaan Berbasis Data Real-Time
                </h1>

                <p class="text-xs sm:text-sm text-gray-200/90 mt-3 max-w-2xl leading-relaxed">
                    Mengatasi ketimpangan stok antar-posko, menjaga akuntabilitas donasi, dan memastikan operasi lapangan tetap berjalan di zona blank spot lereng Semeru.
                </p>
            </div>

        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 -mt-6 pb-12 space-y-8 flex-1">

        <!-- 3. PETA SEBARAN POSKO & PANEL KANAN -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kolom Kiri (8 Kolom): Peta Sebaran Posko Kabupaten Lumajang -->
            <div class="lg:col-span-8 bg-white rounded-3xl p-6 shadow-sm border border-gray-200/80">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-emeraldDark">Peta Sebaran Posko Kabupaten Lumajang</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Pantau status stok logistik dan kepadatan pengungsi tiap kecamatan secara real-time.</p>
                    </div>
                    <button type="button" onclick="resetTampilanPeta()" class="text-[11px] font-semibold text-emeraldDark bg-[#f4f6f5] hover:bg-gray-200/80 px-3 py-1.5 rounded-full transition">
                        Reset Tampilan Peta
                    </button>
                </div>

                <!-- Peta Interaktif -->
                <div class="relative">
                    <div id="peta-lumajang" class="border border-gray-200"></div>
                    <div class="absolute top-3 left-3 z-[400] bg-white/95 backdrop-blur-sm border border-gray-200 text-emeraldDark text-[10px] font-bold tracking-wider uppercase px-3 py-1.5 rounded-full shadow-sm pointer-events-none">
                        KABUPATEN LUMAJANG
                    </div>
                </div>

                <!-- Legenda Status (Warna Identik dengan Marker Peta & Kartu) -->
                <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-[10px] font-semibold tracking-wider uppercase text-gray-400">LEGENDA STATUS:</span>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" onclick="filterKategori('defisit', this)" class="legend-chip inline-flex items-center gap-1.5 bg-gradient-to-r from-[#e37b6b] to-[#f4e2b8] text-emeraldDark text-[11px] font-semibold px-3.5 py-1 rounded-full transition">
                            <span class="w-2 h-2 rounded-full bg-[#b93829]"></span>
                            <span>Defisit</span>
                        </button>

                        <button type="button" onclick="filterKategori('surplus', this)" class="legend-chip inline-flex items-center gap-1.5 bg-gradient-to-r from-[#e9f25c] to-[#d9f0a3] text-emeraldDark text-[11px] font-semibold px-3.5 py-1 rounded-full transition">
                            <span class="w-2 h-2 rounded-full bg-[#6b8e00]"></span>
                            <span>Surplus</span>
                        </button>

                        <button type="button" onclick="filterKategori('aman', this)" class="legend-chip inline-flex items-center gap-1.5 bg-gradient-to-r from-[#86e39b] to-[#dff5d6] text-emeraldDark text-[11px] font-semibold px-3.5 py-1 rounded-full transition">
                            <span class="w-2 h-2 rounded-full bg-[#15803d]"></span>
                            <span>Aman</span>
                        </button>

                        <button type="button" onclick="filterKategori('swadaya', this)" class="legend-chip inline-flex items-center gap-1.5 bg-[#f4f6f5] border border-gray-300 text-emeraldDark text-[11px] font-semibold px-3.5 py-1 rounded-full transition">
                            <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                            <span>Posko Swadaya Terverifikasi</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (4 Kolom): 5 Posko Aktif + Asisten AI RescuLuma -->
            <div class="lg:col-span-4 space-y-5">

                <!-- Kartu Gelap 5 Posko Aktif -->
                <div class="bg-emeraldCard text-white rounded-3xl p-6 shadow-md">
                    <h2 class="text-xl font-bold tracking-tight">5 Posko Aktif</h2>

                    <div class="mt-4">
                        <p class="text-[11px] text-gray-300">Total Pengungsi Terdata</p>
                        <div class="flex items-baseline gap-2.5 mt-1">
                            <span class="text-xl font-bold tracking-widest text-white">—</span>
                            <span class="text-[11px] text-gray-300">Data pengungsi belum tersedia</span>
                        </div>
                    </div>

                    <a href="{{ route('posko.detail', 'pronojowo') }}" class="mt-5 w-full bg-gradient-to-r from-[#e2f13c] to-[#dff29a] hover:brightness-95 text-emeraldDark font-bold text-xs py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 transition shadow">
                        <span class="w-2 h-2 rounded-full bg-emerald-700"></span>
                        <span>1 Posko Defisit Kritis</span>
                    </a>
                </div>

                <!-- Kartu Asisten AI RescuLuma -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm space-y-3.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-xl bg-mintSoft text-emeraldDark flex items-center justify-center text-xs font-bold shrink-0">
                                ✦
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-emeraldDark">Asisten AI RescuLuma</h3>
                                <p class="text-[10px] text-gray-500 leading-snug">Rekomendasi logistik & penanganan darurat</p>
                            </div>
                        </div>
                        <span class="bg-limeAccent text-emeraldDark text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">
                            AI READY
                        </span>
                    </div>

                    <p class="text-[11px] text-gray-500 leading-relaxed">
                        Rekomendasi logistik, redistribusi stok antar-posko, prioritas kebutuhan posko swadaya, dan penanganan darurat blank spot.
                    </p>

                    <div class="grid grid-cols-2 gap-1.5 text-[10px]">
                        <button type="button" onclick="isiPromptAI('Redistribusi stok antar-posko')" class="text-left bg-[#f7f9f8] hover:bg-mintSoft/50 border border-gray-200/70 text-emeraldDark font-medium px-2.5 py-1.5 rounded-lg truncate transition">
                            • Redistribusi stok antar-posko
                        </button>
                        <button type="button" onclick="isiPromptAI('Prioritas posko swadaya')" class="text-left bg-[#f7f9f8] hover:bg-mintSoft/50 border border-gray-200/70 text-emeraldDark font-medium px-2.5 py-1.5 rounded-lg truncate transition">
                            • Prioritas posko swadaya
                        </button>
                        <button type="button" onclick="isiPromptAI('Penanganan blank spot')" class="text-left bg-[#f7f9f8] hover:bg-mintSoft/50 border border-gray-200/70 text-emeraldDark font-medium px-2.5 py-1.5 rounded-lg truncate transition">
                            • Penanganan blank spot
                        </button>
                        <button type="button" onclick="isiPromptAI('Kebutuhan logistik 24 jam')" class="text-left bg-[#f7f9f8] hover:bg-mintSoft/50 border border-gray-200/70 text-emeraldDark font-medium px-2.5 py-1.5 rounded-lg truncate transition">
                            • Kebutuhan logistik 24 jam
                        </button>
                    </div>

                    <div id="respon-ai" class="hidden bg-[#f4f8f5] border border-mintSoft rounded-xl p-2.5 text-[11px] text-emeraldDark leading-relaxed"></div>

                    <form onsubmit="kirimPromptAI(event)" class="flex items-center gap-2 pt-0.5">
                        <input id="input-ai" type="text" placeholder="Tanyakan rekomendasi logistik..." class="flex-1 bg-[#f7f9f8] border border-gray-200 rounded-xl px-3 py-2 text-[11px] text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark">
                        <button type="submit" class="bg-[#0b4a39] hover:bg-emeraldDark text-white font-semibold text-[11px] px-3 py-2 rounded-xl transition shrink-0">
                            Minta Rekomendasi →
                        </button>
                    </form>
                </div>

            </div>

        </section>

        <!-- 4. STATUS POSKO DI LAPANGAN (5 KARTU POSKO) -->
        <section>
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 class="text-base font-bold text-emeraldDark">Status posko di lapangan</h2>
                <span class="text-[10px] font-semibold tracking-wider uppercase text-gray-400">05 POSKO / KAB. LUMAJANG</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- 01: Posko Candipuro (SURPLUS) -->
                <a href="{{ route('posko.detail', 'candipuro') }}" class="group bg-white hover:bg-gray-50/90 border border-gray-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[168px] shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="bg-gradient-to-r from-[#e9f25c] to-[#d9f0a3] text-emeraldDark text-[10px] font-bold px-3 py-0.5 rounded-full uppercase">
                            SURPLUS
                        </span>
                        <span class="text-[11px] font-semibold text-gray-400">01</span>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-bold text-sm text-emeraldDark group-hover:underline">Posko Candipuro</h3>
                        <p class="text-[11px] text-gray-500 mt-1">Siap untuk redistribusi</p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-[10px] font-semibold tracking-wider uppercase text-gray-400 group-hover:text-emeraldDark transition">
                        <span>LOGISTIK & PENGUNGSI</span>
                        <span class="text-sm leading-none group-hover:translate-x-0.5 transition">→</span>
                    </div>
                </a>

                <!-- 02: Posko Pronojiwo (DEFISIT) -->
                <a href="{{ route('posko.detail', 'pronojowo') }}" class="group bg-white hover:bg-gray-50/90 border border-gray-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[168px] shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="bg-gradient-to-r from-[#e37b6b] to-[#f4e2b8] text-emeraldDark text-[10px] font-bold px-3 py-0.5 rounded-full uppercase">
                            DEFISIT
                        </span>
                        <span class="text-[11px] font-semibold text-gray-400">02</span>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-bold text-sm text-emeraldDark group-hover:underline">Posko Pronojiwo</h3>
                        <p class="text-[11px] text-gray-500 mt-1">(Obat-obatan & MPASI)</p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-[10px] font-semibold tracking-wider uppercase text-gray-400 group-hover:text-emeraldDark transition">
                        <span>LOGISTIK & PENGUNGSI</span>
                        <span class="text-sm leading-none group-hover:translate-x-0.5 transition">→</span>
                    </div>
                </a>

                <!-- 03: Posko Tempursari (DEFISIT) -->
                <a href="{{ route('posko.detail', 'tempursari') }}" class="group bg-white hover:bg-gray-50/90 border border-gray-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[168px] shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="bg-gradient-to-r from-[#e37b6b] to-[#f4e2b8] text-emeraldDark text-[10px] font-bold px-3 py-0.5 rounded-full uppercase">
                            DEFISIT
                        </span>
                        <span class="text-[11px] font-semibold text-gray-400">03</span>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-bold text-sm text-emeraldDark group-hover:underline">Posko Tempursari</h3>
                        <p class="text-[11px] text-gray-500 mt-1">(Air Bersih & Tenda)</p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-[10px] font-semibold tracking-wider uppercase text-gray-400 group-hover:text-emeraldDark transition">
                        <span>LOGISTIK & PENGUNGSI</span>
                        <span class="text-sm leading-none group-hover:translate-x-0.5 transition">→</span>
                    </div>
                </a>

                <!-- 04: Posko Sumberwuluh (AMAN) -->
                <a href="{{ route('posko.detail', 'sumberwuluh') }}" class="group bg-white hover:bg-gray-50/90 border border-gray-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[168px] shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="bg-gradient-to-r from-[#86e39b] to-[#dff5d6] text-emeraldDark text-[10px] font-bold px-3 py-0.5 rounded-full uppercase">
                            AMAN
                        </span>
                        <span class="text-[11px] font-semibold text-gray-400">04</span>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-bold text-sm text-emeraldDark group-hover:underline">Posko Sumberwuluh</h3>
                        <p class="text-[11px] text-gray-500 mt-1">Stok logistik terpantau aman</p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-[10px] font-semibold tracking-wider uppercase text-gray-400 group-hover:text-emeraldDark transition">
                        <span>LOGISTIK & PENGUNGSI</span>
                        <span class="text-sm leading-none group-hover:translate-x-0.5 transition">→</span>
                    </div>
                </a>

                <!-- 05: Posko Pasrujambe (AMAN) -->
                <a href="{{ route('posko.detail', 'pasrujambe') }}" class="group bg-white hover:bg-gray-50/90 border border-gray-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[168px] shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="bg-gradient-to-r from-[#86e39b] to-[#dff5d6] text-emeraldDark text-[10px] font-bold px-3 py-0.5 rounded-full uppercase">
                            AMAN
                        </span>
                        <span class="text-[11px] font-semibold text-gray-400">05</span>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-bold text-sm text-emeraldDark group-hover:underline">Posko Pasrujambe</h3>
                        <p class="text-[11px] text-gray-500 mt-1">Stok logistik terpantau aman</p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-[10px] font-semibold tracking-wider uppercase text-gray-400 group-hover:text-emeraldDark transition">
                        <span>LOGISTIK & PENGUNGSI</span>
                        <span class="text-sm leading-none group-hover:translate-x-0.5 transition">→</span>
                    </div>
                </a>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-5 border-t border-gray-200/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-gray-400">
        <div class="flex items-center gap-3">
            <span class="font-bold text-emeraldDark">RescuLuma</span>
            <span>Pusat kendali logistik • Kabupaten Lumajang</span>
        </div>
        <span>PBL PBO / Sistem Tanggap Darurat</span>
    </footer>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <script>
        let isBlankSpot = false;
        let selectedCategory = null;

        function toggleBlankSpot() {
            isBlankSpot = !isBlankSpot;
            const badge = document.getElementById('status-badge');
            const dot = document.getElementById('status-dot');
            const text = document.getElementById('status-text');
            const track = document.getElementById('toggle-track');
            const thumb = document.getElementById('toggle-thumb');

            if (isBlankSpot) {
                badge.className = 'flex items-center gap-2 bg-amber-100 text-amber-900 text-xs font-semibold px-3.5 py-2 rounded-full transition';
                dot.className = 'w-2 h-2 rounded-full bg-amber-600';
                text.textContent = 'Offline • Antrean Lokal';
                track.classList.remove('bg-black/20');
                track.classList.add('bg-emeraldDark');
                thumb.classList.add('translate-x-4');
            } else {
                badge.className = 'flex items-center gap-2 bg-gradient-to-r from-[#e2f13c] to-[#d9f0a3] text-emeraldDark text-xs font-semibold px-3.5 py-2 rounded-full transition';
                dot.className = 'w-2 h-2 rounded-full bg-emerald-700';
                text.textContent = 'Online • Sinkron';
                track.classList.remove('bg-emeraldDark');
                track.classList.add('bg-black/20');
                thumb.classList.remove('translate-x-4');
            }
        }

        // 5 Titik Posko di Kabupaten Lumajang dengan warna identik sesuai legenda
        const dataPosko = [
            {
                slug: 'candipuro',
                nama: 'Posko Candipuro',
                kecamatan: 'Kec. Candipuro',
                statusLabel: 'SURPLUS',
                kategori: 'surplus',
                ringkasan: 'Siap untuk redistribusi',
                gradBg: 'linear-gradient(90deg, #e9f25c 0%, #d9f0a3 100%)',
                teksWarna: '#0b2b22',
                ringWarna: '#6b8e00',
                lat: -8.2156,
                lng: 113.0652
            },
            {
                slug: 'pronojowo',
                nama: 'Posko Pronojiwo',
                kecamatan: 'Kec. Pronojiwo',
                statusLabel: 'DEFISIT',
                kategori: 'defisit',
                ringkasan: 'Butuh Obat-obatan & MPASI',
                gradBg: 'linear-gradient(90deg, #e37b6b 0%, #f4e2b8 100%)',
                teksWarna: '#0b2b22',
                ringWarna: '#b93829',
                lat: -8.2039,
                lng: 112.9275
            },
            {
                slug: 'tempursari',
                nama: 'Posko Tempursari',
                kecamatan: 'Kec. Tempursari',
                statusLabel: 'DEFISIT',
                kategori: 'defisit',
                ringkasan: 'Butuh Air Bersih & Tenda',
                gradBg: 'linear-gradient(90deg, #e37b6b 0%, #f4e2b8 100%)',
                teksWarna: '#0b2b22',
                ringWarna: '#b93829',
                lat: -8.3106,
                lng: 113.0256
            },
            {
                slug: 'sumberwuluh',
                nama: 'Posko Sumberwuluh',
                kecamatan: 'Kec. Candipuro (Sumberwuluh)',
                statusLabel: 'AMAN',
                kategori: 'aman',
                ringkasan: 'Stok logistik terpantau aman',
                gradBg: 'linear-gradient(90deg, #86e39b 0%, #dff5d6 100%)',
                teksWarna: '#0b2b22',
                ringWarna: '#15803d',
                lat: -8.1745,
                lng: 113.0268
            },
            {
                slug: 'pasrujambe',
                nama: 'Posko Pasrujambe',
                kecamatan: 'Kec. Pasrujambe',
                statusLabel: 'AMAN',
                kategori: 'aman',
                ringkasan: 'Stok logistik terpantau aman',
                gradBg: 'linear-gradient(90deg, #86e39b 0%, #dff5d6 100%)',
                teksWarna: '#0b2b22',
                ringWarna: '#15803d',
                lat: -8.1328,
                lng: 113.0794
            }
        ];

        const map = L.map('peta-lumajang', {
            zoomControl: true,
            scrollWheelZoom: true
        }).setView([-8.215, 113.015], 11);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        const markerLayerGroup = L.layerGroup().addTo(map);

        function buatIconPosko(posko) {
            return L.divIcon({
                className: 'posko-marker-icon',
                iconSize: [28, 28],
                iconAnchor: [14, 14],
                popupAnchor: [0, -14],
                html: `
                    <div style="
                        width: 26px;
                        height: 26px;
                        border-radius: 9999px;
                        background: ${posko.gradBg};
                        color: ${posko.teksWarna};
                        border: 2.5px solid ${posko.ringWarna};
                        box-shadow: 0 4px 10px rgba(0,0,0,0.22);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 9px;
                        font-weight: 800;
                    ">
                        ●
                    </div>
                `
            });
        }

        function renderMarkers(filterCat = null) {
            markerLayerGroup.clearLayers();
            const bounds = [];

            dataPosko.forEach(posko => {
                if (filterCat && posko.kategori !== filterCat) return;

                const marker = L.marker([posko.lat, posko.lng], {
                    icon: buatIconPosko(posko)
                });

                marker.bindPopup(`
                    <div class="p-1 min-w-[180px]">
                        <span style="background:${posko.gradBg};color:${posko.teksWarna};" class="inline-block text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                            ${posko.statusLabel}
                        </span>
                        <div class="font-bold text-sm text-[#0b2b22] mt-1.5">${posko.nama}</div>
                        <div class="text-[11px] text-gray-500">${posko.kecamatan}</div>
                        <div class="text-xs text-gray-700 mt-1">${posko.ringkasan}</div>
                        <a href="/posko/${posko.slug}" class="inline-block mt-2.5 text-[11px] font-bold text-[#0b4a39] underline">
                            Buka Detail Posko →
                        </a>
                    </div>
                `);

                marker.addTo(markerLayerGroup);
                bounds.push([posko.lat, posko.lng]);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [36, 36], maxZoom: 12 });
            }
        }

        function filterKategori(cat, btn) {
            if (selectedCategory === cat) {
                resetTampilanPeta();
                return;
            }
            selectedCategory = cat;
            document.querySelectorAll('.legend-chip').forEach(el => el.classList.remove('ring-2', 'ring-emeraldDark', 'ring-offset-1'));
            btn.classList.add('ring-2', 'ring-emeraldDark', 'ring-offset-1');
            renderMarkers(cat);
        }

        function resetTampilanPeta() {
            selectedCategory = null;
            document.querySelectorAll('.legend-chip').forEach(el => el.classList.remove('ring-2', 'ring-emeraldDark', 'ring-offset-1'));
            renderMarkers(null);
        }

        function isiPromptAI(topik) {
            document.getElementById('input-ai').value = topik;
            tampilkanJawabanAI(topik);
        }

        function kirimPromptAI(e) {
            e.preventDefault();
            const val = document.getElementById('input-ai').value.trim();
            if (!val) return;
            tampilkanJawabanAI(val);
        }

        function tampilkanJawabanAI(topik) {
            const box = document.getElementById('respon-ai');
            box.classList.remove('hidden');
            box.textContent = `Rekomendasi (${topik}): Prioritaskan pengiriman Air Bersih & Obat-obatan dari Posko Candipuro (Surplus) ke Posko Pronojiwo & Tempursari (Defisit), serta simpan pembaruan ke antrean lokal saat sinyal terputus.`;
        }

        renderMarkers(null);
    </script>
</body>
</html>
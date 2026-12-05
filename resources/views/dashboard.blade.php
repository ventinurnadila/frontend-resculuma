<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Dashboard Petugas (Peta & Distribusi)</title>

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
                        inkDark: '#1c1917',
                        charcoalBtn: '#1e1e1d',
                        orangeBright: '#ea580c',
                        orangeSoft: '#fbd09c',
                        canvasCream: '#faf8f5',
                    }
                }
            }
        }
    </script>
    <style>
        #peta-dashboard {
            height: 315px;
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
<body class="min-h-screen bg-[#faf8f5] text-inkDark font-sans antialiased flex flex-col relative overflow-x-hidden">

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[360px] bg-gradient-to-b from-[#9a3906] via-[#d9580c] via-60% to-[#faf8f5] -z-10"></div>

    <div class="w-full pt-6 pb-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <header class="bg-white rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3 shadow-md border border-orange-100">
                <div class="flex items-center gap-5 lg:gap-7 min-w-0">
                    <a href="{{ route('home') }}" class="leading-tight shrink-0">
                        <span class="block text-sm sm:text-base font-bold tracking-tight text-inkDark">RescuLuma</span>
                        <span class="block text-[9px] font-medium text-stone-400">Dashboard Petugas</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1">
                        <a href="{{ route('peta.distribusi') }}" class="bg-[#fbd09c] text-inkDark text-xs font-semibold px-4 py-1.5 rounded-full transition">
                            Peta & Distribusi
                        </a>
                        <a href="{{ route('input.lapangan') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Input Lapangan
                        </a>
                        <a href="{{ route('peta.distribusi') }}#status-posko" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Redistribusi Logistik
                        </a>
                        <a href="{{ route('transparansi.posko') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Donasi & Posko Swadaya
                        </a>
                    </nav>
                </div>

                <a href="{{ route('home') }}" class="bg-charcoalBtn hover:bg-black text-white text-xs font-semibold px-4 sm:px-5 py-2 rounded-full transition shrink-0">
                    Keluar
                </a>
            </header>

            <div class="flex md:hidden items-center gap-1.5 overflow-x-auto mt-3 pb-1">
                <a href="{{ route('peta.distribusi') }}" class="bg-[#fbd09c] text-inkDark text-[11px] font-semibold px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Peta & Distribusi
                </a>
                <a href="{{ route('input.lapangan') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Input Lapangan
                </a>
                <a href="{{ route('transparansi.posko') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Donasi & Posko Swadaya
                </a>
            </div>

            <div class="mt-8 max-w-4xl text-white">
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.15] tracking-tight">
                    Peta & Distribusi
                </h1>
                <p class="text-xs sm:text-sm text-orange-50/95 mt-2">
                    Ruang kerja Admin Posko dan Super Admin.
                </p>
            </div>

        </div>
    </div>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <div class="lg:col-span-8 bg-white rounded-3xl p-6 shadow-sm border border-stone-200/80 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                        <h2 class="text-base sm:text-lg font-bold text-inkDark">Peta Sebaran Posko Kabupaten Lumajang</h2>
                        <button type="button" onclick="resetTampilanPeta()" class="text-[11px] font-semibold text-stone-600 hover:text-inkDark bg-stone-100 hover:bg-stone-200/80 px-3 py-1 rounded-full transition">
                            Reset Tampilan
                        </button>
                    </div>

                    <div class="relative">
                        <div id="peta-dashboard" class="border border-stone-200"></div>
                        <div class="absolute top-3 left-3 z-[400] bg-white/95 backdrop-blur-sm border border-stone-200 text-inkDark text-[9px] font-bold tracking-wider uppercase px-3 py-1 rounded-full shadow-xs pointer-events-none">
                            KABUPATEN LUMAJANG
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center gap-2">
                    <span class="text-[9px] font-bold tracking-wider uppercase text-stone-400 mr-1">
                        LEGENDA STATUS
                    </span>

                    <button type="button" onclick="filterKategori('defisit', this)" class="legend-chip bg-[#dc2626] text-white text-[10px] font-semibold px-3.5 py-1 rounded-full transition hover:opacity-90">
                        Defisit
                    </button>

                    <button type="button" onclick="filterKategori('surplus', this)" class="legend-chip bg-[#eab308] text-white text-[10px] font-semibold px-3.5 py-1 rounded-full transition hover:opacity-90">
                        Surplus
                    </button>

                    <button type="button" onclick="filterKategori('aman', this)" class="legend-chip bg-[#16a34a] text-white text-[10px] font-semibold px-3.5 py-1 rounded-full transition hover:opacity-90">
                        Aman
                    </button>

                    <button type="button" onclick="filterKategori('swadaya', this)" class="legend-chip bg-[#2563eb] text-white text-[10px] font-semibold px-3.5 py-1 rounded-full transition hover:opacity-90">
                        Posko Swadaya Terverifikasi
                    </button>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-5">

                <div class="bg-gradient-to-br from-[#ea580c] via-[#e04f07] to-[#c2410c] text-white rounded-3xl p-6 shadow-md">
                    <h2 class="text-xl font-bold tracking-tight">5 Posko Aktif</h2>

                    <div class="mt-3">
                        <p class="text-[11px] text-orange-100/90">Total Pengungsi</p>
                        <div class="mt-0.5 flex items-baseline gap-1.5">
                            <span class="text-3xl font-bold tracking-tight">976</span>
                            <span class="text-xs text-orange-100/90">jiwa</span>
                        </div>
                    </div>

                    <a href="{{ route('posko.detail', 'pronojowo') }}" class="mt-4 w-full bg-[#dc2626] hover:bg-[#b91c1c] text-white text-[10px] font-bold tracking-wide uppercase py-2 px-4 rounded-full flex items-center justify-center transition shadow-xs">
                        2 POSKO DEFISIT
                    </a>
                </div>

                <div class="bg-white text-inkDark rounded-3xl p-5 shadow-sm border border-stone-200/80 space-y-3.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-charcoalBtn text-white flex items-center justify-center text-xs font-bold shrink-0">
                                ✦
                            </div>
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-inkDark leading-tight">Asisten AI RescuLuma</h3>
                                <p class="text-[10px] text-stone-400">Rekomendasi logistik & penanganan darurat</p>
                            </div>
                        </div>
                        <span class="bg-[#fde8cf] text-[#c2410c] text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase shrink-0">
                            AI AKTIF
                        </span>
                    </div>

                    <p class="text-[11px] text-stone-600 leading-relaxed">
                        Rekomendasi logistik, redistribusi stok antar posko, prioritas kebutuhan posko swadaya, dan penanganan darurat blank spot.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <button type="button" onclick="pilihPromptAI('Redistribusi stok antar posko')" class="text-left bg-[#faf8f5] hover:bg-orange-50 border border-stone-200/80 rounded-xl px-3 py-2 text-[10px] font-medium text-inkDark flex items-center gap-1.5 transition">
                            <span class="w-1.5 h-1.5 rounded-full bg-orangeBright shrink-0"></span>
                            <span class="truncate">Redistribusi stok antar posko</span>
                        </button>
                        <button type="button" onclick="pilihPromptAI('Prioritas posko swadaya')" class="text-left bg-[#faf8f5] hover:bg-orange-50 border border-stone-200/80 rounded-xl px-3 py-2 text-[10px] font-medium text-inkDark flex items-center gap-1.5 transition">
                            <span class="w-1.5 h-1.5 rounded-full bg-orangeBright shrink-0"></span>
                            <span class="truncate">Prioritas posko swadaya</span>
                        </button>
                        <button type="button" onclick="pilihPromptAI('Penanganan blank spot')" class="text-left bg-[#faf8f5] hover:bg-orange-50 border border-stone-200/80 rounded-xl px-3 py-2 text-[10px] font-medium text-inkDark flex items-center gap-1.5 transition">
                            <span class="w-1.5 h-1.5 rounded-full bg-orangeBright shrink-0"></span>
                            <span class="truncate">Penanganan blank spot</span>
                        </button>
                        <button type="button" onclick="pilihPromptAI('Kebutuhan logistik 24 jam')" class="text-left bg-[#faf8f5] hover:bg-orange-50 border border-stone-200/80 rounded-xl px-3 py-2 text-[10px] font-medium text-inkDark flex items-center gap-1.5 transition">
                            <span class="w-1.5 h-1.5 rounded-full bg-orangeBright shrink-0"></span>
                            <span class="truncate">Kebutuhan logistik 24 jam</span>
                        </button>
                    </div>

                    <form onsubmit="kirimRekomendasiAI(event)" class="flex items-center gap-2 pt-0.5">
                        <input id="input-ai" type="text"
                            placeholder="Tanyakan rekomendasi logistik..."
                            class="flex-1 min-w-0 bg-[#faf8f5] border border-stone-200/90 rounded-full px-3.5 py-2 text-[11px] text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                        <button type="submit" class="bg-charcoalBtn hover:bg-black text-white text-[10px] font-semibold px-3.5 py-2 rounded-full flex items-center gap-1 transition shrink-0">
                            <span>Minta Rekomendasi</span>
                            <span>→</span>
                        </button>
                    </form>

                    <div id="hasil-ai" class="hidden bg-[#fff7ed] border border-orange-200 rounded-2xl p-3 text-[11px] text-inkDark leading-relaxed"></div>
                </div>

            </div>

        </section>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl px-6 py-5 border border-stone-200/80 shadow-xs flex items-end justify-between">
                <div>
                    <p class="text-[11px] font-semibold text-orangeBright">Defisit Kritis</p>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-3xl font-bold text-inkDark">2</span>
                        <span class="text-[11px] text-stone-400">posko</span>
                    </div>
                </div>
                <a href="{{ route('posko.detail', 'pronojowo') }}" class="text-xs font-semibold text-orangeBright hover:underline">
                    Tangani →
                </a>
            </div>

            <div class="bg-white rounded-2xl px-6 py-5 border border-stone-200/80 shadow-xs flex items-end justify-between">
                <div>
                    <p class="text-[11px] font-semibold text-orangeBright">Verifikasi Posko Swadaya</p>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-3xl font-bold text-inkDark">1</span>
                        <span class="text-[11px] text-stone-400">menunggu</span>
                    </div>
                </div>
                <a href="{{ route('transparansi.posko') }}" class="text-xs font-semibold text-orangeBright hover:underline">
                    Tinjau →
                </a>
            </div>
        </section>

        <section id="status-posko">
            <h2 class="text-sm sm:text-base font-bold text-inkDark mb-4">Status posko di lapangan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
               
                <a href="{{ route('posko.detail', 'candipuro') }}" class="group bg-white hover:bg-stone-50 border border-stone-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[154px] shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="bg-[#eab308] text-white text-[9px] font-bold px-3 py-0.5 rounded-full uppercase">
                            SURPLUS
                        </span>
                        <span class="text-[10px] font-semibold text-stone-400">01</span>
                    </div>

                    <div class="mt-3">
                        <h3 class="font-bold text-sm text-inkDark group-hover:underline">Posko Candipuro</h3>
                        <p class="text-[11px] text-stone-500 mt-1">Siap untuk redistribusi</p>
                    </div>

                    <div class="mt-4 flex justify-end text-sm text-stone-400 group-hover:text-orangeBright group-hover:translate-x-0.5 transition">
                        →
                    </div>
                </a>

                <a href="{{ route('posko.detail', 'pronojowo') }}" class="group bg-white hover:bg-stone-50 border border-stone-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[154px] shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="bg-[#dc2626] text-white text-[9px] font-bold px-3 py-0.5 rounded-full uppercase">
                            DEFISIT
                        </span>
                        <span class="text-[10px] font-semibold text-stone-400">02</span>
                    </div>

                    <div class="mt-3">
                        <h3 class="font-bold text-sm text-inkDark group-hover:underline">Posko Pronojiwo</h3>
                        <p class="text-[11px] text-stone-500 mt-1">(Obat-obatan & MPASI)</p>
                    </div>

                    <div class="mt-4 flex justify-end text-sm text-stone-400 group-hover:text-orangeBright group-hover:translate-x-0.5 transition">
                        →
                    </div>
                </a>

                <a href="{{ route('posko.detail', 'tempursari') }}" class="group bg-white hover:bg-stone-50 border border-stone-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[154px] shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="bg-[#dc2626] text-white text-[9px] font-bold px-3 py-0.5 rounded-full uppercase">
                            DEFISIT
                        </span>
                        <span class="text-[10px] font-semibold text-stone-400">03</span>
                    </div>

                    <div class="mt-3">
                        <h3 class="font-bold text-sm text-inkDark group-hover:underline">Posko Tempursari</h3>
                        <p class="text-[11px] text-stone-500 mt-1">(Air Bersih & Tenda)</p>
                    </div>

                    <div class="mt-4 flex justify-end text-sm text-stone-400 group-hover:text-orangeBright group-hover:translate-x-0.5 transition">
                        →
                    </div>
                </a>

                <a href="{{ route('posko.detail', 'sumberwuluh') }}" class="group bg-white hover:bg-stone-50 border border-stone-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[154px] shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="bg-[#16a34a] text-white text-[9px] font-bold px-3 py-0.5 rounded-full uppercase">
                            AMAN
                        </span>
                        <span class="text-[10px] font-semibold text-stone-400">04</span>
                    </div>

                    <div class="mt-3">
                        <h3 class="font-bold text-sm text-inkDark group-hover:underline">Posko Sumberwuluh</h3>
                        <p class="text-[11px] text-stone-500 mt-1">Stok logistik terpantau aman</p>
                    </div>

                    <div class="mt-4 flex justify-end text-sm text-stone-400 group-hover:text-orangeBright group-hover:translate-x-0.5 transition">
                        →
                    </div>
                </a>

                <a href="{{ route('posko.detail', 'pasrujambe') }}" class="group bg-white hover:bg-stone-50 border border-stone-200/80 rounded-2xl p-5 transition flex flex-col justify-between min-h-[154px] shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="bg-[#16a34a] text-white text-[9px] font-bold px-3 py-0.5 rounded-full uppercase">
                            AMAN
                        </span>
                        <span class="text-[10px] font-semibold text-stone-400">05</span>
                    </div>

                    <div class="mt-3">
                        <h3 class="font-bold text-sm text-inkDark group-hover:underline">Posko Pasrujambe</h3>
                        <p class="text-[11px] text-stone-500 mt-1">Stok logistik terpantau aman</p>
                    </div>

                    <div class="mt-4 flex justify-end text-sm text-stone-400 group-hover:text-orangeBright group-hover:translate-x-0.5 transition">
                        →
                    </div>
                </a>
            </div>
        </section>

    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <script>
        let selectedCategory = null;

        const dataPosko = [
            {
                slug: 'candipuro',
                nama: 'Posko Candipuro',
                kecamatan: 'Kec. Candipuro',
                statusLabel: 'SURPLUS',
                kategori: 'surplus',
                warna: '#eab308',
                ringkasan: 'Siap untuk redistribusi',
                lat: -8.2156,
                lng: 113.0652
            },
            {
                slug: 'pronojowo',
                nama: 'Posko Pronojiwo',
                kecamatan: 'Kec. Pronojiwo',
                statusLabel: 'DEFISIT',
                kategori: 'defisit',
                warna: '#dc2626',
                ringkasan: 'Defisit obat-obatan & MPASI',
                lat: -8.2039,
                lng: 112.9275
            },
            {
                slug: 'tempursari',
                nama: 'Posko Tempursari',
                kecamatan: 'Kec. Tempursari',
                statusLabel: 'DEFISIT',
                kategori: 'defisit',
                warna: '#dc2626',
                ringkasan: 'Defisit air bersih & tenda',
                lat: -8.3106,
                lng: 113.0256
            },
            {
                slug: 'sumberwuluh',
                nama: 'Posko Sumberwuluh',
                kecamatan: 'Kec. Candipuro (Sumberwuluh)',
                statusLabel: 'AMAN',
                kategori: 'aman',
                warna: '#16a34a',
                ringkasan: 'Stok logistik terpantau aman',
                lat: -8.1745,
                lng: 113.0268
            },
            {
                slug: 'pasrujambe',
                nama: 'Posko Pasrujambe',
                kecamatan: 'Kec. Pasrujambe',
                statusLabel: 'AMAN',
                kategori: 'aman',
                warna: '#16a34a',
                ringkasan: 'Stok logistik terpantau aman',
                lat: -8.1328,
                lng: 113.0794
            }
        ];

        const map = L.map('peta-dashboard', {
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
                        background-color: ${posko.warna};
                        border: 3px solid #ffffff;
                        box-shadow: 0 3px 10px rgba(0,0,0,0.28);
                    "></div>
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
                    <div class="p-1 min-w-[175px]">
                        <span style="background-color:${posko.warna};" class="inline-block text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                            ${posko.statusLabel}
                        </span>
                        <div class="font-bold text-sm text-[#1c1917] mt-1.5">${posko.nama}</div>
                        <div class="text-[11px] text-stone-500">${posko.kecamatan}</div>
                        <div class="text-xs text-stone-700 mt-1">${posko.ringkasan}</div>
                        <a href="/posko/${posko.slug}" class="inline-block mt-2.5 text-[11px] font-bold text-[#c2410c] underline">
                            Lihat Detail Posko →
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
            document.querySelectorAll('.legend-chip').forEach(el => el.classList.remove('ring-2', 'ring-inkDark', 'ring-offset-1'));
            btn.classList.add('ring-2', 'ring-inkDark', 'ring-offset-1');
            renderMarkers(cat);
        }

        function resetTampilanPeta() {
            selectedCategory = null;
            document.querySelectorAll('.legend-chip').forEach(el => el.classList.remove('ring-2', 'ring-inkDark', 'ring-offset-1'));
            renderMarkers(null);
        }

        const jawabanAI = {
            'Redistribusi stok antar posko': 'Salurkan kelebihan logistik dari Posko Candipuro (Surplus) ke Posko Pronojiwo (obat-obatan & MPASI) serta Posko Tempursari (air bersih & tenda).',
            'Prioritas posko swadaya': 'Tinjau 1 posko swadaya yang menunggu verifikasi dan sesuaikan alokasi kebutuhan dasar agar tidak tumpang tindih dengan posko utama.',
            'Penanganan blank spot': 'Simpan laporan lapangan secara lokal terlebih dahulu lalu sinkronkan segera setelah koneksi jaringan stabil di titik posko terdekat.',
            'Kebutuhan logistik 24 jam': 'Prioritaskan air bersih, tenda, obat-obatan/P3K, dan MPASI untuk 2 posko berstatus defisit sambil menjaga stok aman di Sumberwuluh & Pasrujambe.'
        };

        function pilihPromptAI(teks) {
            document.getElementById('input-ai').value = teks;
            tampilkanHasilAI(teks);
        }

        function kirimRekomendasiAI(e) {
            e.preventDefault();
            const val = document.getElementById('input-ai').value.trim();
            if (!val) return;
            tampilkanHasilAI(val);
        }

        function tampilkanHasilAI(topik) {
            const box = document.getElementById('hasil-ai');
            const isi = jawabanAI[topik] || `Rekomendasi untuk "${topik}": fokuskan distribusi pada Posko Pronojiwo dan Tempursari (Defisit) serta pastikan seluruh 5 posko terpantau di peta.`;
            box.classList.remove('hidden');
            box.innerHTML = `<span class="font-bold text-[#c2410c]">Saran AI:</span> ${isi}`;
        }

        renderMarkers(null);
    </script>
</body>
</html>
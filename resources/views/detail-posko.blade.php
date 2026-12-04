<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Detail Posko</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
                        panelMint: '#e4f0dc',
                        bgLight: '#f2f4f3',
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#f2f4f3] text-emeraldDark font-sans antialiased flex flex-col relative overflow-x-hidden">

    <!-- Lapisan Gradasi Penuh Mengikuti Lebar Layar & Menyatu ke #f2f4f3 -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[430px] bg-gradient-to-b from-[#07261d] via-[#124939] via-60% to-[#f2f4f3] -z-10"></div>

    <!-- HERO HEADER & KONTEN ATAS -->
    <div class="w-full pt-6 pb-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- 1. NAVBAR PILL -->
            <header class="bg-[#e8eeec]/95 backdrop-blur-md rounded-full px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-4 shadow-lg">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="leading-none">
                        <span class="block text-lg font-bold tracking-tight text-emeraldDark">RescuLuma</span>
                        <span class="block text-[10px] text-gray-500 mt-0.5">Kab. Lumajang • PBL PBO</span>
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

            <!-- 2. BREADCRUMB & HEADER POSKO -->
            <div class="mt-8">
                <p class="text-[10px] font-semibold tracking-widest uppercase text-limeAccent/90">
                    PETA & DISTRIBUSI / DETAIL POSKO
                </p>

                <div class="mt-2 flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    <div class="text-white">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 id="posko-judul" class="text-3xl sm:text-4xl font-bold tracking-tight">Posko Pronojiwo</h1>
                            <span id="posko-badge" class="bg-gradient-to-r from-[#e37b6b] to-[#f4e2b8] text-emeraldDark text-[11px] font-bold px-3.5 py-1 rounded-full">
                                Kritis / Defisit
                            </span>
                        </div>
                        <p id="posko-subjudul" class="text-sm font-medium text-gray-200 mt-2">
                            Erupsi Semeru & Longsor Piket Nol
                        </p>
                        <p id="posko-lokasi" class="text-xs text-gray-300 mt-1">
                            Kec. Pronojiwo • Satgas BPBD Sektor Barat
                        </p>
                    </div>

                    <!-- Kotak Total Pengungsi -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-6 py-4 text-white min-w-[210px] self-start">
                        <p class="text-[11px] text-gray-300">Total Pengungsi</p>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span id="total-pengungsi" class="text-3xl font-bold tracking-tight">180</span>
                            <span class="text-xs text-gray-300">jiwa</span>
                        </div>
                    </div>
                </div>

                <!-- Tab Pemilih 5 Posko -->
                <div id="tab-posko" class="mt-7 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-1.5 grid grid-cols-2 sm:grid-cols-5 gap-1.5">
                    <a href="{{ route('posko.detail', 'pronojowo') }}" data-slug="pronojowo" class="posko-tab text-center text-xs font-semibold py-2.5 px-3 rounded-xl transition">
                        Posko Pronojiwo
                    </a>
                    <a href="{{ route('posko.detail', 'candipuro') }}" data-slug="candipuro" class="posko-tab text-center text-xs font-semibold py-2.5 px-3 rounded-xl transition">
                        Posko Candipuro
                    </a>
                    <a href="{{ route('posko.detail', 'tempursari') }}" data-slug="tempursari" class="posko-tab text-center text-xs font-semibold py-2.5 px-3 rounded-xl transition">
                        Posko Tempursari
                    </a>
                    <a href="{{ route('posko.detail', 'sumberwuluh') }}" data-slug="sumberwuluh" class="posko-tab text-center text-xs font-semibold py-2.5 px-3 rounded-xl transition">
                        Posko Sumberwuluh
                    </a>
                    <a href="{{ route('posko.detail', 'pasrujambe') }}" data-slug="pasrujambe" class="posko-tab text-center text-xs font-semibold py-2.5 px-3 rounded-xl transition">
                        Posko Pasrujambe
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">

        <!-- 3. KOMPOSISI KELOMPOK RENTAN -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-emeraldCard text-white rounded-2xl p-5 flex flex-col justify-between min-h-[120px] shadow-sm">
                <span class="text-[10px] font-semibold tracking-wider uppercase text-gray-300">DATA PENGUNGSI</span>
                <div class="mt-2">
                    <h2 class="text-base font-bold leading-snug">Komposisi Kelompok Rentan</h2>
                    <p id="rentan-label" class="text-[11px] text-gray-300 mt-1">Posko Pronojiwo</p>
                </div>
            </div>

            <div class="bg-white border border-gray-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[120px] shadow-sm">
                <span class="text-xs font-semibold text-emeraldDark">Lansia</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span id="val-lansia" class="text-2xl font-bold text-emeraldDark">34</span>
                    <span id="satuan-lansia" class="text-[11px] text-gray-400">jiwa</span>
                </div>
                <p id="ket-lansia" class="text-[10px] text-gray-400 mt-1 hidden">Data belum tersedia</p>
            </div>

            <div class="bg-white border border-gray-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[120px] shadow-sm">
                <span class="text-xs font-semibold text-emeraldDark">Bumil</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span id="val-bumil" class="text-2xl font-bold text-emeraldDark">9</span>
                    <span id="satuan-bumil" class="text-[11px] text-gray-400">jiwa</span>
                </div>
                <p id="ket-bumil" class="text-[10px] text-gray-400 mt-1 hidden">Data belum tersedia</p>
            </div>

            <div class="bg-white border border-gray-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[120px] shadow-sm">
                <span class="text-xs font-semibold text-emeraldDark">Balita</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span id="val-balita" class="text-2xl font-bold text-emeraldDark">19</span>
                    <span id="satuan-balita" class="text-[11px] text-gray-400">jiwa</span>
                </div>
                <p id="ket-balita" class="text-[10px] text-gray-400 mt-1 hidden">Data belum tersedia</p>
            </div>
        </section>

        <!-- 4. STOK LOGISTIK POSKO & REDISTRIBUSI ANTAR-POSKO -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kolom Kiri (6 Kolom): Stok Logistik Posko -->
            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm">
                <h2 class="text-lg font-bold text-emeraldDark">Stok Logistik Posko</h2>
                <p id="stok-target" class="text-xs font-medium text-[#1b6b53] mt-0.5">Target ≥ 120 unit per komoditas</p>

                <div id="daftar-stok" class="mt-5 space-y-3"></div>

                <p id="catatan-stok" class="text-[11px] text-gray-500 mt-4">
                    Seluruh komoditas masih di bawah target minimum.
                </p>
            </div>

            <!-- Kolom Kanan (6 Kolom): Redistribusi Logistik Antar-Posko -->
            <div class="lg:col-span-6 bg-panelMint rounded-3xl p-6 sm:p-7 border border-[#cde0c2] shadow-sm">
                <h2 class="text-lg font-bold text-emeraldDark">Redistribusi Logistik Antar-Posko</h2>

                <form onsubmit="kirimRedistribusi(event)" class="mt-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Posko Asal (SURPLUS)</label>
                            <select id="asal-posko" class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark focus:outline-none focus:border-emeraldDark">
                                <option value="Posko Candipuro">Posko Candipuro</option>
                                <option value="Posko Sumberwuluh">Posko Sumberwuluh</option>
                                <option value="Posko Pasrujambe">Posko Pasrujambe</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Posko Tujuan (DEFISIT)</label>
                            <select id="tujuan-posko" class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark focus:outline-none focus:border-emeraldDark">
                                <option value="Posko Pronojiwo">Posko Pronojiwo</option>
                                <option value="Posko Tempursari">Posko Tempursari</option>
                                <option value="Pilih posko defisit">Pilih posko defisit</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Jenis Komoditas</label>
                            <select id="jenis-komoditas" class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark focus:outline-none focus:border-emeraldDark">
                                <option value="">Pilih komoditas</option>
                                <option value="Air Bersih">Air Bersih</option>
                                <option value="Beras & Sembako">Beras & Sembako</option>
                                <option value="Obat-obatan & P3K">Obat-obatan & P3K</option>
                                <option value="Susu Bayi / MPASI">Susu Bayi / MPASI</option>
                                <option value="Selimut & Sandang">Selimut & Sandang</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Jumlah Kirim</label>
                            <input id="jumlah-kirim" type="number" min="1" placeholder="Masukkan jumlah" class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#0b4a39] hover:bg-emeraldDark text-white font-semibold text-xs py-3 px-5 rounded-xl flex items-center justify-between transition shadow-sm">
                        <span></span>
                        <span>Kirim Redistribusi Logistik</span>
                        <span>→</span>
                    </button>
                </form>

                <!-- Riwayat Pergerakan Stok Terakhir -->
                <div class="mt-6">
                    <h3 class="text-xs font-bold text-emeraldDark mb-3">Riwayat Pergerakan Stok Terakhir</h3>
                    <div id="riwayat-stok" class="space-y-2">
                        <div class="bg-white/80 rounded-xl px-4 py-2.5 text-xs text-emeraldDark flex items-center gap-3">
                            <span class="text-[11px] font-bold text-gray-400">01</span>
                            <span>Posko Candipuro → Posko Pronojiwo: 40 Air Bersih (10:11)</span>
                        </div>
                        <div class="bg-white/80 rounded-xl px-4 py-2.5 text-xs text-emeraldDark flex items-center gap-3">
                            <span class="text-[11px] font-bold text-gray-400">02</span>
                            <span>Posko Candipuro → Posko Sumberwuluh: 45 unit Air Bersih (09:15)</span>
                        </div>
                        <div class="bg-white/80 rounded-xl px-4 py-2.5 text-xs text-emeraldDark flex items-center gap-3">
                            <span class="text-[11px] font-bold text-gray-400">03</span>
                            <span>Drop Logistik BPBD → Posko Candipuro: 80 paket Beras (08:40)</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- 5. RINGKASAN KONDISI POSKO -->
        <section>
            <h2 class="text-sm font-bold text-emeraldDark mb-3">Ringkasan kondisi posko</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <a href="{{ route('posko.detail', 'pronojowo') }}" data-ringkasan="pronojowo" class="ringkasan-card rounded-2xl p-4 transition border shadow-sm">
                    <span class="text-[10px] font-bold uppercase">Kritis / Defisit</span>
                    <div class="font-bold text-sm mt-1">Posko Pronojiwo</div>
                    <div class="text-xs mt-1 opacity-80">180 pengungsi</div>
                    <div class="text-[10px] mt-3 opacity-75">Stok di bawah target minimum</div>
                </a>

                <a href="{{ route('posko.detail', 'candipuro') }}" data-ringkasan="candipuro" class="ringkasan-card rounded-2xl p-4 transition border shadow-sm">
                    <span class="text-[10px] font-bold uppercase">SURPLUS</span>
                    <div class="font-bold text-sm mt-1">Posko Candipuro</div>
                    <div class="text-xs mt-1 opacity-80">296 pengungsi</div>
                    <div class="text-[10px] mt-3 opacity-75">siap redistribusi</div>
                </a>

                <a href="{{ route('posko.detail', 'tempursari') }}" data-ringkasan="tempursari" class="ringkasan-card rounded-2xl p-4 transition border shadow-sm">
                    <span class="text-[10px] font-bold uppercase">DEFISIT</span>
                    <div class="font-bold text-sm mt-1">Posko Tempursari</div>
                    <div class="text-xs mt-1 opacity-80">146 pengungsi</div>
                    <div class="text-[10px] mt-3 opacity-75">butuh Air Bersih & Tenda</div>
                </a>

                <a href="{{ route('posko.detail', 'sumberwuluh') }}" data-ringkasan="sumberwuluh" class="ringkasan-card rounded-2xl p-4 transition border shadow-sm">
                    <span class="text-[10px] font-bold uppercase">AMAN</span>
                    <div class="font-bold text-sm mt-1">Posko Sumberwuluh</div>
                    <div class="text-xs mt-1 opacity-80">231 pengungsi</div>
                    <div class="text-[10px] mt-3 opacity-75">stok aman</div>
                </a>

                <a href="{{ route('posko.detail', 'pasrujambe') }}" data-ringkasan="pasrujambe" class="ringkasan-card rounded-2xl p-4 transition border shadow-sm">
                    <span class="text-[10px] font-bold uppercase">AMAN</span>
                    <div class="font-bold text-sm mt-1">Posko Pasrujambe</div>
                    <div class="text-xs mt-1 opacity-80">123 pengungsi</div>
                    <div class="text-[10px] mt-3 opacity-75">jalur & stok aman</div>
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

    <script>
        const currentSlug = @json($slug ?? 'pronojowo');
        let isBlankSpot = false;

        const detailData = {
            pronojowo: {
                nama: 'Posko Pronojiwo',
                badge: 'Kritis / Defisit',
                badgeClass: 'bg-gradient-to-r from-[#e37b6b] to-[#f4e2b8] text-emeraldDark',
                subjudul: 'Erupsi Semeru & Longsor Piket Nol',
                lokasi: 'Kec. Pronojiwo • Satgas BPBD Sektor Barat',
                totalPengungsi: '180',
                rentanLabel: 'Posko Pronojiwo',
                lansia: '34',
                bumil: '9',
                balita: '19',
                adaRentan: true,
                tujuanDefault: 'Posko Pronojiwo',
                catatanStok: 'Seluruh komoditas masih di bawah target minimum.',
                stok: [
                    { nama: 'Air Bersih', nilai: '52 unit', persen: 43 },
                    { nama: 'Beras & Sembako', nilai: '74 unit', persen: 62 },
                    { nama: 'Obat-obatan & P3K', nilai: '45 unit', persen: 38 },
                    { nama: 'Susu Bayi / MPASI', nilai: '38 unit', persen: 32 },
                    { nama: 'Selimut & Sandang', nilai: '68 unit', persen: 57 }
                ]
            },
            candipuro: {
                nama: 'Posko Candipuro',
                badge: 'SURPLUS',
                badgeClass: 'bg-gradient-to-r from-[#e9f25c] to-[#d9f0a3] text-emeraldDark',
                subjudul: 'siap redistribusi',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '296',
                rentanLabel: 'Rincian kelompok belum tersedia',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
                tujuanDefault: 'Posko Pronojiwo',
                catatanStok: 'Rincian stok Candipuro belum tersedia.',
                stok: [
                    { nama: 'Air Bersih', nilai: '—', persen: 0 },
                    { nama: 'Beras & Sembako', nilai: '—', persen: 0 },
                    { nama: 'Obat-obatan & P3K', nilai: '—', persen: 0 },
                    { nama: 'Susu Bayi / MPASI', nilai: '—', persen: 0 },
                    { nama: 'Selimut & Sandang', nilai: '—', persen: 0 }
                ]
            },
            tempursari: {
                nama: 'Posko Tempursari',
                badge: 'DEFISIT',
                badgeClass: 'bg-gradient-to-r from-[#e37b6b] to-[#f4e2b8] text-emeraldDark',
                subjudul: 'butuh Air Bersih & Tenda',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '146',
                rentanLabel: 'Rincian kelompok belum tersedia',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
                tujuanDefault: 'Posko Tempursari',
                catatanStok: 'Rincian stok Tempursari belum tersedia.',
                stok: [
                    { nama: 'Air Bersih', nilai: '—', persen: 0 },
                    { nama: 'Beras & Sembako', nilai: '—', persen: 0 },
                    { nama: 'Obat-obatan & P3K', nilai: '—', persen: 0 },
                    { nama: 'Susu Bayi / MPASI', nilai: '—', persen: 0 },
                    { nama: 'Selimut & Sandang', nilai: '—', persen: 0 }
                ]
            },
            sumberwuluh: {
                nama: 'Posko Sumberwuluh',
                badge: 'AMAN',
                badgeClass: 'bg-gradient-to-r from-[#86e39b] to-[#dff5d6] text-emeraldDark',
                subjudul: 'stok aman',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '231',
                rentanLabel: 'Rincian kelompok belum tersedia',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
                tujuanDefault: 'Pilih posko defisit',
                catatanStok: 'Rincian stok Sumberwuluh belum tersedia.',
                stok: [
                    { nama: 'Air Bersih', nilai: '—', persen: 0 },
                    { nama: 'Beras & Sembako', nilai: '—', persen: 0 },
                    { nama: 'Obat-obatan & P3K', nilai: '—', persen: 0 },
                    { nama: 'Susu Bayi / MPASI', nilai: '—', persen: 0 },
                    { nama: 'Selimut & Sandang', nilai: '—', persen: 0 }
                ]
            },
            pasrujambe: {
                nama: 'Posko Pasrujambe',
                badge: 'AMAN',
                badgeClass: 'bg-gradient-to-r from-[#86e39b] to-[#dff5d6] text-emeraldDark',
                subjudul: 'jalur & stok aman',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '123',
                rentanLabel: 'Rincian kelompok belum tersedia',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
                tujuanDefault: 'Pilih posko defisit',
                catatanStok: 'Rincian stok Pasrujambe belum tersedia.',
                stok: [
                    { nama: 'Air Bersih', nilai: '—', persen: 0 },
                    { nama: 'Beras & Sembako', nilai: '—', persen: 0 },
                    { nama: 'Obat-obatan & P3K', nilai: '—', persen: 0 },
                    { nama: 'Susu Bayi / MPASI', nilai: '—', persen: 0 },
                    { nama: 'Selimut & Sandang', nilai: '—', persen: 0 }
                ]
            }
        };

        function initDetailPage() {
            const data = detailData[currentSlug] || detailData.pronojowo;
            document.title = `RescuLuma — Detail ${data.nama}`;

            document.getElementById('posko-judul').textContent = data.nama;
            const badge = document.getElementById('posko-badge');
            badge.textContent = data.badge;
            badge.className = `${data.badgeClass} text-[11px] font-bold px-3.5 py-1 rounded-full`;

            document.getElementById('posko-subjudul').textContent = data.subjudul;
            document.getElementById('posko-lokasi').textContent = data.lokasi;
            document.getElementById('total-pengungsi').textContent = data.totalPengungsi;

            document.getElementById('rentan-label').textContent = data.rentanLabel;
            document.getElementById('val-lansia').textContent = data.lansia;
            document.getElementById('val-bumil').textContent = data.bumil;
            document.getElementById('val-balita').textContent = data.balita;

            ['lansia', 'bumil', 'balita'].forEach(item => {
                document.getElementById(`satuan-${item}`).classList.toggle('hidden', !data.adaRentan);
                document.getElementById(`ket-${item}`).classList.toggle('hidden', data.adaRentan);
            });

            document.getElementById('tujuan-posko').value = data.tujuanDefault;
            document.getElementById('catatan-stok').textContent = data.catatanStok;

            const stokContainer = document.getElementById('daftar-stok');
            stokContainer.innerHTML = data.stok.map(item => `
                <div class="bg-[#f7f9f8] border border-gray-200/70 rounded-2xl p-3.5">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-bold text-emeraldDark">${item.nama}: ${item.nilai}</span>
                        <span class="text-[11px] font-semibold text-[#1b6b53]">${item.persen > 0 ? item.persen + '%' : '—'}</span>
                    </div>
                    <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-[#0b4a39] to-[#c9e64c] rounded-full" style="width: ${item.persen}%"></div>
                    </div>
                </div>
            `).join('');

            document.querySelectorAll('.posko-tab').forEach(tab => {
                if (tab.getAttribute('data-slug') === currentSlug) {
                    tab.className = 'posko-tab text-center text-xs font-bold py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#e2f13c] to-[#d9f0a3] text-emeraldDark shadow transition';
                } else {
                    tab.className = 'posko-tab text-center text-xs font-medium py-2.5 px-3 rounded-xl text-white/90 hover:bg-white/10 transition';
                }
            });

            document.querySelectorAll('.ringkasan-card').forEach(card => {
                if (card.getAttribute('data-ringkasan') === currentSlug) {
                    card.className = 'ringkasan-card rounded-2xl p-4 transition border bg-emeraldCard text-white border-emeraldCard shadow-md';
                } else {
                    card.className = 'ringkasan-card rounded-2xl p-4 transition border bg-white text-emeraldDark border-gray-200/80 hover:bg-gray-50 shadow-sm';
                }
            });
        }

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

        function kirimRedistribusi(e) {
            e.preventDefault();
            const asal = document.getElementById('asal-posko').value;
            const tujuan = document.getElementById('tujuan-posko').value;
            const komoditas = document.getElementById('jenis-komoditas').value || 'Logistik';
            const jumlah = document.getElementById('jumlah-kirim').value;

            if (!jumlah) return;

            const jam = new Date().toTimeString().slice(0, 5);
            const riwayat = document.getElementById('riwayat-stok');
            const itemBaru = document.createElement('div');
            itemBaru.className = 'bg-white/90 rounded-xl px-4 py-2.5 text-xs text-emeraldDark flex items-center gap-3 border border-[#cde0c2]';
            itemBaru.innerHTML = `
                <span class="text-[11px] font-bold text-[#0b4a39]">BARU</span>
                <span>${asal} → ${tujuan}: ${jumlah} ${komoditas} (${jam})</span>
            `;
            riwayat.prepend(itemBaru);
            document.getElementById('jumlah-kirim').value = '';
        }

        initDetailPage();
    </script>
</body>
</html>
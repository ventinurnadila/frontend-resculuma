<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Detail Posko</title>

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
</head>
<body class="min-h-screen bg-[#faf8f5] text-inkDark font-sans antialiased flex flex-col relative overflow-x-hidden">

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[360px] bg-gradient-to-b from-[#9a3906] via-[#d9580c] via-60% to-[#faf8f5] -z-10"></div>

    <div class="w-full pt-6 pb-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <header class="bg-white rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-4 shadow-md border border-orange-100">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-base sm:text-lg font-bold tracking-tight text-inkDark">
                        RescuLuma
                    </a>

                    <nav class="flex items-center gap-1 sm:gap-2">
                        <a href="{{ route('peta.distribusi') }}" class="bg-[#fbd09c] text-inkDark text-xs font-semibold px-4 py-1.5 rounded-full transition">
                            Peta & Distribusi
                        </a>
                        <a href="{{ route('input.lapangan') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Lapor Darurat
                        </a>
                    </nav>
                </div>

                <a href="{{ route('login.petugas') }}" class="bg-charcoalBtn hover:bg-black text-white text-xs font-semibold px-4 sm:px-5 py-2 rounded-full transition shrink-0">
                    Masuk Petugas
                </a>
            </header>

            <div class="mt-8">
                <p class="text-[10px] font-semibold tracking-widest uppercase text-orange-100/90">
                    PETA & DISTRIBUSI / DETAIL POSKO
                </p>

                <div class="mt-2 flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    <div class="text-white">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 id="posko-judul" class="text-3xl sm:text-4xl font-bold tracking-tight">Posko Pronojiwo</h1>
                            <span id="posko-badge" class="bg-[#dc2626] text-white text-[10px] font-bold px-3 py-1 rounded-full">
                                Kritis / Defisit
                            </span>
                        </div>
                        <p id="posko-subjudul" class="text-sm font-medium text-white mt-2">
                            Erupsi Semeru & Longsor Piket Nol
                        </p>
                        <p id="posko-lokasi" class="text-xs text-orange-100/85 mt-1">
                            Kec. Pronojiwo • Satgas BPBD Sektor Barat
                        </p>
                    </div>

                    <div class="bg-white/15 backdrop-blur-md border border-white/25 rounded-2xl px-6 py-4 text-white min-w-[205px] self-start">
                        <p class="text-[11px] text-orange-100/90">Total Pengungsi</p>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span id="total-pengungsi" class="text-3xl font-bold tracking-tight">180</span>
                            <span class="text-xs text-orange-100/90">jiwa</span>
                        </div>
                    </div>
                </div>

                <div id="tab-posko" class="mt-6 bg-white/15 backdrop-blur-md border border-white/20 rounded-2xl p-1.5 grid grid-cols-2 sm:grid-cols-5 gap-1.5">
                    <a href="{{ route('posko.detail', 'pronojowo') }}" data-slug="pronojowo" class="posko-tab text-center text-xs font-semibold py-2 px-3 rounded-xl transition">
                        Posko Pronojiwo
                    </a>
                    <a href="{{ route('posko.detail', 'candipuro') }}" data-slug="candipuro" class="posko-tab text-center text-xs font-semibold py-2 px-3 rounded-xl transition">
                        Posko Candipuro
                    </a>
                    <a href="{{ route('posko.detail', 'tempursari') }}" data-slug="tempursari" class="posko-tab text-center text-xs font-semibold py-2 px-3 rounded-xl transition">
                        Posko Tempursari
                    </a>
                    <a href="{{ route('posko.detail', 'sumberwuluh') }}" data-slug="sumberwuluh" class="posko-tab text-center text-xs font-semibold py-2 px-3 rounded-xl transition">
                        Posko Sumberwuluh
                    </a>
                    <a href="{{ route('posko.detail', 'pasrujambe') }}" data-slug="pasrujambe" class="posko-tab text-center text-xs font-semibold py-2 px-3 rounded-xl transition">
                        Posko Pasrujambe
                    </a>
                </div>
            </div>

        </div>
    </div>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-[#ea580c] to-[#c2410c] text-white rounded-2xl p-5 flex flex-col justify-between min-h-[112px] shadow-sm">
                <span class="text-[9px] font-bold tracking-wider uppercase text-orange-100/90">DATA PENGUNGSI</span>
                <div class="mt-2">
                    <h2 class="text-base font-bold leading-snug">Komposisi Kelompok Rentan</h2>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[112px] shadow-xs">
                <span class="text-[11px] font-semibold text-orangeBright">Lansia</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span id="val-lansia" class="text-2xl font-bold text-inkDark">34</span>
                    <span id="satuan-lansia" class="text-[10px] text-orangeBright/80">jiwa</span>
                </div>
                <p id="ket-lansia" class="text-[10px] text-stone-400 mt-1 hidden">Data belum tersedia</p>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[112px] shadow-xs">
                <span class="text-[11px] font-semibold text-orangeBright">Bumil</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span id="val-bumil" class="text-2xl font-bold text-inkDark">9</span>
                    <span id="satuan-bumil" class="text-[10px] text-orangeBright/80">jiwa</span>
                </div>
                <p id="ket-bumil" class="text-[10px] text-stone-400 mt-1 hidden">Data belum tersedia</p>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[112px] shadow-xs">
                <span class="text-[11px] font-semibold text-orangeBright">Balita</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span id="val-balita" class="text-2xl font-bold text-inkDark">19</span>
                    <span id="satuan-balita" class="text-[10px] text-orangeBright/80">jiwa</span>
                </div>
                <p id="ket-balita" class="text-[10px] text-stone-400 mt-1 hidden">Data belum tersedia</p>
            </div>
        </section>

        <section class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/80 shadow-xs">
            <h2 class="text-lg font-bold text-inkDark">Stok Logistik Posko</h2>
            <p class="text-[11px] font-medium text-orangeBright mt-0.5">Target ≥ 120 unit per komoditas</p>

            <div id="daftar-stok" class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-3.5"></div>

            <p id="catatan-stok" class="text-[11px] text-orangeBright/90 mt-4">
                Seluruh komoditas masih di bawah target minimum.
            </p>
        </section>

    </main>

    <script>
        const currentSlug = @json($slug ?? 'pronojowo');

        const detailData = {
            pronojowo: {
                nama: 'Posko Pronojiwo',
                badge: 'Kritis / Defisit',
                badgeClass: 'bg-[#dc2626] text-white',
                subjudul: 'Erupsi Semeru & Longsor Piket Nol',
                lokasi: 'Kec. Pronojiwo • Satgas BPBD Sektor Barat',
                totalPengungsi: '180',
                lansia: '34',
                bumil: '9',
                balita: '19',
                adaRentan: true,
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
                badgeClass: 'bg-[#eab308] text-white',
                subjudul: 'siap redistribusi',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '296',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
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
                badgeClass: 'bg-[#dc2626] text-white',
                subjudul: 'butuh Air Bersih & Tenda',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '146',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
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
                badgeClass: 'bg-[#16a34a] text-white',
                subjudul: 'stok aman',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '231',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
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
                badgeClass: 'bg-[#16a34a] text-white',
                subjudul: 'jalur & stok aman',
                lokasi: 'Rincian lokasi belum tersedia',
                totalPengungsi: '123',
                lansia: '—',
                bumil: '—',
                balita: '—',
                adaRentan: false,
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
            badge.className = `${data.badgeClass} text-[10px] font-bold px-3 py-1 rounded-full`;

            document.getElementById('posko-subjudul').textContent = data.subjudul;
            document.getElementById('posko-lokasi').textContent = data.lokasi;
            document.getElementById('total-pengungsi').textContent = data.totalPengungsi;

            document.getElementById('val-lansia').textContent = data.lansia;
            document.getElementById('val-bumil').textContent = data.bumil;
            document.getElementById('val-balita').textContent = data.balita;

            ['lansia', 'bumil', 'balita'].forEach(item => {
                document.getElementById(`satuan-${item}`).classList.toggle('hidden', !data.adaRentan);
                document.getElementById(`ket-${item}`).classList.toggle('hidden', data.adaRentan);
            });

            document.getElementById('catatan-stok').textContent = data.catatanStok;

            const stokContainer = document.getElementById('daftar-stok');
            stokContainer.innerHTML = data.stok.map(item => `
                <div class="bg-[#faf8f5] border border-stone-200/70 rounded-2xl p-3.5">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-bold text-inkDark">${item.nama}: ${item.nilai}</span>
                        <span class="text-[11px] font-semibold text-orangeBright">${item.persen > 0 ? item.persen + '%' : '—'}</span>
                    </div>
                    <div class="w-full h-1.5 bg-stone-200 rounded-full overflow-hidden">
                        <div class="h-full bg-[#ea580c] rounded-full" style="width: ${item.persen}%"></div>
                    </div>
                </div>
            `).join('');

            document.querySelectorAll('.posko-tab').forEach(tab => {
                if (tab.getAttribute('data-slug') === currentSlug) {
                    tab.className = 'posko-tab text-center text-xs font-bold py-2 px-3 rounded-xl bg-[#fbd09c] text-inkDark shadow-xs transition';
                } else {
                    tab.className = 'posko-tab text-center text-xs font-medium py-2 px-3 rounded-xl text-white/95 hover:bg-white/10 transition';
                }
            });
        }

        initDetailPage();
    </script>
</body>
</html>
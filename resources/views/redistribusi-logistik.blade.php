<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Redistribusi Logistik</title>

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

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[370px] bg-gradient-to-b from-[#9a3906] via-[#d9580c] via-60% to-[#faf8f5] -z-10"></div>

    <div class="w-full pt-6 pb-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <header class="bg-white rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3 shadow-md border border-orange-100">
                <div class="flex items-center gap-5 lg:gap-7 min-w-0">
                    <a href="{{ route('home') }}" class="leading-tight shrink-0">
                        <span class="block text-sm sm:text-base font-bold tracking-tight text-inkDark">RescuLuma</span>
                        <span class="block text-[9px] font-medium text-stone-400">Dashboard Petugas</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1">
                        <a href="{{ route('peta.distribusi') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Peta & Distribusi
                        </a>
                        <a href="{{ route('input.lapangan') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Input Lapangan
                        </a>
                        <a href="{{ route('redistribusi.logistik') }}" class="bg-[#fbd09c] text-inkDark text-xs font-semibold px-4 py-1.5 rounded-full transition">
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
                <a href="{{ route('peta.distribusi') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Peta & Distribusi
                </a>
                <a href="{{ route('input.lapangan') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Input Lapangan
                </a>
                <a href="{{ route('redistribusi.logistik') }}" class="bg-[#fbd09c] text-inkDark text-[11px] font-semibold px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Redistribusi Logistik
                </a>
                <a href="{{ route('transparansi.posko') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Donasi & Posko Swadaya
                </a>
            </div>

            <div class="mt-8">
                <p class="text-[10px] font-semibold tracking-widest uppercase text-orange-100/90">
                    REDISTRIBUSI LOGISTIK
                </p>

                <div class="mt-2 flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    <div class="text-white">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Posko Pronojiwo</h1>
                            <span class="bg-[#dc2626] text-white text-[10px] font-bold px-3 py-1 rounded-full">
                                Kritis / Defisit
                            </span>
                        </div>
                        <p class="text-xs text-orange-100/90 mt-2">
                            Kec. Pronojiwo • Satgas BPBD Sektor Barat
                        </p>
                    </div>

                    <div class="bg-white/15 backdrop-blur-md border border-white/25 rounded-2xl px-6 py-4 text-white min-w-[205px] self-start">
                        <p class="text-[11px] text-orange-100/90">Total Pengungsi</p>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="text-3xl font-bold tracking-tight">180</span>
                            <span class="text-xs text-orange-100/90">jiwa</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 bg-white/15 backdrop-blur-md border border-white/20 rounded-2xl p-1.5 grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                    <button type="button" onclick="aktifkanTab('catat')" id="tab-catat"
                        class="sub-tab text-center text-xs font-bold py-2 px-4 rounded-xl bg-[#fbd09c] text-inkDark shadow-2xs transition">
                        Catat Pengungsi & Stok
                    </button>
                    <button type="button" onclick="aktifkanTab('ajukan')" id="tab-ajukan"
                        class="sub-tab text-center text-xs font-medium py-2 px-4 rounded-xl text-white/95 hover:bg-white/10 transition">
                        Ajukan Redistribusi
                    </button>
                    <a href="{{ route('peta.distribusi') }}"
                        class="text-center text-xs font-medium py-2 px-4 rounded-xl text-white/95 hover:bg-white/10 transition">
                        Lihat Peta Posko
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
                    <span class="text-2xl font-bold text-inkDark">34</span>
                    <span class="text-[10px] text-orangeBright/80">jiwa</span>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[112px] shadow-xs">
                <span class="text-[11px] font-semibold text-orangeBright">Bumil</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-bold text-inkDark">9</span>
                    <span class="text-[10px] text-orangeBright/80">jiwa</span>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 flex flex-col justify-between min-h-[112px] shadow-xs">
                <span class="text-[11px] font-semibold text-orangeBright">Balita</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-bold text-inkDark">19</span>
                    <span class="text-[10px] text-orangeBright/80">jiwa</span>
                </div>
            </div>
        </section>

        <div id="notifikasi-redistribusi" class="hidden bg-white border-l-4 border-orangeBright rounded-2xl p-4 shadow-sm text-xs text-inkDark"></div>

        <section id="panel-ajukan-redistribusi" class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/80 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-inkDark">Ajukan Redistribusi</h2>
                    <p class="text-[11px] text-stone-500">Ajukan permintaan tambahan stok atau pengiriman antar-posko untuk diproses.</p>
                </div>
                <span class="bg-[#fde8cf] text-[#c2410c] text-[10px] font-semibold px-3 py-1 rounded-full">
                    Pengajuan Posko
                </span>
            </div>

            <form onsubmit="prosesPengajuanRedistribusi(event)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="ajukan-posko-asal" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                        Sumber / Posko Asal
                    </label>
                    <select id="ajukan-posko-asal"
                        class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                        <option value="Posko Candipuro" selected>Posko Candipuro (SURPLUS)</option>
                        <option value="Gudang Logistik BPBD">Gudang Logistik BPBD</option>
                        <option value="Posko Sumberwuluh">Posko Sumberwuluh (AMAN)</option>
                    </select>
                </div>

                <div>
                    <label for="ajukan-komoditas" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                        Jenis Komoditas
                    </label>
                    <select id="ajukan-komoditas" required
                        class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                        <option value="" selected disabled>Pilih komoditas</option>
                        <option value="Air Bersih">Air Bersih</option>
                        <option value="Beras & Sembako">Beras & Sembako</option>
                        <option value="Obat-obatan & P3K">Obat-obatan & P3K</option>
                        <option value="Susu Bayi / MPASI">Susu Bayi / MPASI</option>
                        <option value="Selimut & Sandang">Selimut & Sandang</option>
                    </select>
                </div>

                <div>
                    <label for="ajukan-jumlah" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                        Jumlah Diajukan
                    </label>
                    <input id="ajukan-jumlah" type="number" min="1" required placeholder="Masukkan jumlah"
                        class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                </div>

                <div>
                    <button type="submit" class="w-full bg-charcoalBtn hover:bg-black text-white font-semibold text-xs sm:text-sm py-2.5 px-5 rounded-xl transition shadow-xs">
                        Ajukan Redistribusi →
                    </button>
                </div>
            </form>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/80 shadow-xs">
                <h2 class="text-lg font-bold text-inkDark">Stok Logistik Posko</h2>
                <p class="text-[11px] font-medium text-orangeBright mt-0.5">Target ≥ 120 unit per komoditas</p>

                <div id="daftar-stok-pronojowo" class="mt-5 space-y-3"></div>

                <p id="status-target-stok" class="text-[11px] text-orangeBright/90 mt-4">
                    Seluruh komoditas masih di bawah target minimum.
                </p>
            </div>

            <div id="panel-redistribusi" class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/80 shadow-xs space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-inkDark">Redistribusi Logistik Antar-Posko</h2>

                    <form onsubmit="prosesRedistribusi(event)" class="mt-4 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="posko-asal" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                                    Posko Asal (SURPLUS)
                                </label>
                                <select id="posko-asal" name="posko_asal"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                                    <option value="Posko Candipuro" selected>Posko Candipuro</option>
                                    <option value="Posko Sumberwuluh">Posko Sumberwuluh</option>
                                    <option value="Posko Pasrujambe">Posko Pasrujambe</option>
                                    <option value="Gudang Logistik BPBD">Gudang Logistik BPBD</option>
                                </select>
                            </div>

                            <div>
                                <label for="posko-tujuan" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                                    Posko Tujuan (DEFISIT)
                                </label>
                                <select id="posko-tujuan" name="posko_tujuan"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                                    <option value="Posko Pronojiwo" selected>Posko Pronojiwo</option>
                                    <option value="Posko Tempursari">Posko Tempursari</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="jenis-komoditas" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                                    Jenis Komoditas
                                </label>
                                <select id="jenis-komoditas" name="komoditas" required
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                                    <option value="" selected disabled>Pilih komoditas</option>
                                    <option value="Air Bersih">Air Bersih</option>
                                    <option value="Beras & Sembako">Beras & Sembako</option>
                                    <option value="Obat-obatan & P3K">Obat-obatan & P3K</option>
                                    <option value="Susu Bayi / MPASI">Susu Bayi / MPASI</option>
                                    <option value="Selimut & Sandang">Selimut & Sandang</option>
                                </select>
                            </div>

                            <div>
                                <label for="jumlah-kirim" class="block text-[11px] font-semibold text-orangeBright mb-1.5">
                                    Jumlah Kirim
                                </label>
                                <input id="jumlah-kirim" name="jumlah" type="number" min="1" required
                                    placeholder="Masukkan jumlah"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-charcoalBtn hover:bg-black text-white font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl flex items-center justify-between transition shadow-xs">
                            <span></span>
                            <span>Kirim Redistribusi Logistik</span>
                            <span>→</span>
                        </button>
                    </form>
                </div>

                <div class="pt-2 border-t border-stone-100">
                    <h3 class="text-xs sm:text-sm font-bold text-inkDark mb-3">Riwayat Pergerakan Stok Terakhir</h3>

                    <div id="riwayat-stok" class="space-y-2.5 text-xs">
                        <div class="bg-[#faf8f5] border border-stone-200/70 rounded-xl px-4 py-3 flex items-center gap-3">
                            <span class="text-[11px] font-bold text-orangeBright shrink-0">01</span>
                            <span class="text-inkDark">Posko Candipuro → Posko Pronojiwo: 40 Air Bersih (10:15)</span>
                        </div>
                        <div class="bg-[#faf8f5] border border-stone-200/70 rounded-xl px-4 py-3 flex items-center gap-3">
                            <span class="text-[11px] font-bold text-orangeBright shrink-0">02</span>
                            <span class="text-inkDark">Posko Candipuro → Posko Sumberwuluh: 48 unit Air Bersih (09:15)</span>
                        </div>
                        <div class="bg-[#faf8f5] border border-stone-200/70 rounded-xl px-4 py-3 flex items-center gap-3">
                            <span class="text-[11px] font-bold text-orangeBright shrink-0">03</span>
                            <span class="text-inkDark">Drop Logistik BPBD → Posko Candipuro: 80 paket Beras (08:40)</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </main>

    <script>
        const targetKomoditas = 120;

        let stokPronojowo = [
            { nama: 'Air Bersih', unit: 52 },
            { nama: 'Beras & Sembako', unit: 74 },
            { nama: 'Obat-obatan & P3K', unit: 45 },
            { nama: 'Susu Bayi / MPASI', unit: 38 },
            { nama: 'Selimut & Sandang', unit: 68 }
        ];

        let daftarRiwayat = [
            'Posko Candipuro → Posko Pronojiwo: 40 Air Bersih (10:15)',
            'Posko Candipuro → Posko Sumberwuluh: 48 unit Air Bersih (09:15)',
            'Drop Logistik BPBD → Posko Candipuro: 80 paket Beras (08:40)'
        ];

        function renderStokPronojowo() {
            const container = document.getElementById('daftar-stok-pronojowo');
            let semuaDiBawahTarget = true;

            container.innerHTML = stokPronojowo.map(item => {
                const persen = Math.min(100, Math.round((item.unit / targetKomoditas) * 100));
                if (item.unit >= targetKomoditas) {
                    semuaDiBawahTarget = false;
                }
                return `
                    <div class="bg-[#faf8f5] border border-stone-200/70 rounded-2xl p-3.5">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="font-bold text-inkDark">${item.nama}: ${item.unit} unit</span>
                            <span class="text-[11px] font-semibold text-orangeBright">${persen}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-stone-200 rounded-full overflow-hidden">
                            <div class="h-full bg-[#ea580c] rounded-full transition-all duration-300" style="width: ${persen}%"></div>
                        </div>
                    </div>
                `;
            }).join('');

            document.getElementById('status-target-stok').textContent = semuaDiBawahTarget
                ? 'Seluruh komoditas masih di bawah target minimum.'
                : 'Beberapa komoditas telah mencapai target minimum.';
        }

        function renderRiwayat() {
            const container = document.getElementById('riwayat-stok');
            container.innerHTML = daftarRiwayat.slice(0, 5).map((teks, idx) => {
                const nomor = String(idx + 1).padStart(2, '0');
                return `
                    <div class="bg-[#faf8f5] border border-stone-200/70 rounded-xl px-4 py-3 flex items-center gap-3">
                        <span class="text-[11px] font-bold text-orangeBright shrink-0">${nomor}</span>
                        <span class="text-inkDark">${teks}</span>
                    </div>
                `;
            }).join('');
        }

        function aktifkanTab(tabKey) {
            const tabCatat = document.getElementById('tab-catat');
            const tabAjukan = document.getElementById('tab-ajukan');

            if (tabKey === 'ajukan') {
                tabAjukan.className = 'sub-tab text-center text-xs font-bold py-2 px-4 rounded-xl bg-[#fbd09c] text-inkDark shadow-2xs transition';
                tabCatat.className = 'sub-tab text-center text-xs font-medium py-2 px-4 rounded-xl text-white/95 hover:bg-white/10 transition';
                document.getElementById('panel-ajukan-redistribusi').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                tabCatat.className = 'sub-tab text-center text-xs font-bold py-2 px-4 rounded-xl bg-[#fbd09c] text-inkDark shadow-2xs transition';
                tabAjukan.className = 'sub-tab text-center text-xs font-medium py-2 px-4 rounded-xl text-white/95 hover:bg-white/10 transition';
            }
        }

        function prosesPengajuanRedistribusi(e) {
            e.preventDefault();
            const asal = document.getElementById('ajukan-posko-asal').value;
            const komoditas = document.getElementById('ajukan-komoditas').value;
            const jumlah = parseInt(document.getElementById('ajukan-jumlah').value, 10);

            if (!komoditas || isNaN(jumlah) || jumlah <= 0) return;

            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');

            daftarRiwayat.unshift(`[PENGAJUAN] ${asal} → Posko Pronojiwo: ${jumlah} unit ${komoditas} (${jam}:${menit})`);
            renderRiwayat();

            const notif = document.getElementById('notifikasi-redistribusi');
            notif.classList.remove('hidden');
            notif.innerHTML = `<strong>Pengajuan Redistribusi Terkirim:</strong> Permintaan <b>${jumlah} unit ${komoditas}</b> dari <b>${asal}</b> ke <b>Posko Pronojiwo</b> telah dicatat.`;

            document.getElementById('ajukan-jumlah').value = '';
        }

        function prosesRedistribusi(e) {
            e.preventDefault();
            const asal = document.getElementById('posko-asal').value;
            const tujuan = document.getElementById('posko-tujuan').value;
            const komoditas = document.getElementById('jenis-komoditas').value;
            const jumlah = parseInt(document.getElementById('jumlah-kirim').value, 10);

            if (!komoditas || isNaN(jumlah) || jumlah <= 0) return;

            if (tujuan === 'Posko Pronojiwo') {
                const targetItem = stokPronojowo.find(i => i.nama === komoditas);
                if (targetItem) {
                    targetItem.unit += jumlah;
                }
                renderStokPronojowo();
            }

            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');

            daftarRiwayat.unshift(`${asal} → ${tujuan}: ${jumlah} unit ${komoditas} (${jam}:${menit})`);
            renderRiwayat();

            const notif = document.getElementById('notifikasi-redistribusi');
            notif.classList.remove('hidden');
            notif.innerHTML = `<strong>Redistribusi Tercatat:</strong> ${jumlah} unit <b>${komoditas}</b> dikirim dari <b>${asal}</b> ke <b>${tujuan}</b>.`;

            document.getElementById('jumlah-kirim').value = '';
        }

        renderStokPronojowo();
        renderRiwayat();
    </script>
</body>
</html>
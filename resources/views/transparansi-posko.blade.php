<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Donasi & Posko Swadaya</title>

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

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[350px] bg-gradient-to-b from-[#9a3906] via-[#d9580c] via-60% to-[#faf8f5] -z-10"></div>

    <div class="w-full pt-6 pb-8 px-4 sm:px-6 lg:px-8">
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
                        <a href="{{ route('redistribusi.logistik') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            Redistribusi Logistik
                        </a>
                        <a href="{{ route('transparansi.posko') }}" class="bg-[#fbd09c] text-inkDark text-xs font-semibold px-4 py-1.5 rounded-full transition">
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
                <a href="{{ route('redistribusi.logistik') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Redistribusi Logistik
                </a>
                <a href="{{ route('transparansi.posko') }}" class="bg-[#fbd09c] text-inkDark text-[11px] font-semibold px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Donasi & Posko Swadaya
                </a>
            </div>

            <div class="mt-8 max-w-4xl text-white">
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.15] tracking-tight">
                    Donasi & Posko Swadaya
                </h1>
            </div>

        </div>
    </div>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">

        <div id="notifikasi-transparansi" class="hidden bg-white border-l-4 border-orangeBright rounded-2xl p-4 shadow-sm text-xs text-inkDark"></div>

        <section class="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-stone-200/80 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-inkDark">Buku Besar Donasi & Alokasi Terbuka</h2>

                <div class="inline-flex items-center gap-1 bg-[#faf8f5] border border-stone-200/80 rounded-full p-1">
                    <button type="button" onclick="filterDonasi('semua', this)" data-filter="semua"
                        class="donasi-filter-btn bg-[#fbd09c] text-inkDark text-[11px] font-semibold px-3.5 py-1 rounded-full transition">
                        Semua
                    </button>
                    <button type="button" onclick="filterDonasi('tersalurkan', this)" data-filter="tersalurkan"
                        class="donasi-filter-btn text-stone-500 hover:text-inkDark text-[11px] font-medium px-3.5 py-1 rounded-full transition">
                        Tersalurkan
                    </button>
                    <button type="button" onclick="filterDonasi('dalam_proses', this)" data-filter="dalam_proses"
                        class="donasi-filter-btn text-stone-500 hover:text-inkDark text-[11px] font-medium px-3.5 py-1 rounded-full transition">
                        Dalam Proses
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <div class="min-w-[680px]">
                    <div class="grid grid-cols-12 gap-4 bg-[#faf8f5] border border-stone-200/70 rounded-xl px-4 py-2.5 text-[10px] font-semibold text-stone-500">
                        <div class="col-span-5">Sumber / Donatur</div>
                        <div class="col-span-3">Alokasi Posko</div>
                        <div class="col-span-2">Nilai / Bentuk</div>
                        <div class="col-span-2">Status</div>
                    </div>

                    <div id="daftar-donasi" class="divide-y divide-stone-100 mt-1"></div>
                </div>
            </div>

            <form onsubmit="catatDonasiBaru(event)" class="pt-3 border-t border-stone-100 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-4">
                    <label for="nama-donatur" class="block text-[10px] font-semibold text-inkDark mb-1">
                        Nama Donatur / Lembaga
                    </label>
                    <input id="nama-donatur" type="text" required
                        placeholder="Contoh: Grup Paguyuban..."
                        class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                </div>

                <div class="md:col-span-3">
                    <label for="posko-tujuan-donasi" class="block text-[10px] font-semibold text-inkDark mb-1">
                        Posko Tujuan
                    </label>
                    <select id="posko-tujuan-donasi"
                        class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                        <option value="Posko Candipuro" selected>Posko Candipuro</option>
                        <option value="Posko Pronojiwo">Posko Pronojiwo</option>
                        <option value="Posko Tempursari">Posko Tempursari</option>
                        <option value="Posko Sumberwuluh">Posko Sumberwuluh</option>
                        <option value="Posko Pasrujambe">Posko Pasrujambe</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="nominal-donasi" class="block text-[10px] font-semibold text-inkDark mb-1">
                        Nominal (Rp)
                    </label>
                    <input id="nominal-donasi" type="number" min="1000" step="500" required
                        placeholder="15000000"
                        class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-3.5 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-charcoalBtn hover:bg-black text-white font-semibold text-xs py-2.5 px-4 rounded-xl transition shadow-xs">
                        Catat
                    </button>
                </div>
            </form>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-stone-200/80 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-inkDark">Posko Swadaya & Laporan Warga</h2>
                    <p class="text-[11px] text-stone-500 mt-1">
                        Posko mandiri yang diajukan warga/relawan dan divalidasi BPBD agar terintegrasi dalam peta distribusi.
                    </p>

                    <div id="daftar-posko-swadaya" class="mt-5 space-y-3.5"></div>
                </div>
            </div>

            <div class="lg:col-span-6 bg-gradient-to-br from-[#ea580c] via-[#e04f07] to-[#c2410c] text-white rounded-3xl p-6 sm:p-7 shadow-md flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight">Ajukan Posko Swadaya / Laporan Warga</h2>

                    <form id="form-ajukan-swadaya" onsubmit="ajukanPoskoSwadaya(event)" class="mt-5 space-y-4">
                        <div>
                            <label for="nama-posko-swadaya" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                Nama Posko Swadaya
                            </label>
                            <input id="nama-posko-swadaya" type="text" required
                                class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label for="kecamatan-swadaya" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                    Kecamatan
                                </label>
                                <input id="kecamatan-swadaya" type="text" required
                                    class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                            </div>

                            <div>
                                <label for="jumlah-pengungsi-swadaya" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                    Jumlah
                                </label>
                                <input id="jumlah-pengungsi-swadaya" type="number" min="1" required
                                    class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                            </div>
                        </div>

                        <div>
                            <label for="laporan-kebutuhan-mendesak" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                Laporan Kebutuhan Mendesak
                            </label>
                            <textarea id="laporan-kebutuhan-mendesak" rows="3" required
                                class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-white hover:bg-orange-50 text-inkDark font-semibold text-xs sm:text-sm py-3 px-5 rounded-xl text-center transition shadow-xs">
                            Ajukan
                        </button>
                    </form>
                </div>
            </div>

        </section>

    </main>

    <script>
        let filterAktif = 'semua';

        let dataDonasi = [
            {
                id: 1,
                donatur: 'Baznas Kab. Lumajang',
                keterangan: 'Sembako & Selimut • Hari ini, 08:10',
                posko: 'Posko Candipuro',
                nominal: 25000000,
                status: 'tersalurkan'
            },
            {
                id: 2,
                donatur: 'Relawan Semeru Peduli',
                keterangan: 'Obat-obatan & MPASI • Hari ini, 09:30',
                posko: 'Posko Pronojiwo',
                nominal: 14500000,
                status: 'tersalurkan'
            },
            {
                id: 3,
                donatur: 'PT Mitra Karya Jawa Timur',
                keterangan: 'Air Bersih & Tenda • Hari ini, 10:45',
                posko: 'Posko Tempursari',
                nominal: 18000000,
                status: 'dalam_proses'
            },
            {
                id: 4,
                donatur: 'Komunitas Perantau Lumajang',
                keterangan: 'Logistik Kelompok Rentan • Kemarin, 16:20',
                posko: 'Posko Sumberwuluh',
                nominal: 12000000,
                status: 'tersalurkan'
            }
        ];

        let dataPoskoSwadaya = [
            {
                nama: 'Posko Swadaya Balai Desa Jarit',
                wilayah: 'Kec. Candipuro • ~42 pengungsi',
                catatan: 'Butuh 30 jerigen air bersih & susu balita',
                catatanMerah: true,
                statusBadge: 'Terverifikasi BPBD'
            },
            {
                nama: 'Posko Mandiri Dusun Sumbersari',
                wilayah: 'Kec. Pronojiwo • ~28 pengungsi',
                catatan: 'Menunggu verifikasi jalur & stok selimut lansia',
                catatanMerah: false,
                statusBadge: 'Terverifikasi BPBD'
            }
        ];

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function renderDonasi() {
            const container = document.getElementById('daftar-donasi');
            const items = dataDonasi.filter(item => filterAktif === 'semua' || item.status === filterAktif);

            if (items.length === 0) {
                container.innerHTML = `<div class="py-6 text-center text-xs text-stone-400">Tidak ada data donasi pada status ini.</div>`;
                return;
            }

            container.innerHTML = items.map(item => {
                const isTersalurkan = item.status === 'tersalurkan';
                const badgeClass = isTersalurkan
                    ? 'bg-[#fde8cf] text-[#c2410c]'
                    : 'bg-[#fef3c7] text-[#b45309]';
                const badgeText = isTersalurkan ? 'Tersalurkan' : 'Dalam Proses';

                return `
                    <div class="grid grid-cols-12 gap-4 items-center py-3.5 px-4 hover:bg-stone-50/70 transition">
                        <div class="col-span-5">
                            <div class="text-xs font-bold text-inkDark">${item.donatur}</div>
                            <div class="text-[10px] text-stone-400 mt-0.5">${item.keterangan}</div>
                        </div>
                        <div class="col-span-3 text-xs text-stone-700">
                            ${item.posko}
                        </div>
                        <div class="col-span-2 text-xs font-bold text-inkDark">
                            ${formatRupiah(item.nominal)}
                        </div>
                        <div class="col-span-2 flex items-center gap-2 flex-wrap">
                            <span class="${badgeClass} text-[10px] font-semibold px-3 py-1 rounded-full">
                                ${badgeText}
                            </span>
                            ${!isTersalurkan ? `
                                <button type="button" onclick="tandaiSaluran(${item.id})"
                                    class="border border-orange-300 hover:bg-orange-50 text-[#ea580c] text-[10px] font-semibold px-2.5 py-1 rounded-full transition">
                                    Tandai Saluran
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function filterDonasi(status, btn) {
            filterAktif = status;
            document.querySelectorAll('.donasi-filter-btn').forEach(el => {
                el.className = 'donasi-filter-btn text-stone-500 hover:text-inkDark text-[11px] font-medium px-3.5 py-1 rounded-full transition';
            });
            btn.className = 'donasi-filter-btn bg-[#fbd09c] text-inkDark text-[11px] font-semibold px-3.5 py-1 rounded-full transition';
            renderDonasi();
        }

        function tandaiSaluran(id) {
            const target = dataDonasi.find(d => d.id === id);
            if (!target) return;
            target.status = 'tersalurkan';
            target.keterangan = target.keterangan.replace('Dalam Proses', 'Tersalurkan');
            renderDonasi();
            tampilkanNotif(`<strong>Status Diperbarui:</strong> Donasi dari <b>${target.donatur}</b> untuk <b>${target.posko}</b> ditandai <b>Tersalurkan</b>.`);
        }

        function catatDonasiBaru(e) {
            e.preventDefault();
            const donatur = document.getElementById('nama-donatur').value.trim();
            const posko = document.getElementById('posko-tujuan-donasi').value;
            const nominal = parseInt(document.getElementById('nominal-donasi').value, 10);

            if (!donatur || isNaN(nominal) || nominal <= 0) return;

            dataDonasi.unshift({
                id: Date.now(),
                donatur: donatur,
                keterangan: 'Logistik & Donasi Tunai • Baru saja',
                posko: posko,
                nominal: nominal,
                status: 'dalam_proses'
            });

            renderDonasi();
            tampilkanNotif(`<strong>Donasi Tercatat:</strong> <b>${formatRupiah(nominal)}</b> dari <b>${donatur}</b> dialokasikan ke <b>${posko}</b>.`);

            document.getElementById('nama-donatur').value = '';
            document.getElementById('nominal-donasi').value = '';
        }

        function renderPoskoSwadaya() {
            const container = document.getElementById('daftar-posko-swadaya');
            container.innerHTML = dataPoskoSwadaya.map(p => `
                <div class="bg-[#faf8f5] border border-stone-200/80 rounded-2xl p-4 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-xs sm:text-sm font-bold text-inkDark">${p.nama}</h3>
                            <p class="text-[10px] text-stone-500 mt-0.5">${p.wilayah}</p>
                        </div>
                        <span class="bg-[#fde8cf] text-[#c2410c] text-[9px] font-semibold px-2.5 py-0.5 rounded-full shrink-0">
                            ${p.statusBadge}
                        </span>
                    </div>
                    <p class="text-[11px] font-medium ${p.catatanMerah ? 'text-[#dc2626]' : 'text-[#c2410c]'}">
                        ${p.catatan}
                    </p>
                </div>
            `).join('');
        }

        function ajukanPoskoSwadaya(e) {
            e.preventDefault();
            const nama = document.getElementById('nama-posko-swadaya').value.trim();
            const kecamatan = document.getElementById('kecamatan-swadaya').value.trim();
            const jumlah = parseInt(document.getElementById('jumlah-pengungsi-swadaya').value, 10);
            const kebutuhan = document.getElementById('laporan-kebutuhan-mendesak').value.trim();

            if (!nama || !kecamatan || isNaN(jumlah) || !kebutuhan) return;

            dataPoskoSwadaya.unshift({
                nama: nama,
                wilayah: `${kecamatan} • ~${jumlah} pengungsi`,
                catatan: kebutuhan,
                catatanMerah: false,
                statusBadge: 'Menunggu Verifikasi'
            });

            renderPoskoSwadaya();
            tampilkanNotif(`<strong>Pengajuan Terkirim:</strong> <b>${nama}</b> (${kecamatan}, ~${jumlah} pengungsi) masuk antrean validasi BPBD.`);
            e.target.reset();
        }

        function tampilkanNotif(html) {
            const box = document.getElementById('notifikasi-transparansi');
            box.classList.remove('hidden');
            box.innerHTML = html;
        }

        renderDonasi();
        renderPoskoSwadaya();
    </script>
</body>
</html>
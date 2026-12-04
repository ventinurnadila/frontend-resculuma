<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Transparansi Donasi & Posko Swadaya</title>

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
                        bgLight: '#f2f4f3',
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#f2f4f3] text-emeraldDark font-sans antialiased flex flex-col relative overflow-x-hidden">

    <!-- Lapisan Gradasi Hijau Atas yang Menyatu ke #f2f4f3 -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[360px] bg-gradient-to-b from-[#07261d] via-[#124939] via-60% to-[#f2f4f3] -z-10"></div>

    <!-- HERO HEADER -->
    <div class="w-full pt-6 pb-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- 1. NAVBAR PILL -->
            <header class="bg-[#e8eeec]/95 backdrop-blur-md rounded-full px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-4 shadow-lg">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-emeraldDark">
                        RescuLuma
                    </a>

                    <nav class="hidden md:flex items-center gap-1.5">
                        <a href="{{ route('peta.distribusi') }}" class="text-emeraldDark/75 hover:text-emeraldDark hover:bg-black/5 text-xs font-medium px-4 py-2 rounded-full transition">
                            Peta & Distribusi
                        </a>
                        <a href="{{ route('input.lapangan') }}" class="text-emeraldDark/75 hover:text-emeraldDark hover:bg-black/5 text-xs font-medium px-4 py-2 rounded-full transition">
                            Input Lapangan
                        </a>
                        <a href="{{ route('transparansi.posko') }}" class="flex items-center gap-2 bg-limeAccent text-emeraldDark text-xs font-semibold px-4 py-2 rounded-full shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emeraldDark"></span>
                            <span>Transparansi & Posko Swadaya</span>
                        </a>
                    </nav>
                </div>

                <!-- Status Sinkronisasi & Simulasi Blank Spot -->
                <div class="flex items-center gap-2.5">
                    <div id="status-badge" class="flex items-center gap-2 bg-mintSoft text-emeraldDark text-xs font-semibold px-3.5 py-2 rounded-full transition">
                        <span id="status-dot" class="w-2 h-2 rounded-full bg-emerald-600"></span>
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

                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.15] tracking-tight mt-2.5">
                    Transparansi Donasi Publik & <br>
                    Verifikasi Posko Swadaya
                </h1>

                <p class="text-xs sm:text-sm text-gray-200/90 mt-3 max-w-2xl leading-relaxed">
                    Akuntabilitas alokasi bantuan untuk mencegah penumpukan maupun penyelewengan, serta kolaborasi resmi BPBD dengan posko swadaya warga.
                </p>
            </div>

        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">

        <!-- 3. BUKU BESAR DONASI & ALOKASI TERBUKA -->
        <section class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-emeraldDark">Buku Besar Donasi & Alokasi Terbuka</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Dapat diaudit publik secara real-time</p>
                </div>

                <!-- Filter Status Tab -->
                <div class="inline-flex items-center bg-[#f3f5f4] p-1 rounded-full border border-gray-200/80">
                    <button type="button" onclick="filterDonasi('semua', this)" class="filter-btn bg-limeAccent text-emeraldDark font-semibold text-[11px] px-4 py-1.5 rounded-full transition">
                        Semua
                    </button>
                    <button type="button" onclick="filterDonasi('tersalurkan', this)" class="filter-btn text-gray-600 hover:text-emeraldDark font-medium text-[11px] px-4 py-1.5 rounded-full transition">
                        Tersalurkan
                    </button>
                    <button type="button" onclick="filterDonasi('proses', this)" class="filter-btn text-gray-600 hover:text-emeraldDark font-medium text-[11px] px-4 py-1.5 rounded-full transition">
                        Dalam Proses
                    </button>
                </div>
            </div>

            <!-- Tabel / Daftar Donasi -->
            <div class="mt-5 overflow-x-auto">
                <div class="min-w-[640px]">
                    <div class="grid grid-cols-12 gap-4 px-4 py-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400 border-b border-gray-100">
                        <div class="col-span-4">Sumber / Donatur</div>
                        <div class="col-span-3">Alokasi Posko</div>
                        <div class="col-span-2">Nilai / Bentuk</div>
                        <div class="col-span-3">Status</div>
                    </div>

                    <div id="daftar-donasi" class="divide-y divide-gray-100"></div>
                </div>
            </div>

            <!-- Form Catat Donasi Baru -->
            <form onsubmit="tambahDonasi(event)" class="mt-6 pt-5 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-4">
                    <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Nama Donatur / Lembaga</label>
                    <input id="input-donatur" type="text" required placeholder="Contoh : Grup Paguyuban..." class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Posko Tujuan</label>
                    <input id="input-posko-tujuan" type="text" required placeholder="Contoh : Posko Candipuro" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Nominal (Rp)</label>
                    <input id="input-nominal" type="text" required placeholder="Contoh : 10.000.000" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="w-full bg-emeraldDark hover:bg-[#134638] text-white font-semibold text-xs py-2.5 px-4 rounded-xl transition shadow-xs">
                        Catat
                    </button>
                </div>
            </form>
        </section>

        <!-- 4. POSKO SWADAYA & AJUKAN POSKO SWADAYA -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kolom Kiri (7 Kolom): Posko Swadaya & Laporan Warga -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm">
                <h2 class="text-lg font-bold text-emeraldDark">Posko Swadaya & Laporan Warga</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Posko mandiri yang diajukan warga/relawan dan divalidasi BPBD agar terintegrasi dalam peta distribusi.
                </p>

                <div id="daftar-posko-swadaya" class="mt-5 space-y-3.5">
                    <div class="bg-[#f7f9f8] border border-gray-200/70 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-emeraldDark">Posko Swadaya Balai Desa Jarit</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Kec. Candipuro • ~42 pengungsi</p>
                            <p class="text-xs font-medium text-[#126b52] mt-2">Butuh 30 jerigen air bersih & susu balita</p>
                        </div>
                        <span class="self-start bg-limeAccent text-emeraldDark text-[10px] font-bold px-3 py-1 rounded-full shrink-0">
                            Terverifikasi BPBD
                        </span>
                    </div>

                    <div class="bg-[#f7f9f8] border border-gray-200/70 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-emeraldDark">Posko Mandiri Dusun Sumbersari</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Kec. Pronojiwo • ~29 pengungsi</p>
                            <p class="text-xs font-medium text-[#126b52] mt-2">Menunggu verifikasi jalur & stok selimut lansia</p>
                        </div>
                        <span class="self-start bg-limeAccent text-emeraldDark text-[10px] font-bold px-3 py-1 rounded-full shrink-0">
                            Terverifikasi BPBD
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (5 Kolom): Ajukan Posko Swadaya / Laporan Warga -->
            <div class="lg:col-span-5 bg-emeraldCard text-white rounded-3xl p-6 sm:p-7 shadow-md">
                <h2 class="text-lg font-bold text-white">Ajukan Posko Swadaya / Laporan Warga</h2>

                <form onsubmit="ajukanPoskoSwadaya(event)" class="mt-5 space-y-4">
                    <div>
                        <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Nama Posko Swadaya</label>
                        <input id="ajukan-nama" type="text" required class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-limeAccent transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Kecamatan</label>
                            <input id="ajukan-kecamatan" type="text" required class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-limeAccent transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Jumlah</label>
                            <input id="ajukan-jumlah" type="text" required class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-limeAccent transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Laporan Kebutuhan Mendesak</label>
                        <textarea id="ajukan-kebutuhan" rows="3" required class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-limeAccent transition"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-white hover:bg-gray-100 text-emeraldDark font-bold text-xs py-3 px-4 rounded-xl transition shadow-sm">
                        Ajukan
                    </button>
                </form>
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
        let isBlankSpot = false;
        let currentFilter = 'semua';

        let dataDonasi = [
            {
                id: 1,
                donatur: 'Baznas Kab. Lumajang',
                catatan: 'Sembako & Selimut • Hari ini, 08:10',
                posko: 'Posko Candipuro',
                nilai: 'Rp 25.000.000',
                status: 'tersalurkan'
            },
            {
                id: 2,
                donatur: 'Relawan Semeru Peduli',
                catatan: 'Obat-obatan & MPASI • Hari ini, 09:30',
                posko: 'Posko Pronojiwo',
                nilai: 'Rp 14.500.000',
                status: 'tersalurkan'
            },
            {
                id: 3,
                donatur: 'PT Mitra Karya Jawa Timur',
                catatan: 'Air Bersih & Tenda • Hari ini, 10:45',
                posko: 'Posko Tempursari',
                nilai: 'Rp 18.000.000',
                status: 'proses'
            },
            {
                id: 4,
                donatur: 'Komunitas Perantau Lumajang',
                catatan: 'Logistik Kelompok Rentan • Kemarin, 16:20',
                posko: 'Posko Sumberwuluh',
                nilai: 'Rp 12.000.000',
                status: 'tersalurkan'
            }
        ];

        function renderDonasi() {
            const container = document.getElementById('daftar-donasi');
            const filtered = dataDonasi.filter(item => {
                if (currentFilter === 'semua') return true;
                return item.status === currentFilter;
            });

            if (filtered.length === 0) {
                container.innerHTML = `<div class="py-6 text-center text-xs text-gray-400">Belum ada data donasi pada filter ini.</div>`;
                return;
            }

            container.innerHTML = filtered.map(item => {
                const isTersalurkan = item.status === 'tersalurkan';
                return `
                    <div class="grid grid-cols-12 gap-4 items-center px-4 py-3.5 text-xs hover:bg-gray-50/70 transition">
                        <div class="col-span-4">
                            <div class="font-bold text-emeraldDark">${item.donatur}</div>
                            <div class="text-[11px] text-gray-400 mt-0.5">${item.catatan}</div>
                        </div>
                        <div class="col-span-3 text-emeraldDark font-medium">${item.posko}</div>
                        <div class="col-span-2 font-bold text-emeraldDark">${item.nilai}</div>
                        <div class="col-span-3 flex flex-wrap items-center gap-2">
                            <span class="bg-limeAccent text-emeraldDark text-[10px] font-bold px-3 py-1 rounded-full">
                                ${isTersalurkan ? 'Tersalurkan' : 'Dalam Proses'}
                            </span>
                            ${!isTersalurkan ? `
                                <button type="button" onclick="tandaiSaluran(${item.id})" class="border border-limeAccent text-emeraldDark hover:bg-limeAccent/30 text-[10px] font-semibold px-3 py-1 rounded-full transition">
                                    Tandai Saluran
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function filterDonasi(status, btn) {
            currentFilter = status;
            document.querySelectorAll('.filter-btn').forEach(el => {
                el.className = 'filter-btn text-gray-600 hover:text-emeraldDark font-medium text-[11px] px-4 py-1.5 rounded-full transition';
            });
            btn.className = 'filter-btn bg-limeAccent text-emeraldDark font-semibold text-[11px] px-4 py-1.5 rounded-full transition';
            renderDonasi();
        }

        function tandaiSaluran(id) {
            dataDonasi = dataDonasi.map(item => item.id === id ? { ...item, status: 'tersalurkan' } : item);
            renderDonasi();
        }

        function tambahDonasi(e) {
            e.preventDefault();
            const donatur = document.getElementById('input-donatur').value.trim();
            const posko = document.getElementById('input-posko-tujuan').value.trim();
            const nominalRaw = document.getElementById('input-nominal').value.trim();
            if (!donatur || !posko || !nominalRaw) return;

            const nilaiFormat = nominalRaw.toLowerCase().startsWith('rp') ? nominalRaw : `Rp ${nominalRaw}`;
            dataDonasi.unshift({
                id: Date.now(),
                donatur,
                catatan: 'Donasi Tercatat • Baru saja',
                posko,
                nilai: nilaiFormat,
                status: 'proses'
            });

            renderDonasi();
            document.getElementById('input-donatur').value = '';
            document.getElementById('input-posko-tujuan').value = '';
            document.getElementById('input-nominal').value = '';
        }

        function ajukanPoskoSwadaya(e) {
            e.preventDefault();
            const nama = document.getElementById('ajukan-nama').value.trim();
            const kecamatan = document.getElementById('ajukan-kecamatan').value.trim();
            const jumlah = document.getElementById('ajukan-jumlah').value.trim();
            const kebutuhan = document.getElementById('ajukan-kebutuhan').value.trim();
            if (!nama || !kecamatan || !jumlah || !kebutuhan) return;

            const list = document.getElementById('daftar-posko-swadaya');
            const card = document.createElement('div');
            card.className = 'bg-[#f7f9f8] border border-gray-200/70 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3';
            card.innerHTML = `
                <div>
                    <h3 class="text-sm font-bold text-emeraldDark">${nama}</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">${kecamatan} • ~${jumlah} pengungsi</p>
                    <p class="text-xs font-medium text-[#126b52] mt-2">${kebutuhan}</p>
                </div>
                <span class="self-start bg-mintSoft text-emeraldDark text-[10px] font-bold px-3 py-1 rounded-full shrink-0">
                    Menunggu Verifikasi
                </span>
            `;
            list.prepend(card);

            document.getElementById('ajukan-nama').value = '';
            document.getElementById('ajukan-kecamatan').value = '';
            document.getElementById('ajukan-jumlah').value = '';
            document.getElementById('ajukan-kebutuhan').value = '';
        }

        function toggleBlankSpot() {
            isBlankSpot = !isBlankSpot;
            const badge = document.getElementById('status-badge');
            const dot = document.getElementById('status-dot');
            const text = document.getElementById('status-text');
            const track = document.getElementById('toggle-track');
            const thumb = document.getElementById('toggle-thumb');

            if (isBlankSpot) {
                badge.classList.remove('bg-mintSoft', 'text-emeraldDark');
                badge.classList.add('bg-amber-100', 'text-amber-900');
                dot.classList.remove('bg-emerald-600');
                dot.classList.add('bg-amber-600');
                text.textContent = 'Offline • Antrean Lokal';
                track.classList.remove('bg-black/20');
                track.classList.add('bg-emeraldDark');
                thumb.classList.add('translate-x-4');
            } else {
                badge.classList.remove('bg-amber-100', 'text-amber-900');
                badge.classList.add('bg-mintSoft', 'text-emeraldDark');
                dot.classList.remove('bg-amber-600');
                dot.classList.add('bg-emerald-600');
                text.textContent = 'Online • Sinkron';
                track.classList.remove('bg-emeraldDark');
                track.classList.add('bg-black/20');
                thumb.classList.remove('translate-x-4');
            }
        }

        renderDonasi();
    </script>
</body>
</html>
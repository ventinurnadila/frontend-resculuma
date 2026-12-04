<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Input Lapangan</title>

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
                        <a href="{{ route('input.lapangan') }}" class="flex items-center gap-2 bg-limeAccent text-emeraldDark text-xs font-semibold px-4 py-2 rounded-full shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emeraldDark"></span>
                            <span>Input Lapangan</span>
                        </a>
                        <a href="{{ route('transparansi.posko') }}" class="text-emeraldDark/75 hover:text-emeraldDark hover:bg-black/5 text-xs font-medium px-4 py-2 rounded-full transition">
                            Transparansi & Posko Swadaya
                        </a>
                    </nav>
                </div>

                <!-- Status Sinkronisasi & Simulasi Blank Spot -->
                <div class="flex items-center gap-2.5">
                    <div id="status-badge" class="flex items-center gap-2 bg-limeAccent text-emeraldDark text-xs font-semibold px-3.5 py-2 rounded-full transition">
                        <span id="status-dot" class="w-2 h-2 rounded-full bg-emeraldDark"></span>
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
                    Input Pengungsi Rentan & Pembaruan Stok <br>
                    Posko
                </h1>

                <p class="text-xs sm:text-sm text-gray-200/90 mt-3 max-w-2xl leading-relaxed">
                    Tetap berfungsi saat posko berada di zona blank spot lereng Semeru. Data masuk ke antrean lokal dan tersinkronisasi otomatis saat kembali Online.
                </p>
            </div>

        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">

        <!-- 3. DUA FORM UTAMA: PENGUNGSI & STOK LOGISTIK -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kolom Kiri (6 Kolom): Catat Pengungsi & Kelompok Rentan -->
            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm">
                <h2 class="text-lg font-bold text-emeraldDark">Catat Pengungsi & Kelompok Rentan</h2>

                <form onsubmit="simpanPengungsi(event)" class="mt-5 space-y-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Pilih Posko Tujuan</label>
                        <select id="pengungsi-posko" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                            <option value="Posko Candipuro (SURPLUS)">Posko Candipuro (SURPLUS)</option>
                            <option value="Posko Pronojiwo (DEFISIT)">Posko Pronojiwo (DEFISIT)</option>
                            <option value="Posko Tempursari (DEFISIT)">Posko Tempursari (DEFISIT)</option>
                            <option value="Posko Sumberwuluh (AMAN)">Posko Sumberwuluh (AMAN)</option>
                            <option value="Posko Pasrujambe (AMAN)">Posko Pasrujambe (AMAN)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Dewasa Umum</label>
                            <input id="input-dewasa" type="number" min="0" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Lansia >60 th</label>
                            <input id="input-lansia" type="number" min="0" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Ibu Hamil</label>
                            <input id="input-bumil" type="number" min="0" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Balita <5 th</label>
                            <input id="input-balita" type="number" min="0" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">Catatan Kebutuhan Khusus Medis / Logistik</label>
                        <textarea id="input-catatan-medis" rows="3" placeholder="Contoh : Obat hipertensi lansia, MPASI balita, Masker N95" class="w-full bg-[#f7f9f8] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-emeraldDark focus:bg-white transition"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-emeraldDark hover:bg-[#134638] text-white font-semibold text-xs py-3 px-4 rounded-xl transition shadow-xs">
                        Simpan Data Penghuni Posko
                    </button>
                </form>
            </div>

            <!-- Kolom Kanan (6 Kolom): Update Stok Logistik Masuk/Keluar (Kartu Hijau Gelap) -->
            <div class="lg:col-span-6 bg-emeraldCard text-white rounded-3xl p-6 sm:p-7 shadow-md">
                <h2 class="text-lg font-bold text-white">Update Stok Logistik Masuk/Keluar</h2>

                <form onsubmit="simpanStokLogistik(event)" class="mt-5 space-y-4">
                    <div>
                        <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Pilih Posko Tujuan</label>
                        <select id="stok-posko" class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-limeAccent transition [&>option]:text-emeraldDark">
                            <option value="Posko Candipuro (SURPLUS)">Posko Candipuro (SURPLUS)</option>
                            <option value="Posko Pronojiwo (DEFISIT)">Posko Pronojiwo (DEFISIT)</option>
                            <option value="Posko Tempursari (DEFISIT)">Posko Tempursari (DEFISIT)</option>
                            <option value="Posko Sumberwuluh (AMAN)">Posko Sumberwuluh (AMAN)</option>
                            <option value="Posko Pasrujambe (AMAN)">Posko Pasrujambe (AMAN)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Jenis Transaksi</label>
                            <select id="stok-transaksi" class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-limeAccent transition [&>option]:text-emeraldDark">
                                <option value="Barang Masuk/Barang Keluar">Barang Masuk/Barang Keluar</option>
                                <option value="Barang Masuk">Barang Masuk</option>
                                <option value="Barang Keluar">Barang Keluar</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Komoditas Logistik</label>
                            <select id="stok-komoditas" class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-limeAccent transition [&>option]:text-emeraldDark">
                                <option value="">Pilih komoditas</option>
                                <option value="Air Bersih">Air Bersih</option>
                                <option value="Beras & Sembako">Beras & Sembako</option>
                                <option value="Obat-obatan & P3K">Obat-obatan & P3K</option>
                                <option value="Susu Bayi / MPASI">Susu Bayi / MPASI</option>
                                <option value="Selimut & Sandang">Selimut & Sandang</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Jumlah Logistik</label>
                        <input id="stok-jumlah" type="number" min="1" class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-limeAccent transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-gray-200 mb-1.5">Keterangan / Sumber Relawan</label>
                        <textarea id="stok-keterangan" rows="3" placeholder="Contoh : Bantuan relawan komunitas Lumajang / Distribusi harian" class="w-full bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-limeAccent transition"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-white hover:bg-gray-100 text-emeraldDark font-bold text-xs py-3 px-4 rounded-xl transition shadow-sm">
                        Catat Pembaruan Stok Logistik
                    </button>
                </form>
            </div>

        </section>

        <!-- 4. ANTREAN SINKRONISASI & LOG LAPANGAN -->
        <section class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-emeraldDark">Antrean Sinkronisasi & Log Lapangan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Saat Simulasi Blank Spot aktif, setiap kiriman disimpan ke antrean lokal (Pending Sync) dan langsung memperbarui tampilan posko Anda.
                    </p>
                </div>

                <span id="badge-tertunda" class="bg-mintSoft text-emeraldDark text-[11px] font-bold px-3.5 py-1 rounded-full">
                    0 Tertunda
                </span>
            </div>

            <!-- Area Log / Kosong -->
            <div id="log-container" class="mt-5 space-y-2.5">
                <div id="empty-log" class="bg-[#f7f9f8] border border-gray-200/60 rounded-xl px-4 py-3 text-xs text-[#126b52]">
                    Tidak ada data tertunda. Semua pembaruan lapangan sudah tersinkronisasi.
                </div>
            </div>

            <!-- Footer Panel Sinkronisasi -->
            <div class="mt-5 pt-3 flex flex-wrap items-center justify-between gap-3 text-[11px] text-gray-400">
                <span>Pola: Offline-First Queue</span>
                <button type="button" onclick="sinkronkanSekarang()" class="border border-limeAccent hover:bg-limeAccent/20 text-emeraldDark font-semibold text-xs px-4 py-1.5 rounded-full transition">
                    Sinkronkan Sekarang
                </button>
            </div>
        </section>

    </main>

    <script>
        let isBlankSpot = false;
        let pendingCount = 0;

        function toggleBlankSpot() {
            isBlankSpot = !isBlankSpot;
            const badge = document.getElementById('status-badge');
            const dot = document.getElementById('status-dot');
            const text = document.getElementById('status-text');
            const track = document.getElementById('toggle-track');
            const thumb = document.getElementById('toggle-thumb');

            if (isBlankSpot) {
                badge.classList.remove('bg-limeAccent', 'text-emeraldDark');
                badge.classList.add('bg-amber-100', 'text-amber-900');
                dot.classList.remove('bg-emeraldDark');
                dot.classList.add('bg-amber-600');
                text.textContent = 'Offline • Antrean Lokal';
                track.classList.remove('bg-black/20');
                track.classList.add('bg-emeraldDark');
                thumb.classList.add('translate-x-4');
            } else {
                badge.classList.remove('bg-amber-100', 'text-amber-900');
                badge.classList.add('bg-limeAccent', 'text-emeraldDark');
                dot.classList.remove('bg-amber-600');
                dot.classList.add('bg-emeraldDark');
                text.textContent = 'Online • Sinkron';
                track.classList.remove('bg-emeraldDark');
                track.classList.add('bg-black/20');
                thumb.classList.remove('translate-x-4');
            }
        }

        function updatePendingBadge() {
            const badge = document.getElementById('badge-tertunda');
            badge.textContent = `${pendingCount} Tertunda`;

            const emptyLog = document.getElementById('empty-log');
            if (emptyLog) {
                emptyLog.classList.toggle('hidden', pendingCount > 0 || document.querySelectorAll('.log-item').length > 0);
            }
        }

        function tambahLog(teks, statusLabel) {
            const container = document.getElementById('log-container');
            const emptyLog = document.getElementById('empty-log');
            if (emptyLog) emptyLog.classList.add('hidden');

            const jam = new Date().toTimeString().slice(0, 5);
            const isPending = statusLabel === 'Pending Sync';

            const row = document.createElement('div');
            row.className = 'log-item bg-[#f7f9f8] border border-gray-200/70 rounded-xl px-4 py-2.5 text-xs text-emeraldDark flex flex-wrap items-center justify-between gap-2';
            row.innerHTML = `
                <span>${teks} <span class="text-gray-400">(${jam})</span></span>
                <span class="log-status text-[10px] font-bold px-2.5 py-0.5 rounded-full ${isPending ? 'bg-amber-100 text-amber-900' : 'bg-mintSoft text-emeraldDark'}">${statusLabel}</span>
            `;
            container.prepend(row);
        }

        function simpanPengungsi(e) {
            e.preventDefault();
            const posko = document.getElementById('pengungsi-posko').value;
            const dewasa = parseInt(document.getElementById('input-dewasa').value || 0, 10);
            const lansia = parseInt(document.getElementById('input-lansia').value || 0, 10);
            const bumil = parseInt(document.getElementById('input-bumil').value || 0, 10);
            const balita = parseInt(document.getElementById('input-balita').value || 0, 10);
            const catatan = document.getElementById('input-catatan-medis').value.trim();

            const total = dewasa + lansia + bumil + balita;
            const status = isBlankSpot ? 'Pending Sync' : 'Tersinkron';
            if (isBlankSpot) pendingCount++;

            tambahLog(
                `Pengungsi ${posko}: +${total} jiwa (Dewasa ${dewasa}, Lansia ${lansia}, Bumil ${bumil}, Balita ${balita})${catatan ? ' — ' + catatan : ''}`,
                status
            );
            updatePendingBadge();
            e.target.reset();
        }

        function simpanStokLogistik(e) {
            e.preventDefault();
            const posko = document.getElementById('stok-posko').value;
            const transaksi = document.getElementById('stok-transaksi').value;
            const komoditas = document.getElementById('stok-komoditas').value || 'Logistik';
            const jumlah = document.getElementById('stok-jumlah').value || '0';
            const ket = document.getElementById('stok-keterangan').value.trim();

            const status = isBlankSpot ? 'Pending Sync' : 'Tersinkron';
            if (isBlankSpot) pendingCount++;

            tambahLog(
                `Stok ${posko} [${transaksi}]: ${jumlah} ${komoditas}${ket ? ' — ' + ket : ''}`,
                status
            );
            updatePendingBadge();
            e.target.reset();
        }

        function sinkronkanSekarang() {
            pendingCount = 0;
            document.querySelectorAll('.log-status').forEach(el => {
                el.textContent = 'Tersinkron';
                el.className = 'log-status text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-mintSoft text-emeraldDark';
            });
            updatePendingBadge();
        }
    </script>
</body>
</html>
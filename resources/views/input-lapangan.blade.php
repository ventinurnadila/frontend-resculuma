<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Input Pengungsi Rentan & Pembaruan Stok Posko</title>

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
                        <a href="{{ route('input.lapangan') }}" class="bg-[#fbd09c] text-inkDark text-xs font-semibold px-4 py-1.5 rounded-full transition">
                            Input Lapangan
                        </a>
                        <a href="{{ route('redistribusi.logistik') }}" class="text-stone-600 hover:text-inkDark hover:bg-stone-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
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
                <a href="{{ route('input.lapangan') }}" class="bg-[#fbd09c] text-inkDark text-[11px] font-semibold px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Input Lapangan
                </a>
                <a href="{{ route('redistribusi.logistik') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Redistribusi Logistik
                </a>
                <a href="{{ route('transparansi.posko') }}" class="bg-white/90 text-inkDark text-[11px] font-medium px-3.5 py-1.5 rounded-full whitespace-nowrap">
                    Donasi & Posko Swadaya
                </a>
            </div>

            <div class="mt-8 max-w-4xl text-white">
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.15] tracking-tight">
                    Input Pengungsi Rentan & Pembaruan Stok Posko
                </h1>
            </div>

        </div>
    </div>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 space-y-6 flex-1">

        <div id="notifikasi-input" class="hidden bg-white border-l-4 border-orangeBright rounded-2xl p-4 shadow-sm text-xs text-inkDark"></div>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-stone-200/80 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-inkDark">Catat Pengungsi & Kelompok Rentan</h2>

                    <form id="form-pengungsi" onsubmit="simpanDataPengungsi(event)" class="mt-5 space-y-4">
                        
                        <div>
                            <label for="posko-pengungsi" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                Pilih Posko Tujuan
                            </label>
                            <select id="posko-pengungsi" name="posko_tujuan" required
                                class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark focus:outline-none focus:border-orangeBright focus:bg-white transition">
                                <option value="Posko Candipuro (SURPLUS)" selected>Posko Candipuro (SURPLUS)</option>
                                <option value="Posko Pronojiwo (DEFISIT)">Posko Pronojiwo (DEFISIT)</option>
                                <option value="Posko Tempursari (DEFISIT)">Posko Tempursari (DEFISIT)</option>
                                <option value="Posko Sumberwuluh (AMAN)">Posko Sumberwuluh (AMAN)</option>
                                <option value="Posko Pasrujambe (AMAN)">Posko Pasrujambe (AMAN)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="dewasa-umum" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                    Dewasa Umum
                                </label>
                                <input id="dewasa-umum" name="dewasa_umum" type="number" min="0"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                            </div>

                            <div>
                                <label for="lansia-60" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                    Lansia >60 th
                                </label>
                                <input id="lansia-60" name="lansia_60" type="number" min="0"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ibu-hamil" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                    Ibu Hamil
                                </label>
                                <input id="ibu-hamil" name="ibu_hamil" type="number" min="0"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                            </div>

                            <div>
                                <label for="balita-5" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                    Balita <5 th
                                </label>
                                <input id="balita-5" name="balita_5" type="number" min="0"
                                    class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition">
                            </div>
                        </div>

                        <div>
                            <label for="catatan-khusus" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                Catatan Kebutuhan Khusus Medis / Logistik
                            </label>
                            <textarea id="catatan-khusus" name="catatan_khusus" rows="3"
                                placeholder="Contoh: Obat hipertensi lansia, MPASI balita, Masker N95"
                                class="w-full bg-[#faf8f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-orangeBright focus:bg-white transition resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-charcoalBtn hover:bg-black text-white font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl text-center transition shadow-xs">
                            Simpan Data Penghuni Posko
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-6 bg-gradient-to-br from-[#ea580c] via-[#e04f07] to-[#c2410c] text-white rounded-3xl p-6 sm:p-8 shadow-md flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight">Update Stok Logistik Masuk/Keluar</h2>

                    <form id="form-stok-logistik" onsubmit="simpanPembaruanStok(event)" class="mt-5 space-y-4">

                        <div>
                            <label for="posko-stok" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                Pilih Posko Tujuan
                            </label>
                            <select id="posko-stok" name="posko_stok" required
                                class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                                <option value="Posko Candipuro (SURPLUS)" selected class="text-inkDark bg-white">Posko Candipuro (SURPLUS)</option>
                                <option value="Posko Pronojiwo (DEFISIT)" class="text-inkDark bg-white">Posko Pronojiwo (DEFISIT)</option>
                                <option value="Posko Tempursari (DEFISIT)" class="text-inkDark bg-white">Posko Tempursari (DEFISIT)</option>
                                <option value="Posko Sumberwuluh (AMAN)" class="text-inkDark bg-white">Posko Sumberwuluh (AMAN)</option>
                                <option value="Posko Pasrujambe (AMAN)" class="text-inkDark bg-white">Posko Pasrujambe (AMAN)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="jenis-transaksi" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                    Jenis Transaksi
                                </label>
                                <select id="jenis-transaksi" name="jenis_transaksi" required
                                    class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-orange-100/90 focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                                    <option value="Barang Masuk / Barang Keluar" selected class="text-inkDark bg-white">Barang Masuk/Barang Keluar</option>
                                    <option value="Barang Masuk" class="text-inkDark bg-white">Barang Masuk</option>
                                    <option value="Barang Keluar" class="text-inkDark bg-white">Barang Keluar</option>
                                </select>
                            </div>

                            <div>
                                <label for="komoditas-logistik" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                    Komoditas Logistik
                                </label>
                                <input id="komoditas-logistik" name="komoditas" type="text" required
                                    list="daftar-komoditas-input"
                                    class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                                <datalist id="daftar-komoditas-input">
                                    <option value="Air Bersih">
                                    <option value="Beras & Sembako">
                                    <option value="Obat-obatan & P3K">
                                    <option value="Susu Bayi / MPASI">
                                    <option value="Selimut & Sandang">
                                </datalist>
                            </div>
                        </div>

                        <div>
                            <label for="jumlah-logistik" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                Jumlah Logistik
                            </label>
                            <input id="jumlah-logistik" name="jumlah" type="number" min="1" required
                                class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition">
                        </div>

                        <div>
                            <label for="keterangan-relawan" class="block text-[11px] font-semibold text-white/95 mb-1.5">
                                Keterangan / Sumber Relawan
                            </label>
                            <textarea id="keterangan-relawan" name="keterangan" rows="3"
                                placeholder="Contoh: Bantuan relawan komunitas Lumajang / Distribusi harian"
                                class="w-full bg-[#e66119] border border-orange-300/35 rounded-xl px-4 py-2.5 text-xs text-white placeholder-orange-100/75 focus:outline-none focus:border-white focus:bg-[#d9550e] transition resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-white hover:bg-orange-50 text-inkDark font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl text-center transition shadow-xs">
                            Catat Pembaruan Stok Logistik
                        </button>
                    </form>
                </div>
            </div>

        </section>

        <section id="riwayat-input-section" class="hidden bg-white rounded-3xl p-6 border border-stone-200/80 shadow-xs">
            <h3 class="text-sm font-bold text-inkDark mb-3">Catatan Input Lapangan Terbaru</h3>
            <div id="daftar-catatan-input" class="space-y-2 text-xs"></div>
        </section>

    </main>

    <script>
        const catatanTerbaru = [];

        function tampilkanNotifikasi(teks) {
            const notif = document.getElementById('notifikasi-input');
            notif.classList.remove('hidden');
            notif.innerHTML = teks;

            const statusKoneksi = navigator.onLine ? 'Online (Tersinkron)' : 'Offline (Antrean Lokal)';
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');

            catatanTerbaru.unshift(`[${jam}:${menit} • ${statusKoneksi}] ${teks.replace(/<[^>]*>?/gm, '')}`);

            const section = document.getElementById('riwayat-input-section');
            const list = document.getElementById('daftar-catatan-input');
            section.classList.remove('hidden');
            list.innerHTML = catatanTerbaru.slice(0, 6).map((item, idx) => `
                <div class="bg-[#faf8f5] border border-stone-200/70 rounded-xl px-4 py-2.5 flex items-center gap-3">
                    <span class="text-[11px] font-bold text-orangeBright shrink-0">${String(idx + 1).padStart(2, '0')}</span>
                    <span class="text-inkDark">${item}</span>
                </div>
            `).join('');
        }

        function simpanDataPengungsi(e) {
            e.preventDefault();
            const posko = document.getElementById('posko-pengungsi').value;
            const dewasa = parseInt(document.getElementById('dewasa-umum').value || '0', 10);
            const lansia = parseInt(document.getElementById('lansia-60').value || '0', 10);
            const bumil = parseInt(document.getElementById('ibu-hamil').value || '0', 10);
            const balita = parseInt(document.getElementById('balita-5').value || '0', 10);
            const totalJiwa = dewasa + lansia + bumil + balita;

            tampilkanNotifikasi(
                `<strong>Data Penghuni Tersimpan:</strong> <b>${posko}</b> — Total <b>${totalJiwa} jiwa</b> (Dewasa: ${dewasa}, Lansia: ${lansia}, Bumil: ${bumil}, Balita: ${balita}).`
            );

            document.getElementById('dewasa-umum').value = '';
            document.getElementById('lansia-60').value = '';
            document.getElementById('ibu-hamil').value = '';
            document.getElementById('balita-5').value = '';
            document.getElementById('catatan-khusus').value = '';
        }

        function simpanPembaruanStok(e) {
            e.preventDefault();
            const posko = document.getElementById('posko-stok').value;
            const transaksi = document.getElementById('jenis-transaksi').value;
            const komoditas = document.getElementById('komoditas-logistik').value.trim();
            const jumlah = parseInt(document.getElementById('jumlah-logistik').value, 10);

            if (!komoditas || isNaN(jumlah) || jumlah <= 0) return;

            tampilkanNotifikasi(
                `<strong>Stok Logistik Diperbarui:</strong> <b>${transaksi}</b> sebanyak <b>${jumlah} unit ${komoditas}</b> pada <b>${posko}</b>.`
            );

            document.getElementById('komoditas-logistik').value = '';
            document.getElementById('jumlah-logistik').value = '';
            document.getElementById('keterangan-relawan').value = '';
        }
    </script>
</body>
</html>
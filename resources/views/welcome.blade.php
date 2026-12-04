<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Koordinasi Cepat di Lereng Semeru</title>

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
                        forestBtn: '#0c5c46',
                        limeAccent: '#e2f13c',
                        mintSoft: '#dcf0cb',
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#0c352e] text-white font-sans antialiased relative selection:bg-limeAccent selection:text-emeraldDark">

    <!-- Background Lereng Semeru + Overlay Hijau Kebiruan -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <img src="{{ asset('images/semeru.jpg') }}" alt="Lereng Gunung Semeru" class="w-full h-full object-cover object-center opacity-45 scale-[1.02]">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0a312c]/90 via-[#164b42]/75 to-[#1b5a4b]/85"></div>
    </div>

    <!-- Container Utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col justify-between min-h-screen">

        <!-- NAVBAR -->
        <header class="flex items-center justify-between bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-5 sm:px-6 py-2.5 shadow-lg">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">
                RescuLuma
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <div class="hidden sm:flex items-center gap-2 bg-white/10 border border-white/15 px-4 py-2 rounded-full text-[11px] text-gray-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-mintSoft"></span>
                    <span>Siaga Darurat • Lumajang</span>
                </div>
                <a href="#form-login" class="flex items-center gap-2 bg-limeAccent hover:bg-[#d4e42c] text-emeraldDark font-semibold text-xs px-4 sm:px-5 py-2 rounded-full transition shadow-sm">
                    <span>Masuk Petugas</span>
                    <span class="text-xs leading-none">↗</span>
                </a>
            </div>
        </header>

        <!-- Notifikasi Submit -->
        @if(session('status'))
            <div class="mt-4 bg-emeraldDark/95 border border-limeAccent text-limeAccent px-4 py-3 rounded-2xl text-xs sm:text-sm shadow-lg">
                {{ session('status') }}
            </div>
        @endif

        <!-- KONTEN UTAMA -->
        <main class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center my-8">

            <!-- Kolom Kiri -->
            <div class="lg:col-span-7 space-y-4">
                <p class="text-[11px] font-medium text-gray-200/90 tracking-wide">
                    Kab. Lumajang • PBL PBO
                </p>

                <div class="inline-block bg-white/10 backdrop-blur-sm border border-white/15 rounded-full px-4 py-1.5 text-[11px] text-gray-100">
                    Sistem Logistik & Transparansi Kebencanaan
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[48px] font-bold leading-[1.14] tracking-tight text-white">
                    Selamat Datang di <br>
                    RescuLuma — Koordinasi <br>
                    Cepat di Lereng Semeru
                </h1>

                <p class="text-gray-200/90 text-xs sm:text-sm max-w-xl leading-relaxed pt-1">
                    Pantau stok logistik posko, verifikasi posko swadaya, kelola transparansi donasi, dan jaga sinkronisasi data saat terjadi blank spot.
                </p>

                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="bg-white/10 backdrop-blur-sm border border-white/15 px-3.5 py-1.5 rounded-full text-[11px] text-gray-100">
                        Sinkronisasi Offline-First
                    </span>
                    <span class="bg-white/10 backdrop-blur-sm border border-white/15 px-3.5 py-1.5 rounded-full text-[11px] text-gray-100">
                        Transparansi Donasi
                    </span>
                    <span class="bg-white/10 backdrop-blur-sm border border-white/15 px-3.5 py-1.5 rounded-full text-[11px] text-gray-100">
                        Zona Aman KRB Semeru
                    </span>
                </div>

                <div class="pt-6">
                    <p class="text-[10px] uppercase tracking-widest text-gray-200/80 font-semibold">
                        LUMAJANG, JAWA TIMUR
                    </p>
                    <p class="text-[11px] text-gray-300/80 mt-0.5">
                        Lereng Semeru / Ruang koordinasi bersama
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Putih Form Login -->
            <div id="form-login" class="lg:col-span-5">
                <div class="bg-white text-emeraldDark rounded-3xl p-6 sm:p-8 shadow-2xl border border-white/40">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#126b52]">
                        AKSES TERPADU
                    </span>
                    <h2 class="text-2xl font-bold text-emeraldDark mt-1">
                        Masuk ke Pusat Kendali
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-1">
                        Gunakan akun petugas posko, relawan, atau admin BPBD.
                    </p>

                    <form action="{{ route('login.proses') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <input type="hidden" name="role" id="selected-role" value="Petugas Posko">

                        <!-- Pilihan Peran (Role Tab) -->
                        <div class="grid grid-cols-3 gap-1 bg-[#f3f5f4] p-1 rounded-xl border border-gray-200/80">
                            <button type="button" onclick="pilihRole(this, 'Petugas Posko')" class="role-btn bg-limeAccent text-emeraldDark font-semibold text-[11px] py-2 px-2 rounded-lg transition shadow-xs">
                                Petugas Posko
                            </button>
                            <button type="button" onclick="pilihRole(this, 'Admin / BPBD')" class="role-btn text-gray-600 hover:text-emeraldDark font-medium text-[11px] py-2 px-2 rounded-lg transition">
                                Admin / BPBD
                            </button>
                            <button type="button" onclick="pilihRole(this, 'Relawan Lapangan')" class="role-btn text-gray-600 hover:text-emeraldDark font-medium text-[11px] py-2 px-2 rounded-lg transition">
                                Relawan Lapangan
                            </button>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">
                                Email atau ID Petugas
                            </label>
                            <input type="text" name="email" required placeholder="contoh: petugas.candipuro@resculuma.id"
                                class="w-full bg-[#f4f6f5] border border-gray-200/90 rounded-xl px-4 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-[#0c5c46] focus:bg-white transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">
                                Kata Sandi
                            </label>
                            <input type="password" name="password" required placeholder="Masukkan kata sandi"
                                class="w-full bg-[#f4f6f5] border border-gray-200/90 rounded-xl px-4 py-2.5 text-xs text-emeraldDark placeholder-gray-400 focus:outline-none focus:border-[#0c5c46] focus:bg-white transition">
                        </div>

                        <div class="flex items-center justify-between text-[11px] pt-0.5">
                            <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                                <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-gray-300 text-[#0c5c46] focus:ring-0">
                                <span>Ingat sesi di perangkat ini</span>
                            </label>
                            <a href="#" class="font-semibold text-[#0c5c46] hover:underline">
                                Lupa akses?
                            </a>
                        </div>

                        <button type="submit" class="w-full bg-forestBtn hover:bg-[#094937] text-white font-semibold text-xs sm:text-sm py-3 px-5 rounded-xl flex items-center justify-between transition shadow-sm">
                            <span></span>
                            <span>Masuk ke Dashboard</span>
                            <span>→</span>
                        </button>

                        <a href="{{ route('peta.distribusi') }}" class="w-full block text-center bg-white hover:bg-gray-50 border border-gray-200 text-emeraldDark font-semibold text-xs py-3 px-4 rounded-xl transition">
                            Lanjutkan Mode Tamu (Pantau Publik)
                        </a>
                    </form>
                </div>
            </div>
        </main>

        <!-- TAMPILAN AWAL SISTEM -->
        <section class="pt-3 pb-1">
            <div class="flex items-center justify-between mb-3.5">
                <h3 class="text-xs sm:text-sm font-semibold text-white">Tampilan Awal Sistem</h3>
                <span class="text-[10px] font-semibold tracking-widest text-gray-200/80 uppercase">
                    01 — 03 / RESCULUMA
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- 01: Peta & Distribusi -->
                <a href="{{ route('peta.distribusi') }}" class="group bg-white hover:bg-gray-50 text-emeraldDark rounded-2xl p-5 sm:p-6 transition flex flex-col justify-between min-h-[132px] shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-gray-400">01</span>
                        <span class="text-sm text-gray-700 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition">↗</span>
                    </div>
                    <div class="mt-5">
                        <h4 class="font-bold text-sm sm:text-base text-emeraldDark">Peta & Distribusi</h4>
                        <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">
                            Pemetaan posko, status stok, dan redistribusi logistik.
                        </p>
                    </div>
                </a>

                <!-- 02: Input Lapangan -->
                <a href="{{ route('input.lapangan') }}" class="group bg-gradient-to-br from-[#0e4a38] to-[#082c21] hover:from-[#125943] hover:to-[#0a3629] border border-white/15 text-white rounded-2xl p-5 sm:p-6 transition flex flex-col justify-between min-h-[132px] shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-gray-300">02</span>
                        <span class="text-sm text-gray-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition">↗</span>
                    </div>
                    <div class="mt-5">
                        <h4 class="font-bold text-sm sm:text-base text-white">Input Lapangan</h4>
                        <p class="text-[11px] text-gray-200/85 mt-1 leading-relaxed">
                            Catat pengungsi rentan, stok posko, dan antrean offline.
                        </p>
                    </div>
                </a>

                <!-- 03: Transparansi & Posko Swadaya -->
                <a href="{{ route('transparansi.posko') }}" class="group bg-white hover:bg-gray-50 text-emeraldDark rounded-2xl p-5 sm:p-6 transition flex flex-col justify-between min-h-[132px] shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-gray-400">03</span>
                        <span class="text-sm text-gray-700 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition">↗</span>
                    </div>
                    <div class="mt-5">
                        <h4 class="font-bold text-sm sm:text-base text-emeraldDark">Transparansi & Posko Swadaya</h4>
                        <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">
                            Buku besar donasi terbuka dan verifikasi posko mandiri.
                        </p>
                    </div>
                </a>
            </div>
        </section>

    </div>

    <script>
        function pilihRole(button, roleName) {
            document.getElementById('selected-role').value = roleName;
            const buttons = document.querySelectorAll('.role-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-limeAccent', 'text-emeraldDark', 'font-semibold', 'shadow-xs');
                btn.classList.add('text-gray-600', 'font-medium');
            });
            button.classList.remove('text-gray-600', 'font-medium');
            button.classList.add('bg-limeAccent', 'text-emeraldDark', 'font-semibold', 'shadow-xs');
        }
    </script>
</body>
</html>
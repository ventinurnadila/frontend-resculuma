<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Koordinasi Cepat di Lereng Semeru</title>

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
                        charcoalBtn: '#232322',
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-white text-white font-sans antialiased relative overflow-x-hidden flex flex-col justify-between">

    <div aria-hidden="true" class="fixed inset-0 -z-10 overflow-hidden">
        <img src="{{ asset('images/semeru.jpg') }}" alt="Gunung Semeru" class="w-full h-full object-cover object-center scale-[1.02]">
        <div class="absolute inset-0 bg-gradient-to-b from-[#633c29]/65 via-[#a85b32]/45 to-white"></div>
        <div class="absolute inset-x-0 bottom-0 h-52 bg-gradient-to-t from-white via-white/85 to-transparent"></div>
    </div>

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12 flex flex-col justify-between min-h-screen">

        <header class="flex items-center justify-between bg-white/15 backdrop-blur-md border border-white/25 rounded-full px-5 sm:px-6 py-2.5 shadow-sm">
            <a href="{{ route('home') }}" class="text-base sm:text-lg font-bold tracking-tight text-white">
                RescuLuma
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ route('peta.distribusi') }}" class="flex items-center gap-1.5 bg-[#e1251b] hover:bg-[#c81e15] text-white font-semibold text-xs px-4 sm:px-5 py-2 rounded-full transition shadow-xs">
                    <span>Lapor Darurat</span>
                    <span class="text-xs leading-none">↗</span>
                </a>

                <a href="{{ route('login.petugas') }}" class="flex items-center gap-1.5 bg-gradient-to-r from-[#f49b52] to-[#f8d3a6] hover:brightness-95 text-inkDark font-semibold text-xs px-4 sm:px-5 py-2 rounded-full transition shadow-xs">
                    <span>Masuk Petugas</span>
                    <span class="text-xs leading-none">↗</span>
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center py-10">
            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                <div class="lg:col-span-7 space-y-3">
                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.16] tracking-tight text-white drop-shadow-xs">
                        Koordinasi Cepat di Lereng <br>
                        Semeru
                    </h1>

                    <p class="text-xs sm:text-sm text-white/90 max-w-lg leading-relaxed">
                        Lihat peta, data logistik posko, dan kirim laporan warga.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white text-inkDark rounded-3xl p-6 sm:p-8 shadow-xl border border-stone-200/80">
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-stone-400">
                            AKSES PUBLIK
                        </span>

                        <h2 class="text-xl sm:text-2xl font-bold text-inkDark mt-1.5 tracking-tight">
                            Selamat Datang di RescuLuma
                        </h2>

                        <p class="text-xs text-stone-500 mt-1">
                            Terbuka untuk umum, tanpa perlu masuk atau membuat akun.
                        </p>

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('peta.distribusi') }}" class="w-full bg-charcoalBtn hover:bg-black text-white font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl flex items-center justify-between transition shadow-xs">
                                <span></span>
                                <span>Lihat Peta & Data Posko</span>
                                <span>→</span>
                            </a>

                            <a href="{{ route('transparansi.posko') }}" class="w-full block text-center bg-white hover:bg-stone-50 border border-stone-200 text-inkDark font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl transition">
                                Buat Laporan Warga
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <div class="h-4"></div>

    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Login Admin Posko & Super Admin</title>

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
        <img src="{{ asset('images/semeru.jpg') }}" alt="Lereng Gunung Semeru" class="w-full h-full object-cover object-center opacity-40 scale-[1.02]">
        <div class="absolute inset-0 bg-gradient-to-br from-[#07261d]/92 via-[#0f3f31]/80 to-[#164b42]/88"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col justify-between min-h-screen">

        <!-- NAVBAR -->
        <header class="flex items-center justify-between bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-5 sm:px-6 py-2.5 shadow-lg">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">
                RescuLuma
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('home') }}" class="bg-white/10 hover:bg-white/15 border border-white/15 text-gray-100 text-xs font-medium px-4 py-2 rounded-full transition">
                    ← Kembali ke Publik / Tamu
                </a>
            </div>
        </header>

        <!-- KARTU LOGIN KHUSUS ADMIN POSKO & SUPER ADMIN -->
        <main class="my-auto py-8 flex items-center justify-center">
            <div class="w-full max-w-md bg-white text-emeraldDark rounded-3xl p-6 sm:p-8 shadow-2xl border border-white/40">
                <span class="text-[10px] font-bold uppercase tracking-widest text-[#126b52]">
                    PORTAL PETUGAS & OTORITAS
                </span>
                <h1 class="text-2xl font-bold text-emeraldDark mt-1">
                    Masuk ke Pusat Kendali
                </h1>
                <p class="text-[11px] text-gray-500 mt-1">
                    Khusus akun Admin Posko dan Super Admin / BPBD.
                </p>

                <form action="{{ route('login.petugas.proses') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="role" id="selected-role" value="Admin Posko">

                    <!-- Pilihan Peran Petugas -->
                    <div class="grid grid-cols-2 gap-1.5 bg-[#f3f5f4] p-1 rounded-xl border border-gray-200/80">
                        <button type="button" onclick="pilihRole(this, 'Admin Posko')" class="role-btn bg-limeAccent text-emeraldDark font-semibold text-xs py-2 px-3 rounded-lg transition shadow-xs">
                            Admin Posko
                        </button>
                        <button type="button" onclick="pilihRole(this, 'Super Admin / BPBD')" class="role-btn text-gray-600 hover:text-emeraldDark font-medium text-xs py-2 px-3 rounded-lg transition">
                            Super Admin
                        </button>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-emeraldDark mb-1.5">
                            Email atau ID Petugas
                        </label>
                        <input type="text" name="email" required placeholder="contoh: admin.candipuro@resculuma.id"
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
                </form>
            </div>
        </main>

        <footer class="text-center text-[11px] text-gray-300/80">
            RescuLuma • Kab. Lumajang • PBL PBO
        </footer>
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
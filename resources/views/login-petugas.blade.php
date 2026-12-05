<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescuLuma — Masuk Petugas</title>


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
                        orangeSoft: '#f6ad63',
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

            <a href="{{ route('home') }}" class="flex items-center gap-1.5 bg-gradient-to-r from-[#f49b52] to-[#f8d3a6] hover:brightness-95 text-inkDark font-semibold text-xs px-4 sm:px-5 py-2 rounded-full transition shadow-xs">
                <span>Akses Publik</span>
                <span class="text-xs leading-none">↗</span>
            </a>
        </header>

        <main class="flex-1 flex items-center py-10">
            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                <div class="lg:col-span-7 space-y-3">
                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.16] tracking-tight text-white drop-shadow-xs">
                        Ruang Kerja Petugas <br>
                        RescuLuma
                    </h1>

                    <p class="text-xs sm:text-sm text-white/90 max-w-lg leading-relaxed">
                        Kelola stok posko, redistribusi logistik, dan verifikasi posko swadaya.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white text-inkDark rounded-3xl p-6 sm:p-8 shadow-xl border border-stone-200/80">
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-stone-400">
                            AKSES PETUGAS
                        </span>

                        <h2 class="text-xl sm:text-2xl font-bold text-inkDark mt-1.5 tracking-tight">
                            Masuk Petugas
                        </h2>

                        <p class="text-xs text-stone-500 mt-1">
                            Khusus Admin Posko dan Super Admin.
                        </p>

                        <form action="{{ route('login.petugas.proses') }}" method="POST" class="mt-5 space-y-4">
                            @csrf
                            <input type="hidden" name="role" id="selected-role" value="Admin Posko">

                            <div class="grid grid-cols-2 gap-1 bg-[#f7f5f2] p-1 rounded-xl border border-stone-200/70">
                                <button type="button" onclick="pilihRole(this, 'Admin Posko', 'admin.pronojowo@resculuma.id')"
                                    class="role-btn bg-orangeSoft text-inkDark font-semibold text-xs py-2 px-3 rounded-lg transition shadow-2xs">
                                    Admin Posko
                                </button>
                                <button type="button" onclick="pilihRole(this, 'Super Admin', 'superadmin.bpbd@resculuma.id')"
                                    class="role-btn text-stone-600 hover:text-inkDark font-medium text-xs py-2 px-3 rounded-lg transition">
                                    Super Admin
                                </button>
                            </div>

                            <div>
                                <label for="id-petugas" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                    ID Petugas
                                </label>
                                <input id="id-petugas" type="text" name="email" required
                                    placeholder="admin.pronojowo@resculuma.id"
                                    class="w-full bg-[#f8f7f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-stone-400 focus:bg-white transition">
                            </div>

                            <div>
                                <label for="kata-sandi" class="block text-[11px] font-semibold text-inkDark mb-1.5">
                                    Kata Sandi
                                </label>
                                <input id="kata-sandi" type="password" name="password" required
                                    placeholder="Masukkan kata sandi"
                                    class="w-full bg-[#f8f7f5] border border-stone-200/90 rounded-xl px-4 py-2.5 text-xs text-inkDark placeholder-stone-400 focus:outline-none focus:border-stone-400 focus:bg-white transition">
                            </div>

                            <div class="flex justify-end pt-0.5">
                                <a href="#" onclick="alert('Hubungi koordinator BPBD Kabupaten Lumajang untuk reset kredensial petugas.'); return false;"
                                    class="text-[11px] font-medium text-stone-600 hover:text-inkDark transition">
                                    Lupa akses?
                                </a>
                            </div>

                            <button type="submit" class="w-full bg-charcoalBtn hover:bg-black text-white font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl flex items-center justify-between transition shadow-xs">
                                <span></span>
                                <span>Masuk ke Dashboard</span>
                                <span>→</span>
                            </button>

                            <a href="{{ route('home') }}" class="w-full block text-center bg-white hover:bg-stone-50 border border-stone-200 text-inkDark font-semibold text-xs sm:text-sm py-3.5 px-5 rounded-xl transition">
                                Kembali ke Akses Publik
                            </a>
                        </form>
                    </div>
                </div>

            </div>
        </main>

        <div class="h-4"></div>

    </div>

    <script>
        function pilihRole(button, roleName, placeholderEmail) {
            document.getElementById('selected-role').value = roleName;
            document.getElementById('id-petugas').placeholder = placeholderEmail;

            document.querySelectorAll('.role-btn').forEach(btn => {
                btn.classList.remove('bg-orangeSoft', 'text-inkDark', 'font-semibold', 'shadow-2xs');
                btn.classList.add('text-stone-600', 'font-medium');
            });

            button.classList.remove('text-stone-600', 'font-medium');
            button.classList.add('bg-orangeSoft', 'text-inkDark', 'font-semibold', 'shadow-2xs');
        }
    </script>
</body>
</html>
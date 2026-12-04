<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'RESCULUMA - Pusat Kendali Logistik')</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: linear-gradient(180deg, #0b1938 0%, #3a5778 55%, #163052 100%);
    }
  </style>
  @stack('styles')
</head>
<body class="text-gray-100 min-h-screen">

  <!-- ================= NAVBAR ================= -->
  <header class="max-w-7xl mx-auto px-4 sm:px-6 py-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <!-- Logo & Status -->
    <div class="flex flex-col gap-2.5">
      <a href="{{ url('/') }}" class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-blue-600/30 border border-blue-400/30 flex items-center justify-center text-amber-400 shadow-inner">
          <i class="fa-solid fa-shield-halved text-2xl"></i>
        </div>
        <div>
          <h1 class="text-xl font-extrabold tracking-wider text-amber-400 leading-none">RESCULUMA</h1>
          <p class="text-[10px] text-blue-200/70 uppercase tracking-widest mt-1">Tata Kelola Bencana Lumajang</p>
        </div>
      </a>

      <!-- Badges Status -->
      <div class="flex flex-wrap gap-2 text-xs font-semibold">
        <button type="button" id="btn-status-online" class="bg-emerald-200 text-emerald-950 px-3 py-1 rounded-md shadow-sm flex items-center gap-1.5 transition hover:opacity-90">
          <span class="w-2 h-2 bg-emerald-600 rounded-full animate-pulse"></span>
          Online - Sinkron
        </button>
        <button type="button" id="btn-blank-spot" class="bg-blue-200 text-blue-950 px-3 py-1 rounded-md shadow-sm transition hover:bg-white">
          Simulasi Blank Spot
        </button>
      </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex flex-wrap gap-2.5">
      <a href="{{ route('dashboard') }}" class="px-4 py-2 text-xs sm:text-sm font-medium bg-white/10 hover:bg-white/20 text-white border border-white/15 rounded-lg backdrop-blur-sm transition">
        Dashboard
      </a>
      <a href="{{ route('peta.distribusi') }}" class="px-4 py-2 text-xs sm:text-sm font-medium bg-white/10 hover:bg-white/20 text-white border border-white/15 rounded-lg backdrop-blur-sm transition">
        Peta & Distribusi
      </a>
      <a href="{{ route('input.lapangan') }}" class="px-4 py-2 text-xs sm:text-sm font-medium bg-white/10 hover:bg-white/20 text-white border border-white/15 rounded-lg backdrop-blur-sm transition">
        Input Lapangan
      </a>
      <a href="{{ route('transparansi') }}" class="px-4 py-2 text-xs sm:text-sm font-medium bg-white/10 hover:bg-white/20 text-white border border-white/15 rounded-lg backdrop-blur-sm transition">
        Transparansi & Posko Swadaya
      </a>
    </nav>
  </header>

  <!-- ================= KONTEN DINAMIS ================= -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 pb-12 space-y-6">
    @yield('content')
  </main>

  <script>
    const btnOnline = document.getElementById('btn-status-online');
    const btnBlankSpot = document.getElementById('btn-blank-spot');

    function updateStatusNetworkUI() {
      const isOffline = localStorage.getItem('resculuma_offline') === 'true';
      if (!btnOnline || !btnBlankSpot) return;

      if (isOffline) {
        btnOnline.innerHTML = '<span class="w-2 h-2 bg-amber-600 rounded-full"></span> Offline - Blank Spot';
        btnOnline.className = 'bg-amber-200 text-amber-950 px-3 py-1 rounded-md shadow-sm flex items-center gap-1.5 transition font-bold';
        btnBlankSpot.textContent = 'Kembali Online';
        btnBlankSpot.className = 'bg-rose-500 text-white px-3 py-1 rounded-md shadow-sm transition font-bold';
      } else {
        btnOnline.innerHTML = '<span class="w-2 h-2 bg-emerald-600 rounded-full animate-pulse"></span> Online - Sinkron';
        btnOnline.className = 'bg-emerald-200 text-emerald-950 px-3 py-1 rounded-md shadow-sm flex items-center gap-1.5 transition hover:opacity-90';
        btnBlankSpot.textContent = 'Simulasi Blank Spot';
        btnBlankSpot.className = 'bg-blue-200 text-blue-950 px-3 py-1 rounded-md shadow-sm transition hover:bg-white';
      }
    }

    if (btnBlankSpot) {
      btnBlankSpot.addEventListener('click', () => {
        const current = localStorage.getItem('resculuma_offline') === 'true';
        localStorage.setItem('resculuma_offline', (!current).toString());
        updateStatusNetworkUI();
        if (!current === false && typeof sinkronkanSekarang === 'function') {
          sinkronkanSekarang();
        }
      });
    }

    if (btnOnline) {
      btnOnline.addEventListener('click', () => {
        localStorage.setItem('resculuma_offline', 'false');
        updateStatusNetworkUI();
        if (typeof sinkronkanSekarang === 'function') {
          sinkronkanSekarang();
        }
      });
    }

    updateStatusNetworkUI();
  </script>

  @stack('scripts')
</body>
</html>
@extends('layouts.app')

@section('title', 'Dashboard Kendali - RESCULUMA')

@section('content')
  <!-- HERO BANNER -->
  <section class="bg-[#132347]/90 border border-blue-400/20 rounded-2xl p-6 lg:p-8 shadow-xl flex flex-col lg:flex-row gap-6 justify-between items-stretch">
    <!-- Sisi Kiri -->
    <div class="space-y-4 max-w-3xl">
      <div class="flex flex-wrap items-center gap-2.5">
        <span class="bg-gray-200 text-gray-900 text-xs font-bold px-3 py-1 rounded-md">
          Siaga Darurat - Kab. Lumajang
        </span>
        <span class="text-blue-200 text-xs font-medium">
          Erupsi Gunung Semeru - Lahar Dingin - Longsor
        </span>
      </div>
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-tight">
        Pusat Kendali Logistik & Transparansi Kebencanaan Berbasis Data Real-Time
      </h2>
      <p class="text-sm text-blue-100/80 leading-relaxed">
        Mengatasi ketimpangan stok antar-posko di lereng Semeru dan aliran sungai Lumajang, memetakan kebutuhan kelompok rentan (lansia, balita, ibu hamil), serta menjaga pencatatan tetap berjalan saat jaringan terganggu (offline-first).
      </p>
    </div>

    <!-- Sisi Kanan: Panel BPBD -->
    <div class="bg-[#1b2f59] rounded-xl p-5 lg:w-96 flex flex-col justify-between border border-blue-400/20">
      <div class="space-y-3.5 mb-5">
        <div class="flex justify-between items-center text-xs sm:text-sm">
          <span class="text-blue-200 font-medium">Status Pembaruan BPBD</span>
          <span class="text-emerald-400 font-bold">{{ $lastUpdate ?? 'Terbaru - Baru Saja' }}</span>
        </div>
        <div class="h-px bg-blue-400/20"></div>
        <div class="flex justify-between items-center text-xs sm:text-sm">
          <span class="text-blue-200 font-medium">Ketimpangan Stok Aktif</span>
          <span class="text-rose-400 font-bold">{{ $poskoKritis ?? 2 }} Posko Kritis</span>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-2.5">
        <a href="#" class="bg-white hover:bg-gray-100 text-[#0b1938] font-bold text-xs py-2.5 px-3 rounded-lg transition shadow-sm text-center">
          Keseimbangan Stok
        </a>
        <a href="#" class="bg-blue-500 hover:bg-blue-400 text-white font-bold text-xs py-2.5 px-3 rounded-lg transition shadow-sm text-center">
          Catat Data Posko
        </a>
      </div>
    </div>
  </section>

  <!-- GRID 4 KARTU DATA -->
  <section class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Kartu 1: Posko Aktif Terpantau -->
    <div class="bg-[#f1f5f9] text-gray-900 rounded-2xl p-6 shadow-md flex flex-col justify-between">
      <div>
        <div class="flex justify-between items-start mb-4">
          <h3 class="font-bold text-gray-900 text-base">Posko Aktif Terpantau</h3>
          <div class="w-9 h-9 rounded-lg bg-gray-200/80 text-gray-900 flex items-center justify-center">
            <i class="fa-solid fa-house-chimney text-lg"></i>
          </div>
        </div>
        <div class="flex items-baseline gap-2 mb-3">
          <span class="text-4xl font-extrabold text-gray-950">{{ $totalPosko ?? 5 }}</span>
          <span class="text-sm font-medium text-gray-700">posko utama Lumajang</span>
        </div>
      </div>
      <p class="text-xs sm:text-sm text-gray-700 pt-2">
        {{ $daftarKecamatan ?? 'Pronojiwo, Candipuro, Pasrujambe, Tempursari & Sumberwuluh' }}
      </p>
    </div>

    <!-- Kartu 2: Pengungsi & Kelompok Rentan -->
    <div class="bg-[#f1f5f9] text-gray-900 rounded-2xl p-6 shadow-md flex flex-col justify-between">
      <div>
        <div class="flex justify-between items-start mb-4">
          <h3 class="font-bold text-gray-900 text-base">Pengungsi & Kelompok Rentan</h3>
          <div class="w-9 h-9 rounded-lg bg-gray-200/80 text-gray-900 flex items-center justify-center">
            <i class="fa-solid fa-user text-lg"></i>
          </div>
        </div>
        <div class="flex items-baseline gap-2 mb-4">
          <span class="text-4xl font-extrabold text-gray-950">{{ $totalPengungsi ?? 331 }}</span>
          <span class="text-sm font-medium text-gray-700">jiwa mengungsi</span>
        </div>
      </div>
      <div class="flex flex-wrap gap-2">
        <span class="bg-gray-200/90 text-gray-800 text-xs font-semibold px-3 py-1 rounded border border-gray-300">
          Lansia : {{ $jumlahLansia ?? 184 }}
        </span>
        <span class="bg-gray-200/90 text-gray-800 text-xs font-semibold px-3 py-1 rounded border border-gray-300">
          Bumil : {{ $jumlahBumil ?? 46 }}
        </span>
        <span class="bg-gray-200/90 text-gray-800 text-xs font-semibold px-3 py-1 rounded border border-gray-300">
          Balita : {{ $jumlahBalita ?? 101 }}
        </span>
      </div>
    </div>

    <!-- Kartu 3: Ketimpangan Stok -->
    <div class="bg-[#f1f5f9] text-gray-900 rounded-2xl p-6 shadow-md flex flex-col justify-between">
      <div>
        <div class="flex justify-between items-start mb-3">
          <h3 class="font-bold text-gray-900 text-base">Ketimpangan Stok</h3>
          <div class="w-9 h-9 rounded-lg bg-gray-200/80 text-gray-900 flex items-center justify-center">
            <i class="fa-solid fa-triangle-exclamation text-lg"></i>
          </div>
        </div>
        <div class="space-y-1 mb-3">
          <div class="flex items-baseline gap-2">
            <span class="text-3xl font-extrabold text-gray-950">{{ $stokDefisit ?? 2 }}</span>
            <span class="text-sm font-medium text-gray-700">Defisit</span>
          </div>
          <div class="flex items-baseline gap-2">
            <span class="text-3xl font-extrabold text-gray-950">{{ $stokSurplus ?? 2 }}</span>
            <span class="text-sm font-medium text-gray-700">Surplus</span>
          </div>
        </div>
      </div>
      <p class="text-xs sm:text-sm text-gray-700">
        Prioritas: {{ $poskoPrioritas ?? 'Pronojiwo, Tempursari' }}
      </p>
    </div>

    <!-- Kartu 4: Transparansi Donasi -->
    <div class="bg-[#f1f5f9] text-gray-900 rounded-2xl p-6 shadow-md flex flex-col justify-between">
      <div>
        <div class="flex justify-between items-start mb-4">
          <h3 class="font-bold text-gray-900 text-base">Transparansi Donasi</h3>
          <div class="w-9 h-9 rounded-lg bg-gray-200/80 text-gray-900 flex items-center justify-center">
            <i class="fa-regular fa-circle-check text-lg"></i>
          </div>
        </div>
        <div class="flex items-baseline gap-2 mb-3">
          <span class="text-4xl font-extrabold text-gray-950">{{ $persentaseDonasi ?? 74 }}%</span>
          <span class="text-sm font-medium text-gray-700">tersalurkan terverifikasi</span>
        </div>
      </div>
      <p class="text-xs sm:text-sm font-medium text-gray-700">
        Rp {{ number_format($donasiTersalurkan ?? 51500000, 0, ',', '.') }} / Rp {{ number_format($totalDonasi ?? 69500000, 0, ',', '.') }}
      </p>
    </div>

  </section>
@endsection
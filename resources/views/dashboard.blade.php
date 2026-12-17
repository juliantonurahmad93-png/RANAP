<!DOCTYPE html><html lang="id" style=""><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><title>Dashboard - PUSDIG Puskesmas Rawajitu Timur</title>@include('partials.meta-tags', ['title' => 'Dashboard'])<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}} [x-cloak]{display:none!important;} .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #00685f #f1f5f9; } .custom-scrollbar::-webkit-scrollbar { width: 8px; display: block !important; } .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; } .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #00685f; border-radius: 8px; } .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #0f766e; }</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "surface-container-high": "#e2e7ff", "background": "#faf8ff", "surface-container-highest": "#dae2fd", "surface-dim": "#d2d9f4", "inverse-on-surface": "#eef0ff", "secondary-fixed-dim": "#80d5cb", "on-secondary-fixed": "#00201d", "on-background": "#131b2e", "surface-variant": "#dae2fd", "tertiary-fixed-dim": "#4fdbc8", "on-primary-fixed-variant": "#005049", "outline": "#6d7a77", "surface-container": "#eaedff", "on-tertiary": "#ffffff", "on-secondary-fixed-variant": "#00504a", "on-secondary-container": "#006f67", "outline-variant": "#bcc9c6", "on-primary-fixed": "#00201d", "on-tertiary-container": "#f4fffb", "error": "#ba1a1a", "primary": "#00685f", "tertiary-container": "#008376", "on-tertiary-fixed-variant": "#005048", "on-tertiary-fixed": "#00201c", "surface-tint": "#006a61", "on-surface": "#131b2e", "on-primary-container": "#f4fffc", "surface": "#faf8ff", "on-error-container": "#93000a", "secondary": "#006a63", "tertiary-fixed": "#71f8e4", "primary-fixed": "#89f5e7", "on-surface-variant": "#3d4947", "surface-container-lowest": "#ffffff", "error-container": "#ffdad6", "on-primary": "#ffffff", "on-secondary": "#ffffff", "inverse-primary": "#6bd8cb", "inverse-surface": "#283044", "on-error": "#ffffff", "secondary-fixed": "#9cf2e8", "primary-container": "#008378", "secondary-container": "#99efe5", "surface-bright": "#faf8ff", "primary-fixed-dim": "#6bd8cb", "tertiary": "#00685d", "surface-container-low": "#f2f3ff" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "space-xl": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-md": "1rem", "margin-lg": "2rem", "gutter-lg": "1.5rem" }, "fontFamily": { "headline-xl": [ "Plus Jakarta Sans" ], "label-sm": [ "Inter" ], "label-lg": [ "Inter" ], "label-md": [ "Inter" ], "body-lg": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ] }, "fontSize": { "headline-xl": [ "2rem", { "lineHeight": "2.5rem", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-sm": [ "0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "700" } ], "label-lg": [ "0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "600" } ], "label-md": [ "0.75rem", { "lineHeight": "1.0rem", "letterSpacing": "0.02em", "fontWeight": "600" } ], "body-lg": [ "1rem", { "lineHeight": "1.5rem", "fontWeight": "400" } ], "headline-md": [ "1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "headline-sm": [ "1.125rem", { "lineHeight": "1.5rem", "letterSpacing": "0", "fontWeight": "600" } ], "body-sm": [ "0.75rem", { "lineHeight": "1.125rem", "fontWeight": "400" } ], "body-md": [ "0.875rem", { "lineHeight": "1.375rem", "fontWeight": "400" } ], "headline-lg": [ "1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "700" } ] } } } };</script></head>
<body class="bg-[#F0FDFA] font-body-md text-on-surface antialiased" x-data="{ sidebarOpen: false }">

@include('partials.sidebar')

<div class="lg:pl-64">
  <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
    {{-- Mobile hamburger --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
      <span class="material-symbols-outlined text-[22px]">menu</span>
    </button>
    <div class="flex-1 max-w-lg">
      <div class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Fitur / Alur Pelayanan PUSDIG... [Ctrl+K]" type="text">
      </div>
    </div>
    <div class="flex items-center gap-space-md">
      <div class="hidden xl:flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold">
          <span class="material-symbols-outlined text-[14px]">verified</span>SatuSehat Terhubung
        </span>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold">
          <span class="material-symbols-outlined text-[14px]">sync</span>SIMPUS Terhubung
        </span>
      </div>
      <div class="hidden lg:flex items-center gap-1 text-on-surface-variant font-label-md text-label-md bg-surface-container-low px-2.5 py-1 rounded-lg">
        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
        <span>Hari ini, {{ now()->translatedFormat('d F Y') }}</span>
      </div>
      <button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
        <span class="material-symbols-outlined text-[22px]">notifications</span>
        <span class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error text-on-error font-label-sm text-[10px] font-bold leading-none">5</span>
      </button>

    </div>
  </header>

  <main class="w-full pt-24 min-h-screen bg-[#F0FDFA] px-3 sm:px-4 lg:px-gutter-lg py-margin-md">
    <div class="flex flex-col w-full space-y-margin-lg">

      {{-- Page Header --}}
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-1">
            <span class="text-primary font-semibold">PUSDIG Puskesmas</span>
            <span>•</span>
            <span class="text-on-surface-variant">Panduan Alur Sistem Terpadu</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Dashboard & Panduan Alur Aplikasi</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Petunjuk visual dan alur penggunaan sistem dari pendaftaran hingga transaksi kasir selesai.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
          <a href="{{ route('pendaftaran.index') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
            <span class="material-symbols-outlined text-lg">person_add</span>
            <span>+ Registrasi Pasien Baru</span>
          </a>
        </div>
      </div>

      {{-- HERO BANNER INFOGRAFIS --}}
      <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#005048] via-[#00685f] to-[#0f766e] text-white p-4 sm:p-6 lg:p-8 shadow-md">
        <div class="absolute -right-10 -bottom-10 opacity-15 pointer-events-none">
          <span class="material-symbols-outlined text-[300px]">local_hospital</span>
        </div>
        <div class="relative z-10 max-w-3xl space-y-3">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-label-sm font-label-sm font-semibold text-teal-100">
            <span class="material-symbols-outlined text-sm text-teal-300">auto_awesome</span>
            <span>Alur Operasional Terstandarisasi Kemenkes</span>
          </div>
          <h2 class="text-headline-xl font-headline-xl text-white tracking-tight">
            Alur Pelayanan Pasien Digital PUSDIG
          </h2>
          <p class="text-body-md font-body-md text-teal-100 leading-relaxed">
            Sistem terintegrasi untuk mempermudah pendaftaran pasien, pencatatan rekam medis poliklinik, resep farmasi, serta transaksi pembayaran kasir terpadu dalam satu aplikasi.
          </p>
        </div>
      </div>

      {{-- INFOGRAFIS WORKFLOW TIMELINE (5 STEPS) --}}
      <div class="flex flex-col space-y-3">
        <h3 class="text-headline-sm font-headline-sm text-on-surface font-bold">5 Langkah Alur Pelayanan Pasien</h3>
        <p class="text-body-sm font-body-sm text-on-surface-variant">Klik tombol pada masing-masing langkah untuk langsung membuka menu kerja yang bersangkutan.</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 pt-2">
          
          {{-- Step 1 --}}
          <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/40 shadow-sm hover:shadow-md hover:border-primary transition-all flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-teal-500/10 rounded-bl-xl flex items-center justify-center text-primary font-bold text-label-md">01</div>
            <div class="space-y-3">
              <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">how_to_reg</span>
              </div>
              <div>
                <span class="text-label-sm font-label-sm font-bold text-primary uppercase">Langkah 1</span>
                <h4 class="text-headline-sm font-headline-sm text-on-surface font-bold mt-0.5">Pendaftaran Pasien</h4>
              </div>
              <p class="text-body-sm font-body-sm text-on-surface-variant leading-relaxed">
                Registrasi Pasien Baru atau cari NIK Pasien Lama. Pilih Poli Tujuan untuk menerbitkan Nomor Antrean.
              </p>
            </div>
            <div class="pt-4 border-t border-outline-variant/30 mt-4">
              <a href="{{ route('pendaftaran.index') }}" class="w-full px-3 py-2 bg-surface-container-low text-primary rounded-lg text-label-md font-label-md font-bold hover:bg-primary hover:text-white transition-colors flex items-center justify-between">
                <span>Pendaftaran</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
              </a>
            </div>
          </div>

          {{-- Step 2 --}}
          <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/40 shadow-sm hover:shadow-md hover:border-primary transition-all flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-blue-500/10 rounded-bl-xl flex items-center justify-center text-blue-600 font-bold text-label-md">02</div>
            <div class="space-y-3">
              <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">manage_accounts</span>
              </div>
              <div>
                <span class="text-label-sm font-label-sm font-bold text-blue-600 uppercase">Langkah 2</span>
                <h4 class="text-headline-sm font-headline-sm text-on-surface font-bold mt-0.5">Data Pasien</h4>
              </div>
              <p class="text-body-sm font-body-sm text-on-surface-variant leading-relaxed">
                Master database pasien & No. RM. Verifikasi identitas dan histori kunjungan pasien.
              </p>
            </div>
            <div class="pt-4 border-t border-outline-variant/30 mt-4">
              <a href="{{ route('data-pasien.index') }}" class="w-full px-3 py-2 bg-surface-container-low text-blue-600 rounded-lg text-label-md font-label-md font-bold hover:bg-blue-600 hover:text-white transition-colors flex items-center justify-between">
                <span>Data Pasien</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
              </a>
            </div>
          </div>

          {{-- Step 3 --}}
          <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/40 shadow-sm hover:shadow-md hover:border-primary transition-all flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-indigo-500/10 rounded-bl-xl flex items-center justify-center text-indigo-600 font-bold text-label-md">03</div>
            <div class="space-y-3">
              <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">medical_services</span>
              </div>
              <div>
                <span class="text-label-sm font-label-sm font-bold text-indigo-600 uppercase">Langkah 3</span>
                <h4 class="text-headline-sm font-headline-sm text-on-surface font-bold mt-0.5">Pelayanan Poliklinik</h4>
              </div>
              <p class="text-body-sm font-body-sm text-on-surface-variant leading-relaxed">
                Pelayanan medis poli (Umum, Gigi, KIA, UGD, Lab), dokter bertugas, & tarif jasa praktek poli.
              </p>
            </div>
            <div class="pt-4 border-t border-outline-variant/30 mt-4">
              <a href="{{ route('pelayanan-poliklinik.index') }}" class="w-full px-3 py-2 bg-surface-container-low text-indigo-600 rounded-lg text-label-md font-label-md font-bold hover:bg-indigo-600 hover:text-white transition-colors flex items-center justify-between">
                <span>Pelayanan Poli</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
              </a>
            </div>
          </div>

          {{-- Step 4 --}}
          <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/40 shadow-sm hover:shadow-md hover:border-primary transition-all flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-purple-500/10 rounded-bl-xl flex items-center justify-center text-purple-600 font-bold text-label-md">04</div>
            <div class="space-y-3">
              <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">prescriptions</span>
              </div>
              <div>
                <span class="text-label-sm font-label-sm font-bold text-purple-600 uppercase">Langkah 4</span>
                <h4 class="text-headline-sm font-headline-sm text-on-surface font-bold mt-0.5">Farmasi & Resep</h4>
              </div>
              <p class="text-body-sm font-body-sm text-on-surface-variant leading-relaxed">
                Input data nama obat & harga. Pengurangan stok obat terjadi otomatis saat transaksi bayar.
              </p>
            </div>
            <div class="pt-4 border-t border-outline-variant/30 mt-4">
              <a href="{{ route('farmasi.index') }}" class="w-full px-3 py-2 bg-surface-container-low text-purple-600 rounded-lg text-label-md font-label-md font-bold hover:bg-purple-600 hover:text-white transition-colors flex items-center justify-between">
                <span>Farmasi & Obat</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
              </a>
            </div>
          </div>

          {{-- Step 5 (Final Step) --}}
          <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-white/10 rounded-bl-xl flex items-center justify-center font-bold text-label-md">05</div>
            <div class="space-y-3">
              <div class="w-10 h-10 rounded-lg bg-white text-amber-600 flex items-center justify-center font-bold">
                <span class="material-symbols-outlined text-xl">point_of_sale</span>
              </div>
              <div>
                <span class="text-label-sm font-label-sm font-bold uppercase text-amber-100 bg-black/20 px-2 py-0.5 rounded">Tahap Akhir</span>
                <h4 class="text-headline-sm font-headline-sm text-white font-bold mt-1">Kasir & Pembayaran</h4>
              </div>
              <p class="text-body-sm font-body-sm text-amber-50 leading-relaxed">
                Kalkulasi poli + obat + tindakan. Saat lunas dibayar, status pasien berubah dari <strong>Diproses</strong> menjadi <strong>Selesai</strong>!
              </p>
            </div>
            <div class="pt-4 border-t border-white/20 mt-4">
              <a href="{{ route('kasir.index') }}" class="w-full px-3 py-2 bg-white text-amber-900 rounded-lg text-label-md font-label-md font-bold hover:bg-amber-50 transition-colors flex items-center justify-between shadow-sm">
                <span>Loket Kasir</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
              </a>
            </div>
          </div>

        </div>
      </div>

      {{-- INDIKATOR STATUS PERUBAHAN INFOGRAFIS --}}
      <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/40 shadow-sm space-y-4">
        <h3 class="text-headline-sm font-headline-sm text-on-surface font-bold flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-xl">label</span>
          <span>Panduan Indikator Status Pelayanan</span>
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3">
            <span class="w-3.5 h-3.5 rounded-full bg-amber-500 mt-1 shrink-0"></span>
            <div>
              <div class="font-bold text-amber-900 text-body-md font-body-md">1. Status: "Diproses" (Kuning / Amber)</div>
              <p class="text-body-sm font-body-sm text-amber-800 mt-0.5">Status ini aktif saat pasien mendaftar dan belum menyelesaikan pembayaran di loket kasir.</p>
            </div>
          </div>

          <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
            <span class="w-3.5 h-3.5 rounded-full bg-emerald-600 mt-1 shrink-0"></span>
            <div>
              <div class="font-bold text-emerald-900 text-body-md font-body-md">2. Status: "Selesai" (Hijau / Emerald)</div>
              <p class="text-body-sm font-body-sm text-emerald-800 mt-0.5">Status ini otomatis diperbarui begitu petugas Kasir memproses transaksi lunas dan mencetak nota.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>
</div>

</body>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</html>
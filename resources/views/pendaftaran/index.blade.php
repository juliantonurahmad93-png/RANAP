<!DOCTYPE html><html lang="id" style=""><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><title>Pendaftaran Pasien - PUSDIG Puskesmas Rawajitu Timur</title>@include('partials.meta-tags', ['title' => 'Pendaftaran Pasien'])<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}} [x-cloak]{display:none!important;} .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #00685f #f1f5f9; } .custom-scrollbar::-webkit-scrollbar { width: 8px; display: block !important; } .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; } .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #00685f; border-radius: 8px; } .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #0f766e; }</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "surface-container-high": "#e2e7ff", "background": "#faf8ff", "surface-container-highest": "#dae2fd", "surface-dim": "#d2d9f4", "inverse-on-surface": "#eef0ff", "secondary-fixed-dim": "#80d5cb", "on-secondary-fixed": "#00201d", "on-background": "#131b2e", "surface-variant": "#dae2fd", "tertiary-fixed-dim": "#4fdbc8", "on-primary-fixed-variant": "#005049", "outline": "#6d7a77", "surface-container": "#eaedff", "on-tertiary": "#ffffff", "on-secondary-fixed-variant": "#00504a", "on-secondary-container": "#006f67", "outline-variant": "#bcc9c6", "on-primary-fixed": "#00201d", "on-tertiary-container": "#f4fffb", "error": "#ba1a1a", "primary": "#00685f", "tertiary-container": "#008376", "on-tertiary-fixed-variant": "#005048", "on-tertiary-fixed": "#00201c", "surface-tint": "#006a61", "on-surface": "#131b2e", "on-primary-container": "#f4fffc", "surface": "#faf8ff", "on-error-container": "#93000a", "secondary": "#006a63", "tertiary-fixed": "#71f8e4", "primary-fixed": "#89f5e7", "on-surface-variant": "#3d4947", "surface-container-lowest": "#ffffff", "error-container": "#ffdad6", "on-primary": "#ffffff", "on-secondary": "#ffffff", "inverse-primary": "#6bd8cb", "inverse-surface": "#283044", "on-error": "#ffffff", "secondary-fixed": "#9cf2e8", "primary-container": "#008378", "secondary-container": "#99efe5", "surface-bright": "#faf8ff", "primary-fixed-dim": "#6bd8cb", "tertiary": "#00685d", "surface-container-low": "#f2f3ff" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "space-xl": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-md": "1rem", "margin-lg": "2rem", "gutter-lg": "1.5rem" }, "fontFamily": { "headline-xl": [ "Plus Jakarta Sans" ], "label-sm": [ "Inter" ], "label-lg": [ "Inter" ], "label-md": [ "Inter" ], "body-lg": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ] }, "fontSize": { "headline-xl": [ "2rem", { "lineHeight": "2.5rem", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-sm": [ "0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "700" } ], "label-lg": [ "0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "600" } ], "label-md": [ "0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.02em", "fontWeight": "600" } ], "body-lg": [ "1rem", { "lineHeight": "1.5rem", "fontWeight": "400" } ], "headline-md": [ "1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "headline-sm": [ "1.125rem", { "lineHeight": "1.5rem", "letterSpacing": "0", "fontWeight": "600" } ], "body-sm": [ "0.75rem", { "lineHeight": "1.125rem", "fontWeight": "400" } ], "body-md": [ "0.875rem", { "lineHeight": "1.375rem", "fontWeight": "400" } ], "headline-lg": [ "1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "700" } ] } } } };</script></head>
<body class="bg-[#F0FDFA] font-body-md text-on-surface antialiased"
      x-data="{ 
        sidebarOpen: false,
        editKunjunganModalOpen: false, 
        formAction: '', 
        editKunjungan: { poli_tujuan: '', keluhan_utama: '', jenis_kunjungan: '' },
        openEditModal(p) {
          this.editKunjungan = {
            poli_tujuan: p.poli_tujuan,
            keluhan_utama: p.keluhan_utama || '',
            jenis_kunjungan: p.jenis_kunjungan || 'Baru'
          };
          this.formAction = '{{ url('pendaftaran') }}/' + p.id;
          this.editKunjunganModalOpen = true;
        }
      }">
@include('partials.sidebar')
<div class="lg:pl-64">
<header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
{{-- Mobile hamburger --}}
<button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
  <span class="material-symbols-outlined text-[22px]">menu</span>
</button>
<div class="flex-1 max-w-lg">
<form method="GET" action="{{ route('pendaftaran.index') }}" class="relative flex items-center w-full">
<span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
<input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Pasien (No. RM, NIK, atau Nama)... [Ctrl+K]" type="text">
</form>
</div>
<div class="flex items-center gap-space-md">
<div class="hidden xl:flex items-center gap-2"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold"><span class="material-symbols-outlined text-[14px]">verified</span>SatuSehat Terhubung</span><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold"><span class="material-symbols-outlined text-[14px]">sync</span>SIMPUS Terhubung</span></div>
<div class="hidden lg:flex items-center gap-1 text-on-surface-variant font-label-md text-label-md bg-surface-container-low px-2.5 py-1 rounded-lg"><span class="material-symbols-outlined text-[16px]">calendar_today</span><span class="">Hari ini, {{ now()->translatedFormat('d F Y') }}</span></div>
<button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error text-on-error font-label-sm text-[10px] font-bold leading-none">5</span></button>

</div>
</header>
<main class="w-full pt-24 min-h-screen bg-[#F0FDFA] px-3 sm:px-4 lg:px-gutter-lg py-margin-md">
<div class="flex flex-col w-full space-y-margin-lg">


    {{-- Flash Messages --}}
    @if(session('success'))
    <div id="flash-success" class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
      <span class="material-symbols-outlined text-emerald-600">check_circle</span>
      <span class="font-label-lg text-label-lg font-semibold">{{ session('success') }}</span>
      <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-emerald-500 hover:text-emerald-700">
        <span class="material-symbols-outlined text-lg">close</span>
      </button>
    </div>
    @endif

    {{-- Page Header & Actions --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-1">
          <span class="text-primary font-semibold">Operasional Harian</span>
          <span>•</span>
          <span class="text-on-surface-variant">Loket Pendaftaran &amp; Registrasi</span>
        </div>
        <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Pendaftaran &amp; Antrean Pasien</h1>
        <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Manajemen registrasi pasien baru/lama, verifikasi NIK &amp; identitas pasien, serta pemanggilan antrean loket poliklinik.</p>
      </div>
      <div class="flex items-center gap-2.5 flex-wrap">
        {{-- Tombol Unduh Excel --}}
        <button onclick="document.getElementById('modalExportPendaftaran').classList.remove('hidden'); document.getElementById('modalExportPendaftaran').classList.add('flex')"
          class="flex items-center gap-2 px-3.5 py-2 bg-emerald-600 text-white rounded-lg text-label-md font-label-md font-semibold hover:bg-emerald-700 transition-colors shadow-sm">
          <span class="material-symbols-outlined text-lg">download</span>
          <span>Unduh Excel</span>
        </button>
        <button id="btnDaftarBaru" onclick="openModal()" class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg">person_add</span>
          <span>+ Daftarkan Pasien Baru</span>
        </button>
      </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-primary">
        <div class="flex items-center justify-between">
          <span class="text-body-sm font-body-sm text-on-surface-variant">Total Hari Ini</span>
          <span class="material-symbols-outlined text-primary text-xl">groups</span>
        </div>
        <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['total'] }}</span>
        <span class="text-body-sm font-body-sm text-on-surface-variant">Pasien terdaftar</span>
      </div>
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-amber-500">
        <div class="flex items-center justify-between">
          <span class="text-body-sm font-body-sm text-on-surface-variant">Menunggu Antrean</span>
          <span class="material-symbols-outlined text-amber-500 text-xl">hourglass_top</span>
        </div>
        <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['menunggu'] }}</span>
        <span class="text-body-sm font-body-sm text-on-surface-variant">Waktu tunggu ~8 mnt</span>
      </div>
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-blue-500">
        <div class="flex items-center justify-between">
          <span class="text-body-sm font-body-sm text-on-surface-variant">Sedang Dilayani</span>
          <span class="material-symbols-outlined text-blue-500 text-xl">medical_services</span>
        </div>
        <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['dilayani'] }}</span>
        <span class="text-body-sm font-body-sm text-on-surface-variant">Di seluruh poliklinik</span>
      </div>
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-emerald-500">
        <div class="flex items-center justify-between">
          <span class="text-body-sm font-body-sm text-on-surface-variant">Tipe Kunjungan</span>
          <span class="material-symbols-outlined text-emerald-500 text-xl">person_pin</span>
        </div>
        <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['pasien_baru'] }} <span class="text-body-md text-outline">/ {{ $stats['pasien_lama'] }}</span></span>
        <span class="text-body-sm font-body-sm text-on-surface-variant">Pasien Baru / Pasien Lama</span>
      </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm relative">
      <div class="flex overflow-x-auto border-b border-outline-variant/30 gap-0 rounded-t-xl">
        @php
          $tabs = [
            'semua' => 'Semua Poli (' . $countPerPoli['semua'] . ')',
          ];
          foreach($polikliniks as $p) {
            $tabs[$p->nama_poli] = $p->nama_poli . ' (' . ($countPerPoli[$p->nama_poli] ?? 0) . ')';
          }
        @endphp
        @foreach($tabs as $key => $label)
          <a href="{{ route('pendaftaran.index', array_merge(request()->query(), ['poli' => $key])) }}"
             class="whitespace-nowrap px-4 py-3 text-label-md font-label-md border-b-2 transition-colors
             {{ $poli === $key ? 'border-primary text-primary font-bold bg-surface-container-low' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>

      {{-- Search & Filter Row --}}
      <form method="GET" action="{{ route('pendaftaran.index') }}" class="flex flex-wrap items-center gap-3 p-4 bg-surface-container/30" id="filterForm">
        <input type="hidden" name="poli" value="{{ $poli }}">

        {{-- Search --}}
        <div class="relative flex-1 min-w-[200px]">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
          <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" placeholder="Cari No. RM, NIK, atau Nama..." type="text"/>
        </div>

        {{-- Filter Tanggal --}}
        <div class="flex items-center gap-2">
          <select id="modeTanggal" onchange="toggleDatePicker()"
            class="px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <option value="semua" {{ $tanggal === 'semua' ? 'selected' : '' }}>Semua Tanggal</option>
            <option value="spesifik" {{ $tanggal !== 'semua' ? 'selected' : '' }}>Tanggal Tertentu</option>
          </select>
          <div id="datePickerWrapper" class="{{ $tanggal !== 'semua' ? '' : 'hidden' }}">
            <input type="date" name="tanggal" id="inputTanggalFilter"
              value="{{ $tanggal !== 'semua' ? $tanggal : now()->toDateString() }}"
              class="px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
          {{-- Hidden input saat mode semua --}}
          <input type="hidden" name="tanggal" id="hiddenTanggalSemua" value="semua"
            {{ $tanggal !== 'semua' ? 'disabled' : '' }}>
        </div>

        {{-- Filter Status --}}
        <select name="status" class="px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          <option value="semua" {{ ($status ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Status</option>
          <option value="Menunggu" {{ ($status ?? '') === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
          <option value="Dipanggil" {{ ($status ?? '') === 'Dipanggil' ? 'selected' : '' }}>Dipanggil</option>
          <option value="Selesai" {{ ($status ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
          <option value="UGD" {{ ($status ?? '') === 'UGD' ? 'selected' : '' }}>UGD / Darurat</option>
        </select>

        <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-semibold hover:bg-[#0F766E] transition-colors">
          <span class="material-symbols-outlined text-lg">filter_list</span>
          <span>Filter</span>
        </button>
        <a href="{{ route('pendaftaran.index') }}" class="flex items-center gap-2 px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md hover:bg-surface-container-low transition-colors" title="Reset filter">
          <span class="material-symbols-outlined text-lg">refresh</span>
        </a>
      </form>

      <script>
      function toggleDatePicker() {
        const mode    = document.getElementById('modeTanggal').value;
        const wrapper = document.getElementById('datePickerWrapper');
        const datePicker  = document.getElementById('inputTanggalFilter');
        const hiddenSemua = document.getElementById('hiddenTanggalSemua');

        if (mode === 'spesifik') {
          wrapper.classList.remove('hidden');
          datePicker.removeAttribute('disabled');
          hiddenSemua.setAttribute('disabled', 'true');
        } else {
          wrapper.classList.add('hidden');
          datePicker.setAttribute('disabled', 'true');
          hiddenSemua.removeAttribute('disabled');
        }
      }
      </script>

      {{-- Tabel Pasien --}}
      <div class="overflow-x-auto overflow-y-auto max-h-[560px] custom-scrollbar min-h-[280px]">
        <table class="w-full text-body-sm font-body-sm">
          <thead class="sticky top-0 z-10 shadow-sm">
            <tr class="bg-[#F8FAFC] border-b border-outline-variant/40">
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">No Antrean</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">No RM</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Nama Pasien</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider hidden xl:table-cell">NIK</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Waktu</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Poli Tujuan</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Keluhan</th>
              <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/20">
            @forelse($pasien as $p)
            @php
              $isSelesai = $p->status_antrean === 'Selesai';
              $statusClass = $isSelesai 
                ? 'bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold'
                : 'bg-amber-100 text-amber-800 border border-amber-300 font-bold';
              $statusLabel = $isSelesai ? 'Selesai' : 'Diproses';
              $dotClass = $isSelesai ? 'bg-emerald-600' : 'bg-amber-600';
            @endphp
            <tr class="hover:bg-surface-container-low transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : 'bg-white' }}">
              <td class="px-4 py-3">
                <span class="font-mono font-bold text-primary text-label-md">{{ $p->no_antrian }}</span>
              </td>
              <td class="px-4 py-3 text-on-surface-variant font-mono text-label-sm">{{ $p->no_rm }}</td>
              <td class="px-4 py-3">
                <div class="font-semibold text-on-surface">{{ $p->pasien?->nama_lengkap ?? '-' }}</div>
                <div class="text-on-surface-variant text-label-sm">
                  {{ $p->pasien?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}{{ $p->pasien?->usia ? ' &bull; ' . $p->pasien->usia : '' }}
                </div>
              </td>
              <td class="px-4 py-3 text-on-surface-variant font-mono text-label-sm hidden xl:table-cell">{{ $p->pasien?->nik ?: '-' }}</td>
              {{-- Waktu Berobat --}}
              <td class="px-4 py-3">
                @if($p->waktu_berobat)
                  <div class="flex items-center gap-1 text-primary">
                    <span class="material-symbols-outlined text-[13px]">schedule</span>
                    <span class="font-mono font-bold text-label-sm">{{ $p->waktu_berobat->format('H:i') }}</span>
                  </div>
                  <div class="text-[10px] text-outline mt-0.5">{{ $p->waktu_berobat->format('d/m/Y') }}</div>
                @else
                  <span class="text-outline text-label-sm">-</span>
                @endif
              </td>
              <td class="px-4 py-3">
                <span class="px-2.5 py-1 rounded-full text-label-sm font-label-sm inline-flex items-center gap-1 {{ $statusClass }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                  {{ $statusLabel }}
                </span>
                <div class="text-[10px] text-outline font-semibold mt-0.5">{{ $p->jenis_kunjungan }}</div>
              </td>
              <td class="px-4 py-3 text-on-surface max-w-[160px]">
                <div class="truncate font-medium">{{ $p->poli_tujuan }}</div>
              </td>
              <td class="px-4 py-3 text-on-surface-variant max-w-[180px]">
                <div class="truncate text-label-sm">{{ $p->keluhan_utama ?: '-' }}</div>
              </td>
              <td class="px-4 py-3 relative">
                <div class="flex items-center gap-1.5">
                  {{-- Dropdown aksi --}}
                  <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
                      <span class="material-symbols-outlined text-lg">more_vert</span>
                    </button>
                    <div x-show="open" @click.away="open = false" x-cloak
                         class="absolute right-0 {{ $loop->last ? 'bottom-full mb-1' : 'top-full mt-1' }} w-44 bg-surface-container-lowest border border-outline-variant/60 rounded-xl shadow-xl z-50 py-1">
                      <button @click="openEditModal({{ json_encode($p) }}); open = false" type="button" class="w-full flex items-center gap-2.5 px-4 py-2 text-label-md font-label-md text-primary hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-lg">edit_note</span> Edit Kunjungan
                      </button>
                      <a href="{{ route('kasir.index', ['search' => $p->no_rm]) }}" class="w-full flex items-center gap-2.5 px-4 py-2 text-label-md font-label-md text-emerald-700 hover:bg-emerald-50 transition-colors">
                        <span class="material-symbols-outlined text-lg">payments</span> Kasir &amp; Bayar
                      </a>
                      <button onclick="window.print()" type="button" class="w-full flex items-center gap-2.5 px-4 py-2 text-label-md font-label-md text-on-surface hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-outline text-lg">print</span> Cetak Karcis
                      </button>
                      <div class="my-1 border-t border-outline-variant/30"></div>
                      <form method="POST" action="{{ route('pendaftaran.destroy', $p) }}">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Batalkan pendaftaran {{ $p->pasien?->nama_lengkap ?? $p->no_rm }}?')" class="w-full flex items-center gap-2.5 px-4 py-2 text-label-md font-label-md text-error hover:bg-error-container transition-colors">
                          <span class="material-symbols-outlined text-lg">cancel</span> Batalkan
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="px-4 py-16 text-center">
                <div class="flex flex-col items-center gap-3 text-on-surface-variant">
                  <span class="material-symbols-outlined text-5xl text-outline">person_search</span>
                  <p class="font-headline-sm text-headline-sm">Belum ada pasien terdaftar hari ini</p>
                  <p class="font-body-md text-body-md text-outline">Klik tombol <strong class="text-primary">+ Daftarkan Pasien Baru</strong> untuk memulai registrasi.</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if($pasien->hasPages())
      <div class="px-4 py-3 border-t border-outline-variant/30">
        {{ $pasien->links() }}
      </div>
      @endif

      <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant bg-surface-container/20 rounded-b-xl">
        <span>Menampilkan <strong>{{ $pasien->firstItem() ?? 0 }}-{{ $pasien->lastItem() ?? 0 }}</strong> dari <strong>{{ $pasien->total() }}</strong> antrean pendaftaran</span>
        <span class="flex items-center gap-1 text-primary font-semibold">
          <span class="material-symbols-outlined text-[15px]">verified_user</span>
          Data tersinkron SIMPUS
        </span>
      </div>
    </div>

  
</div>
</main>
</div>
{{-- ===== MODAL DAFTAR PASIEN ===== --}}
<div id="modalDaftar" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
    {{-- Modal Header --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div>
        <h2 id="modalTitle" class="text-headline-sm font-headline-sm text-on-surface font-bold">Formulir Pendaftaran Pasien</h2>
        <p id="modalSubTitle" class="text-body-sm font-body-sm text-on-surface-variant mt-0.5">Registrasi identitas pasien &amp; pendaftaran antrean poliklinik.</p>
      </div>
      <button onclick="closeModal()" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>
    {{-- Modal Body (scrollable) --}}
    <form method="POST" action="{{ route('pendaftaran.store') }}" id="formPendaftaran" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      <input type="hidden" name="no_rm" id="inputNoRm" value="">
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">

        @if($errors->any())
        <div class="p-3 mb-2 rounded-xl bg-error-container text-on-error-container border border-error/30 text-body-sm font-body-sm">
          <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        {{-- Jenis Kunjungan Radio --}}
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Jenis Kunjungan Pasien <span class="text-error">*</span></label>
          <div class="flex gap-2">
            <label class="flex-1">
              <input type="radio" name="jenis_kunjungan" value="Baru" checked onchange="switchJenisKunjungan('Baru')" class="sr-only peer">
              <div class="cursor-pointer text-center px-4 py-2.5 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">
                <span class="material-symbols-outlined text-lg align-middle">person_add</span> Pasien Baru
              </div>
            </label>
            <label class="flex-1">
              <input type="radio" name="jenis_kunjungan" value="Lama" onchange="switchJenisKunjungan('Lama')" class="sr-only peer">
              <div class="cursor-pointer text-center px-4 py-2.5 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">
                <span class="material-symbols-outlined text-lg align-middle">person_search</span> Pasien Lama (Cari NIK)
              </div>
            </label>
          </div>
        </div>

        {{-- Info Banner Pasien Lama --}}
        <div id="bannerPasienLama" class="hidden p-3.5 rounded-xl bg-teal-50 border border-teal-200 text-teal-900 text-body-sm space-y-1">
          <div class="flex items-center gap-2 font-semibold">
            <span class="material-symbols-outlined text-teal-700 text-lg">search_check</span>
            <span>Mode Pasien Lama (Cari Data NIK)</span>
          </div>
          <p class="text-teal-700 text-xs">Ketik 16 Digit NIK KTP atau No. RM pasien. Data identitas akan otomatis ditarik dari SIMPUS.</p>
        </div>

        {{-- NIK & Auto Search Button --}}
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">
            NIK Pasien (16 Digit) / No. RM <span id="labelReqNik" class="text-error hidden">*</span>
          </label>
          <div class="flex items-center gap-2">
            <div class="relative flex-1">
              <input type="text" name="nik" id="inputNik" maxlength="16"
                oninput="onNikInput(this.value)"
                class="w-full pl-3 pr-9 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono transition-all"
                placeholder="Isi 16 digit NIK KTP atau No. RM...">
              <span id="loadingNikSpinner" class="hidden absolute right-3 top-2.5">
                <span class="animate-spin inline-block w-4 h-4 border-2 border-primary border-t-transparent rounded-full"></span>
              </span>
            </div>
            <button type="button" onclick="searchPasienByNik()" id="btnCariNik"
              class="px-3.5 py-2 bg-primary text-on-primary font-label-md text-label-md font-bold rounded-lg hover:bg-[#0F766E] transition-colors flex items-center gap-1 shadow-sm shrink-0">
              <span class="material-symbols-outlined text-lg">search</span>
              <span>Cari NIK</span>
            </button>
          </div>
          {{-- Status Feedback Search --}}
          <div id="searchStatus" class="mt-1.5 text-xs font-semibold hidden"></div>
        </div>

        {{-- Nama Lengkap & Tanggal Lahir --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Lengkap Pasien <span class="text-error">*</span></label>
            <input type="text" name="nama_lengkap" id="inputNama" required
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
              placeholder="cth: Hendra Setiawan">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="inputTglLahir"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
          </div>
        </div>

        {{-- No HP & Jenis Kelamin --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">No. HP / WhatsApp</label>
            <input type="tel" name="no_hp" id="inputNoHp"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
              placeholder="08xxxxxxxxxx">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Jenis Kelamin</label>
            <div class="flex gap-2 mt-1">
              <label class="flex-1">
                <input type="radio" name="jenis_kelamin" value="L" id="jkL" class="sr-only peer">
                <div class="cursor-pointer text-center px-3 py-2 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">
                  Laki-laki
                </div>
              </label>
              <label class="flex-1">
                <input type="radio" name="jenis_kelamin" value="P" id="jkP" class="sr-only peer">
                <div class="cursor-pointer text-center px-3 py-2 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">
                  Perempuan
                </div>
              </label>
            </div>
          </div>
        </div>

        {{-- Alamat --}}
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Alamat Lengkap KTP</label>
          <textarea name="alamat" id="inputAlamat" rows="2"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none"
            placeholder="cth: Jl. Poros Rawajitu Timur No. 18, RT 02/04, Rawajitu Timur"></textarea>
        </div>

        {{-- Tanggal & Waktu Berobat --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Tanggal Kunjungan <span class="text-error">*</span></label>
            <div class="relative">
              <span class="material-symbols-outlined absolute left-3 top-2.5 text-[16px] text-outline">calendar_today</span>
              <input type="date" name="tanggal_kunjungan" id="inputTanggalKunjungan" required
                class="w-full pl-9 pr-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            </div>
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">
              Waktu Berobat
              <span class="text-label-sm font-label-sm text-outline font-normal ml-1">(dari perangkat, dapat diubah)</span>
            </label>
            <div class="relative">
              <span class="material-symbols-outlined absolute left-3 top-2.5 text-[16px] text-outline">schedule</span>
              <input type="time" name="waktu_berobat" id="inputWaktuBerobat"
                class="w-full pl-9 pr-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            </div>
            <p class="text-[11px] text-outline mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[12px]">info</span>
              Waktu otomatis dari perangkat. Klik jam untuk mengubah.
            </p>
          </div>
        </div>

        {{-- Poli Tujuan --}}
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Poli Tujuan <span class="text-error">*</span></label>
          <select name="poli_tujuan" id="selectPoli" required
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            <option value="">-- Pilih Poli Tujuan --</option>
            @foreach($polikliniks as $p)
              <option value="{{ $p->nama_poli }}">{{ $p->nama_poli }} ({{ $p->dokter_bertugas }})</option>
            @endforeach
          </select>
        </div>

        {{-- Keluhan Utama --}}
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Keluhan Utama / Alasan Kunjungan</label>
          <textarea name="keluhan_utama" id="inputKeluhan" rows="2"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none"
            placeholder="cth: Demam tinggi sejak 2 hari, pusing, batuk pilek"></textarea>
        </div>

      </div>

      {{-- Modal Footer --}}
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50 shrink-0">
        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">
          Batal / Tutup
        </button>
        <button type="submit" class="flex items-center gap-2 px-5 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' 1;">check_circle</span>
          Simpan &amp; Cetak Nomor Antrean
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL EDIT KUNJUNGAN ===== --}}
<div x-show="editKunjunganModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div @click.away="editKunjunganModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div>
        <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Edit Data Kunjungan</h2>
        <p class="text-body-sm font-body-sm text-on-surface-variant mt-0.5">Perbarui informasi antrean pasien.</p>
      </div>
      <button @click="editKunjunganModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" :action="formAction" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      @method('PUT')
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">
        
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Jenis Kunjungan <span class="text-error">*</span></label>
          <div class="flex gap-2 mt-1">
            <label class="flex-1">
              <input type="radio" name="jenis_kunjungan" value="Baru" x-model="editKunjungan.jenis_kunjungan" class="sr-only peer">
              <div class="cursor-pointer text-center px-3 py-2 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">Baru</div>
            </label>
            <label class="flex-1">
              <input type="radio" name="jenis_kunjungan" value="Lama" x-model="editKunjungan.jenis_kunjungan" class="sr-only peer">
              <div class="cursor-pointer text-center px-3 py-2 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">Lama</div>
            </label>
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Poli Tujuan <span class="text-error">*</span></label>
          <select name="poli_tujuan" x-model="editKunjungan.poli_tujuan" required
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <option value="">-- Pilih Poli Tujuan --</option>
            @foreach($polikliniks as $p)
              <option value="{{ $p->nama_poli }}">{{ $p->nama_poli }} ({{ $p->dokter_bertugas }})</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Keluhan Utama</label>
          <textarea name="keluhan_utama" x-model="editKunjungan.keluhan_utama" rows="3"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none"></textarea>
        </div>

      </div>
      
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50 shrink-0">
        <button type="button" @click="editKunjunganModalOpen = false" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">
          Batal
        </button>
        <button type="submit" class="flex items-center gap-2 px-5 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' 1;">save</span>
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Alpine.js for dropdown & modal --}}

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
let currentMode = 'Baru';

function openModal() {
  const modal = document.getElementById('modalDaftar');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  document.body.style.overflow = 'hidden';

  // Auto-fill tanggal kunjungan & waktu berobat dari perangkat
  const now = new Date();
  const pad = n => String(n).padStart(2, '0');
  const todayStr = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate());
  const timeStr  = pad(now.getHours()) + ':' + pad(now.getMinutes());

  const tglInput   = document.getElementById('inputTanggalKunjungan');
  const waktuInput = document.getElementById('inputWaktuBerobat');
  if (tglInput   && !tglInput.value)   tglInput.value   = todayStr;
  if (waktuInput && !waktuInput.value) waktuInput.value = timeStr;
}

function closeModal() {
  const modal = document.getElementById('modalDaftar');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
  document.body.style.overflow = '';
}

// Switch Mode Pasien Baru vs Pasien Lama
function switchJenisKunjungan(mode) {
  currentMode = mode;
  const banner = document.getElementById('bannerPasienLama');
  const labelReqNik = document.getElementById('labelReqNik');
  const searchStatus = document.getElementById('searchStatus');

  if (mode === 'Lama') {
    banner.classList.remove('hidden');
    labelReqNik.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Pendaftaran Pasien Lama (Kunjungan Ulang)';
    document.getElementById('modalSubTitle').innerText = 'Masukkan NIK untuk menarik data identitas & No. RM secara otomatis.';
  } else {
    banner.classList.add('hidden');
    labelReqNik.classList.add('hidden');
    searchStatus.classList.add('hidden');
    document.getElementById('modalTitle').innerText = 'Formulir Pendaftaran Pasien Baru';
    document.getElementById('modalSubTitle').innerText = 'Registrasi identitas pasien & pembuatan Nomor Rekam Medis (RM) baru.';
  }
}

// Trigger pencarian saat NIK diketik 16 digit
function onNikInput(val) {
  val = val.trim();
  const searchStatus = document.getElementById('searchStatus');

  if (val.length === 16 || (currentMode === 'Lama' && val.startsWith('RM-'))) {
    searchPasienByNik();
  } else if (val.length === 0) {
    searchStatus.classList.add('hidden');
  }
}

// Fetch AJAX ke backend search-pasien
function searchPasienByNik() {
  const nik = document.getElementById('inputNik').value.trim();
  const searchStatus = document.getElementById('searchStatus');
  const spinner = document.getElementById('loadingNikSpinner');

  if (!nik) {
    searchStatus.className = 'mt-1.5 text-xs font-semibold text-rose-600';
    searchStatus.innerText = '⚠️ Silakan isi 16 Digit NIK atau No. RM terlebih dahulu.';
    searchStatus.classList.remove('hidden');
    return;
  }

  spinner.classList.remove('hidden');
  searchStatus.className = 'mt-1.5 text-xs font-semibold text-amber-700';
  searchStatus.innerText = '🔍 Memeriksa database SIMPUS...';
  searchStatus.classList.remove('hidden');

  fetch(`{{ route('pendaftaran.search-pasien') }}?nik=${encodeURIComponent(nik)}`)
    .then(res => res.json())
    .then(data => {
      spinner.classList.add('hidden');
      if (data.found) {
        const p = data.pasien;
        // Auto-fill form
        document.getElementById('inputNoRm').value = p.no_rm;
        document.getElementById('inputNama').value = p.nama_lengkap || '';
        if (p.nik) document.getElementById('inputNik').value = p.nik;
        if (p.tanggal_lahir) document.getElementById('inputTglLahir').value = p.tanggal_lahir;
        if (p.no_hp) document.getElementById('inputNoHp').value = p.no_hp;
        if (p.alamat) document.getElementById('inputAlamat').value = p.alamat;

        if (p.jenis_kelamin === 'L') {
          document.getElementById('jkL').checked = true;
        } else if (p.jenis_kelamin === 'P') {
          document.getElementById('jkP').checked = true;
        }

        if (currentMode === 'Baru') {
          searchStatus.className = 'mt-1.5 text-xs font-semibold text-amber-800 bg-amber-50 p-2.5 rounded-lg border border-amber-300 flex flex-col gap-1';
          searchStatus.innerHTML = `⚠️ <span>NIK ini sudah terdaftar atas nama: <strong>${p.nama_lengkap}</strong> (No. RM: <strong>${p.no_rm}</strong>).</span> <span>Silakan pilih <strong>Pasien Lama (Cari NIK)</strong> di atas untuk mendaftarkan kunjungan ulang pasien ini.</span>`;
        } else {
          searchStatus.className = 'mt-1.5 text-xs font-semibold text-emerald-700 flex items-center gap-1';
          searchStatus.innerHTML = `✓ Data ditemukan! Pasien: <strong>${p.nama_lengkap}</strong> (No. RM: <strong>${p.no_rm}</strong>). Data otomatis terisi.`;
        }
      } else {
        if (currentMode === 'Lama') {
          searchStatus.className = 'mt-1.5 text-xs font-semibold text-rose-600';
          searchStatus.innerText = '❌ ' + (data.message || 'Data pasien tidak ditemukan.');
        } else {
          searchStatus.className = 'mt-1.5 text-xs font-semibold text-emerald-700';
          searchStatus.innerText = '✓ NIK belum terdaftar. Anda dapat melanjutkan pendaftaran Pasien Baru.';
        }
      }
    })
    .catch(err => {
      spinner.classList.add('hidden');
      searchStatus.className = 'mt-1.5 text-xs font-semibold text-rose-600';
      searchStatus.innerText = '❌ Gagal menghubungkan ke server SIMPUS.';
    });
}

// Close modal on backdrop click
document.getElementById('modalDaftar').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

// Open modal jika ada error validasi
@if($errors->any())
  document.addEventListener('DOMContentLoaded', () => openModal());
@endif
</script>

{{-- ===== MODAL EXPORT EXCEL ===== --}}
<div id="modalExportPendaftaran" class="fixed inset-0 z-[110] hidden items-center justify-center p-4" style="background: rgba(15,23,42,0.55)">
  <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md overflow-hidden"
       onclick="event.stopPropagation()">

    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
          <span class="material-symbols-outlined text-xl">table_view</span>
        </div>
        <div>
          <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Unduh Data Excel</h2>
          <p class="text-body-sm font-body-sm text-on-surface-variant mt-0.5">Filter data pendaftaran yang akan diunduh</p>
        </div>
      </div>
      <button onclick="document.getElementById('modalExportPendaftaran').classList.add('hidden'); document.getElementById('modalExportPendaftaran').classList.remove('flex')"
        class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    {{-- Form --}}
    <form method="GET" action="{{ route('pendaftaran.export') }}" class="px-6 py-5 flex flex-col gap-4">

      {{-- Rentang Tanggal --}}
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Dari Tanggal</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute left-2.5 top-2.5 text-[15px] text-outline">calendar_today</span>
            <input type="date" name="dari" id="exportDari"
              value="{{ now()->startOfMonth()->toDateString() }}"
              class="w-full pl-8 pr-2 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-500 transition-all">
          </div>
        </div>
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Sampai Tanggal</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute left-2.5 top-2.5 text-[15px] text-outline">event</span>
            <input type="date" name="sampai" id="exportSampai"
              value="{{ now()->toDateString() }}"
              class="w-full pl-8 pr-2 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-500 transition-all">
          </div>
        </div>
      </div>

      {{-- Filter Poli --}}
      <div>
        <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Poli Tujuan</label>
        <select name="poli" class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-500">
          <option value="semua">Semua Poli</option>
          @foreach($polikliniks as $pk)
            <option value="{{ $pk->nama_poli }}">{{ $pk->nama_poli }}</option>
          @endforeach
        </select>
      </div>

      {{-- Filter Status --}}
      <div>
        <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Status Antrean</label>
        <select name="status" class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-500">
          <option value="semua">Semua Status</option>
          <option value="Menunggu">Menunggu</option>
          <option value="Dipanggil">Dipanggil</option>
          <option value="Selesai">Selesai</option>
          <option value="UGD">UGD / Darurat</option>
        </select>
      </div>

      {{-- Info --}}
      <div class="flex items-start gap-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-body-sm font-body-sm">
        <span class="material-symbols-outlined text-emerald-600 text-lg flex-shrink-0 mt-0.5">info</span>
        <span>File Excel akan berisi semua kolom data pasien sesuai filter di atas. Nama file menyertakan rentang tanggal.</span>
      </div>

      {{-- Actions --}}
      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button"
          onclick="document.getElementById('modalExportPendaftaran').classList.add('hidden'); document.getElementById('modalExportPendaftaran').classList.remove('flex')"
          class="px-4 py-2 border border-outline-variant/60 rounded-lg text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
          Batal
        </button>
        <button type="submit"
          class="flex items-center gap-2 px-5 py-2 bg-emerald-600 text-white rounded-lg text-label-md font-label-md font-bold hover:bg-emerald-700 transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg">download</span>
          Unduh Excel Sekarang
        </button>
      </div>
    </form>
  </div>
</div>

</body>
</html>


</body></html>
@php
  // periodeLabel is passed from controller
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan - PUSDIG</title>
  @include('partials.meta-tags', ['title' => 'Laporan'])
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    @layer base { html, body { margin: 0; padding: 0; } }
    [x-cloak] { display: none !important; }
    .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #00685f #f1f5f9; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block !important; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #00685f; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #0f766e; }
  </style>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-container-high":"#e2e7ff","outline":"#6d7a77","surface-container":"#eaedff","on-secondary-container":"#006f67","outline-variant":"#bcc9c6","error":"#ba1a1a","primary":"#00685f","on-surface":"#131b2e","on-primary-container":"#f4fffc","surface":"#faf8ff","on-error-container":"#93000a","secondary":"#006a63","on-surface-variant":"#3d4947","surface-container-lowest":"#ffffff","error-container":"#ffdad6","on-primary":"#ffffff","on-secondary":"#ffffff","primary-container":"#008378","secondary-container":"#99efe5","tertiary":"#00685d","surface-container-low":"#f2f3ff"},spacing:{"space-xs":"0.25rem","space-xl":"2rem","margin-md":"1.5rem","margin":"1rem","gutter":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-md":"1rem","margin-lg":"2rem","gutter-lg":"1.5rem"},fontFamily:{"label-sm":["Inter"],"label-lg":["Inter"],"label-md":["Inter"],"body-sm":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"]},fontSize:{"label-sm":["0.6875rem",{"lineHeight":"0.875rem","letterSpacing":"0.04em","fontWeight":"700"}],"label-lg":["0.875rem",{"lineHeight":"1.25rem","letterSpacing":"0.01em","fontWeight":"600"}],"label-md":["0.75rem",{"lineHeight":"1rem","letterSpacing":"0.02em","fontWeight":"600"}],"body-sm":["0.75rem",{"lineHeight":"1.125rem","fontWeight":"400"}],"body-md":["0.875rem",{"lineHeight":"1.375rem","fontWeight":"400"}],"headline-sm":["1.125rem",{"lineHeight":"1.5rem","letterSpacing":"0","fontWeight":"600"}],"headline-lg":["1.5rem",{"lineHeight":"2rem","letterSpacing":"-0.015em","fontWeight":"700"}]}}}}</script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body class="bg-[#F0FDFA] font-body-md text-on-surface antialiased" x-data="{ sidebarOpen: false, activeTab: '{{ $jenis }}', filterMode: '{{ $mode }}' }">

@include('partials.sidebar')

<div class="lg:pl-64 min-h-screen">
  {{-- Header --}}
  <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
    {{-- Mobile hamburger --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
      <span class="material-symbols-outlined text-[22px]">menu</span>
    </button>

    {{-- Filter Form di Header --}}
    <form method="GET" action="{{ route('laporan.index') }}" class="flex-1 flex items-center gap-2 max-w-2xl" id="filter-form-header">
      <input type="hidden" name="jenis" id="filter-jenis-header" value="{{ $jenis }}">
      <input type="hidden" name="mode" id="filter-mode-header" :value="filterMode">

      {{-- Mode Toggle --}}
      <div class="hidden sm:flex items-center bg-surface-container-low rounded-lg p-0.5 gap-0.5 border border-outline-variant/30">
        <button type="button" @click="filterMode = 'bulanan'" :class="filterMode === 'bulanan' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container'" class="px-2.5 py-1 rounded-md text-label-sm font-label-sm font-bold transition-all">Bulanan</button>
        <button type="button" @click="filterMode = 'rentang'" :class="filterMode === 'rentang' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container'" class="px-2.5 py-1 rounded-md text-label-sm font-label-sm font-bold transition-all">Rentang</button>
      </div>

      {{-- Input Per Bulan --}}
      <div x-show="filterMode === 'bulanan'" class="flex items-center gap-1.5 bg-surface-container-lowest border border-outline-variant/50 px-2.5 py-1.5 rounded-lg focus-within:border-primary">
        <span class="material-symbols-outlined text-[15px] text-on-surface-variant">calendar_month</span>
        <input type="month" name="bulan" value="{{ $bulan }}" class="bg-transparent text-label-md font-label-md text-on-surface focus:outline-none cursor-pointer w-full">
      </div>

      {{-- Input Rentang --}}
      <div x-show="filterMode === 'rentang'" class="hidden sm:flex items-center gap-1.5">
        <div class="flex items-center gap-1.5 bg-surface-container-lowest border border-outline-variant/50 px-2.5 py-1.5 rounded-lg focus-within:border-primary">
          <span class="text-label-sm font-label-sm text-on-surface-variant uppercase">Dari</span>
          <input type="month" name="bulan_dari" value="{{ $bulanDari }}" class="bg-transparent text-label-md font-label-md text-on-surface focus:outline-none cursor-pointer">
        </div>
        <span class="text-on-surface-variant text-label-md font-label-md">–</span>
        <div class="flex items-center gap-1.5 bg-surface-container-lowest border border-outline-variant/50 px-2.5 py-1.5 rounded-lg focus-within:border-primary">
          <span class="text-label-sm font-label-sm text-on-surface-variant uppercase">Sampai</span>
          <input type="month" name="bulan_sampai" value="{{ $bulanSampai }}" class="bg-transparent text-label-md font-label-md text-on-surface focus:outline-none cursor-pointer">
        </div>
      </div>

      <button type="submit" class="flex items-center gap-1 px-3 py-1.5 bg-primary text-on-primary rounded-lg text-label-sm font-label-sm font-bold hover:bg-[#0F766E] transition-colors shadow-sm whitespace-nowrap">
        <span class="material-symbols-outlined text-[15px]">search</span>
        <span class="hidden sm:inline">Tampilkan</span>
      </button>
    </form>

    <div class="flex items-center gap-space-md">
      <div class="hidden lg:flex items-center gap-1 text-on-surface-variant font-label-md text-label-md bg-surface-container-low px-2.5 py-1 rounded-lg">
        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
        <span>Hari ini, {{ now()->translatedFormat('d F Y') }}</span>
      </div>
    </div>
  </header>

  <main class="w-full pt-24 min-h-screen bg-[#F0FDFA] px-3 sm:px-4 lg:px-gutter-lg py-margin-md">
    <div class="flex flex-col w-full space-y-6">


      {{-- Tab Navigation & Actions --}}
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-1 bg-surface-container-low rounded-xl p-1 w-full sm:w-fit overflow-x-auto custom-scrollbar border border-outline-variant/30">
          @foreach(['kunjungan' => ['label'=>'Kunjungan Pasien','icon'=>'groups'], 'pendapatan' => ['label'=>'Pendapatan','icon'=>'payments'], 'jasa_layanan' => ['label'=>'Jasa & Layanan','icon'=>'home_repair_service'], 'farmasi' => ['label'=>'Obat & MBHP','icon'=>'medication']] as $tab => $cfg)
            <button type="button" @click="activeTab = '{{ $tab }}'; document.getElementById('filter-jenis-header').value = '{{ $tab }}'"
              :class="activeTab === '{{ $tab }}' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container'"
              class="flex items-center gap-1.5 px-4 py-2 rounded-lg text-label-md font-label-md font-bold transition-all whitespace-nowrap flex-1 sm:flex-none justify-center">
              <span class="material-symbols-outlined text-[16px]">{{ $cfg['icon'] }}</span>
              <span>{{ $cfg['label'] }}</span>
            </button>
          @endforeach
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <button onclick="window.print()" type="button"
             class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-surface-container-lowest border border-outline-variant/40 text-on-surface rounded-lg text-label-md font-label-md font-bold transition-colors hover:bg-surface-container">
            <span class="material-symbols-outlined text-lg">print</span>
            <span>Cetak PDF</span>
          </button>
          <a href="{{ route('laporan.export', array_merge(request()->all(), ['jenis' => $jenis, 'mode' => $mode])) }}"
             class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#00685f] text-white rounded-lg text-label-md font-label-md font-bold transition-all hover:bg-[#005049] shadow-sm">
            <span class="material-symbols-outlined text-lg">table_chart</span>
            <span>Export Excel</span>
          </a>
        </div>
      </div>

      {{-- Summary Cards --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Kunjungan --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-primary hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <span class="text-label-md font-label-md text-on-surface-variant">Total Kunjungan</span>
            <span class="material-symbols-outlined text-primary text-[22px]">groups</span>
          </div>
          <span class="text-3xl font-bold text-on-surface">{{ number_format($totalKunjungan) }}</span>
          <div class="flex items-center gap-1 text-label-sm font-label-sm {{ $growthKunjungan >= 0 ? 'text-emerald-600' : 'text-error' }}">
            <span class="material-symbols-outlined text-[14px]">{{ $growthKunjungan >= 0 ? 'trending_up' : 'trending_down' }}</span>
            <span>{{ $growthKunjungan >= 0 ? '+' : '' }}{{ $growthKunjungan }}% vs periode lalu</span>
          </div>
        </div>

        {{-- Pasien Baru --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-emerald-500 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <span class="text-label-md font-label-md text-on-surface-variant">Pasien Baru</span>
            <span class="material-symbols-outlined text-emerald-600 text-[22px]">person_add</span>
          </div>
          <span class="text-3xl font-bold text-emerald-700">{{ number_format($totalBaru) }}</span>
          <span class="text-label-sm font-label-sm text-on-surface-variant">{{ $totalKunjungan > 0 ? round(($totalBaru / $totalKunjungan) * 100) : 0 }}% dari total kunjungan</span>
        </div>

        {{-- Total Pendapatan --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-blue-500 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <span class="text-label-md font-label-md text-on-surface-variant">Total Pendapatan</span>
            <span class="material-symbols-outlined text-blue-600 text-[22px]">payments</span>
          </div>
          <span class="text-2xl font-bold text-blue-700">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
          <div class="flex items-center gap-1 text-label-sm font-label-sm {{ $growthPendapatan >= 0 ? 'text-emerald-600' : 'text-error' }}">
            <span class="material-symbols-outlined text-[14px]">{{ $growthPendapatan >= 0 ? 'trending_up' : 'trending_down' }}</span>
            <span>{{ $growthPendapatan >= 0 ? '+' : '' }}{{ $growthPendapatan }}% vs periode lalu</span>
          </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-amber-500 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <span class="text-label-md font-label-md text-on-surface-variant">Total Transaksi</span>
            <span class="material-symbols-outlined text-amber-600 text-[22px]">receipt_long</span>
          </div>
          <span class="text-3xl font-bold text-amber-700">{{ number_format($totalTransaksi) }}</span>
          <span class="text-label-sm font-label-sm text-on-surface-variant">Nota terbit bulan ini</span>
        </div>
      </div>

      {{-- ===================== TAB KUNJUNGAN ===================== --}}
      <div x-show="activeTab === 'kunjungan'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
          <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface mb-4">Tren Kunjungan Harian</h3>
            <div class="relative h-56">
              <canvas id="chartKunjungan"></canvas>
            </div>
          </div>
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-3">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Distribusi Pasien</h3>
            <div class="flex flex-col gap-2 flex-1">
              @foreach([['Pasien Baru','person_add','emerald',$totalBaru],['Pasien Lama','person','blue',$totalLama],['BPJS Aktif','health_and_safety','teal',$totalBpjs],['Non-BPJS (Umum)','person_pin','amber',$totalUmum]] as [$label,$icon,$color,$val])
              <div class="flex items-center justify-between py-2 border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/30 rounded-lg px-2 transition-colors">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-{{ $color }}-600 text-[18px]">{{ $icon }}</span>
                  <span class="text-label-md font-label-md text-on-surface-variant">{{ $label }}</span>
                </div>
                <div class="text-right">
                  <span class="font-bold text-on-surface text-label-lg font-label-lg">{{ number_format($val) }}</span>
                  <span class="text-label-sm font-label-sm text-outline ml-1">({{ $totalKunjungan > 0 ? round(($val / $totalKunjungan) * 100) : 0 }}%)</span>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Kunjungan per Poliklinik</h3>
          </div>
          <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-body-sm font-body-sm">
              <thead>
                <tr class="bg-[#F8FAFC] border-b border-outline-variant/30">
                  <th class="px-5 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Poliklinik</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Jumlah Kunjungan</th>
                  <th class="px-5 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Proporsi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/15">
                @forelse($kunjunganPerPoli as $poli)
                <tr class="hover:bg-surface-container-low/50 transition-colors">
                  <td class="px-5 py-3 font-semibold text-on-surface">{{ $poli->poli_tujuan ?? '-' }}</td>
                  <td class="px-5 py-3 text-center font-bold text-primary text-label-lg font-label-lg">{{ number_format($poli->total) }}</td>
                  <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                      <div class="flex-1 bg-surface-container h-2 rounded-full overflow-hidden">
                        <div class="h-2 bg-primary rounded-full" style="width: {{ $totalKunjungan > 0 ? round(($poli->total/$totalKunjungan)*100) : 0 }}%"></div>
                      </div>
                      <span class="text-label-sm font-label-sm text-on-surface-variant w-10 text-right">{{ $totalKunjungan > 0 ? round(($poli->total/$totalKunjungan)*100) : 0 }}%</span>
                    </div>
                  </td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-5 py-10 text-center text-on-surface-variant">Tidak ada data kunjungan pada periode ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Detail Kunjungan Harian</h3>
          </div>
          <div class="overflow-x-auto custom-scrollbar max-h-[400px]">
            <table class="w-full text-body-sm font-body-sm">
              <thead class="sticky top-0 z-10">
                <tr class="bg-[#F8FAFC] border-b border-outline-variant/30 shadow-sm">
                  <th class="px-5 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Tanggal</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Total</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Baru</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Lama</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">BPJS</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Umum</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/15">
                @forelse($kunjunganHarian as $k)
                <tr class="hover:bg-surface-container-low/50 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : '' }}">
                  <td class="px-5 py-2.5 font-semibold text-on-surface whitespace-nowrap">{{ \Carbon\Carbon::parse($k->tanggal_kunjungan)->translatedFormat('d M Y') }}</td>
                  <td class="px-5 py-2.5 text-center"><span class="inline-block bg-primary/10 text-primary font-bold px-2 py-0.5 rounded-lg text-label-md font-label-md">{{ $k->total }}</span></td>
                  <td class="px-5 py-2.5 text-center text-emerald-700 font-bold">{{ $k->baru }}</td>
                  <td class="px-5 py-2.5 text-center text-blue-700 font-bold">{{ $k->lama }}</td>
                  <td class="px-5 py-2.5 text-center text-teal-700 font-bold">{{ $k->bpjs }}</td>
                  <td class="px-5 py-2.5 text-center text-amber-700 font-bold">{{ $k->umum }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-on-surface-variant">Tidak ada data kunjungan.</td></tr>
                @endforelse
              </tbody>
              @if($kunjunganHarian->count() > 0)
              <tfoot class="bg-surface-container-low border-t-2 border-primary/30 sticky bottom-0 z-10 shadow-[0_-2px_4px_rgba(0,0,0,0.02)]">
                <tr>
                  <td class="px-5 py-3 font-bold text-on-surface">TOTAL</td>
                  <td class="px-5 py-3 text-center font-bold text-primary text-label-lg font-label-lg">{{ $totalKunjungan }}</td>
                  <td class="px-5 py-3 text-center font-bold text-emerald-700">{{ $totalBaru }}</td>
                  <td class="px-5 py-3 text-center font-bold text-blue-700">{{ $totalLama }}</td>
                  <td class="px-5 py-3 text-center font-bold text-teal-700">{{ $totalBpjs }}</td>
                  <td class="px-5 py-3 text-center font-bold text-amber-700">{{ $totalUmum }}</td>
                </tr>
              </tfoot>
              @endif
            </table>
          </div>
        </div>
      </div>

      {{-- ===================== TAB PENDAPATAN ===================== --}}
      <div x-show="activeTab === 'pendapatan'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
          <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface mb-4">Tren Pendapatan Harian</h3>
            <div class="relative h-56">
              <canvas id="chartPendapatan"></canvas>
            </div>
          </div>
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-3">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Metode Pembayaran</h3>
            <div class="flex flex-col gap-2 flex-1">
              @forelse($pendapatanPerMetode as $pm)
              <div class="flex items-center justify-between py-2 border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/30 rounded-lg px-2 transition-colors">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-blue-600 text-[18px]">credit_card</span>
                  <span class="text-label-md font-label-md text-on-surface-variant">{{ $pm->metode_pembayaran }}</span>
                </div>
                <div class="text-right">
                  <div class="font-bold text-on-surface text-label-md font-label-md">Rp {{ number_format($pm->total, 0, ',', '.') }}</div>
                  <div class="text-label-sm font-label-sm text-outline">{{ $pm->jumlah }} transaksi</div>
                </div>
              </div>
              @empty
              <p class="text-on-surface-variant text-body-sm font-body-sm p-4 text-center">Belum ada data.</p>
              @endforelse
            </div>
          </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40">
            <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Detail Pendapatan Harian</h3>
          </div>
          <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-body-sm font-body-sm">
              <thead>
                <tr class="bg-[#F8FAFC] border-b border-outline-variant/30">
                  <th class="px-5 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Tanggal</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Transaksi</th>
                  <th class="px-5 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Jasa Poli</th>
                  <th class="px-5 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Obat</th>
                  <th class="px-5 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Layanan Lain</th>
                  <th class="px-5 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Total</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/15">
                @forelse($pendapatanHarian as $p)
                <tr class="hover:bg-surface-container-low/50 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : '' }}">
                  <td class="px-5 py-2.5 font-semibold text-on-surface whitespace-nowrap">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') }}</td>
                  <td class="px-5 py-2.5 text-center font-bold text-label-md font-label-md">{{ $p->total_transaksi }}</td>
                  <td class="px-5 py-2.5 text-right">Rp {{ number_format($p->pendapatan_poli, 0, ',', '.') }}</td>
                  <td class="px-5 py-2.5 text-right">Rp {{ number_format($p->pendapatan_obat, 0, ',', '.') }}</td>
                  <td class="px-5 py-2.5 text-right">Rp {{ number_format($p->pendapatan_layanan, 0, ',', '.') }}</td>
                  <td class="px-5 py-2.5 text-right font-bold text-blue-700">Rp {{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-on-surface-variant">Tidak ada data pendapatan.</td></tr>
                @endforelse
              </tbody>
              @if($pendapatanHarian->count() > 0)
              <tfoot class="bg-surface-container-low border-t-2 border-blue-300">
                <tr>
                  <td class="px-5 py-3 font-bold text-on-surface">TOTAL</td>
                  <td class="px-5 py-3 text-center font-bold">{{ $totalTransaksi }}</td>
                  <td class="px-5 py-3 text-right font-bold">Rp {{ number_format($pendapatanHarian->sum('pendapatan_poli'), 0, ',', '.') }}</td>
                  <td class="px-5 py-3 text-right font-bold">Rp {{ number_format($pendapatanHarian->sum('pendapatan_obat'), 0, ',', '.') }}</td>
                  <td class="px-5 py-3 text-right font-bold">Rp {{ number_format($pendapatanHarian->sum('pendapatan_layanan'), 0, ',', '.') }}</td>
                  <td class="px-5 py-3 text-right font-bold text-blue-700 text-label-lg font-label-lg">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
              </tfoot>
              @endif
            </table>
          </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40 flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-[20px]">medical_services</span>
              <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Rincian & Keterangan Layanan Tambahan</h3>
            </div>
            <span class="text-label-sm font-label-sm bg-primary/10 text-primary px-2.5 py-1 rounded-full font-bold">
              {{ $layananTambahanDetail->count() }} Jenis Layanan
            </span>
          </div>
          <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-body-sm font-body-sm">
              <thead>
                <tr class="bg-[#F8FAFC] border-b border-outline-variant/30">
                  <th class="px-5 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase w-12">#</th>
                  <th class="px-5 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Nama Layanan / Tindakan Tambahan</th>
                  <th class="px-5 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Frekuensi Penggunaan</th>
                  <th class="px-5 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Total Nilai Pendapatan (Rp)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/15">
                @forelse($layananTambahanDetail as $index => $lt)
                <tr class="hover:bg-surface-container-low/50 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : '' }}">
                  <td class="px-5 py-2.5 text-on-surface-variant font-medium">{{ $index + 1 }}</td>
                  <td class="px-5 py-2.5 font-bold text-on-surface">{{ $lt->nama_item }}</td>
                  <td class="px-5 py-2.5 text-center font-semibold text-primary">{{ number_format($lt->total_kali) }} Kali</td>
                  <td class="px-5 py-2.5 text-right font-bold text-emerald-700">Rp {{ number_format($lt->total_nilai, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-on-surface-variant">Belum ada tindakan / layanan tambahan pada periode ini.</td></tr>
                @endforelse
              </tbody>
              @if($layananTambahanDetail->count() > 0)
              <tfoot class="bg-surface-container-low border-t-2 border-emerald-300">
                <tr>
                  <td colspan="2" class="px-5 py-3 font-bold text-on-surface">TOTAL LAYANAN TAMBAHAN</td>
                  <td class="px-5 py-3 text-center font-bold text-primary">{{ number_format($layananTambahanDetail->sum('total_kali')) }} Kali</td>
                  <td class="px-5 py-3 text-right font-bold text-emerald-700 text-label-lg font-label-lg">Rp {{ number_format($layananTambahanDetail->sum('total_nilai'), 0, ',', '.') }}</td>
                </tr>
              </tfoot>
              @endif
            </table>
          </div>
        </div>
      </div>

      </div>

      {{-- ===================== TAB JASA & LAYANAN ===================== --}}
      <div x-show="activeTab === 'jasa_layanan'" x-cloak class="space-y-6">

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-primary">
            <div class="flex items-center justify-between">
              <span class="text-label-md font-label-md text-on-surface-variant">Total Jasa & Layanan Aktif</span>
              <span class="material-symbols-outlined text-primary text-[22px]">home_repair_service</span>
            </div>
            <span class="text-3xl font-bold text-on-surface">{{ number_format($totalJasaAktif) }}</span>
            <span class="text-label-sm font-label-sm text-on-surface-variant">dari {{ number_format($totalJasa) }} total terdaftar</span>
          </div>
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-emerald-500">
            <div class="flex items-center justify-between">
              <span class="text-label-md font-label-md text-on-surface-variant">Total Pemakaian Periode Ini</span>
              <span class="material-symbols-outlined text-emerald-600 text-[22px]">assignment_turned_in</span>
            </div>
            <span class="text-3xl font-bold text-emerald-700">{{ number_format($totalPemakaianJasa) }}</span>
            <span class="text-label-sm font-label-sm text-on-surface-variant">transaksi menggunakan jasa/layanan</span>
          </div>
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm flex flex-col gap-2 border-t-4 border-t-blue-500">
            <div class="flex items-center justify-between">
              <span class="text-label-md font-label-md text-on-surface-variant">Pendapatan Jasa & Layanan</span>
              <span class="material-symbols-outlined text-blue-600 text-[22px]">monetization_on</span>
            </div>
            <span class="text-2xl font-bold text-blue-700">Rp {{ number_format($pendapatanJasa, 0, ',', '.') }}</span>
            <span class="text-label-sm font-label-sm text-on-surface-variant">total nilai pada periode ini</span>
          </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
          {{-- Jasa & Layanan Terpopuler --}}
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">star</span>
                <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Jasa & Layanan Terpopuler</h3>
              </div>
              <span class="text-label-sm font-label-sm bg-primary/10 text-primary px-2.5 py-1 rounded-full font-bold">Top 10</span>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
              <table class="w-full text-body-sm font-body-sm">
                <thead>
                  <tr class="bg-[#F8FAFC] border-b border-outline-variant/30">
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">#</th>
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Nama Layanan</th>
                    <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Frekuensi</th>
                    <th class="px-4 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Total Nilai</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15">
                  @forelse($jasaTerpopuler as $jt)
                  <tr class="hover:bg-surface-container-low/50 transition-colors">
                    <td class="px-4 py-2.5 font-bold text-on-surface-variant">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2.5">
                      <div class="font-semibold text-on-surface">{{ $jt->nama_item }}</div>
                    </td>
                    <td class="px-4 py-2.5 text-center">
                      <span class="bg-primary/10 text-primary font-bold px-2 py-0.5 rounded-lg text-label-md font-label-md">{{ number_format($jt->total_kali) }}×</span>
                    </td>
                    <td class="px-4 py-2.5 text-right font-semibold text-on-surface">Rp {{ number_format($jt->total_nilai, 0, ',', '.') }}</td>
                  </tr>
                  @empty
                  <tr><td colspan="4" class="px-4 py-10 text-center text-on-surface-variant">Belum ada data pemakaian jasa &amp; layanan.</td></tr>
                  @endforelse
                </tbody>
                @if($jasaTerpopuler->count() > 0)
                <tfoot class="bg-surface-container-low border-t-2 border-primary/30">
                  <tr>
                    <td colspan="2" class="px-4 py-3 font-bold text-on-surface">TOTAL</td>
                    <td class="px-4 py-3 text-center font-bold text-primary">{{ number_format($jasaTerpopuler->sum('total_kali')) }}×</td>
                    <td class="px-4 py-3 text-right font-bold text-emerald-700">Rp {{ number_format($jasaTerpopuler->sum('total_nilai'), 0, ',', '.') }}</td>
                  </tr>
                </tfoot>
                @endif
              </table>
            </div>
          </div>

          {{-- Daftar Master Jasa & Layanan --}}
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">list_alt</span>
                <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Master Jasa &amp; Layanan</h3>
              </div>
              <a href="{{ route('jasa-layanan.index') }}" class="text-label-sm font-label-sm text-primary font-bold hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">open_in_new</span> Kelola
              </a>
            </div>
            <div class="overflow-x-auto custom-scrollbar max-h-[350px]">
              <table class="w-full text-body-sm font-body-sm">
                <thead class="sticky top-0 z-10">
                  <tr class="bg-[#F8FAFC] border-b border-outline-variant/30 shadow-sm">
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Nama Layanan</th>
                    <th class="px-4 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Tarif</th>
                    <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15">
                  @forelse($masterJasa as $mj)
                  <tr class="hover:bg-surface-container-low/50 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : '' }}">
                    <td class="px-4 py-2.5 font-mono text-outline text-xs">{{ $mj->kode_layanan }}</td>
                    <td class="px-4 py-2.5 font-semibold text-on-surface">{{ $mj->nama_layanan }}</td>
                    <td class="px-4 py-2.5 text-right text-on-surface">Rp {{ number_format($mj->tarif, 0, ',', '.') }}</td>
                    <td class="px-4 py-2.5 text-center">
                      @if($mj->is_aktif)
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-label-sm font-label-sm font-bold">Aktif</span>
                      @else
                        <span class="px-2 py-0.5 rounded-full bg-surface-container text-outline text-label-sm font-label-sm">Nonaktif</span>
                      @endif
                    </td>
                  </tr>
                  @empty
                  <tr><td colspan="4" class="px-4 py-10 text-center text-on-surface-variant">Belum ada data jasa &amp; layanan.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- ===================== TAB FARMASI ===================== --}}
      <div x-show="activeTab === 'farmasi'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
          {{-- Obat Terlaris --}}
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40 flex items-center gap-2">
              <span class="material-symbols-outlined text-emerald-600 text-[20px]">star</span>
              <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Obat Terlaris Bulan Ini</h3>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
              <table class="w-full text-body-sm font-body-sm">
                <thead>
                  <tr class="bg-[#F8FAFC] border-b border-outline-variant/30">
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">#</th>
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Nama Obat</th>
                    <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Terjual</th>
                    <th class="px-4 py-3 text-right text-label-sm font-label-sm text-on-surface-variant uppercase">Nilai</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15">
                  @forelse($obatTerlaris as $ot)
                  <tr class="hover:bg-surface-container-low/50 transition-colors">
                    <td class="px-4 py-2.5 font-bold text-on-surface-variant">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2.5 font-semibold text-on-surface">{{ $ot->nama_item }}</td>
                    <td class="px-4 py-2.5 text-center"><span class="bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded-lg text-label-md font-label-md">{{ $ot->total_terjual }}</span></td>
                    <td class="px-4 py-2.5 text-right text-on-surface font-semibold">Rp {{ number_format($ot->total_nilai, 0, ',', '.') }}</td>
                  </tr>
                  @empty
                  <tr><td colspan="4" class="px-4 py-10 text-center text-on-surface-variant">Belum ada data penjualan obat.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          {{-- Stok Menipis --}}
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant/20 bg-surface-container-low/40 flex items-center gap-2">
              <span class="material-symbols-outlined text-error text-[20px]">warning</span>
              <h3 class="text-headline-sm font-headline-sm font-bold text-on-surface">Stok Menipis (&le; 10)</h3>
              @if($obatStokRendah->count() > 0)
              <span class="ml-auto bg-error text-white text-label-sm font-label-sm px-2 py-0.5 rounded-full font-bold">{{ $obatStokRendah->count() }} item</span>
              @endif
            </div>
            <div class="overflow-x-auto custom-scrollbar">
              <table class="w-full text-body-sm font-body-sm">
                <thead>
                  <tr class="bg-[#F8FAFC] border-b border-outline-variant/30">
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Nama Obat</th>
                    <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase">Kategori</th>
                    <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase">Stok</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15">
                  @forelse($obatStokRendah as $os)
                  <tr class="hover:bg-surface-container-low/50 transition-colors">
                    <td class="px-4 py-2.5 font-semibold text-on-surface">{{ $os->nama_obat }}</td>
                    <td class="px-4 py-2.5 text-on-surface-variant">{{ $os->kategori }}</td>
                    <td class="px-4 py-2.5 text-center">
                      <span class="inline-block px-2 py-0.5 rounded-lg font-bold text-label-md font-label-md {{ $os->stok == 0 ? 'bg-error text-white' : 'bg-error-container text-error' }}">
                        {{ $os->stok }}
                      </span>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="3" class="px-4 py-10 text-center">
                      <div class="flex flex-col items-center gap-2 text-emerald-600">
                        <span class="material-symbols-outlined text-4xl">inventory_2</span>
                        <span class="text-label-md font-label-md font-bold">Semua stok aman!</span>
                      </div>
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Chart Kunjungan
  const kunjunganData = @json($kunjunganHarian);
  if (document.getElementById('chartKunjungan')) {
    new Chart(document.getElementById('chartKunjungan'), {
      type: 'bar',
      data: {
        labels: kunjunganData.map(d => {
          const date = new Date(d.tanggal_kunjungan);
          return date.getDate();
        }),
        datasets: [{
          label: 'Pasien Baru',
          data: kunjunganData.map(d => d.baru),
          backgroundColor: 'rgba(16,185,129,0.7)',
          borderRadius: 4,
          stack: 'stack0',
        },{
          label: 'Pasien Lama',
          data: kunjunganData.map(d => d.lama),
          backgroundColor: 'rgba(59,130,246,0.7)',
          borderRadius: 4,
          stack: 'stack0',
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#e5e7eb' }, ticks: { precision: 0 } },
          x: { grid: { display: false }, title: { display: true, text: 'Tanggal' } }
        }
      }
    });
  }

  // Chart Pendapatan
  const pendapatanData = @json($pendapatanHarian);
  if (document.getElementById('chartPendapatan')) {
    new Chart(document.getElementById('chartPendapatan'), {
      type: 'line',
      data: {
        labels: pendapatanData.map(d => {
          const date = new Date(d.tanggal);
          return date.getDate();
        }),
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: pendapatanData.map(d => d.total_pendapatan),
          borderColor: '#00685f',
          backgroundColor: 'rgba(0,104,95,0.1)',
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: '#00685f',
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: '#e5e7eb' },
            ticks: { callback: v => 'Rp ' + (v/1000).toLocaleString('id-ID') + 'K' }
          },
          x: { grid: { display: false }, title: { display: true, text: 'Tanggal' } }
        }
      }
    });
  }
});
</script>
</body>
</html>

<!DOCTYPE html><html lang="id" style=""><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><title>Kasir &amp; Pembayaran - PUSDIG Puskesmas Rawajitu Timur</title>@include('partials.meta-tags', ['title' => 'Kasir & Pembayaran'])<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}} [x-cloak]{display:none!important;} .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #00685f #f1f5f9; } .custom-scrollbar::-webkit-scrollbar { width: 8px; display: block !important; } .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; } .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #00685f; border-radius: 8px; } .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #0f766e; }</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "surface-container-high": "#e2e7ff", "background": "#faf8ff", "surface-container-highest": "#dae2fd", "surface-dim": "#d2d9f4", "inverse-on-surface": "#eef0ff", "secondary-fixed-dim": "#80d5cb", "on-secondary-fixed": "#00201d", "on-background": "#131b2e", "surface-variant": "#dae2fd", "tertiary-fixed-dim": "#4fdbc8", "on-primary-fixed-variant": "#005049", "outline": "#6d7a77", "surface-container": "#eaedff", "on-tertiary": "#ffffff", "on-secondary-fixed-variant": "#00504a", "on-secondary-container": "#006f67", "outline-variant": "#bcc9c6", "on-primary-fixed": "#00201d", "on-tertiary-container": "#f4fffb", "error": "#ba1a1a", "primary": "#00685f", "tertiary-container": "#008376", "on-tertiary-fixed-variant": "#005048", "on-tertiary-fixed": "#00201c", "surface-tint": "#006a61", "on-surface": "#131b2e", "on-primary-container": "#f4fffc", "surface": "#faf8ff", "on-error-container": "#93000a", "secondary": "#006a63", "tertiary-fixed": "#71f8e4", "primary-fixed": "#89f5e7", "on-surface-variant": "#3d4947", "surface-container-lowest": "#ffffff", "error-container": "#ffdad6", "on-primary": "#ffffff", "on-secondary": "#ffffff", "inverse-primary": "#6bd8cb", "inverse-surface": "#283044", "on-error": "#ffffff", "secondary-fixed": "#9cf2e8", "primary-container": "#008378", "secondary-container": "#99efe5", "surface-bright": "#faf8ff", "primary-fixed-dim": "#6bd8cb", "tertiary": "#00685d", "surface-container-low": "#f2f3ff" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "space-xl": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-md": "1rem", "margin-lg": "2rem", "gutter-lg": "1.5rem" }, "fontFamily": { "headline-xl": [ "Plus Jakarta Sans" ], "label-sm": [ "Inter" ], "label-lg": [ "Inter" ], "label-md": [ "Inter" ], "body-lg": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ] }, "fontSize": { "headline-xl": [ "2rem", { "lineHeight": "2.5rem", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-sm": [ "0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "700" } ], "label-lg": [ "0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "600" } ], "label-md": [ "0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.02em", "fontWeight": "600" } ], "body-lg": [ "1rem", { "lineHeight": "1.5rem", "fontWeight": "400" } ], "headline-md": [ "1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "headline-sm": [ "1.125rem", { "lineHeight": "1.5rem", "letterSpacing": "0", "fontWeight": "600" } ], "body-sm": [ "0.75rem", { "lineHeight": "1.125rem", "fontWeight": "400" } ], "body-md": [ "0.875rem", { "lineHeight": "1.375rem", "fontWeight": "400" } ], "headline-lg": [ "1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "700" } ] } } } };</script></head>
<body class="bg-[#F0FDFA] font-body-md text-on-surface antialiased"
      x-data="{
        sidebarOpen: false,
        bayarModalOpen: false,
        selectedPendaftaran: null,
        tarifPoli: 0,
        obatsList: {{ json_encode($obats) }},
        jasaLayanansList: {{ json_encode($jasaLayanans ?? []) }},
        selectedObats: [],
        layananTambahan: [],
        diskon: 0,
        metodePembayaran: 'Cash',
        jumlahDibayar: 0,
        catatan: '',

        openBayarModal(p) {
          this.selectedPendaftaran = p;
          let foundPoli = {{ json_encode($polikliniks) }}.find(poli => poli.nama_poli === p.poli_tujuan);
          this.tarifPoli = foundPoli ? foundPoli.tarif_praktek : 15000;
          this.selectedObats = [];
          this.layananTambahan = [];
          this.diskon = (p.status_bpjs === 'BPJS' || p.jenis_kunjungan === 'BPJS') ? (this.tarifPoli) : 0;
          this.metodePembayaran = (p.status_bpjs === 'BPJS') ? 'BPJS / Gratis' : 'Cash';
          this.jumlahDibayar = 0;
          this.catatan = '';
          this.bayarModalOpen = true;

          // Auto-fill tanggal & waktu keluar dari perangkat
          this.$nextTick(() => {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const todayStr = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate());
            const timeStr  = pad(now.getHours()) + ':' + pad(now.getMinutes());

            const tglEl   = document.getElementById('inputTanggalKeluar');
            const waktuEl = document.getElementById('inputWaktuKeluar');
            if (tglEl   && !tglEl.value)   tglEl.value   = todayStr;
            if (waktuEl && !waktuEl.value) waktuEl.value = timeStr;
          });
        },

        addObat() {
          this.selectedObats.push({ id: '', jumlah: 1, harga: 0 });
        },
        removeObat(index) {
          this.selectedObats.splice(index, 1);
        },
        onObatChange(index, id) {
          let ob = this.obatsList.find(o => o.id == id);
          if(ob) {
            this.selectedObats[index].harga = ob.harga;
          }
        },
        addLayanan() {
          this.layananTambahan.push({ nama: '', jumlah: 1, harga: 0 });
        },
        removeLayanan(index) {
          this.layananTambahan.splice(index, 1);
        },
        onLayananSelect(index, name) {
          let found = this.jasaLayanansList.find(j => j.nama_layanan.toLowerCase() === (name || '').trim().toLowerCase());
          if(found) {
            this.layananTambahan[index].harga = found.tarif;
          }
        },
        getTotalObat() {
          return this.selectedObats.reduce((sum, item) => sum + ((item.harga || 0) * (item.jumlah || 1)), 0);
        },
        getTotalLayanan() {
          return this.layananTambahan.reduce((sum, item) => sum + ((item.harga || 0) * (item.jumlah || 1)), 0);
        },
        getSubtotal() {
          return (parseInt(this.tarifPoli) || 0) + this.getTotalObat() + this.getTotalLayanan();
        },
        getTotalBayar() {
          if (this.metodePembayaran === 'BPJS / Gratis') return 0;
          return Math.max(0, this.getSubtotal() - (parseInt(this.diskon) || 0));
        },
        getKembalian() {
          if (this.metodePembayaran === 'BPJS / Gratis') return 0;
          return Math.max(0, (parseInt(this.jumlahDibayar) || 0) - this.getTotalBayar());
        },
        formatRupiah(num) {
          return 'Rp ' + (num || 0).toLocaleString('id-ID');
        }
      }">

@include('partials.sidebar')

<div class="lg:pl-64">
  {{-- Header --}}
  <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
    {{-- Mobile hamburger --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
      <span class="material-symbols-outlined text-[22px]">menu</span>
    </button>
    <div class="flex-1 max-w-lg">
      <form method="GET" action="{{ route('kasir.index') }}" class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Pasien (No. RM, NIK, atau Nama)... [Ctrl+K]" type="text"/>
      </form>
    </div>
    <div class="flex items-center gap-space-md">
      <div class="hidden xl:flex items-center gap-2"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold"><span class="material-symbols-outlined text-[14px]">verified</span>SatuSehat Terhubung</span><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold"><span class="material-symbols-outlined text-[14px]">sync</span>SIMPUS Terhubung</span></div>
      <div class="hidden lg:flex items-center gap-1 text-on-surface-variant font-label-md text-label-md bg-surface-container-low px-2.5 py-1 rounded-lg"><span class="material-symbols-outlined text-[16px]">calendar_today</span><span>Hari ini, {{ now()->translatedFormat('d F Y') }}</span></div>
      <button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error text-on-error font-label-sm text-[10px] font-bold leading-none">5</span></button>

    </div>
  </header>

  <main class="w-full pt-24 min-h-screen bg-[#F0FDFA] px-3 sm:px-4 lg:px-gutter-lg py-margin-md">
    <div class="flex flex-col space-y-6">

      {{-- Flash Success Message --}}
      @if(session('success'))
      <div id="flash-success" class="flex items-center justify-between p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-emerald-600 text-2xl">check_circle</span>
          <div>
            <p class="font-bold text-sm">{{ session('success') }}</p>
          </div>
        </div>
        @if(session('show_nota_id'))
        <a href="{{ route('kasir.nota', session('show_nota_id')) }}" target="_blank" class="px-3.5 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-bold hover:bg-emerald-700 transition-colors flex items-center gap-1 shadow-sm">
          <span class="material-symbols-outlined text-base">print</span> Cetak Nota Pembayaran
        </a>
        @endif
      </div>
      @endif

      {{-- Header & Title --}}
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-xs text-outline mb-1">
            <span class="text-primary font-semibold">Kasir & Keuangan</span>
            <span>•</span>
            <span class="text-on-surface-variant">Pembayaran & Status Antrean Pasien</span>
          </div>
          <h1 class="text-2xl font-bold text-on-surface tracking-tight">Kasir & Pembayaran Pasien</h1>
          <p class="text-sm text-on-surface-variant mt-0.5">Input biaya pelayanan poli, resep obat, layanan tambahan, serta penyelesaian pembayaran pasien.</p>
        </div>
      </div>

      {{-- Stats Cards --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 flex flex-col gap-1 border-t-4 border-t-primary shadow-sm">
          <span class="text-xs text-on-surface-variant">Total Transaksi Hari Ini</span>
          <span class="text-2xl font-bold text-on-surface">{{ $stats['total_transaksi'] }}</span>
          <span class="text-xs text-emerald-600 font-semibold">Nota Terbit</span>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 flex flex-col gap-1 border-t-4 border-t-emerald-500 shadow-sm">
          <span class="text-xs text-on-surface-variant">Omzet Hari Ini</span>
          <span class="text-2xl font-bold text-emerald-700">Rp {{ number_format($stats['total_omzet'], 0, ',', '.') }}</span>
          <span class="text-xs text-on-surface-variant">Penerimaan Kasir</span>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 flex flex-col gap-1 border-t-4 border-t-amber-500 shadow-sm">
          <span class="text-xs text-on-surface-variant">Menunggu Pembayaran</span>
          <span class="text-2xl font-bold text-amber-600">{{ $stats['pasien_menunggu'] }}</span>
          <span class="text-xs text-on-surface-variant">Perlu Diproses</span>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 flex flex-col gap-1 border-t-4 border-t-blue-500 shadow-sm">
          <span class="text-xs text-on-surface-variant">Pasien Selesai</span>
          <span class="text-2xl font-bold text-blue-600">{{ $stats['pasien_selesai'] }}</span>
          <span class="text-xs text-on-surface-variant">Total Selesai Lunas</span>
        </div>
      </div>

      {{-- Table / Filter Pasien --}}
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between p-4 border-b border-outline-variant/30 flex-wrap gap-3 bg-surface-container-low/40">
          <div class="flex items-center gap-2">
            <a href="{{ route('kasir.index', ['status' => 'menunggu']) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $statusFilter === 'menunggu' ? 'bg-primary text-white shadow-sm' : 'bg-white border text-on-surface-variant hover:bg-gray-50' }}">
              Menunggu Pembayaran ({{ $stats['pasien_menunggu'] }})
            </a>
            <a href="{{ route('kasir.index', ['status' => 'selesai']) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $statusFilter === 'selesai' ? 'bg-primary text-white shadow-sm' : 'bg-white border text-on-surface-variant hover:bg-gray-50' }}">
              Selesai / Riwayat ({{ $stats['pasien_selesai'] }})
            </a>
          </div>

          <form method="GET" action="{{ route('kasir.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <input name="search" value="{{ $search ?? '' }}" class="px-3 py-1.5 bg-white border border-outline-variant/60 rounded-lg text-xs text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari No. RM / Nama..."/>
            <button type="submit" class="px-3 py-1.5 bg-primary text-white text-xs font-bold rounded-lg hover:bg-[#0F766E]">Cari</button>
          </form>
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-[560px] custom-scrollbar">
          <table class="w-full text-left border-collapse">
            <thead class="sticky top-0 z-10 shadow-sm">
              <tr class="border-b border-outline-variant/40 bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider">
                <th class="py-3 px-4">No. Antrean</th>
                <th class="py-3 px-4">Pasien & No. RM</th>
                <th class="py-3 px-4">Poli Tujuan</th>
                <th class="py-3 px-4">Jenis / BPJS</th>
                <th class="py-3 px-4">Waktu Masuk</th>
                <th class="py-3 px-4">Status Antrean</th>
                <th class="py-3 px-4 text-right">Aksi Pembayaran</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20 text-xs">
              @forelse($pendaftarans as $p)
              <tr class="hover:bg-teal-50/40 transition-colors">
                <td class="py-3 px-4 font-mono font-bold text-primary text-sm">{{ $p->no_antrian }}</td>
                <td class="py-3 px-4">
                  <div class="font-bold text-on-surface text-sm">{{ $p->nama_lengkap ?? '-' }}</div>
                  <div class="text-outline font-mono text-[11px]">RM: {{ $p->no_rm }}</div>
                </td>
                <td class="py-3 px-4 font-semibold text-on-surface-variant">{{ $p->poli_tujuan }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $p->status_bpjs === 'BPJS' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                    {{ $p->status_bpjs ?? 'Umum' }}
                  </span>
                </td>
                {{-- Waktu Masuk / Berobat --}}
                <td class="py-3 px-4">
                  @if($p->waktu_berobat)
                    <div class="flex items-center gap-1 text-primary font-mono font-bold">
                      <span class="material-symbols-outlined text-[13px]">schedule</span>
                      {{ $p->waktu_berobat->format('H:i') }}
                    </div>
                    <div class="text-[10px] text-outline mt-0.5">{{ $p->waktu_berobat->format('d/m/Y') }}</div>
                  @else
                    <span class="text-gray-400">-</span>
                  @endif
                </td>
                <td class="py-3 px-4">
                  @if($p->status_antrean === 'Selesai')
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px] border border-emerald-300">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Selesai
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[11px] border border-amber-300">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Diproses
                    </span>
                  @endif
                </td>
                <td class="py-3 px-4 text-right">
                  @if($p->status_antrean === 'Selesai')
                    @php
                      $pembayaranItem = \App\Models\Pembayaran::where('pendaftaran_pasien_id', $p->id)->first();
                    @endphp
                    @if($pembayaranItem)
                      <a href="{{ route('kasir.nota', $pembayaranItem->id) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 bg-surface-container border border-outline-variant/60 rounded-lg text-primary font-bold hover:bg-primary hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-sm">print</span> Lihat Nota
                      </a>
                    @else
                      <span class="text-gray-400 font-semibold italic">Lunas</span>
                    @endif
                  @else
                    <button @click="openBayarModal({{ json_encode($p) }})" class="inline-flex items-center gap-1 px-3.5 py-1.5 bg-primary text-white rounded-lg font-bold hover:bg-[#0F766E] shadow-sm transition-all">
                      <span class="material-symbols-outlined text-sm">payments</span> Proses Kasir & Bayar
                    </button>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="py-8 text-center text-on-surface-variant italic">
                  Tidak ada data pendaftaran pasien di loket kasir saat ini.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($pendaftarans->hasPages())
        <div class="p-4 border-t border-outline-variant/30">
          {{ $pendaftarans->links() }}
        </div>
        @endif

        <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-xs font-semibold text-on-surface-variant bg-surface-container/20 rounded-b-xl">
          <span>Menampilkan <strong>{{ $pendaftarans->firstItem() ?? 0 }}-{{ $pendaftarans->lastItem() ?? 0 }}</strong> dari <strong>{{ $pendaftarans->total() }}</strong> antrean kasir</span>
          <span class="flex items-center gap-1 text-primary font-semibold">
            <span class="material-symbols-outlined text-[15px]">point_of_sale</span>
            Billing Kasir SIMPUS
          </span>
        </div>
      </div>

    </div>
  </main>
</div>

{{-- ===== MODAL INPUT PROSES KASIR & PEMBAYARAN ===== --}}
<div x-show="bayarModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
  <div @click.away="bayarModalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
    
    {{-- Header Modal --}}
    <div class="flex items-center justify-between px-6 py-4 bg-surface-container-low border-b border-outline-variant/40 shrink-0">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">
          <span class="material-symbols-outlined text-2xl">point_of_sale</span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-on-surface">Kasir & Pembayaran Pasien</h2>
          <p class="text-xs text-on-surface-variant" x-text="'No. Antrean: ' + (selectedPendaftaran?.no_antrian || '-') + ' | Poli: ' + (selectedPendaftaran?.poli_tujuan || '-')"></p>
        </div>
      </div>
      <button @click="bayarModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-gray-200 transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    {{-- Body Modal (Scrollable) --}}
    <form method="POST" action="{{ route('kasir.store') }}" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      <input type="hidden" name="pendaftaran_pasien_id" :value="selectedPendaftaran?.id">

      <div class="px-6 py-5 flex flex-col gap-5 flex-1 overflow-y-auto custom-scrollbar">

        {{-- Data Ringkasan Pasien --}}
        <div class="p-3.5 rounded-xl bg-teal-50 border border-teal-200 text-teal-950 flex flex-wrap justify-between items-center gap-2">
          <div>
            <div class="text-xs font-bold uppercase text-teal-700">Pasien Terdaftar</div>
            <div class="font-bold text-base" x-text="selectedPendaftaran?.nama_lengkap"></div>
            <div class="text-xs text-teal-800" x-text="'No. RM: ' + (selectedPendaftaran?.no_rm || '-')"></div>
          </div>
          <div class="text-right">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                  :class="selectedPendaftaran?.status_bpjs === 'BPJS' ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-white'"
                  x-text="selectedPendaftaran?.status_bpjs || 'Umum'"></span>
          </div>
        </div>

        {{-- 1. Biaya Pelayanan Poli --}}
        <div class="border rounded-xl p-4 bg-gray-50/50 space-y-2">
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-on-surface flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-base">medical_services</span>
              <span>1. Tarip / Jasa Pelayanan Poliklinik</span>
            </label>
            <span class="text-xs text-outline" x-text="selectedPendaftaran?.poli_tujuan"></span>
          </div>
          <div class="relative">
            <span class="absolute left-3 top-2.5 text-xs font-bold text-gray-500">Rp</span>
            <input type="number" name="tarif_poli" x-model="tarifPoli" class="w-full pl-9 pr-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-sm font-bold text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary" placeholder="0">
          </div>
        </div>

        {{-- 2. Input Jasa & Layanan --}}
        <div class="border rounded-xl p-4 bg-gray-50/50 space-y-3">
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-on-surface flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-base">home_repair_service</span>
              <span>2. Jasa &amp; Layanan (Tindakan, Lab, Surat, dll)</span>
            </label>
            <button type="button" @click="addLayanan()" class="text-xs font-bold text-primary hover:text-teal-800 flex items-center gap-0.5">
              <span class="material-symbols-outlined text-base">add_circle</span> + Tambah Jasa &amp; Layanan
            </button>
          </div>

          <template x-if="layananTambahan.length === 0">
            <div class="p-3 rounded-lg bg-white border border-dashed border-outline-variant/60 text-center">
              <p class="text-xs text-gray-400 italic">Belum ada Jasa &amp; Layanan yang ditambahkan. Klik <strong class="text-primary font-semibold">+ Tambah Jasa &amp; Layanan</strong> jika terdapat tindakan/layanan.</p>
            </div>
          </template>

          <div class="space-y-2">
            <template x-for="(lay, index) in layananTambahan" :key="index">
              {{-- Mobile: 2 baris. Desktop: 1 baris --}}
              <div class="bg-white p-2.5 rounded-lg border border-gray-200 shadow-sm space-y-2">
                {{-- Baris 1: Nama Layanan --}}
                <input type="text" :name="'layanan['+index+'][nama]'" x-model="lay.nama"
                  list="daftarJasaKasir"
                  @input="onLayananSelect(index, $event.target.value)"
                  @change="onLayananSelect(index, $event.target.value)"
                  placeholder="Pilih atau ketik Jasa / Layanan..."
                  class="w-full px-2.5 py-1.5 border border-outline-variant/60 rounded-md text-xs font-medium focus:ring-1 focus:ring-primary focus:border-primary">
                {{-- Baris 2: Qty | Harga | Subtotal | Hapus --}}
                <div class="flex items-center gap-2">
                  <div class="w-20 flex-shrink-0">
                    <input type="number" :name="'layanan['+index+'][jumlah]'" x-model="lay.jumlah"
                      min="1" class="w-full px-2 py-1.5 border border-outline-variant/60 rounded-md text-xs font-semibold text-center" placeholder="Qty">
                  </div>
                  <div class="flex-1 relative">
                    <span class="absolute left-2.5 top-1.5 text-[11px] text-gray-400 font-semibold">Rp</span>
                    <input type="number" :name="'layanan['+index+'][harga]'" x-model="lay.harga"
                      class="w-full pl-7 pr-2 py-1.5 border border-outline-variant/60 rounded-md text-xs font-semibold text-right font-mono" placeholder="Tarif">
                  </div>
                  <div class="text-right font-bold text-xs text-teal-800 font-mono whitespace-nowrap"
                    x-text="formatRupiah((lay.harga || 0) * (lay.jumlah || 1))"></div>
                  <button type="button" @click="removeLayanan(index)"
                    class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50 flex-shrink-0" title="Hapus">
                    <span class="material-symbols-outlined text-base">delete</span>
                  </button>
                </div>
              </div>
            </template>

            <datalist id="daftarJasaKasir">
              <template x-for="j in jasaLayanansList" :key="j.id">
                <option :value="j.nama_layanan" x-text="j.nama_layanan + ' (Rp ' + (j.tarif || 0).toLocaleString('id-ID') + ')'"></option>
              </template>
            </datalist>
          </div>
        </div>

        {{-- 3. Input Resep Obat-obatan --}}
        <div class="border rounded-xl p-4 bg-gray-50/50 space-y-3">
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-on-surface flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-base">prescriptions</span>
              <span>3. Resep &amp; Obat-obatan Farmasi</span>
            </label>
            <button type="button" @click="addObat()" class="text-xs font-bold text-primary hover:text-teal-800 flex items-center gap-0.5">
              <span class="material-symbols-outlined text-base">add_circle</span> + Tambah Obat
            </button>
          </div>

          <template x-if="selectedObats.length === 0">
            <div class="p-3 rounded-lg bg-white border border-dashed border-outline-variant/60 text-center">
              <p class="text-xs text-gray-400 italic">Belum ada obat yang ditambahkan. Klik <strong class="text-primary font-semibold">+ Tambah Obat</strong> jika ada resep obat.</p>
            </div>
          </template>

          <div class="space-y-2">
            <template x-for="(obItem, index) in selectedObats" :key="index">
              {{-- Mobile: 2 baris. Desktop: 1 baris --}}
              <div class="bg-white p-2.5 rounded-lg border border-gray-200 shadow-sm space-y-2">
                {{-- Baris 1: Pilih Obat --}}
                <select :name="'obats['+index+'][id]'" x-model="obItem.id"
                  @change="onObatChange(index, $event.target.value)"
                  class="w-full px-2.5 py-1.5 border border-outline-variant/60 rounded-md text-xs focus:ring-1 focus:ring-primary focus:border-primary">
                  <option value="">-- Pilih Obat --</option>
                  <template x-for="o in obatsList" :key="o.id">
                    <option :value="o.id" x-text="o.nama_obat + ' (' + o.satuan + ') - Rp ' + (o.harga || 0).toLocaleString('id-ID') + ' [Stok: ' + o.stok + ']'"></option>
                  </template>
                </select>
                {{-- Baris 2: Qty | Harga | Subtotal | Hapus --}}
                <div class="flex items-center gap-2">
                  <div class="w-20 flex-shrink-0">
                    <input type="number" :name="'obats['+index+'][jumlah]'" x-model="obItem.jumlah"
                      min="1" class="w-full px-2 py-1.5 border border-outline-variant/60 rounded-md text-xs font-semibold text-center" placeholder="Qty">
                  </div>
                  <div class="flex-1 relative">
                    <span class="absolute left-2.5 top-1.5 text-[11px] text-gray-400 font-semibold">Rp</span>
                    <input type="number" :name="'obats['+index+'][harga]'" x-model="obItem.harga"
                      class="w-full pl-7 pr-2 py-1.5 border border-outline-variant/60 rounded-md text-xs font-semibold text-right font-mono" placeholder="Harga">
                  </div>
                  <div class="text-right font-bold text-xs text-teal-800 font-mono whitespace-nowrap"
                    x-text="formatRupiah((obItem.harga || 0) * (obItem.jumlah || 1))"></div>
                  <button type="button" @click="removeObat(index)"
                    class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50 flex-shrink-0" title="Hapus Obat">
                    <span class="material-symbols-outlined text-base">delete</span>
                  </button>
                </div>
              </div>
            </template>
          </div>
        </div>

        {{-- 4. Ringkasan Total & Pembayaran --}}
        <div class="p-4 rounded-xl bg-slate-900 text-white space-y-3 shadow-lg">
          <div class="flex justify-between text-xs text-slate-300">
            <span>Subtotal Seluruh Biaya:</span>
            <span class="font-bold text-white text-sm" x-text="formatRupiah(getSubtotal())"></span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-800">
            <div>
              <label class="block text-[11px] text-slate-300 font-semibold mb-1">Diskon / Potongan (Rp)</label>
              <input type="number" name="diskon" x-model="diskon" class="w-full px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-xs font-bold text-white focus:outline-none focus:ring-1 focus:ring-teal-400">
            </div>

            <div>
              <label class="block text-[11px] text-slate-300 font-semibold mb-1">Metode Pembayaran</label>
              <select name="metode_pembayaran" x-model="metodePembayaran" class="w-full px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-xs font-bold text-white focus:outline-none focus:ring-1 focus:ring-teal-400">
                <option value="Cash">Cash (Tunai)</option>
                <option value="QRIS / Transfer">QRIS / Transfer Bank</option>
                <option value="BPJS / Gratis">BPJS / Gratis (Ditanggung)</option>
              </select>
            </div>
          </div>

          <div class="pt-2 border-t border-slate-800 flex justify-between items-center">
            <span class="text-sm font-bold text-teal-400">TOTAL HARUS DIBAYAR:</span>
            <span class="text-2xl font-black text-teal-400" x-text="formatRupiah(getTotalBayar())"></span>
          </div>

          <template x-if="metodePembayaran !== 'BPJS / Gratis'">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-800">
              <div>
                <label class="block text-[11px] text-slate-300 font-semibold mb-1">Uang Diterima / Dibayar (Rp) <span class="text-red-400">*</span></label>
                <input type="number" name="jumlah_dibayar" x-model="jumlahDibayar" required class="w-full px-3 py-1.5 bg-white text-slate-900 rounded-lg text-sm font-black focus:outline-none focus:ring-2 focus:ring-teal-500">
              </div>
              <div>
                <label class="block text-[11px] text-slate-300 font-semibold mb-1">Uang Kembalian</label>
                <div class="px-3 py-1.5 bg-slate-800 rounded-lg text-sm font-bold text-emerald-400" x-text="formatRupiah(getKembalian())"></div>
              </div>
            </div>
          </template>

          <template x-if="metodePembayaran === 'BPJS / Gratis'">
            <input type="hidden" name="jumlah_dibayar" value="0">
          </template>

        </div>

        {{-- Waktu Keluar & Catatan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">
              Tanggal &amp; Waktu Keluar Pasien
              <span class="font-normal text-outline text-[10px] ml-1">(dari perangkat, dapat diubah)</span>
            </label>
            <div class="flex gap-2">
              <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-2.5 top-2 text-[14px] text-outline">calendar_today</span>
                <input type="date" name="tanggal_keluar" id="inputTanggalKeluar"
                  class="w-full pl-8 pr-2 py-1.5 border border-outline-variant/60 rounded-lg text-xs font-semibold text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary bg-white">
              </div>
              <div class="relative w-28">
                <span class="material-symbols-outlined absolute left-2.5 top-2 text-[14px] text-outline">schedule</span>
                <input type="time" name="waktu_keluar" id="inputWaktuKeluar"
                  class="w-full pl-8 pr-2 py-1.5 border border-outline-variant/60 rounded-lg text-xs font-semibold text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary bg-white">
              </div>
            </div>
            <p class="text-[10px] text-outline mt-0.5 flex items-center gap-0.5">
              <span class="material-symbols-outlined text-[11px]">info</span>
              Tanggal &amp; waktu otomatis dari perangkat.
            </p>
          </div>
          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Catatan Tambahan Kasir (Opsional)</label>
            <input type="text" name="catatan" x-model="catatan" class="w-full px-3 py-1.5 border border-outline-variant/60 rounded-lg text-xs" placeholder="cth: Lunas via Kasir Pukul 10:30">
          </div>
        </div>

      </div>

      {{-- Modal Footer --}}
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low shrink-0">
        <button type="button" @click="bayarModalOpen = false" class="px-4 py-2 border border-outline-variant/60 rounded-lg text-xs font-semibold text-on-surface-variant hover:bg-gray-100">
          Batal
        </button>
        <button type="submit" class="flex items-center gap-2 px-6 py-2 bg-primary text-white rounded-lg text-xs font-bold hover:bg-[#0F766E] shadow-md transition-all">
          <span class="material-symbols-outlined text-base">check_circle</span>
          Simpan & Process Lunas (Selesai)
        </button>
      </div>
    </form>

  </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>

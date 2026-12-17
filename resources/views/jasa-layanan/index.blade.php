<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Jasa & Layanan - PUSDIG Puskesmas Rawajitu Timur</title>
@include('partials.meta-tags', ['title' => 'Jasa & Layanan'])
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
  [x-cloak] { display: none !important; }
  /* Visible Custom Scrollbar */
  ::-webkit-scrollbar {
    width: 8px;
    height: 8px;
  }
  ::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 6px;
  }
  ::-webkit-scrollbar-thumb {
    background: #00685f;
    border-radius: 6px;
  }
  ::-webkit-scrollbar-thumb:hover {
    background: #0f766e;
  }
  .custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: #00685f #f1f5f9;
  }
</style>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-container-high":"#e2e7ff","outline":"#6d7a77","surface-container":"#eaedff","on-secondary-container":"#006f67","outline-variant":"#bcc9c6","error":"#ba1a1a","primary":"#00685f","on-surface":"#131b2e","on-primary-container":"#f4fffc","surface":"#faf8ff","on-error-container":"#93000a","secondary":"#006a63","on-surface-variant":"#3d4947","surface-container-lowest":"#ffffff","error-container":"#ffdad6","on-primary":"#ffffff","on-secondary":"#ffffff","primary-container":"#008378","secondary-container":"#99efe5","tertiary":"#00685d","surface-container-low":"#f2f3ff"},spacing:{"space-xs":"0.25rem","space-xl":"2rem","margin-md":"1.5rem","margin":"1rem","gutter":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-md":"1rem","margin-lg":"2rem","gutter-lg":"1.5rem"},fontFamily:{"label-sm":["Inter"],"label-lg":["Inter"],"label-md":["Inter"],"body-sm":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"]},fontSize:{"label-sm":["0.6875rem",{"lineHeight":"0.875rem","letterSpacing":"0.04em","fontWeight":"700"}],"label-lg":["0.875rem",{"lineHeight":"1.25rem","letterSpacing":"0.01em","fontWeight":"600"}],"label-md":["0.75rem",{"lineHeight":"1rem","letterSpacing":"0.02em","fontWeight":"600"}],"body-sm":["0.75rem",{"lineHeight":"1.125rem","fontWeight":"400"}],"body-md":["0.875rem",{"lineHeight":"1.375rem","fontWeight":"400"}],"headline-sm":["1.125rem",{"lineHeight":"1.5rem","letterSpacing":"0","fontWeight":"600"}],"headline-lg":["1.5rem",{"lineHeight":"2rem","letterSpacing":"-0.015em","fontWeight":"700"}]}}}};
</script>
</head>
<body class="bg-[#F0FDFA] text-on-surface antialiased" 
      x-data="{ 
        sidebarOpen: false,
        editModalOpen: false,
        createModalOpen: false, 
        formAction: '', 
        selected: [],
        selectAll: false,
        allIds: {{ json_encode($jasaLayanans->pluck('id')) }},
        toggleSelectAll() {
          this.selected = this.selectAll ? [...this.allIds] : [];
        },
        updateSelectAllState() {
          this.selectAll = this.allIds.length > 0 && this.selected.length === this.allIds.length;
        },
        editLayanan: { 
          id: '', 
          kode_layanan: '', 
          nama_layanan: '', 
          tarif: '', 
          satuan: '', 
          keterangan: '', 
          is_aktif: true 
        },
        openEditModal(l) {
          this.editLayanan = {
            id: l.id,
            kode_layanan: l.kode_layanan,
            nama_layanan: l.nama_layanan,
            tarif: l.tarif,
            satuan: l.satuan || 'Per Tindakan',
            keterangan: l.keterangan || '',
            is_aktif: Boolean(l.is_aktif)
          };
          this.formAction = '{{ url('jasa-layanan') }}/' + l.id;
          this.editModalOpen = true;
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
      <form method="GET" action="{{ route('jasa-layanan.index') }}" class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Jasa & Layanan (Kode, Nama, Satuan)..." type="text">
        @if($statusFilter)
          <input type="hidden" name="status" value="{{ $statusFilter }}">
        @endif
      </form>
    </div>
    <div class="flex items-center gap-space-md">
      <div class="hidden lg:flex items-center gap-1 text-on-surface-variant text-label-md font-label-md bg-surface-container-low px-2.5 py-1 rounded-lg">
        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
        <span>{{ now()->translatedFormat('d F Y') }}</span>
      </div>
    </div>
  </header>

  <main class="w-full pt-24 min-h-screen bg-[#F0FDFA] px-3 sm:px-4 lg:px-gutter-lg py-margin-md">
    <div class="flex flex-col w-full space-y-margin-lg">

      @if(session('success'))
      <div id="flash-success" class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <span class="font-label-lg text-label-lg font-semibold">{{ session('success') }}</span>
        <button @click="show = false" class="ml-auto text-emerald-500 hover:text-emerald-700">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
      @endif

      @if(session('error'))
      <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
        <span class="material-symbols-outlined text-red-600">error</span>
        <span class="font-label-lg text-label-lg font-semibold">{{ session('error') }}</span>
        <button @click="show = false" class="ml-auto text-red-500 hover:text-red-700">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
      @endif

      @if($errors->any())
      <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 shadow-sm">
        <span class="material-symbols-outlined text-red-600">warning</span>
        <div class="font-label-lg text-label-lg font-semibold">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
      @endif

      {{-- Page Header --}}
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-1">
            <span class="text-primary font-semibold">Manajemen Pelayanan</span>
            <span>&bull;</span>
            <span class="text-on-surface-variant">Master Data Jasa &amp; Tarif</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Jasa &amp; Layanan Puskesmas</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Kelola daftar seluruh jasa, tindakan medis, tes penunjang, beserta harga dan tarif layanan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          {{-- Download Template --}}
          <a href="{{ route('jasa-layanan.template') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/50 text-on-surface-variant rounded-lg text-label-md font-label-md font-semibold hover:bg-surface-container transition-colors" title="Download contoh format Excel">
            <span class="material-symbols-outlined text-lg text-emerald-600">download</span>
            <span class="hidden sm:inline">Contoh Format</span>
          </a>
          {{-- Import Excel --}}
          <label for="importExcelJasa" class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 bg-emerald-600 text-white rounded-lg text-label-md font-label-md font-bold hover:bg-emerald-700 transition-colors shadow-sm" title="Import data dari Excel">
            <span class="material-symbols-outlined text-lg">upload_file</span>
            <span class="hidden sm:inline">Import Excel</span>
          </label>
          <form id="importFormJasa" method="POST" action="{{ route('jasa-layanan.import') }}" enctype="multipart/form-data" class="hidden">
            @csrf
            <input id="importExcelJasa" type="file" name="file" accept=".xlsx,.xls,.csv"
              onchange="document.getElementById('importFormJasa').submit()">
          </form>
          <button type="button" @click="createModalOpen = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-all shadow-md">
            <span class="material-symbols-outlined text-lg">add_circle</span>
            <span>Tambah Jasa / Layanan</span>
          </button>
        </div>
      </div>

      {{-- Statistics Cards --}}
      <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        {{-- Total --}}
        <a href="{{ route('jasa-layanan.index') }}" class="p-4 rounded-xl border transition-all flex flex-col justify-between {{ empty($statusFilter) ? 'bg-white border-primary shadow-sm ring-2 ring-primary/20' : 'bg-white/70 border-outline-variant/40 hover:bg-white' }}">
          <div class="flex items-center justify-between">
            <span class="text-label-sm text-on-surface-variant font-semibold">Total Jasa &amp; Layanan</span>
            <span class="material-symbols-outlined text-primary text-[22px]">home_repair_service</span>
          </div>
          <div class="text-2xl font-bold text-on-surface mt-2">{{ $stats['total'] }}</div>
        </a>

        {{-- Aktif --}}
        <a href="{{ route('jasa-layanan.index', ['status' => 'aktif']) }}" class="p-4 rounded-xl border transition-all flex flex-col justify-between {{ $statusFilter === 'aktif' ? 'bg-white border-emerald-500 shadow-sm ring-2 ring-emerald-400/20' : 'bg-white/70 border-outline-variant/40 hover:bg-white' }}">
          <div class="flex items-center justify-between">
            <span class="text-label-sm text-on-surface-variant font-semibold">Layanan Aktif</span>
            <span class="material-symbols-outlined text-emerald-600 text-[22px]">check_circle</span>
          </div>
          <div class="text-2xl font-bold text-emerald-700 mt-2">{{ $stats['aktif'] }}</div>
        </a>

        {{-- Nonaktif --}}
        <a href="{{ route('jasa-layanan.index', ['status' => 'nonaktif']) }}" class="p-4 rounded-xl border transition-all flex flex-col justify-between {{ $statusFilter === 'nonaktif' ? 'bg-white border-amber-500 shadow-sm ring-2 ring-amber-400/20' : 'bg-white/70 border-outline-variant/40 hover:bg-white' }}">
          <div class="flex items-center justify-between">
            <span class="text-label-sm text-on-surface-variant font-semibold">Layanan Nonaktif</span>
            <span class="material-symbols-outlined text-amber-600 text-[22px]">pause_circle</span>
          </div>
          <div class="text-2xl font-bold text-amber-700 mt-2">{{ $stats['nonaktif'] }}</div>
        </a>

        {{-- Rata-rata Tarif --}}
        <div class="p-4 rounded-xl border bg-white/70 border-outline-variant/40 flex flex-col justify-between">
          <div class="flex items-center justify-between">
            <span class="text-label-sm text-on-surface-variant font-semibold">Rata-rata Tarif</span>
            <span class="material-symbols-outlined text-teal-600 text-[22px]">payments</span>
          </div>
          <div class="text-xl font-bold text-teal-800 mt-2">Rp {{ number_format($stats['rata_tarif'], 0, ',', '.') }}</div>
        </div>
      </div>

      {{-- Table Card --}}
      <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/40 overflow-hidden flex flex-col">
        
        {{-- Table Filter Header --}}
        <div class="p-4 border-b border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-surface-container-lowest">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">format_list_bulleted</span>
            <h2 class="font-bold text-on-surface text-label-lg">Daftar Tarif Jasa &amp; Layanan</h2>
            <span class="text-xs px-2.5 py-0.5 rounded-full bg-primary-container/20 text-primary font-bold">
              {{ $jasaLayanans->total() }} Data
            </span>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('jasa-layanan.index') }}" class="flex items-center gap-2">
              @if($search)
                <input type="hidden" name="search" value="{{ $search }}">
              @endif

              <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-outline-variant/60 text-xs font-semibold bg-white text-on-surface focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">-- Semua Status --</option>
                <option value="aktif" {{ $statusFilter === 'aktif' ? 'selected' : '' }}>Hanya Aktif</option>
                <option value="nonaktif" {{ $statusFilter === 'nonaktif' ? 'selected' : '' }}>Hanya Nonaktif</option>
              </select>
            </form>

            @if($search || $statusFilter)
            <a href="{{ route('jasa-layanan.index') }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-error text-xs font-semibold transition-colors">
              <span class="material-symbols-outlined text-sm">filter_alt_off</span>
              <span>Reset</span>
            </a>
            @endif
          </div>
        </div>

        {{-- Bulk Action Bar --}}
        <div x-show="selected.length > 0" x-cloak x-transition
             class="flex items-center justify-between p-3.5 bg-rose-50 border-b border-rose-200 text-rose-900">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-rose-600 text-xl">check_box</span>
            <span class="text-label-md font-bold">
              <span x-text="selected.length"></span> Jasa &amp; Layanan dipilih
            </span>
          </div>
          <form method="POST" action="{{ route('jasa-layanan.bulk-destroy') }}"
                @submit="return confirm('Apakah Anda yakin ingin menghapus ' + selected.length + ' data Jasa & Layanan yang dipilih?')"
                class="flex items-center gap-2">
            @csrf
            @method('DELETE')
            <template x-for="id in selected" :key="id">
              <input type="hidden" name="ids[]" :value="id">
            </template>
            <button type="button" @click="selected = []; selectAll = false" class="px-3 py-1.5 bg-white border border-rose-200 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition-colors">
              Batal
            </button>
            <button type="submit" class="flex items-center gap-1.5 px-3.5 py-1.5 bg-rose-600 text-white rounded-lg text-xs font-bold hover:bg-rose-700 transition-colors shadow-sm">
              <span class="material-symbols-outlined text-sm">delete</span>
              <span>Hapus Masal</span>
            </button>
          </form>
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-[560px] custom-scrollbar">
          <table class="w-full text-body-sm font-body-sm">
            <thead class="sticky top-0 z-10 shadow-sm">
              <tr class="bg-[#F8FAFC] border-b border-outline-variant/40">
                <th class="w-10 px-3 py-3 text-center">
                  <input type="checkbox" x-model="selectAll" @change="toggleSelectAll()" class="w-4 h-4 text-primary rounded border-outline-variant/60 focus:ring-primary focus:ring-offset-0 cursor-pointer" title="Pilih Semua">
                </th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Nama Jasa / Layanan</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Satuan</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Tarif / Harga (Rp)</th>
                <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
              @forelse($jasaLayanans as $jasa)
              <tr class="hover:bg-surface-container-low/60 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : 'bg-white' }}"
                  :class="selected.includes({{ $jasa->id }}) ? '!bg-rose-50/60' : ''">
                <td class="w-10 px-3 py-3 text-center" @click.stop>
                  <input type="checkbox" :value="{{ $jasa->id }}" x-model.number="selected" @change="updateSelectAllState()" class="w-4 h-4 text-primary rounded border-outline-variant/60 focus:ring-primary focus:ring-offset-0 cursor-pointer">
                </td>
                
                {{-- Kode --}}
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 rounded font-mono text-xs font-semibold bg-surface-container-high text-primary border border-primary/20">
                    {{ $jasa->kode_layanan }}
                  </span>
                </td>

                {{-- Nama Layanan & Keterangan --}}
                <td class="px-4 py-3">
                  <div class="font-bold text-on-surface text-label-lg font-label-lg">{{ $jasa->nama_layanan }}</div>
                  @if($jasa->keterangan)
                    <div class="text-xs text-on-surface-variant mt-0.5 line-clamp-1 text-outline">{{ $jasa->keterangan }}</div>
                  @endif
                </td>

                {{-- Satuan --}}
                <td class="px-4 py-3 text-on-surface-variant text-xs font-medium">
                  <span class="px-2 py-0.5 rounded bg-surface-container-low text-on-surface-variant border border-outline-variant/30">
                    {{ $jasa->satuan ?? 'Per Tindakan' }}
                  </span>
                </td>

                {{-- Tarif / Harga --}}
                <td class="px-4 py-3 text-on-surface">
                  <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold font-mono text-xs">
                    Rp {{ number_format($jasa->tarif, 0, ',', '.') }}
                  </span>
                </td>

                {{-- Status Aktif / Nonaktif Toggle --}}
                <td class="px-4 py-3 text-center">
                  <form method="POST" action="{{ route('jasa-layanan.toggle-status', $jasa->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold transition-transform hover:scale-105 {{ $jasa->is_aktif ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-gray-100 text-gray-500 border border-gray-300' }}" title="Klik untuk mengubah status">
                      <span class="w-1.5 h-1.5 rounded-full {{ $jasa->is_aktif ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                      <span>{{ $jasa->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                    </button>
                  </form>
                </td>

                {{-- Aksi --}}
                <td class="px-4 py-3 text-center">
                  <div class="flex items-center justify-center gap-1.5">
                    <button type="button" @click="openEditModal({{ json_encode($jasa) }})" class="p-1.5 bg-surface-container-low text-primary hover:bg-primary-container hover:text-on-primary-container rounded-lg transition-colors" title="Edit Jasa & Layanan">
                      <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>
                    <form method="POST" action="{{ route('jasa-layanan.destroy', $jasa->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jasa/layanan ini?')">
                      @csrf 
                      @method('DELETE')
                      <button type="submit" class="p-1.5 bg-error-container/50 text-error hover:bg-error-container rounded-lg transition-colors" title="Hapus Jasa & Layanan">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="px-4 py-16 text-center">
                  <div class="flex flex-col items-center gap-3 text-on-surface-variant">
                    <span class="material-symbols-outlined text-5xl text-outline">home_repair_service</span>
                    <p class="text-headline-sm font-headline-sm">Belum ada data Jasa &amp; Layanan</p>
                    <p class="text-body-md font-body-md text-outline max-w-md">Tambahkan daftar jasa medis, tindakan, atau surat administrasi yang dapat digunakan pada klinik dan kasir.</p>
                    <button type="button" @click="createModalOpen = true" class="mt-2 inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-xs font-bold hover:bg-[#0F766E] transition-colors shadow-sm">
                      <span class="material-symbols-outlined text-base">add_circle</span>
                      <span>Tambah Jasa &amp; Layanan Sekarang</span>
                    </button>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3 border-t border-outline-variant/30 bg-surface-container-low/40">
          <span class="text-xs text-on-surface-variant font-medium">
            Menampilkan {{ $jasaLayanans->firstItem() ?? 0 }} - {{ $jasaLayanans->lastItem() ?? 0 }} dari {{ $jasaLayanans->total() }} data
          </span>
          @if($jasaLayanans->hasPages())
          <div>{{ $jasaLayanans->links() }}</div>
          @endif
        </div>
      </div>
    </div>
  </main>
</div>

{{-- Create Modal --}}
<div x-show="createModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
  
  <div @click.away="createModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl">add_circle</span>
        <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Tambah Jasa &amp; Layanan</h2>
      </div>
      <button @click="createModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" action="{{ route('jasa-layanan.store') }}" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">
        
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Kode Layanan <span class="text-error">*</span></label>
          <input type="text" name="kode_layanan" value="{{ $nextKode }}" required placeholder="cth: JSA-001"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono font-semibold uppercase">
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Jasa / Layanan <span class="text-error">*</span></label>
          <input type="text" name="nama_layanan" required placeholder="cth: Surat Keterangan Sehat / Cek Gula Darah / Jahit Luka"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Tarif / Harga (Rp) <span class="text-error">*</span></label>
            <input type="number" name="tarif" required min="0" placeholder="25000"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono font-semibold">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Satuan Layanan</label>
            <input type="text" name="satuan" list="satuanList" placeholder="cth: Per Tindakan" value="Per Tindakan"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <datalist id="satuanList">
              <option value="Per Tindakan"></option>
              <option value="Per Pemeriksaan"></option>
              <option value="Per Surat"></option>
              <option value="Per Sesi"></option>
              <option value="Per Gigi"></option>
              <option value="Per Hari"></option>
            </datalist>
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Keterangan / Deskripsi (Opsional)</label>
          <textarea name="keterangan" rows="2" placeholder="Catatan atau rincian tindakan..."
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
        </div>

        <div class="flex items-center gap-2 p-3 bg-surface-container-low rounded-xl border border-outline-variant/30">
          <input type="checkbox" name="is_aktif" id="create_is_aktif" value="1" checked class="w-4 h-4 text-primary rounded border-outline focus:ring-primary">
          <label for="create_is_aktif" class="text-label-md font-label-md text-on-surface cursor-pointer select-none">
            Status Aktif (Tersedia untuk diproses di Pelayanan & Kasir)
          </label>
        </div>

      </div>
      
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50 shrink-0">
        <button type="button" @click="createModalOpen = false" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">
          Batal
        </button>
        <button type="submit" class="flex items-center gap-2 px-5 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' 1;">save</span>
          Simpan Jasa &amp; Layanan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
  
  <div @click.away="editModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl">edit_square</span>
        <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Edit Jasa &amp; Layanan</h2>
      </div>
      <button @click="editModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" :action="formAction" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      @method('PUT')
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">
        
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Kode Layanan <span class="text-error">*</span></label>
          <input type="text" name="kode_layanan" x-model="editLayanan.kode_layanan" required
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono font-semibold uppercase">
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Jasa / Layanan <span class="text-error">*</span></label>
          <input type="text" name="nama_layanan" x-model="editLayanan.nama_layanan" required
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Tarif / Harga (Rp) <span class="text-error">*</span></label>
            <input type="number" name="tarif" x-model="editLayanan.tarif" required min="0"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono font-semibold">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Satuan Layanan</label>
            <input type="text" name="satuan" x-model="editLayanan.satuan" list="satuanList"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Keterangan / Deskripsi (Opsional)</label>
          <textarea name="keterangan" x-model="editLayanan.keterangan" rows="2"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
        </div>

        <div class="flex items-center gap-2 p-3 bg-surface-container-low rounded-xl border border-outline-variant/30">
          <input type="checkbox" name="is_aktif" id="edit_is_aktif" value="1" :checked="editLayanan.is_aktif" @change="editLayanan.is_aktif = $event.target.checked" class="w-4 h-4 text-primary rounded border-outline focus:ring-primary">
          <label for="edit_is_aktif" class="text-label-md font-label-md text-on-surface cursor-pointer select-none">
            Status Aktif (Tersedia untuk diproses di Pelayanan & Kasir)
          </label>
        </div>

      </div>
      
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50 shrink-0">
        <button type="button" @click="editModalOpen = false" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">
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

</body>
</html>

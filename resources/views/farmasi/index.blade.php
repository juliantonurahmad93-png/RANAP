<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Obat & MBHP - PUSDIG Puskesmas Rawajitu Timur</title>
@include('partials.meta-tags', ['title' => 'Obat & MBHP'])
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
  @layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}}
  [x-cloak]{display:none!important;}
  ::-webkit-scrollbar {
    width: 8px;
    height: 8px;
  }
  ::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 8px;
  }
  ::-webkit-scrollbar-thumb {
    background-color: #00685f;
    border-radius: 8px;
  }
  ::-webkit-scrollbar-thumb:hover {
    background-color: #0f766e;
  }
  .custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: #00685f #f1f5f9;
  }
</style>
<script src="https://cdn.tailwindcss.com"></script>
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
        allIds: {{ json_encode($obats->pluck('id')) }},
        toggleSelectAll() {
          this.selected = this.selectAll ? [...this.allIds] : [];
        },
        updateSelectAllState() {
          this.selectAll = this.allIds.length > 0 && this.selected.length === this.allIds.length;
        },
        editObat: { kode_obat: '', nama_obat: '', kategori: '', satuan: '', harga: '', stok: '', keterangan: '' },
        openEditModal(o) {
          this.editObat = {
            kode_obat: o.kode_obat,
            nama_obat: o.nama_obat,
            kategori: o.kategori,
            satuan: o.satuan,
            harga: o.harga,
            stok: o.stok,
            keterangan: o.keterangan
          };
          this.formAction = '{{ url('farmasi') }}/' + o.id;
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
      <form method="GET" action="{{ route('farmasi.index') }}" class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Obat (Kode, Nama, Kategori)..." type="text">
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

      @if($errors->any())
      <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 shadow-sm">
        <span class="material-symbols-outlined text-red-600">error</span>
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
            <span class="text-primary font-semibold">Obat &amp; MBHP</span>
            <span>&bull;</span>
            <span class="text-on-surface-variant">Master Data Obat &amp; BMHP</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Obat &amp; MBHP</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Kelola daftar obat, BMHP (Bahan Medis Habis Pakai), harga jual, dan stok.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          {{-- Download Template --}}
          <a href="{{ route('farmasi.template') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/50 text-on-surface-variant rounded-lg text-label-md font-label-md font-semibold hover:bg-surface-container transition-colors" title="Download contoh format Excel">
            <span class="material-symbols-outlined text-lg text-emerald-600">download</span>
            <span class="hidden sm:inline">Contoh Format</span>
          </a>
          {{-- Import Excel --}}
          <label for="importExcelFarmasi" class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 bg-emerald-600 text-white rounded-lg text-label-md font-label-md font-bold hover:bg-emerald-700 transition-colors shadow-sm" title="Import data dari Excel">
            <span class="material-symbols-outlined text-lg">upload_file</span>
            <span class="hidden sm:inline">Import Excel</span>
          </label>
          <form id="importFormFarmasi" method="POST" action="{{ route('farmasi.import') }}" enctype="multipart/form-data" class="hidden">
            @csrf
            <input id="importExcelFarmasi" type="file" name="file" accept=".xlsx,.xls,.csv"
              onchange="document.getElementById('importFormFarmasi').submit()">
          </form>
          <a href="{{ route('farmasi.kategori.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/50 text-on-surface rounded-lg text-label-md font-label-md font-bold transition-colors">
            <span class="material-symbols-outlined text-lg">category</span>
            <span class="hidden sm:inline">Kategori</span>
          </a>
          <button type="button" @click="createModalOpen = true" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
            <span class="material-symbols-outlined text-lg">add_circle</span>
            <span>Tambah Obat</span>
          </button>
        </div>
      </div>

      {{-- Table Card --}}
      <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/40 overflow-hidden flex flex-col">
        {{-- Bulk Action Bar --}}
        <div x-show="selected.length > 0" x-cloak x-transition
             class="flex items-center justify-between p-3.5 bg-rose-50 border-b border-rose-200 text-rose-900">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-rose-600 text-xl">check_box</span>
            <span class="text-label-md font-bold">
              <span x-text="selected.length"></span> data obat/MBHP dipilih
            </span>
          </div>
          <form method="POST" action="{{ route('farmasi.bulk-destroy') }}"
                @submit="return confirm('Apakah Anda yakin ingin menghapus ' + selected.length + ' data obat/MBHP yang dipilih?')"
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

        <div class="overflow-x-auto overflow-y-auto max-h-[560px] custom-scrollbar min-h-[280px]">
          <table class="w-full text-body-sm font-body-sm">
            <thead class="sticky top-0 z-10 shadow-sm">
              <tr class="bg-[#F8FAFC] border-b border-outline-variant/40">
                <th class="w-10 px-3 py-3 text-center">
                  <input type="checkbox" x-model="selectAll" @change="toggleSelectAll()" class="w-4 h-4 text-primary rounded border-outline-variant/60 focus:ring-primary focus:ring-offset-0 cursor-pointer" title="Pilih Semua">
                </th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Nama Obat</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Harga (Rp)</th>
                <th class="px-4 py-3 text-center text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Stok</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
              @forelse($obats as $obat)
              <tr class="hover:bg-surface-container-low/60 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : 'bg-white' }}"
                  :class="selected.includes({{ $obat->id }}) ? '!bg-rose-50/60' : ''">
                <td class="w-10 px-3 py-3 text-center" @click.stop>
                  <input type="checkbox" :value="{{ $obat->id }}" x-model.number="selected" @change="updateSelectAllState()" class="w-4 h-4 text-primary rounded border-outline-variant/60 focus:ring-primary focus:ring-offset-0 cursor-pointer">
                </td>
                <td class="px-4 py-3 font-mono text-outline">{{ $obat->kode_obat }}</td>
                <td class="px-4 py-3">
                  <div class="font-semibold text-on-surface text-label-lg font-label-lg">{{ $obat->nama_obat }}</div>
                  <div class="text-xs text-on-surface-variant mt-0.5">Satuan: {{ $obat->satuan }}</div>
                </td>
                <td class="px-4 py-3 text-on-surface-variant">
                  <span class="px-2 py-0.5 rounded text-xs font-semibold bg-secondary-container text-on-secondary-container">{{ $obat->kategori }}</span>
                </td>
                <td class="px-4 py-3 text-on-surface">
                  <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold font-mono">
                    Rp {{ number_format($obat->harga, 0, ',', '.') }}
                  </span>
                </td>
                <td class="px-4 py-3 text-center font-bold {{ $obat->stok < 10 ? 'text-error' : 'text-primary' }}">
                  {{ $obat->stok }}
                </td>
                <td class="px-4 py-3 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <button type="button" @click="openEditModal({{ json_encode($obat) }})" class="p-1.5 bg-surface-container-low text-primary hover:bg-primary-container rounded-lg transition-colors" title="Edit Obat">
                      <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>
                    <form method="POST" action="{{ route('farmasi.destroy', $obat->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data obat ini?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="p-1.5 bg-error-container/50 text-error hover:bg-error-container rounded-lg transition-colors" title="Hapus Obat">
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
                    <span class="material-symbols-outlined text-5xl text-outline">prescriptions</span>
                    <p class="text-headline-sm font-headline-sm">Belum ada data Obat</p>
                    <p class="text-body-md font-body-md text-outline">Tambahkan data obat beserta kategori, harga, dan stok.</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($obats->hasPages())
        <div class="px-4 py-3 border-t border-outline-variant/30">{{ $obats->links() }}</div>
        @endif

        <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant bg-surface-container/20 rounded-b-xl">
          <span>Menampilkan <strong>{{ $obats->firstItem() ?? 0 }}-{{ $obats->lastItem() ?? 0 }}</strong> dari <strong>{{ $obats->total() }}</strong> obat</span>
          <span class="flex items-center gap-1 text-primary font-semibold">
            <span class="material-symbols-outlined text-[15px]">inventory_2</span>
            Data Stok Farmasi
          </span>
        </div>
      </div>
    </div>
  </main>
</div>

{{-- Create Modal --}}
<div x-show="createModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div @click.away="createModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div>
        <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Tambah Data Obat</h2>
      </div>
      <button @click="createModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" action="{{ route('farmasi.store') }}" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Kode Obat <span class="text-error">*</span></label>
            <input type="text" name="kode_obat" required placeholder="OBT-001"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Kategori <span class="text-error">*</span></label>
            <select name="kategori" required
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
              <option value="">-- Pilih Kategori --</option>
              @foreach($kategoris as $kat)
                <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Obat <span class="text-error">*</span></label>
          <input type="text" name="nama_obat" required placeholder="cth: Paracetamol 500mg"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Satuan <span class="text-error">*</span></label>
            <input type="text" name="satuan" required placeholder="Strip / Botol / Pcs"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Stok Awal <span class="text-error">*</span></label>
            <input type="number" name="stok" required min="0" placeholder="0" value="0"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Harga Jual (Rp) <span class="text-error">*</span></label>
          <input type="number" name="harga" required min="0" placeholder="5000"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Keterangan (Opsional)</label>
          <textarea name="keterangan" rows="2" placeholder="Catatan tambahan..."
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
        </div>
      </div>
      
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50 shrink-0">
        <button type="button" @click="createModalOpen = false" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">
          Batal
        </button>
        <button type="submit" class="flex items-center gap-2 px-5 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' 1;">save</span>
          Simpan Obat
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div @click.away="editModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div>
        <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Edit Data Obat</h2>
      </div>
      <button @click="editModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" :action="formAction" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      @method('PUT')
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Kode Obat <span class="text-error">*</span></label>
            <input type="text" name="kode_obat" x-model="editObat.kode_obat" required
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Kategori <span class="text-error">*</span></label>
            <select name="kategori" x-model="editObat.kategori" required
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
              <option value="">-- Pilih Kategori --</option>
              <option value="Obat Bebas">Obat Bebas</option>
              <option value="Obat Keras">Obat Keras</option>
              <option value="Alat Kesehatan">Alat Kesehatan</option>
              <option value="Sirup">Sirup</option>
              <option value="Antibiotik">Antibiotik</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Obat <span class="text-error">*</span></label>
          <input type="text" name="nama_obat" x-model="editObat.nama_obat" required
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Satuan <span class="text-error">*</span></label>
            <input type="text" name="satuan" x-model="editObat.satuan" required
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Stok Saat Ini <span class="text-error">*</span></label>
            <input type="number" name="stok" x-model="editObat.stok" required min="0"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Harga Jual (Rp) <span class="text-error">*</span></label>
          <input type="number" name="harga" x-model="editObat.harga" required min="0"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Keterangan (Opsional)</label>
          <textarea name="keterangan" x-model="editObat.keterangan" rows="2"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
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

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>

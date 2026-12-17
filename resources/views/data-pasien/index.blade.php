<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Data Pasien - PUSDIG Puskesmas Rawajitu Timur</title>
@include('partials.meta-tags', ['title' => 'Data Pasien'])
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet">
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
        formAction: '', 
        selected: [],
        selectAll: false,
        allNoRms: {{ json_encode($pasien->pluck('no_rm')) }},
        toggleSelectAll() {
          this.selected = this.selectAll ? [...this.allNoRms] : [];
        },
        updateSelectAllState() {
          this.selectAll = this.allNoRms.length > 0 && this.selected.length === this.allNoRms.length;
        },
        editPasien: { no_rm: '', nama_lengkap: '', nik: '', no_bpjs: '', tanggal_lahir: '', jenis_kelamin: '', no_hp: '', alamat: '' },
        openEditModal(p) {
          this.editPasien = {
            no_rm: p.no_rm,
            nama_lengkap: p.nama_lengkap,
            nik: p.nik || '',
            no_bpjs: p.no_bpjs || '',
            tanggal_lahir: p.tanggal_lahir ? p.tanggal_lahir.substring(0, 10) : '',
            jenis_kelamin: p.jenis_kelamin || '',
            no_hp: p.no_hp || '',
            alamat: p.alamat || ''
          };
          this.formAction = '{{ url('data-pasien') }}/' + p.no_rm;
          this.editModalOpen = true;
        }
      }">

@include('partials.sidebar')

<div class="pl-0 lg:pl-64">
  <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
    {{-- Mobile hamburger --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
      <span class="material-symbols-outlined text-[22px]">menu</span>
    </button>
    <div class="flex-1 max-w-lg">
      <form method="GET" action="{{ route('data-pasien.index') }}" class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Data Pasien (No. RM, NIK, atau Nama)..." type="text">
      </form>
    </div>
    <div class="flex items-center gap-space-md">
      <div class="hidden lg:flex items-center gap-1 text-on-surface-variant text-label-md font-label-md bg-surface-container-low px-2.5 py-1 rounded-lg">
        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
        <span>{{ now()->translatedFormat('d F Y') }}</span>
      </div>
      <button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors">
        <span class="material-symbols-outlined text-[22px]">notifications</span>
        <span class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error text-on-error text-[10px] font-bold leading-none">5</span>
      </button>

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

      {{-- Page Header --}}
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-1">
            <span class="text-primary font-semibold">Manajemen Data</span>
            <span>&bull;</span>
            <span class="text-on-surface-variant">Rekam Identitas Pasien SIMPUS</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Data Pasien Terdaftar</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Daftar seluruh identitas pasien yang pernah terdaftar di PUSDIG Puskesmas Rawajitu Timur.</p>
        </div>
        <a href="{{ route('pendaftaran.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
          <span class="material-symbols-outlined text-lg">person_add</span>
          <span>+ Daftarkan Pasien</span>
        </a>
      </div>

      {{-- Stats Cards --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-primary">
          <div class="flex items-center justify-between">
            <span class="text-body-sm font-body-sm text-on-surface-variant">Total Pasien</span>
            <span class="material-symbols-outlined text-primary text-xl">groups</span>
          </div>
          <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['total_pasien'] }}</span>
          <span class="text-body-sm font-body-sm text-on-surface-variant">Pasien terdaftar</span>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-blue-500">
          <div class="flex items-center justify-between">
            <span class="text-body-sm font-body-sm text-on-surface-variant">Laki-laki</span>
            <span class="material-symbols-outlined text-blue-500 text-xl">man</span>
          </div>
          <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['laki_laki'] }}</span>
          <span class="text-body-sm font-body-sm text-on-surface-variant">Pasien Laki-laki</span>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-pink-500">
          <div class="flex items-center justify-between">
            <span class="text-body-sm font-body-sm text-on-surface-variant">Perempuan</span>
            <span class="material-symbols-outlined text-pink-500 text-xl">woman</span>
          </div>
          <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['perempuan'] }}</span>
          <span class="text-body-sm font-body-sm text-on-surface-variant">Pasien Perempuan</span>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4 flex flex-col gap-2 border-t-[3px] border-t-emerald-500">
          <div class="flex items-center justify-between">
            <span class="text-body-sm font-body-sm text-on-surface-variant">Total Kunjungan</span>
            <span class="material-symbols-outlined text-emerald-500 text-xl">calendar_month</span>
          </div>
          <span class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['total_kunjungan'] }}</span>
          <span class="text-body-sm font-body-sm text-on-surface-variant">Semua kunjungan</span>
        </div>
      </div>

      {{-- Tabel Data Pasien --}}
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm relative">
        <form method="GET" action="{{ route('data-pasien.index') }}" class="flex flex-wrap items-center gap-3 p-4 border-b border-outline-variant/30 bg-surface-container/30 rounded-t-xl">
          <div class="relative flex-1 min-w-[220px]">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
            <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" placeholder="Cari nama, NIK, No. RM, No. HP..." type="text"/>
          </div>
          <select name="jenis_kelamin" class="px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <option value="semua" {{ ($jenis_kelamin ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Jenis Kelamin</option>
            <option value="L" {{ ($jenis_kelamin ?? '') === 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ ($jenis_kelamin ?? '') === 'P' ? 'selected' : '' }}>Perempuan</option>
          </select>
          <select name="sort" class="px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-body-sm font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <option value="terbaru" {{ ($sort ?? 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru Daftar</option>
            <option value="nama" {{ ($sort ?? '') === 'nama' ? 'selected' : '' }}>Nama A-Z</option>
            <option value="terlama" {{ ($sort ?? '') === 'terlama' ? 'selected' : '' }}>Terlama Daftar</option>
          </select>
          <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-semibold hover:bg-[#0F766E] transition-colors">
            <span class="material-symbols-outlined text-lg">filter_list</span><span>Filter</span>
          </button>
          <a href="{{ route('data-pasien.index') }}" class="flex items-center gap-2 px-3 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-lg">refresh</span>
          </a>
        </form>

        {{-- Bulk Action Bar --}}
        <div x-show="selected.length > 0" x-cloak x-transition
             class="flex items-center justify-between p-3.5 bg-rose-50 border-b border-rose-200 text-rose-900">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-rose-600 text-xl">check_box</span>
            <span class="text-label-md font-bold">
              <span x-text="selected.length"></span> data pasien dipilih
            </span>
          </div>
          <form method="POST" action="{{ route('data-pasien.bulk-destroy') }}"
                @submit="return confirm('Apakah Anda yakin ingin menghapus ' + selected.length + ' data pasien yang dipilih? Seluruh riwayat kunjungan dan pembayarannya juga akan dihapus.')"
                class="flex items-center gap-2">
            @csrf
            @method('DELETE')
            <template x-for="rm in selected" :key="rm">
              <input type="hidden" name="no_rms[]" :value="rm">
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
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">No. RM</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Nama Pasien</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider hidden xl:table-cell">NIK</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Tgl. Lahir</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">No. HP</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider hidden lg:table-cell">Alamat</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Kunjungan</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Terakhir Berkunjung</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
              @forelse($pasien as $p)
              @php
                $jkColor = $p->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200';
                $usia = $p->tanggal_lahir ? \Carbon\Carbon::parse($p->tanggal_lahir)->age . ' Th' : null;
              @endphp
              <tr class="hover:bg-surface-container-low/60 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : 'bg-white' }}"
                  :class="selected.includes('{{ $p->no_rm }}') ? '!bg-rose-50/60' : ''">
                <td class="w-10 px-3 py-3 text-center" @click.stop>
                  <input type="checkbox" value="{{ $p->no_rm }}" x-model="selected" @change="updateSelectAllState()" class="w-4 h-4 text-primary rounded border-outline-variant/60 focus:ring-primary focus:ring-offset-0 cursor-pointer">
                </td>
                <td class="px-4 py-3">
                  <span class="font-mono font-bold text-primary text-label-md">{{ $p->no_rm }}</span>
                </td>
                <td class="px-4 py-3">
                  <div class="font-semibold text-on-surface">{{ $p->nama_lengkap }}</div>
                  <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $jkColor }}">
                    {{ $p->jenis_kelamin === 'L' ? '♂ Laki-laki' : '♀ Perempuan' }}
                  </span>
                </td>
                <td class="px-4 py-3 text-on-surface-variant font-mono text-label-sm hidden xl:table-cell">{{ $p->nik ?: '-' }}</td>
                <td class="px-4 py-3 text-on-surface-variant">
                  @if($p->tanggal_lahir)
                    <div class="text-body-sm">{{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}</div>
                    <div class="text-label-sm text-outline">{{ $usia }}</div>
                  @else
                    <span class="text-outline">-</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-on-surface-variant text-label-sm">{{ $p->no_hp ?: '-' }}</td>
                <td class="px-4 py-3 text-on-surface-variant max-w-[200px] hidden lg:table-cell">
                  <div class="truncate text-label-sm">{{ $p->alamat ?: '-' }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container text-label-sm font-label-sm font-bold">
                    <span class="material-symbols-outlined text-[13px]">calendar_month</span>
                    {{ $p->total_kunjungan }}x
                  </span>
                </td>
                <td class="px-4 py-3 text-on-surface-variant text-label-sm">
                  {{ $p->kunjungan_terakhir ? \Carbon\Carbon::parse($p->kunjungan_terakhir)->translatedFormat('d M Y') : '-' }}
                </td>
                <td class="px-4 py-3 text-center">
                  <div class="flex items-center justify-center gap-1.5">
                    <button type="button" @click="openEditModal({{ json_encode($p) }})" class="p-1.5 bg-surface-container-low text-primary hover:bg-primary-container rounded-lg transition-colors" title="Edit Data Pasien">
                      <span class="material-symbols-outlined text-[18px]">edit_square</span>
                    </button>
                    <form method="POST" action="{{ route('data-pasien.destroy', $p->no_rm) }}" class="inline-block">
                      @csrf
                      @method('DELETE')
                      <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data pasien {{ $p->nama_lengkap }} ({{ $p->no_rm }})? Seluruh riwayat kunjungan dan pembayarannya juga akan dihapus.')" class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-800 rounded-lg transition-colors" title="Hapus Data Pasien">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="10" class="px-4 py-16 text-center">
                  <div class="flex flex-col items-center gap-3 text-on-surface-variant">
                    <span class="material-symbols-outlined text-5xl text-outline">manage_accounts</span>
                    <p class="text-headline-sm font-headline-sm">Belum ada data pasien</p>
                    <p class="text-body-md font-body-md text-outline">Data pasien akan muncul setelah ada pendaftaran yang masuk.</p>
                    <a href="{{ route('pendaftaran.index') }}" class="mt-2 inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
                      <span class="material-symbols-outlined text-lg">person_add</span> Daftarkan Pasien
                    </a>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($pasien->hasPages())
        <div class="px-4 py-3 border-t border-outline-variant/30">{{ $pasien->links() }}</div>
        @endif

        <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant bg-surface-container/20 rounded-b-xl">
          <span>Menampilkan <strong>{{ $pasien->firstItem() ?? 0 }}-{{ $pasien->lastItem() ?? 0 }}</strong> dari <strong>{{ $pasien->total() }}</strong> pasien</span>
          <span class="flex items-center gap-1 text-primary font-semibold">
            <span class="material-symbols-outlined text-[15px]">verified_user</span>
            Data tersinkron SIMPUS
          </span>
        </div>
      </div>

    </div>
  </main>
</div>

{{-- Edit Pasien Modal --}}
<div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div @click.away="editModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col max-h-[90vh] overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <div>
        <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Edit Data Pasien</h2>
        <p class="text-body-sm font-body-sm text-on-surface-variant mt-0.5">RM: <span x-text="editPasien.no_rm" class="font-mono font-bold text-primary"></span></p>
      </div>
      <button @click="editModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" :action="formAction" class="flex flex-col flex-1 overflow-hidden min-h-0">
      @csrf
      @method('PUT')
      <div class="px-6 py-5 flex flex-col gap-4 flex-1 overflow-y-auto custom-scrollbar">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Lengkap Pasien <span class="text-error">*</span></label>
            <input type="text" name="nama_lengkap" x-model="editPasien.nama_lengkap" required
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">NIK (16 Digit)</label>
            <input type="text" name="nik" x-model="editPasien.nik" maxlength="16"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">No. BPJS</label>
            <input type="text" name="no_bpjs" x-model="editPasien.no_bpjs" maxlength="20"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" x-model="editPasien.tanggal_lahir"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
          <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">No. HP / WhatsApp</label>
            <input type="tel" name="no_hp" x-model="editPasien.no_hp"
              class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Jenis Kelamin</label>
          <div class="flex gap-2 mt-1">
            <label class="flex-1">
              <input type="radio" name="jenis_kelamin" value="L" x-model="editPasien.jenis_kelamin" class="sr-only peer">
              <div class="cursor-pointer text-center px-3 py-2 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">Laki-laki</div>
            </label>
            <label class="flex-1">
              <input type="radio" name="jenis_kelamin" value="P" x-model="editPasien.jenis_kelamin" class="sr-only peer">
              <div class="cursor-pointer text-center px-3 py-2 rounded-lg border-2 border-outline-variant/60 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary text-on-surface-variant text-label-md font-label-md font-semibold transition-all">Perempuan</div>
            </label>
          </div>
        </div>

        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Alamat Lengkap</label>
          <textarea name="alamat" x-model="editPasien.alamat" rows="2"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none"></textarea>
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

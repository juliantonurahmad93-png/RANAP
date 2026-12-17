<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Kelola Kategori Obat - PUSDIG</title>
@include('partials.meta-tags', ['title' => 'Kategori Obat'])
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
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
        editKat: { nama_kategori: '', deskripsi: '' },
        openEditModal(k) {
          this.editKat = {
            nama_kategori: k.nama_kategori,
            deskripsi: k.deskripsi
          };
          this.formAction = '{{ url('farmasi/kategori') }}/' + k.id;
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
      <form method="GET" action="{{ route('farmasi.kategori.index') }}" class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari Kategori..." type="text">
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
      <div class="p-4 rounded-xl bg-error-container text-on-error-container text-label-md font-label-md shadow-sm">
        <ul class="list-disc pl-5">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-1">
            <a href="{{ route('farmasi.index') }}" class="text-primary hover:underline font-semibold">Farmasi & Resep</a>
            <span>&bull;</span>
            <span class="text-on-surface-variant">Kelola Kategori</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Kategori Obat</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Tambah, ubah, atau hapus kategori obat yang tersedia.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('farmasi.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container-low border text-on-surface rounded-lg text-label-md font-label-md font-bold transition-colors">
              <span class="material-symbols-outlined text-lg">arrow_back</span>
              <span>Kembali</span>
            </a>
            <button type="button" @click="createModalOpen = true" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">
              <span class="material-symbols-outlined text-lg">add_circle</span>
              <span>Tambah Kategori</span>
            </button>
        </div>
      </div>

      <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/40 overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[560px] custom-scrollbar min-h-[280px]">
          <table class="w-full text-body-sm font-body-sm">
            <thead class="sticky top-0 z-10 shadow-sm">
              <tr class="bg-[#F8FAFC] border-b border-outline-variant/40">
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider w-1/3">Nama Kategori</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Deskripsi</th>
                <th class="px-4 py-3 text-left text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider text-center w-32">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
              @forelse($kategoris as $k)
              <tr class="hover:bg-surface-container-low/60 transition-colors {{ $loop->even ? 'bg-[#FBFDFD]' : 'bg-white' }}">
                <td class="px-4 py-3 font-semibold text-on-surface">{{ $k->nama_kategori }}</td>
                <td class="px-4 py-3 text-on-surface-variant">{{ $k->deskripsi ?? '-' }}</td>
                <td class="px-4 py-3 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <button type="button" @click="openEditModal({{ json_encode($k) }})" class="p-1.5 bg-surface-container-low text-primary hover:bg-primary-container rounded-lg transition-colors" title="Edit">
                      <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>
                    <form method="POST" action="{{ route('farmasi.kategori.destroy', $k->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="p-1.5 bg-error-container/50 text-error hover:bg-error-container rounded-lg transition-colors" title="Hapus">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="px-4 py-16 text-center">
                  <div class="flex flex-col items-center gap-3 text-on-surface-variant">
                    <span class="material-symbols-outlined text-5xl text-outline">category</span>
                    <p class="text-headline-sm font-headline-sm">Belum ada Kategori</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($kategoris->hasPages())
        <div class="px-4 py-3 border-t border-outline-variant/30">{{ $kategoris->links() }}</div>
        @endif

        <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant bg-surface-container/20 rounded-b-xl">
          <span>Menampilkan <strong>{{ $kategoris->firstItem() ?? 0 }}-{{ $kategoris->lastItem() ?? 0 }}</strong> dari <strong>{{ $kategoris->total() }}</strong> kategori obat</span>
          <span class="flex items-center gap-1 text-primary font-semibold">
            <span class="material-symbols-outlined text-[15px]">category</span>
            Kategori Farmasi
          </span>
        </div>
      </div>
    </div>
  </main>
</div>

{{-- Create Modal --}}
<div x-show="createModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div @click.away="createModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md flex flex-col overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Tambah Kategori</h2>
      <button @click="createModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" action="{{ route('farmasi.kategori.store') }}">
      @csrf
      <div class="px-6 py-5 flex flex-col gap-4">
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Kategori <span class="text-error">*</span></label>
          <input type="text" name="nama_kategori" required placeholder="cth: Sirup"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Deskripsi</label>
          <textarea name="deskripsi" rows="2" placeholder="Opsional"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
        </div>
      </div>
      
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50">
        <button type="button" @click="createModalOpen = false" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">Batal</button>
        <button type="submit" class="px-5 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="background: rgba(15,23,42,0.5)">
  <div @click.away="editModalOpen = false" class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md flex flex-col overflow-hidden"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 translate-y-4"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-4">
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/40 bg-surface-container-low shrink-0">
      <h2 class="text-headline-sm font-headline-sm text-on-surface font-bold">Edit Kategori</h2>
      <button @click="editModalOpen = false" type="button" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-xl">close</span>
      </button>
    </div>

    <form method="POST" :action="formAction">
      @csrf
      @method('PUT')
      <div class="px-6 py-5 flex flex-col gap-4">
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Nama Kategori <span class="text-error">*</span></label>
          <input type="text" name="nama_kategori" x-model="editKat.nama_kategori" required
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>
        <div>
          <label class="block text-label-md font-label-md text-on-surface-variant mb-1.5">Deskripsi</label>
          <textarea name="deskripsi" x-model="editKat.deskripsi" rows="2"
            class="w-full px-3 py-2 bg-white border border-outline-variant/60 rounded-lg text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
        </div>
      </div>
      
      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/30 bg-surface-container-low/50">
        <button type="button" @click="editModalOpen = false" class="px-4 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-on-surface-variant text-label-md font-label-md font-semibold hover:bg-surface-container-low transition-colors">Batal</button>
        <button type="submit" class="px-5 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-colors shadow-md">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>

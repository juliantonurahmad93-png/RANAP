<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Manajemen User - PUSDIG Puskesmas Rawajitu Timur</title>
@include('partials.meta-tags', ['title' => 'Manajemen User'])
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
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
        editUser: { id: '', name: '', email: '', jabatan: '', role: '' },
        openEditModal(u) {
          this.editUser = {
            id: u.id,
            name: u.name,
            email: u.email,
            jabatan: u.jabatan || '',
            role: u.roles && u.roles.length > 0 ? u.roles[0].name : 'Super Admin'
          };
          this.formAction = '{{ url('users') }}/' + u.id;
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
      <form method="GET" action="{{ route('users.index') }}" class="relative flex items-center w-full">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input name="search" value="{{ $search ?? '' }}" class="w-full pl-9 pr-4 py-1.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari User (Nama, Email, Jabatan)..." type="text">
        @if($roleFilter)
          <input type="hidden" name="role" value="{{ $roleFilter }}">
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
            <span class="text-primary font-semibold">Pengaturan</span>
            <span>&bull;</span>
            <span class="text-on-surface-variant">Manajemen User</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Manajemen User &amp; Role</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Kelola pengguna aplikasi, jabatan, serta hak akses (role) pengguna.</p>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" @click="createModalOpen = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-on-primary rounded-lg text-label-md font-label-md font-bold hover:bg-[#0F766E] transition-all shadow-md">
            <span class="material-symbols-outlined text-lg">person_add</span>
            <span>Tambah User</span>
          </button>
        </div>
      </div>

      {{-- Filter Cards / Quick Stats --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <a href="{{ route('users.index') }}" class="p-4 rounded-xl border transition-all flex flex-col justify-between {{ empty($roleFilter) ? 'bg-white border-primary shadow-sm ring-2 ring-primary/20' : 'bg-white/70 border-outline-variant/40 hover:bg-white' }}">
          <div class="flex items-center justify-between">
            <span class="text-label-sm text-on-surface-variant font-semibold">Semua User</span>
            <span class="material-symbols-outlined text-primary">group</span>
          </div>
          <div class="text-2xl font-bold text-on-surface mt-2">{{ \App\Models\User::count() }}</div>
        </a>

        @foreach($roles as $role)
          @php
            $count = \App\Models\User::role($role->name)->count();
            $isSelected = ($roleFilter === $role->name);
          @endphp
          <a href="{{ route('users.index', ['role' => $role->name]) }}" class="p-4 rounded-xl border transition-all flex flex-col justify-between {{ $isSelected ? 'bg-white border-primary shadow-sm ring-2 ring-primary/20' : 'bg-white/70 border-outline-variant/40 hover:bg-white' }}">
            <div class="flex items-center justify-between">
              <span class="text-label-sm text-on-surface-variant font-semibold">{{ $role->name }}</span>
              <span class="material-symbols-outlined text-secondary">
                @if($role->name === 'Super Admin') admin_panel_settings
                @elseif($role->name === 'Kasir') payments
                @elseif($role->name === 'Poliklinik') medical_services
                @elseif($role->name === 'Farmasi') prescriptions
                @else supervisor_account
                @endif
              </span>
            </div>
            <div class="text-2xl font-bold text-on-surface mt-2">{{ $count }}</div>
          </a>
        @endforeach
      </div>

      {{-- Users Table --}}
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-outline-variant/30 flex flex-col sm:flex-row items-center justify-between gap-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">manage_accounts</span>
            <h2 class="font-bold text-on-surface text-label-lg">Daftar Pengguna Aplikasi</h2>
          </div>
          @if($roleFilter || $search)
            <a href="{{ route('users.index') }}" class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
              <span class="material-symbols-outlined text-sm">filter_alt_off</span> Reset Filter
            </a>
          @endif
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-[560px] custom-scrollbar">
          <table class="w-full text-left border-collapse">
            <thead class="sticky top-0 z-10 shadow-sm">
              <tr class="bg-surface-container-low border-b border-outline-variant/30 text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">
                <th class="py-3 px-4">User</th>
                <th class="py-3 px-4">Email</th>
                <th class="py-3 px-4">Jabatan</th>
                <th class="py-3 px-4">Role Akses</th>
                <th class="py-3 px-4 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20 text-body-sm font-body-sm">
              @forelse($users as $user)
              <tr class="hover:bg-surface-container-low/50 transition-colors">
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary-container font-bold flex items-center justify-center text-sm shadow-sm overflow-hidden">
                      @if($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                      @else
                        {{ $user->initials() }}
                      @endif
                    </div>
                    <div>
                      <div class="font-bold text-on-surface">{{ $user->name }}</div>
                      <div class="text-xs text-outline">ID: #{{ $user->id }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4 font-mono text-xs text-on-surface-variant">
                  {{ $user->email }}
                </td>
                <td class="py-3.5 px-4 text-on-surface-variant">
                  {{ $user->jabatan ?? '-' }}
                </td>
                <td class="py-3.5 px-4">
                  @forelse($user->roles as $r)
                    @php
                      $badgeClass = match($r->name) {
                        'Super Admin' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                        'Kasir'       => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'Poliklinik'  => 'bg-blue-100 text-blue-800 border-blue-200',
                        'Farmasi'     => 'bg-amber-100 text-amber-800 border-amber-200',
                        'Pimpinan'    => 'bg-purple-100 text-purple-800 border-purple-200',
                        default       => 'bg-gray-100 text-gray-800 border-gray-200',
                      };
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                      <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                      {{ $r->name }}
                    </span>
                  @empty
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-500">
                      Belum Ada Role
                    </span>
                  @endforelse
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex items-center justify-center gap-1">
                    <button type="button" @click="openEditModal({{ json_encode($user) }})" class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high transition-colors" title="Edit User">
                      <span class="material-symbols-outlined text-[20px]">edit</span>
                    </button>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-1.5 rounded-lg text-outline hover:text-error hover:bg-red-50 transition-colors" title="Hapus User">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                      </button>
                    </form>
                    @else
                    <span class="p-1.5 text-xs text-outline italic" title="Akun Anda Sendiri">(Saya)</span>
                    @endif
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="py-8 text-center text-outline">
                  <div class="flex flex-col items-center justify-center">
                    <span class="material-symbols-outlined text-4xl mb-2">group_off</span>
                    <p class="font-semibold">Tidak ada user ditemukan.</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-outline-variant/30">
          {{ $users->links() }}
        </div>
        @endif

        <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant bg-surface-container/20 rounded-b-xl">
          <span>Menampilkan <strong>{{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}</strong> dari <strong>{{ $users->total() }}</strong> pengguna aplikasi</span>
          <span class="flex items-center gap-1 text-primary font-semibold">
            <span class="material-symbols-outlined text-[15px]">badge</span>
            Otorisasi Role SIMPUS
          </span>
        </div>
      </div>

    </div>
  </main>
</div>

{{-- MODAL TAMBAH USER --}}
<div x-show="createModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
  <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-outline-variant/30 relative" @click.away="createModalOpen = false">
    <div class="flex items-center justify-between pb-4 border-b border-outline-variant/30">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl">person_add</span>
        <h3 class="font-bold text-lg text-on-surface">Tambah User Baru</h3>
      </div>
      <button type="button" @click="createModalOpen = false" class="text-outline hover:text-on-surface p-1 rounded-lg">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-4 mt-4">
      @csrf
      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" name="name" required class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" placeholder="Masukkan nama pengguna">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" required class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" placeholder="user@pusdig.com">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Password <span class="text-red-500">*</span></label>
        <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" placeholder="Minimal 8 karakter">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Jabatan / Posisi</label>
        <input type="text" name="jabatan" class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" placeholder="Misal: Staf Kasir / Dokter Poliklinik / Apoteker">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Role Hak Akses <span class="text-red-500">*</span></label>
        <select name="role" required class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary bg-white">
          <option value="">-- Pilih Role --</option>
          @foreach($roles as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="pt-4 flex items-center justify-end gap-2 border-t border-outline-variant/30">
        <button type="button" @click="createModalOpen = false" class="px-4 py-2 border border-outline-variant/60 text-on-surface rounded-lg text-xs font-bold hover:bg-surface-container-low transition-colors">
          Batal
        </button>
        <button type="submit" class="px-4 py-2 bg-primary text-on-primary rounded-lg text-xs font-bold hover:bg-[#0F766E] transition-colors shadow-sm">
          Simpan User
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL EDIT USER --}}
<div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
  <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-outline-variant/30 relative" @click.away="editModalOpen = false">
    <div class="flex items-center justify-between pb-4 border-b border-outline-variant/30">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl">manage_accounts</span>
        <h3 class="font-bold text-lg text-on-surface">Edit Data User</h3>
      </div>
      <button type="button" @click="editModalOpen = false" class="text-outline hover:text-on-surface p-1 rounded-lg">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>

    <form method="POST" :action="formAction" class="space-y-4 mt-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" name="name" x-model="editUser.name" required class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" x-model="editUser.email" required class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Password Baru <span class="text-outline font-normal">(Opsional, kosongkan jika tidak diubah)</span></label>
        <input type="password" name="password" minlength="8" class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" placeholder="Minimal 8 karakter">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Jabatan / Posisi</label>
        <input type="text" name="jabatan" x-model="editUser.jabatan" class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
      </div>

      <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Role Hak Akses <span class="text-red-500">*</span></label>
        <select name="role" x-model="editUser.role" required class="w-full px-3 py-2 border border-outline-variant/60 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary bg-white">
          @foreach($roles as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="pt-4 flex items-center justify-end gap-2 border-t border-outline-variant/30">
        <button type="button" @click="editModalOpen = false" class="px-4 py-2 border border-outline-variant/60 text-on-surface rounded-lg text-xs font-bold hover:bg-surface-container-low transition-colors">
          Batal
        </button>
        <button type="submit" class="px-4 py-2 bg-primary text-on-primary rounded-lg text-xs font-bold hover:bg-[#0F766E] transition-colors shadow-sm">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

</body>
</html>

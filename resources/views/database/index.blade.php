<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Manajemen Database - PUSDIG Puskesmas Rawajitu Timur</title>
@include('partials.meta-tags', ['title' => 'Manajemen Database'])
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
        activeTab: '{{ $activeTab ?? 'backup' }}',
        restoreModalOpen: false,
        restoreExistingModalOpen: false,
        restoreFilename: '',
        restoreFileAction: '',
        deleteBackupModalOpen: false,
        deleteFilename: '',
        deleteBackupAction: '',
        wipeModalOpen: false,
        wipeMode: 'all',
        wipeConfirmationText: '',
        wipePassword: '',
        selectedCategories: ['pasien', 'pelayanan', 'farmasi', 'jasa', 'system'],
        selectAllCategories() {
          this.selectedCategories = ['pasien', 'pelayanan', 'farmasi', 'jasa', 'system'];
        },
        deselectAllCategories() {
          this.selectedCategories = [];
        },
        openRestoreExistingModal(filename) {
          this.restoreFilename = filename;
          this.restoreFileAction = '{{ url('database/restore-file') }}/' + encodeURIComponent(filename);
          this.restoreExistingModalOpen = true;
        },
        openDeleteBackupModal(filename) {
          this.deleteFilename = filename;
          this.deleteBackupAction = '{{ url('database/backup') }}/' + encodeURIComponent(filename);
          this.deleteBackupModalOpen = true;
        }
      }">

@include('partials.sidebar')

<div class="lg:pl-64">
  <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
    {{-- Mobile hamburger --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
      <span class="material-symbols-outlined text-[22px]">menu</span>
    </button>
    <div class="flex items-center gap-2">
      <span class="material-symbols-outlined text-primary text-[24px]">database</span>
      <span class="font-bold text-on-surface text-headline-sm">Manajemen Database</span>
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

      {{-- Flash Messages --}}
      @if(session('success'))
      <div id="flash-success" class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <span class="font-label-lg text-label-lg font-semibold flex-1">{{ session('success') }}</span>
        <button @click="show = false" class="text-emerald-500 hover:text-emerald-700">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
      @endif

      @if(session('error'))
      <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
        <span class="material-symbols-outlined text-red-600">error</span>
        <span class="font-label-lg text-label-lg font-semibold flex-1">{{ session('error') }}</span>
        <button @click="show = false" class="text-red-500 hover:text-red-700">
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
            <span class="text-primary font-semibold">Super Admin</span>
            <span>&bull;</span>
            <span class="text-on-surface-variant">Database &amp; Pemeliharaan</span>
          </div>
          <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Manajemen Database</h1>
          <p class="text-body-md font-body-md text-on-surface-variant mt-0.5">Kelola pencadangan (backup), pemulihan (restore), serta reset pembersihan data operasional Puskesmas.</p>
        </div>
      </div>

      {{-- Quick Stats Banner --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-white border border-outline-variant/40 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Database Aktif</span>
            <div class="text-xl font-bold text-primary mt-1">{{ $stats['database_name'] }}</div>
            <span class="text-xs text-emerald-600 font-medium">MariaDB / MySQL</span>
          </div>
          <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
            <span class="material-symbols-outlined text-2xl">storage</span>
          </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-outline-variant/40 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Total Tabel</span>
            <div class="text-xl font-bold text-on-surface mt-1">{{ $stats['total_tables'] }} Tabel</div>
            <span class="text-xs text-on-surface-variant">Ukuran: {{ $stats['total_size_formatted'] }}</span>
          </div>
          <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600">
            <span class="material-symbols-outlined text-2xl">table_chart</span>
          </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-outline-variant/40 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">File Backup Tersimpan</span>
            <div class="text-xl font-bold text-on-surface mt-1">{{ count($backups) }} File</div>
            <span class="text-xs text-on-surface-variant">
              @if(count($backups) > 0)
                Terbaru: {{ $backups[0]['created_at']->diffForHumans() }}
              @else
                Belum ada backup
              @endif
            </span>
          </div>
          <div class="w-12 h-12 rounded-xl bg-sky-50 flex items-center justify-center text-sky-600">
            <span class="material-symbols-outlined text-2xl">cloud_done</span>
          </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-outline-variant/40 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Keamanan Data User</span>
            <div class="text-xl font-bold text-emerald-600 mt-1">Terlindungi</div>
            <span class="text-xs text-emerald-700">Tabel user tidak terhapus</span>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
            <span class="material-symbols-outlined text-2xl">verified_user</span>
          </div>
        </div>
      </div>

      {{-- Tab Navigation --}}
      <div class="bg-white rounded-xl border border-outline-variant/40 p-1.5 shadow-sm flex flex-wrap gap-1">
        <button type="button" 
                @click="activeTab = 'backup'" 
                :class="activeTab === 'backup' ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-slate-100 hover:text-on-surface'"
                class="flex-1 min-w-[160px] py-2.5 px-4 rounded-lg font-bold text-sm transition-all flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-lg">backup</span>
          <span>1. Backup &amp; Restore</span>
        </button>

        <button type="button" 
                @click="activeTab = 'wipe'" 
                :class="activeTab === 'wipe' ? 'bg-red-600 text-white shadow-sm' : 'text-on-surface-variant hover:bg-slate-100 hover:text-on-surface'"
                class="flex-1 min-w-[160px] py-2.5 px-4 rounded-lg font-bold text-sm transition-all flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-lg">delete_sweep</span>
          <span>2. Hapus Data (Reset)</span>
        </button>

        <button type="button" 
                @click="activeTab = 'status'" 
                :class="activeTab === 'status' ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-slate-100 hover:text-on-surface'"
                class="flex-1 min-w-[160px] py-2.5 px-4 rounded-lg font-bold text-sm transition-all flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-lg">table_rows</span>
          <span>3. Status &amp; Struktur Tabel</span>
        </button>
      </div>

      {{-- TAB 1: BACKUP & RESTORE --}}
      <div x-show="activeTab === 'backup'" x-cloak class="space-y-6">
        
        {{-- Action Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          {{-- Card Backup --}}
          <div class="bg-white rounded-2xl border border-outline-variant/40 p-6 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                  <span class="material-symbols-outlined text-2xl">downloading</span>
                </div>
                <div>
                  <h3 class="text-base font-bold text-on-surface">Pencadangan Database (Backup)</h3>
                  <p class="text-xs text-on-surface-variant">Buat file dump SQL lengkap yang berisi skema dan seluruh isi tabel database puskesmas.</p>
                </div>
              </div>

              <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-slate-500 text-base">info</span>
                  <span>File tersimpan di server: <code class="bg-slate-200 px-1 py-0.5 rounded text-slate-800">storage/app/backups/</code></span>
                </div>
                <div class="flex items-center gap-2 text-slate-500">
                  <span class="material-symbols-outlined text-slate-400 text-base">check_circle</span>
                  <span>Otomatis menyertakan data pasien, obat, pelayanan, kasir, dan akun user.</span>
                </div>
              </div>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-3">
              <form method="POST" action="{{ route('database.backup') }}" class="flex-1">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-primary text-white font-bold text-sm rounded-xl hover:bg-[#0F766E] shadow-sm transition-all">
                  <span class="material-symbols-outlined text-lg">backup</span>
                  <span>Buat Backup Baru</span>
                </button>
              </form>

              <form method="POST" action="{{ route('database.backup') }}">
                @csrf
                <input type="hidden" name="download_direct" value="1">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-100 text-slate-700 font-bold text-sm rounded-xl hover:bg-slate-200 transition-all border border-slate-300">
                  <span class="material-symbols-outlined text-lg">download</span>
                  <span>Backup &amp; Unduh</span>
                </button>
              </form>
            </div>
          </div>

          {{-- Card Restore Upload --}}
          <div class="bg-white rounded-2xl border border-outline-variant/40 p-6 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                  <span class="material-symbols-outlined text-2xl">upload_file</span>
                </div>
                <div>
                  <h3 class="text-base font-bold text-on-surface">Pemulihan dari File (Restore)</h3>
                  <p class="text-xs text-on-surface-variant">Pulihkan database dengan mengunggah file cadangan (.sql) dari komputer Anda.</p>
                </div>
              </div>

              <div class="mt-4 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 space-y-1">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-amber-600 text-base">warning</span>
                  <span class="font-semibold">Perhatian: Restore akan menimpa data yang ada saat ini.</span>
                </div>
                <div class="text-amber-700">Pastikan Anda memiliki backup terbaru sebelum melakukan restore.</div>
              </div>
            </div>

            <div class="mt-6">
              <button type="button" @click="restoreModalOpen = true" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-amber-600 text-white font-bold text-sm rounded-xl hover:bg-amber-700 shadow-sm transition-all">
                <span class="material-symbols-outlined text-lg">unarchive</span>
                <span>Upload &amp; Restore File .SQL</span>
              </button>
            </div>
          </div>
        </div>

        {{-- Backup Files Table --}}
        <div class="bg-white rounded-2xl border border-outline-variant/40 shadow-sm overflow-hidden">
          <div class="p-4 sm:p-5 border-b border-outline-variant/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-slate-50/50">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-xl">folder_zip</span>
              <div>
                <h2 class="font-bold text-on-surface text-base">Daftar File Cadangan (Backup Tersimpan)</h2>
                <p class="text-xs text-on-surface-variant">Kelola file backup yang ada di server aplikasi. Anda dapat mengunduh, me-restore, atau menghapus file.</p>
              </div>
            </div>
            <div class="text-xs font-semibold px-3 py-1 bg-primary/10 text-primary rounded-full">
              {{ count($backups) }} File Tersedia
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
              <thead>
                <tr class="bg-slate-100/70 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600 font-bold">
                  <th class="py-3 px-4">Nama File Backup</th>
                  <th class="py-3 px-4">Ukuran</th>
                  <th class="py-3 px-4">Tanggal Dibuat</th>
                  <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse($backups as $b)
                <tr class="hover:bg-slate-50/80 transition-colors">
                  <td class="py-3.5 px-4">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center text-teal-700 flex-shrink-0">
                        <span class="material-symbols-outlined text-lg">description</span>
                      </div>
                      <div>
                        <div class="font-bold text-slate-800 font-mono text-xs sm:text-sm">{{ $b['filename'] }}</div>
                        <div class="text-[11px] text-slate-400">SQL Dump File</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap">
                    {{ $b['size_formatted'] }}
                  </td>
                  <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                    <div class="font-medium">{{ $b['created_at_formatted'] }}</div>
                    <div class="text-[11px] text-slate-400">{{ $b['created_at']->diffForHumans() }}</div>
                  </td>
                  <td class="py-3.5 px-4 text-center whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5">
                      {{-- Download --}}
                      <a href="{{ route('database.backup.download', $b['filename']) }}" 
                         title="Unduh file backup"
                         class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors flex items-center gap-1 text-xs font-semibold">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        <span class="hidden sm:inline">Unduh</span>
                      </a>

                      {{-- Restore from this file --}}
                      <button type="button" 
                              @click="openRestoreExistingModal('{{ $b['filename'] }}')"
                              title="Restore dari file ini"
                              class="p-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 transition-colors flex items-center gap-1 text-xs font-semibold border border-amber-200">
                        <span class="material-symbols-outlined text-[18px]">settings_backup_restore</span>
                        <span class="hidden sm:inline">Restore</span>
                      </button>

                      {{-- Delete backup --}}
                      <button type="button" 
                              @click="openDeleteBackupModal('{{ $b['filename'] }}')"
                              title="Hapus file backup"
                              class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition-colors flex items-center gap-1 text-xs font-semibold">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                      </button>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="4" class="py-12 text-center text-slate-400">
                    <span class="material-symbols-outlined text-4xl mb-2 text-slate-300">folder_off</span>
                    <p class="font-semibold text-slate-600">Belum ada file backup tersimpan di server.</p>
                    <p class="text-xs text-slate-400 mt-1">Klik tombol "Buat Backup Baru" di atas untuk membuat cadangan database.</p>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

      </div>

      {{-- TAB 2: HAPUS SEMUA DATA (RESET) --}}
      <div x-show="activeTab === 'wipe'" x-cloak class="space-y-6">

        {{-- Protected Notice Banner --}}
        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 flex-shrink-0 mt-0.5">
              <span class="material-symbols-outlined text-2xl">shield</span>
            </div>
            <div>
              <h3 class="text-base font-bold text-emerald-900">Tabel Manajemen User &amp; Akses Terlindungi Sepenuhnya</h3>
              <p class="text-xs text-emerald-800 mt-1">
                Pembersihan data operasional <strong>TIDAK AKAN</strong> menghapus tabel akun pengguna (<code class="bg-emerald-100 px-1 py-0.5 rounded text-emerald-900 font-bold">users</code>), data hak akses (<code class="bg-emerald-100 px-1 py-0.5 rounded text-emerald-900 font-bold">roles</code>, <code class="bg-emerald-100 px-1 py-0.5 rounded text-emerald-900 font-bold">permissions</code>), passkeys, maupun sesi login Super Admin. Anda tetap bisa login secara normal setelah pembersihan.
              </p>
            </div>
          </div>
          <div class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold whitespace-nowrap">
            100% Aman untuk Akun User
          </div>
        </div>

        {{-- Wipe Options Card --}}
        <div class="bg-white rounded-2xl border border-red-200 shadow-sm p-6 sm:p-8">
          <div class="flex items-center gap-3 pb-5 border-b border-slate-200">
            <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center text-red-600 flex-shrink-0">
              <span class="material-symbols-outlined text-2xl">delete_sweep</span>
            </div>
            <div>
              <h2 class="text-lg font-bold text-slate-800">Pembersihan / Hapus Semua Data Database</h2>
              <p class="text-xs text-slate-500">Pilih opsi penghapusan data untuk mengosongkan data transaksi atau master data puskesmas.</p>
            </div>
          </div>

          <form method="POST" action="{{ route('database.wipe') }}" id="wipeForm" class="mt-6 space-y-6">
            @csrf

            {{-- Mode Selection --}}
            <div class="space-y-3">
              <label class="block text-sm font-bold text-slate-800">Pilih Lingkup Penghapusan Data:</label>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Mode All --}}
                <label :class="wipeMode === 'all' ? 'border-red-500 bg-red-50/50 ring-2 ring-red-200' : 'border-slate-200 bg-white hover:bg-slate-50'"
                       class="relative flex flex-col p-4 rounded-xl border-2 cursor-pointer transition-all">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                      <input type="radio" name="mode" value="all" x-model="wipeMode" class="text-red-600 focus:ring-red-500 h-4 w-4">
                      <span class="font-bold text-slate-800 text-sm">Hapus SEMUA Data Sekaligus</span>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-red-100 text-red-700">Rekomendasi Reset</span>
                  </div>
                  <p class="text-xs text-slate-500 mt-2 pl-6">
                    Menghapus seluruh data pasien, pendaftaran, pemeriksaan poliklinik, resep obat, jasa layanan, nota kasir, dan cache sistem. Tabel user tetap utuh.
                  </p>
                </label>

                {{-- Mode Selective --}}
                <label :class="wipeMode === 'selective' ? 'border-amber-500 bg-amber-50/50 ring-2 ring-amber-200' : 'border-slate-200 bg-white hover:bg-slate-50'"
                       class="relative flex flex-col p-4 rounded-xl border-2 cursor-pointer transition-all">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                      <input type="radio" name="mode" value="selective" x-model="wipeMode" class="text-amber-600 focus:ring-amber-500 h-4 w-4">
                      <span class="font-bold text-slate-800 text-sm">Pilih Kategori Data Tertentu</span>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">Selektif</span>
                  </div>
                  <p class="text-xs text-slate-500 mt-2 pl-6">
                    Pilih secara spesifik kategori tabel mana saja yang ingin dikosongkan sesuai kebutuhan.
                  </p>
                </label>
              </div>
            </div>

            {{-- Selective Categories Checkboxes (Shown if selective) --}}
            <div x-show="wipeMode === 'selective'" x-cloak class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Kategori Tabel yang Akan Dikosongkan:</span>
                <div class="flex items-center gap-2 text-xs">
                  <button type="button" @click="selectAllCategories()" class="text-primary hover:underline font-semibold">Pilih Semua</button>
                  <span class="text-slate-300">|</span>
                  <button type="button" @click="deselectAllCategories()" class="text-slate-500 hover:underline">Hapus Semua Pilihan</button>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                @foreach($categories as $catKey => $cat)
                <label class="flex items-start gap-3 p-3 rounded-lg bg-white border border-slate-200 hover:border-slate-300 cursor-pointer">
                  <input type="checkbox" name="categories[]" value="{{ $catKey }}" x-model="selectedCategories" class="mt-0.5 rounded text-red-600 focus:ring-red-500 h-4 w-4">
                  <div>
                    <div class="font-bold text-xs text-slate-800">{{ $cat['label'] }}</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $cat['description'] }}</div>
                    <div class="text-[10px] text-slate-400 mt-1 font-mono">Tabel: {{ implode(', ', $cat['tables']) }}</div>
                  </div>
                </label>
                @endforeach
              </div>
            </div>

            {{-- Safety Warning Card --}}
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
              <div class="flex items-center gap-2 font-bold text-sm text-red-900">
                <span class="material-symbols-outlined text-base">emergency</span>
                <span>Peringatan Keamanan</span>
              </div>
              <p>Tindakan ini tidak dapat dibatalkan (permanen). Namun sebagai tindakan pencegahan, <strong>sistem akan secara otomatis membuat backup database terlebih dahulu</strong> sebelum proses pembersihan dijalankan.</p>
            </div>

            {{-- Button to Open Confirmation Modal --}}
            <div>
              <button type="button" 
                      @click="wipeModalOpen = true" 
                      class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-red-600 text-white font-bold text-sm rounded-xl hover:bg-red-700 shadow-md transition-all">
                <span class="material-symbols-outlined text-xl">delete_forever</span>
                <span>Lanjutkan Pembersihan Data...</span>
              </button>
            </div>
          </form>
        </div>

      </div>

      {{-- TAB 3: STATUS & STRUKTUR TABEL --}}
      <div x-show="activeTab === 'status'" x-cloak class="space-y-6">
        
        <div class="bg-white rounded-2xl border border-outline-variant/40 shadow-sm overflow-hidden">
          <div class="p-4 sm:p-5 border-b border-outline-variant/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
              <h2 class="font-bold text-on-surface text-base">Daftar Tabel Database ({{ $stats['database_name'] }})</h2>
              <p class="text-xs text-on-surface-variant">Struktur dan jumlah baris data terkini di setiap tabel aplikasi.</p>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs font-semibold px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">shield</span>
                Tabel Terlindungi: {{ count($protectedTables) }}
              </span>
              <span class="text-xs font-semibold px-3 py-1 bg-slate-200 text-slate-700 rounded-full">
                Total: {{ $stats['total_tables'] }} Tabel
              </span>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
              <thead>
                <tr class="bg-slate-100/70 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600 font-bold">
                  <th class="py-3 px-4">Nama Tabel</th>
                  <th class="py-3 px-4">Kategori</th>
                  <th class="py-3 px-4 text-center">Status Keamanan</th>
                  <th class="py-3 px-4 text-right">Jumlah Baris (Rows)</th>
                  <th class="py-3 px-4 text-right">Ukuran Data</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @foreach($stats['tables'] as $tbl)
                <tr class="hover:bg-slate-50/80 transition-colors">
                  <td class="py-3 px-4">
                    <span class="font-mono font-bold text-xs text-slate-800">{{ $tbl['name'] }}</span>
                  </td>
                  <td class="py-3 px-4 text-xs text-slate-600">
                    {{ $tbl['category'] }}
                  </td>
                  <td class="py-3 px-4 text-center">
                    @if($tbl['is_protected'])
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                        <span class="material-symbols-outlined text-[13px]">shield</span>
                        Terlindungi (User)
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                        Data Operasional
                      </span>
                    @endif
                  </td>
                  <td class="py-3 px-4 text-right font-semibold text-slate-700 font-mono text-xs">
                    {{ number_format($tbl['rows']) }}
                  </td>
                  <td class="py-3 px-4 text-right text-slate-500 font-mono text-xs">
                    {{ $tbl['size_formatted'] }}
                  </td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr class="bg-slate-50 font-bold text-xs text-slate-800 border-t-2 border-slate-200">
                  <td class="py-3 px-4" colspan="3">Total Keseluruhan</td>
                  <td class="py-3 px-4 text-right font-mono">{{ number_format($stats['total_rows']) }} Baris</td>
                  <td class="py-3 px-4 text-right font-mono">{{ $stats['total_size_formatted'] }}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>

      </div>

    </div>
  </main>
</div>

{{-- MODAL 1: UPLOAD & RESTORE SQL FILE --}}
<div x-show="restoreModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
  <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="restoreModalOpen = false"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 sm:p-7 border border-slate-200" @click.stop>
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">upload_file</span>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900">Upload &amp; Restore Database</h3>
            <p class="text-xs text-slate-500">Pilih file SQL dari perangkat Anda.</p>
          </div>
        </div>
        <button type="button" @click="restoreModalOpen = false" class="text-slate-400 hover:text-slate-600">
          <span class="material-symbols-outlined text-xl">close</span>
        </button>
      </div>

      <form method="POST" action="{{ route('database.restore') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
        @csrf

        <div>
          <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">File Cadangan (.sql)</label>
          <input type="file" name="backup_file" accept=".sql,.txt" required
                 class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-[#0F766E] border border-slate-300 rounded-lg cursor-pointer bg-slate-50 focus:outline-none">
          <p class="text-[11px] text-slate-400 mt-1">Maksimum ukuran file: 100 MB. Format: .sql</p>
        </div>

        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 space-y-1">
          <span class="font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">warning</span>
            Perhatian Penting:
          </span>
          <p>Seluruh tabel yang ada di dalam database saat ini akan ditimpa dengan data dari file backup yang Anda unggah.</p>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Password Super Admin</label>
          <input type="password" name="password" required placeholder="Masukkan password akun Anda saat ini"
                 class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-500">
        </div>

        <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
          <button type="button" @click="restoreModalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white rounded-lg shadow-sm transition-all flex items-center gap-1.5">
            <span class="material-symbols-outlined text-base">restore</span>
            <span>Mulai Restore Database</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- MODAL 2: RESTORE FROM EXISTING SERVER FILE --}}
<div x-show="restoreExistingModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
  <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="restoreExistingModalOpen = false"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 sm:p-7 border border-slate-200" @click.stop>
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">settings_backup_restore</span>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900">Konfirmasi Restore Database</h3>
            <p class="text-xs text-slate-500">Memulihkan data dari file backup server.</p>
          </div>
        </div>
        <button type="button" @click="restoreExistingModalOpen = false" class="text-slate-400 hover:text-slate-600">
          <span class="material-symbols-outlined text-xl">close</span>
        </button>
      </div>

      <form method="POST" :action="restoreFileAction" class="mt-5 space-y-4">
        @csrf

        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
          <div class="text-xs text-slate-500">File backup yang akan di-restore:</div>
          <div class="font-mono font-bold text-sm text-slate-800 mt-0.5 break-all" x-text="restoreFilename"></div>
        </div>

        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 space-y-1">
          <span class="font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">warning</span>
            Data Akan Ditimpa:
          </span>
          <p>Database saat ini akan dikembalikan ke kondisi saat file backup ini dibuat.</p>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Password Super Admin</label>
          <input type="password" name="password" required placeholder="Masukkan password akun Anda saat ini"
                 class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-500">
        </div>

        <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
          <button type="button" @click="restoreExistingModalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white rounded-lg shadow-sm transition-all flex items-center gap-1.5">
            <span class="material-symbols-outlined text-base">restore</span>
            <span>Konfirmasi &amp; Restore</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- MODAL 3: DELETE BACKUP CONFIRMATION --}}
<div x-show="deleteBackupModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
  <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="deleteBackupModalOpen = false"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 border border-slate-200" @click.stop>
      <div class="flex items-center gap-3 pb-3">
        <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0">
          <span class="material-symbols-outlined text-2xl">delete</span>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-900">Hapus File Backup?</h3>
          <p class="text-xs text-slate-500">File cadangan akan dihapus permanen dari server.</p>
        </div>
      </div>

      <div class="my-3 p-3 rounded-lg bg-slate-50 border border-slate-200">
        <span class="font-mono text-xs font-bold text-slate-800 break-all" x-text="deleteFilename"></span>
      </div>

      <form method="POST" :action="deleteBackupAction" class="mt-4 flex items-center justify-end gap-2">
        @csrf
        @method('DELETE')
        <button type="button" @click="deleteBackupModalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">
          Batal
        </button>
        <button type="submit" class="px-4 py-2 text-xs font-bold bg-red-600 hover:bg-red-700 text-white rounded-lg">
          Hapus File
        </button>
      </form>
    </div>
  </div>
</div>

{{-- MODAL 4: SAFETY WIPE CONFIRMATION (DOUBLE VERIFICATION) --}}
<div x-show="wipeModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
  <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" @click="wipeModalOpen = false"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 sm:p-7 border border-red-300" @click.stop>
      <div class="flex items-center justify-between pb-4 border-b border-red-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">warning</span>
          </div>
          <div>
            <h3 class="text-base font-bold text-red-900">Konfirmasi Pembersihan Data</h3>
            <p class="text-xs text-slate-500">Verifikasi ganda untuk mencegah penghapusan tidak disengaja.</p>
          </div>
        </div>
        <button type="button" @click="wipeModalOpen = false" class="text-slate-400 hover:text-slate-600">
          <span class="material-symbols-outlined text-xl">close</span>
        </button>
      </div>

      <div class="mt-4 space-y-4">
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 space-y-2">
          <div class="font-bold flex items-center gap-1.5 text-red-900">
            <span class="material-symbols-outlined text-base">info</span>
            <span>Data yang akan dihapus:</span>
          </div>
          <template x-if="wipeMode === 'all'">
            <p>Anda memilih <strong>HAPUS SEMUA DATA OPERASIONAL</strong> (seluruh data pasien, riwayat kunjungan, transaksi kasir, stok obat &amp; tarif jasa). Tabel akun pengguna &amp; login Super Admin tetap AMAN.</p>
          </template>
          <template x-if="wipeMode === 'selective'">
            <div>
              <p>Anda memilih penghapusan kategori tertentu:</p>
              <ul class="list-disc list-inside mt-1 font-semibold">
                <template x-for="cat in selectedCategories" :key="cat">
                  <li x-text="cat.toUpperCase()"></li>
                </template>
              </ul>
            </div>
          </template>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
            1. Ketik kata <span class="text-red-600 bg-red-50 px-1.5 py-0.5 rounded font-mono">HAPUS DATA</span> di bawah ini:
          </label>
          <input type="text" 
                 x-model="wipeConfirmationText" 
                 placeholder="Ketik HAPUS DATA persis seperti di atas" 
                 class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500 font-mono">
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
            2. Masukkan Password Akun Super Admin Anda:
          </label>
          <input type="password" 
                 x-model="wipePassword" 
                 placeholder="Password akun Anda untuk otorisasi" 
                 class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>

        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
          <button type="button" @click="wipeModalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">
            Batal
          </button>
          
          <button type="button" 
                  :disabled="wipeConfirmationText.trim().toUpperCase() !== 'HAPUS DATA' || !wipePassword"
                  :class="(wipeConfirmationText.trim().toUpperCase() === 'HAPUS DATA' && wipePassword) ? 'bg-red-600 hover:bg-red-700 text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                  @click="
                    const form = document.getElementById('wipeForm');
                    
                    // Add confirmation_text hidden input
                    let inputConfirm = document.createElement('input');
                    inputConfirm.type = 'hidden';
                    inputConfirm.name = 'confirmation_text';
                    inputConfirm.value = wipeConfirmationText;
                    form.appendChild(inputConfirm);

                    // Add password hidden input
                    let inputPass = document.createElement('input');
                    inputPass.type = 'hidden';
                    inputPass.name = 'password';
                    inputPass.value = wipePassword;
                    form.appendChild(inputPass);

                    form.submit();
                  "
                  class="px-5 py-2.5 text-xs font-bold rounded-lg shadow-sm transition-all flex items-center gap-1.5">
            <span class="material-symbols-outlined text-base">delete_forever</span>
            <span>Konfirmasi &amp; Hapus Data Sekarang</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>

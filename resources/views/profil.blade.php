@php
  $user = $user ?? auth()->user();
  $avatarPath = isset($user->avatar) && $user->avatar ? public_path('avatars/' . $user->avatar) : null;
  $hasAvatar  = $hasAvatar ?? ($avatarPath && file_exists($avatarPath));
@endphp
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Akun - PUSDIG Puskesmas</title>
@include('partials.meta-tags', ['title' => 'Profil Akun'])
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "surface-container-high": "#e2e7ff", "background": "#faf8ff", "surface-container-highest": "#dae2fd", "surface-dim": "#d2d9f4", "inverse-on-surface": "#eef0ff", "secondary-fixed-dim": "#80d5cb", "on-secondary-fixed": "#00201d", "on-background": "#131b2e", "surface-variant": "#dae2fd", "tertiary-fixed-dim": "#4fdbc8", "on-primary-fixed-variant": "#005049", "outline": "#6d7a77", "surface-container": "#eaedff", "on-tertiary": "#ffffff", "on-secondary-fixed-variant": "#00504a", "on-secondary-container": "#006f67", "outline-variant": "#bcc9c6", "on-primary-fixed": "#00201d", "on-tertiary-container": "#f4fffb", "error": "#ba1a1a", "primary": "#00685f", "tertiary-container": "#008376", "on-tertiary-fixed-variant": "#005048", "on-tertiary-fixed": "#00201c", "surface-tint": "#006a61", "on-surface": "#131b2e", "on-primary-container": "#f4fffc", "surface": "#faf8ff", "on-error-container": "#93000a", "secondary": "#006a63", "tertiary-fixed": "#71f8e4", "primary-fixed": "#89f5e7", "on-surface-variant": "#3d4947", "surface-container-lowest": "#ffffff", "error-container": "#ffdad6", "on-primary": "#ffffff", "on-secondary": "#ffffff", "inverse-primary": "#6bd8cb", "inverse-surface": "#283044", "on-error": "#ffffff", "secondary-fixed": "#9cf2e8", "primary-container": "#008378", "secondary-container": "#99efe5", "surface-bright": "#faf8ff", "primary-fixed-dim": "#6bd8cb", "tertiary": "#00685d", "surface-container-low": "#f2f3ff" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "space-xl": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-md": "1rem", "margin-lg": "2rem", "gutter-lg": "1.5rem" }, "fontFamily": { "headline-xl": ["Plus Jakarta Sans"], "label-sm": ["Inter"], "label-lg": ["Inter"], "label-md": ["Inter"], "body-lg": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-sm": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"] }, "fontSize": { "headline-xl": ["2rem", { "lineHeight": "2.5rem", "letterSpacing": "-0.02em", "fontWeight": "700" }], "label-sm": ["0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "700" }], "label-lg": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "600" }], "label-md": ["0.75rem", { "lineHeight": "1.0rem", "letterSpacing": "0.02em", "fontWeight": "600" }], "body-lg": ["1rem", { "lineHeight": "1.5rem", "fontWeight": "400" }], "headline-md": ["1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" }], "headline-sm": ["1.125rem", { "lineHeight": "1.5rem", "letterSpacing": "0", "fontWeight": "600" }], "body-sm": ["0.75rem", { "lineHeight": "1.125rem", "fontWeight": "400" }], "body-md": ["0.875rem", { "lineHeight": "1.375rem", "fontWeight": "400" }], "headline-lg": ["1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "700" }] } } } };
</script>
<style>
  [x-cloak] { display: none !important; }
  .avatar-ring { box-shadow: 0 0 0 4px rgba(0,104,95,0.15); }
  .tab-active { background: linear-gradient(135deg,#00685f,#008378); color:#fff; box-shadow:0 4px 12px rgba(0,104,95,0.3); }
  .input-field { @apply w-full px-4 py-2.5 rounded-xl border border-outline-variant/50 bg-surface-container-lowest text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all; }
  .btn-primary { @apply flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold hover:bg-primary/90 active:scale-95 transition-all shadow-sm; }
  .btn-danger  { @apply flex items-center gap-2 px-5 py-2.5 rounded-xl bg-error-container text-on-error-container font-label-md text-label-md font-bold hover:bg-error/10 active:scale-95 transition-all; }
</style>
</head>
<body class="bg-[#F0FDFA] font-body-md text-on-surface antialiased" x-data="{ sidebarOpen: false }">

@include('partials.sidebar')

<div class="lg:pl-64">
  {{-- Header --}}
  <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-3 lg:px-gutter-lg flex items-center justify-between gap-space-md">
    {{-- Mobile hamburger --}}
    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors lg:hidden flex-shrink-0">
      <span class="material-symbols-outlined text-[22px]">menu</span>
    </button>
    <div class="flex items-center gap-3">
      <a href="{{ route('dashboard') }}" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
      </a>
      <div>
        <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline">
          <a href="{{ route('dashboard') }}" class="text-primary font-semibold hover:underline">Dashboard</a>
          <span>•</span>
          <span class="text-on-surface-variant">Profil Akun</span>
        </div>
        <h1 class="text-headline-sm font-headline-sm text-on-surface tracking-tight">Profil Akun</h1>
      </div>
    </div>


  </header>

  <main class="w-full pt-24 min-h-screen bg-[#F0FDFA] px-3 sm:px-4 lg:px-gutter-lg py-margin-md">
    <div class="max-w-4xl mx-auto space-y-6">

      {{-- Flash Message --}}
      @if (session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-secondary-container/60 text-on-secondary-container border border-secondary-container"
             x-data="{ show: true }" x-show="show"
             x-init="setTimeout(() => show = false, 4000)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
          <span class="material-symbols-outlined text-[20px]">check_circle</span>
          <span class="text-label-md font-label-md font-semibold">{{ session('success') }}</span>
          <button @click="show = false" class="ml-auto text-on-secondary-container/60 hover:text-on-secondary-container">
            <span class="material-symbols-outlined text-[18px]">close</span>
          </button>
        </div>
      @endif

      @if ($errors->any())
        <div class="flex items-start gap-3 p-4 rounded-xl bg-error-container text-on-error-container border border-error/20">
          <span class="material-symbols-outlined text-[20px] mt-0.5">error</span>
          <ul class="text-label-md font-label-md space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Profile Card --}}
      <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/20 overflow-hidden">

        {{-- Cover / Banner --}}
        <div class="h-28 bg-gradient-to-r from-primary via-primary-container to-tertiary-container relative">
          <div class="absolute inset-0 opacity-20"
               style="background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.3) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(255,255,255,0.2) 0%, transparent 40%);"></div>
        </div>

        {{-- Avatar & Info --}}
        <div class="px-6 pb-6">
          <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-14 mb-4">
            {{-- Avatar Upload --}}
            <div class="relative" x-data="{ dragging: false }">
              <div class="w-24 h-24 rounded-full avatar-ring overflow-hidden bg-primary flex items-center justify-center border-4 border-surface-container-lowest shadow-lg">
                @if ($hasAvatar)
                  <img id="avatar-preview" src="{{ asset('avatars/' . $user->avatar) }}" alt="Foto Profil"
                       class="w-full h-full object-cover">
                @else
                  <div id="avatar-placeholder" class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary to-primary-container">
                    <span class="text-on-primary font-bold text-3xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                  </div>
                  <img id="avatar-preview" src="" alt="" class="w-full h-full object-cover hidden">
                @endif
              </div>
              {{-- Upload Button --}}
              <label for="avatar-input"
                class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center cursor-pointer shadow-md hover:bg-primary/90 hover:scale-110 transition-all"
                title="Ganti Foto Profil">
                <span class="material-symbols-outlined text-[16px]">photo_camera</span>
              </label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2 flex-wrap">
              @if ($user->avatar)
                <form method="POST" action="{{ route('profil.avatar.remove') }}"
                      onsubmit="return confirm('Hapus foto profil?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-danger text-sm py-2 px-4">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                    Hapus Foto
                  </button>
                </form>
              @endif
              <form method="POST" action="{{ route('profil.logout') }}" class="ml-1">
                @csrf
                <button type="submit"
                  class="flex items-center gap-2 px-4 py-2 rounded-xl border border-outline-variant/50 text-label-md font-label-md text-on-surface-variant hover:bg-error-container/30 hover:text-error hover:border-error/30 transition-all">
                  <span class="material-symbols-outlined text-[18px]">logout</span>
                  Keluar
                </button>
              </form>
            </div>
          </div>

          <div>
            <h2 class="text-headline-md font-headline-md text-on-surface">{{ $user->name }}</h2>
            <p class="text-body-md font-body-md text-on-surface-variant">{{ $user->jabatan ?? 'Staff PUSDIG' }}</p>
            <p class="text-label-sm font-label-sm text-outline mt-0.5">{{ $user->email }}</p>
          </div>
        </div>

        {{-- Hidden Upload Form --}}
        <form id="avatar-form" method="POST" action="{{ route('profil.avatar') }}" enctype="multipart/form-data" class="hidden">
          @csrf
          <input id="avatar-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                 onchange="previewAndUpload(this)">
        </form>
      </div>

      {{-- Tabs --}}
      <div x-data="{ tab: 'profil' }">
        {{-- Tab Buttons --}}
        <div class="flex gap-2 bg-surface-container-lowest rounded-xl p-1 border border-outline-variant/20 shadow-sm w-fit">
          <button @click="tab = 'profil'"
            :class="tab === 'profil' ? 'tab-active' : 'text-on-surface-variant hover:bg-surface-container-high'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-label-md font-label-md transition-all">
            <span class="material-symbols-outlined text-[16px]">person</span> Data Profil
          </button>
          <button @click="tab = 'password'"
            :class="tab === 'password' ? 'tab-active' : 'text-on-surface-variant hover:bg-surface-container-high'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-label-md font-label-md transition-all">
            <span class="material-symbols-outlined text-[16px]">lock</span> Ubah Password
          </button>
        </div>

        {{-- Tab: Data Profil --}}
        <div x-show="tab === 'profil'" x-transition class="mt-4">
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm p-6">
            <h3 class="text-headline-sm font-headline-sm text-on-surface mb-1">Informasi Akun</h3>
            <p class="text-body-sm font-body-sm text-on-surface-variant mb-6">Perbarui nama, email, dan jabatan Anda.</p>

            <form method="POST" action="{{ route('profil.update') }}" class="space-y-5">
              @csrf @method('PUT')

              <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama --}}
                <div class="space-y-1.5">
                  <label class="text-label-md font-label-md text-on-surface-variant block">
                    Nama Lengkap <span class="text-error">*</span>
                  </label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">badge</span>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="input-field pl-10" placeholder="Nama Lengkap" required>
                  </div>
                </div>

                {{-- Email --}}
                <div class="space-y-1.5">
                  <label class="text-label-md font-label-md text-on-surface-variant block">
                    Email <span class="text-error">*</span>
                  </label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">alternate_email</span>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="input-field pl-10" placeholder="email@contoh.com" required>
                  </div>
                </div>

                {{-- Jabatan --}}
                <div class="space-y-1.5 md:col-span-2">
                  <label class="text-label-md font-label-md text-on-surface-variant block">Jabatan / Role</label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">work</span>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                           class="input-field pl-10" placeholder="Contoh: Admin Pendaftaran, Dokter Umum, Apoteker...">
                  </div>
                </div>
              </div>

              <div class="flex justify-end pt-2">
                <button type="submit" class="btn-primary">
                  <span class="material-symbols-outlined text-[18px]">save</span>
                  Simpan Perubahan
                </button>
              </div>
            </form>
          </div>

          {{-- Info Akun --}}
          <div class="mt-4 bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm p-6">
            <h3 class="text-headline-sm font-headline-sm text-on-surface mb-4">Informasi Sistem</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="p-4 rounded-xl bg-surface-container-low">
                <p class="text-label-sm font-label-sm text-outline mb-1">ID Pengguna</p>
                <p class="text-body-md font-body-md text-on-surface font-semibold">#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low">
                <p class="text-label-sm font-label-sm text-outline mb-1">Akun Dibuat</p>
                <p class="text-body-md font-body-md text-on-surface font-semibold">{{ $user->created_at->translatedFormat('d F Y') }}</p>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low">
                <p class="text-label-sm font-label-sm text-outline mb-1">Terakhir Diperbarui</p>
                <p class="text-body-md font-body-md text-on-surface font-semibold">{{ $user->updated_at->diffForHumans() }}</p>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low">
                <p class="text-label-sm font-label-sm text-outline mb-1">Status Email</p>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-label-sm font-label-sm
                  {{ $user->email_verified_at ? 'bg-secondary-container/60 text-on-secondary-container' : 'bg-error-container text-on-error-container' }}">
                  <span class="material-symbols-outlined text-[13px]">{{ $user->email_verified_at ? 'verified' : 'error' }}</span>
                  {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                </span>
              </div>
            </div>
          </div>
        </div>

        {{-- Tab: Ubah Password --}}
        <div x-show="tab === 'password'" x-transition class="mt-4">
          <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm p-6">
            <h3 class="text-headline-sm font-headline-sm text-on-surface mb-1">Ubah Password</h3>
            <p class="text-body-sm font-body-sm text-on-surface-variant mb-6">Pastikan password baru minimal 8 karakter.</p>

            <form method="POST" action="{{ route('profil.password') }}" class="space-y-5">
              @csrf @method('PUT')

              {{-- Password Lama --}}
              <div class="space-y-1.5" x-data="{ show: false }">
                <label class="text-label-md font-label-md text-on-surface-variant block">
                  Password Lama <span class="text-error">*</span>
                </label>
                <div class="relative">
                  <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">lock</span>
                  <input :type="show ? 'text' : 'password'" name="current_password"
                         class="input-field pl-10 pr-10" placeholder="Password saat ini" required>
                  <button type="button" @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[18px]" x-text="show ? 'visibility_off' : 'visibility'"></span>
                  </button>
                </div>
              </div>

              {{-- Password Baru --}}
              <div class="space-y-1.5" x-data="{ show: false }">
                <label class="text-label-md font-label-md text-on-surface-variant block">
                  Password Baru <span class="text-error">*</span>
                </label>
                <div class="relative">
                  <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">lock_open</span>
                  <input :type="show ? 'text' : 'password'" name="password"
                         class="input-field pl-10 pr-10" placeholder="Minimal 8 karakter" required>
                  <button type="button" @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[18px]" x-text="show ? 'visibility_off' : 'visibility'"></span>
                  </button>
                </div>
              </div>

              {{-- Konfirmasi Password --}}
              <div class="space-y-1.5" x-data="{ show: false }">
                <label class="text-label-md font-label-md text-on-surface-variant block">
                  Konfirmasi Password Baru <span class="text-error">*</span>
                </label>
                <div class="relative">
                  <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">lock_reset</span>
                  <input :type="show ? 'text' : 'password'" name="password_confirmation"
                         class="input-field pl-10 pr-10" placeholder="Ulangi password baru" required>
                  <button type="button" @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[18px]" x-text="show ? 'visibility_off' : 'visibility'"></span>
                  </button>
                </div>
              </div>

              <div class="flex justify-end pt-2">
                <button type="submit" class="btn-primary">
                  <span class="material-symbols-outlined text-[18px]">key</span>
                  Ubah Password
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </main>
</div>

<script>
function previewAndUpload(input) {
  if (input.files && input.files[0]) {
    const file = input.files[0];
    // Validasi ukuran di client side
    if (file.size > 2 * 1024 * 1024) {
      alert('Ukuran foto maksimal 2MB.');
      input.value = '';
      return;
    }
    // Preview
    const reader = new FileReader();
    reader.onload = function(e) {
      const preview = document.getElementById('avatar-preview');
      const placeholder = document.getElementById('avatar-placeholder');
      if (preview) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
      }
      if (placeholder) {
        placeholder.classList.add('hidden');
      }
    };
    reader.readAsDataURL(file);
    // Auto submit
    document.getElementById('avatar-form').submit();
  }
}
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>

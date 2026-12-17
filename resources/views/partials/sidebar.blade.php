{{-- 
  Sidebar Partial - dipakai di semua halaman
  Usage: @include('partials.sidebar')
  Halaman aktif terdeteksi otomatis dari route name saat ini.
  Responsive: sidebar tersembunyi di mobile/tablet, muncul dengan tombol hamburger.
--}}
@php
  $currentRoute = request()->route() ? request()->route()->getName() : '';
  $user = auth()->user();
  $hasNoRoles = $user ? ($user->roles->count() === 0) : true;
  $isSuperAdmin = $hasNoRoles || ($user && $user->hasRole('Super Admin'));
@endphp

{{-- Overlay backdrop for mobile sidebar --}}
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"
     style="display: none;"></div>

<aside class="fixed left-0 top-0 h-full w-64 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)] transition-transform duration-300 ease-in-out"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
  <div class="flex flex-col">
    <div class="h-16 px-space-md flex items-center gap-space-sm">
      <img alt="Logo PUSDIG" class="h-8 w-auto object-contain" src="{{ asset('images/logo-pusdig.png') }}">
      <div class="flex flex-col min-w-0">
        <span class="text-primary font-bold truncate leading-tight text-headline-sm font-headline-sm">PUSDIG</span>
        <span class="text-on-surface-variant truncate text-label-sm font-label-sm">(Puskesmas Digital)</span>
      </div>
      {{-- Close button for mobile --}}
      <button @click="sidebarOpen = false" class="ml-auto p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors lg:hidden">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>
    <div class="px-space-md py-space-xs"><div class="h-px w-full bg-outline-variant/30"></div></div>

    <nav class="flex-1 px-space-sm space-y-1 mt-space-xs overflow-y-auto">

      {{-- Dashboard - Semua Role --}}
      @php $active = str_starts_with($currentRoute, 'dashboard') @endphp
      <a href="{{ route('dashboard') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">dashboard</span>
        <span class="text-label-lg font-label-lg">Dashboard</span>
      </a>

      {{-- Pendaftaran Pasien - Super Admin & Kasir --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Kasir'])))
      @php $active = str_starts_with($currentRoute, 'pendaftaran') @endphp
      <a href="{{ route('pendaftaran.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
        <span class="text-label-lg font-label-lg">Pendaftaran Pasien</span>
      </a>
      @endif

      {{-- Data Pasien - Super Admin & Kasir --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Kasir'])))
      @php $active = str_starts_with($currentRoute, 'data-pasien') @endphp
      <a href="{{ route('data-pasien.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
        <span class="text-label-lg font-label-lg">Data Pasien</span>
      </a>
      @endif

      {{-- Pelayanan Poliklinik - Super Admin, Poliklinik, Farmasi --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Poliklinik', 'Farmasi'])))
      @php $active = str_starts_with($currentRoute, 'pelayanan-poliklinik') @endphp
      <a href="{{ route('pelayanan-poliklinik.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">medical_services</span>
        <span class="text-label-lg font-label-lg">Pelayanan Poliklinik</span>
      </a>
      @endif

      {{-- Jasa & Layanan - Super Admin, Poliklinik, Farmasi --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Poliklinik', 'Farmasi'])))
      @php $active = str_starts_with($currentRoute, 'jasa-layanan') @endphp
      <a href="{{ route('jasa-layanan.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">home_repair_service</span>
        <span class="text-label-lg font-label-lg">Jasa &amp; Layanan</span>
      </a>
      @endif

      {{-- Kasir & Pembayaran - Super Admin & Kasir --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Kasir'])))
      @php $active = str_starts_with($currentRoute, 'kasir') @endphp
      <a href="{{ route('kasir.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">point_of_sale</span>
        <span class="text-label-lg font-label-lg">Kasir &amp; Pembayaran</span>
      </a>
      @endif

      {{-- Obat & MBHP - Super Admin, Farmasi, Poliklinik --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Farmasi', 'Poliklinik'])))
      @php $active = str_starts_with($currentRoute, 'farmasi') @endphp
      <a href="{{ route('farmasi.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">medication</span>
        <span class="text-label-lg font-label-lg">Obat &amp; MBHP</span>
      </a>
      @endif

      {{-- Laporan - Super Admin & Pimpinan --}}
      @if($isSuperAdmin || ($user && $user->hasAnyRole(['Super Admin', 'Pimpinan'])))
      @php $active = str_starts_with($currentRoute, 'laporan') @endphp
      <a href="{{ route('laporan.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">analytics</span>
        <span class="text-label-lg font-label-lg">Laporan</span>
      </a>
      @endif

      {{-- Manajemen User - Super Admin Only --}}
      @if($isSuperAdmin || ($user && $user->hasRole('Super Admin')))
      @php $active = str_starts_with($currentRoute, 'users') @endphp
      <a href="{{ route('users.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">group</span>
        <span class="text-label-lg font-label-lg">Manajemen User</span>
      </a>
      @endif

      {{-- Manajemen Database - Super Admin Only --}}
      @if($isSuperAdmin || ($user && $user->hasRole('Super Admin')))
      @php $active = str_starts_with($currentRoute, 'database') @endphp
      <a href="{{ route('database.index') }}"
         @click="sidebarOpen = false"
         class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg transition-all
                {{ $active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px]">database</span>
        <span class="text-label-lg font-label-lg">Manajemen Database</span>
      </a>
      @endif

    </nav>
  </div>

  {{-- User Dropdown --}}
  <div class="px-space-sm pb-space-sm">
    @include('partials.user-dropdown')
  </div>

</aside>

{{--
  Partial: User Dropdown Avatar
  Dipakai di sidebar bawah dan header dashboard.
--}}
@php
  $authUser = auth()->user();
  $avatarPath = $authUser->avatar ? public_path('avatars/' . $authUser->avatar) : null;
  $hasAvatar  = $avatarPath && file_exists($avatarPath);
  $avatarUrl  = $hasAvatar ? asset('avatars/' . $authUser->avatar) : null;
  $initials   = strtoupper(substr($authUser->name, 0, 1));
  $roleName   = $authUser->roles->first() ? $authUser->roles->first()->name : 'Super Admin';
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false">
  {{-- Trigger --}}
  <button @click="open = !open"
    class="flex items-center gap-2.5 w-full px-space-md py-2.5 rounded-xl hover:bg-surface-container-high transition-all group">
    {{-- Avatar --}}
    @if ($hasAvatar)
      <img src="{{ $avatarUrl }}" alt="Foto Profil"
           class="w-9 h-9 rounded-full object-cover ring-2 ring-primary/30 flex-shrink-0">
    @else
      <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center flex-shrink-0 ring-2 ring-primary/20">
        <span class="text-on-primary font-bold text-sm">{{ $initials }}</span>
      </div>
    @endif

    {{-- Info --}}
    <div class="flex-1 text-left min-w-0 hidden lg:block">
      <p class="text-label-md font-label-md text-on-surface font-bold truncate leading-tight">{{ $authUser->name }}</p>
      <div class="flex items-center gap-1.5 mt-0.5">
        <span class="text-[10px] font-semibold px-1.5 py-0.2 rounded bg-primary/10 text-primary truncate max-w-[100px]">{{ $roleName }}</span>
        @if($authUser->jabatan)
          <span class="text-label-sm font-label-sm text-on-surface-variant truncate leading-tight">&bull; {{ $authUser->jabatan }}</span>
        @endif
      </div>
    </div>
    <span class="material-symbols-outlined text-on-surface-variant text-[18px] transition-transform duration-200 hidden lg:block"
          :class="open ? 'rotate-180' : ''">expand_more</span>
  </button>

  {{-- Dropdown --}}
  <div x-show="open"
       x-transition:enter="transition ease-out duration-150"
       x-transition:enter-start="opacity-0 translate-y-1"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-100"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-1"
       class="absolute bottom-full left-0 right-0 mb-2 bg-surface-container-lowest rounded-xl shadow-lg border border-outline-variant/30 overflow-hidden z-50"
       style="display:none;">

    {{-- Header dropdown --}}
    <div class="px-4 py-3 bg-surface-container-low border-b border-outline-variant/20">
      <div class="flex items-center gap-3">
        @if ($hasAvatar)
          <img src="{{ $avatarUrl }}" alt="Foto Profil"
               class="w-10 h-10 rounded-full object-cover ring-2 ring-primary/30">
        @else
          <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center ring-2 ring-primary/20">
            <span class="text-on-primary font-bold text-sm">{{ $initials }}</span>
          </div>
        @endif
        <div class="min-w-0">
          <p class="text-label-md font-label-md text-on-surface font-bold leading-tight truncate">{{ $authUser->name }}</p>
          <p class="text-label-sm font-label-sm text-on-surface-variant leading-tight truncate">{{ $authUser->email }}</p>
          <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary text-on-primary">{{ $roleName }}</span>
        </div>
      </div>
    </div>

    {{-- Menu items --}}
    <div class="py-1.5">
      <a href="{{ route('profil') }}"
         class="flex items-center gap-3 px-4 py-2.5 text-label-md font-label-md text-on-surface hover:bg-surface-container-high transition-colors">
        <span class="material-symbols-outlined text-[18px] text-primary">manage_accounts</span>
        <span>Profil Akun</span>
      </a>
    </div>

    <div class="border-t border-outline-variant/20 py-1.5">
      <form method="POST" action="{{ route('profil.logout') }}">
        @csrf
        <button type="submit"
          class="flex items-center gap-3 px-4 py-2.5 w-full text-left text-label-md font-label-md text-error hover:bg-error-container/40 transition-colors">
          <span class="material-symbols-outlined text-[18px]">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </div>
</div>

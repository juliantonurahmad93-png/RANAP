<x-layouts::auth.puskesmas :title="__('Masuk Sistem Administrasi')">

    {{-- Role Identification Header --}}
    <div class="flex items-center justify-between border-b pb-5 mb-6" style="border-color:#F1F5F9;">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold mb-2 border"
                  style="background:#F0FDFA;color:#0F766E;border-color:rgba(13,148,136,0.3);">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
                Akses Petugas Loket &amp; Kasir Umum
            </span>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Masuk ke Sistem Administrasi</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Sistem PUSDIG Pelayanan &amp; Kasir Pasien Umum - Puskesmas Rawajitu Timur
            </p>
        </div>
        {{-- Emblem --}}
        <div class="hidden sm:flex w-12 h-12 items-center justify-center rounded-xl border flex-shrink-0 overflow-hidden bg-white"
             style="border-color:#E2E8F0;">
            <img src="{{ asset('images/logo-pusdig.png') }}" alt="Logo PUSDIG" class="w-8 h-8 object-contain">
        </div>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-5 p-3.5 rounded-lg border flex items-start gap-3 text-xs leading-relaxed"
             style="background:#F0FDF4;border-color:#A7F3D0;color:#064E3B;">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-5 p-3.5 rounded-lg border flex items-start gap-3 text-xs leading-relaxed"
             style="background:#FEF2F2;border-color:#FCA5A5;color:#7F1D1D;">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color:#DC2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Shift Info Notice --}}
    <div class="mb-6 p-3.5 rounded-lg border flex items-start gap-3 text-xs leading-relaxed"
         style="background:#F0FDF4;border-color:#A7F3D0;color:#064E3B;">
        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        <div>
            <span class="font-semibold" style="color:#052e16;">Informasi Jam Operasional:</span>
            Pastikan loket kasir dipilih sesuai dengan jadwal shift yang tertera di surat penugasan harian dinas.
        </div>
    </div>

    {{-- Login Form --}}
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        {{-- Email / NIP --}}
        <div>
            <label class="pusk-label" for="pusk-email">
                Email / NIP Petugas Loket
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-5 h-5" style="color:#94A3B8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                    </svg>
                </div>
                <input
                    id="pusk-email"
                    class="pusk-input @error('email') !border-red-400 !ring-0 focus:!ring-red-200 @enderror"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@puskesmas.go.id"
                >
            </div>
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="pusk-label" for="pusk-password" style="margin-bottom:0;">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs font-semibold transition-colors"
                       style="color:#0F766E;"
                       onmouseover="this.style.color='#115E59'"
                       onmouseout="this.style.color='#0F766E'">
                        Lupa Kata Sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-5 h-5" style="color:#94A3B8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                    </svg>
                </div>
                <input
                    id="pusk-password"
                    class="pusk-input pusk-input-pr @error('password') !border-red-400 @enderror"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                >
                <button type="button"
                        id="pusk-toggle-password"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center transition-colors"
                        style="color:#94A3B8;"
                        onmouseover="this.style.color='#475569'"
                        onmouseout="this.style.color='#94A3B8'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="pusk-eye-icon">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center cursor-pointer select-none gap-2">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-slate-300 transition duration-150 ease-in-out cursor-pointer"
                    style="color:#0D9488;accent-color:#0D9488;"
                >
                <span class="text-xs text-slate-600 font-medium">Ingat sesi kerja pada komputer loket ini</span>
            </label>
        </div>

        {{-- Submit Button --}}
        <div class="pt-2">
            <button type="submit" class="pusk-btn-primary" id="pusk-login-btn">
                <span>Masuk ke Dashboard Loket</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"/>
                </svg>
            </button>
        </div>
    </form>

    {{-- Security Badges --}}
    <div class="mt-8 pt-5 border-t flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-500"
         style="border-color:#F1F5F9;">
        <div class="flex items-center gap-1.5">
            <svg class="w-4 h-4 flex-shrink-0" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            <span>Permenkes No. 24 Th 2022 (RME)</span>
        </div>
        <div class="flex items-center gap-1.5 text-slate-400">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            <span>Enkripsi SSL 256-Bit</span>
        </div>
    </div>

</x-layouts::auth.puskesmas>


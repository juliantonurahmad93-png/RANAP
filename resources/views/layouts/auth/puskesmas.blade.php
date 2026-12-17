<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>
            {{ filled($title ?? null) ? $title.' - '.config('app.name', 'PUSDIG') : config('app.name', 'PUSDIG - Puskesmas Digital Rawajitu Timur') }}
        </title>
        @include('partials.meta-tags')

        {{-- Google Fonts: Plus Jakarta Sans --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxAppearance

        <style>
            body, html { font-family: 'Plus Jakarta Sans', sans-serif !important; }
            .pusk-dot-pattern {
                background-image: radial-gradient(#ffffff 1px, transparent 1px);
                background-size: 24px 24px;
            }
            @keyframes pusk-pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.4; }
            }
            .pusk-pulse { animation: pusk-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
            .pusk-input {
                display: block; width: 100%;
                padding: 0.625rem 1rem 0.625rem 2.75rem;
                font-size: 0.875rem; color: #0f172a;
                border: 1px solid #CBD5E1; border-radius: 0.5rem;
                background: #fff; outline: none;
                transition: border-color 0.15s, box-shadow 0.15s;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .pusk-input::placeholder { color: #94A3B8; }
            .pusk-input:focus {
                border-color: #0D9488;
                box-shadow: 0 0 0 3px rgba(13,148,136,0.15);
            }
            .pusk-input-pr { padding-right: 2.75rem; }
            .pusk-btn-primary {
                width: 100%; display: inline-flex; align-items: center;
                justify-content: center; gap: 0.5rem;
                padding: 0.75rem 1.5rem; border-radius: 0.5rem;
                font-size: 0.875rem; font-weight: 700; color: #fff;
                background: #0D9488; border: none; cursor: pointer;
                box-shadow: 0 4px 6px -1px rgba(13,148,136,0.2);
                transition: background 0.2s, box-shadow 0.2s;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .pusk-btn-primary:hover { background: #0F766E; }
            .pusk-btn-primary:active { background: #115E59; }
            .pusk-btn-primary:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgba(13,148,136,0.3);
            }
            .pusk-label {
                display: block; font-size: 0.6875rem; font-weight: 700;
                text-transform: uppercase; letter-spacing: 0.04em;
                color: #334155; margin-bottom: 0.375rem;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="min-h-screen antialiased" style="background:#F8FAFC; font-family:'Plus Jakarta Sans',sans-serif;">

        <div class="min-h-screen w-full flex flex-col lg:flex-row">

            {{-- ===== LEFT: BRANDING PANEL ===== --}}
            <div class="hidden lg:flex lg:w-1/2 xl:w-5/12 flex-col justify-between p-10 xl:p-14 text-white relative overflow-hidden"
                 style="background: linear-gradient(135deg, #115E59 0%, #0F766E 50%, #0D4A46 100%);">

                {{-- Ambient glows --}}
                <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full blur-3xl pointer-events-none"
                     style="background: rgba(45,212,191,0.15);"></div>
                <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full blur-3xl pointer-events-none"
                     style="background: rgba(52,211,153,0.15);"></div>
                <div class="absolute inset-0 pusk-dot-pattern opacity-5 pointer-events-none"></div>

                {{-- Brand Header --}}
                <div class="relative z-10">
                    <div class="flex items-center gap-3.5 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-white p-1.5 shadow-md flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/logo-pusdig.png') }}" alt="Logo PUSDIG" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h1 class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                                PUSDIG
                                <span class="text-[10px] font-semibold tracking-wider uppercase px-2 py-0.5 rounded-full border"
                                      style="background:rgba(52,211,153,0.2);color:#6EE7B7;border-color:rgba(52,211,153,0.3);">
                                    v2.4.1
                                </span>
                            </h1>
                            <p class="text-xs font-medium" style="color:#A7F3D0;">(Puskesmas Digital) - Puskesmas Rawajitu Timur</p>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-medium"
                             style="background:rgba(15,118,110,0.6);border-color:rgba(20,184,166,0.4);color:#A7F3D0;">
                            <span class="w-2 h-2 rounded-full pusk-pulse" style="background:#34D399;"></span>
                            Pelayanan Loket Kasir Pasien Umum (Non-BPJS)
                        </div>
                        <h2 class="text-3xl font-extrabold text-white leading-tight">
                            Pelayanan Cepat, Transparan, &amp; Terstandarisasi Kemenkes.
                        </h2>
                        <p class="text-sm leading-relaxed" style="color:rgba(167,243,208,0.9);">
                            Mempermudah administrasi pasien umum, pencatatan rekam medis elektronik (RME), dan rekonsiliasi kasir terpadu dalam satu gerbang pelayanan.
                        </p>
                    </div>
                </div>

                {{-- Staff Profile Card --}}
                <div class="relative z-10 my-6">
                    <div class="rounded-2xl overflow-hidden shadow-2xl border backdrop-blur-md"
                         style="border-color:rgba(20,184,166,0.5);background:rgba(7,59,56,0.4);">
                        <div class="relative h-56 w-full overflow-hidden bg-teal-800">
                            <img src="{{ asset('images/nakes-puskesmas.jpg') }}"
                                 alt="Petugas Administrasi Puskesmas"
                                 class="w-full h-full object-cover object-center">
                            <div class="absolute inset-0" style="background:linear-gradient(to top,#042f2e,rgba(7,59,56,0.3),transparent);"></div>
                            <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between">
                                <div class="bg-white/95 backdrop-blur-sm px-3.5 py-2 rounded-xl shadow-lg">
                                    <p class="text-xs font-bold text-slate-800">Siti Nurhaliza, A.Md.RMIK</p>
                                    <p class="text-[11px] font-medium" style="color:#0F766E;">Koordinator Loket &amp; Kasir Utama</p>
                                </div>
                                <div class="flex items-center gap-1.5 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg"
                                     style="background:rgba(5,150,105,0.9);">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"/>
                                    </svg>
                                    Terverifikasi
                                </div>
                            </div>
                        </div>
                        <div class="p-4 border-t" style="background:rgba(2,44,42,0.6);border-color:rgba(20,184,166,0.4);">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-lg" style="background:rgba(15,118,110,0.8);">
                                    <svg class="w-5 h-5" style="color:#5EEAD4;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-white">Integrasi SIMPUS &amp; SatuSehat</p>
                                    <p class="text-[11px]" style="color:rgba(167,243,208,0.8);">Sesuai Permenkes No. 24 Tahun 2022 tentang Rekam Medis Elektronik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom footnote --}}
                <div class="relative z-10 pt-4 border-t flex items-center justify-between text-xs"
                     style="border-color:rgba(20,184,166,0.5);color:rgba(167,243,208,0.8);">
                    <span>Dinas Kesehatan Kabupaten/Kota</span>
                    <span class="flex items-center gap-1.5 font-medium" style="color:#6EE7B7;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                        </svg>
                        Sistem Terenkripsi SSL
                    </span>
                </div>
            </div>

            {{-- ===== RIGHT: LOGIN FORM ===== --}}
            <div class="w-full lg:w-1/2 xl:w-7/12 flex-1 flex items-center justify-center p-6 sm:p-10 md:p-12"
                 style="background:#F8FAFC;">
                <div class="w-full max-w-xl">

                    {{-- Mobile Header --}}
                    <div class="lg:hidden flex items-center gap-3 mb-6 p-4 rounded-xl border"
                         style="background:#F0FDFA;border-color:#CCFBF1;">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#0D9488;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="w-7 h-7">
                                <circle cx="24" cy="24" r="22" fill="white" fill-opacity="0.3"/>
                                <rect x="21" y="12" width="6" height="24" rx="2" fill="white"/>
                                <rect x="12" y="21" width="24" height="6" rx="2" fill="white"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">PUSDIG (Puskesmas Digital)</h2>
                            <p class="text-xs font-medium" style="color:#0F766E;">Puskesmas Rawajitu Timur &bull; Kasir Pasien Umum</p>
                        </div>
                    </div>

                    {{-- Main Card --}}
                    <div class="bg-white rounded-2xl border p-8 sm:p-10 relative"
                         style="box-shadow:0 20px 25px -5px rgba(7,59,56,0.05),0 10px 10px -5px rgba(7,59,56,0.04);border-color:rgba(203,213,225,0.8);">
                        {{ $slot }}
                    </div>

                    {{-- Footer --}}
                    <div class="mt-6 text-center text-xs text-slate-500 space-y-1">
                        <p>
                            Kendala login atau printer billing kasir? Hubungi
                            <a href="#" class="font-semibold underline" style="color:#0F766E;">Helpdesk SIMPUS / IT Dinkes</a>
                        </p>
                        <p class="text-[11px] text-slate-400">
                            Hak Cipta &copy; {{ date('Y') }} PUSDIG (Puskesmas Digital) &bull; Puskesmas Rawajitu Timur
                        </p>
                    </div>
                </div>
            </div>

        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts

        <script>
        // Password visibility toggle (global, reused by login form)
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('pusk-toggle-password');
            var inp = document.getElementById('pusk-password');
            var icon = document.getElementById('pusk-eye-icon');
            if (btn && inp && icon) {
                btn.addEventListener('click', function () {
                    var isPassword = inp.getAttribute('type') === 'password';
                    inp.setAttribute('type', isPassword ? 'text' : 'password');
                    if (isPassword) {
                        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
                    } else {
                        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
                    }
                });
            }
        });
        </script>
    </body>
</html>
{{-- 
  Meta Tags & Open Graph untuk Favicon dan WhatsApp Share Preview
  Dapat digunakan di semua halaman via: @include('partials.meta-tags')
--}}
@php
    $appTitle = 'PUSDIG - Puskesmas Digital Rawajitu Timur';
    $pageTitle = isset($title) && filled($title) ? $title . ' - PUSDIG' : $appTitle;
    $metaDescription = $metaDescription ?? 'Sistem Informasi Manajemen Pelayanan Pasien, Rekam Medis Elektronik (RME), Loket Pendaftaran & Pembayaran Kasir Puskesmas Rawajitu Timur.';
    $logoUrl = asset('images/logo-pusdig.png');
    $ogBannerUrl = asset('images/og-banner.jpg');
    $canonicalUrl = url()->current();
@endphp

{{-- Standard SEO Meta Tags --}}
<meta name="description" content="{{ $metaDescription }}" />
<meta name="keywords" content="PUSDIG, Puskesmas Digital, Puskesmas Rawajitu Timur, Rekam Medis Elektronik, RME, Loket Pasien, Kasir Puskesmas, Rawajitu Timur" />
<meta name="author" content="Puskesmas Rawajitu Timur" />
<meta name="theme-color" content="#00685f" />
<meta name="msapplication-TileColor" content="#00685f" />

{{-- Favicon Links (Logo Website PUSDIG) --}}
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=3" />
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=3" />
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=3" />

{{-- Open Graph / WhatsApp / Facebook Preview --}}
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ $canonicalUrl }}" />
<meta property="og:site_name" content="PUSDIG (Puskesmas Digital)" />
<meta property="og:title" content="{{ $pageTitle }}" />
<meta property="og:description" content="{{ $metaDescription }}" />

{{-- Image for WhatsApp (512x512 Logo and High-Res Banner) --}}
<meta property="og:image" content="{{ $logoUrl }}" />
<meta property="og:image:secure_url" content="{{ $logoUrl }}" />
<meta property="og:image:type" content="image/png" />
<meta property="og:image:width" content="512" />
<meta property="og:image:height" content="512" />
<meta property="og:image:alt" content="Logo PUSDIG Puskesmas Rawajitu Timur" />

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary" />
<meta name="twitter:title" content="{{ $pageTitle }}" />
<meta name="twitter:description" content="{{ $metaDescription }}" />
<meta name="twitter:image" content="{{ $logoUrl }}" />

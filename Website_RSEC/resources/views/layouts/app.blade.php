@php
    $siteName = config('hospital.name');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? "{$pageTitle} | {$siteName}" : "{$siteName} — Kota Surabaya";
    $description = trim($__env->yieldContent('meta_description')) ?: 'Website resmi RSUD Eka Candrarini Kota Surabaya: jadwal dokter, layanan, ketersediaan kamar, IGD 24 jam, dan informasi rumah sakit.';
    $navigation = \App\Support\Navigation::main();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#8f5457">

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/brand/icon-512.png') }}">
    <meta name="twitter:card" content="summary">

    {{-- ?v= memaksa browser memuat ulang favicon setelah gambarnya diganti --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">

    {{-- Terapkan pengaturan aksesibilitas tersimpan sebelum render (anti kedip) --}}
    <script>
        try {
            const a11y = JSON.parse(localStorage.getItem('rsec-a11y') || '{}');
            if (a11y.size === 'lg' || a11y.size === 'xl') document.documentElement.dataset.textSize = a11y.size;
            if (a11y.highContrast === true) document.documentElement.dataset.contrast = 'high';
        } catch (e) {}
    </script>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @stack('head')
</head>
<body @class([trim($__env->yieldContent('body_class'))])>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <x-site.navbar :navigation="$navigation" />
    <x-site.mobile-menu :navigation="$navigation" />

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <x-site.footer :navigation="$navigation" />
    <x-site.search-modal />

    @stack('scripts')
</body>
</html>

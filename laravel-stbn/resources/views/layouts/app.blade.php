<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal resmi Sekolah Tinggi Bisnis Nusantara (STBN) dengan modul Inkubator Bisnis Mahasiswa dan Produk.">
    <title>@yield('title', 'Portal STBN — Sekolah Tinggi Bisnis Nusantara')</title>

    <!-- Google Fonts: Plus Jakarta Sans (judul & label) + Inter (isi) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Alpine.js melalui Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-ink font-body antialiased overflow-x-hidden"
    x-data="portalSTBN"
    x-on:keydown.escape.window="closeModal()">

    <!-- ==================== NAVBAR ==================== -->
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <!-- ==================== FOOTER ==================== -->
    <x-footer />

    <!-- ==================== MODAL DETAIL STARTUP ==================== -->
    <x-startup-modal />

    @stack('scripts')
</body>
</html>

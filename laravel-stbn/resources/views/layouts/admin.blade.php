<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') — STBN Admin</title>

    <!-- Google Fonts: Plus Jakarta Sans (judul & label) + Inter (isi) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Alpine.js melalui Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-ink font-body antialiased overflow-x-hidden"
    x-data="{ adminNavOpen: false }"
    x-on:keydown.escape.window="adminNavOpen = false">

    <div class="min-h-screen lg:flex">
        <!-- Overlay gelap saat menu admin mobile terbuka -->
        <div x-show="adminNavOpen" x-cloak @click="adminNavOpen = false"
            class="fixed inset-0 z-30 bg-forest/60 backdrop-blur-[2px] lg:hidden"
            aria-hidden="true"></div>

        <!-- Sidebar admin -->
        <aside id="admin-sidebar" x-cloak
            class="fixed inset-y-0 left-0 z-40 w-64 bg-forest text-white flex flex-col transition-transform duration-200 lg:static shrink-0"
            :class="adminNavOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            aria-label="Navigasi admin">
            <div class="h-20 px-5 flex items-center justify-between gap-3 border-b border-white/10">
                <a href="{{ route('admin.startups.index') }}" class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 rounded-lg bg-emerald flex items-center justify-center text-white font-display font-extrabold text-xl shrink-0">S</span>
                    <span class="leading-tight min-w-0">
                        <span class="block font-display font-bold text-lg truncate">STBN Admin</span>
                        <span class="block text-[11px] text-sage/90 truncate">Panel Inkubator</span>
                    </span>
                </a>
                <button type="button" @click="adminNavOpen = false"
                    class="lg:hidden shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-lg border border-white/15 text-white hover:bg-emerald/50 transition"
                    aria-label="Tutup menu admin">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto" aria-label="Menu utama admin">
                <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-sage/70">Menu</p>
                <a href="{{ route('admin.startups.index') }}"
                    class="min-h-[44px] px-3 rounded-lg flex items-center gap-3 text-sm font-semibold transition {{ request()->routeIs('admin.startups.*') ? 'bg-emerald text-white shadow-soft' : 'text-sage/95 hover:bg-emerald/50 hover:text-white' }}"
                    @if (request()->routeIs('admin.startups.*')) aria-current="page" @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Kelola Startup</span>
                </a>
                <a href="{{ route('home') }}#inkubator"
                    class="min-h-[44px] px-3 rounded-lg flex items-center gap-3 text-sm font-semibold text-sage/95 hover:bg-emerald/50 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Lihat Portal Publik</span>
                </a>
            </nav>

            <!-- Info pengguna & tombol logout -->
            <div class="p-4 border-t border-white/10">
                <div class="rounded-xl bg-white/5 border border-white/10 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-sage/70">Masuk sebagai</p>
                    <p class="mt-1 text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-xs text-sage/80 truncate">{{ auth()->user()->email ?? '' }}</p>
                    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                        @csrf
                        <button type="submit"
                            class="w-full min-h-[44px] px-4 rounded-lg border border-white/20 text-sm font-semibold text-white hover:bg-emerald-bright transition inline-flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Area konten utama -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Topbar mobile -->
            <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur border-b border-line flex items-center justify-between gap-3 px-4 sm:px-6 lg:hidden">
                <button type="button" @click="adminNavOpen = true"
                    class="inline-flex items-center justify-center w-11 h-11 rounded-lg bg-forest text-white hover:bg-emerald transition"
                    aria-label="Buka menu admin" aria-controls="admin-sidebar" :aria-expanded="adminNavOpen.toString()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <p class="font-display font-bold text-forest truncate">Panel Admin STBN</p>
                <span class="w-11 h-11 rounded-lg bg-mint border border-sage flex items-center justify-center text-emerald text-sm font-bold shrink-0" aria-hidden="true">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
            </header>

            <main class="flex-1 w-full p-4 sm:p-6 lg:p-8">
                <!-- Notifikasi flash sukses -->
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" role="status"
                        class="mb-5 flex items-start gap-3 bg-mint border border-sage text-forest rounded-xl px-4 py-3 shadow-soft">
                        <span class="shrink-0 w-6 h-6 rounded-full bg-emerald text-white flex items-center justify-center mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="flex-1 text-sm font-medium leading-6">{{ session('success') }}</p>
                        <button type="button" @click="show = false"
                            class="shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-sage transition"
                            aria-label="Tutup notifikasi">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 sm:px-6 lg:px-8 pb-6 text-xs text-slateink/80">
                &copy; {{ date('Y') }} STBN — Panel Admin Inkubator Bisnis Mahasiswa
            </footer>
        </div>
    </div>
</body>
</html>

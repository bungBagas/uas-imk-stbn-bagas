<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin — Portal STBN</title>

    <!-- Google Fonts: Plus Jakarta Sans (judul & label) + Inter (isi) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Alpine.js melalui Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mint text-ink font-body antialiased overflow-x-hidden">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Panel branding (hanya desktop) -->
        <section class="relative hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-between overflow-hidden bg-forest text-white p-12">
            <!-- Ornamen latar hijau -->
            <div class="pointer-events-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-emerald/30 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-20 w-96 h-96 rounded-full bg-emerald-bright/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex items-center gap-3">
                <span class="w-11 h-11 rounded-lg bg-emerald flex items-center justify-center font-display font-extrabold text-xl">S</span>
                <div class="leading-tight">
                    <p class="font-display font-bold text-xl">STBN</p>
                    <p class="text-xs text-sage/90">Sekolah Tinggi Bisnis Nusantara</p>
                </div>
            </div>

            <div class="relative max-w-xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-sage/90">Panel Admin</p>
                <h1 class="mt-3 font-display text-4xl xl:text-5xl font-extrabold leading-[1.12]">
                    Kelola Ekosistem Startup Mahasiswa STBN
                </h1>
                <p class="mt-5 text-base leading-7 text-sage/90">
                    Tambah, perbarui, atur status tayang, dan hapus data Inkubator Bisnis Mahasiswa &amp; Produk dari satu tempat.
                </p>
                <div class="mt-8 flex flex-wrap gap-3 text-xs font-semibold">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15">
                        <span class="w-2 h-2 rounded-full bg-emerald-bright"></span> MySQL &amp; PostgreSQL
                    </span>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15">
                        <span class="w-2 h-2 rounded-full bg-gold"></span> Status Draft / Published
                    </span>
                </div>
            </div>

            <p class="relative text-xs text-sage/70">Portal Institusi STBN &middot; Modul Inkubator Bisnis Mahasiswa</p>
        </section>

        <!-- Panel form login -->
        <section class="lg:col-span-6 xl:col-span-5 flex items-center justify-center p-5 sm:p-8">
            <div class="w-full max-w-md bg-white rounded-xl border border-line shadow-lift p-6 sm:p-8">
                <!-- Logo (mobile) -->
                <div class="flex items-center gap-3 lg:hidden">
                    <span class="w-10 h-10 rounded-lg bg-forest text-white flex items-center justify-center font-display font-extrabold text-xl">S</span>
                    <div class="leading-tight">
                        <p class="font-display font-bold text-forest">STBN</p>
                        <p class="text-[11px] text-slateink">Sekolah Tinggi Bisnis Nusantara</p>
                    </div>
                </div>

                <span class="mt-5 lg:mt-0 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-mint text-forest border border-sage text-xs font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Area Terbatas Admin
                </span>

                <h2 class="mt-4 font-display text-2xl sm:text-3xl font-bold text-forest leading-tight">Masuk Panel Admin</h2>
                <p class="mt-2 text-sm leading-6 text-slateink">
                    Gunakan akun admin kampus untuk mengelola data startup Inkubator Bisnis Mahasiswa STBN.
                </p>

                {{-- Notifikasi sukses (mis. setelah logout) --}}
                @if (session('success'))
                    <div role="status" class="mt-5 flex items-start gap-2.5 rounded-xl bg-mint border border-sage px-4 py-3 text-sm text-forest">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-emerald mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="leading-6">{{ session('success') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-forest mb-2">Email Admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                            required autofocus autocomplete="username" placeholder="nama@stbn.ac.id"
                            @class([
                                'w-full min-h-[44px] px-4 rounded-lg border bg-white text-sm text-ink placeholder:text-slateink/50 focus:outline-none focus:ring-2 focus:ring-emerald/40 focus:border-emerald',
                                'border-rose-400' => $errors->has('email'),
                                'border-line' => ! $errors->has('email'),
                            ])>
                        @error('email')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ showPassword: false }">
                        <label for="password" class="block text-sm font-semibold text-forest mb-2">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" x-bind:type="showPassword ? 'text' : 'password'"
                                required autocomplete="current-password" placeholder="Masukkan kata sandi"
                                @class([
                                    'w-full min-h-[44px] pl-4 pr-16 rounded-lg border bg-white text-sm text-ink placeholder:text-slateink/50 focus:outline-none focus:ring-2 focus:ring-emerald/40 focus:border-emerald',
                                    'border-rose-400' => $errors->has('password'),
                                    'border-line' => ! $errors->has('password'),
                                ])>
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 px-3 inline-flex items-center text-xs font-semibold text-emerald hover:text-forest transition rounded-r-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                                x-bind:aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                aria-label="Tampilkan kata sandi">
                                <span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-2.5 text-sm text-slateink cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                            class="w-4 h-4 rounded border-line text-emerald focus:ring-emerald/40">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit"
                        class="w-full min-h-[44px] px-5 rounded-lg bg-emerald text-white text-sm font-semibold hover:bg-forest transition inline-flex items-center justify-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk ke Panel Admin
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-line flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center justify-center min-h-[44px] text-sm font-semibold text-emerald hover:text-forest transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Portal STBN
                    </a>
                    <p class="text-xs text-slateink/80 sm:text-right">Akun diatur melalui ADMIN_EMAIL &amp; ADMIN_PASSWORD di .env.</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>

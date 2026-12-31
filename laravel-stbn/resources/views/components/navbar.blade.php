<header class="sticky top-0 z-40 bg-forest text-white border-b border-white/10 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-20 flex items-center justify-between gap-4">
            <!-- Logo / Identitas -->
            <a href="#beranda" class="flex items-center gap-3 shrink-0" aria-label="Beranda STBN">
                <div class="w-10 h-10 rounded-lg bg-emerald flex items-center justify-center text-white font-display font-extrabold text-xl">S</div>
                <div class="leading-tight">
                    <p class="font-display font-bold text-lg tracking-tight">STBN</p>
                    <p class="text-[11px] sm:text-xs text-sage/90 hidden sm:block">Sekolah Tinggi Bisnis Nusantara</p>
                </div>
            </a>

            <!-- Navigasi desktop -->
            <nav class="hidden lg:flex items-center gap-6" aria-label="Navigasi utama">
                <a href="#beranda" class="text-sm font-semibold text-white hover:text-sage transition">Beranda</a>
                <a href="#profil" class="text-sm font-semibold text-sage/90 hover:text-white transition">Profil</a>
                <a href="#program-studi" class="text-sm font-semibold text-sage/90 hover:text-white transition">Program Studi</a>
                <a href="#inkubator" class="text-sm font-semibold text-sage/90 hover:text-white transition">Inkubator Bisnis</a>
                <a href="#berita" class="text-sm font-semibold text-sage/90 hover:text-white transition">Berita</a>
                <a href="#fasilitas" class="text-sm font-semibold text-sage/90 hover:text-white transition">Fasilitas</a>
            </nav>

            <!-- Aksi kanan -->
            <div class="flex items-center gap-2">
                <a href="#inkubator" class="hidden sm:inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-emerald text-white text-sm font-semibold hover:bg-emerald-bright transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70">
                    Jelajahi Startup
                </a>

                <!-- Tombol hamburger mobile -->
                <button type="button" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg bg-emerald text-white border border-white/15 hover:bg-emerald-bright transition"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-nav"
                    aria-label="Buka menu navigasi">
                    <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu mobile -->
        <nav id="mobile-nav" class="lg:hidden border-t border-white/10 pb-4" x-show="mobileMenuOpen" x-cloak x-transition.origin.top aria-label="Navigasi seluler">
            <div class="pt-3 flex flex-col gap-1">
                <a href="#beranda" @click="mobileMenuOpen=false" class="min-h-[44px] px-3 rounded-lg flex items-center text-sm font-semibold hover:bg-emerald/60">Beranda</a>
                <a href="#profil" @click="mobileMenuOpen=false" class="min-h-[44px] px-3 rounded-lg flex items-center text-sm font-semibold text-sage/95 hover:bg-emerald/60 hover:text-white">Profil</a>
                <a href="#program-studi" @click="mobileMenuOpen=false" class="min-h-[44px] px-3 rounded-lg flex items-center text-sm font-semibold text-sage/95 hover:bg-emerald/60 hover:text-white">Program Studi</a>
                <a href="#inkubator" @click="mobileMenuOpen=false" class="min-h-[44px] px-3 rounded-lg flex items-center text-sm font-semibold text-sage/95 hover:bg-emerald/60 hover:text-white">Inkubator Bisnis</a>
                <a href="#berita" @click="mobileMenuOpen=false" class="min-h-[44px] px-3 rounded-lg flex items-center text-sm font-semibold text-sage/95 hover:bg-emerald/60 hover:text-white">Berita</a>
                <a href="#fasilitas" @click="mobileMenuOpen=false" class="min-h-[44px] px-3 rounded-lg flex items-center text-sm font-semibold text-sage/95 hover:bg-emerald/60 hover:text-white">Fasilitas</a>
                <a href="#inkubator" @click="mobileMenuOpen=false" class="mt-2 min-h-[44px] px-4 rounded-lg inline-flex items-center justify-center bg-emerald text-white text-sm font-semibold hover:bg-emerald-bright">Jelajahi Startup</a>
            </div>
        </nav>
    </div>
</header>

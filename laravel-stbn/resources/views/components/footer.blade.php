<footer class="bg-forest text-white pt-14 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-white/15">
            <!-- Identitas kampus -->
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-lg bg-emerald flex items-center justify-center text-white font-display font-extrabold text-xl">S</div>
                    <div>
                        <p class="font-display font-bold text-xl">STBN</p>
                        <p class="text-sm text-sage/90">Sekolah Tinggi Bisnis Nusantara</p>
                    </div>
                </div>
                <p class="mt-5 text-sm leading-7 text-sage/90 max-w-md">Membangun ekosistem pendidikan bisnis yang melahirkan inovator, founder muda, dan pemimpin usaha yang berkarakter dari Kalimantan untuk Indonesia.</p>
                <div class="mt-5 space-y-3 text-sm text-sage/90">
                    <p class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mt-0.5 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Jl. Ahmad Yani KM 33, Banjarbaru, Kalimantan Selatan 70712</span>
                    </p>
                    <p class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mt-0.5 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>info@stbn.ac.id</span>
                    </p>
                    <p class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mt-0.5 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>(0511) 555-0133</span>
                    </p>
                </div>
            </div>

            <!-- Navigasi cepat -->
            <div class="lg:col-span-3">
                <h3 class="font-display font-semibold text-base">Navigasi</h3>
                <ul class="mt-4 space-y-3 text-sm text-sage/90">
                    <li><a href="#profil" class="hover:text-white transition">Profil &amp; Sambutan</a></li>
                    <li><a href="#program-studi" class="hover:text-white transition">Program Studi</a></li>
                    <li><a href="#inkubator" class="hover:text-white transition">Inkubator Bisnis</a></li>
                    <li><a href="#fasilitas" class="hover:text-white transition">Fasilitas Kampus</a></li>
                    <li><a href="#berita" class="hover:text-white transition">Berita &amp; Pengumuman</a></li>
                </ul>
            </div>

            <!-- Kontak / jam layanan -->
            <div class="lg:col-span-4">
                <h3 class="font-display font-semibold text-base">Layanan Informasi</h3>
                <p class="mt-4 text-sm leading-7 text-sage/90">Hubungi kami untuk informasi pendaftaran mahasiswa baru, kerja sama industri, atau pendaftaran inkubator bisnis.</p>
                <div class="mt-4 p-4 rounded-xl bg-white/5 border border-white/10">
                    <p class="text-sm font-semibold text-white">Jam Layanan</p>
                    <p class="mt-1 text-sm text-sage/90">Senin – Jumat, 08.00 – 16.00 WITA</p>
                </div>
                <a href="#inkubator" class="mt-5 inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-emerald text-white text-sm font-semibold hover:bg-emerald-bright transition">
                    Lihat Startup Binaan
                </a>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-sm text-sage/80">
            <p>&copy; 2026 Sekolah Tinggi Bisnis Nusantara (STBN). Seluruh hak cipta dilindungi.</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <p>Portal Institusi &middot; Modul Inkubator Bisnis Mahasiswa</p>
                {{-- Tautan kecil Admin: ke halaman login bila tamu, langsung ke panel bila sudah login --}}
                @auth
                    <a href="{{ route('admin.startups.index') }}"
                        class="inline-flex items-center gap-1.5 min-h-[44px] sm:min-h-0 text-xs font-semibold text-sage hover:text-white underline underline-offset-4 decoration-sage/50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Admin
                    </a>
                @else
                    <a href="{{ route('admin.login') }}"
                        class="inline-flex items-center gap-1.5 min-h-[44px] sm:min-h-0 text-xs font-semibold text-sage hover:text-white underline underline-offset-4 decoration-sage/50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Admin
                    </a>
                @endauth
            </div>
        </div>
    </div>
</footer>

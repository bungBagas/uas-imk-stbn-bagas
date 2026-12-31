@extends('layouts.app')

@section('title', 'Portal STBN — Sekolah Tinggi Bisnis Nusantara')

@section('content')
    <x-hero />

    <!-- ==================== SAMBUTAN PIMPINAN ==================== -->
    <section id="profil" class="py-14 md:py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-5">
                    <div class="relative max-w-md mx-auto lg:mx-0">
                        <div class="absolute -inset-3 bg-sage rounded-2xl -z-10"></div>
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=80" alt="Foto Ketua STBN Dr. Hendra Wijaya, M.M." class="w-full h-[360px] sm:h-[420px] object-cover object-top rounded-2xl border border-line shadow-soft bg-sage">
                        <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur rounded-xl border border-line p-4 shadow-soft">
                            <p class="font-display font-bold text-forest text-base">Dr. Hendra Wijaya, M.M.</p>
                            <p class="text-sm text-slateink">Ketua Sekolah Tinggi Bisnis Nusantara</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <p class="text-sm font-semibold text-emerald uppercase tracking-wider">Sambutan Pimpinan</p>
                    <h2 class="mt-2 font-display text-2xl sm:text-[34px] sm:leading-[1.2] font-bold text-forest">Membangun Generasi Bisnis yang Berkarakter</h2>
                    <div class="mt-6 space-y-4 text-[15px] sm:text-base leading-7 text-slateink">
                        <p>Selamat datang di Sekolah Tinggi Bisnis Nusantara. Kami percaya bahwa pendidikan bisnis bukan sekadar teori di ruang kelas, melainkan keberanian untuk menciptakan nilai nyata bagi masyarakat.</p>
                        <p>Melalui <span class="font-semibold text-forest">Inkubator Bisnis Mahasiswa</span>, STBN mendampingi setiap ide dari tahap validasi hingga siap dipasarkan. Kami mengundang calon mahasiswa, orang tua, dan mitra industri untuk bertumbuh bersama ekosistem bisnis Nusantara.</p>
                    </div>
                    <div class="mt-6 flex items-center gap-4">
                        <div class="h-px flex-1 bg-line"></div>
                        <p class="font-display font-semibold text-forest italic">Hendra Wijaya</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== VISI & MISI ==================== -->
    <section class="py-14 md:py-20 bg-mint border-y border-line/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Visi -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-xl border border-line p-6 sm:p-8 shadow-soft h-full">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sage text-forest">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span class="text-xs font-semibold tracking-wide uppercase">Visi Institusi</span>
                        </div>
                        <h2 class="mt-4 font-display text-2xl sm:text-3xl font-bold text-forest leading-snug">Visi Sekolah Tinggi Bisnis Nusantara</h2>
                        <p class="mt-4 text-[15px] sm:text-base leading-7 text-slateink">
                            Menjadi institusi pendidikan tinggi bisnis terdepan di Kalimantan yang menghasilkan lulusan berintegritas, inovatif, dan mampu menciptakan usaha berdampak bagi masyarakat Nusantara pada tahun 2035.
                        </p>
                        <div class="mt-6 pt-5 border-t border-line flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-mint flex items-center justify-center text-emerald">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                            <p class="text-sm text-slateink">Berorientasi pada dampak ekonomi lokal dan nasional.</p>
                        </div>
                    </div>
                </div>

                <!-- Misi -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-xl border border-line p-6 sm:p-8 shadow-soft">
                        <div class="flex items-end justify-between gap-4 mb-6">
                            <div>
                                <p class="text-sm font-semibold text-emerald uppercase tracking-wider">Arah &amp; Komitmen</p>
                                <h2 class="mt-1 font-display text-2xl font-bold text-forest">Misi STBN</h2>
                            </div>
                            <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-mint text-forest text-xs font-semibold border border-sage">4 Misi Utama</span>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-sage text-forest font-display font-bold flex items-center justify-center">1</span>
                                <p class="text-[15px] sm:text-base leading-7 text-slateink pt-1">Menyelenggarakan pendidikan bisnis terapan yang relevan dengan kebutuhan industri dan UMKM.</p>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-sage text-forest font-display font-bold flex items-center justify-center">2</span>
                                <p class="text-[15px] sm:text-base leading-7 text-slateink pt-1">Mengembangkan inkubator bisnis mahasiswa untuk melahirkan startup berkelanjutan berbasis potensi daerah.</p>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-sage text-forest font-display font-bold flex items-center justify-center">3</span>
                                <p class="text-[15px] sm:text-base leading-7 text-slateink pt-1">Membangun kemitraan strategis dengan pelaku usaha, pemerintah, dan komunitas wirausaha Nusantara.</p>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-sage text-forest font-display font-bold flex items-center justify-center">4</span>
                                <p class="text-[15px] sm:text-base leading-7 text-slateink pt-1">Menumbuhkan karakter kepemimpinan, etika bisnis, dan literasi digital pada seluruh civitas akademika.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== PROGRAM STUDI ==================== -->
    <section id="program-studi" class="py-14 md:py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-emerald uppercase tracking-wider">Akademik Terapan</p>
                <h2 class="mt-2 font-display text-2xl sm:text-[34px] sm:leading-[1.2] font-bold text-forest">Program Studi Unggulan</h2>
                <p class="mt-3 text-[15px] sm:text-base leading-7 text-slateink">Kurikulum dirancang bersama praktisi industri dan langsung terhubung dengan laboratorium Inkubator Bisnis STBN.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Prodi 1 -->
                <article class="bg-white rounded-xl border border-line p-6 shadow-soft flex flex-col h-full">
                    <div class="flex items-start justify-between gap-3">
                        <span class="inline-flex px-3 py-1 rounded-full bg-mint text-forest text-xs font-semibold border border-sage">Akreditasi Unggul</span>
                        <span class="text-xs font-semibold text-slateink whitespace-nowrap">4 Tahun</span>
                    </div>
                    <div class="mt-5 w-12 h-12 rounded-lg bg-sage text-forest flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-forest">S1 Manajemen Bisnis</h3>
                    <p class="mt-2 text-sm leading-6 text-slateink flex-1">Membekali mahasiswa dengan strategi korporasi, manajemen rantai pasok, serta kepemimpinan proyek startup.</p>
                    <div class="mt-5 pt-4 border-t border-line">
                        <p class="text-xs font-semibold text-emerald uppercase tracking-wide mb-2">Prospek Karier</p>
                        <p class="text-sm text-slateink">Business Analyst, Project Manager, Entrepreneur.</p>
                    </div>
                </article>

                <!-- Prodi 2 -->
                <article class="bg-white rounded-xl border border-line p-6 shadow-soft flex flex-col h-full">
                    <div class="flex items-start justify-between gap-3">
                        <span class="inline-flex px-3 py-1 rounded-full bg-mint text-forest text-xs font-semibold border border-sage">Akreditasi Baik Sekali</span>
                        <span class="text-xs font-semibold text-slateink whitespace-nowrap">4 Tahun</span>
                    </div>
                    <div class="mt-5 w-12 h-12 rounded-lg bg-sage text-forest flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-forest">S1 Akuntansi Terapan</h3>
                    <p class="mt-2 text-sm leading-6 text-slateink flex-1">Fokus pada akuntansi digital, perpajakan UMKM, dan audit keuangan berbasis teknologi.</p>
                    <div class="mt-5 pt-4 border-t border-line">
                        <p class="text-xs font-semibold text-emerald uppercase tracking-wide mb-2">Prospek Karier</p>
                        <p class="text-sm text-slateink">Akuntan Publik, Tax Consultant, Financial Planner.</p>
                    </div>
                </article>

                <!-- Prodi 3 -->
                <article class="bg-white rounded-xl border border-line p-6 shadow-soft flex flex-col h-full">
                    <div class="flex items-start justify-between gap-3">
                        <span class="inline-flex px-3 py-1 rounded-full bg-mint text-forest text-xs font-semibold border border-sage">Akreditasi Baik</span>
                        <span class="text-xs font-semibold text-slateink whitespace-nowrap">3 Tahun</span>
                    </div>
                    <div class="mt-5 w-12 h-12 rounded-lg bg-sage text-forest flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-forest">D3 Bisnis Digital</h3>
                    <p class="mt-2 text-sm leading-6 text-slateink flex-1">Mempelajari e-commerce, pemasaran media sosial, dan pengelolaan produk digital dari hulu ke hilir.</p>
                    <div class="mt-5 pt-4 border-t border-line">
                        <p class="text-xs font-semibold text-emerald uppercase tracking-wide mb-2">Prospek Karier</p>
                        <p class="text-sm text-slateink">Digital Marketer, E-commerce Specialist, Founder.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ==================== INKUBATOR BISNIS (MODUL KHUSUS) ==================== -->
    <section id="inkubator" class="py-14 md:py-20 bg-mint border-y border-line/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header modul -->
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald text-white text-xs font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Modul Unggulan STBN
                    </div>
                    <h2 class="mt-4 font-display text-2xl sm:text-[34px] sm:leading-[1.2] font-bold text-forest">Inkubator Bisnis Mahasiswa &amp; Produk</h2>
                    <p class="mt-3 text-[15px] sm:text-base leading-7 text-slateink">Jelajahi produk dan layanan inovatif karya mahasiswa STBN yang telah melalui pendampingan intensif lintas program studi.</p>
                </div>

                <!-- Pencarian real-time berdasarkan nama startup/produk/tim/kategori -->
                <div class="w-full lg:w-80">
                    <label for="search-startup" class="block text-sm font-semibold text-forest mb-2">Cari startup atau produk</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-emerald pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input id="search-startup" type="search" x-model="search" placeholder="Contoh: SasiranganKu, kopi..."
                            class="w-full min-h-[44px] pl-10 pr-4 rounded-lg border border-line bg-white text-sm text-ink placeholder:text-slateink/60 focus:outline-none focus:ring-2 focus:ring-emerald/40 focus:border-emerald">
                    </div>
                </div>
            </div>

            <!-- Filter kategori + tahap inkubasi -->
            <div class="mt-8 bg-white border border-line rounded-xl p-4 sm:p-5 shadow-soft">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-forest mb-3">Kategori</p>
                        <!-- Filter kategori: tombol pill, bisa digeser horizontal di mobile -->
                        <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1" aria-label="Filter kategori startup">
                            <template x-for="cat in categories" :key="cat">
                                <button type="button"
                                    @click="selectedCategory = cat"
                                    :class="selectedCategory === cat ? 'bg-emerald text-white border-emerald' : 'bg-white text-slateink border-line hover:border-emerald hover:text-emerald'"
                                    class="shrink-0 min-h-[44px] px-4 rounded-full border text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                                    :aria-pressed="(selectedCategory === cat).toString()"
                                    x-text="cat">
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="w-full sm:w-64 lg:w-56 shrink-0">
                        <label for="filter-tahap" class="block text-sm font-semibold text-forest mb-2">Tahap Inkubasi</label>
                        <!-- Filter tahap inkubasi: bekerja bersamaan dengan pencarian & kategori -->
                        <select id="filter-tahap" x-model="selectedStage"
                            class="w-full min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald/40 focus:border-emerald">
                            <option value="Semua">Semua Tahap</option>
                            <option value="Ideasi">Ideasi</option>
                            <option value="Validasi">Validasi</option>
                            <option value="Pendanaan">Pendanaan</option>
                            <option value="Ekspansi">Ekspansi</option>
                        </select>
                    </div>
                </div>

                <!-- Ringkasan hasil filter -->
                <div class="mt-4 pt-4 border-t border-line flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-slateink">
                        Menampilkan <span class="font-semibold text-forest" x-text="filteredStartups.length"></span> dari <span class="font-semibold text-forest" x-text="startups.length"></span> startup.
                    </p>
                    <button type="button" @click="resetFilters()" class="min-h-[44px] px-3 text-sm font-semibold text-emerald hover:text-forest underline underline-offset-4 decoration-sage">
                        Reset filter
                    </button>
                </div>
            </div>

            <!-- Grid kartu startup: 1 kolom mobile, 3 kolom desktop -->
            <div id="startup-grid" class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($startups as $startup)
                    <x-startup-card :startup="$startup" />
                @endforeach
            </div>

            <!-- Empty state: tampil saat hasil pencarian/filter kosong -->
            <div id="startup-empty" x-show="filteredStartups.length === 0" x-cloak class="mt-8 bg-white border border-line rounded-xl p-8 sm:p-10 text-center shadow-soft">
                <div class="w-14 h-14 mx-auto rounded-full bg-mint border border-sage flex items-center justify-center text-emerald mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-display text-xl font-bold text-forest">Belum ada startup yang cocok</h3>
                <p class="mt-2 text-sm sm:text-base text-slateink max-w-md mx-auto">Coba ubah kata kunci pencarian, pilih kategori lain, atau reset filter untuk melihat semua produk inkubasi STBN.</p>
                <button type="button" @click="resetFilters()" class="mt-5 min-h-[44px] px-6 rounded-lg bg-emerald text-white text-sm font-semibold hover:bg-forest transition">
                    Tampilkan Semua Startup
                </button>
            </div>
        </div>
    </section>

    <!-- ==================== FASILITAS KAMPUS ==================== -->
    <section id="fasilitas" class="py-14 md:py-20 bg-white border-b border-line/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-emerald uppercase tracking-wider">Infrastruktur Pembelajaran</p>
                <h2 class="mt-2 font-display text-2xl sm:text-[34px] sm:leading-[1.2] font-bold text-forest">Fasilitas Kampus</h2>
                <p class="mt-3 text-[15px] sm:text-base leading-7 text-slateink">Lingkungan belajar modern untuk mendukung perkuliahan, kolaborasi tim, dan pengembangan produk startup mahasiswa.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <article class="bg-[#F8FAFC] rounded-xl border border-line overflow-hidden shadow-soft flex flex-col h-full">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80" alt="Coworking space inkubator STBN dengan area diskusi" class="w-full h-44 object-cover">
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-display text-lg font-bold text-forest">Coworking Space Inkubator</h3>
                        <p class="mt-2 text-sm leading-6 text-slateink">Ruang kerja kolaboratif dengan area rapat untuk mentoring tim startup dan diskusi bisnis.</p>
                    </div>
                </article>

                <article class="bg-[#F8FAFC] rounded-xl border border-line overflow-hidden shadow-soft flex flex-col h-full">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80" alt="Lab bisnis digital STBN dengan komputer dan layar presentasi" class="w-full h-44 object-cover">
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-display text-lg font-bold text-forest">Lab Bisnis Digital</h3>
                        <p class="mt-2 text-sm leading-6 text-slateink">Laboratorium analitik pemasaran, simulasi ERP, dan studio konten untuk produk digital mahasiswa.</p>
                    </div>
                </article>

                <article class="bg-[#F8FAFC] rounded-xl border border-line overflow-hidden shadow-soft flex flex-col h-full">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=80" alt="Galeri produk mahasiswa STBN untuk pameran karya" class="w-full h-44 object-cover">
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-display text-lg font-bold text-forest">Galeri Produk Mahasiswa</h3>
                        <p class="mt-2 text-sm leading-6 text-slateink">Etalase kampus untuk pameran, uji pasar, dan penjualan karya mahasiswa binaan inkubator.</p>
                    </div>
                </article>

                <article class="bg-[#F8FAFC] rounded-xl border border-line overflow-hidden shadow-soft flex flex-col h-full">
                    <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80" alt="Perpustakaan bisnis STBN dengan koleksi buku dan ruang baca" class="w-full h-44 object-cover">
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-display text-lg font-bold text-forest">Perpustakaan Bisnis</h3>
                        <p class="mt-2 text-sm leading-6 text-slateink">Koleksi literatur manajemen, jurnal ekonomi, dan akses referensi riset untuk pengembangan usaha.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ==================== BERITA & PENGUMUMAN ==================== -->
    <section id="berita" class="py-14 md:py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-emerald uppercase tracking-wider">Kabar Kampus</p>
                <h2 class="mt-2 font-display text-2xl sm:text-[34px] sm:leading-[1.2] font-bold text-forest">Berita &amp; Pengumuman</h2>
                <p class="mt-3 text-[15px] sm:text-base leading-7 text-slateink">Informasi terbaru seputar kegiatan akademik, inkubator bisnis, dan agenda penting STBN.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Daftar berita -->
                <div class="lg:col-span-7 space-y-5">
                    <article class="bg-white rounded-xl border border-line overflow-hidden shadow-soft grid grid-cols-1 sm:grid-cols-12">
                        <div class="sm:col-span-5">
                            <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=900&q=80" alt="Demo Day Inkubator Bisnis STBN 2026" class="w-full h-52 sm:h-full object-cover">
                        </div>
                        <div class="sm:col-span-7 p-5 flex flex-col justify-center">
                            <p class="text-xs font-semibold text-emerald">20 Des 2026 · Inkubator</p>
                            <h3 class="mt-2 font-display text-lg font-bold text-forest leading-snug">Demo Day STBN 2026 Pertemukan 6 Startup Mahasiswa dengan Mitra</h3>
                            <p class="mt-2 text-sm leading-6 text-slateink">Tiga startup binaan berhasil meraih komitmen pendanaan awal untuk memperluas pasar Kalimantan.</p>
                        </div>
                    </article>

                    <article class="bg-white rounded-xl border border-line overflow-hidden shadow-soft grid grid-cols-1 sm:grid-cols-12">
                        <div class="sm:col-span-5">
                            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=900&q=80" alt="Penandatanganan kerja sama STBN dengan pelaku usaha daerah" class="w-full h-52 sm:h-full object-cover">
                        </div>
                        <div class="sm:col-span-7 p-5 flex flex-col justify-center">
                            <p class="text-xs font-semibold text-emerald">12 Des 2026 · Kemitraan</p>
                            <h3 class="mt-2 font-display text-lg font-bold text-forest leading-snug">STBN Jalin Kemitraan Kurikulum Bisnis Digital dengan Asosiasi Pengusaha</h3>
                            <p class="mt-2 text-sm leading-6 text-slateink">Kolaborasi ini membuka jalur magang terstruktur dan pendampingan legalitas usaha bagi mahasiswa.</p>
                        </div>
                    </article>

                    <article class="bg-white rounded-xl border border-line overflow-hidden shadow-soft grid grid-cols-1 sm:grid-cols-12">
                        <div class="sm:col-span-5">
                            <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=900&q=80" alt="Workshop validasi produk mahasiswa STBN" class="w-full h-52 sm:h-full object-cover">
                        </div>
                        <div class="sm:col-span-7 p-5 flex flex-col justify-center">
                            <p class="text-xs font-semibold text-emerald">04 Des 2026 · Akademik</p>
                            <h3 class="mt-2 font-display text-lg font-bold text-forest leading-snug">Bootcamp Validasi Produk: 120 Mahasiswa Uji Prototipe di Pasar Terbuka</h3>
                            <p class="mt-2 text-sm leading-6 text-slateink">Peserta menguji kelayakan harga dan kemasan produk sebelum masuk tahap inkubasi lanjutan.</p>
                        </div>
                    </article>
                </div>

                <!-- Pengumuman -->
                <aside class="lg:col-span-5 bg-white rounded-xl border border-line p-6 shadow-soft">
                    <div class="flex items-center justify-between gap-4 pb-4 border-b border-line">
                        <h3 class="font-display text-xl font-bold text-forest">Pengumuman Kampus</h3>
                        <span class="inline-flex w-10 h-10 rounded-lg bg-mint text-emerald items-center justify-center border border-sage">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        </span>
                    </div>

                    <ul class="divide-y divide-line">
                        <li class="py-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-sage text-forest text-[11px] font-semibold">Inkubator</span>
                                <time class="text-xs text-slateink">28 Des 2026</time>
                            </div>
                            <p class="mt-2 font-semibold text-forest text-sm leading-6">Pendaftaran Batch 7 Inkubator Bisnis Mahasiswa Dibuka</p>
                            <p class="mt-1 text-sm text-slateink leading-6">Batas pengumpulan pitch deck dan prototipe awal hingga 15 Januari 2027.</p>
                        </li>
                        <li class="py-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-mint text-forest text-[11px] font-semibold border border-sage">Akademik</span>
                                <time class="text-xs text-slateink">22 Des 2026</time>
                            </div>
                            <p class="mt-2 font-semibold text-forest text-sm leading-6">Jadwal Pengisian KRS Semester Genap 2026/2027</p>
                            <p class="mt-1 text-sm text-slateink leading-6">Konsultasi dosen wali dilaksanakan secara daring dan luring mulai 5 Januari 2027.</p>
                        </li>
                        <li class="py-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-goldsoft text-[#7A4B00] text-[11px] font-semibold">Beasiswa</span>
                                <time class="text-xs text-slateink">15 Des 2026</time>
                            </div>
                            <p class="mt-2 font-semibold text-forest text-sm leading-6">Pengumuman Penerima Beasiswa Founder Muda Nusantara</p>
                            <p class="mt-1 text-sm text-slateink leading-6">Daftar mahasiswa terpilih dapat dilihat pada papan informasi Bagian Kemahasiswaan.</p>
                        </li>
                        <li class="py-4 pb-0">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-mint text-forest text-[11px] font-semibold border border-sage">Kampus</span>
                                <time class="text-xs text-slateink">10 Des 2026</time>
                            </div>
                            <p class="mt-2 font-semibold text-forest text-sm leading-6">Jam Operasional Coworking Space Selama Libur Akhir Tahun</p>
                            <p class="mt-1 text-sm text-slateink leading-6">Akses kartu mahasiswa tetap aktif pukul 08.00–20.00 WITA bagi tim inkubasi.</p>
                        </li>
                    </ul>
                </aside>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Data startup published dari database (dikirim PortalController) untuk pencarian, filter, dan modal Alpine.js
        window.STBN_STARTUPS = @json($startupsJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    </script>
@endpush

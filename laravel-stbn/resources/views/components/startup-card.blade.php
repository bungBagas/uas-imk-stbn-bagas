@props(['startup'])

@php
    // Warna badge tahap inkubasi: Warm Gold hanya untuk Pendanaan & Ekspansi
    $stageClass = match ($startup->tahap_inkubasi) {
        'Validasi' => 'bg-sagemid text-forest',
        'Pendanaan', 'Ekspansi' => 'bg-gold text-goldink',
        default => 'bg-sage text-forest',
    };
@endphp

<!-- Kartu startup: x-show mengikuti hasil filter Alpine berdasarkan slug -->
<article
    data-slug="{{ $startup->slug }}"
    x-show="visibleSlugs.includes($el.dataset.slug)"
    class="bg-white rounded-xl border border-line overflow-hidden shadow-soft hover:shadow-lift transition-shadow duration-200 flex flex-col h-full"
>
    <!-- Gambar + badge tahap inkubasi sejajar di pojok atas -->
    <div class="relative h-52 bg-sage shrink-0">
        @if (filled($startup->gambar_url))
            <img
                src="{{ $startup->gambar_url }}"
                alt="Foto produk {{ $startup->nama_produk }} dari {{ $startup->nama_startup }}"
                class="w-full h-full object-cover"
                loading="lazy"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
            <!-- Fallback rapi bila URL gambar gagal dimuat -->
            <div class="absolute inset-0 bg-gradient-to-br from-mint via-sage to-sagemid flex-col items-center justify-center text-forest px-6 text-center" style="display: none;">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 text-emerald" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="mt-2 text-xs font-semibold uppercase tracking-wide text-forest/70">{{ $startup->kategori }}</span>
            </div>
        @else
            <!-- Fallback rapi bila admin mengosongkan URL gambar -->
            <div class="absolute inset-0 bg-gradient-to-br from-mint via-sage to-sagemid flex flex-col items-center justify-center text-forest px-6 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 text-emerald" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="mt-2 text-xs font-semibold uppercase tracking-wide text-forest/70">{{ $startup->kategori }}</span>
            </div>
        @endif

        <span class="absolute top-3 right-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-sm {{ $stageClass }}">
            {{ $startup->tahap_inkubasi }}
        </span>
    </div>

    <!-- Konten kartu -->
    <div class="p-5 flex flex-col flex-1">
        <div class="flex items-start justify-between gap-3">
            <span class="inline-flex px-2.5 py-1 rounded-full bg-mint text-forest text-[11px] font-semibold border border-sage">
                {{ $startup->kategori }}
            </span>
            <span class="text-xs font-semibold text-emerald text-right">
                {{ $startup->nama_startup }}
            </span>
        </div>

        <h3 class="mt-3 font-display text-xl font-bold text-forest leading-snug">
            {{ $startup->nama_produk }}
        </h3>
        <p class="mt-2 text-sm text-slateink leading-6 line-clamp-2">
            Pendiri: {{ $startup->tim_pendiri }}
        </p>
        <p class="mt-1 text-xs text-slateink/80">
            {{ $startup->prodi }}
        </p>

        <!-- Tombol detail rata di bagian bawah kartu -->
        <div class="mt-auto pt-5">
            <div class="pt-4 border-t border-line">
                <button
                    type="button"
                    data-slug="{{ $startup->slug }}"
                    @click="openModal($el.dataset.slug)"
                    class="w-full min-h-[44px] px-4 rounded-lg bg-emerald text-white text-sm font-semibold inline-flex items-center justify-center gap-2 hover:bg-forest transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                >
                    Lihat Detail
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</article>

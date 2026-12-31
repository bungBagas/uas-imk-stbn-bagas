@extends('layouts.admin')

@section('title', 'Kelola Startup')

@section('content')
<div x-data="{ deleteOpen: false, deleteUrl: '', deleteName: '' }" x-on:keydown.escape.window="deleteOpen = false">

    {{-- Judul halaman & tombol tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs sm:text-sm font-semibold text-emerald uppercase tracking-wider">Modul Inkubator</p>
            <h1 class="mt-1 font-display text-2xl sm:text-[32px] leading-tight font-bold text-forest">Kelola Startup</h1>
            <p class="mt-2 text-sm sm:text-[15px] text-slateink leading-6 max-w-2xl">
                Tambah, ubah, atur status tayang (draft/published), dan hapus data startup Inkubator Bisnis Mahasiswa.
            </p>
        </div>
        <a href="{{ route('admin.startups.create') }}"
            class="shrink-0 min-h-[44px] px-5 rounded-lg bg-emerald text-white text-sm font-semibold inline-flex items-center justify-center gap-2 hover:bg-forest transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Startup
        </a>
    </div>

    {{-- Ringkasan jumlah startup berdasarkan status --}}
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-line rounded-xl p-5 shadow-soft flex items-center gap-4">
            <span class="w-11 h-11 rounded-lg bg-mint border border-sage text-emerald flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slateink">Total Startup</p>
                <p class="font-display text-2xl font-bold text-forest">{{ $total }}</p>
            </div>
        </div>
        <div class="bg-white border border-line rounded-xl p-5 shadow-soft flex items-center gap-4">
            <span class="w-11 h-11 rounded-lg bg-sage text-forest flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slateink">Published</p>
                <p class="font-display text-2xl font-bold text-forest">{{ $published }}</p>
            </div>
        </div>
        <div class="bg-white border border-line rounded-xl p-5 shadow-soft flex items-center gap-4">
            <span class="w-11 h-11 rounded-lg bg-goldsoft text-[#7A4B00] flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slateink">Draft</p>
                <p class="font-display text-2xl font-bold text-forest">{{ $draft }}</p>
            </div>
        </div>
    </div>

    {{-- Kartu daftar startup --}}
    <section class="mt-6 bg-white border border-line rounded-xl shadow-soft overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-line flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-display font-bold text-lg text-forest">Daftar Startup</h2>

            {{-- Pencarian singkat (GET) --}}
            <form method="GET" action="{{ route('admin.startups.index') }}" class="flex flex-col sm:flex-row gap-2 sm:items-center w-full sm:w-auto">
                <label for="search-startup-admin" class="sr-only">Cari startup</label>
                <div class="relative flex-1 sm:w-64">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-emerald pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input id="search-startup-admin" type="search" name="search" value="{{ $keyword }}"
                        placeholder="Cari nama, produk, tim..."
                        class="w-full min-h-[44px] pl-10 pr-3 rounded-lg border border-line bg-white text-sm text-ink placeholder:text-slateink/60 focus:outline-none focus:ring-2 focus:ring-emerald/40 focus:border-emerald">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="min-h-[44px] px-4 rounded-lg bg-forest text-white text-sm font-semibold hover:bg-emerald transition">
                        Cari
                    </button>
                    @if ($keyword !== '')
                        <a href="{{ route('admin.startups.index') }}"
                            class="min-h-[44px] px-4 rounded-lg border border-line text-slateink text-sm font-semibold inline-flex items-center justify-center hover:bg-mint hover:text-forest transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($startups->isEmpty())
            {{-- Empty state daftar admin --}}
            <div class="p-8 sm:p-10 text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-mint border border-sage flex items-center justify-center text-emerald mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="font-display text-lg font-bold text-forest">
                    {{ $keyword !== '' ? 'Tidak ada startup yang cocok' : 'Belum ada data startup' }}
                </h3>
                <p class="mt-2 text-sm text-slateink max-w-md mx-auto">
                    @if ($keyword !== '')
                        Coba gunakan kata kunci lain atau reset pencarian untuk melihat seluruh startup.
                    @else
                        Mulai dengan menambahkan data startup pertama melalui tombol Tambah Startup.
                    @endif
                </p>
                @if ($keyword !== '')
                    <a href="{{ route('admin.startups.index') }}"
                        class="mt-5 min-h-[44px] px-5 rounded-lg border border-line bg-white text-forest text-sm font-semibold inline-flex items-center justify-center hover:bg-mint transition">
                        Reset Pencarian
                    </a>
                @else
                    <a href="{{ route('admin.startups.create') }}"
                        class="mt-5 min-h-[44px] px-5 rounded-lg bg-emerald text-white text-sm font-semibold inline-flex items-center justify-center hover:bg-forest transition">
                        Tambah Startup
                    </a>
                @endif
            </div>
        @else
            {{-- Tabel dibungkus overflow-x-auto agar tetap rapi di layar 360 px --}}
            <div class="overflow-x-auto">
                <table id="startup-table" class="min-w-[900px] w-full text-left text-sm">
                    <thead class="bg-mint text-forest">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Startup</th>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Produk</th>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Kategori</th>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Tahap</th>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Angkatan</th>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Status</th>
                            <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($startups as $startup)
                            @php
                                // Warna badge tahap & status publikasi
                                $stageClass = match ($startup->tahap_inkubasi) {
                                    'Validasi' => 'bg-sagemid text-forest',
                                    'Pendanaan', 'Ekspansi' => 'bg-gold text-goldink',
                                    default => 'bg-sage text-forest',
                                };
                                $isPublished = $startup->status_publikasi === 'published';
                                $statusClass = $isPublished
                                    ? 'bg-mint text-forest border-sage'
                                    : 'bg-goldsoft text-[#7A4B00] border-gold/50';
                            @endphp
                            <tr class="hover:bg-mint/40 transition align-middle">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if (filled($startup->gambar_url))
                                            <img src="{{ $startup->gambar_url }}" alt="Gambar {{ $startup->nama_startup }}"
                                                class="w-12 h-12 rounded-lg object-cover border border-line bg-sage shrink-0" loading="lazy">
                                        @else
                                            <span class="w-12 h-12 rounded-lg bg-mint border border-sage text-emerald flex items-center justify-center shrink-0" aria-hidden="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-forest whitespace-nowrap">{{ $startup->nama_startup }}</p>
                                            <p class="text-xs text-slateink/80 whitespace-nowrap">/{{ $startup->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-ink max-w-[240px]">{{ $startup->nama_produk }}</p>
                                    <p class="mt-0.5 text-xs text-slateink line-clamp-1 max-w-[240px]">{{ $startup->tim_pendiri }}</p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-mint text-forest text-[11px] font-semibold border border-sage">
                                        {{ $startup->kategori }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold {{ $stageClass }}">
                                        {{ $startup->tahap_inkubasi }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-slateink">{{ $startup->tahun_angkatan }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $statusClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $isPublished ? 'bg-emerald-bright' : 'bg-gold' }}"></span>
                                        {{ $isPublished ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.startups.edit', $startup) }}"
                                            class="min-h-[44px] px-3 rounded-lg bg-emerald text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5 hover:bg-forest transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                                            aria-label="Edit {{ $startup->nama_startup }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <button type="button"
                                            data-url="{{ route('admin.startups.destroy', $startup) }}"
                                            data-name="{{ $startup->nama_startup }}"
                                            @click="deleteUrl = $el.dataset.url; deleteName = $el.dataset.name; deleteOpen = true"
                                            class="min-h-[44px] px-3 rounded-lg border border-line bg-white text-rose-700 text-xs font-semibold inline-flex items-center justify-center gap-1.5 hover:bg-rose-50 hover:border-rose-200 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300"
                                            aria-label="Hapus {{ $startup->nama_startup }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination (muncul bila data lebih dari 10) --}}
            @if ($startups->hasPages())
                <div class="p-4 sm:px-5 border-t border-line">
                    {{ $startups->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- Dialog konfirmasi hapus (Alpine.js) --}}
    <div id="delete-modal" x-show="deleteOpen" x-cloak class="fixed inset-0 z-50" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="absolute inset-0 bg-forest/60 backdrop-blur-[2px]" @click="deleteOpen = false"></div>
        <div class="relative min-h-full flex items-center justify-center p-4 sm:p-6">
            <div class="w-full max-w-md bg-white rounded-xl border border-line shadow-2xl p-6" @click.outside="deleteOpen = false">
                <div class="w-12 h-12 rounded-lg bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h2 id="delete-modal-title" class="mt-4 font-display text-xl font-bold text-forest">Hapus Startup?</h2>
                <p class="mt-2 text-sm leading-6 text-slateink">
                    Data startup <span class="font-semibold text-forest" x-text="deleteName"></span> akan dihapus permanen dari database. Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                    <button type="button" @click="deleteOpen = false"
                        class="min-h-[44px] px-5 rounded-lg border border-line bg-white text-forest text-sm font-semibold hover:bg-mint transition">
                        Batal
                    </button>
                    <form method="POST" x-bind:action="deleteUrl">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full sm:w-auto min-h-[44px] px-5 rounded-lg bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition inline-flex items-center justify-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Ya, Hapus Startup
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

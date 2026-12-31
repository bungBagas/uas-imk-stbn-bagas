@extends('layouts.admin')

@section('title', 'Edit Startup')

@section('content')
    <div class="max-w-4xl">
        <a href="{{ route('admin.startups.index') }}"
            class="inline-flex items-center min-h-[44px] text-sm font-semibold text-emerald hover:text-forest transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke daftar startup
        </a>

        <div class="mt-2">
            <p class="text-xs sm:text-sm font-semibold text-emerald uppercase tracking-wider">Ubah Data</p>
            <h1 class="mt-1 font-display text-2xl sm:text-[32px] leading-tight font-bold text-forest">Edit Data Startup</h1>
            <p class="mt-2 text-sm sm:text-[15px] text-slateink leading-6">
                Perbarui informasi <span class="font-semibold text-forest">{{ $startup->nama_startup }}</span>, termasuk status tayang di portal publik.
            </p>
        </div>

        <div class="mt-6 bg-white border border-line rounded-xl shadow-soft p-5 sm:p-6">
            @include('admin.startups.form', [
                'startup' => $startup,
                'categories' => $categories,
                'stages' => $stages,
                'statuses' => $statuses,
                'prodiOptions' => $prodiOptions,
                'action' => route('admin.startups.update', $startup),
                'method' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </div>
@endsection

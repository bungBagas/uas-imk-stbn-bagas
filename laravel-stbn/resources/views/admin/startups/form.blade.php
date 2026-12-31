@php
    // Kelas dasar input form + penanda border merah saat field memiliki error validasi
    $baseInput = 'w-full min-h-[44px] rounded-lg border bg-white text-sm text-ink placeholder:text-slateink/50 focus:outline-none focus:ring-2 focus:ring-emerald/40 focus:border-emerald';
    $fieldClass = fn (string $field, string $extra = 'px-4'): string => $baseInput.' '.$extra.' '.($errors->has($field) ? 'border-rose-400' : 'border-line');
@endphp

{{-- Ringkasan error validasi (pesan dari controller berbahasa Indonesia) --}}
@if ($errors->any())
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
        <p class="font-semibold">Periksa kembali data yang Anda isi:</p>
        <ul class="mt-1.5 list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" class="space-y-6" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <section>
        <h2 class="font-display text-lg font-bold text-forest">Informasi Startup</h2>
        <p class="mt-1 text-sm text-slateink">Data utama yang tampil pada kartu dan modal katalog publik.</p>

        @if ($startup->exists)
            <div class="mt-4 rounded-xl bg-mint border border-sage px-4 py-3 text-sm text-forest">
                <span class="font-semibold">Slug saat ini:</span>
                <code class="font-mono text-xs bg-white px-2 py-0.5 rounded border border-line">{{ $startup->slug }}</code>
                <span class="block sm:inline text-slateink sm:ml-1">— slug dipertahankan saat nama startup diedit agar tautan tetap stabil.</span>
            </div>
        @endif

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Nama startup --}}
            <div>
                <label for="nama_startup" class="block text-sm font-semibold text-forest mb-2">
                    Nama Startup <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <input id="nama_startup" name="nama_startup" type="text"
                    value="{{ old('nama_startup', $startup->nama_startup) }}"
                    required maxlength="120" placeholder="Contoh: KopiLahan"
                    class="{{ $fieldClass('nama_startup') }}">
                @error('nama_startup')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama produk --}}
            <div>
                <label for="nama_produk" class="block text-sm font-semibold text-forest mb-2">
                    Nama Produk <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <input id="nama_produk" name="nama_produk" type="text"
                    value="{{ old('nama_produk', $startup->nama_produk) }}"
                    required maxlength="150" placeholder="Contoh: Kopi Arabika Lahan Tinggi"
                    class="{{ $fieldClass('nama_produk') }}">
                @error('nama_produk')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tim pendiri --}}
            <div>
                <label for="tim_pendiri" class="block text-sm font-semibold text-forest mb-2">
                    Tim Pendiri <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <input id="tim_pendiri" name="tim_pendiri" type="text"
                    value="{{ old('tim_pendiri', $startup->tim_pendiri) }}"
                    required maxlength="255" placeholder="Contoh: Nadia Aulia & Reza Fahlevi"
                    class="{{ $fieldClass('tim_pendiri') }}">
                @error('tim_pendiri')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Program studi (datalist agar bebas memilih/mengetik prodi) --}}
            <div>
                <label for="prodi" class="block text-sm font-semibold text-forest mb-2">
                    Program Studi <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <input id="prodi" name="prodi" type="text" list="prodi-options"
                    value="{{ old('prodi', $startup->prodi) }}"
                    required maxlength="100" placeholder="Contoh: S1 Manajemen Bisnis"
                    class="{{ $fieldClass('prodi') }}">
                <datalist id="prodi-options">
                    @foreach ($prodiOptions as $prodi)
                        <option value="{{ $prodi }}"></option>
                    @endforeach
                </datalist>
                @error('prodi')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label for="kategori" class="block text-sm font-semibold text-forest mb-2">
                    Kategori <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <select id="kategori" name="kategori" required class="{{ $fieldClass('kategori', 'px-3') }}">
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('kategori', $startup->kategori) === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tahap inkubasi --}}
            <div>
                <label for="tahap_inkubasi" class="block text-sm font-semibold text-forest mb-2">
                    Tahap Inkubasi <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <select id="tahap_inkubasi" name="tahap_inkubasi" required class="{{ $fieldClass('tahap_inkubasi', 'px-3') }}">
                    @foreach ($stages as $stage)
                        <option value="{{ $stage }}" @selected(old('tahap_inkubasi', $startup->tahap_inkubasi) === $stage)>
                            {{ $stage }}
                        </option>
                    @endforeach
                </select>
                @error('tahap_inkubasi')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tahun angkatan --}}
            <div>
                <label for="tahun_angkatan" class="block text-sm font-semibold text-forest mb-2">
                    Tahun Angkatan <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <input id="tahun_angkatan" name="tahun_angkatan" type="number" inputmode="numeric"
                    value="{{ old('tahun_angkatan', $startup->tahun_angkatan) }}"
                    required min="2000" max="2100" step="1" placeholder="Contoh: 2026"
                    class="{{ $fieldClass('tahun_angkatan') }}">
                @error('tahun_angkatan')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status publikasi --}}
            <div>
                <label for="status_publikasi" class="block text-sm font-semibold text-forest mb-2">
                    Status Publikasi <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <select id="status_publikasi" name="status_publikasi" required class="{{ $fieldClass('status_publikasi', 'px-3') }}">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status_publikasi', $startup->status_publikasi ?? 'published') === $status)>
                            {{ $status === 'published' ? 'Published — tampil di portal publik' : 'Draft — disembunyikan dari portal publik' }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-slateink">Hanya startup berstatus <span class="font-semibold">Published</span> yang tampil di katalog publik.</p>
                @error('status_publikasi')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-semibold text-forest mb-2">
                    Deskripsi Produk <span class="text-rose-600" aria-hidden="true">*</span>
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required maxlength="5000"
                    placeholder="Jelaskan masalah, solusi, dan nilai jual produk startup..."
                    class="{{ $fieldClass('deskripsi', 'px-4 py-3 leading-6') }}">{{ old('deskripsi', $startup->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- URL gambar --}}
            <div class="md:col-span-2">
                <label for="gambar_url" class="block text-sm font-semibold text-forest mb-2">URL Gambar Produk</label>
                <input id="gambar_url" name="gambar_url" type="url" inputmode="url"
                    value="{{ old('gambar_url', $startup->gambar_url) }}"
                    maxlength="255" placeholder="https://contoh.com/gambar-produk.jpg"
                    class="{{ $fieldClass('gambar_url') }}">
                <p class="mt-1.5 text-xs text-slateink">
                    Opsional. Tempel tautan gambar yang dapat diakses publik (diawali <span class="font-semibold">https://</span>).
                    Jika dikosongkan, kartu dan modal publik akan memakai gambar fallback yang rapi.
                </p>
                @error('gambar_url')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tautan demo --}}
            <div class="md:col-span-2">
                <label for="tautan_demo" class="block text-sm font-semibold text-forest mb-2">Tautan Demo / Katalog</label>
                <input id="tautan_demo" name="tautan_demo" type="url" inputmode="url"
                    value="{{ old('tautan_demo', $startup->tautan_demo) }}"
                    maxlength="255" placeholder="https://instagram.com/nama-startup"
                    class="{{ $fieldClass('tautan_demo') }}">
                <p class="mt-1.5 text-xs text-slateink">
                    Opsional. Tautan demo, Instagram, atau katalog eksternal (diawali <span class="font-semibold">https://</span>).
                    Tombol demo pada modal publik hanya tampil jika tautan ini diisi.
                </p>
                @error('tautan_demo')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <!-- Tombol aksi -->
    <div class="pt-4 border-t border-line flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
        <a href="{{ route('admin.startups.index') }}"
            class="min-h-[44px] px-5 rounded-lg border border-line bg-white text-forest text-sm font-semibold inline-flex items-center justify-center hover:bg-mint transition">
            Batal
        </a>
        <button type="submit"
            class="min-h-[44px] px-6 rounded-lg bg-emerald text-white text-sm font-semibold inline-flex items-center justify-center gap-2 hover:bg-forest transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ $submitLabel }}
        </button>
    </div>
</form>

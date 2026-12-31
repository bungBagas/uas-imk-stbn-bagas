<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Startup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StartupController extends Controller
{
    /**
     * READ — Menampilkan daftar semua startup (published & draft).
     *
     * Dilengkapi pencarian singkat berdasarkan nama, slug, produk, tim,
     * atau kategori, serta ringkasan jumlah status publikasi.
     */
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('search', ''));

        $startups = Startup::query()
            ->search($keyword)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan status untuk kartu statistik di bagian atas halaman
        $total = Startup::count();
        $published = Startup::where('status_publikasi', 'published')->count();
        $draft = Startup::where('status_publikasi', 'draft')->count();

        return view('admin.startups.index', [
            'startups' => $startups,
            'keyword' => $keyword,
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
        ]);
    }

    /**
     * CREATE — Menampilkan form tambah startup.
     */
    public function create(): View
    {
        // Nilai awal form agar dropdown/input punya default yang masuk akal
        $startup = new Startup([
            'kategori' => Startup::KATEGORI[0],
            'tahap_inkubasi' => Startup::TAHAP_INKUBASI[0],
            'tahun_angkatan' => (int) now()->year,
            'status_publikasi' => 'published',
        ]);

        return view('admin.startups.create', $this->formData($startup));
    }

    /**
     * STORE — Menyimpan startup baru setelah validasi server-side.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        // Slug dibuat otomatis dari nama startup dan dipastikan unik
        $data['slug'] = $this->generateUniqueSlug($data['nama_startup']);

        $startup = Startup::create($data);

        return redirect()
            ->route('admin.startups.index')
            ->with('success', "Startup \"{$startup->nama_startup}\" berhasil ditambahkan.");
    }

    /**
     * EDIT — Menampilkan form ubah data startup.
     */
    public function edit(Startup $startup): View
    {
        return view('admin.startups.edit', $this->formData($startup));
    }

    /**
     * UPDATE — Menyimpan perubahan data startup, termasuk status publikasi.
     */
    public function update(Request $request, Startup $startup): RedirectResponse
    {
        $data = $this->validatedData($request);

        // Slug lama dipertahankan agar identitas/tautan startup tetap stabil
        $startup->update($data);

        return redirect()
            ->route('admin.startups.index')
            ->with('success', "Data startup \"{$startup->nama_startup}\" berhasil diperbarui.");
    }

    /**
     * DESTROY — Menghapus data startup dari database.
     */
    public function destroy(Startup $startup): RedirectResponse
    {
        $namaStartup = $startup->nama_startup;
        $startup->delete();

        return redirect()
            ->route('admin.startups.index')
            ->with('success', "Startup \"{$namaStartup}\" berhasil dihapus.");
    }

    /**
     * Validasi server-side untuk create & update, lengkap dengan pesan
     * error berbahasa Indonesia.
     *
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_startup' => ['required', 'string', 'max:120'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'tim_pendiri' => ['required', 'string', 'max:255'],
            'prodi' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', Rule::in(Startup::KATEGORI)],
            'tahap_inkubasi' => ['required', 'string', Rule::in(Startup::TAHAP_INKUBASI)],
            'tahun_angkatan' => ['required', 'integer', 'between:2000,2100'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'gambar_url' => ['nullable', 'url:http,https', 'max:255'],
            'tautan_demo' => ['nullable', 'url:http,https', 'max:255'],
            'status_publikasi' => ['required', 'string', Rule::in(Startup::STATUS_PUBLIKASI)],
        ], [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max' => ':Attribute maksimal :max karakter.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'between' => ':Attribute harus berada di antara :min dan :max.',
            'url' => ':Attribute harus berupa URL yang valid (diawali http:// atau https://).',
            'in' => ':Attribute yang dipilih tidak valid.',
        ], [
            'nama_startup' => 'nama startup',
            'nama_produk' => 'nama produk',
            'tim_pendiri' => 'tim pendiri',
            'prodi' => 'program studi',
            'kategori' => 'kategori',
            'tahap_inkubasi' => 'tahap inkubasi',
            'tahun_angkatan' => 'tahun angkatan',
            'deskripsi' => 'deskripsi',
            'gambar_url' => 'URL gambar',
            'tautan_demo' => 'tautan demo',
            'status_publikasi' => 'status publikasi',
        ]);
    }

    /**
     * Membuat slug unik dari nama startup.
     *
     * Contoh: "KopiLahan" -> "kopilahan"; jika sudah dipakai menjadi
     * "kopilahan-2", "kopilahan-3", dan seterusnya.
     */
    private function generateUniqueSlug(string $namaStartup): string
    {
        $base = Str::limit(Str::slug($namaStartup), 125, '');

        if ($base === '') {
            $base = 'startup';
        }

        $slug = $base;
        $counter = 1;

        while (Startup::where('slug', $slug)->exists()) {
            $counter++;
            $slug = $base.'-'.$counter;
        }

        return $slug;
    }

    /**
     * Data pendukung form create/edit (opsi dropdown & daftar prodi).
     *
     * @return array<string, mixed>
     */
    private function formData(Startup $startup): array
    {
        return [
            'startup' => $startup,
            'categories' => Startup::KATEGORI,
            'stages' => Startup::TAHAP_INKUBASI,
            'statuses' => Startup::STATUS_PUBLIKASI,
            'prodiOptions' => ['S1 Manajemen Bisnis', 'S1 Akuntansi Terapan', 'D3 Bisnis Digital'],
        ];
    }
}

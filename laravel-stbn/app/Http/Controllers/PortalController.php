<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Menampilkan halaman publik Portal STBN.
     *
     * Data startup diambil langsung dari database (hanya yang berstatus
     * `published`). Data yang sama dikirim ke Alpine.js melalui `startupsJson`
     * untuk kebutuhan pencarian, filter, dan modal detail.
     */
    public function index(): View
    {
        $startups = Startup::query()
            ->published()
            ->orderBy('id')
            ->get();

        // Hanya kirim field yang dibutuhkan katalog publik ke JavaScript
        $startupsJson = $startups->map(fn (Startup $startup): array => [
            'slug' => $startup->slug,
            'nama_startup' => $startup->nama_startup,
            'nama_produk' => $startup->nama_produk,
            'tim_pendiri' => $startup->tim_pendiri,
            'prodi' => $startup->prodi,
            'kategori' => $startup->kategori,
            'tahap_inkubasi' => $startup->tahap_inkubasi,
            'tahun_angkatan' => $startup->tahun_angkatan,
            'deskripsi' => $startup->deskripsi,
            'gambar_url' => $startup->gambar_url,
            'tautan_demo' => $startup->tautan_demo,
        ])->values();

        return view('home', [
            'startups' => $startups,
            'startupsJson' => $startupsJson,
        ]);
    }
}

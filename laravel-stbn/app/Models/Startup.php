<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Startup extends Model
{
    /**
     * Daftar kategori startup sesuai docs/PRD.md.
     *
     * @var array<int, string>
     */
    public const KATEGORI = ['Kuliner', 'Fesyen & Kriya', 'Teknologi', 'Agri-Bisnis', 'Jasa'];

    /**
     * Daftar tahap inkubasi startup sesuai docs/PRD.md.
     *
     * @var array<int, string>
     */
    public const TAHAP_INKUBASI = ['Ideasi', 'Validasi', 'Pendanaan', 'Ekspansi'];

    /**
     * Status publikasi yang valid untuk katalog publik.
     *
     * @var array<int, string>
     */
    public const STATUS_PUBLIKASI = ['draft', 'published'];

    /**
     * Kolom yang boleh diisi secara massal (mass assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_startup',
        'slug',
        'nama_produk',
        'tim_pendiri',
        'prodi',
        'kategori',
        'tahap_inkubasi',
        'tahun_angkatan',
        'deskripsi',
        'gambar_url',
        'tautan_demo',
        'status_publikasi',
    ];

    /**
     * Konversi tipe atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun_angkatan' => 'integer',
        ];
    }

    /**
     * Scope hanya startup yang sudah dipublikasikan (tampil di portal publik).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status_publikasi', 'published');
    }

    /**
     * Scope pencarian singkat untuk halaman admin.
     *
     * Memakai whereLike (bukan LIKE mentah) agar tetap case-insensitive
     * di MySQL maupun PostgreSQL tanpa raw SQL spesifik engine.
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $pattern = '%'.$keyword.'%';

        return $query->where(function ($subQuery) use ($pattern) {
            $subQuery->whereLike('nama_startup', $pattern)
                ->orWhereLike('slug', $pattern)
                ->orWhereLike('nama_produk', $pattern)
                ->orWhereLike('tim_pendiri', $pattern)
                ->orWhereLike('kategori', $pattern);
        });
    }
}

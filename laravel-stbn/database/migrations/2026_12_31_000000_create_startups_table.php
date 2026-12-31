<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel `startups` sesuai skema di docs/PRD.md.
     *
     * Seluruh definisi memakai Schema Builder agar kompatibel dengan
     * MySQL (lokal) maupun PostgreSQL (Supabase/Vercel) tanpa raw SQL.
     */
    public function up(): void
    {
        Schema::create('startups', function (Blueprint $table) {
            $table->id();
            $table->string('nama_startup', 120);
            $table->string('slug', 140)->unique();
            $table->string('nama_produk', 150);
            $table->string('tim_pendiri', 255);
            $table->string('prodi', 100);
            $table->string('kategori', 60);
            $table->string('tahap_inkubasi', 40);
            $table->smallInteger('tahun_angkatan');
            $table->text('deskripsi');
            $table->string('gambar_url', 255)->nullable();
            $table->string('tautan_demo', 255)->nullable();
            $table->string('status_publikasi', 20)->default('published');
            $table->timestamps();

            // Indeks pendukung untuk filter katalog publik dan daftar admin
            $table->index('status_publikasi');
            $table->index('kategori');
            $table->index('tahap_inkubasi');
        });
    }

    /**
     * Menghapus tabel `startups` saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('startups');
    }
};

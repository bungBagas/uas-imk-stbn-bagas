<?php

namespace Database\Seeders;

use App\Models\Startup;
use Illuminate\Database\Seeder;

class StartupSeeder extends Seeder
{
    /**
     * Mengisi 6 data dummy startup binaan Inkubator Bisnis Mahasiswa STBN.
     *
     * Memakai updateOrCreate berdasarkan slug agar seeder aman dijalankan
     * berulang kali (idempotent) dan tidak membuat data ganda.
     */
    public function run(): void
    {
        $startups = [
            [
                'nama_startup' => 'SasiranganKu',
                'slug' => 'sasiranganku',
                'nama_produk' => 'Tas & Aksesori Sasirangan Modern',
                'tim_pendiri' => 'Nadia Aulia & Reza Fahlevi',
                'prodi' => 'S1 Manajemen Bisnis',
                'kategori' => 'Fesyen & Kriya',
                'tahap_inkubasi' => 'Validasi',
                'tahun_angkatan' => 2025,
                'deskripsi' => 'SasiranganKu mengangkat motif khas Kalimantan Selatan menjadi tas, dompet, dan aksesori fungsional untuk generasi muda. Produk dibuat bersama perajin lokal dengan kontrol kualitas kampus, sehingga menjaga nilai budaya sekaligus membuka pasar daring yang lebih luas.',
                'gambar_url' => 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&w=1200&q=80',
                'tautan_demo' => 'https://instagram.com/sasiranganku.stbn',
                'status_publikasi' => 'published',
            ],
            [
                'nama_startup' => 'KopiLahan',
                'slug' => 'kopilahan',
                'nama_produk' => 'Kopi Arabika Lahan Tinggi Kalimantan',
                'tim_pendiri' => 'Dimas Pratama & Siti Rahmah',
                'prodi' => 'D3 Bisnis Digital',
                'kategori' => 'Kuliner',
                'tahap_inkubasi' => 'Ekspansi',
                'tahun_angkatan' => 2024,
                'deskripsi' => 'KopiLahan mengkurasi biji kopi petani dataran tinggi Kalimantan dengan konsep traceability. Setiap kemasan menyertakan cerita petani, profil rasa, dan panduan seduh, serta dipasarkan melalui marketplace dan langganan kopi bulanan.',
                'gambar_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
                'tautan_demo' => 'https://instagram.com/kopilahan.stbn',
                'status_publikasi' => 'published',
            ],
            [
                'nama_startup' => 'KasirUMKM',
                'slug' => 'kasirumkm',
                'nama_produk' => 'Aplikasi Kasir Digital UMKM',
                'tim_pendiri' => 'Arif Maulana & Tim Dev STBN',
                'prodi' => 'D3 Bisnis Digital',
                'kategori' => 'Teknologi',
                'tahap_inkubasi' => 'Pendanaan',
                'tahun_angkatan' => 2025,
                'deskripsi' => 'KasirUMKM adalah aplikasi point-of-sale sederhana untuk warung dan toko kecil. Fitur utamanya mencakup pencatatan transaksi, stok barang, laporan harian, dan struk digital agar pemilik UMKM dapat mengambil keputusan bisnis berbasis data.',
                'gambar_url' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80',
                'tautan_demo' => 'https://demo.kasirumkm.id',
                'status_publikasi' => 'published',
            ],
            [
                'nama_startup' => 'BenihKaltim',
                'slug' => 'benihkaltim',
                'nama_produk' => 'Paket Bibit Hidroponik & Nutrisi Organik',
                'tim_pendiri' => 'Bagus Santoso & Maya Lestari',
                'prodi' => 'S1 Manajemen Bisnis',
                'kategori' => 'Agri-Bisnis',
                'tahap_inkubasi' => 'Ideasi',
                'tahun_angkatan' => 2026,
                'deskripsi' => 'BenihKaltim menyediakan paket bibit sayur hidroponik, nutrisi organik, dan panduan perawatan untuk pemula. Target pasarnya adalah rumah tangga urban dan sekolah yang ingin memulai kebun kecil dengan biaya terjangkau dan praktik ramah lingkungan.',
                'gambar_url' => 'https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?auto=format&fit=crop&w=1200&q=80',
                'tautan_demo' => 'https://instagram.com/benihkaltim.stbn',
                'status_publikasi' => 'published',
            ],
            [
                'nama_startup' => 'PanganLokal',
                'slug' => 'panganlokal',
                'nama_produk' => 'Camilan Sehat Ikan Haruan & Kelakai',
                'tim_pendiri' => 'Rina Marlina & Hendri Kurniawan',
                'prodi' => 'S1 Akuntansi Terapan',
                'kategori' => 'Kuliner',
                'tahap_inkubasi' => 'Validasi',
                'tahun_angkatan' => 2025,
                'deskripsi' => 'PanganLokal mengolah bahan pangan khas Kalimantan seperti ikan haruan dan kelakai menjadi camilan sehat siap konsumsi. Produk dikemas higienis dengan label gizi jelas, menyasar pasar oleh-oleh dan konsumen muda yang peduli nutrisi lokal.',
                'gambar_url' => 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=1200&q=80',
                'tautan_demo' => 'https://instagram.com/panganlokal.stbn',
                'status_publikasi' => 'published',
            ],
            [
                'nama_startup' => 'EcoPack Banjar',
                'slug' => 'ecopack-banjar',
                'nama_produk' => 'Kemasan Makanan Serat Purun Biodegradable',
                'tim_pendiri' => 'Ilham Akbar & Dewi Sartika',
                'prodi' => 'S1 Manajemen Bisnis',
                'kategori' => 'Jasa',
                'tahap_inkubasi' => 'Pendanaan',
                'tahun_angkatan' => 2024,
                'deskripsi' => 'EcoPack Banjar memproduksi kemasan makanan ramah lingkungan dari serat purun yang mudah terurai. Solusi ini membantu UMKM kuliner mengurangi sampah plastik sekaligus mengangkat material lokal Banjar sebagai produk bernilai tambah.',
                'gambar_url' => 'https://images.unsplash.com/photo-1605000797499-95a51c5269ae?auto=format&fit=crop&w=1200&q=80',
                'tautan_demo' => 'https://instagram.com/ecopackbanjar.stbn',
                'status_publikasi' => 'published',
            ],
        ];

        foreach ($startups as $startup) {
            Startup::updateOrCreate(
                ['slug' => $startup['slug']],
                $startup
            );
        }
    }
}

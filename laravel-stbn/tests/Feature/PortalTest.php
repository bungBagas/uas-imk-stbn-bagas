<?php

namespace Tests\Feature;

use App\Models\Startup;
use Database\Seeders\StartupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_publik_menampilkan_startup_published_dari_database(): void
    {
        $this->seed(StartupSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Inkubator Bisnis Mahasiswa');
        $response->assertSee('SasiranganKu');
        $response->assertSee('KopiLahan');
        $response->assertSee('KasirUMKM');
        $response->assertSee('BenihKaltim');
        $response->assertSee('PanganLokal');
        $response->assertSee('EcoPack Banjar');
        $response->assertSee('window.STBN_STARTUPS', false);
        $response->assertSee('Admin');
    }

    public function test_startup_draft_tidak_tampil_di_portal_publik(): void
    {
        $this->seed(StartupSeeder::class);

        Startup::create([
            'nama_startup' => 'Startup Draf Rahasia',
            'slug' => 'startup-draf-rahasia',
            'nama_produk' => 'Produk Rahasia',
            'tim_pendiri' => 'Tim Draf',
            'prodi' => 'D3 Bisnis Digital',
            'kategori' => 'Teknologi',
            'tahap_inkubasi' => 'Ideasi',
            'tahun_angkatan' => 2026,
            'deskripsi' => 'Masih dalam tahap penyusunan.',
            'status_publikasi' => 'draft',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Startup Draf Rahasia');
        $response->assertDontSee('startup-draf-rahasia');
        $response->assertDontSee('Produk Rahasia');

        // Data JSON untuk Alpine hanya memuat 6 startup published
        $startupsJson = $this->get('/')->viewData('startupsJson');
        $this->assertCount(6, $startupsJson);
        $this->assertNotContains('startup-draf-rahasia', $startupsJson->pluck('slug')->all());
    }

    public function test_halaman_publik_tetap_berjalan_tanpa_data_startup(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Belum ada startup yang cocok');
    }
}

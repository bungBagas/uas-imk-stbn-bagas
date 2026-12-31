<?php

namespace Tests\Feature;

use App\Models\Startup;
use App\Models\User;
use Database\Seeders\StartupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStartupCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Data form valid untuk pengujian create/update.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nama_startup' => 'Startup Uji Coba',
            'nama_produk' => 'Produk Uji Coba',
            'tim_pendiri' => 'Ani & Budi',
            'prodi' => 'S1 Manajemen Bisnis',
            'kategori' => 'Teknologi',
            'tahap_inkubasi' => 'Validasi',
            'tahun_angkatan' => 2026,
            'deskripsi' => 'Deskripsi lengkap produk uji coba untuk keperluan pengujian.',
            'gambar_url' => 'https://example.com/gambar.jpg',
            'tautan_demo' => 'https://example.com/demo',
            'status_publikasi' => 'published',
        ], $overrides);
    }

    public function test_index_admin_menampilkan_semua_startup_dan_pencarian(): void
    {
        $this->seed(StartupSeeder::class);

        Startup::create($this->validPayload([
            'nama_startup' => 'Startup Draf Rahasia',
            'slug' => 'startup-draf-rahasia',
            'nama_produk' => 'Produk Draf',
            'status_publikasi' => 'draft',
        ]));

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/startups')
            ->assertOk()
            ->assertSee('Kelola Startup')
            ->assertSee('SasiranganKu')
            ->assertSee('Startup Draf Rahasia')
            ->assertSee('Published')
            ->assertSee('Draft')
            ->assertSee('overflow-x-auto', false);

        $this->actingAs($admin)
            ->get('/admin/startups?search=Kopi')
            ->assertOk()
            ->assertSee('KopiLahan')
            ->assertDontSee('SasiranganKu')
            ->assertDontSee('Startup Draf Rahasia');

        $this->actingAs($admin)
            ->get('/admin/startups?search=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertSee('Tidak ada startup yang cocok');
    }

    public function test_admin_dapat_menambah_startup_dengan_slug_unik_otomatis(): void
    {
        $this->seed(StartupSeeder::class);

        $admin = User::factory()->create();

        // Nama "KopiLahan" sudah dipakai -> slug harus menjadi "kopilahan-2"
        $response = $this->actingAs($admin)
            ->post('/admin/startups', $this->validPayload([
                'nama_startup' => 'KopiLahan',
                'gambar_url' => '',
                'tautan_demo' => '',
                'status_publikasi' => 'published',
            ]));

        $response->assertRedirect(route('admin.startups.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('startups', [
            'nama_startup' => 'KopiLahan',
            'slug' => 'kopilahan-2',
            'status_publikasi' => 'published',
            'gambar_url' => null,
            'tautan_demo' => null,
        ]);

        $this->assertSame(7, Startup::count());

        // Startup baru langsung tampil di portal publik
        $this->get('/')->assertSee('kopilahan-2');
    }

    public function test_store_memvalidasi_field_wajib_dengan_pesan_indonesia(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from('/admin/startups/create')
            ->post('/admin/startups', []);

        $response->assertRedirect('/admin/startups/create');
        $response->assertSessionHasErrors([
            'nama_startup',
            'nama_produk',
            'tim_pendiri',
            'prodi',
            'kategori',
            'tahap_inkubasi',
            'tahun_angkatan',
            'deskripsi',
            'status_publikasi',
        ]);
        $response->assertSessionHasErrors([
            'nama_startup' => 'Nama startup wajib diisi.',
        ]);
        $this->assertSame(0, Startup::count());
    }

    public function test_store_menolak_url_tidak_valid_dan_enum_tidak_dikenal(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from('/admin/startups/create')
            ->post('/admin/startups', $this->validPayload([
                'gambar_url' => 'bukan-url-gambar',
                'tautan_demo' => 'bukan-url-demo',
                'kategori' => 'Kategori Ngawur',
                'tahap_inkubasi' => 'Tahap Ngawur',
                'status_publikasi' => 'arsip',
            ]));

        $response->assertSessionHasErrors([
            'gambar_url',
            'tautan_demo',
            'kategori',
            'tahap_inkubasi',
            'status_publikasi',
        ]);
        $this->assertSame(0, Startup::count());
    }

    public function test_admin_dapat_mengubah_startup_termasuk_status_publikasi(): void
    {
        $this->seed(StartupSeeder::class);

        $admin = User::factory()->create();
        $startup = Startup::where('slug', 'kopilahan')->firstOrFail();

        $response = $this->actingAs($admin)
            ->put(route('admin.startups.update', $startup), $this->validPayload([
                'nama_startup' => 'KopiLahan Nusantara',
                'nama_produk' => 'Kopi Arabika Pilihan',
                'tahap_inkubasi' => 'Pendanaan',
                'status_publikasi' => 'draft',
            ]));

        $response->assertRedirect(route('admin.startups.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('startups', [
            'id' => $startup->id,
            'nama_startup' => 'KopiLahan Nusantara',
            'nama_produk' => 'Kopi Arabika Pilihan',
            'tahap_inkubasi' => 'Pendanaan',
            'status_publikasi' => 'draft',
            'slug' => 'kopilahan', // slug lama dipertahankan
        ]);

        // Karena berubah menjadi draft, startup tidak lagi tampil di portal publik
        $this->get('/')->assertDontSee('KopiLahan Nusantara');
    }

    public function test_admin_dapat_menghapus_startup(): void
    {
        $this->seed(StartupSeeder::class);

        $admin = User::factory()->create();
        $startup = Startup::where('slug', 'benihkaltim')->firstOrFail();

        $response = $this->actingAs($admin)
            ->delete(route('admin.startups.destroy', $startup));

        $response->assertRedirect(route('admin.startups.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('startups', ['id' => $startup->id]);
        $this->assertSame(5, Startup::count());
    }

    public function test_tamu_tidak_dapat_mengubah_atau_menghapus_startup(): void
    {
        $this->seed(StartupSeeder::class);

        $startup = Startup::firstOrFail();

        $this->put(route('admin.startups.update', $startup), $this->validPayload())
            ->assertRedirect(route('admin.login'));
        $this->delete(route('admin.startups.destroy', $startup))
            ->assertRedirect(route('admin.login'));

        $this->assertSame(6, Startup::count());
        $this->assertDatabaseHas('startups', ['id' => $startup->id]);
    }
}

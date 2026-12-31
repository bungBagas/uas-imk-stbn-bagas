<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_halaman_login_admin(): void
    {
        $this->get('/admin/startups')->assertRedirect(route('admin.login'));
        $this->get('/admin/startups/create')->assertRedirect(route('admin.login'));
        $this->post('/admin/startups')->assertRedirect(route('admin.login'));
    }

    public function test_halaman_login_admin_dapat_dibuka(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertSee('Email Admin');
    }

    public function test_admin_dapat_login_dengan_kredensial_valid(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@stbn.test',
            'password' => 'rahasia123',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@stbn.test',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.startups.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_dengan_pesan_bahasa_indonesia(): void
    {
        User::factory()->create([
            'email' => 'admin@stbn.test',
            'password' => 'rahasia123',
        ]);

        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'admin@stbn.test',
            'password' => 'salah-total',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ]);
        $this->assertGuest();
    }

    public function test_validasi_login_memakai_bahasa_indonesia(): void
    {
        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email wajib diisi.',
            'password' => 'Kata sandi wajib diisi.',
        ]);
        $this->assertGuest();
    }

    public function test_admin_dapat_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/logout');

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_yang_sudah_login_diarahkan_dari_halaman_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/login')
            ->assertRedirect(route('admin.startups.index'));
    }
}

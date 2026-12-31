<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Menyiapkan akun admin awal dari variabel lingkungan (.env).
     *
     * Kredensial tidak ditulis di dalam kode. Isi ADMIN_NAME, ADMIN_EMAIL,
     * dan ADMIN_PASSWORD di file .env lokal (tidak ikut di-commit).
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME') ?: 'Admin STBN';
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        // Lewati pembuatan akun bila kredensial belum diatur agar tidak membuat admin tanpa password.
        if (blank($email) || blank($password)) {
            $this->command?->warn(
                'AdminUserSeeder dilewati: isi ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD di .env terlebih dahulu.'
            );

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        $this->command?->info("Akun admin untuk {$email} berhasil disiapkan.");
    }
}

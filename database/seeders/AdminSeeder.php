<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (Admin::exists()) {
            return;
        }

        $username = env('ADMIN_USERNAME', 'admin');
        $password = (string) env('ADMIN_PASSWORD', '');

        if (strlen($password) < 12) {
            throw new RuntimeException(
                'Set ADMIN_PASSWORD di .env (minimal 12 karakter) sebelum menjalankan AdminSeeder.'
            );
        }

        // Model meng-hash password lewat cast "hashed".
        Admin::create([
            'username' => $username,
            'password' => $password,
        ]);
    }
}

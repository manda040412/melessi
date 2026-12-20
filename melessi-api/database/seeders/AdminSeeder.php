<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun admin awal. Atur lewat .env (ADMIN_EMAIL, ADMIN_PASSWORD) sebelum db:seed,
 * lalu GANTI password setelah login pertama (menu Akun Admin).
 * Seeder tidak menimpa password kalau akun sudah ada.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@melessi.com')],
            [
                'name' => 'Admin Melessi',
                'password' => env('ADMIN_PASSWORD', 'ChangeMe123!'),
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Mengisi nilai awal. Key yang belum ada, atau yang masih kosong tetapi punya nilai awal
     * (mis. link Instagram/TikTok/Shopee), akan diisi. Nilai yang sudah terisi tidak ditimpa.
     */
    public function run(): void
    {
        $stored = Setting::pluck('value', 'key')->all();

        foreach (Setting::schema() as $key => [$type, $default]) {
            $missing = !array_key_exists($key, $stored);
            $empty = $missing || $stored[$key] === null || $stored[$key] === '';
            $hasDefault = !($default === '' || $default === null || $default === []);

            if ($missing || ($empty && $hasDefault)) {
                Setting::write($key, $default);
            }
        }
    }
}
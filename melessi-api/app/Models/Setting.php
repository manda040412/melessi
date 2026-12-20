<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan website (key/value). Semua key & nilai awalnya didefinisikan di schema().
 */
class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Key yang berisi gambar (path file di storage/app/public) */
    public const IMAGE_KEYS = [
        'logo_horizontal', 'logo_circular', 'favicon',
        'hero_image', 'card_toko', 'card_produk', 'card_kelas', 'card_ongkir', 'company_image',
    ];

    /** key => [tipe, nilai awal]. Tipe: string | int | float | json */
    public static function schema(): array
    {
        return [
            // Perusahaan
            'company_name' => ['string', 'MELESSI'],
            'tagline' => ['string', 'Toko Bahan Kue • Baking Supplies'],
            'intro' => ['string', 'Produsen bahan & produk baking berkualitas untuk rumah tangga, bakery, dan bisnis Anda.'],
            'about_text' => ['string', 'Melessi merupakan produsen bahan dan produk baking yang berkomitmen menyediakan produk berkualitas, aman, dan konsisten untuk kebutuhan rumah tangga maupun bisnis.'],
            'vision' => ['string', 'Menjadi pilihan utama produk baking di Indonesia.'],
            'mission' => ['string', 'Menghasilkan produk berkualitas, inovatif, dan aman.'],
            'values' => ['string', 'Kualitas • Kepercayaan • Inovasi • Pelayanan'],

            // Kontak & WhatsApp
            'wa_number' => ['string', '+62 821-7563-7788'],
            'email' => ['string', ''],
            'instagram' => ['string', 'https://www.instagram.com/melessischoice'],
            'tiktok' => ['string', 'https://www.tiktok.com/@melessis.choice'],
            'shopee' => ['string', 'https://id.shp.ee/mPMM6b9K'],

            // Toko First & First = lokasi awal pengiriman
            'store_name' => ['string', 'First & First'],
            'store_city' => ['string', 'Tangerang'],
            'store_address' => ['string', 'First & First - Tangerang'],
            'maps_url' => ['string', 'https://maps.app.goo.gl/oiQTC5QMa7R4bWWS6?g_st=ic'],
            'store_lat' => ['float', -6.1783], // GANTI lewat Admin > Pengiriman dengan koordinat toko asli
            'store_lng' => ['float', 106.6319],

            // Tarif ongkir: 1-5 km 5k, 6-10 km 10k, lalu +5k tiap kelipatan 5 km
            'shipping_first_tier_km' => ['int', 5],
            'shipping_first_tier_fee' => ['int', 5000],
            'shipping_step_km' => ['int', 5],
            'shipping_step_fee' => ['int', 5000],
            'shipping_discounts' => ['json', [
                ['min_purchase' => 300000, 'discount' => 5000],
                ['min_purchase' => 500000, 'discount' => 10000],
                ['min_purchase' => 800000, 'discount' => 15000],
            ]],

            // Info & ketentuan kelas baking
            'class_info' => ['json', [
                'Pendaftaran dilakukan melalui WhatsApp Melessi; tidak ada pembayaran online di website.',
                'Jadwal dan ketersediaan kursi dikonfirmasi oleh admin Melessi via WhatsApp.',
                'Biaya kelas sudah termasuk bahan dan perlengkapan sesuai daftar "sudah termasuk" masing-masing kelas.',
                'Mohon hadir 15 menit sebelum kelas dimulai.',
            ]],
        ];
    }

    /** Semua nilai (sudah di-decode sesuai tipe), jatuh ke nilai awal bila belum tersimpan. */
    public static function values(?array $stored = null): array
    {
        $stored ??= static::pluck('value', 'key')->all();
        $out = [];

        foreach (self::schema() as $key => [$type, $default]) {
            $raw = $stored[$key] ?? null;

            $out[$key] = $raw === null ? $default : match ($type) {
                'int' => (int) $raw,
                'float' => (float) $raw,
                'json' => json_decode($raw, true) ?? $default,
                default => $raw,
            };
        }

        return $out;
    }

    /** Payload untuk API: semua nilai + "images" (URL lengkap, atau null). */
    public static function payload(): array
    {
        $stored = static::pluck('value', 'key')->all();
        $out = static::values($stored);

        $out['images'] = [];
        foreach (self::IMAGE_KEYS as $key) {
            $out['images'][$key] = Media::url($stored[$key] ?? null);
        }

        return $out;
    }

    public static function write(string $key, mixed $value): void
    {
        $type = self::schema()[$key][0] ?? 'string';

        $raw = match (true) {
            $value === null => null,
            $type === 'json' => json_encode($value, JSON_UNESCAPED_UNICODE),
            default => (string) $value,
        };

        static::updateOrCreate(['key' => $key], ['value' => $raw]);
    }
}
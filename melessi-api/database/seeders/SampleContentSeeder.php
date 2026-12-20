<?php

namespace Database\Seeders;

use App\Models\BakingClass;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Data CONTOH (produk, kelas, posting) supaya website langsung terisi.
 * Hanya jalan kalau tabel masih kosong. Edit / hapus lewat Admin Panel.
 */
class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Category::count() === 0) {
            $cats = [];
            foreach (['Premix', 'Buttercream', 'Pasta & Perisa', 'Lainnya'] as $i => $name) {
                $cats[$name] = Category::create([
                    'name' => $name,
                    'slug' => \Illuminate\Support\Str::slug($name),
                    'sort_order' => $i + 1,
                ]);
            }

            $products = [
                ['Premix Cake', 'Premix', '1 kg', 'Baking mix siap pakai untuk membuat cake yang lembut dan konsisten.'],
                ['Buttercream Ready', 'Buttercream', '1 kg', 'Buttercream siap pakai untuk filling, frosting, dan dekorasi kue.'],
                ['Pasta Vanilla', 'Pasta & Perisa', '60 ml', 'Pasta perisa vanilla untuk adonan cake, cookies, dan krim.'],
                ['Pasta Pandan', 'Pasta & Perisa', '60 ml', 'Pasta perisa pandan dengan aroma dan warna alami untuk berbagai kue.'],
            ];
            foreach ($products as $i => [$name, $cat, $size, $desc]) {
                Product::create([
                    'category_id' => $cats[$cat]->id,
                    'name' => $name,
                    'slug' => \Illuminate\Support\Str::slug("$name $size"),
                    'size' => $size,
                    'description' => $desc,
                    'is_featured' => true,
                    'sort_order' => $i + 1,
                ]);
            }
        }

        if (BakingClass::count() === 0) {
            $sat = Carbon::now()->next(Carbon::SATURDAY);
            $classes = [
                ['Basic Cake & Sponge', 450000, '09:00', '13:00', 'Belajar dasar membuat sponge cake dan cake lembut dari nol, cocok untuk pemula.',
                    ['Bahan baking selama kelas', 'Resep lengkap', 'Pendampingan instruktur', 'Hasil karya dibawa pulang', 'Sertifikat peserta']],
                ['Buttercream Decoration', 600000, '09:00', '15:00', 'Teknik dekorasi buttercream: piping, rosette, hingga finishing cake.',
                    ['Bahan & alat dekorasi', 'Resep buttercream', 'Pendampingan instruktur', 'Hasil karya dibawa pulang', 'Sertifikat peserta']],
                ['Roti Manis & Soft Bread', 550000, '09:00', '14:00', 'Membuat roti manis dan soft bread yang empuk, dari uleni hingga panggang.',
                    ['Bahan baking selama kelas', 'Resep lengkap', 'Pendampingan instruktur', 'Roti hasil karya dibawa pulang', 'Sertifikat peserta']],
            ];
            foreach ($classes as $i => [$title, $price, $start, $end, $desc, $includes]) {
                BakingClass::create([
                    'title' => $title,
                    'class_date' => $sat->copy()->addWeeks($i)->toDateString(),
                    'start_time' => $start,
                    'end_time' => $end,
                    'price' => $price,
                    'status' => 'open',
                    'description' => $desc,
                    'includes' => $includes,
                ]);
            }
        }

        if (Post::count() === 0) {
            $today = now()->toDateString();
            Post::create([
                'type' => 'paket', 'title' => 'Trial Kit Melessi', 'slug' => 'trial-kit-melessi',
                'excerpt' => 'Paket coba untuk kenalan dengan produk Melessi sebelum beli ukuran penuh.',
                'body' => 'Trial Kit cocok untuk kamu yang ingin mencoba produk Melessi lebih dulu. Isi paket bisa disesuaikan, silakan tanyakan ketersediaan lewat WhatsApp.',
                'items' => ['Premix Cake (ukuran trial)', 'Buttercream Ready (ukuran trial)', 'Pasta Vanilla', 'Pasta Pandan'],
                'published_at' => $today,
            ]);
            Post::create([
                'type' => 'paket', 'title' => 'Paket Bahan Cake Lengkap', 'slug' => 'paket-bahan-cake-lengkap',
                'excerpt' => 'Satu paket berisi premix, buttercream, dan perisa untuk bikin cake dari awal sampai dekorasi.',
                'body' => 'Satu paket untuk kebutuhan membuat cake: adonan, filling/frosting, sampai perisa. Hubungi kami untuk detail isi dan ketersediaan.',
                'items' => ['Premix Cake 1 kg', 'Buttercream Ready 1 kg', 'Pasta Vanilla 60 ml'],
                'published_at' => $today,
            ]);
            Post::create([
                'type' => 'info', 'title' => 'Tips Memilih Bahan Baking untuk Pemula', 'slug' => 'tips-memilih-bahan-baking',
                'excerpt' => 'Panduan singkat memilih premix, buttercream, dan perisa agar hasil panggang konsisten.',
                'body' => "Mulailah dari premix agar takaran bahan kering sudah pas, lalu eksplor perisa seperti vanilla dan pandan untuk variasi rasa.\n\nSimpan bahan di tempat sejuk dan kering, dan tutup rapat kemasan setelah dipakai.",
                'items' => [],
                'published_at' => $today,
            ]);
        }
    }
}

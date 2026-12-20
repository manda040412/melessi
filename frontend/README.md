# Melessi Website (Frontend Vue 3) + Admin Panel
 
Frontend ini mengambil semua data dari API Laravel (folder `melessi-api`, lihat `SETUP-LARAVEL.md` di sana).
 
## Menjalankan
```
cd "D:\Visual Studio Code\melessi"
npm install
npm run dev          # http://localhost:5173
```
Alamat API default `http://127.0.0.1:8000/api`. Kalau beda, salin `.env.example` jadi `.env` lalu ubah `VITE_API_URL`.
Urutan: jalankan Laravel dulu (`php artisan serve`), baru `npm run dev`.
 
## Admin Panel
- Buka `http://localhost:5173/admin/login` (atau link "Login Admin" di footer).
- Email/password awal = `ADMIN_EMAIL` / `ADMIN_PASSWORD` di `.env` Laravel (default `admin@melessi.com` / `ChangeMe123!`). Ganti di menu Akun Admin.
- Menu: Dashboard, Produk (+ kategori), Kelas Baking, Posting/Paket, Pengiriman (lokasi toko, tarif, diskon ongkir), Pengaturan (nomor WA, info perusahaan, logo & foto), Akun Admin.
 
## Logo (3 cara, urutan prioritas)
1. **Admin > Pengaturan > upload logo** (paling gampang, tidak bergantung nama file).
2. Taruh file di `src/assets/logo/` - nama bebas, asal mengandung kata `horizontal` (header/footer), `circular` (logo bulat), `favicon`.
3. `public/logo/` dengan nama `logo-horizontal.png`, `logo-circular.png`, `favicon.png`.
 
## Berkas yang sudah TIDAK dipakai (boleh dihapus)
`src/data/` (produk/kelas/posting sekarang di database), folder `public/products`, `public/classes`, `public/posts`, `public/images`.
 
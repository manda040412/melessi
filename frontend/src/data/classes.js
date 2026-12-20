// ============================================================
//  JADWAL KELAS BAKING
//  date: 'YYYY-MM-DD'  | status: 'open' (tersedia) atau 'full' (penuh)
//  includes: apa saja yang didapat peserta ("include apa")
//  Nama kelas & biaya mengikuti contoh desain; TANGGAL hanya contoh -> ganti dengan jadwal asli.
//  Foto kelas: taruh di public/classes/ lalu isi "image".
// ============================================================
export const classes = [
  {
    id: 'basic-cake-2026-12-12',
    title: 'Basic Cake & Sponge',
    date: '2026-12-12',
    start: '09:00',
    end: '13:00',
    price: 450000,
    status: 'open',
    image: '/classes/basic-cake.jpg',
    description: 'Belajar dasar membuat sponge cake dan cake lembut dari nol, cocok untuk pemula.',
    includes: ['Bahan baking selama kelas', 'Resep lengkap', 'Pendampingan instruktur', 'Hasil karya dibawa pulang', 'Sertifikat peserta'],
  },
  {
    id: 'buttercream-2026-12-19',
    title: 'Buttercream Decoration',
    date: '2026-12-19',
    start: '09:00',
    end: '15:00',
    price: 600000,
    status: 'open',
    image: '/classes/buttercream.jpg',
    description: 'Teknik dekorasi buttercream: piping, rosette, hingga finishing cake.',
    includes: ['Bahan & alat dekorasi', 'Resep buttercream', 'Pendampingan instruktur', 'Hasil karya dibawa pulang', 'Sertifikat peserta'],
  },
  {
    id: 'roti-manis-2026-12-26',
    title: 'Roti Manis & Soft Bread',
    date: '2026-12-26',
    start: '09:00',
    end: '14:00',
    price: 550000,
    status: 'open',
    image: '/classes/roti-manis.jpg',
    description: 'Membuat roti manis dan soft bread yang empuk, dari uleni hingga panggang.',
    includes: ['Bahan baking selama kelas', 'Resep lengkap', 'Pendampingan instruktur', 'Roti hasil karya dibawa pulang', 'Sertifikat peserta'],
  },
]

// Tab "Info & Ketentuan" (CONTOH - ganti dengan ketentuan asli Melessi)
export const classInfo = [
  'Pendaftaran dilakukan melalui WhatsApp Melessi; tidak ada pembayaran online di website.',
  'Jadwal dan ketersediaan kursi dikonfirmasi oleh admin Melessi via WhatsApp.',
  'Biaya kelas sudah termasuk bahan dan perlengkapan sesuai daftar "include" masing-masing kelas.',
  'Mohon hadir 15 menit sebelum kelas dimulai.',
]
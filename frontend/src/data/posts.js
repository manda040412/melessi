// ============================================================
//  POSTING / PAKET  (semacam blog: paket beli ini-itu, trial kit, info)
//  type: 'paket' | 'info'
//  body: array paragraf. items: daftar isi paket (opsional)
//  CONTOH ISI - ganti dengan paket & info asli Melessi.
// ============================================================
export const posts = [
  {
    slug: 'trial-kit-melessi',
    type: 'paket',
    title: 'Trial Kit Melessi',
    date: '2026-12-01',
    image: '/posts/trial-kit.jpg',
    excerpt: 'Paket coba untuk kenalan dengan produk Melessi sebelum beli ukuran penuh.',
    body: [
      'Trial Kit cocok untuk kamu yang ingin mencoba produk Melessi lebih dulu. Isi paket bisa disesuaikan, silakan tanyakan ketersediaan lewat WhatsApp.',
    ],
    items: ['Premix Cake (ukuran trial)', 'Buttercream Ready (ukuran trial)', 'Pasta Vanilla', 'Pasta Pandan'],
  },
  {
    slug: 'paket-bahan-cake-lengkap',
    type: 'paket',
    title: 'Paket Bahan Cake Lengkap',
    date: '2026-12-01',
    image: '/posts/paket-cake.jpg',
    excerpt: 'Beli satu paket berisi premix, buttercream, dan perisa untuk bikin cake dari awal sampai dekorasi.',
    body: [
      'Satu paket untuk kebutuhan membuat cake: adonan, filling/frosting, sampai perisa. Hubungi kami untuk detail isi dan ketersediaan.',
    ],
    items: ['Premix Cake 1 kg', 'Buttercream Ready 1 kg', 'Pasta Vanilla 60 ml'],
  },
  {
    slug: 'tips-memilih-bahan-baking',
    type: 'info',
    title: 'Tips Memilih Bahan Baking untuk Pemula',
    date: '2026-12-01',
    image: '/posts/tips.jpg',
    excerpt: 'Panduan singkat memilih premix, buttercream, dan perisa agar hasil panggang konsisten.',
    body: [
      'Mulailah dari premix agar takaran bahan kering sudah pas, lalu eksplor perisa seperti vanilla dan pandan untuk variasi rasa.',
      'Simpan bahan di tempat sejuk dan kering, dan tutup rapat kemasan setelah dipakai.',
    ],
    items: [],
  },
]
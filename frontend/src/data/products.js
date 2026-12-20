// ============================================================
//  KATALOG PRODUK  (display only, tanpa harga)
//  Tambah produk baru = tambah 1 blok di array ini.
//  Foto: taruh di public/products/ lalu isi "image", contoh '/products/premix-cake.png'
//  Data awal di bawah mengikuti contoh desain; ganti dengan data asli Melessi.
// ============================================================
export const productCategories = ['Semua', 'Premix', 'Buttercream', 'Pasta & Perisa', 'Lainnya']

export const products = [
  {
    slug: 'premix-cake-1kg',
    name: 'Premix Cake',
    category: 'Premix',
    size: '1 kg',
    image: '/products/premix-cake.png',
    description: 'Baking mix siap pakai untuk membuat cake yang lembut dan konsisten. Cukup tambahkan bahan basah sesuai petunjuk.',
    featured: true,
  },
  {
    slug: 'buttercream-ready-1kg',
    name: 'Buttercream Ready',
    category: 'Buttercream',
    size: '1 kg',
    image: '/products/buttercream-ready.png',
    description: 'Buttercream siap pakai untuk filling, frosting, dan dekorasi kue.',
    featured: true,
  },
  {
    slug: 'pasta-vanilla-60ml',
    name: 'Pasta Vanilla',
    category: 'Pasta & Perisa',
    size: '60 ml',
    image: '/products/pasta-vanilla.png',
    description: 'Pasta perisa vanilla untuk adonan cake, cookies, dan krim.',
    featured: true,
  },
  {
    slug: 'pasta-pandan-60ml',
    name: 'Pasta Pandan',
    category: 'Pasta & Perisa',
    size: '60 ml',
    image: '/products/pasta-pandan.png',
    description: 'Pasta perisa pandan dengan aroma dan warna alami untuk berbagai kue.',
    featured: true,
  },
]
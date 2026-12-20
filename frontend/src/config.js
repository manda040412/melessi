// Nilai cadangan: dipakai kalau API Laravel belum bisa dihubungi, supaya website tetap tampil.
// Nilai asli dikelola lewat Admin Panel (disimpan di database).
export const DEFAULT_SETTINGS = {
  company_name: 'MELESSI',
  tagline: 'Toko Bahan Kue • Baking Supplies',
  intro: 'Produsen bahan & produk baking berkualitas untuk rumah tangga, bakery, dan bisnis Anda.',
  about_text:
    'Melessi merupakan produsen bahan dan produk baking yang berkomitmen menyediakan produk berkualitas, aman, dan konsisten untuk kebutuhan rumah tangga maupun bisnis.',
  vision: 'Menjadi pilihan utama produk baking di Indonesia.',
  mission: 'Menghasilkan produk berkualitas, inovatif, dan aman.',
  values: 'Kualitas • Kepercayaan • Inovasi • Pelayanan',

  wa_number: '+62 821-7563-7788',
  email: '',
  instagram: 'https://www.instagram.com/melessischoice',
  tiktok: 'https://www.tiktok.com/@melessis.choice',
  shopee: 'https://id.shp.ee/mPMM6b9K',

  store_name: 'First & First',
  store_city: 'Tangerang',
  store_address: 'First & First - Tangerang',
  maps_url: 'https://maps.app.goo.gl/oiQTC5QMa7R4bWWS6?g_st=ic',
  store_lat: -6.1783,
  store_lng: 106.6319,

  shipping_first_tier_km: 5,
  shipping_first_tier_fee: 5000,
  shipping_step_km: 5,
  shipping_step_fee: 5000,
  shipping_discounts: [
    { min_purchase: 300000, discount: 5000 },
    { min_purchase: 500000, discount: 10000 },
    { min_purchase: 800000, discount: 15000 },
  ],

  class_info: [],
  images: {},
}
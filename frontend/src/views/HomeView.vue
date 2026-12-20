<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from '../api'
import { site } from '../site'
import { rupiah, fmtDateShort } from '../utils/wa'
import ProductCard from '../components/ProductCard.vue'
import ImageBox from '../components/ImageBox.vue'
import Icon from '../components/Icon.vue'

const products = ref([])
const classes = ref([])
const posts = ref([])

onMounted(async () => {
  const [p, c, po] = await Promise.allSettled([api.get('/products'), api.get('/classes'), api.get('/posts')])
  if (p.status === 'fulfilled') products.value = p.value
  if (c.status === 'fulfilled') classes.value = c.value
  if (po.status === 'fulfilled') posts.value = po.value
})

const featured = computed(() => {
  const f = products.value.filter((x) => x.is_featured)
  return (f.length ? f : products.value).slice(0, 4)
})
const upcoming = computed(() => classes.value.filter((c) => c.status === 'open').slice(0, 3))
const latestPosts = computed(() => posts.value.slice(0, 3))

const img = (key, fallback) => site.settings.images?.[key] || fallback

const values = [
  { icon: 'factory', t: 'Produsen Terpercaya', d: 'Produk baking dengan kualitas konsisten' },
  { icon: 'award', t: 'Produk Berkualitas', d: 'Bahan pilihan & aman digunakan' },
  { icon: 'users', t: 'Kelas Baking', d: 'Berbagai kelas untuk pemula hingga profesional' },
  { icon: 'store', t: 'Tersedia di First & First', d: 'Kunjungi toko fisik kami di Tangerang' },
]
const shortcuts = computed(() => [
  { title: ['Kunjungi', site.settings.store_name], d: 'Toko bahan baking & produk Melessi.', to: '/kontak', cta: 'Lihat Lokasi', img: img('card_toko', '/images/card-toko.jpg') },
  { title: ['Produk', 'Melessi'], d: 'Bahan baking, premix, pasta, dan lainnya.', to: '/produk', cta: 'Lihat Produk', img: img('card_produk', '/images/card-produk.jpg') },
  { title: ['Kelas', 'Baking'], d: 'Tingkatkan skill baking bersama instruktur kami.', to: '/kelas-baking', cta: 'Lihat Jadwal', img: img('card_kelas', '/images/card-kelas.jpg') },
  { title: ['Cek Ongkir', '& Estimasi Biaya'], d: 'Hitung jarak dan biaya pengiriman ke lokasi Anda.', to: '/cek-ongkir', cta: 'Cek Sekarang', img: img('card_ongkir', '/images/card-ongkir.jpg') },
])
const fade = { maskImage: 'linear-gradient(to right, transparent, #000 40%)', WebkitMaskImage: 'linear-gradient(to right, transparent, #000 40%)' }
</script>

<template>
  <!-- HERO -->
  <section class="relative overflow-hidden bg-cream">
    <ImageBox :src="img('hero_image', '/images/hero.jpg')" alt="" plain class="absolute inset-0 h-full w-full" />
    <div class="absolute inset-0 bg-gradient-to-r from-cream via-cream/90 to-cream/10 md:via-cream/70"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 md:px-6 md:py-20">
      <p class="font-head text-xs font-semibold uppercase tracking-[0.35em] text-brand">{{ site.settings.company_name }}</p>
      <h1 class="mt-4 max-w-xl font-head text-4xl font-extrabold leading-[1.1] md:text-5xl">Bahan Baking, Produk, &amp; Kelas Baking Terpercaya</h1>
      <p class="mt-5 max-w-md text-base text-brand/90">{{ site.settings.intro }}</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <RouterLink to="/produk" class="btn btn-primary !px-7">Lihat Produk <Icon name="right" class="h-4 w-4" /></RouterLink>
        <RouterLink to="/kelas-baking" class="btn btn-outline !px-7"><Icon name="calendar" class="h-5 w-5" /> Jadwal Kelas</RouterLink>
      </div>
    </div>
  </section>

  <!-- VALUE PROPS -->
  <section class="border-b border-beige/60 bg-paper">
    <div class="mx-auto grid max-w-7xl gap-y-5 px-4 py-5 sm:grid-cols-2 md:px-6 lg:grid-cols-4">
      <div v-for="v in values" :key="v.t" class="flex items-center gap-3 lg:border-l lg:border-beige first:lg:border-l-0 lg:pl-6 first:lg:pl-0">
        <Icon :name="v.icon" class="h-9 w-9 shrink-0 text-brand" />
        <div>
          <p class="font-head text-sm font-bold">{{ v.t }}</p>
          <p class="text-xs text-brand/80">{{ v.d }}</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SHORTCUT CARDS -->
  <section class="mx-auto max-w-7xl px-4 py-8 md:px-6">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div v-for="s in shortcuts" :key="s.cta" class="relative flex h-44 overflow-hidden rounded-2xl bg-gradient-to-r from-cream to-beige/60">
        <ImageBox :src="s.img" alt="" plain class="absolute inset-y-0 right-0 w-3/5" :style="fade" />
        <div class="relative z-10 flex w-3/5 flex-col justify-center p-5">
          <h3 class="font-head text-lg font-bold leading-tight">{{ s.title[0] }}<br />{{ s.title[1] }}</h3>
          <p class="mt-1 text-xs text-brand/90">{{ s.d }}</p>
          <RouterLink :to="s.to" class="btn btn-primary btn-sm mt-3 self-start">{{ s.cta }} <Icon name="right" class="h-3.5 w-3.5" /></RouterLink>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUK -->
  <section v-if="featured.length" class="mx-auto max-w-7xl px-4 py-8 md:px-6">
    <div class="mb-5 flex items-end justify-between">
      <h2 class="page-title !text-2xl md:!text-3xl">Produk Melessi</h2>
      <RouterLink to="/produk" class="font-head text-sm font-semibold underline">Lihat semua</RouterLink>
    </div>
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
      <ProductCard v-for="p in featured" :key="p.id" :product="p" />
    </div>
  </section>

  <!-- KELAS MENDATANG -->
  <section v-if="upcoming.length" class="mx-auto max-w-7xl px-4 py-8 md:px-6">
    <div class="mb-5 flex items-end justify-between">
      <h2 class="page-title !text-2xl md:!text-3xl">Kelas Baking Mendatang</h2>
      <RouterLink to="/kelas-baking" class="font-head text-sm font-semibold underline">Lihat kalender</RouterLink>
    </div>
    <div class="grid gap-4 md:grid-cols-3">
      <RouterLink v-for="c in upcoming" :key="c.id" to="/kelas-baking" class="card p-5 transition hover:shadow-md">
        <p class="font-head text-xs font-semibold uppercase text-taupe">{{ fmtDateShort(c.class_date) }} &middot; {{ c.start_time }} - {{ c.end_time }}</p>
        <h3 class="mt-1 text-lg font-bold">{{ c.title }}</h3>
        <p class="mt-1 text-sm text-brand/80">{{ c.description }}</p>
        <p class="mt-3 font-head font-bold text-gold">{{ rupiah(c.price) }}</p>
      </RouterLink>
    </div>
  </section>

  <!-- POSTING -->
  <section v-if="latestPosts.length" class="mx-auto max-w-7xl px-4 py-8 md:px-6">
    <div class="mb-5 flex items-end justify-between">
      <h2 class="page-title !text-2xl md:!text-3xl">Paket &amp; Info Terbaru</h2>
      <RouterLink to="/posting" class="font-head text-sm font-semibold underline">Lihat semua</RouterLink>
    </div>
    <div class="grid gap-4 md:grid-cols-3">
      <RouterLink v-for="p in latestPosts" :key="p.id" :to="`/posting/${p.slug}`" class="card overflow-hidden transition hover:shadow-md">
        <ImageBox :src="p.image_url" :alt="p.title" :label="p.title" class="aspect-[16/9]" />
        <div class="p-5">
          <span class="rounded-full bg-cream px-3 py-1 font-head text-xs font-semibold text-gold">{{ p.type === 'paket' ? 'Paket' : 'Info' }}</span>
          <h3 class="mt-3 font-bold">{{ p.title }}</h3>
          <p class="mt-1 text-sm text-brand/80">{{ p.excerpt }}</p>
        </div>
      </RouterLink>
    </div>
  </section>
</template>
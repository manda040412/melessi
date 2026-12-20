<script setup>
import { computed } from 'vue'
import BrandLogo from '../components/BrandLogo.vue'
import SocialLinks from '../components/SocialLinks.vue'
import Icon from '../components/Icon.vue'
import { site } from '../site'
import { waLink } from '../utils/wa'

const s = computed(() => site.settings)
// Peta tertanam (tanpa API key), dicari dari nama toko + kota
const mapSrc = computed(
  () => `https://maps.google.com/maps?q=${encodeURIComponent(`${s.value.store_name} ${s.value.store_city}`)}&z=15&output=embed`
)

const help = [
  { icon: 'store', t: 'Lihat Produk', d: 'Katalog bahan baking Melessi', to: '/produk' },
  { icon: 'calendar', t: 'Jadwal Kelas', d: 'Daftar kelas baking via WhatsApp', to: '/kelas-baking' },
  { icon: 'truck', t: 'Cek Ongkir', d: 'Estimasi biaya kirim ke alamatmu', to: '/cek-ongkir' },
]
</script>

<template>
  <!-- HERO -->
  <section class="relative overflow-hidden bg-gradient-to-br from-cream via-paper to-beige/60">
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-gold/15"></div>
    <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-beige/50"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-4 py-12 md:grid-cols-[1.3fr_1fr] md:px-6 md:py-16">
      <div>
        <p class="text-xs text-taupe">
          <RouterLink to="/" class="hover:underline">Beranda</RouterLink> &rsaquo; <span class="text-brand">Kontak</span>
        </p>
        <p class="mt-5 font-head text-xs font-semibold uppercase tracking-[0.35em] text-gold">Hubungi Kami</p>
        <h1 class="mt-2 font-head text-4xl font-extrabold leading-tight md:text-5xl">Ada yang bisa kami bantu?</h1>
        <p class="mt-4 max-w-md text-brand/90">Tanya produk, daftar kelas baking, atau konfirmasi ongkir. Tim Melessi siap membantu lewat WhatsApp.</p>
        <div class="mt-7 flex flex-wrap gap-3">
          <a :href="waLink('Halo Melessi, saya ingin bertanya.')" target="_blank" rel="noopener" class="btn btn-wa !px-7">Chat via WhatsApp</a>
          <a :href="s.maps_url" target="_blank" rel="noopener" class="btn btn-outline !px-7"><Icon name="pin" class="h-5 w-5" /> Buka Maps</a>
        </div>
      </div>

      <div class="hidden justify-center md:flex">
        <div class="flex h-56 w-56 items-center justify-center overflow-hidden rounded-full bg-cream shadow-xl ring-8 ring-white">
          <BrandLogo variant="circular" height="h-48" class="mix-blend-multiply" />
        </div>
      </div>
    </div>
  </section>

  <!-- KONTAK & LOKASI -->
  <section class="mx-auto grid max-w-7xl gap-6 px-4 py-10 md:px-6 lg:grid-cols-[1fr_1.15fr]">
    <div class="space-y-5">
      <!-- WhatsApp -->
      <div class="relative overflow-hidden rounded-3xl bg-brand p-7 text-cream shadow-lg">
        <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-gold/20"></div>
        <p class="relative font-head text-xs font-semibold uppercase tracking-[0.25em] text-gold">WhatsApp</p>
        <p class="relative mt-2 font-head text-3xl font-extrabold tracking-wide">{{ s.wa_number }}</p>
        <p class="relative mt-2 text-sm text-cream/80">Tanya produk, daftar kelas, atau konfirmasi ongkir.</p>
        <a :href="waLink('Halo Melessi, saya ingin bertanya.')" target="_blank" rel="noopener" class="btn btn-wa relative mt-5">Chat Sekarang</a>
        <p v-if="s.email" class="relative mt-5 border-t border-cream/20 pt-4 text-sm text-cream/80">Email: <span class="font-semibold text-cream">{{ s.email }}</span></p>
      </div>

      <!-- Sosial media -->
      <div>
        <h2 class="mb-3 font-head text-base font-bold">Media Sosial &amp; Marketplace</h2>
        <SocialLinks tile />
      </div>
    </div>

    <!-- Toko -->
    <div class="card overflow-hidden rounded-3xl p-0 shadow-sm">
      <div class="flex items-start gap-3 p-6">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-brand"><Icon name="store" class="h-6 w-6" /></span>
        <div>
          <p class="font-head text-xs font-semibold uppercase tracking-wide text-gold">Kunjungi Toko Kami</p>
          <h2 class="font-head text-xl font-extrabold">{{ s.store_name }}</h2>
          <p class="text-sm text-brand/80">{{ s.store_address }}</p>
        </div>
      </div>
      <iframe :src="mapSrc" title="Lokasi toko" class="h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <div class="p-5">
        <a :href="s.maps_url" target="_blank" rel="noopener" class="btn btn-primary w-full">Buka di Google Maps <Icon name="right" class="h-4 w-4" /></a>
      </div>
    </div>
  </section>

  <!-- LINK CEPAT -->
  <section class="mx-auto max-w-7xl px-4 pb-4 md:px-6">
    <div class="grid gap-4 md:grid-cols-3">
      <RouterLink v-for="h in help" :key="h.t" :to="h.to" class="group flex items-center gap-4 rounded-2xl border border-beige bg-gradient-to-r from-cream to-white p-5 transition hover:-translate-y-1 hover:shadow-md">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand text-white"><Icon :name="h.icon" class="h-6 w-6" /></span>
        <span class="flex-1">
          <span class="block font-head text-sm font-bold">{{ h.t }}</span>
          <span class="block text-xs text-brand/80">{{ h.d }}</span>
        </span>
        <Icon name="right" class="h-5 w-5 text-taupe transition group-hover:translate-x-1" />
      </RouterLink>
    </div>
  </section>
</template>
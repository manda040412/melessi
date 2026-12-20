<script setup>
import BrandLogo from './BrandLogo.vue'
import SocialLinks from './SocialLinks.vue'
import { site } from '../site'
import { waLink } from '../utils/wa'
</script>

<template>
  <footer class="mt-20 border-t border-beige bg-cream">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 md:grid-cols-3 md:px-6">
      <div>
        <BrandLogo height="h-20" />
        <p class="mt-4 max-w-xs text-sm text-brand/80">{{ site.settings.intro }}</p>
      </div>
      <div class="text-sm">
        <h3 class="mb-3 font-bold">Menu</h3>
        <ul class="space-y-2 text-brand/80">
          <li><RouterLink to="/produk" class="hover:underline">Produk</RouterLink></li>
          <li><RouterLink to="/kelas-baking" class="hover:underline">Kelas Baking</RouterLink></li>
          <li><RouterLink to="/posting" class="hover:underline">Paket & Info</RouterLink></li>
          <li><RouterLink to="/cek-ongkir" class="hover:underline">Cek Ongkir</RouterLink></li>
          <li><RouterLink to="/kontak" class="hover:underline">Kontak</RouterLink></li>
        </ul>
      </div>
      <div class="text-sm">
        <h3 class="mb-3 font-bold">Hubungi Kami</h3>
        <p class="text-brand/80">WhatsApp: <a :href="waLink()" target="_blank" rel="noopener" class="font-semibold underline">{{ site.settings.wa_number }}</a></p>
        <p v-if="site.settings.email" class="mt-2 text-brand/80">Email: {{ site.settings.email }}</p>
        <p class="mt-2 text-brand/80">Toko: {{ site.settings.store_name }}, {{ site.settings.store_city }}</p>
        <a :href="site.settings.maps_url" target="_blank" rel="noopener" class="mt-2 inline-block font-semibold underline">Lihat di Google Maps</a>
        <SocialLinks compact class="mt-4" />
        <p class="mt-4">
          <RouterLink to="/admin/login" class="text-xs text-taupe hover:underline">Login Admin</RouterLink>
        </p>
      </div>
    </div>
    <div class="border-t border-beige py-4 text-center text-xs text-taupe">
      &copy; {{ new Date().getFullYear() }} Melessi &middot; {{ site.settings.tagline }}
    </div>
  </footer>
</template>
<script setup>
import { computed } from 'vue'
import PageHero from '../components/PageHero.vue'
import ImageBox from '../components/ImageBox.vue'
import BrandLogo from '../components/BrandLogo.vue'
import SocialLinks from '../components/SocialLinks.vue'
import Icon from '../components/Icon.vue'
import { site } from '../site'

const cards = computed(() => [
  { icon: 'target', t: 'Visi', d: site.settings.vision },
  { icon: 'flag', t: 'Misi', d: site.settings.mission },
  { icon: 'wheat', t: 'Nilai Kami', d: site.settings.values },
])
</script>

<template>
  <PageHero title="Profil Perusahaan" crumb="Profil Perusahaan" />
  <section class="mx-auto grid max-w-7xl gap-6 px-4 py-8 md:grid-cols-[1.2fr_1fr] md:px-6">
    <ImageBox :src="site.settings.images?.company_image || '/images/company.jpg'" alt="Melessi" label="Foto perusahaan" class="aspect-[16/10] rounded-2xl" />
    <div class="card flex flex-col justify-center p-6">
      <BrandLogo variant="circular" height="h-20" class="mb-3 self-start" />
      <h2 class="font-head text-xl font-bold">Tentang Melessi</h2>
      <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-brand/90">{{ site.settings.about_text }}</p>
      <p class="mt-3 text-sm text-brand/90">Produk Melessi tersedia di {{ site.settings.store_name }}, {{ site.settings.store_city }}.</p>
      <p class="mb-2 mt-5 font-head text-xs font-bold uppercase text-taupe">Temukan kami di</p>
      <SocialLinks />
    </div>
  </section>
  <section id="visi-misi" class="mx-auto grid max-w-7xl gap-4 px-4 md:grid-cols-3 md:px-6">
    <div v-for="c in cards" :key="c.t" class="card flex flex-col items-center p-6 text-center">
      <Icon :name="c.icon" class="h-9 w-9 text-gold" />
      <h3 class="mt-3 font-head text-base font-bold">{{ c.t }}</h3>
      <p class="mt-1 text-sm text-brand/80">{{ c.d }}</p>
    </div>
  </section>
</template>
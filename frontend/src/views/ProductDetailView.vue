<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../api'
import { waLink } from '../utils/wa'
import PageHero from '../components/PageHero.vue'
import ImageBox from '../components/ImageBox.vue'

const route = useRoute()
const product = ref(null)
const loading = ref(true)

watch(
  () => route.params.slug,
  async (slug) => {
    loading.value = true
    try {
      product.value = await api.get(`/products/${slug}`)
    } catch {
      product.value = null
    } finally {
      loading.value = false
    }
  },
  { immediate: true }
)

const wa = computed(() =>
  product.value ? waLink(`Halo Melessi, saya ingin menanyakan produk *${product.value.name}* (${product.value.size || '-'}). Apakah tersedia?`) : ''
)
</script>

<template>
  <template v-if="product">
    <PageHero :title="product.name" :crumb="`Produk › ${product.name}`" />
    <section class="mx-auto grid max-w-5xl gap-10 px-4 py-8 md:grid-cols-2 md:px-6">
      <ImageBox :src="product.image_url" :alt="product.name" :label="product.name" class="aspect-square rounded-2xl" />
      <div>
        <p class="font-head text-xs font-semibold uppercase tracking-wide text-gold">{{ product.category?.name }}</p>
        <h2 class="mt-1 font-head text-3xl font-extrabold">{{ product.name }}</h2>
        <p v-if="product.size" class="mt-1 text-taupe">Ukuran: {{ product.size }}</p>
        <p class="mt-5 whitespace-pre-line text-brand/90">{{ product.description }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
          <a :href="wa" target="_blank" rel="noopener" class="btn btn-wa">Tanya via WhatsApp</a>
          <RouterLink to="/produk" class="btn btn-outline">Kembali</RouterLink>
        </div>
      </div>
    </section>
  </template>
  <section v-else-if="!loading" class="mx-auto max-w-xl px-4 py-24 text-center">
    <h1 class="page-title">Produk tidak ditemukan</h1>
    <RouterLink to="/produk" class="btn btn-primary mt-6">Ke katalog</RouterLink>
  </section>
</template>
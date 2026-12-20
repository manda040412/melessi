<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../api'
import { site } from '../site'
import PageHero from '../components/PageHero.vue'
import ProductCard from '../components/ProductCard.vue'

const route = useRoute()
const products = ref([])
const loading = ref(true)
const active = ref('Semua')

const tabs = computed(() => ['Semua', ...site.categories.map((c) => c.name)])

watch(
  () => route.query.kategori,
  (k) => (active.value = k && tabs.value.includes(k) ? k : 'Semua'),
  { immediate: true }
)
const term = computed(() => String(route.query.q || '').trim().toLowerCase())

onMounted(async () => {
  try {
    products.value = await api.get('/products')
  } catch {
    products.value = []
  } finally {
    loading.value = false
  }
})

const shown = computed(() =>
  products.value.filter(
    (p) =>
      (active.value === 'Semua' || p.category?.name === active.value) &&
      (!term.value || `${p.name} ${p.category?.name || ''} ${p.description || ''}`.toLowerCase().includes(term.value))
  )
)
</script>

<template>
  <PageHero title="Produk Melessi" crumb="Produk" />
  <section class="mx-auto max-w-7xl px-4 py-6 md:px-6">
    <div class="mb-6 flex flex-wrap items-center gap-2">
      <button v-for="c in tabs" :key="c" class="pill" :class="{ 'pill-active': active === c }" @click="active = c">{{ c }}</button>
      <span v-if="term" class="ml-2 text-sm text-taupe">Hasil pencarian: "{{ route.query.q }}"</span>
    </div>
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
      <ProductCard v-for="p in shown" :key="p.id" :product="p" />
    </div>
    <p v-if="!loading && !shown.length" class="py-12 text-center text-brand/80">Produk tidak ditemukan.</p>
  </section>
</template>
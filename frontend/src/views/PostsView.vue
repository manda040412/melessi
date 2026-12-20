<script setup>
import { ref, computed, onMounted } from 'vue'
import { api } from '../api'
import PageHero from '../components/PageHero.vue'
import ImageBox from '../components/ImageBox.vue'

const posts = ref([])
const loading = ref(true)
const tabs = [{ k: 'all', l: 'Semua' }, { k: 'paket', l: 'Paket' }, { k: 'info', l: 'Info' }]
const tab = ref('all')

onMounted(async () => {
  try {
    posts.value = await api.get('/posts')
  } catch {
    posts.value = []
  } finally {
    loading.value = false
  }
})
const shown = computed(() => posts.value.filter((p) => tab.value === 'all' || p.type === tab.value))
</script>

<template>
  <PageHero title="Paket & Info" crumb="Paket & Info" subtitle="Paket bundling, trial kit, dan info seputar baking dari Melessi." />
  <section class="mx-auto max-w-7xl px-4 py-6 md:px-6">
    <div class="mb-6 flex gap-2">
      <button v-for="t in tabs" :key="t.k" class="pill" :class="{ 'pill-active': tab === t.k }" @click="tab = t.k">{{ t.l }}</button>
    </div>
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
      <RouterLink v-for="p in shown" :key="p.id" :to="`/posting/${p.slug}`" class="card overflow-hidden transition hover:shadow-md">
        <ImageBox :src="p.image_url" :alt="p.title" :label="p.title" class="aspect-[16/9]" />
        <div class="p-5">
          <span class="rounded-full bg-cream px-3 py-1 font-head text-xs font-semibold text-gold">{{ p.type === 'paket' ? 'Paket' : 'Info' }}</span>
          <h3 class="mt-3 text-lg font-bold">{{ p.title }}</h3>
          <p class="mt-1 text-sm text-brand/80">{{ p.excerpt }}</p>
        </div>
      </RouterLink>
    </div>
    <p v-if="!loading && !shown.length" class="py-12 text-center text-brand/80">Belum ada posting.</p>
  </section>
</template>
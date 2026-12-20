<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../api'
import { waLink } from '../utils/wa'
import PageHero from '../components/PageHero.vue'
import ImageBox from '../components/ImageBox.vue'

const route = useRoute()
const post = ref(null)
const loading = ref(true)

watch(
  () => route.params.slug,
  async (slug) => {
    loading.value = true
    try {
      post.value = await api.get(`/posts/${slug}`)
    } catch {
      post.value = null
    } finally {
      loading.value = false
    }
  },
  { immediate: true }
)

const paragraphs = computed(() => (post.value?.body || '').split(/\n\s*\n/).map((s) => s.trim()).filter(Boolean))
const wa = computed(() => (post.value ? waLink(`Halo Melessi, saya tertarik dengan *${post.value.title}*. Mohon info lebih lanjut.`) : ''))
</script>

<template>
  <template v-if="post">
    <PageHero :title="post.title" :crumb="`Paket & Info › ${post.title}`" />
    <article class="mx-auto max-w-3xl px-4 py-8 md:px-6">
      <ImageBox :src="post.image_url" :alt="post.title" :label="post.title" class="aspect-[16/9] rounded-2xl" />
      <div class="mt-8 space-y-4 text-brand/90">
        <p v-for="(para, i) in paragraphs" :key="i" class="whitespace-pre-line">{{ para }}</p>
      </div>
      <div v-if="post.items?.length" class="card mt-8 p-6">
        <h3 class="font-head text-lg font-bold">{{ post.type === 'paket' ? 'Isi Paket' : 'Poin Penting' }}</h3>
        <ul class="mt-3 list-disc space-y-1 pl-5 text-brand/90">
          <li v-for="it in post.items" :key="it">{{ it }}</li>
        </ul>
      </div>
      <div class="mt-8 flex flex-wrap gap-3">
        <a v-if="post.type === 'paket'" :href="wa" target="_blank" rel="noopener" class="btn btn-wa">Pesan via WhatsApp</a>
        <RouterLink to="/posting" class="btn btn-outline">Kembali</RouterLink>
      </div>
    </article>
  </template>
  <section v-else-if="!loading" class="mx-auto max-w-xl px-4 py-24 text-center">
    <h1 class="page-title">Posting tidak ditemukan</h1>
    <RouterLink to="/posting" class="btn btn-primary mt-6">Ke daftar posting</RouterLink>
  </section>
</template>
<script setup>
import { computed, onMounted, watchEffect } from 'vue'
import { useRoute } from 'vue-router'
import SiteHeader from './components/SiteHeader.vue'
import SiteFooter from './components/SiteFooter.vue'
import WhatsAppFloat from './components/WhatsAppFloat.vue'
import { site, loadSite } from './site'
import { useLogo } from './components/useLogo'

const route = useRoute()
const isAdmin = computed(() => route.path.startsWith('/admin'))

onMounted(loadSite)

// Favicon: dari Admin (kalau sudah diupload), kalau belum dari file lokal
const { faviconCandidates } = useLogo()
watchEffect(() => {
  const url = faviconCandidates.value[0]
  if (!url) return
  let link = document.querySelector("link[rel='icon']")
  if (!link) {
    link = document.createElement('link')
    link.rel = 'icon'
    document.head.appendChild(link)
  }
  link.href = url
})
</script>

<template>
  <template v-if="isAdmin">
    <RouterView />
  </template>
  <template v-else>
    <SiteHeader />
    <p v-if="site.ready && site.error" class="bg-gold/20 px-4 py-2 text-center text-xs text-brand">
      Data belum terhubung ke server: {{ site.error }}
    </p>
    <main class="min-h-[70vh]">
      <RouterView />
    </main>
    <SiteFooter />
    <WhatsAppFloat />
  </template>
</template>
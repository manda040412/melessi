<script setup>
import { computed } from 'vue'
import { site } from '../site'

// Instagram / TikTok / Shopee: link diatur di Admin > Pengaturan. Yang kosong tidak ditampilkan.
const props = defineProps({ compact: Boolean })

const links = computed(() =>
  [
    { key: 'instagram', label: 'Instagram', url: site.settings.instagram },
    { key: 'tiktok', label: 'TikTok', url: site.settings.tiktok },
    { key: 'shopee', label: 'Shopee', url: site.settings.shopee },
  ].filter((l) => l.url)
)
</script>

<template>
  <div v-if="links.length" class="flex flex-wrap gap-2">
    <a
      v-for="l in links" :key="l.key" :href="l.url" target="_blank" rel="noopener"
      class="inline-flex items-center gap-2 rounded-full border border-beige bg-white font-head font-semibold text-brand transition hover:bg-brand hover:text-white"
      :class="props.compact ? 'px-3 py-1.5 text-xs' : 'px-4 py-2 text-sm'"
      :aria-label="l.label"
    >
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
        <template v-if="l.key === 'instagram'">
          <rect x="3" y="3" width="18" height="18" rx="5" />
          <circle cx="12" cy="12" r="4" />
          <circle cx="17.2" cy="6.8" r="0.6" fill="currentColor" />
        </template>
        <template v-else-if="l.key === 'tiktok'">
          <path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5" />
          <path d="M14 3c.4 2.6 2 4.2 5 4.5" />
        </template>
        <template v-else>
          <path d="M5 8h14l-1 12H6L5 8z" />
          <path d="M9 8V7a3 3 0 0 1 6 0v1" />
        </template>
      </svg>
      {{ l.label }}
    </a>
  </div>
</template>
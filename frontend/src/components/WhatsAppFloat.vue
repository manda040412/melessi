<script setup>
import { waLink } from '../utils/wa'
</script>

<template>
  <a
    :href="waLink('Halo Melessi, saya ingin bertanya.')"
    target="_blank" rel="noopener"
    class="fixed bottom-5 right-5 z-50 flex items-center gap-3 rounded-full bg-[#1faa59] px-5 py-3 text-white shadow-xl transition hover:scale-105"
    aria-label="Hubungi kami via WhatsApp"
  >
    <svg class="h-8 w-8 shrink-0" viewBox="0 0 32 32" fill="currentColor">
      <path d="M16.04 3C9.4 3 4 8.4 4 15.04c0 2.12.55 4.19 1.6 6.01L4 29l8.1-1.57a12 12 0 0 0 3.94.66C22.68 28.09 28 22.69 28 16.05 28 9.4 22.68 3 16.04 3Zm0 22.07c-1.2 0-2.38-.32-3.4-.93l-.24-.15-4.8.93.96-4.68-.16-.25a9.97 9.97 0 0 1-1.52-5.28c0-5.5 4.5-9.97 10.04-9.97 5.52 0 10 4.47 10 9.97 0 5.5-4.48 10.36-10.88 10.36Zm5.5-7.5c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.95 1.18-.18.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.67-2.08-.18-.3-.02-.46.13-.6.13-.14.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.24-.58-.5-.5-.68-.5h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.03-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.23 5.13 4.53.72.3 1.28.5 1.72.64.72.23 1.38.2 1.9.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.12-.28-.2-.58-.35Z"/>
    </svg>
    <span class="hidden font-head text-sm font-semibold leading-tight sm:block">Hubungi Kami<br />via WhatsApp</span>
  </a>
</template>
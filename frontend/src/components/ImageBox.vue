<script setup>
import { ref } from 'vue'
defineProps({ src: String, alt: String, label: String, plain: Boolean })
const failed = ref(false)
</script>

<template>
  <div class="relative overflow-hidden bg-gradient-to-br from-beige/70 to-cream">
    <img v-if="src && !failed" :src="src" :alt="alt" class="h-full w-full object-cover" loading="lazy" @error="failed = true" />
    <div v-else-if="!plain" class="flex h-full w-full items-center justify-center p-3 text-center">
      <span class="font-head text-sm font-semibold text-taupe">{{ label || alt }}</span>
    </div>
  </div>
</template>
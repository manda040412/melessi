<script setup>
defineProps({ open: Boolean, title: String, wide: Boolean })
defineEmits(['close'])
</script>

<template>
  <div v-if="open" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-brand-dark/50 p-4 sm:p-8" @mousedown.self="$emit('close')">
    <div class="w-full rounded-2xl bg-white shadow-xl" :class="wide ? 'max-w-3xl' : 'max-w-xl'">
      <div class="flex items-center justify-between border-b border-beige px-6 py-4">
        <h2 class="font-head text-lg font-bold">{{ title }}</h2>
        <button class="rounded-full px-2 text-2xl leading-none text-taupe hover:text-brand" aria-label="Tutup" @click="$emit('close')">&times;</button>
      </div>
      <div class="p-6"><slot /></div>
    </div>
  </div>
</template>
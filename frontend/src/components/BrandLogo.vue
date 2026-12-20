<script setup>
import { computed, ref, watch } from 'vue'
import { useLogo } from './useLogo'
import { site } from '../site'

const props = defineProps({
  variant: { type: String, default: 'horizontal' }, // 'horizontal' | 'circular'
  height: { type: String, default: 'h-14' },
})

const { horizontalCandidates, circularCandidates } = useLogo()
const candidates = computed(() => (props.variant === 'circular' ? circularCandidates.value : horizontalCandidates.value))

// Coba kandidat satu per satu; kalau gagal semua baru tampil tulisan.
const index = ref(0)
watch(candidates, () => (index.value = 0))
const src = computed(() => candidates.value[index.value])
</script>

<template>
  <img v-if="src" :key="src" :src="src" alt="Melessi" :class="[height, 'w-auto object-contain']" @error="index++" />
  <span v-else class="font-brand text-2xl font-bold tracking-wide text-brand">{{ site.settings.company_name }}</span>
</template>
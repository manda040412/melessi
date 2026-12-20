<script setup>
defineProps({ title: String, subtitle: String, crumb: String })
</script>

<template>
  <section class="mx-auto max-w-7xl px-4 pt-8 md:px-6">
    <p class="text-xs text-taupe">
      <RouterLink to="/" class="hover:underline">Beranda</RouterLink>
      <template v-if="crumb"> &rsaquo; <span class="text-brand">{{ crumb }}</span></template>
    </p>
    <h1 class="page-title mt-3">{{ title }}</h1>
    <p v-if="subtitle" class="mt-2 max-w-2xl text-brand/80">{{ subtitle }}</p>
  </section>
</template>
<script setup>
import ImageBox from './ImageBox.vue'
import Icon from './Icon.vue'
defineProps({ product: Object })
</script>

<template>
  <RouterLink :to="`/produk/${product.slug}`" class="card group block overflow-hidden p-3 transition hover:-translate-y-1 hover:shadow-md">
    <ImageBox :src="product.image_url" :alt="product.name" :label="product.name" class="aspect-square rounded-xl" />
    <div class="px-1 pb-1 pt-3">
      <h3 class="text-sm font-bold leading-snug">Melessi<br />{{ product.name }}</h3>
      <p class="mt-1 text-xs text-taupe">{{ product.size }}</p>
      <span class="btn btn-primary btn-sm mt-3">Detail <Icon name="right" class="h-3.5 w-3.5" /></span>
    </div>
  </RouterLink>
</template>
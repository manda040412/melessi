<script setup>
import { computed } from 'vue'
const props = defineProps({ name: String })
const paths = {
  factory: 'M3 21V9l5 3V9l5 3V4h3v8h5v9H3zM8 21v-4M13 21v-4',
  award: 'M12 14a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM8.6 13.2 7 21l5-3 5 3-1.6-7.8M9.5 8l1.8 1.8L14.5 6.5',
  users: 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20v-1a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v1M17 11a2.5 2.5 0 1 0 0-5M21 19v-1a4 4 0 0 0-3-3.8',
  store: 'M4 9l1.5-5h13L20 9M4 9v11h16V9M4 9a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0A2.7 2.7 0 0 0 20 9M10 20v-5h4v5',
  target: 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10zM12 13a1 1 0 1 0 0-2 1 1 0 0 0 0 2z',
  flag: 'M5 21V4M5 4h12l-2.5 4L17 12H5',
  wheat: 'M12 21V9M12 9c-2.2-.8-3.2-2.8-3-5 2.2.4 3.2 2.4 3 5zM12 9c2.2-.8 3.2-2.8 3-5-2.2.4-3.2 2.4-3 5zM12 14c-2.2-.8-3.2-2.8-3-5M12 14c2.2-.8 3.2-2.8 3-5M12 19c-2.2-.8-3.2-2.8-3-5M12 19c2.2-.8 3.2-2.8 3-5',
  calendar: 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4M8 14h2M12 14h2M8 17h2',
  pin: 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
  truck: 'M2 6h11v10H2zM13 9h4l4 3v4h-8M6 19.5a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6zM17 19.5a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6z',
  search: 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM21 21l-4.3-4.3',
  down: 'M6 9l6 6 6-6',
  right: 'M9 6l6 6-6 6',
  left: 'M15 6l-6 6 6 6',
  calc: 'M6 3h12v18H6zM9 7h6M9 11h.01M12 11h.01M15 11h.01M9 15h.01M12 15h.01M15 15h.01M9 18h.01M12 18h.01M15 18h.01',
  menu: 'M4 6h16M4 12h16M4 18h16',
  close: 'M6 6l12 12M18 6L6 18',
}
const d = computed(() => paths[props.name] || '')
</script>

<template>
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path :d="d" />
  </svg>
</template>
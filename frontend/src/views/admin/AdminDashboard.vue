<script setup>
import { ref, onMounted } from 'vue'
import { api } from '../../api'
import { rupiah, fmtDateShort } from '../../utils/wa'

const data = ref(null)
const error = ref('')

onMounted(async () => {
  try { data.value = await api.get('/admin/dashboard') } catch (e) { error.value = e.message }
})

const statusLabel = { open: 'Tersedia', full: 'Penuh', closed: 'Disembunyikan' }
</script>

<template>
  <h1 class="page-title !text-2xl">Dashboard</h1>
  <p v-if="error" class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>

  <template v-if="data">
    <div class="mt-5 grid gap-4 sm:grid-cols-3">
      <RouterLink to="/admin/produk" class="card p-5 transition hover:shadow-md">
        <p class="text-sm text-taupe">Jumlah Produk</p>
        <p class="font-head text-3xl font-extrabold">{{ data.products }}</p>
        <p class="text-xs text-brand/70">{{ data.products_active }} aktif</p>
      </RouterLink>
      <RouterLink to="/admin/kelas" class="card p-5 transition hover:shadow-md">
        <p class="text-sm text-taupe">Jadwal Kelas Mendatang</p>
        <p class="font-head text-3xl font-extrabold">{{ data.classes_upcoming }}</p>
      </RouterLink>
      <RouterLink to="/admin/posting" class="card p-5 transition hover:shadow-md">
        <p class="text-sm text-taupe">Posting / Paket</p>
        <p class="font-head text-3xl font-extrabold">{{ data.posts }}</p>
      </RouterLink>
    </div>

    <div class="card mt-6 p-5">
      <div class="flex items-center justify-between">
        <h2 class="font-head text-base font-bold">Jadwal Kelas Terdekat</h2>
        <RouterLink to="/admin/kelas" class="text-sm font-semibold underline">Kelola</RouterLink>
      </div>
      <p v-if="!data.upcoming.length" class="mt-3 text-sm text-brand/80">Belum ada jadwal kelas mendatang.</p>
      <ul v-else class="mt-3 divide-y divide-beige">
        <li v-for="c in data.upcoming" :key="c.id" class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
          <div>
            <p class="font-semibold">{{ c.title }}</p>
            <p class="text-xs text-taupe">{{ fmtDateShort(c.class_date) }} &middot; {{ c.start_time }} - {{ c.end_time }}</p>
          </div>
          <div class="text-right">
            <p class="font-head font-bold text-gold">{{ rupiah(c.price) }}</p>
            <p class="text-xs text-taupe">{{ statusLabel[c.status] }}</p>
          </div>
        </li>
      </ul>
    </div>
  </template>
</template>
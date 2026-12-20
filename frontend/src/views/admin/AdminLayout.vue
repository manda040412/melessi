<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { api, auth } from '../../api'
import { loadSite } from '../../site'
import BrandLogo from '../../components/BrandLogo.vue'
import { toast } from '../../components/admin/toast'

const router = useRouter()
const user = auth.user()

const links = [
  { to: '/admin', label: 'Dashboard', exact: true },
  { to: '/admin/produk', label: 'Produk' },
  { to: '/admin/kelas', label: 'Kelas Baking' },
  { to: '/admin/posting', label: 'Posting / Paket' },
  { to: '/admin/pengiriman', label: 'Pengiriman' },
  { to: '/admin/pengaturan', label: 'Pengaturan' },
  { to: '/admin/akun', label: 'Akun Admin' },
]

onMounted(loadSite) // logo & pengaturan untuk header admin

async function logout() {
  try { await api.post('/logout') } catch { /* token mungkin sudah tidak valid */ }
  auth.clear()
  router.push({ name: 'admin-login' })
}
</script>

<template>
  <div class="min-h-screen bg-cream/60">
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-beige bg-paper px-4 py-2 md:px-6">
      <div class="flex items-center gap-4">
        <BrandLogo height="h-11" />
        <span class="hidden rounded-full bg-brand px-3 py-1 font-head text-xs font-semibold text-white sm:inline">Admin Panel</span>
      </div>
      <div class="flex items-center gap-3 text-sm">
        <a href="/" target="_blank" class="hidden underline sm:inline">Lihat website</a>
        <span class="hidden text-taupe md:inline">{{ user?.name }}</span>
        <button class="btn btn-outline btn-sm" @click="logout">Logout</button>
      </div>
    </header>

    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-6 md:flex-row md:px-6">
      <nav class="flex gap-1 overflow-x-auto md:sticky md:top-20 md:h-fit md:w-52 md:shrink-0 md:flex-col">
        <RouterLink
          v-for="l in links" :key="l.to" :to="l.to"
          class="whitespace-nowrap rounded-xl px-4 py-2.5 font-head text-sm font-medium hover:bg-beige/60"
          :exact-active-class="l.exact ? '!bg-brand !text-white' : ''"
          :active-class="l.exact ? '' : '!bg-brand !text-white'"
        >{{ l.label }}</RouterLink>
      </nav>
      <main class="min-w-0 flex-1"><RouterView /></main>
    </div>

    <div v-if="toast.text" class="fixed bottom-5 left-1/2 z-[60] -translate-x-1/2 rounded-full px-5 py-3 text-sm font-semibold text-white shadow-lg" :class="toast.type === 'ok' ? 'bg-green-700' : 'bg-red-700'">
      {{ toast.text }}
    </div>
  </div>
</template>
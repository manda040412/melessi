<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import BrandLogo from './BrandLogo.vue'
import Icon from './Icon.vue'

const router = useRouter()
const mobile = ref(false)
const searching = ref(false)
const q = ref('')

// Hanya "Kelas Baking" yang punya dropdown (tab di halaman kelas)
const nav = [
  { label: 'Beranda', to: '/' },
  { label: 'Profil Perusahaan', to: '/profil' },
  { label: 'Produk', to: '/produk' },
  { label: 'Paket & Info', to: '/posting' },
  {
    label: 'Kelas Baking', to: '/kelas-baking',
    children: [
      { label: 'Jadwal Kelas', to: '/kelas-baking?tab=jadwal' },
      { label: 'Daftar Kelas', to: '/kelas-baking?tab=daftar' },
      { label: 'Info & Ketentuan', to: '/kelas-baking?tab=info' },
    ],
  },
  { label: 'Cek Ongkir', to: '/cek-ongkir' },
  { label: 'Kontak', to: '/kontak' },
]

const isActive = (item, route) =>
  item.to === '/' ? route.path === '/' : route.path === item.to || route.path.startsWith(item.to + '/')

function submitSearch() {
  const term = q.value.trim()
  if (!term) return
  router.push({ path: '/produk', query: { q: term } })
  searching.value = false
  mobile.value = false
}
</script>

<template>
  <header class="sticky top-0 z-40 border-b border-beige/60 bg-paper/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 md:px-6">
      <RouterLink to="/" aria-label="Melessi - Beranda"><BrandLogo height="h-14" /></RouterLink>

      <!-- Desktop nav -->
      <nav class="hidden items-center gap-1 xl:flex">
        <div v-for="item in nav" :key="item.label" class="group relative">
          <RouterLink
            :to="item.to"
            class="flex items-center gap-1 rounded-full px-4 py-2 font-head text-[15px] font-medium transition hover:bg-cream"
            :class="isActive(item, $route) ? '!bg-brand !text-white' : ''"
          >
            {{ item.label }}
            <Icon v-if="item.children" name="down" class="h-3.5 w-3.5" />
          </RouterLink>
          <div v-if="item.children" class="invisible absolute left-0 top-full z-50 min-w-48 pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
            <div class="rounded-2xl border border-beige bg-white p-2 shadow-lg">
              <RouterLink v-for="c in item.children" :key="c.label" :to="c.to" class="block rounded-xl px-4 py-2 text-sm hover:bg-cream">{{ c.label }}</RouterLink>
            </div>
          </div>
        </div>
      </nav>

      <div class="flex items-center gap-2">
        <form v-if="searching" class="hidden items-center md:flex" @submit.prevent="submitSearch">
          <input v-model="q" autofocus class="input !w-52 !py-2" placeholder="Cari produk..." />
        </form>
        <button class="rounded-full p-2 hover:bg-cream" aria-label="Cari produk" @click="searching = !searching">
          <Icon :name="searching ? 'close' : 'search'" class="h-6 w-6" />
        </button>
        <button class="rounded-full p-2 hover:bg-cream xl:hidden" aria-label="Menu" @click="mobile = !mobile">
          <Icon :name="mobile ? 'close' : 'menu'" class="h-6 w-6" />
        </button>
      </div>
    </div>

    <form v-if="searching" class="border-t border-beige/60 px-4 py-3 md:hidden" @submit.prevent="submitSearch">
      <input v-model="q" class="input" placeholder="Cari produk..." />
    </form>

    <nav v-if="mobile" class="max-h-[75vh] overflow-y-auto border-t border-beige/60 bg-paper px-4 pb-4 xl:hidden">
      <template v-for="item in nav" :key="item.label">
        <RouterLink :to="item.to" class="block rounded-xl px-4 py-3 font-head text-sm font-semibold" :class="isActive(item, $route) ? 'bg-brand text-white' : ''" @click="mobile = false">{{ item.label }}</RouterLink>
        <RouterLink v-for="c in item.children || []" :key="c.label" :to="c.to" class="block rounded-xl py-2 pl-8 text-sm text-taupe" @click="mobile = false">{{ c.label }}</RouterLink>
      </template>
    </nav>
  </header>
</template>
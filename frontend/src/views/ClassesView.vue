<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../api'
import { site } from '../site'
import { waLink, rupiah, fmtDateShort, fmtDateLong } from '../utils/wa'
import PageHero from '../components/PageHero.vue'
import ImageBox from '../components/ImageBox.vue'
import Icon from '../components/Icon.vue'

const route = useRoute()
const router = useRouter()

const tabs = [{ k: 'jadwal', l: 'Jadwal Kelas' }, { k: 'daftar', l: 'Daftar Kelas' }, { k: 'info', l: 'Info & Ketentuan' }]
const tab = ref('jadwal')
watch(() => route.query.tab, (t) => (tab.value = tabs.some((x) => x.k === t) ? t : 'jadwal'), { immediate: true })
const setTab = (k) => router.replace({ query: { ...route.query, tab: k } })

const classes = ref([])
const loading = ref(true)
const now = new Date()
const year = ref(now.getFullYear())
const month = ref(now.getMonth())
const selected = ref(null)

onMounted(async () => {
  try {
    classes.value = await api.get('/classes')
    if (classes.value.length) {
      const d = new Date(classes.value[0].class_date + 'T00:00') // kalender mulai dari kelas terdekat
      year.value = d.getFullYear()
      month.value = d.getMonth()
    }
  } catch {
    classes.value = []
  } finally {
    loading.value = false
  }
})

const pad = (n) => String(n).padStart(2, '0')
const monthPrefix = computed(() => `${year.value}-${pad(month.value + 1)}`)
const monthLabel = computed(() => new Date(year.value, month.value, 1).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }))

const monthClasses = computed(() => classes.value.filter((c) => c.class_date.startsWith(monthPrefix.value)))
const shown = computed(() => (selected.value ? monthClasses.value.filter((c) => c.class_date === selected.value) : monthClasses.value))

const cells = computed(() => {
  const offset = (new Date(year.value, month.value, 1).getDay() + 6) % 7 // Senin = 0
  const days = new Date(year.value, month.value + 1, 0).getDate()
  const arr = Array(offset).fill(null)
  for (let d = 1; d <= days; d++) {
    const key = `${monthPrefix.value}-${pad(d)}`
    const list = classes.value.filter((c) => c.class_date === key)
    arr.push({ d, key, has: list.length > 0, open: list.some((c) => c.status === 'open') })
  }
  return arr
})

function shift(delta) {
  const d = new Date(year.value, month.value + delta, 1)
  year.value = d.getFullYear()
  month.value = d.getMonth()
  selected.value = null
}
const pick = (c) => c?.has && (selected.value = selected.value === c.key ? null : c.key)

const bookLink = (c) =>
  waLink(
    `Halo Melessi, saya ingin mendaftar kelas baking:\n` +
      `Kelas: *${c.title}*\nTanggal: ${fmtDateLong(c.class_date)}\nJam: ${c.start_time} - ${c.end_time}\nBiaya: ${rupiah(c.price)}\n\nMohon info ketersediaan dan cara konfirmasinya.`
  )
</script>

<template>
  <PageHero title="Kelas Baking" crumb="Kelas Baking" />

  <section class="mx-auto max-w-7xl px-4 py-6 md:px-6">
    <div class="mb-6 grid grid-cols-3 gap-2 rounded-full border border-beige bg-white p-1">
      <button
        v-for="t in tabs" :key="t.k" @click="setTab(t.k)"
        class="rounded-full px-3 py-2 font-head text-xs font-semibold transition sm:text-sm"
        :class="tab === t.k ? 'bg-brand text-white' : 'hover:bg-cream'"
      >{{ t.l }}</button>
    </div>

    <!-- JADWAL -->
    <div v-if="tab === 'jadwal'" class="grid gap-6 lg:grid-cols-[340px_1fr]">
      <div class="card h-fit p-5">
        <div class="mb-3 flex items-center justify-between">
          <h2 class="font-head text-sm font-bold capitalize">{{ monthLabel }}</h2>
          <div class="flex gap-1">
            <button class="rounded-full p-1.5 hover:bg-cream" aria-label="Bulan sebelumnya" @click="shift(-1)"><Icon name="left" class="h-4 w-4" /></button>
            <button class="rounded-full p-1.5 hover:bg-cream" aria-label="Bulan berikutnya" @click="shift(1)"><Icon name="right" class="h-4 w-4" /></button>
          </div>
        </div>
        <div class="grid grid-cols-7 gap-y-1 text-center text-xs">
          <span v-for="h in ['Sen','Sel','Rab','Kam','Jum','Sab','Min']" :key="h" class="py-1 font-head font-semibold text-taupe">{{ h }}</span>
          <template v-for="(c, i) in cells" :key="i">
            <span v-if="!c"></span>
            <button
              v-else :disabled="!c.has" @click="pick(c)"
              class="mx-auto flex h-9 w-9 items-center justify-center rounded-full text-sm transition"
              :class="[
                selected === c.key ? 'bg-brand-dark font-bold text-white ring-2 ring-gold' :
                c.has && c.open ? 'bg-brand font-bold text-white hover:bg-brand-dark' :
                c.has ? 'bg-beige text-taupe' : 'cursor-default',
              ]"
            >{{ c.d }}</button>
          </template>
        </div>
        <p class="mt-4 text-xs text-taupe">Tanggal berwarna = ada kelas. Klik tanggal untuk memfilter.</p>
      </div>

      <div class="space-y-3">
        <div v-if="selected" class="text-right">
          <button class="text-sm font-semibold underline" @click="selected = null">Tampilkan semua di bulan ini</button>
        </div>
        <p v-if="!loading && !shown.length" class="card p-6 text-brand/80">Belum ada jadwal kelas di bulan ini. Coba bulan lain atau hubungi kami via WhatsApp.</p>
        <article v-for="c in shown" :key="c.id" class="card flex items-center gap-4 p-3">
          <ImageBox :src="c.image_url" :alt="c.title" plain class="h-20 w-20 shrink-0 rounded-xl" />
          <div class="min-w-0 flex-1">
            <h3 class="font-head text-sm font-bold">{{ c.title }}</h3>
            <p class="text-xs text-brand/80">{{ fmtDateShort(c.class_date) }}</p>
            <p class="text-xs text-brand/80">{{ c.start_time }} - {{ c.end_time }}</p>
            <p class="mt-1 font-head text-sm font-bold text-gold">{{ rupiah(c.price) }}</p>
          </div>
          <a v-if="c.status === 'open'" :href="bookLink(c)" target="_blank" rel="noopener" class="btn btn-primary btn-sm shrink-0">Daftar <Icon name="right" class="h-3.5 w-3.5" /></a>
          <span v-else class="shrink-0 rounded-full bg-beige px-3 py-1.5 font-head text-xs font-semibold text-taupe">Penuh</span>
        </article>
      </div>
    </div>

    <!-- DAFTAR KELAS -->
    <div v-else-if="tab === 'daftar'" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      <p v-if="!loading && !classes.length" class="card p-6 text-brand/80 md:col-span-2 lg:col-span-3">Belum ada kelas terjadwal.</p>
      <article v-for="c in classes" :key="c.id" class="card flex flex-col overflow-hidden">
        <ImageBox :src="c.image_url" :alt="c.title" :label="c.title" class="aspect-[16/9]" />
        <div class="flex flex-1 flex-col p-5">
          <h3 class="font-head text-lg font-bold">{{ c.title }}</h3>
          <p class="mt-1 text-xs text-taupe">{{ fmtDateShort(c.class_date) }} &middot; {{ c.start_time }} - {{ c.end_time }}</p>
          <p class="mt-2 text-sm text-brand/90">{{ c.description }}</p>
          <template v-if="c.includes?.length">
            <p class="mt-3 font-head text-xs font-bold uppercase text-gold">Sudah termasuk</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-5 text-sm text-brand/90">
              <li v-for="it in c.includes" :key="it">{{ it }}</li>
            </ul>
          </template>
          <div class="mt-auto flex items-center justify-between pt-4">
            <span class="font-head text-lg font-bold text-gold">{{ rupiah(c.price) }}</span>
            <a v-if="c.status === 'open'" :href="bookLink(c)" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Daftar <Icon name="right" class="h-3.5 w-3.5" /></a>
            <span v-else class="rounded-full bg-beige px-3 py-1.5 font-head text-xs font-semibold text-taupe">Penuh</span>
          </div>
        </div>
      </article>
    </div>

    <!-- INFO -->
    <div v-else class="card max-w-3xl p-6">
      <h2 class="font-head text-lg font-bold">Info & Ketentuan</h2>
      <ul v-if="site.settings.class_info?.length" class="mt-3 list-disc space-y-2 pl-5 text-sm text-brand/90">
        <li v-for="i in site.settings.class_info" :key="i">{{ i }}</li>
      </ul>
      <p v-else class="mt-3 text-sm text-brand/80">Hubungi kami via WhatsApp untuk info dan ketentuan kelas.</p>
    </div>
  </section>
</template>
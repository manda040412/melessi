<script setup>
import { ref, computed } from 'vue'
import { site } from '../site'
import { geocode, routeDistanceKm, storePoint, calcQuote, discountTiers } from '../utils/shipping'
import { waLink, rupiah } from '../utils/wa'
import PageHero from '../components/PageHero.vue'
import Icon from '../components/Icon.vue'

const address = ref('')
const purchase = ref('')
const manualKm = ref('')
const distanceKm = ref(null)
const loading = ref(false)
const error = ref('')
const manualMode = ref(false)

const s = computed(() => site.settings)
const purchaseNum = computed(() => Number(String(purchase.value).replace(/\D/g, '')) || 0)
const purchaseDisplay = computed({
  get: () => (purchaseNum.value ? purchaseNum.value.toLocaleString('id-ID') : ''),
  set: (v) => (purchase.value = v),
})
const quote = computed(() => (distanceKm.value ? calcQuote(distanceKm.value, purchaseNum.value) : null))

async function hitung() {
  error.value = ''
  distanceKm.value = null
  if (manualMode.value) {
    const km = parseFloat(String(manualKm.value).replace(',', '.'))
    if (!km || km <= 0) return (error.value = 'Masukkan jarak dalam km.')
    distanceKm.value = km
    return
  }
  if (address.value.trim().length < 5) return (error.value = 'Masukkan alamat tujuan yang lengkap.')
  loading.value = true
  try {
    const dest = await geocode(address.value.trim())
    distanceKm.value = await routeDistanceKm(storePoint(), dest)
  } catch {
    error.value = 'Alamat tidak ditemukan / layanan peta sedang bermasalah. Coba tambahkan kecamatan & kota, atau isi jarak manual.'
  } finally {
    loading.value = false
  }
}
function toggleManual() {
  manualMode.value = !manualMode.value
  error.value = ''
  distanceKm.value = null
}

const waText = computed(() => {
  const q = quote.value
  if (!q) return ''
  return (
    `Halo Melessi, saya ingin konfirmasi ongkir.\n\n` +
    `Alamat tujuan: ${manualMode.value ? '(jarak diisi manual)' : address.value}\n` +
    `Asal: ${s.value.store_address}\n` +
    `Jarak: ${q.km} km\n` +
    `Nominal belanja: ${rupiah(purchaseNum.value)}\n` +
    `Ongkir: ${rupiah(q.fee)}\n` +
    `Diskon ongkir: ${rupiah(q.discount)}\n` +
    `*Estimasi ongkir: ${rupiah(q.total)}*\n\nMohon dicek kembali ya.`
  )
})
</script>

<template>
  <PageHero title="Cek Ongkir & Estimasi Biaya" crumb="Cek Ongkir" subtitle="Hitung jarak dan estimasi biaya pengiriman dari toko kami." />

  <section class="mx-auto grid max-w-5xl gap-5 px-4 py-6 md:grid-cols-[1.3fr_1fr] md:px-6">
    <form class="card space-y-4 p-5" @submit.prevent="hitung">
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Lokasi Toko (Pengirim)</label>
        <div class="relative">
          <input class="input bg-cream pr-10" :value="s.store_address" disabled />
          <Icon name="pin" class="absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-taupe" />
        </div>
      </div>

      <div v-if="!manualMode">
        <label class="mb-1 block font-head text-xs font-bold">Alamat Tujuan (Penerima)</label>
        <div class="relative">
          <input v-model="address" class="input pr-10" placeholder="Contoh: Gading Serpong, Tangerang" />
          <Icon name="pin" class="absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-taupe" />
        </div>
      </div>
      <div v-else>
        <label class="mb-1 block font-head text-xs font-bold">Jarak (km)</label>
        <input v-model="manualKm" inputmode="decimal" class="input" placeholder="Contoh: 12,3" />
      </div>

      <div>
        <label class="mb-1 block font-head text-xs font-bold">Nominal Belanja (Rp)</label>
        <input v-model="purchaseDisplay" inputmode="numeric" class="input" placeholder="Contoh: 500.000" />
      </div>

      <p v-if="error" class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>

      <button type="submit" class="btn btn-primary w-full" :disabled="loading">
        <Icon name="calc" class="h-5 w-5" /> {{ loading ? 'Menghitung...' : 'Hitung Ongkir' }}
      </button>
      <button type="button" class="w-full text-center text-xs font-semibold underline" @click="toggleManual">
        {{ manualMode ? 'Hitung dari alamat' : 'Isi jarak manual' }}
      </button>
    </form>

    <div class="card p-5">
      <div class="flex items-center gap-2">
        <Icon name="truck" class="h-7 w-7 text-brand" />
        <h2 class="font-head text-base font-bold">Hasil Estimasi</h2>
      </div>
      <template v-if="quote">
        <dl class="mt-4 space-y-3 text-sm">
          <div class="flex justify-between"><dt>Jarak</dt><dd class="font-head font-bold">{{ quote.km }} km</dd></div>
          <div class="flex justify-between"><dt>Ongkir</dt><dd class="font-head font-bold">{{ rupiah(quote.fee) }}</dd></div>
          <div class="flex justify-between"><dt>Diskon ongkir</dt><dd class="font-head font-bold text-green-700">- {{ rupiah(quote.discount) }}</dd></div>
          <div class="flex justify-between border-t border-beige pt-3"><dt>Estimasi Biaya</dt><dd class="font-head text-lg font-extrabold text-gold">{{ rupiah(quote.total) }}</dd></div>
        </dl>
        <a :href="waLink(waText)" target="_blank" rel="noopener" class="btn btn-wa mt-5 w-full">Konfirmasi via WhatsApp</a>
      </template>
      <p v-else class="mt-4 text-sm text-brand/80">Isi alamat tujuan dan nominal belanja, lalu klik Hitung Ongkir.</p>
      <p class="mt-4 text-[11px] leading-snug text-taupe">*Estimasi biaya dapat berbeda sesuai kurir, berat, dan layanan yang dipilih.</p>
    </div>
  </section>

  <section class="mx-auto grid max-w-5xl gap-5 px-4 pb-4 text-sm md:grid-cols-2 md:px-6">
    <div class="card p-5">
      <h3 class="font-head font-bold">Ketentuan Tarif</h3>
      <ul class="mt-2 list-disc space-y-1 pl-5 text-brand/90">
        <li>1 - {{ s.shipping_first_tier_km }} km: {{ rupiah(s.shipping_first_tier_fee) }}</li>
        <li>{{ s.shipping_first_tier_km + 1 }} - {{ s.shipping_first_tier_km + s.shipping_step_km }} km: {{ rupiah(s.shipping_first_tier_fee + s.shipping_step_fee) }}</li>
        <li>Setiap kelipatan {{ s.shipping_step_km }} km berikutnya: + {{ rupiah(s.shipping_step_fee) }}</li>
      </ul>
    </div>
    <div class="card p-5">
      <h3 class="font-head font-bold">Diskon Ongkir</h3>
      <ul class="mt-2 list-disc space-y-1 pl-5 text-brand/90">
        <li v-for="d in [...discountTiers()].reverse()" :key="d.min_purchase">Belanja {{ rupiah(d.min_purchase) }}: diskon {{ rupiah(d.discount) }}</li>
      </ul>
    </div>
  </section>
</template>
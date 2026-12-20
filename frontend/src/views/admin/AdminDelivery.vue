<script setup>
import { ref, reactive, onMounted } from 'vue'
import { api } from '../../api'
import { refreshSettings } from '../../site'
import { notify } from '../../components/admin/toast'
import { rupiah } from '../../utils/wa'

const loading = ref(true)
const saving = ref(false)
const form = reactive({
  store_name: '', store_city: '', store_address: '', maps_url: '', store_lat: 0, store_lng: 0,
  shipping_first_tier_km: 5, shipping_first_tier_fee: 5000, shipping_step_km: 5, shipping_step_fee: 5000,
  shipping_discounts: [],
})

onMounted(async () => {
  try {
    const s = await api.get('/admin/settings')
    for (const k of Object.keys(form)) form[k] = s[k] ?? form[k]
    form.shipping_discounts = (s.shipping_discounts || []).map((d) => ({ ...d }))
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    loading.value = false
  }
})

const addTier = () => form.shipping_discounts.push({ min_purchase: 0, discount: 0 })
const removeTier = (i) => form.shipping_discounts.splice(i, 1)

async function save() {
  saving.value = true
  try {
    await api.put('/admin/settings', {
      ...form,
      store_lat: Number(form.store_lat),
      store_lng: Number(form.store_lng),
      shipping_discounts: form.shipping_discounts.map((d) => ({ min_purchase: Number(d.min_purchase) || 0, discount: Number(d.discount) || 0 })),
    })
    await refreshSettings()
    notify('Pengaturan pengiriman tersimpan.')
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <h1 class="page-title !text-2xl">Pengiriman</h1>
  <p class="mt-2 text-sm text-taupe">Lokasi awal pengiriman, tarif dasar, tarif per jarak, dan diskon ongkir. Dipakai oleh halaman Cek Ongkir.</p>

  <form v-if="!loading" class="mt-5 space-y-5" @submit.prevent="save">
    <section class="card space-y-4 p-5">
      <h2 class="font-head text-base font-bold">Lokasi Awal Pengiriman (Toko)</h2>
      <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="mb-1 block font-head text-xs font-bold">Nama Toko</label><input v-model="form.store_name" class="input" /></div>
        <div><label class="mb-1 block font-head text-xs font-bold">Kota</label><input v-model="form.store_city" class="input" /></div>
      </div>
      <div><label class="mb-1 block font-head text-xs font-bold">Alamat (tampil di halaman Cek Ongkir)</label><input v-model="form.store_address" class="input" /></div>
      <div><label class="mb-1 block font-head text-xs font-bold">Link Google Maps</label><input v-model="form.maps_url" class="input" /></div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="mb-1 block font-head text-xs font-bold">Latitude</label><input v-model="form.store_lat" type="number" step="any" class="input" /></div>
        <div><label class="mb-1 block font-head text-xs font-bold">Longitude</label><input v-model="form.store_lng" type="number" step="any" class="input" /></div>
      </div>
      <p class="text-xs text-taupe">Koordinat dipakai untuk menghitung jarak. Cara ambil: buka lokasi toko di Google Maps, klik kanan pada pin, klik angka koordinat (otomatis tersalin), tempel di sini (angka pertama = latitude, kedua = longitude).</p>
    </section>

    <section class="card space-y-4 p-5">
      <h2 class="font-head text-base font-bold">Tarif Ongkir</h2>
      <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="mb-1 block font-head text-xs font-bold">Tarif dasar berlaku sampai (km)</label><input v-model.number="form.shipping_first_tier_km" type="number" min="1" class="input" /></div>
        <div><label class="mb-1 block font-head text-xs font-bold">Tarif dasar (Rp)</label><input v-model.number="form.shipping_first_tier_fee" type="number" min="0" step="500" class="input" /></div>
        <div><label class="mb-1 block font-head text-xs font-bold">Kelipatan jarak (km)</label><input v-model.number="form.shipping_step_km" type="number" min="1" class="input" /></div>
        <div><label class="mb-1 block font-head text-xs font-bold">Tambahan per kelipatan (Rp)</label><input v-model.number="form.shipping_step_fee" type="number" min="0" step="500" class="input" /></div>
      </div>
      <p class="text-xs text-taupe">
        Contoh sekarang: 1-{{ form.shipping_first_tier_km }} km = {{ rupiah(form.shipping_first_tier_fee) }};
        {{ form.shipping_first_tier_km + 1 }}-{{ form.shipping_first_tier_km + form.shipping_step_km }} km = {{ rupiah(form.shipping_first_tier_fee + form.shipping_step_fee) }};
        lalu +{{ rupiah(form.shipping_step_fee) }} setiap {{ form.shipping_step_km }} km. Jarak dibulatkan ke atas.
      </p>
    </section>

    <section class="card space-y-3 p-5">
      <div class="flex items-center justify-between">
        <h2 class="font-head text-base font-bold">Diskon Ongkir (berdasarkan nominal belanja)</h2>
        <button type="button" class="btn btn-outline btn-sm" @click="addTier">+ Tambah</button>
      </div>
      <div v-for="(d, i) in form.shipping_discounts" :key="i" class="flex flex-wrap items-end gap-3">
        <div class="min-w-40 flex-1"><label class="mb-1 block font-head text-xs font-bold">Belanja minimal (Rp)</label><input v-model.number="d.min_purchase" type="number" min="0" step="10000" class="input" /></div>
        <div class="min-w-40 flex-1"><label class="mb-1 block font-head text-xs font-bold">Diskon ongkir (Rp)</label><input v-model.number="d.discount" type="number" min="0" step="500" class="input" /></div>
        <button type="button" class="pb-3 text-sm font-semibold text-red-700 underline" @click="removeTier(i)">Hapus</button>
      </div>
      <p v-if="!form.shipping_discounts.length" class="text-sm text-taupe">Belum ada diskon ongkir.</p>
    </section>

    <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan Pengaturan Pengiriman' }}</button>
  </form>
</template>
<script setup>
import { ref, reactive, onMounted } from 'vue'
import { api } from '../../api'
import { refreshSettings } from '../../site'
import ImagePicker from '../../components/admin/ImagePicker.vue'
import { notify } from '../../components/admin/toast'

const loading = ref(true)
const saving = ref(false)
const images = ref({})
const form = reactive({
  wa_number: '', email: '', instagram: '', tiktok: '', shopee: '',
  company_name: '', tagline: '', intro: '', about_text: '', vision: '', mission: '', values: '',
  class_info_text: '',
})

const slots = [
  { key: 'logo_horizontal', label: 'Logo Horizontal (header & footer)', hint: 'PNG transparan disarankan' },
  { key: 'logo_circular', label: 'Logo Bulat (profil & kontak)' },
  { key: 'favicon', label: 'Favicon (ikon tab browser)', hint: 'Persegi, mis. 128x128' },
  { key: 'hero_image', label: 'Foto Hero Beranda', hint: 'Lebar, min. 1600px' },
  { key: 'card_toko', label: 'Foto kartu "Kunjungi Toko"' },
  { key: 'card_produk', label: 'Foto kartu "Produk"' },
  { key: 'card_kelas', label: 'Foto kartu "Kelas Baking"' },
  { key: 'card_ongkir', label: 'Foto kartu "Cek Ongkir"' },
  { key: 'company_image', label: 'Foto Profil Perusahaan' },
]

function fill(s) {
  for (const k of ['wa_number', 'email', 'instagram', 'tiktok', 'shopee', 'company_name', 'tagline', 'intro', 'about_text', 'vision', 'mission', 'values']) form[k] = s[k] ?? ''
  form.class_info_text = (s.class_info || []).join('\n')
  images.value = s.images || {}
}

onMounted(async () => {
  try { fill(await api.get('/admin/settings')) } catch (e) { notify(e.message, 'err') } finally { loading.value = false }
})

async function save() {
  saving.value = true
  try {
    const { class_info_text, ...rest } = form
    fill(await api.put('/admin/settings', { ...rest, class_info: class_info_text.split(/\r?\n/).map((l) => l.trim()).filter(Boolean) }))
    await refreshSettings()
    notify('Pengaturan tersimpan.')
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    saving.value = false
  }
}

// Gambar langsung diupload begitu dipilih / dihapus
async function upload(key, file) {
  if (!file) return
  const fd = new FormData()
  fd.append('key', key)
  fd.append('image', file)
  try {
    const s = await api.post('/admin/settings/image', fd)
    images.value = s.images
    await refreshSettings()
    notify('Gambar tersimpan.')
  } catch (e) { notify(e.message, 'err') }
}
async function removeImg(key) {
  try {
    const s = await api.del(`/admin/settings/image/${key}`)
    images.value = s.images
    await refreshSettings()
    notify('Gambar dihapus.')
  } catch (e) { notify(e.message, 'err') }
}
</script>

<template>
  <h1 class="page-title !text-2xl">Pengaturan Website</h1>

  <div v-if="!loading" class="mt-5 space-y-5">
    <!-- Logo & foto -->
    <section class="card p-5">
      <h2 class="font-head text-base font-bold">Logo & Foto</h2>
      <p class="mt-1 text-xs text-taupe">Gambar langsung tersimpan begitu dipilih. JPG/PNG/WebP, maks 5 MB.</p>
      <div class="mt-4 grid gap-5 md:grid-cols-2">
        <ImagePicker
          v-for="s in slots" :key="s.key + (images[s.key] || '')"
          :label="s.label" :hint="s.hint" :url="images[s.key]"
          @pick="upload(s.key, $event)" @remove="removeImg(s.key)"
        />
      </div>
    </section>

    <form class="space-y-5" @submit.prevent="save">
      <section class="card space-y-4 p-5">
        <h2 class="font-head text-base font-bold">WhatsApp & Kontak</h2>
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Nomor WhatsApp</label>
          <input v-model="form.wa_number" class="input" placeholder="+62 821-7563-7788" />
          <p class="mt-1 text-xs text-taupe">Dipakai untuk semua tombol WhatsApp (tanya produk, daftar kelas, konfirmasi ongkir).</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div><label class="mb-1 block font-head text-xs font-bold">Email</label><input v-model="form.email" type="email" class="input" /></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
          <div><label class="mb-1 block font-head text-xs font-bold">Link Instagram</label><input v-model="form.instagram" class="input" placeholder="https://instagram.com/..." /></div>
          <div><label class="mb-1 block font-head text-xs font-bold">Link TikTok</label><input v-model="form.tiktok" class="input" placeholder="https://tiktok.com/@..." /></div>
          <div><label class="mb-1 block font-head text-xs font-bold">Link Shopee</label><input v-model="form.shopee" class="input" placeholder="https://shopee.co.id/..." /></div>
        </div>
      </section>

      <section class="card space-y-4 p-5">
        <h2 class="font-head text-base font-bold">Informasi Perusahaan</h2>
        <div class="grid gap-4 sm:grid-cols-2">
          <div><label class="mb-1 block font-head text-xs font-bold">Nama</label><input v-model="form.company_name" class="input" /></div>
          <div><label class="mb-1 block font-head text-xs font-bold">Tagline</label><input v-model="form.tagline" class="input" /></div>
        </div>
        <div><label class="mb-1 block font-head text-xs font-bold">Kalimat pembuka (hero & footer)</label><textarea v-model="form.intro" rows="2" class="input"></textarea></div>
        <div><label class="mb-1 block font-head text-xs font-bold">Tentang Melessi</label><textarea v-model="form.about_text" rows="4" class="input"></textarea></div>
        <div class="grid gap-4 sm:grid-cols-3">
          <div><label class="mb-1 block font-head text-xs font-bold">Visi</label><textarea v-model="form.vision" rows="3" class="input"></textarea></div>
          <div><label class="mb-1 block font-head text-xs font-bold">Misi</label><textarea v-model="form.mission" rows="3" class="input"></textarea></div>
          <div><label class="mb-1 block font-head text-xs font-bold">Nilai Kami</label><textarea v-model="form.values" rows="3" class="input"></textarea></div>
        </div>
      </section>

      <section class="card space-y-3 p-5">
        <h2 class="font-head text-base font-bold">Info & Ketentuan Kelas Baking</h2>
        <textarea v-model="form.class_info_text" rows="6" class="input" placeholder="Satu baris = satu poin"></textarea>
      </section>

      <p class="text-xs text-taupe">Toko First & First, link Maps, dan tarif ongkir diatur di menu <RouterLink to="/admin/pengiriman" class="underline">Pengiriman</RouterLink>.</p>
      <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan Pengaturan' }}</button>
    </form>
  </div>
</template>
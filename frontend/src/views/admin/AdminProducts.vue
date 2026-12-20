<script setup>
import { ref, reactive, onMounted } from 'vue'
import { api, buildForm } from '../../api'
import { loadSite } from '../../site'
import Modal from '../../components/admin/Modal.vue'
import ImagePicker from '../../components/admin/ImagePicker.vue'
import { notify } from '../../components/admin/toast'

const products = ref([])
const categories = ref([])
const loading = ref(true)

// form produk
const open = ref(false)
const editing = ref(null) // null = produk baru
const saving = ref(false)
const form = reactive({ name: '', category_id: '', size: '', description: '', is_featured: false, is_active: true, sort_order: 0 })
const file = ref(null)
const removeImage = ref(false)
const currentUrl = ref(null)

// kategori
const catOpen = ref(false)
const newCat = ref('')

async function load() {
  loading.value = true
  try {
    ;[products.value, categories.value] = await Promise.all([api.get('/admin/products'), api.get('/admin/categories')])
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    loading.value = false
  }
}
onMounted(load)

function openForm(p = null) {
  editing.value = p
  Object.assign(form, p
    ? { name: p.name, category_id: p.category_id ?? '', size: p.size ?? '', description: p.description ?? '', is_featured: p.is_featured, is_active: p.is_active, sort_order: p.sort_order }
    : { name: '', category_id: '', size: '', description: '', is_featured: false, is_active: true, sort_order: 0 })
  file.value = null
  removeImage.value = false
  currentUrl.value = p?.image_url ?? null
  open.value = true
}

async function save() {
  saving.value = true
  try {
    const fd = buildForm({ ...form, category_id: form.category_id || null }, {
      file: file.value, removeImage: removeImage.value, method: editing.value ? 'PUT' : null,
    })
    if (editing.value) await api.post(`/admin/products/${editing.value.id}`, fd)
    else await api.post('/admin/products', fd)
    notify('Produk tersimpan.')
    open.value = false
    await load()
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    saving.value = false
  }
}

async function remove(p) {
  if (!confirm(`Hapus produk "${p.name}"?`)) return
  try {
    await api.del(`/admin/products/${p.id}`)
    notify('Produk dihapus.')
    await load()
  } catch (e) {
    notify(e.message, 'err')
  }
}

async function addCategory() {
  if (!newCat.value.trim()) return
  try {
    await api.post('/admin/categories', { name: newCat.value.trim() })
    newCat.value = ''
    await Promise.all([load(), loadSite()])
  } catch (e) { notify(e.message, 'err') }
}
async function renameCategory(c) {
  try {
    await api.put(`/admin/categories/${c.id}`, { name: c.name, sort_order: c.sort_order })
    notify('Kategori tersimpan.')
    await loadSite()
  } catch (e) { notify(e.message, 'err') }
}
async function removeCategory(c) {
  if (!confirm(`Hapus kategori "${c.name}"? Produk di dalamnya menjadi tanpa kategori.`)) return
  try {
    await api.del(`/admin/categories/${c.id}`)
    await Promise.all([load(), loadSite()])
  } catch (e) { notify(e.message, 'err') }
}
</script>

<template>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="page-title !text-2xl">Produk</h1>
    <div class="flex gap-2">
      <button class="btn btn-outline btn-sm" @click="catOpen = true">Kelola Kategori</button>
      <button class="btn btn-primary btn-sm" @click="openForm()">+ Tambah Produk</button>
    </div>
  </div>

  <div class="card mt-5 overflow-x-auto">
    <table class="w-full min-w-[640px] text-left text-sm">
      <thead class="border-b border-beige bg-cream/60 font-head text-xs uppercase text-taupe">
        <tr><th class="p-3">Foto</th><th class="p-3">Nama</th><th class="p-3">Kategori</th><th class="p-3">Ukuran</th><th class="p-3">Status</th><th class="p-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-beige">
        <tr v-for="p in products" :key="p.id">
          <td class="p-3">
            <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg bg-cream">
              <img v-if="p.image_url" :src="p.image_url" alt="" class="h-full w-full object-cover" />
            </div>
          </td>
          <td class="p-3 font-semibold">{{ p.name }}<span v-if="p.is_featured" class="ml-2 rounded-full bg-gold/20 px-2 py-0.5 text-[10px] text-gold">Unggulan</span></td>
          <td class="p-3">{{ p.category?.name || '-' }}</td>
          <td class="p-3">{{ p.size || '-' }}</td>
          <td class="p-3"><span :class="p.is_active ? 'text-green-700' : 'text-taupe'">{{ p.is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
          <td class="space-x-3 p-3 text-right">
            <button class="font-semibold underline" @click="openForm(p)">Edit</button>
            <button class="font-semibold text-red-700 underline" @click="remove(p)">Hapus</button>
          </td>
        </tr>
        <tr v-if="!loading && !products.length"><td colspan="6" class="p-6 text-center text-taupe">Belum ada produk.</td></tr>
      </tbody>
    </table>
  </div>

  <!-- FORM PRODUK -->
  <Modal :open="open" :title="editing ? 'Edit Produk' : 'Tambah Produk'" @close="open = false">
    <form class="space-y-4" @submit.prevent="save">
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Nama Produk *</label>
        <input v-model="form.name" required class="input" placeholder="Contoh: Premix Cake" />
      </div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Kategori</label>
          <select v-model="form.category_id" class="input">
            <option value="">- Tanpa kategori -</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Ukuran</label>
          <input v-model="form.size" class="input" placeholder="Contoh: 1 kg / 60 ml" />
        </div>
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Deskripsi</label>
        <textarea v-model="form.description" rows="4" class="input"></textarea>
      </div>
      <ImagePicker :key="editing?.id ?? 'new'" label="Foto Produk" hint="JPG/PNG/WebP, maks 4 MB" :url="currentUrl" @pick="file = $event" @remove="removeImage = true" />
      <div class="flex flex-wrap items-center gap-6">
        <label class="flex items-center gap-2 text-sm"><input v-model="form.is_featured" type="checkbox" /> Tampilkan di Beranda (unggulan)</label>
        <label class="flex items-center gap-2 text-sm"><input v-model="form.is_active" type="checkbox" /> Aktif (tampil di website)</label>
        <label class="flex items-center gap-2 text-sm">Urutan <input v-model.number="form.sort_order" type="number" min="0" class="input !w-20 !py-1" /></label>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" class="btn btn-outline btn-sm" @click="open = false">Batal</button>
        <button class="btn btn-primary btn-sm" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
      </div>
    </form>
  </Modal>

  <!-- KATEGORI -->
  <Modal :open="catOpen" title="Kelola Kategori" @close="catOpen = false">
    <ul class="space-y-2">
      <li v-for="c in categories" :key="c.id" class="flex items-center gap-2">
        <input v-model="c.name" class="input !py-2" @keyup.enter="renameCategory(c)" />
        <span class="w-16 shrink-0 text-center text-xs text-taupe">{{ c.products_count }} produk</span>
        <button class="btn btn-outline btn-sm" @click="renameCategory(c)">Simpan</button>
        <button class="text-sm font-semibold text-red-700 underline" @click="removeCategory(c)">Hapus</button>
      </li>
    </ul>
    <form class="mt-4 flex gap-2" @submit.prevent="addCategory">
      <input v-model="newCat" class="input !py-2" placeholder="Nama kategori baru" />
      <button class="btn btn-primary btn-sm">Tambah</button>
    </form>
  </Modal>
</template>
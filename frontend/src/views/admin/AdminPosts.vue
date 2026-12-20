<script setup>
import { ref, reactive, onMounted } from 'vue'
import { api, buildForm } from '../../api'
import Modal from '../../components/admin/Modal.vue'
import ImagePicker from '../../components/admin/ImagePicker.vue'
import { notify } from '../../components/admin/toast'

const posts = ref([])
const loading = ref(true)
const open = ref(false)
const editing = ref(null)
const saving = ref(false)
const today = () => new Date().toISOString().slice(0, 10)
const empty = () => ({ type: 'paket', title: '', excerpt: '', body: '', items_text: '', published_at: today(), is_published: true })
const form = reactive(empty())
const file = ref(null)
const removeImage = ref(false)
const currentUrl = ref(null)

async function load() {
  loading.value = true
  try { posts.value = await api.get('/admin/posts') } catch (e) { notify(e.message, 'err') } finally { loading.value = false }
}
onMounted(load)

function openForm(p = null) {
  editing.value = p
  Object.assign(form, p
    ? { type: p.type, title: p.title, excerpt: p.excerpt ?? '', body: p.body ?? '', items_text: (p.items || []).join('\n'), published_at: p.published_at ?? today(), is_published: p.is_published }
    : empty())
  file.value = null
  removeImage.value = false
  currentUrl.value = p?.image_url ?? null
  open.value = true
}

async function save() {
  saving.value = true
  try {
    const fd = buildForm({ ...form }, { file: file.value, removeImage: removeImage.value, method: editing.value ? 'PUT' : null })
    if (editing.value) await api.post(`/admin/posts/${editing.value.id}`, fd)
    else await api.post('/admin/posts', fd)
    notify('Posting tersimpan.')
    open.value = false
    await load()
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    saving.value = false
  }
}

async function remove(p) {
  if (!confirm(`Hapus posting "${p.title}"?`)) return
  try { await api.del(`/admin/posts/${p.id}`); notify('Posting dihapus.'); await load() } catch (e) { notify(e.message, 'err') }
}
</script>

<template>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="page-title !text-2xl">Posting / Paket</h1>
    <button class="btn btn-primary btn-sm" @click="openForm()">+ Tambah Posting</button>
  </div>
  <p class="mt-2 text-sm text-taupe">Untuk paket bundling (mis. Trial Kit), promo, dan info/tips. Tampil di halaman Paket & Info.</p>

  <div class="card mt-5 overflow-x-auto">
    <table class="w-full min-w-[640px] text-left text-sm">
      <thead class="border-b border-beige bg-cream/60 font-head text-xs uppercase text-taupe">
        <tr><th class="p-3">Judul</th><th class="p-3">Jenis</th><th class="p-3">Tanggal</th><th class="p-3">Status</th><th class="p-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-beige">
        <tr v-for="p in posts" :key="p.id">
          <td class="p-3 font-semibold">{{ p.title }}</td>
          <td class="p-3">{{ p.type === 'paket' ? 'Paket' : 'Info' }}</td>
          <td class="p-3">{{ p.published_at }}</td>
          <td class="p-3"><span :class="p.is_published ? 'text-green-700' : 'text-taupe'">{{ p.is_published ? 'Terbit' : 'Draft' }}</span></td>
          <td class="space-x-3 p-3 text-right">
            <button class="font-semibold underline" @click="openForm(p)">Edit</button>
            <button class="font-semibold text-red-700 underline" @click="remove(p)">Hapus</button>
          </td>
        </tr>
        <tr v-if="!loading && !posts.length"><td colspan="5" class="p-6 text-center text-taupe">Belum ada posting.</td></tr>
      </tbody>
    </table>
  </div>

  <Modal :open="open" :title="editing ? 'Edit Posting' : 'Tambah Posting'" wide @close="open = false">
    <form class="space-y-4" @submit.prevent="save">
      <div class="grid gap-4 sm:grid-cols-[1fr_2fr]">
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Jenis</label>
          <select v-model="form.type" class="input">
            <option value="paket">Paket (ada tombol pesan WA)</option>
            <option value="info">Info / Tips</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Judul *</label>
          <input v-model="form.title" required class="input" placeholder="Contoh: Trial Kit Melessi" />
        </div>
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Ringkasan (tampil di daftar)</label>
        <input v-model="form.excerpt" class="input" maxlength="500" />
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Isi (pisahkan paragraf dengan baris kosong)</label>
        <textarea v-model="form.body" rows="6" class="input"></textarea>
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Isi paket / poin penting (satu baris = satu item)</label>
        <textarea v-model="form.items_text" rows="4" class="input" placeholder="Premix Cake 1 kg&#10;Buttercream Ready 1 kg"></textarea>
      </div>
      <ImagePicker :key="editing?.id ?? 'new'" label="Foto" hint="JPG/PNG/WebP, maks 4 MB" :url="currentUrl" @pick="file = $event" @remove="removeImage = true" />
      <div class="flex flex-wrap items-center gap-6">
        <label class="flex items-center gap-2 text-sm">Tanggal <input v-model="form.published_at" type="date" class="input !w-44 !py-1" /></label>
        <label class="flex items-center gap-2 text-sm"><input v-model="form.is_published" type="checkbox" /> Terbitkan (tampil di website)</label>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" class="btn btn-outline btn-sm" @click="open = false">Batal</button>
        <button class="btn btn-primary btn-sm" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
      </div>
    </form>
  </Modal>
</template>
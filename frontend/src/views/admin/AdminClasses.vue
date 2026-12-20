<script setup>
import { ref, reactive, onMounted } from 'vue'
import { api, buildForm } from '../../api'
import Modal from '../../components/admin/Modal.vue'
import ImagePicker from '../../components/admin/ImagePicker.vue'
import { notify } from '../../components/admin/toast'
import { rupiah, fmtDateShort } from '../../utils/wa'

const classes = ref([])
const loading = ref(true)
const open = ref(false)
const editing = ref(null)
const saving = ref(false)
const empty = () => ({ title: '', class_date: '', start_time: '09:00', end_time: '13:00', price: 0, status: 'open', description: '', includes_text: '' })
const form = reactive(empty())
const file = ref(null)
const removeImage = ref(false)
const currentUrl = ref(null)

const statusLabel = { open: 'Tersedia', full: 'Penuh', closed: 'Disembunyikan' }
const statusClass = { open: 'text-green-700', full: 'text-gold', closed: 'text-taupe' }

async function load() {
  loading.value = true
  try { classes.value = await api.get('/admin/classes') } catch (e) { notify(e.message, 'err') } finally { loading.value = false }
}
onMounted(load)

function openForm(c = null) {
  editing.value = c
  Object.assign(form, c
    ? { title: c.title, class_date: c.class_date, start_time: c.start_time, end_time: c.end_time, price: c.price, status: c.status, description: c.description ?? '', includes_text: (c.includes || []).join('\n') }
    : empty())
  file.value = null
  removeImage.value = false
  currentUrl.value = c?.image_url ?? null
  open.value = true
}

async function save() {
  saving.value = true
  try {
    const fd = buildForm({ ...form }, { file: file.value, removeImage: removeImage.value, method: editing.value ? 'PUT' : null })
    if (editing.value) await api.post(`/admin/classes/${editing.value.id}`, fd)
    else await api.post('/admin/classes', fd)
    notify('Jadwal kelas tersimpan.')
    open.value = false
    await load()
  } catch (e) {
    notify(e.message, 'err')
  } finally {
    saving.value = false
  }
}

async function remove(c) {
  if (!confirm(`Hapus kelas "${c.title}" (${c.class_date})?`)) return
  try { await api.del(`/admin/classes/${c.id}`); notify('Kelas dihapus.'); await load() } catch (e) { notify(e.message, 'err') }
}

async function setStatus(c, status) {
  try {
    await api.post(`/admin/classes/${c.id}`, buildForm({
      title: c.title, class_date: c.class_date, start_time: c.start_time, end_time: c.end_time,
      price: c.price, status, description: c.description, includes_text: (c.includes || []).join('\n'),
    }, { method: 'PUT' }))
    await load()
  } catch (e) { notify(e.message, 'err') }
}
</script>

<template>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="page-title !text-2xl">Kelas Baking</h1>
    <button class="btn btn-primary btn-sm" @click="openForm()">+ Tambah Jadwal</button>
  </div>
  <p class="mt-2 text-sm text-taupe">Kelas yang tanggalnya sudah lewat otomatis tidak tampil di website. Status "Disembunyikan" juga menyembunyikan kelas dari website.</p>

  <div class="card mt-5 overflow-x-auto">
    <table class="w-full min-w-[720px] text-left text-sm">
      <thead class="border-b border-beige bg-cream/60 font-head text-xs uppercase text-taupe">
        <tr><th class="p-3">Kelas</th><th class="p-3">Tanggal & Jam</th><th class="p-3">Biaya</th><th class="p-3">Status</th><th class="p-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-beige">
        <tr v-for="c in classes" :key="c.id">
          <td class="p-3 font-semibold">{{ c.title }}</td>
          <td class="p-3">{{ fmtDateShort(c.class_date) }}<br /><span class="text-xs text-taupe">{{ c.start_time }} - {{ c.end_time }}</span></td>
          <td class="p-3 font-head font-bold text-gold">{{ rupiah(c.price) }}</td>
          <td class="p-3">
            <select :value="c.status" class="rounded-lg border border-beige bg-white px-2 py-1 text-xs font-semibold" :class="statusClass[c.status]" @change="setStatus(c, $event.target.value)">
              <option v-for="(l, k) in statusLabel" :key="k" :value="k">{{ l }}</option>
            </select>
          </td>
          <td class="space-x-3 p-3 text-right">
            <button class="font-semibold underline" @click="openForm(c)">Edit</button>
            <button class="font-semibold text-red-700 underline" @click="remove(c)">Hapus</button>
          </td>
        </tr>
        <tr v-if="!loading && !classes.length"><td colspan="5" class="p-6 text-center text-taupe">Belum ada jadwal kelas.</td></tr>
      </tbody>
    </table>
  </div>

  <Modal :open="open" :title="editing ? 'Edit Jadwal Kelas' : 'Tambah Jadwal Kelas'" wide @close="open = false">
    <form class="space-y-4" @submit.prevent="save">
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Nama Kelas *</label>
        <input v-model="form.title" required class="input" placeholder="Contoh: Basic Cake & Sponge" />
      </div>
      <div class="grid gap-4 sm:grid-cols-3">
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Tanggal *</label>
          <input v-model="form.class_date" type="date" required class="input" />
        </div>
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Jam Mulai *</label>
          <input v-model="form.start_time" type="time" required class="input" />
        </div>
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Jam Selesai *</label>
          <input v-model="form.end_time" type="time" required class="input" />
        </div>
      </div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Biaya (Rp) *</label>
          <input v-model.number="form.price" type="number" min="0" step="1000" required class="input" />
        </div>
        <div>
          <label class="mb-1 block font-head text-xs font-bold">Status</label>
          <select v-model="form.status" class="input">
            <option v-for="(l, k) in statusLabel" :key="k" :value="k">{{ l }}</option>
          </select>
        </div>
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Deskripsi</label>
        <textarea v-model="form.description" rows="3" class="input"></textarea>
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Sudah termasuk apa saja (satu baris = satu item)</label>
        <textarea v-model="form.includes_text" rows="5" class="input" placeholder="Bahan baking selama kelas&#10;Resep lengkap&#10;Sertifikat peserta"></textarea>
      </div>
      <ImagePicker :key="editing?.id ?? 'new'" label="Foto Kelas" hint="JPG/PNG/WebP, maks 4 MB" :url="currentUrl" @pick="file = $event" @remove="removeImage = true" />
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" class="btn btn-outline btn-sm" @click="open = false">Batal</button>
        <button class="btn btn-primary btn-sm" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
      </div>
    </form>
  </Modal>
</template>
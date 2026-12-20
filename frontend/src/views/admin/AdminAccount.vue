<script setup>
import { reactive, ref } from 'vue'
import { api, auth } from '../../api'
import { notify } from '../../components/admin/toast'

const me = auth.user() || {}
const form = reactive({ name: me.name || '', email: me.email || '', current_password: '', password: '', password_confirmation: '' })
const saving = ref(false)
const error = ref('')

async function save() {
  error.value = ''
  saving.value = true
  try {
    const payload = { name: form.name, email: form.email }
    if (form.password) Object.assign(payload, { current_password: form.current_password, password: form.password, password_confirmation: form.password_confirmation })
    const user = await api.put('/admin/profile', payload)
    auth.saveUser(user)
    form.current_password = form.password = form.password_confirmation = ''
    notify('Akun tersimpan.')
  } catch (e) {
    error.value = e.message
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <h1 class="page-title !text-2xl">Akun Admin</h1>
  <form class="card mt-5 max-w-xl space-y-4 p-5" @submit.prevent="save">
    <div><label class="mb-1 block font-head text-xs font-bold">Nama</label><input v-model="form.name" required class="input" /></div>
    <div><label class="mb-1 block font-head text-xs font-bold">Email (untuk login)</label><input v-model="form.email" type="email" required class="input" /></div>
    <hr class="border-beige" />
    <p class="text-xs text-taupe">Isi bagian bawah hanya jika ingin mengganti password (minimal 8 karakter).</p>
    <div><label class="mb-1 block font-head text-xs font-bold">Password saat ini</label><input v-model="form.current_password" type="password" autocomplete="current-password" class="input" /></div>
    <div><label class="mb-1 block font-head text-xs font-bold">Password baru</label><input v-model="form.password" type="password" autocomplete="new-password" class="input" /></div>
    <div><label class="mb-1 block font-head text-xs font-bold">Ulangi password baru</label><input v-model="form.password_confirmation" type="password" autocomplete="new-password" class="input" /></div>
    <p v-if="error" class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>
    <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
  </form>
</template>
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { api, auth } from '../../api'
import BrandLogo from '../../components/BrandLogo.vue'

const router = useRouter()
const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')

async function login() {
  error.value = ''
  loading.value = true
  try {
    const res = await api.post('/login', { email: email.value, password: password.value })
    auth.save(res.token, res.user)
    router.push({ name: 'admin-dashboard' })
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-cream px-4">
    <form class="card w-full max-w-sm space-y-4 p-8 shadow-lg" @submit.prevent="login">
      <div class="flex justify-center"><BrandLogo height="h-16" /></div>
      <h1 class="text-center font-head text-lg font-bold">Login Admin</h1>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Email</label>
        <input v-model="email" type="email" required autocomplete="username" class="input" />
      </div>
      <div>
        <label class="mb-1 block font-head text-xs font-bold">Password</label>
        <input v-model="password" type="password" required autocomplete="current-password" class="input" />
      </div>
      <p v-if="error" class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>
      <button class="btn btn-primary w-full" :disabled="loading">{{ loading ? 'Masuk...' : 'Masuk' }}</button>
      <RouterLink to="/" class="block text-center text-xs text-taupe underline">Kembali ke website</RouterLink>
    </form>
  </div>
</template>
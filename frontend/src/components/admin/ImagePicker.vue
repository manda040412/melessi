<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  url: String,                       // gambar yang sudah tersimpan
  label: { type: String, default: 'Gambar' },
  hint: String,
})
// pick: File baru atau null; remove: pengguna menghapus gambar tersimpan
const emit = defineEmits(['pick', 'remove'])

const preview = ref(null)
const removed = ref(false)
watch(() => props.url, () => { preview.value = null; removed.value = false })

const shown = computed(() => (removed.value ? null : preview.value || props.url))

function onFile(e) {
  const f = e.target.files?.[0]
  if (!f) return
  preview.value = URL.createObjectURL(f)
  removed.value = false
  emit('pick', f)
  e.target.value = ''
}
function remove() {
  preview.value = null
  removed.value = true
  emit('pick', null)
  emit('remove')
}
</script>

<template>
  <div>
    <label class="mb-1 block font-head text-xs font-bold">{{ label }}</label>
    <div class="flex items-center gap-4">
      <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-beige bg-cream">
        <img v-if="shown" :src="shown" alt="" class="h-full w-full object-contain" />
        <span v-else class="px-2 text-center text-[11px] text-taupe">Belum ada gambar</span>
      </div>
      <div class="space-y-2">
        <label class="btn btn-outline btn-sm cursor-pointer">
          Pilih file
          <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="onFile" />
        </label>
        <button v-if="shown" type="button" class="block text-xs font-semibold text-red-700 underline" @click="remove">Hapus gambar</button>
        <p v-if="hint" class="text-[11px] text-taupe">{{ hint }}</p>
      </div>
    </div>
  </div>
</template>
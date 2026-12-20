import { reactive } from 'vue'

export const toast = reactive({ text: '', type: 'ok', timer: null })

export function notify(text, type = 'ok') {
    toast.text = text
    toast.type = type
    clearTimeout(toast.timer)
    toast.timer = setTimeout(() => (toast.text = ''), 3500)
}
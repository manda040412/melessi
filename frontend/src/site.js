import { reactive } from 'vue'
import { api } from './api'
import { DEFAULT_SETTINGS } from './config'

// Pengaturan website + kategori, dibagikan ke semua halaman.
export const site = reactive({
    ready: false,
    error: '',
    settings: { ...DEFAULT_SETTINGS },
    categories: [],
})

export async function loadSite() {
    try {
        const [settings, categories] = await Promise.all([api.get('/settings'), api.get('/categories')])
        site.settings = { ...DEFAULT_SETTINGS, ...settings, images: settings.images || {} }
        site.categories = categories
        site.error = ''
    } catch (e) {
        site.error = e.message
    } finally {
        site.ready = true
    }
}

export async function refreshSettings() {
    const settings = await api.get('/settings')
    site.settings = { ...DEFAULT_SETTINGS, ...settings, images: settings.images || {} }
}
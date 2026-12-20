// Klien API ke Laravel. Alamat diatur lewat VITE_API_URL (lihat .env.example).
export const API_URL = (import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api').replace(/\/$/, '')

const TOKEN_KEY = 'melessi_token'
const USER_KEY = 'melessi_user'

export const auth = {
    token: () => localStorage.getItem(TOKEN_KEY),
    user: () => {
        try { return JSON.parse(localStorage.getItem(USER_KEY) || 'null') } catch { return null }
    },
    save(token, user) {
        localStorage.setItem(TOKEN_KEY, token)
        localStorage.setItem(USER_KEY, JSON.stringify(user))
    },
    saveUser: (user) => localStorage.setItem(USER_KEY, JSON.stringify(user)),
    clear() {
        localStorage.removeItem(TOKEN_KEY)
        localStorage.removeItem(USER_KEY)
    },
}

async function request(method, path, body) {
    const headers = { Accept: 'application/json' }
    const token = auth.token()
    if (token) headers.Authorization = `Bearer ${token}`

    const opts = { method, headers }
    if (body instanceof FormData) {
        opts.body = body // browser mengisi Content-Type + boundary sendiri
    } else if (body !== undefined) {
        headers['Content-Type'] = 'application/json'
        opts.body = JSON.stringify(body)
    }

    let res
    try {
        res = await fetch(API_URL + path, opts)
    } catch {
        throw Object.assign(new Error('Tidak bisa terhubung ke server. Pastikan Laravel (php artisan serve) berjalan.'), { network: true })
    }

    if (res.status === 204) return null
    const data = await res.json().catch(() => ({}))

    if (!res.ok) {
        if (res.status === 401 && path.startsWith('/admin')) {
            auth.clear()
            window.dispatchEvent(new Event('melessi:unauthorized'))
        }
        const firstError = data.errors ? Object.values(data.errors)[0]?.[0] : null
        throw Object.assign(new Error(firstError || data.message || `Error ${res.status}`), { status: res.status, errors: data.errors || {} })
    }
    return data
}

export const api = {
    get: (p) => request('GET', p),
    post: (p, b) => request('POST', p, b),
    put: (p, b) => request('PUT', p, b),
    del: (p) => request('DELETE', p),
}

/**
 * Bentuk FormData untuk form yang punya gambar.
 * fields: objek biasa (boolean -> '1'/'0', null -> ''), file: File | null, removeImage: boolean,
 * method: 'PUT' untuk update (Laravel membaca _method).
 */
export function buildForm(fields, { file = null, removeImage = false, method = null } = {}) {
    const fd = new FormData()
    for (const [k, v] of Object.entries(fields)) {
        if (v === undefined) continue
        fd.append(k, v === null ? '' : typeof v === 'boolean' ? (v ? '1' : '0') : v)
    }
    if (file) fd.append('image', file)
    if (removeImage) fd.append('remove_image', '1')
    if (method) fd.append('_method', method)
    return fd
}
import { site } from '../site'

// "+62 821-7563-7788" / "0821 7563 7788" -> "6282175637788"
export const waDigits = (n = '') => {
  let d = String(n).replace(/\D/g, '')
  if (d.startsWith('0')) d = '62' + d.slice(1)
  return d
}

export const waLink = (text = '') =>
  `https://wa.me/${waDigits(site.settings.wa_number)}${text ? `?text=${encodeURIComponent(text)}` : ''}`

export const rupiah = (n) => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID')

export const fmtDateShort = (d) =>
  new Date(d + 'T00:00').toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })

export const fmtDateLong = (d) =>
  new Date(d + 'T00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
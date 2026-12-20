import { site } from '../site'

// Tarif & diskon diambil dari pengaturan (Admin > Pengiriman).
// Jarak dibulatkan ke atas ke km utuh, lalu dicocokkan ke tarif.
export function calcShippingFee(distanceKm) {
  const s = site.settings
  const km = Math.max(1, Math.ceil(distanceKm))
  if (km <= s.shipping_first_tier_km) return s.shipping_first_tier_fee
  // contoh bawaan: 6-10 km = 10k, 11-15 = 15k, 16-20 = 20k, dst.
  const steps = Math.ceil((km - s.shipping_first_tier_km) / s.shipping_step_km)
  return s.shipping_first_tier_fee + steps * s.shipping_step_fee
}

export const discountTiers = () =>
  [...(site.settings.shipping_discounts || [])].sort((a, b) => b.min_purchase - a.min_purchase)

export function calcDiscount(purchase) {
  const tier = discountTiers().find((d) => purchase >= d.min_purchase)
  return tier ? tier.discount : 0
}

export function calcQuote(distanceKm, purchase) {
  const km = Math.max(1, Math.ceil(distanceKm))
  const fee = calcShippingFee(km)
  const discount = calcDiscount(purchase || 0)
  return { km, fee, discount, total: Math.max(0, fee - discount) }
}

// Geocoding alamat (OpenStreetMap Nominatim) - gratis, tanpa API key
export async function geocode(address) {
  const url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=${encodeURIComponent(address)}`
  const res = await fetch(url, { headers: { 'Accept-Language': 'id' } })
  if (!res.ok) throw new Error('geocode')
  const data = await res.json()
  if (!data.length) throw new Error('not-found')
  return { lat: parseFloat(data[0].lat), lng: parseFloat(data[0].lon), label: data[0].display_name }
}

// Jarak rute jalan (OSRM) dalam km
export async function routeDistanceKm(from, to) {
  const url = `https://router.project-osrm.org/route/v1/driving/${from.lng},${from.lat};${to.lng},${to.lat}?overview=false`
  const res = await fetch(url)
  if (!res.ok) throw new Error('route')
  const data = await res.json()
  if (!data.routes?.length) throw new Error('no-route')
  return data.routes[0].distance / 1000
}

export const storePoint = () => ({ lat: Number(site.settings.store_lat), lng: Number(site.settings.store_lng) })
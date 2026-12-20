import { computed } from 'vue'
import { site } from '../site'

// Logo dari src/assets/logo/ (nama bebas, dicari lewat kata kunci)
const local = import.meta.glob('../assets/logo/*.{png,jpg,jpeg,webp,svg,PNG,JPG,JPEG,WEBP,SVG}', {
  eager: true,
  query: '?url',
  import: 'default',
})
const localFiles = Object.entries(local).map(([path, url]) => ({ name: path.split('/').pop().toLowerCase(), url }))
const find = (re) => localFiles.find((f) => re.test(f.name))?.url

const unique = (arr) => [...new Set(arr.filter(Boolean))]

export function useLogo() {
  // Urutan prioritas: upload Admin -> src/assets/logo -> public/logo (nama umum)
  const horizontalCandidates = computed(() =>
    unique([
      site.settings.images?.logo_horizontal,
      find(/horizontal/),
      localFiles.find((f) => !/circular|primary|favicon|icon|monogram/.test(f.name))?.url,
      '/logo/logo-horizontal.png',
      '/logo/02_horizontal_logo.png',
      '/logo/logo.png',
      '/logo/logo-horizontal.svg',
    ])
  )

  const circularCandidates = computed(() =>
    unique([
      site.settings.images?.logo_circular,
      find(/circular|primary|bulat|round/),
      '/logo/logo-circular.png',
      '/logo/01_primary_circular_logo.png',
      ...horizontalCandidates.value,
    ])
  )

  const faviconCandidates = computed(() =>
    unique([site.settings.images?.favicon, find(/favicon|icon/), '/logo/favicon.png'])
  )

  return { horizontalCandidates, circularCandidates, faviconCandidates }
}
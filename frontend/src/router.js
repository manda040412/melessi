import { createRouter, createWebHistory } from 'vue-router'
import { auth } from './api'

const routes = [
  { path: '/', name: 'home', component: () => import('./views/HomeView.vue'), meta: { title: 'Beranda' } },
  { path: '/profil', name: 'profil', component: () => import('./views/AboutView.vue'), meta: { title: 'Profil Perusahaan' } },
  { path: '/produk', name: 'produk', component: () => import('./views/ProductsView.vue'), meta: { title: 'Produk' } },
  { path: '/produk/:slug', name: 'produk-detail', component: () => import('./views/ProductDetailView.vue'), meta: { title: 'Detail Produk' } },
  { path: '/kelas-baking', name: 'kelas', component: () => import('./views/ClassesView.vue'), meta: { title: 'Kelas Baking' } },
  { path: '/posting', name: 'posting', component: () => import('./views/PostsView.vue'), meta: { title: 'Paket & Info' } },
  { path: '/posting/:slug', name: 'posting-detail', component: () => import('./views/PostDetailView.vue'), meta: { title: 'Detail Posting' } },
  { path: '/cek-ongkir', name: 'ongkir', component: () => import('./views/ShippingView.vue'), meta: { title: 'Cek Ongkir' } },
  { path: '/kontak', name: 'kontak', component: () => import('./views/ContactView.vue'), meta: { title: 'Kontak' } },

  // ---------- Admin ----------
  { path: '/admin/login', name: 'admin-login', component: () => import('./views/admin/AdminLogin.vue'), meta: { title: 'Login Admin' } },
  {
    path: '/admin',
    component: () => import('./views/admin/AdminLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', name: 'admin-dashboard', component: () => import('./views/admin/AdminDashboard.vue'), meta: { title: 'Dashboard' } },
      { path: 'produk', name: 'admin-produk', component: () => import('./views/admin/AdminProducts.vue'), meta: { title: 'Kelola Produk' } },
      { path: 'kelas', name: 'admin-kelas', component: () => import('./views/admin/AdminClasses.vue'), meta: { title: 'Kelola Kelas' } },
      { path: 'posting', name: 'admin-posting', component: () => import('./views/admin/AdminPosts.vue'), meta: { title: 'Kelola Posting' } },
      { path: 'pengiriman', name: 'admin-pengiriman', component: () => import('./views/admin/AdminDelivery.vue'), meta: { title: 'Pengiriman' } },
      { path: 'pengaturan', name: 'admin-pengaturan', component: () => import('./views/admin/AdminSettings.vue'), meta: { title: 'Pengaturan' } },
      { path: 'akun', name: 'admin-akun', component: () => import('./views/admin/AdminAccount.vue'), meta: { title: 'Akun Admin' } },
    ],
  },
  { path: '/:pathMatch(.*)*', redirect: '/' },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: (to, from, saved) => saved || (to.path === from.path ? false : { top: 0 }),
})

router.beforeEach((to) => {
  if (to.matched.some((r) => r.meta.requiresAuth) && !auth.token()) return { name: 'admin-login' }
  if (to.name === 'admin-login' && auth.token()) return { name: 'admin-dashboard' }
})

router.afterEach((to) => {
  document.title = `${to.meta.title || 'Melessi'} | Melessi`
})

// Token kedaluwarsa / dicabut -> kembali ke login
window.addEventListener('melessi:unauthorized', () => router.push({ name: 'admin-login' }))

export default router
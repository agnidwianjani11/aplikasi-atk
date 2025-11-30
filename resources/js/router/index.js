import { createRouter, createWebHistory } from 'vue-router'
// login
import Login from '../pages/login/Login.vue'
import Register from '../pages/login/Register.vue'

// dashboard
import AdminDashboard from '../pages/Dashboard/AdminDashboard.vue'
import UserDashboard from '../pages/Dashboard/UserDashboard.vue'

// master data
import Products from '../pages/product/Products.vue'
import Pelanggans from '../pages/pelanggan/Pelanggans.vue'
import Suppliers from '../pages/supplier/Suppliers.vue'
import Sales from '../pages/sales/Sales.vue'

// transaksi
import TransaksiPenjualan from '@/pages/penjualan/TransaksiPenjualan.vue'
import DataPenjualan from '@/pages/penjualan/DataPenjualan.vue'
import Pembelians from '@/pages/pembelian/Pembelians.vue'
import PembelianForm from '@/pages/pembelian/PembelianForm.vue'

// akutansi
import SaldoAwals from '@/pages/saldo_awal/SaldoAwals.vue'
import KasMasuk from '@/pages/kas/KasMasuk.vue'
import KasKeluar from '@/pages/kas/KasKeluar.vue'
import SaldoAkhirs from '@/pages/saldo_akhir/SaldoAkhirs.vue';
import SaldoAkhirForm from '@/pages/saldo_akhir/SaldoAkhirForm.vue';

// Laporan
import LaporanPelanggan from '../pages/laporan/LaporanPelanggan.vue'
import LaporanProduct from '../pages/laporan/LaporanProduct.vue'
import LaporanSales from '../pages/laporan/LaporanSales.vue'
import LaporanSupplier from '../pages/laporan/LaporanSupplier.vue'
import LaporanPenjualan from '../pages/laporan/LaporanPenjualan.vue'
import LaporanPembelian from '../pages/laporan/LaporanPembelian.vue'
import LaporanKasMasuk from '../pages/laporan/LaporanKasMasuk.vue'
import LaporanKasKeluar from '../pages/laporan/LaporanKasKeluar.vue'
import LaporanLabaRugi from '@/pages/laporan/LaporanLabaRugi.vue'
import LaporanStok from '../pages/laporan/LaporanStok.vue'
import LaporanSaldoAwal from '../pages/laporan/LaporanSaldoAwal.vue'
import Users from '../pages/Users.vue'


const routes = [
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  { path: '/', redirect: '/login' },
  { path: '/:pathMatch(.*)', redirect: '/login' },

  // dashboard
  { path: '/users', component: Users, meta: { requiresAuth: true } },

  { path: '/admin/dashboard', component: AdminDashboard, meta: { requiresAuth: true, role: 'admin' } },
  { path: '/user/dashboard', component: UserDashboard, meta: { requiresAuth: true, role: 'user' } },

  // master data
  { path: '/products', component: Products, meta: { requiresAuth: true } },
  { path: '/pelanggans', component: Pelanggans, meta: { requiresAuth: true } },
  { path: '/suppliers', component: Suppliers, meta: { requiresAuth: true } },
  { path: '/sales', component: Sales, meta: { requiresAuth: true } },

  // transaksi

  { path: '/transaksi_penjualans', name: 'TransaksiPenjualan', component: TransaksiPenjualan, meta: { requiresAuth: true } },
  { path: '/penjualans', name: 'DataPenjualan', component: DataPenjualan, meta: { requiresAuth: true } },
  { path: '/pembelians', name: 'Pembelian', component: Pembelians, meta: { requiresAuth: true }},
  { path: '/pembelians/form/:id?', name: 'PembelianForm', component: PembelianForm, meta: { requiresAuth: true } },

  // akutansi
  { path: '/saldo_awals', name: 'SaldoAwal', component: SaldoAwals, meta: { requiresAuth: true } },
  { path: '/kas_masuks', name: 'KasMasuk', component: KasMasuk, meta: { requiresAuth: true }},
  { path: '/kas_keluars', name: 'KasKeluar', component: KasKeluar, meta: { requiresAuth: true } },
  { path: '/saldo_akhirs', name: 'SaldoAkhir', component: SaldoAkhirs, meta: { requiresAuth: true } },
  { path: '/saldo_akhirs/form/:id?', name: 'SaldoAkhirForm', component: SaldoAkhirForm, meta: { requiresAuth: true }},


  // Laporan
  { path: '/laporan-product', component: LaporanProduct, meta: { requiresAuth: true } },
  { path: '/laporan-pelanggan',component: LaporanPelanggan,meta: { requiresAuth: true }},
  { path: '/laporan-sales', component: LaporanSales, meta: { requiresAuth: true } },
  { path: '/laporan-supplier', component: LaporanSupplier, meta: { requiresAuth: true } },
  { path: '/laporan-penjualan', component: LaporanPenjualan, meta: { requiresAuth: true } },
  { path: '/laporan-pembelian', component: LaporanPembelian, meta: { requiresAuth: true } },
  { path: '/laporan-kasmasuk', component: LaporanKasMasuk, meta: { requiresAuth: true } },
  { path: '/laporan-kaskeluar', component: LaporanKasKeluar, meta: { requiresAuth: true } },  
  { path: '/laporan-laba-rugi', component: LaporanLabaRugi, meta: { requiresAuth: true } },
  { path: '/laporan-stok', component: LaporanStok, meta: { requiresAuth: true } },
{ path: '/laporan-saldo-awal', component: LaporanSaldoAwal, meta: { requiresAuth: true } }
]
const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Middleware
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  const role = localStorage.getItem('role')

  if (to.meta.requiresAuth && !token) {
    next('/login')
  } else if (to.meta.role && to.meta.role !== role) {
    next('/login')
  } else {
    next()
  }
})

export default router

<template>
  <div class="d-flex">
    <!-- Sidebar -->
<div class="p-3 sidebar">

      <h4 class="mb-4">TOKOKU</h4>

      <!-- ADMIN -->
      <template v-if="role === 'admin'">

        <!-- Dashboard -->
        <router-link to="/admin/dashboard" class="menu-item">
          <i class="bi bi-house-door-fill me-2"></i> Dashboard
        </router-link>
 <router-link to="/users" class="menu-item">
  <i class="bi bi-people-fill me-2"></i>
  User Management
</router-link>


        <!-- Master Data -->
        <div>
          <div class="menu-item dropdown-btn" @click="toggleMasterData">
            <i class="bi bi-database me-2"></i>
            Master Data
            <i class="bi ms-auto" :class="showMasterData ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
          </div>

          <div v-if="showMasterData" class="submenu">
            <router-link to="/products" class="submenu-item">Produk</router-link>
            <router-link to="/pelanggans" class="submenu-item">Pelanggan</router-link>
            <router-link to="/suppliers" class="submenu-item">Supplier</router-link>
            <router-link to="/sales" class="submenu-item">Sales</router-link>
          </div>
        </div>

        <!-- Transaksi -->
        <div>
          <div class="menu-item dropdown-btn" @click="toggleTransaksi">
            <i class="bi bi-cart4 me-2"></i>
            Transaksi
            <i class="bi ms-auto" :class="showTransaksi ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
          </div>

          <div v-if="showTransaksi" class="submenu">
            <router-link to="/penjualans" class="submenu-item">Data Penjualan</router-link>

    <router-link to="/transaksi_penjualans" class="d-block text-white nav-link">
       Penjualan
    </router-link>

            <router-link to="/pembelians" class="submenu-item">Pembelian</router-link>
          </div>
        </div>

        <!-- Akuntansi -->
        <div>
          <div class="menu-item dropdown-btn" @click="toggleAkuntansi">
            <i class="bi bi-receipt-cutoff me-2"></i>
            Akuntansi
            <i class="bi ms-auto" :class="showAkuntansi ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
          </div>

          <div v-if="showAkuntansi" class="submenu">
            <router-link to="/saldo_awals" class="submenu-item">Saldo Awal</router-link>
            <router-link to="/kas_masuks" class="submenu-item">Kas Masuk</router-link>
            <router-link to="/kas_keluars" class="submenu-item">Kas Keluar</router-link>
          </div>
        </div>

        <!-- <li v-if="role === 'admin'">
  <router-link to="/users">User Management</router-link>
</li> -->


        <!-- Laporan -->
<div>
  <div class="menu-item dropdown-btn" @click="toggleLaporan">
    <i class="bi bi-file-earmark-text me-2"></i>
    Laporan
    <i class="bi ms-auto" :class="showLaporan ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
  </div>

  <div v-if="showLaporan" class="submenu">

  <!-- Laporan Master Data -->
<div class="submenu-group">
  <div class="submenu-header" @click="toggleLaporanMasterData">
    <span>Laporan Master Data</span>
    <i class="bi ms-auto" :class="showLaporanMasterData ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
  </div>

  <div v-if="showLaporanMasterData" class="submenu ms-3">
    <router-link to="/laporan-product" class="submenu-item">Laporan Produk</router-link>
    <router-link to="/laporan-pelanggan" class="submenu-item">Laporan Pelanggan</router-link>
    <router-link to="/laporan-supplier" class="submenu-item">Laporan Supplier</router-link>
    <router-link to="/laporan-sales" class="submenu-item">Laporan Sales</router-link>
  </div>
</div>

    <!-- Laporan lainnya -->
    <router-link to="/laporan-penjualan" class="submenu-item">Laporan Penjualan</router-link>
    <router-link to="/laporan-pembelian" class="submenu-item">Laporan Pembelian</router-link>
    <router-link to="/laporan-kasmasuk" class="submenu-item">Laporan Kas Masuk</router-link>
    <router-link to="/laporan-kaskeluar" class="submenu-item">Laporan Kas Keluar</router-link>
    <router-link to="/laporan-laba-rugi" class="submenu-item">Laporan Laba Rugi</router-link>
    <router-link to="/laporan-stok" class="submenu-item">Laporan Stok</router-link>
    <router-link to="/laporan-saldo-awal" class="submenu-item">Laporan Saldo Awal</router-link>

  </div>
</div>

      </template>

      <!-- USER -->
      <template v-else-if="role === 'user'">

        <!-- Dashboard -->
        <router-link to="/user/dashboard" class="menu-item">
          <i class="bi bi-house-door-fill me-2"></i> Dashboard
        </router-link>

        <div>
          <div class="menu-item dropdown-btn" @click="toggleMasterData">
            <i class="bi bi-database me-2"></i>
            Master Data
            <i class="bi ms-auto" :class="showMasterData ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
          </div>

          <div v-if="showMasterData" class="submenu">
            <router-link to="/products" class="submenu-item">Produk</router-link>
          </div>
        </div>

        <!-- Transaksi -->
        <div>
          <div class="menu-item dropdown-btn" @click="toggleTransaksi">
            <i class="bi bi-cart4 me-2"></i>
            Transaksi
            <i class="bi ms-auto" :class="showTransaksi ? 'bi-caret-up-fill' : 'bi-caret-down-fill'"></i>
          </div>

          <div v-if="showTransaksi" class="submenu">
            <router-link to="/penjualans" class="submenu-item">Data Penjualan</router-link>

    <router-link to="/transaksi_penjualans" class="d-block text-white nav-link">
       Penjualan
    </router-link>

    </div>
    </div>
      </template>

    </div>

    <!-- Content -->
    <div class="flex-grow-1 p-4">
      <router-view></router-view>
    </div>
  </div>
</template>


<script setup>
import { useRouter } from 'vue-router'
import axios from 'axios'
import { ref } from 'vue'

const router = useRouter()
const role = ref(localStorage.getItem('role'))

const showMasterData = ref(false)
const showTransaksi = ref(false)
const showAkuntansi = ref(false)
const showLaporanMasterData = ref(false)
const showLaporan = ref(false)

const toggleMasterData = () => showMasterData.value = !showMasterData.value
const toggleTransaksi  = () => showTransaksi.value = !showTransaksi.value
const toggleAkuntansi  = () => showAkuntansi.value = !showAkuntansi.value
const toggleLaporanMasterData = () => showLaporanMasterData.value = !showLaporanMasterData.value
const toggleLaporan    = () => showLaporan.value = !showLaporan.value

const logout = async () => {
  try {
    await axios.post('/api/logout', {}, {
      headers: { Authorization: 'Bearer ' + localStorage.getItem('token') }
    })
  } catch (e) {}

  localStorage.clear()
  router.push('/login')
}
</script>

<style>
.sidebar {
  width: 250px;
  background: #4A90E2;
  color: white;
  min-height: 100vh;
}

.menu-item {
  display: flex;
  align-items: center;
  padding: 10px 8px;
  cursor: pointer;
  text-decoration: none;
  color: white;
  border-radius: 6px;
}

.menu-item:hover {
  background: #3A78C2;
}

.menu-item i {
  color: white;
}

.submenu {
  padding-left: 20px;
}

.submenu-item {
  display: block;
  padding: 6px 0;
  color: #E8F0FF;
  text-decoration: none;
}

.submenu-item:hover {
  color: white;
}

.submenu-header {
  display: flex;
  align-items: center;
  padding: 6px 0;
  cursor: pointer;
  color: #E8F0FF;
}

.submenu-header:hover {
  color: white;
}

.submenu-group {
  margin-bottom: 4px;
}
</style>

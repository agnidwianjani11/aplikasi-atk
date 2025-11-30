<template>
  <div class="container mt-4">
    <h3>Saldo Akhir</h3>
    <button @click="goToForm()" class="btn btn-primary mb-3">
      + Tambah Saldo Akhir
    </button>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Keterangan</th>
          <th>Jumlah</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="s in saldo_akhirs" :key="s.id">
          <td>{{ s.tanggal }}</td>
          <td>{{ s.keterangan }}</td>
          <td>Rp {{ Number(s.jumlah).toLocaleString() }}</td>
          <td>
            <button @click="goToForm(s.id)" class="btn btn-sm btn-warning me-2">Edit</button>
            <button @click="deleteSaldoAkhir(s.id)" class="btn btn-sm btn-danger">Hapus</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

// Konfigurasi dasar axios
axios.defaults.baseURL = 'http://localhost:8000'
axios.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

const saldo_akhirs = ref([])
const router = useRouter()

// Load data
const loadData = async () => {
  try {
    saldo_akhirs.value = (await axios.get('/api/saldo_akhirs')).data
  } catch (error) {
    alert('Gagal memuat data saldo akhir!')
    console.error(error)
  }
}

// Hapus data dengan konfirmasi
const deleteSaldoAkhir = async (id) => {
  const yakin = confirm('Yakin ingin hapus data ini?')
  if (!yakin) return

  try {
    await axios.delete(`/api/saldo_akhirs/${id}`)
    alert('Data saldo akhir berhasil dihapus!')
    loadData()
  } catch (error) {
    alert('Data saldo akhir gagal dihapus!')
    console.error(error)
  }
}

// Pindah ke form tambah/edit
const goToForm = (id = null) => {
  router.push({ name: 'SaldoAkhirForm', params: { id } })
}

onMounted(loadData)
</script>
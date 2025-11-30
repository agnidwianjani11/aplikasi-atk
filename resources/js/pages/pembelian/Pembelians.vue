<template>
  <div class="container mt-4">
   <div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="fw-bold text-primary mb-0">Data Pembelian</h3>

  <button @click="goToForm()" class="btn btn-outline-primary">
    + Tambah Data
  </button>
</div>

    <!-- SEARCH + SHOW ENTRIES -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <label class="me-2">Show</label>
        <select v-model="entries" class="form-select form-select-sm d-inline-block" style="width: 80px">
          <option v-for="n in [5,10,25,50,100]" :key="n" :value="n">{{ n }}</option>
        </select>
        <span class="ms-2">entries</span>
      </div>

      <div style="width: 250px">
        <input
          type="text"
          class="form-control"
          placeholder="Search..."
          v-model="search"
        />
      </div>
    </div>

    <!-- TABEL -->
    <div class="table-responsive">
      <table class="table table-hover align-middle shadow-sm rounded">
        <thead class="table-light border-bottom">
          <tr class="text-center text-secondary">
            <th>No</th>
            <th>Kode</th>
            <th>Supplier</th>
            <th>Tanggal</th>
            <th style="width: 120px;">Aksi</th>
          </tr>
        </thead>

        <tbody>
           <tr v-for="(p, index) in paginatedData" :key="p.id" class="text-center">
            <td>{{ ((currentPage - 1) * entries) + index + 1 }}</td>
            <td>{{ p.kode }}</td>
            <td>{{ p.supplier?.name || '-' }}</td>
            <td>{{ p.tanggal }}</td>

           <td class="text-center">
  <div class="d-flex gap-2">
             <button class="btn btn-outline-danger btn-sm" @click="deletePembelian(p.id)">
  Hapus
</button>

<button class="btn btn-outline-primary btn-sm" @click="cetakPembelian(p.id)">
  Cetak
</button>
</div>
            </td>
          </tr>

          <tr v-if="filteredData.length === 0">
            <td colspan="5" class="text-center text-muted py-3">
              Tidak ada data ditemukan.
            </td>
          </tr>
        </tbody>
      </table>

     <!-- PAGINATION -->
      <div class="d-flex justify-content-between align-items-center mt-2">

        <!-- Showing X to X -->
        <div>
          Showing 
          {{ startEntry }} 
          to 
          {{ endEntry }}
          of 
          {{ filteredData.length }} 
          entries
        </div>
            <!-- Prev -->
           <nav>
  <ul class="pagination mb-0">

    <!-- Prev -->
    <li :class="['page-item', currentPage === 1 ? 'disabled' : '']">
      <button class="page-link" @click="goToPage(currentPage - 1)">«</button>
    </li>

    <!-- CURRENT PAGE ONLY -->
    <li class="page-item active">
      <span class="page-link">{{ currentPage }}</span>
    </li>

    <!-- Next -->
    <li :class="['page-item', currentPage === totalPages ? 'disabled' : '']">
      <button class="page-link" @click="goToPage(currentPage + 1)">»</button>
    </li>
  </ul>
</nav>
      </div>


</div>

  </div>
</template>

  <script setup>
  import Swal from "sweetalert2";
  import { ref, computed, onMounted } from 'vue'
  import { useRouter } from 'vue-router'
  import axios from 'axios'

  // SETUP AXIOS
  axios.defaults.baseURL = 'http://localhost:8000'
  axios.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    if (token) config.headers.Authorization = `Bearer ${token}`
    return config
  })

  const pembelians = ref([])
  const router = useRouter()

  const search = ref('')
  const entries = ref(10)
  const currentPage = ref(1)

  // LOAD DATA
  const loadData = async () => {
    try {
      pembelians.value = (await axios.get('/api/pembelians')).data
    } catch (e) {
      console.error(e)
    }
  }

  const filteredData = computed(() => {
    let data = pembelians.value

    if (search.value.trim() !== '') {
      const s = search.value.toLowerCase()
      data = data.filter(p =>
        p.kode.toLowerCase().includes(s) ||
        (p.supplier?.nama || '').toLowerCase().includes(s) ||
        p.tanggal.toLowerCase().includes(s)
      )
    }

    return data
  })

  // --------------------
// PAGINATION LOGIC
// --------------------
const totalPages = computed(() => {
  return Math.ceil(filteredData.value.length / entries.value) || 1
})

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * entries.value
  return filteredData.value.slice(start, start + entries.value)
})

const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

const startEntry = computed(() => {
  return filteredData.value.length ? ((currentPage.value - 1) * entries.value) + 1 : 0
})

const endEntry = computed(() => {
  return Math.min(currentPage.value * entries.value, filteredData.value.length)
})

  // GO TO FORM
  const goToForm = () => {
    router.push({ name: 'PembelianForm' })
  }

  // SWEETALERT DELETE
  const deletePembelian = async (id) => {
    document.body.classList.remove("modal-open")
    const backdrop = document.querySelector(".modal-backdrop")
    if (backdrop) backdrop.remove()

    const result = await Swal.fire({
      title: "Hapus Data?",
      text: "Data pembelian akan dihapus permanen.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Ya, hapus!",
      cancelButtonText: "Batal",
      confirmButtonColor: "#d33",
    })

    if (!result.isConfirmed) return

    try {
      await axios.delete(`/api/pembelians/${id}`)

      Swal.fire({
        title: "Berhasil!",
        text: "Data berhasil dihapus.",
        icon: "success",
        confirmButtonColor: "#28a745"
      })

      loadData()
    } catch (e) {
      console.error(e)
      Swal.fire("Gagal menghapus data!", "", "error")
    }
  }
const cetakPembelian = (id) => {
  window.open(`http://localhost:8000/pembelian/${id}/cetak`, "_blank");
};

  onMounted(loadData)
  </script>

<style scoped>
td, th {
  vertical-align: middle !important;
  padding-top: 12px !important;
  padding-bottom: 12px !important;
}
</style>
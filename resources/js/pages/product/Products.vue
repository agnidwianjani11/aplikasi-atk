<template>
  <div class="container mt-4">
    <h3 class="mb-4 fw-bold text-secondary">Master Data Produk</h3>

    <!-- FORM TAMBAH / EDIT PRODUK — HANYA ADMIN -->
    <div v-if="role === 'admin'" class="card p-4 mb-4 shadow-sm border-0">
      <h5 class="mb-3 text-primary fw-semibold">
        {{ form.id ? 'Edit Produk' : 'Tambah Produk Baru' }}
      </h5>

      <form @submit.prevent="simpan">
        <div class="row g-3">
          <!-- Nama -->
          <div class="col-md-3">
            <label class="form-label">Nama</label>
            <input v-model="form.nama" type="text" class="form-control form-control-sm" required />
          </div>

          <!-- Supplier -->
          <div class="col-md-3">
            <label class="form-label">Supplier</label>
            <select v-model="form.supplier_id" class="form-select form-select-sm" required>
              <option value="">-- Pilih --</option>
              <option v-for="sup in suppliers" :key="sup.id" :value="sup.id">
                {{ sup.name }}
              </option>
            </select>
          </div>

          <!-- Satuan -->
          <div class="col-md-3">
            <label class="form-label">Satuan</label>
            <select v-model="form.satuan" class="form-select form-select-sm">
              <option value="pcs">pcs</option>
              <option value="pack">pack</option>
              <option value="box">box</option>
            </select>
          </div>

          <!-- Stok -->
          <div class="col-md-3">
            <label class="form-label">Stok</label>
            <input v-model="form.stok" type="number" min="0" class="form-control form-control-sm" required />
          </div>

          <!-- Harga Pokok -->
          <div class="col-md-3">
            <label class="form-label">Harga Pokok</label>
            <input
              :value="displayHargaPokok"
              @input="updateHargaPokok($event)"
              type="text"
              class="form-control form-control-sm"
              required
            />
          </div>

          <!-- Harga Jual -->
          <div class="col-md-3">
            <label class="form-label">Harga Jual</label>
            <input
              :value="displayHargaJual"
              @input="updateHargaJual($event)"
              type="text"
              class="form-control form-control-sm"
              required
            />
          </div>
        </div>

        <div class="mt-3 text-end">
          <button type="submit" class="btn btn-success btn-sm me-2 px-3" :disabled="loading">
            {{ form.id ? 'Update' : 'Simpan' }}
          </button>
          <button type="button" class="btn btn-secondary btn-sm px-3" v-if="form.id" @click="resetForm" :disabled="loading">Batal</button>
        </div>
      </form>
    </div>

    <!-- SEARCH & PER PAGE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input
        v-model="search"
        type="text"
        placeholder="Cari produk..."
        class="form-control form-control-sm"
        style="width: 250px"
        @input="handleSearch"
      />
      <div class="d-flex align-items-center gap-2">
        <label class="mb-0">Tampil:</label>
        <select v-model.number="perPage" @change="handlePerPageChange" class="form-select form-select-sm" style="width:80px">
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
        </select>
      </div>
    </div>

    <!-- TABEL PRODUK -->
    <div class="table-responsive">
      <table class="table table-hover align-middle shadow-sm rounded">
        <thead class="table-light border-bottom">
          <tr class="text-center text-secondary">
            <th>Kode</th>
            <th>Nama</th>
            <th>Supplier</th>
            <th>Satuan</th>
            <th>Stok</th>
            <th>Harga Pokok</th>
            <th>Harga Jual</th>
            <th v-if="role === 'admin'" style="width: 120px;">Aksi</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="p in products" :key="p.id" class="text-center">
            <td>{{ p.kode }}</td>
            <td>{{ p.nama }}</td>
            <td>{{ p.supplier?.name }}</td>
            <td>{{ p.satuan }}</td>
            <td>
              <span :class="p.stok < 5 ? 'badge bg-danger' : 'badge bg-success'">
                {{ p.stok }}
              </span>
            </td>
            <td>{{ formatRupiah(p.harga_pokok) }}</td>
            <td>{{ formatRupiah(p.harga_jual) }}</td>
            <td v-if="role === 'admin'">
              <button class="btn btn-outline-warning btn-sm me-1" @click="adminEdit(p)">Edit</button>
              <button class="btn btn-outline-danger btn-sm" @click="adminDelete(p.id)">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- NUMERIC PAGINATION -->
    <div class="d-flex justify-content-center mt-3" v-if="totalPages > 1">
      <button class="btn btn-sm btn-secondary me-1" :disabled="currentPage === 1" @click="prevPage">Prev</button>

      <button
        v-for="page in pageNumbers"
        :key="page"
        class="btn btn-sm me-1"
        :class="page === currentPage ? 'btn-primary' : 'btn-outline-secondary'"
        @click="goToPage(page)"
      >
        {{ page }}
      </button>

      <button class="btn btn-sm btn-secondary" :disabled="currentPage === totalPages" @click="nextPage">Next</button>
    </div>

    <p v-if="!products.length" class="text-center text-muted mt-3">
      Tidak ada produk ditemukan.
    </p>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

const role = localStorage.getItem('role')
const token = localStorage.getItem('token')
const headers = { Authorization: `Bearer ${token}` }

const products = ref([])
const suppliers = ref([])
const search = ref('')
const perPage = ref(10)
const currentPage = ref(1)
const totalPages = ref(1)
const loading = ref(false)

const form = ref({ id:null, kode:'', nama:'', supplier_id:'', satuan:'pcs', stok:0, harga_pokok:0, harga_jual:0 })
const displayHargaPokok = ref('')
const displayHargaJual = ref('')

// FORMAT & INPUT HARGA
const formatRupiah = angka => angka == null ? '-' : Number(angka).toLocaleString('id-ID', { style:'currency', currency:'IDR', minimumFractionDigits:0 })

const updateHargaPokok = e => {
  const raw = e.target.value.replace(/\D/g,'')
  form.value.harga_pokok = Number(raw)
  displayHargaPokok.value = Number(raw).toLocaleString('id-ID')
}

const updateHargaJual = e => {
  const raw = e.target.value.replace(/\D/g,'')
  form.value.harga_jual = Number(raw)
  displayHargaJual.value = Number(raw).toLocaleString('id-ID')
}

// FETCH DATA DENGAN PAGINATION BACKEND
const fetchData = async () => {
  const res = await axios.get('/products', {
    headers,
    params: {
      page: currentPage.value,
      perPage: perPage.value,
      search: search.value
    }
  })
  products.value = res.data.data
  totalPages.value = res.data.last_page
}

const fetchSuppliers = async () => {
  const res = await axios.get('/suppliers', { headers })
  suppliers.value = res.data.data
}

// Generate kode baru
const generateKode = async () => {
  if(!form.value.id){
    const res = await axios.get("/generate-kode-product", { headers })
    form.value.kode = res.data.data.kode
  }
}

// MOUNT
onMounted(async () => {
  await fetchSuppliers()
  await fetchData()
  await generateKode()
})

// SIMPAN / EDIT
const simpan = async ()=>{
  if(role!=='admin') return
  loading.value = true
  try{
    if(form.value.id){
      await axios.put(`/products/${form.value.id}`, form.value, { headers })
    }else{
      await axios.post('/products', form.value, { headers })
    }
    Swal.fire({ icon:'success', title:'Berhasil!', timer:1500, showConfirmButton:false })
    resetForm()
    await fetchData()
  }catch{
    Swal.fire({ icon:'error', title:'Gagal!', text:'Terjadi kesalahan.'})
  }
  loading.value = false
}

// DELETE
const adminDelete = async id=>{
  if(role!=='admin') return
  const confirmDelete = await Swal.fire({
    title:'Yakin ingin menghapus?',
    icon:'warning',
    showCancelButton:true,
    confirmButtonColor:'#d33'
  })
  if(!confirmDelete.isConfirmed) return
  try{
    await axios.delete(`/products/${id}`, { headers })
    Swal.fire({ icon:'success', title:'Terhapus!', timer:1500, showConfirmButton:false })
    await fetchData()
  }catch{
    Swal.fire({ icon:'error', title:'Gagal menghapus' })
  }
}

// EDIT
const adminEdit = p => {
  form.value.id = p.id
  form.value.kode = p.kode
  form.value.nama = p.nama
  form.value.supplier_id = p.supplier_id
  form.value.satuan = p.satuan
  form.value.stok = p.stok
  form.value.harga_pokok = Number(p.harga_pokok)
  form.value.harga_jual = Number(p.harga_jual)
  displayHargaPokok.value = Number(p.harga_pokok).toLocaleString('id-ID')
  displayHargaJual.value = Number(p.harga_jual).toLocaleString('id-ID')
}

// RESET FORM
const resetForm = async () => {
  form.value = { id:null, kode:'', nama:'', supplier_id:'', satuan:'pcs', stok:0, harga_pokok:0, harga_jual:0 }
  displayHargaPokok.value = ''
  displayHargaJual.value = ''
  await generateKode()
}

// PAGINATION
const pageNumbers = computed(() => {
  const pages = []
  const start = Math.max(currentPage.value - 2, 1)
  const end = Math.min(start + 4, totalPages.value)
  for(let i=start; i<=end; i++) pages.push(i)
  return pages
})
const goToPage = async (page)=>{
  if(page>=1 && page<=totalPages.value){
    currentPage.value = page
    await fetchData()
  }
}
const prevPage = async () => { if(currentPage.value>1){ currentPage.value--; await fetchData() } }
const nextPage = async () => { if(currentPage.value<totalPages.value){ currentPage.value++; await fetchData() } }

// SEARCH & PER PAGE
const handleSearch = async () => { currentPage.value = 1; await fetchData() }
const handlePerPageChange = async () => { currentPage.value = 1; await fetchData() }



</script>

<style scoped>
.card{border-radius:12px}
input,select{font-size:14px}
.table thead th{font-weight:600}
.table td,.table th{vertical-align:middle;text-align:center}
</style>

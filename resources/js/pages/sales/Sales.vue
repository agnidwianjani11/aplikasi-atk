<template>
  <div class="container mt-4">
    <h3 class="mb-4 fw-bold text-secondary">Master Data Sales</h3>

    <!-- FORM TAMBAH / EDIT -->
    <div class="card p-4 mb-4 shadow-sm border-0">
      <h5 class="mb-3 text-primary fw-semibold">
        {{ form.id ? 'Edit Sales' : 'Tambah Sales Baru' }}
      </h5>

      <form @submit.prevent="simpan">
        <div class="row g-3">
          <!-- Kode di form hidden -->
          <div class="col-md-3">
            <label class="form-label">Nama</label>
            <input v-model="form.nama" type="text" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-3">
            <label class="form-label">Alamat</label>
            <input v-model="form.alamat" type="text" class="form-control form-control-sm" />
          </div>
          <div class="col-md-3">
            <label class="form-label">Kota</label>
            <input v-model="form.kota" type="text" class="form-control form-control-sm" />
          </div>
          <div class="col-md-3">
            <label class="form-label">Provinsi</label>
            <input v-model="form.provinsi" type="text" class="form-control form-control-sm" />
          </div>
          <div class="col-md-3">
            <label class="form-label">Telepon</label>
            <input v-model="form.telepon" type="text" class="form-control form-control-sm" />
          </div>
        </div>

        <div class="mt-3 text-end">
          <button type="submit" class="btn btn-success btn-sm me-2 px-3">
            {{ form.id ? 'Update' : 'Simpan' }}
          </button>
          <button v-if="form.id" @click="resetForm" type="button" class="btn btn-secondary btn-sm px-3">Batal</button>
        </div>
      </form>
    </div>

    <!-- SEARCH & PER PAGE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input v-model="search" type="text" placeholder="Cari sales..." class="form-control form-control-sm" style="width:250px" @input="handleSearch"/>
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

    <!-- TABEL -->
    <div class="table-responsive">
      <table class="table table-hover align-middle shadow-sm rounded text-center">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kota</th>
            <th>Provinsi</th>
            <th>Telepon</th>
            <th style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(s, index) in sales" :key="s.id">
            <td>{{ (currentPage-1)*perPage + index + 1 }}</td>
            <td>{{ s.kode }}</td>
            <td>{{ s.nama }}</td>
            <td>{{ s.alamat }}</td>
            <td>{{ s.kota }}</td>
            <td>{{ s.provinsi }}</td>
            <td>{{ s.telepon }}</td>
            <td>
              <button @click="edit(s)" class="btn btn-outline-warning btn-sm me-1">Edit</button>
              <button @click="hapus(s.id)" class="btn btn-outline-danger btn-sm">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- PAGINATION NUMERIC -->
    <div class="d-flex justify-content-center mt-3" v-if="totalPages > 1">
      <button class="btn btn-sm btn-secondary me-1" :disabled="currentPage === 1" @click="prevPage">Prev</button>
      <button v-for="page in pageNumbers" :key="page" class="btn btn-sm me-1" :class="page === currentPage ? 'btn-primary' : 'btn-outline-secondary'" @click="goToPage(page)">
        {{ page }}
      </button>
      <button class="btn btn-sm btn-secondary" :disabled="currentPage === totalPages" @click="nextPage">Next</button>
    </div>

    <p v-if="!sales.length" class="text-center text-muted mt-3">Tidak ada sales ditemukan.</p>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

const sales = ref([])
const search = ref('')
const perPage = ref(10)
const currentPage = ref(1)
const totalPages = ref(1)

const token = localStorage.getItem('token')
const headers = { Authorization: `Bearer ${token}` }

const form = ref({
  id:null,
  kode:'',
  nama:'',
  alamat:'',
  kota:'',
  provinsi:'',
  telepon:''
})

const generateKode = async () => {
  const resp = await axios.get("/generate-kode-sales", { headers })
  form.value.kode = resp.data.kode
}

const fetchData = async () => {
  const res = await axios.get('/sales', {
    headers,
    params: { page: currentPage.value, perPage: perPage.value, search: search.value }
  })
  sales.value = res.data.data
  totalPages.value = res.data.last_page
}

onMounted(async () => {
  await fetchData()
  await generateKode()
})

const simpan = async () => {
  try {
    if(form.value.id){
      await axios.put(`/sales/${form.value.id}`, form.value, { headers })
      Swal.fire({ icon:'success', title:'Berhasil!', timer:1500, showConfirmButton:false })
    } else {
      await axios.post('/sales', form.value, { headers })
      Swal.fire({ icon:'success', title:'Berhasil!', timer:1500, showConfirmButton:false })
    }
    resetForm()
    await fetchData()
  } catch {
    Swal.fire({ icon:'error', title:'Gagal!', text:'Terjadi kesalahan.' })
  }
}

const edit = s => { form.value = { ...s } }
const resetForm = () => { form.value={id:null,kode:'',nama:'',alamat:'',kota:'',provinsi:'',telepon:''}; generateKode() }

const hapus = async id => {
  const confirmDelete = await Swal.fire({
    title:'Yakin ingin menghapus?',
    text:'Data sales akan dihapus secara permanen.',
    icon:'warning',
    showCancelButton:true,
    confirmButtonColor:'#d33',
    cancelButtonColor:'#6c757d',
    confirmButtonText:'Ya, hapus!',
    cancelButtonText:'Batal'
  })
  if(!confirmDelete.isConfirmed) return
  try{
    await axios.delete(`/sales/${id}`, { headers })
    Swal.fire({ icon:'success', title:'Terhapus!', timer:1500, showConfirmButton:false })
    await fetchData()
  }catch{
    Swal.fire({ icon:'error', title:'Gagal!', text:'Sales gagal dihapus.' })
  }
}

// PAGINATION
const pageNumbers = computed(() => {
  const pages=[]
  const start=Math.max(currentPage.value-2,1)
  const end=Math.min(start+4,totalPages.value)
  for(let i=start;i<=end;i++) pages.push(i)
  return pages
})
const goToPage = async (page) => { if(page>=1 && page<=totalPages.value){ currentPage.value=page; await fetchData() } }
const prevPage = async () => { if(currentPage.value>1){ currentPage.value--; await fetchData() } }
const nextPage = async () => { if(currentPage.value<totalPages.value){ currentPage.value++; await fetchData() } }

const handleSearch = async () => { currentPage.value=1; await fetchData() }
const handlePerPageChange = async () => { currentPage.value=1; await fetchData() }
</script>

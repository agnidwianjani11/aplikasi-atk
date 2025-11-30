<template>
  <div class="container mt-4">
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="text-primary fw-bold">Saldo Awal</h3>
      <div>
        <button class="btn btn-outline-primary btn-sm" @click="openModal">
          <i class="bi bi-plus"></i> Tambah Data
        </button>
      </div>
    </div>

    <!-- TABLE HEADER TOOLS -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="d-flex align-items-center">
        <span>Show</span>
        <select class="form-select mx-2" style="width: 80px" v-model="perPage">
           <option value="5">5</option>
          <option value="10">10</option>
          <option value="25">25</option>
          <option value="50">50</option>
        </select>
        <span>entries</span>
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

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table table-hover shadow-sm rounded">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Nominal</th>
            <th style="width: 130px">Aksi</th>
          </tr>
        </thead>

        <tbody>
            <tr v-for="(item, i) in paginatedData" :key="item.id">
        <td>{{ startEntry + i }}</td>
            <td>{{ item.nama }}</td>
            <td>{{ item.tanggal }}</td>
            <td>{{ item.keterangan }}</td>
            <td>Rp {{ formatCurrency(item.jumlah) }}</td>
            <td>
              <button class="btn btn-outline-warning btn-sm me-2" @click="edit(item)">
                Edit
              </button>
              <button class="btn btn-outline-danger btn-sm" @click="remove(item.id)">
                Hapus
              </button>
            </td>
          </tr>

          <tr v-if="filteredSaldo.length === 0">
            <td colspan="6" class="text-center text-muted py-3">
              Data tidak ditemukan
            </td>
          </tr>
        </tbody>
      </table>
    </div>

   <!-- FOOTER PAGINATION -->
<div class="d-flex justify-content-between align-items-center mt-3">

  <span class="text-muted">
    Showing {{ startEntry }} to {{ endEntry }} of {{ filteredSaldo.length }} entries
  </span>

  <nav>
    <ul class="pagination mb-0">

      <!-- PREV -->
      <li :class="['page-item', currentPage === 1 ? 'disabled' : '']">
        <button class="page-link" @click="goToPage(currentPage - 1)">«</button>
      </li>

      <!-- CURRENT PAGE ONLY -->
      <li class="page-item active">
        <span class="page-link">{{ currentPage }}</span>
      </li>

      <!-- NEXT -->
      <li :class="['page-item', currentPage === totalPages ? 'disabled' : '']">
        <button class="page-link" @click="goToPage(currentPage + 1)">»</button>
      </li>

    </ul>
  </nav>

</div>


    <!-- MODAL -->
    <div
      class="modal fade"
      id="saldoModal"
      tabindex="-1"
      aria-hidden="true"
      ref="modalRef">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              {{ isEdit ? "Edit Saldo Awal" : "Tambah Saldo Awal" }}
            </h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>

          <div class="modal-body">
            <form @submit.prevent="saveSaldo">

              <div class="mb-3">
                <label>Nama</label>
                <input type="text" class="form-control" v-model="form.nama" required />
              </div>

              <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" class="form-control" v-model="form.tanggal" required />
              </div>

              <div class="mb-3">
                <label>Keterangan</label>
                <input type="text" class="form-control" v-model="form.keterangan" />
              </div>

              <!-- INPUT: Nominal -->
            <div class="mb-3">
              <label>Nominal</label>
              <input
                v-model="form.jumlah"
                @input="formatInputNominal"
                type="text"
                class="form-control"/>
            </div>

            </form>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="closeModal">Batal</button>
            <button class="btn btn-primary" @click="saveSaldo">Simpan</button>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue"
import axios from "axios"
import bootstrap from "bootstrap/dist/js/bootstrap.bundle"
import Swal from "sweetalert2"

axios.defaults.withCredentials = true
axios.defaults.baseURL = "http://localhost:8000"

const saldoAwal = ref([])
const perPage = ref(10)
const currentPage = ref(1) 
const search = ref("")
const modalRef = ref(null)
let modal = null

const form = ref({
  nama: "",
  tanggal: "",
  keterangan: "",
  jumlah: ""
})

const isEdit = ref(false)
let editId = null

// =========================
// FORMAT & CLEAN FUNCTION
// =========================

// format tampil menjadi "1.000.000"
const formatCurrency = (value) => {
  if (!value) return ""
  return new Intl.NumberFormat("id-ID").format(value)
}

// hapus titik & karakter non angka → jadi "1000000"
const clearNumber = (str) => {
  return Number(String(str).replace(/[^\d]/g, ""))
}

// format saat mengetik
const formatInputNominal = () => {
  let num = form.value.jumlah.replace(/[^\d]/g, "")
  form.value.jumlah = new Intl.NumberFormat("id-ID").format(num)
}

// =========================
// LOAD DATA
// =========================
const loadSaldo = async () => {
  const res = await axios.get("/api/saldo_awals")
  saldoAwal.value = res.data
  currentPage.value = 1
}

onMounted(() => {
  loadSaldo()
  modal = new bootstrap.Modal(modalRef.value)
})

// =========================
// FILTER SEARCH
// =========================
const filteredSaldo = computed(() => {
  return saldoAwal.value.filter((i) =>
    i.nama.toLowerCase().includes(search.value.toLowerCase())
  )
})

// =========================
// PAGINATION
// =========================
const totalPages = computed(() => {
  return Math.ceil(filteredSaldo.value.length / perPage.value) || 1
})

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  return filteredSaldo.value.slice(start, start + perPage.value)
})

const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

const startEntry = computed(() => {
  return filteredSaldo.value.length
    ? (currentPage.value - 1) * perPage.value + 1
    : 0
})

const endEntry = computed(() => {
  return Math.min(currentPage.value * perPage.value, filteredSaldo.value.length)
})

// =========================
// OPEN / EDIT MODAL
// =========================
const openModal = () => {
  isEdit.value = false
  form.value = { nama: "", tanggal: "", keterangan: "", jumlah: "" }
  modal.show()
}

const edit = (item) => {
  isEdit.value = true
  editId = item.id

  form.value = {
    ...item,
    jumlah: formatCurrency(item.jumlah)   // ⬅ format saat edit
  }

  modal.show()
}

// =========================
// SAVE & UPDATE DATA
// =========================
const saveSaldo = async () => {
  try {
    const payload = {
      ...form.value,
      jumlah: clearNumber(form.value.jumlah) // ⬅ penting banget!
    }

    if (isEdit.value) {
      await axios.put(`/api/saldo_awals/${editId}`, payload)

      Swal.fire({
        title: "Berhasil!",
        text: "Data berhasil diedit.",
        icon: "success",
        confirmButtonColor: "#28a745"
      })
    } else {
      await axios.post(`/api/saldo_awals`, payload)

      Swal.fire({
        title: "Berhasil!",
        text: "Data berhasil disimpan.",
        icon: "success",
        confirmButtonColor: "#28a745"
      })
    }

    loadSaldo()
    modal.hide()

  } catch (e) {
    Swal.fire("Gagal menyimpan data!", "", "error")
  }
}

// =========================
// DELETE
// =========================
const remove = async (id) => {
  const result = await Swal.fire({
    title: "Hapus Data?",
    text: "Data akan dihapus permanen.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Ya, hapus!",
    cancelButtonText: "Batal",
    confirmButtonColor: "#d33",
  })

  if (!result.isConfirmed) return

  try {
    await axios.delete(`/api/saldo_awals/${id}`)

    Swal.fire({
      title: "Berhasil!",
      text: "Data berhasil dihapus.",
      icon: "success",
      confirmButtonColor: "#28a745"
    })

    loadSaldo()
  } catch (e) {
    Swal.fire("Gagal menghapus data!", "", "error")
  }
}

const closeModal = () => modal.hide()
</script>

<style scoped>
.table {
  border-radius: 10px;
  overflow: hidden;
}

td, th {
  vertical-align: middle !important;
  padding-top: 12px !important;
  padding-bottom: 12px !important;
}
</style>
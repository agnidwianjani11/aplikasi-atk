<template>
  <div class="report-container">

    <div class="report-card">

      <h3 class="title">Laporan Pembelian</h3>
      <div class="divider"></div>

      <div class="filter-row">

        <!-- FILTER KIRI -->
        <div class="filter-left">

          <label class="label">Filter Berdasarkan:</label>

          <div class="radio-group">
            <label class="radio-item">
              <input type="radio" value="hari_ini" v-model="filter" />
              <span>Hari ini</span>
            </label>

            <label class="radio-item">
              <input type="radio" value="bulan_ini" v-model="filter" />
              <span>Bulan ini</span>
            </label>

            <label class="radio-item">
              <input type="radio" value="tahun_ini" v-model="filter" />
              <span>Tahun ini</span>
            </label>

            <label class="radio-item">
              <input type="radio" value="periode" v-model="filter" />
              <span>Periode</span>
            </label>

            <label class="radio-item">
  <input type="radio" value="semua" v-model="filter" />
  <span>Keseluruhan</span>
</label>
          </div>

          <!-- INPUT PERIODE -->
          <div v-if="filter === 'periode'" class="date-section">
            <label class="label">Tanggal Awal</label>
            <input type="date" v-model="tanggal_awal" class="input" />

            <label class="label mt-2">Tanggal Akhir</label>
            <input type="date" v-model="tanggal_akhir" class="input" />
          </div>

        </div>


      </div>

      <!-- TOMBOL PDF + EXCEL -->
      <div class="button-row">
        <button class="btn pdf" @click="exportPdf">
          <i class="fas fa-file-pdf"></i> PDF
        </button>

        <button class="btn excel" @click="exportExcel">
          <i class="fas fa-file-excel"></i> EXCEL
        </button>
      </div>

    

    </div>

  </div>
</template>

<script setup>
import { ref } from "vue"
import axios from "axios"

axios.defaults.baseURL = "http://localhost:8000"

axios.interceptors.request.use((config) => {
  const token = localStorage.getItem("token")
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

const laporan = ref([])
const filter = ref("hari_ini")
const tanggal_awal = ref("")
const tanggal_akhir = ref("")

const fetchData = async () => {
  try {
    const params = {
      filter: filter.value,
      start: tanggal_awal.value,
      end: tanggal_akhir.value,
    }

    const res = await axios.get("/api/laporan-pembelian", { params })
    laporan.value = res.data

    alert("Data pembelian siap dicetak.")
  } catch {
    alert("Gagal memuat data pembelian!")
  }
}

const exportPdf = async () => {
  try {
    let url = `/laporan-pembelian/pdf?filter=${filter.value}`

    if (filter.value === "periode") {
      url += `&start=${tanggal_awal.value}&end=${tanggal_akhir.value}`
    }

    const res = await axios.get(url, { responseType: "blob" });

const fileURL = URL.createObjectURL(res.data);

// buka tab
window.open(fileURL);

// download optional
const a = document.createElement("a");
a.href = fileURL;
a.download = "laporan-pembelian.pdf";
a.click();

  } catch (error) {
    alert("Gagal download PDF!")
  }
}

const exportExcel = async () => {
  try {
    let url = `/api/laporan-pembelian/excel?filter=${filter.value}`

    if (filter.value === "periode") {
      url += `&start=${tanggal_awal.value}&end=${tanggal_akhir.value}`
    }

    const res = await axios.get(url, { responseType: "blob" })
    const blob = new Blob([res.data], {
      type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    })
    const link = document.createElement("a")
    link.href = window.URL.createObjectURL(blob)
    link.download = "laporan-pembelian.xlsx"
    link.click()
  } catch {
    alert("Gagal export Excel!")
  }
}

const formatRupiah = (angka) => {
  if (!angka) return "-"
  return Number(angka).toLocaleString("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  })
}
</script>

<style scoped>
.report-container {
  padding: 40px;
  background: #f5f7fc;
  min-height: 100vh;
}

.report-card {
  background: white;
  padding: 30px 40px;
  border-radius: 20px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}

.title {
  font-weight: 600;
  font-size: 22px;
}

.divider {
  height: 1px;
  background: #e3e3e3;
  margin: 15px 0 25px 0;
}

.filter-row {
  display: flex;
  justify-content: space-between;
  gap: 40px;
}

.filter-left, .filter-right {
  flex: 1;
}

.label {
  font-weight: 600;
  display: block;
  margin-bottom: 8px;
}

.radio-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.radio-item {
  display: flex;
  align-items: center;
  gap: 8px;
}

.input, .select {
  padding: 10px;
  border-radius: 10px;
  border: 1px solid #ccc;
}

.btn-show {
  background: #0d6efd;
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 10px;
  margin-top: 20px;
  width: 100%;
}

.button-row {
  margin-top: 20px;
  display: flex;
  justify-content: flex-end;
  gap: 15px;
}

.btn {
  padding: 10px 18px;
  font-weight: 600;
  border-radius: 8px;
  color: white;
}

.pdf {
  background: #007bff;
}

.excel {
  background: #00c389;
}
</style>

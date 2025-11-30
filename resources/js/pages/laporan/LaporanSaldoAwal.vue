<template>
  <div class="report-container">

    <!-- CARD UTAMA LAPORAN -->
    <div class="report-card">

      <!-- TITLE -->
      <h3 class="title">Laporan Saldo Awal</h3>
      <div class="divider"></div>

      <!-- BAGIAN FILTER -->
      <div class="filter-row">

        <div class="filter-left">
          <!-- LABEL FILTER -->
          <label class="label">Filter Berdasarkan:</label>

          <!-- RADIO FILTER -->
          <div class="radio-group">

            <!-- FILTER HARI INI -->
            <label class="radio-item">
              <input type="radio" value="hari_ini" v-model="filter" />
              <span>Hari ini</span>
            </label>

            <!-- FILTER BULAN INI -->
            <label class="radio-item">
              <input type="radio" value="bulan_ini" v-model="filter" />
              <span>Bulan ini</span>
            </label>

            <!-- FILTER TAHUN INI -->
            <label class="radio-item">
              <input type="radio" value="tahun_ini" v-model="filter" />
              <span>Tahun ini</span>
            </label>

            <!-- FILTER PER PERIODE -->
            <label class="radio-item">
              <input type="radio" value="periode" v-model="filter" />
              <span>Periode</span>
            </label>

            <!-- FILTER KESELURUHAN (TAMBAHAN) -->
            <label class="radio-item">
              <input type="radio" value="keseluruhan" v-model="filter" />
              <span>Keseluruhan</span>
            </label>

          </div>

          <!-- INPUT TANGGAL MUNCUL JIKA PILIH PERIODE -->
          <div v-if="filter === 'periode'" class="date-section">
            <label class="label">Tanggal Awal</label>
            <input type="date" v-model="tanggal_awal" class="input" />

            <label class="label mt-2">Tanggal Akhir</label>
            <input type="date" v-model="tanggal_akhir" class="input" />
          </div>

        </div>
      </div>

      <!-- TOMBOL EXPORT PDF & EXCEL -->
      <div class="button-row">

        <!-- TOMBOL PDF -->
        <button class="btn pdf" @click="exportPDF">
          <i class="fas fa-file-pdf"></i> CETAK PDF
        </button>

        <!-- TOMBOL EXCEL -->
        <button class="btn excel" @click="exportExcel">
          <i class="fas fa-file-excel"></i> EXCEL
        </button>

      </div>

    </div>

  </div>
</template>

<script setup>
   //IMPORT LIBRARY & SETUP AXIOS
import { ref } from "vue"
import axios from "axios"

/* Set default baseURL API */
axios.defaults.baseURL = "http://localhost:8000"

/* Tambahkan Authorization header otomatis */
axios.interceptors.request.use((config) => {
  const token = localStorage.getItem("token")
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

//   STATE UNTUK FILTER & TANGGAL
const filter = ref("hari_ini")  // nilai default = hari ini
const tanggal_awal = ref("")    // tanggal awal periode
const tanggal_akhir = ref("")   // tanggal akhir periode

  // EXPORT PDF
const exportPDF = async () => {
  try {
    let url = `/laporan-saldo-awal/pdf?filter=${filter.value}`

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
a.download = "laporan-saldo-awal.pdf";
a.click();

  } catch (error) {
    alert("Gagal download PDF!")
  }
}

  //  EXPORT EXCEL
const exportExcel = async () => {
  try {
    let url = `/api/laporan-saldo-awal/excel?filter=${filter.value}`

    if (filter.value === "periode") {
      url += `&start=${tanggal_awal.value}&end=${tanggal_akhir.value}`
    }

    const res = await axios.get(url, { responseType: "blob" })
    const blob = new Blob([res.data], {
      type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    })
    const link = document.createElement("a")
    link.href = window.URL.createObjectURL(blob)
    link.download = "laporan-saldo-awal.xlsx"
    link.click()
  } catch {
    alert("Gagal export Excel!")
  }
}
</script>

<style scoped>
   /* STYLE UNTUK HALAMAN LAPORAN */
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


   /* FILTER */
.filter-row {
  display: flex;
  justify-content: space-between;
  gap: 40px;
}

.filter-left {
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

.input {
  padding: 10px;
  border-radius: 10px;
  border: 1px solid #ccc;
}


   /* TOMBOL EXPORT */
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
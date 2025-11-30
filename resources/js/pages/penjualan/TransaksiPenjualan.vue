<template>
  <div class="container mt-4">
    <div class="card p-4 shadow-sm">
      <h4 class="mb-3 text-primary">Transaksi Penjualan</h4>

      <!-- HEADER + TOTAL -->
<div class="row align-items-start mb-3">
  <div class="col-md-8">

    <!-- NOMOR TRANSAKSI -->
    <div class="mb-2">
      <input type="hidden" v-model="form.kode_transaksi">
    </div>

    <!-- TANGGAL TRANSAKSI -->
    <div class="mb-2">
      <label class="fw-bold">Tanggal Transaksi</label>
      <input type="text" class="form-control" v-model="form.tanggal_transaksi" readonly>
    </div>

    <!-- SALES -->
    <div class="mb-2">
      <label class="fw-bold">Sales</label>
      <select class="form-select" v-model="form.sales_id">
        <option value="">-- pilih sales --</option>
        <option v-for="s in listSales" :value="s.id" :key="s.id">
          {{ s.nama }}
        </option>
      </select>
    </div>

 <!-- PELANGGAN -->
<div class="mb-2">
  <label class="fw-bold">Pelanggan</label>

  <!-- Dropdown pelanggan -->
  <select class="form-select" v-model="form.pelanggan_id" :disabled="isManualPelanggan">
    <option value="">-- pilih pelanggan --</option>

    <option v-for="p in listPelanggan" :value="p.id" :key="p.id">
      {{ p.name }}
    </option>
  </select>

  <!-- INPUT MANUAL -->
  <input 
    v-if="isManualPelanggan"
    type="text"
    class="form-control mt-2"
    placeholder="Masukkan nama pelanggan"
    v-model="form.pelanggan_nama"
  />

  <!-- TOMBOL SWITCH -->
  <button 
    class="btn btn-sm btn-secondary mt-1"
    @click="switchPelangganMode"
  >
    {{ isManualPelanggan ? "Pilih dari daftar" : "Input manual" }}
  </button>
</div>



    <!-- KETERANGAN -->
    <div class="mb-2">
      <label class="fw-bold">Keterangan</label>
      <textarea class="form-control" v-model="form.keterangan" rows="2"></textarea>
    </div>

    <!-- TOMBOL CARI PRODUK -->
    <div class="mb-2">
     <button class="btn btn-sm btn-outline-primary" @click="openCariBarang">
  <i class="bi bi-search me-1"></i> Cari Produk
</button>
    </div>

  </div>

  <!-- TOTAL BOX KANAN -->
  <div class="col-md-4">
    <div class="p-3" style="background:#e9f2ff; border-radius:8px; text-align:right;">
      <div style="font-size:14px;">TOTAL:</div>
      <div style="font-size:36px; font-weight:700;">{{ formatRupiah(totalSemua) }}</div>
    </div>
  </div>
</div>

      <!-- SHOW + SEARCH -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
          <label class="me-2 mb-0">Show</label>
          <select class="form-select form-select-sm" v-model.number="perPage" style="width:70px;">
             <option :value="5">5</option>
             <option :value="10">10</option>
             <option :value="25">25</option>
          </select>
          <label class="ms-2 mb-0">entries</label>
        </div>

        <div style="width: 250px">
          <input type="text" class="form-control" placeholder="Search..." v-model="search"/>
        </div>
      </div>

      <!-- TABLE ITEMS -->
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm rounded">
          <thead class="table-light">
            <tr>
              <th style="width:50px;">No</th>
              <th>Kode</th>
              <th>Nama</th>
              <th style="width:90px;">Qty</th>
              <th>Satuan</th>
              <th style="width:120px;">Harga</th>
              <th style="width:100px;">Disc (%)</th>
              <th style="width:150px;">Total</th>
              <th style="width:80px;">Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(item, i) in paginatedItems" :key="i">
              <td>{{ startIndex + i + 1 }}</td>
              <td>{{ item.kode }}</td>
              <td>{{ item.nama }}</td>
              <td>
                <input type="number" min="1" v-model.number="item.qty" class="form-control form-control-sm" @input="refreshTable"/>
              </td>
              <td>{{ item.satuan }}</td>
              <td>{{ formatRupiah(item.harga) }}</td>
              <td>
                <input type="number" min="0" v-model.number="item.disc" class="form-control form-control-sm" @input="refreshTable"/>
              </td>
              <td>{{ formatRupiah(getTotalItem(item)) }}</td>
              <td class="text-center">
                <button class="btn btn-outline-danger btn-sm" @click="hapusItem(i + (currentPage-1)*perPage)">Hapus</button>
              </td>
            </tr>

            <tr v-if="items.length === 0">
              <td colspan="9" class="text-center py-3">Belum ada item.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <div class="d-flex justify-content-between align-items-center mt-2">
        <div>
          Showing {{ startIndex + 1 }} to {{ Math.min(startIndex + paginatedItems.length, items.length) }} of {{ items.length }} entries
        </div>

        <nav>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{ disabled: currentPage === 1 }">
              <button class="page-link" @click="changePage(currentPage - 1)">‹</button>
            </li>
            <li class="page-item" v-for="p in totalPages" :key="p" :class="{ active: p === currentPage }">
              <button class="page-link" @click="changePage(p)">{{ p }}</button>
            </li>
            <li class="page-item" :class="{ disabled: currentPage === totalPages }">
              <button class="page-link" @click="changePage(currentPage + 1)">›</button>
            </li>
          </ul>
        </nav>
      </div>

      <!-- BUTTONS -->
    <div class="text-end mt-4">
  <button class="btn btn-outline-primary" @click="openPembayaran">PROSES</button>
</div>
    </div>

    <!-- MODAL PEMBAYARAN -->
<div v-if="showPembayaran" class="modal-backdrop">
  <div class="modal-box">
    <h4 class="mb-3 fw-bold">Proses Pembayaran</h4>

    <div class="mb-3">
      <label>Total Akhir</label>
      <input type="text" class="form-control" :value="formatRupiah(totalSemua)" readonly>
    </div>

    <div class="mb-3">
      <label>Pembayaran (Cash)</label>
      <input type="number" class="form-control" v-model.number="bayarForm.cash" placeholder="Masukkan nominal">
    </div>

    <div class="mb-3">
      <label>Kembalian</label>
      <input type="text" class="form-control" :value="formatRupiah(kembalian)" readonly>
    </div>

    <div class="text-end mt-3">
      <button class="btn btn-secondary me-2" @click="showPembayaran = false">Batal</button>
    <button class="btn btn-primary" @click="submitPembayaran">Bayar</button>
    </div>

  </div>
</div>

    <!-- MODAL CARI PRODUK -->
    <div v-if="showCariProduk" class="modal fade show d-block" style="background:rgba(0,0,0,0.4);">
      <div class="modal-dialog modal-xl">
        <div class="modal-content p-3">
          <div class="d-flex justify-content-between mb-2">
            <h5 class="m-0">Cari Produk</h5>
            <button class="btn btn-sm btn-secondary" @click="showCariProduk = false">X</button>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th>Kode</th>
                  <th>Nama Produk</th>
                  <th>Harga Jual</th>
                  <th>Stok</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="p in filteredProducts" :key="p.id">
                  <td>{{ p.kode }}</td>
                  <td>{{ p.nama }}</td>
                  <td>{{ formatRupiah(p.harga_jual) }}</td>
                  <td>{{ p.stok }}</td>
                  <td>
                   <button class="btn" :class="p.stok == 0 ? 'btn-secondary' : 'btn-primary'" :disabled="p.stok == 0"@click="p.stok > 0 && pilihProduk(p)">
                       Pilih
                   </button>

                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import Swal from "sweetalert2";
import { ref, reactive, computed, onMounted, nextTick } from "vue";
import axios from "axios";

// CONFIG AXIOS
axios.defaults.baseURL = "http://localhost:8000";
axios.interceptors.request.use(config => {
  const token = localStorage.getItem("token");
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

// DATA DROPDOWN
const listSales = ref([]);
const listPelanggan = ref([]);

const isManualPelanggan = ref(false);

// FORM TRANSAKSI
const form = reactive({
    id: null, 
  kode_transaksi: "",
  tanggal_transaksi: "",
  pelanggan_id: "",
   pelanggan_nama: "", 
  sales_id: "",
  keterangan: ""
});

// Load Pelanggan dari API
const loadPelanggan = async () => {
    try {
        const res = await axios.get('/api/pelanggans');
        listPelanggan.value = res.data.data;
    } catch (err) {
        console.error(err);
    }
};

// Load Sales dari API
const loadSales = async () => {
    try {
        const res = await axios.get('/api/sales');
        listSales.value = res.data.data;
    } catch (err) {
        console.error(err);
    }
};

function switchPelangganMode() {
  isManualPelanggan.value = !isManualPelanggan.value;

  if (isManualPelanggan.value) {
    form.pelanggan_id = "";   // kosongkan dropdown
  } else {
    form.pelanggan_nama = ""; // kosongkan input manual
  }
}

const draftId = ref(null);

// 2. Function: buat draft penjualan saat mounted
const createDraftPenjualan = async () => {
  try {
    const res = await axios.post("/api/transaksi_penjualans/create-draft");
    
    draftId.value = res.data.id;
    console.log("Draft penjualan ID:", form.value);

  } catch (e) {
    console.error("Gagal membuat draft penjualan:", e);
    Swal.fire("Gagal membuat draft penjualan", "", "error");
  }
};



// ITEMS (BARANG) DALAM TRANSAKSI
const items = ref([]);

// MODAL CARI PRODUK
const showCariProduk = ref(false);
const products = ref([]);
const search = ref("");

// Load produk
async function loadProducts() {
  const res = await axios.get("/api/products");
  products.value = res.data.data;
}

// buka modal cari barang
function openCariBarang() {
  loadProducts();
  showCariProduk.value = true;
}

// pilih barang dari modal
function pilihProduk(p) {
  // tambahkan ke UI dulu
  items.value.push({
    product_id: p.id,
    kode: p.kode,
    nama: p.nama,
    qty: 1,
    satuan: p.satuan || "-",
    harga: p.harga_jual,
    disc: 0
  });

  // refresh tampilan
  showCariProduk.value = false;
  refreshTable();

  // kirim ke backend hanya jika draftId tersedia
  if (!draftId.value) {
    console.error("Draft ID belum tersedia — item tidak disimpan ke DB.");
    return;
  }

  // POST item draft ke backend (async, tanpa blocking UI)
  axios.post(`/api/transaksi_penjualans/${draftId.value}/add-item-draft`, {
    penjualan_id: draftId.value,
    product_id: p.id,
    qty: 1,
    harga_jual: p.harga_jual,
    diskon: 0
  }).then(res => {
    console.log("Draft item saved", res.data);
    // opsional: reload items from server to sync IDs (jika butuh)
    // loadDraftItems();
  }).catch(err => {
    console.error("Gagal menyimpan item draft:", err);
    // optional rollback UI: hapus item terakhir atau beri notifikasi
    Swal.fire("Gagal menyimpan item ke draft", "", "error");
  });
}

// filter produk
const filteredProducts = computed(() => {
  if (!search.value) return products.value;
  const q = search.value.toLowerCase();
  return products.value.filter(p =>
    (p.nama || "").toLowerCase().includes(q) ||
    (p.kode || "").toLowerCase().includes(q)
  );
});

// HITUNG TOTAL ITEM=
function getTotalItem(item) {
  const hargaSetelahDisc = item.harga - (item.harga * (item.disc || 0) / 100);
  return item.qty * hargaSetelahDisc;
}

// TOTAL SEMUA
const totalSemua = computed(() =>
  items.value.reduce((sum, item) => sum + getTotalItem(item), 0)
);

// HAPUS ITEM
async function hapusItem(i) {
  const confirm = await Swal.fire({
    title: "Hapus item?",
    text: "Item ini akan dihapus.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Hapus",
    cancelButtonText: "Batal"
  });

  if (confirm.isConfirmed) {
    items.value.splice(i, 1);
  }
}

// PAGINASI
const perPage = ref(10);
const currentPage = ref(1);

const filteredItems = computed(() => items.value);

const totalPages = computed(() =>
  Math.max(1, Math.ceil(filteredItems.value.length / perPage.value))
);

const paginatedItems = computed(() => {
  const start = (currentPage.value - 1) * perPage.value;
  return filteredItems.value.slice(start, start + perPage.value);
});

const startIndex = computed(() => (currentPage.value - 1) * perPage.value);

function changePage(p) {
  if (p < 1) p = 1;
  if (p > totalPages.value) p = totalPages.value;
  currentPage.value = p;
}

// GENERATE KODE TRANSAKSI
const generateKode = async () => {
  try {
    const resp = await axios.get("/api/generate-kode-penjualans");
    form.kode_transaksi = resp.data.kode_transaksi;
  } catch (error) {
    console.error("Gagal generate kode:", error);

    // kirim error ke backend untuk dicatat
    axios.post("/api/log-error", {
      message: "Gagal generate kode penjualan",
      error: error.response?.data || error.message
    });

    Swal.fire("Error!", "Gagal membuat kode transaksi.", "error");
  }
};



// GEN TANGGAL
const generateTanggal = () => {
  const now = new Date();
  const y = now.getFullYear();
  const m = String(now.getMonth() + 1).padStart(2, "0");
  const d = String(now.getDate()).padStart(2, "0");
  const h = String(now.getHours()).padStart(2, "0");
  const min = String(now.getMinutes()).padStart(2, "0");
  const s = String(now.getSeconds()).padStart(2, "0");
  form.tanggal_transaksi = `${y}-${m}-${d} ${h}:${min}:${s}`;
};

// =============================
// FORMAT RUPIAH
// =============================
function formatRupiah(v) {
  return new Intl.NumberFormat("id-ID").format(v);
}

// MODAL PEMBAYARAN
const showPembayaran = ref(false);
const bayarForm = reactive({
  cash: 0
});

const kembalian = computed(() => {
  return bayarForm.cash ? bayarForm.cash - totalSemua.value : 0;
});

// OPEN PEMBAYARAN (VALIDASI)
function openPembayaran() {
  if (!items.value.length) {
    Swal.fire("Belum ada barang!", "", "warning");
    return;
  }

  if (!form.sales_id) {
    Swal.fire("Sales belum dipilih!", "", "warning");
    return;
  }

 if (!isManualPelanggan.value && !form.pelanggan_id) {
    Swal.fire("Pelanggan belum dipilih!", "", "warning");
    return;
  }

  if (isManualPelanggan.value && !form.pelanggan_nama) {
    Swal.fire("Nama pelanggan (manual) belum diisi!", "", "warning");
    return;
  }

  showPembayaran.value = true;
}

// SUBMIT PEMBAYARAN
async function submitPembayaran() {
  if (bayarForm.cash < totalSemua.value) {
  showPembayaran.value = false;   // <-- ini yang kurang
  await Swal.fire("Pembayaran kurang!", "", "error");
  return;
}


  try {
    showPembayaran.value = false;

    const res = await axios.post("/api/transaksi_penjualans", {
      kode_transaksi: form.kode_transaksi,
      tanggal_transaksi: form.tanggal_transaksi,
      // pelanggan
  pelanggan_id: isManualPelanggan.value ? null : form.pelanggan_id,
pelanggan_nama: isManualPelanggan.value ? form.pelanggan_nama : null,

      sales_id: form.sales_id,
      keterangan: form.keterangan,
      items: items.value,
      total_harga: totalSemua.value,
      bayar: bayarForm.cash,
      diterima: bayarForm.cash,
      kembalian: kembalian.value
    });

    const id = res.data.id;

    Swal.fire({
      title: "Berhasil!",
      text: "Transaksi berhasil disimpan!",
      icon: "success"
    }).then(() => {
     window.open(`http://localhost:8000/api/transaksi/struk/${id}`, "_blank");
      resetForm();
    });

  } catch (error) {
  console.log("ERROR RESPONSE:", error.response);
  console.log("DATA:", error.response.data);

  Swal.fire({
    title: "Gagal menyimpan",
    text: error.response?.data?.message || "Terjadi kesalahan",
    icon: "error"
  });
}
}

// RESET FORM
function resetForm() {
  generateKode();
  generateTanggal();
 form.sales_id = "";
form.pelanggan_id = "";
 pelangganMode.value = "pilih";
  pelangganManual.value = "";
  form.keterangan = "";
  items.value = [];
  refreshTable();
}

// REFRESH TABLE
function refreshTable() {
  nextTick(() => {});
}

// ON MOUNT
onMounted(() => {
  createDraftPenjualan();
  generateKode();
  generateTanggal();
  loadPelanggan();
  loadSales();
});
</script>

<style scoped>
.table td, .table th { vertical-align: middle; }

.total-box {
  background:#e9f2ff;
  border-radius:12px;
  padding:25px;
}
.total-box .total-label { font-size:16px; }
.total-box .total-value { font-size:36px; font-weight:700; }

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.4);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.modal-box {
  background: white;
  width: 420px;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.2);
}
</style>
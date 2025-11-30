<template>
  <div class="container mt-4">
    <div class="card p-4 shadow-sm">
      <h4 class="mb-3 text-primary">Proses Pembelian</h4>

          <!-- // HEADER (KODE, TANGGAL, SUPPLIER, + BUTTON CARI PRODUK) -->
      <div class="row align-items-start mb-3">

        <!-- === LEFT SIDE FORM === -->
        <div class="col-md-8">

          <!-- KODE TRANSAKSI -->
          <div class="mb-2">
            <input type="hidden" v-model="form.kode">
          </div>

          <!-- TANGGAL TRANSAKSI -->
          <div class="mb-2">
            <label class="fw-bold">Tanggal Transaksi</label>
            <input type="text" class="form-control" v-model="form.tanggal" readonly>
          </div>

          <!-- SUPPLIER -->
          <div class="mb-2">
            <label class="fw-bold">Supplier</label>
            <select v-model="form.supplier_id" class="form-select">
              <option value="">Pilih Supplier</option>
              <option 
                v-for="s in suppliers" 
                :key="s.id" 
                :value="s.id"
              >
                {{ s.kode }} - {{ s.name }}
              </option>
            </select>
          </div>

          <!-- BUTTON CARI PRODUK -->
          <div class="mb-2">
            <button class="btn btn-sm btn-primary" @click="showCariProduk = true">
              Cari Produk
            </button>
          </div>
        </div>

        <!-- === RIGHT SIDE TOTAL BOX === -->
        <div class="col-md-4">
          <div 
            class="p-3" 
            style="background:#e9f2ff; border-radius:8px; text-align:right;"
          >
            <div style="font-size:14px;">TOTAL:</div>
            <div style="font-size:36px; font-weight:700;">
              {{ formatRupiah(grandTotal) }}
            </div>
          </div>
        </div>
      </div>

           <!-- SHOW ENTRIES + SEARCH -->
      <div class="d-flex justify-content-between align-items-center mb-3">

        <!-- SHOW ENTRIES -->
        <div class="d-flex align-items-center">
          <label class="me-2 mb-0">Show</label>

          <select 
            class="form-select form-select-sm"
            v-model.number="perPage"
            style="width:70px;"
          >
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
          </select>

          <label class="ms-2 mb-0">entries</label>
        </div>

        <!-- SEARCH BOX -->
        <div style="width: 250px;">
          <input
            type="text"
            class="form-control"
            placeholder="Search..."
            v-model="search"
          />
        </div>
      </div>

           <!-- TABLE LIST ITEM PEMBELIAN -->
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm rounded">
          
          <!-- TABLE HEADER -->
          <thead class="table-light">
            <tr>
              <th style="width:50px;">No</th>
              <th>Nama Produk</th>
              <th style="width:120px;">Harga Pokok</th>
              <th style="width:90px;">Qty</th>
              <th style="width:120px;">Diskon</th>
              <th style="width:150px;">Total</th>
              <th style="width:80px;">Aksi</th>
            </tr>
          </thead>

          <!-- TABLE BODY -->
          <tbody>
            <tr 
              v-for="(item, i) in paginatedItems" 
              :key="item.id + '-' + i"
            >
              <!-- NOMOR -->
              <td>{{ startIndex + i + 1 }}</td>

              <!-- NAMA PRODUK -->
              <td>{{ item.nama }}</td>

              <!-- HARGA BELI -->
              <td>{{ formatRupiah(item.harga_pokok) }}</td>

              <!-- QTY -->
              <td>
                <input 
                  type="number" 
                  class="form-control form-control-sm"
                  min="1"
                  v-model.number="item.qty"
                  @input="updateTotalItem(item)"
                >
              </td>

              <!-- DISKON -->
              <td>
                <input 
                  type="number" 
                  class="form-control form-control-sm"
                  min="0" 
                  max="100"
                  v-model.number="item.diskon_persen"
                  @input="updateTotalItem(item)"
                >
              </td>

              <!-- TOTAL -->
              <td>{{ formatRupiah(item.total) }}</td>

              <!-- AKSI -->
              <td class="text-center">
                <button 
                  class="btn btn-outline-danger btn-sm"
                  @click="removeItem(i + (currentPage-1)*perPage)"
                >
                  Hapus
                </button>
              </td>
            </tr>

            <!-- JIKA BELUM ADA ITEM -->
            <tr v-if="form.items.length === 0">
              <td colspan="8" class="text-center py-3">
                Belum ada produk dipilih.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

           <!-- PAGINATION + INFO -->
      <div class="d-flex align-items-center justify-content-between">
        
        <!-- INFO SHOWING -->
        <div>
          Showing {{ startIndex + 1 }} 
          to {{ Math.min(startIndex + paginatedItems.length, form.items.length) }} 
          of {{ form.items.length }} entries
        </div>

        <!-- PAGINATION BUTTONS -->
        <nav>
          <ul class="pagination pagination-sm mb-0">

            <!-- PREV -->
            <li class="page-item" :class="{ disabled: currentPage === 1 }">
              <button class="page-link" @click="changePage(currentPage - 1)">
                ‹
              </button>
            </li>

            <!-- PAGE NUMBER -->
            <li 
              class="page-item" 
              v-for="p in totalPages" 
              :key="p" 
              :class="{ active: p === currentPage }"
            >
              <button class="page-link" @click="changePage(p)">
                {{ p }}
              </button>
            </li>

            <!-- NEXT -->
            <li class="page-item" :class="{ disabled: currentPage === totalPages }">
              <button class="page-link" @click="changePage(currentPage + 1)">
                ›
              </button>
            </li>
          </ul>
        </nav>
      </div>

           <!-- BUTTON PROSES (BUKA MODAL) -->
      <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-outline-primary" @click="openPembayaran">
          PROSES
        </button>
      </div>

           <!-- MODAL PEMBAYARAN -->
      <div v-if="showModal" class="modal-backdrop">
        <div class="modal-box">

          <h4 class="mb-3 fw-bold">Proses Pembayaran</h4>

          <!-- TOTAL AKHIR -->
          <div class="mb-3">
            <label>Total Akhir</label>
            <input 
              type="text" 
              class="form-control" 
              :value="formatRupiah(grandTotal)" 
              readonly
            >
          </div>

          <!-- PEMBAYARAN -->
          <div class="mb-3">
            <label>Pembayaran (Cash)</label>
            <input 
              type="number" 
              class="form-control" 
              v-model.number="form.pembayaran" 
              placeholder="Masukkan nominal"
            >
          </div>

          <!-- KEMBALIAN -->
          <div class="mb-3">
            <label>Kembalian</label>
            <input 
              type="text" 
              class="form-control" 
              :value="formatRupiah(kembalian)" 
              readonly
            >
          </div>

          <!-- BUTTON -->
          <div class="text-end mt-3">
            <button class="btn btn-secondary me-2" @click="closeModal">
              Batal
            </button>
            <button class="btn btn-primary" @click="submitPembayaran">
              Bayar
            </button>
          </div>
        </div>
      </div>
    </div>

         <!-- MODAL CARI PRODUK -->
    <div 
      v-if="showCariProduk" 
      class="modal fade show d-block"
      style="background:rgba(0,0,0,0.4);"
    >
      <div class="modal-dialog modal-xl">
        <div class="modal-content p-3">

          <!-- HEADER MODAL -->
          <div class="d-flex justify-content-between mb-2">
            <h5 class="m-0">Cari Produk</h5>
            <button class="btn btn-sm btn-secondary" @click="showCariProduk = false">
              X
            </button>
          </div>

          <!-- TABLE PRODUK -->
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th>Kode</th>
                  <th>Nama Produk</th>
                  <th>Harga Pokok</th>
                  <th>Stok Akhir</th>
                  <th style="width:80px;">Aksi</th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="p in filteredProducts" :key="p.id">
                  <td>{{ p.kode }}</td>
                  <td>{{ p.nama }}</td>
                   <td>
  <input 
    type="text"
    class="form-control form-control-sm"
    :value="formatRupiah(p.harga_pokok)"
    @input="updateHargaBeli(p, $event.target.value)"
    style="width:120px;text-align:right;"
  >
</td>

                  <td>{{ p.stok }}</td>
                  <td>
                    <button 
                      class="btn btn-primary btn-sm" 
                      @click="pilihProduk(p)"
                    >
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
 // IMPORT MODULE
import Swal from "sweetalert2";
import { ref, onMounted, computed } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const router = useRouter();
// const pembelianDraftId = ref(null);


 //SETUP AXIOS (TOKEN + BASE URL)
axios.defaults.baseURL = "http://localhost:8000";
axios.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

 // FORM STATE (DATA UTAMA TRANSAKSI PEMBELIAN)
const form = ref({
  id: null,   
  kode: "",
  tanggal: "",
  supplier_id: "",
  pembayaran: 0,
  kembalian: 0,
  items: [], // daftar barang yang dipilih
});

 //DATA LIST (SUPPLIER + PRODUK)
const suppliers = ref([]);
const products = ref([]);

 // UI STATE (MODAL)
const showCariProduk = ref(false);
const showModal = ref(false);

 // PAGINATION DATA
const perPage = ref(10);
const currentPage = ref(1);
const search = ref("");

// GENERATE KODE PEMBELIAN
const generateKode = async () => {
  const resp = await axios.get("/api/generate-kode-pembelian");
  form.value.kode = resp.data.kode;
};

 // GENERATE TANGGAL OTOMATIS (FORMAT: YYYY-MM-DD HH:mm:ss)
const generateTanggal = () => {
  const now = new Date();
  const y = now.getFullYear();
  const m = String(now.getMonth() + 1).padStart(2, "0");
  const d = String(now.getDate()).padStart(2, "0");
  const h = String(now.getHours()).padStart(2, "0");
  const min = String(now.getMinutes()).padStart(2, "0");
  const s = String(now.getSeconds()).padStart(2, "0");

  form.value.tanggal = `${y}-${m}-${d} ${h}:${min}:${s}`;
};

const draftId = ref(null);

// BUAT DRAFT PEMBELIAN KOSONG (DAN DAPATKAN ID-NYA)
const createDraftPembelian = async () => {
  try {
    const resp = await axios.post("/api/pembelians/create-draft");
    draftId.value = resp.data.id; // <--- SIMPAN INI// ⬅⬅⬅ SIMPAN DRAFT ID DI SINI
    console.log("Draft ID:", form.value.id);
  } catch (e) {
    console.error("Gagal membuat draft:", e);
  }
};



 // LOAD DATA SUPPLIER
const loadSuppliers = async () => {
  try {
    const resp = await axios.get("/api/suppliers");
    suppliers.value = resp.data.data;
  } catch (e) {
    console.warn(e);
  }
};

// LOAD DATA PRODUK
const loadProducts = async () => {
  try {
    const resp = await axios.get("/api/products");
    products.value = resp.data.data;
  } catch (e) {
    console.warn(e);
  }
};

 // PILIH PRODUK DARI MODAL CARI PRODUK
const pilihProduk = async (p) => {
  const item = {
    id: p.id,
    nama: p.nama,
    harga_pokok: Number(p.harga_pokok) || 0,
    qty: 1,
    diskon_persen: 0,
    total: Number(p.harga_pokok) || 0,
  };

  form.value.items.push(item);

  // PENTING!!!
  if (!draftId.value) {
    console.error("Draft ID belum ada!");
    return;
  }

  try {
    await axios.post(`/api/pembelians/${draftId.value}/add-item-draft`, {
      pembelian_id: draftId.value,
      product_id: p.id,
      qty: 1,
      harga_pokok: p.harga_pokok,
    });

    console.log("Draft item saved");
  } catch (err) {
    console.error("Gagal menyimpan draft:", err);
  }

  showCariProduk.value = false;
};


 // UPDATE TOTAL ITEM (HARGA * QTY - DISKON)
const updateTotalItem = (item) => {
  const subtotal = Number(item.harga_pokok) * Number(item.qty || 0);
  const diskon = subtotal * (Number(item.diskon_persen || 0) / 100);
  item.total = Math.max(0, subtotal - diskon);
};

//HAPUS ITEM BELANJA
const removeItem = (index) => {
  form.value.items.splice(index, 1);

  // jika item dihapus sehingga halaman jadi kosong
  if (startIndex >= form.value.items.length && currentPage.value > 1)
    currentPage.value--;
};

 // HITUNG GRAND TOTAL (SEMUA ITEM)
const grandTotal = computed(() => {
  return form.value.items.reduce((s, it) => s + (Number(it.total) || 0), 0);
});

//HITUNG KEMBALIAN PEMBAYARAN
const kembalian = computed(() => {
  if (!form.value.pembayaran) return 0;
  return form.value.pembayaran - grandTotal.value;
});

function openPembayaran() {

  // Validasi barang
  if (form.value.items.length === 0) {
    Swal.fire("Belum ada barang!", "", "warning");
    return;
  }

  // Validasi supplier
  if (!form.value.supplier_id) {
    Swal.fire("Supplier belum dipilih!", "", "warning");
    return;
  }

  // Jika semua validasi lolos → baru tampilkan modal
  showModal.value = true;
}


 //SUBMIT PEMBAYARAN (SIMPAN KE DATABASE)
async function submitPembayaran() {
  if (form.value.pembayaran < grandTotal.value) {
    // Tutup dulu modal
    showModal.value = false;

    await Swal.fire("Pembayaran kurang!", "", "error");
    return;
  }

  // Lanjut simpan transaksi
  showModal.value = false;
  
  // ... lanjutkan proses axios POST



  // Tutup modal input pembayaran
  showModal.value = false;

  // Data yang dikirim ke backend
  const payload = {
    kode: form.value.kode,
    supplier_id: form.value.supplier_id,
    tanggal: form.value.tanggal,
    total: grandTotal.value,
    pembayaran: form.value.pembayaran,
    kembalian: form.value.pembayaran - grandTotal.value,
    detail: form.value.items.map((i) => ({
      product_id: i.id,
      qty: i.qty,
      harga_pokok: i.harga_pokok,
      diskon: i.diskon_persen,
      total: i.total,
    })),
  };

  try {
    const resp = await axios.post("/api/pembelians", payload);

    const id = resp.data.id; // ID pembelian untuk cetak struk

    Swal.fire({
      title: "Berhasil!",
      text: "Transaksi berhasil disimpan!",
      icon: "success",
      confirmButtonColor: "#28a745",
    }).then(() => {
      window.open(`http://localhost:8000/pembelian/struk/${id}`, "_blank");
      router.push({ name: "Pembelian" });
    });

  } catch (err) {
    console.error(err);
    Swal.fire("Gagal menyimpan transaksi", "", "error");
  }
};

 //CLOSE MODAL PEMBAYARAN
const closeModal = () => {
  showModal.value = false;
  form.value.pembayaran = 0;
};

 //FILTER PENCARIAN ITEM DI TABEL
const filteredItems = computed(() => {
  if (!search.value) return form.value.items;
  const q = search.value.toLowerCase();

  return form.value.items.filter((i) =>
    (i.nama || "").toLowerCase().includes(q)
  );
});

 // PAGINATION (TOTAL HALAMAN)
const totalPages = computed(() =>
  Math.max(1, Math.ceil(filteredItems.value.length / perPage.value))
);

 // DATA ITEM YANG DITAMPILKAN (SLICING)
const paginatedItems = computed(() => {
  const start = (currentPage.value - 1) * perPage.value;
  return filteredItems.value.slice(start, start + perPage.value);
});

 // INDEX AWAL UNTUK PAGINATION
const startIndex = computed(() => 
  (currentPage.value - 1) * perPage.value
);

 //GANTI HALAMAN PAGINATION
const changePage = (p) => {
  if (p < 1) p = 1;
  if (p > totalPages.value) p = totalPages.value;
  currentPage.value = p;
};

 // FILTER PRODUK (SAAT CARI DI MODAL PRODUK)

const filteredProducts = computed(() => {
  if (!search.value) return products.value;

  const q = search.value.toLowerCase();

  return products.value.filter(
    (p) =>
      (p.nama || "").toLowerCase().includes(q) ||
      (p.kode || "").toLowerCase().includes(q)
  );
});

 //FORMAT KE RUPIAH (1.000.000)
const formatRupiah = (num) => {
  return Number(num || 0).toLocaleString("id-ID");
};

// Hapus semua karakter kecuali angka
const onlyNumber = (str) => {
  return Number(String(str).replace(/[^0-9]/g, "")) || 0;
};

const updateHargaBeli = (produk, val) => {
  const angka = onlyNumber(val);
  produk.harga_pokok = angka;

  const item = form.value.items.find(i => i.id === produk.id);
  if (item) {
    item.harga_pokok = angka;
    item.total = angka * item.qty;
  }
};



 //ON MOUNTED (LOAD AWAL)
onMounted(() => {
createDraftPembelian();
  generateKode();
  generateTanggal();
  loadSuppliers();
  loadProducts();
});
</script>


<style scoped>
.card { border-radius:10px; }
.table td, .table th { vertical-align: middle; }

.col-md-8 input.form-control,
.col-md-8 select.form-select {
  max-width: 350px;
}

.total-box {
  background:#e9f2ff;
  border-radius:12px;
  padding:25px;
}
.total-box .total-label { font-size:16px; }
.total-box .total-value { font-size:42px; font-weight:800; }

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
<template>
  <div class="container mt-4">

         <!-- HEADER: Judul halaman & tombol tambah data -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="text-primary fw-bold">Kas Masuk</h3>
      <div>
       <button class="btn btn-outline-primary btn-sm" @click="showAddModal = true">
  <i class="bi bi-plus"></i> Tambah Data
</button>

      </div>
    </div>

         <!-- TOOLS: Show entries & Search -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="d-flex align-items-center">
        <span>Show</span>
        <select v-model="perPage" class="form-select mx-2" style="width: 80px">
          <option v-for="n in [5,10,25,50,100]" :key="n" :value="n">
            {{ n }}
          </option>
        </select>
        <span>entries</span>
      </div>

      <div style="width: 250px">
        <input
          type="text"
          class="form-control"
          placeholder="Search..."
          v-model="search"/>
      </div>
    </div>

         <!-- TABLE: Tabel daftar kas masuk -->
    <div class="table-responsive">
      <table class="table table-hover shadow-sm rounded">
      <thead class="table-light">
       <tr>
        <th class="text-center" style="width: 50px;">No</th>
        <th class="text-center">Nama Pelanggan</th>
        <th class="text-center">Nominal</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center" style="width: 130px;">Aksi</th>
       </tr>
      </thead>

       <tbody>
        <tr v-for="(kas, index) in paginated" :key="kas.id">
         <td class="text-center">
          {{ index + 1 + ((page - 1) * perPage) }}
         </td>

        <td class="text-center">
          {{ kas.nama_pelanggan }}
        </td>

        <td class="text-center">
          Rp {{ formatCurrency(kas.jumlah) }}
        </td>

        <td class="text-center">
           {{ kas.keterangan_kas }}
        </td>

        <td class="text-center">
           {{ formatDate(kas.tanggal) }}
        </td>

        <td class="text-center">

             <!-- ACTION BUTTON: Hapus data kas masuk -->
        <button class="btn btn-outline-danger btn-sm" @click="hapus(kas.id)">
          Hapus
        </button>
       </td>
      </tr>
   </tbody>
  </table>
   </div>

    <!-- ========================
         FOOTER: Pagination dan info show entries
    ======================== -->
    <div class="d-flex justify-content-between align-items-center mt-3">
      <span class="text-muted">
        Showing {{ startEntry }} to {{ endEntry }} of {{ filtered.length }} entries
      </span>

      <!-- Prev -->
           <nav>
  <ul class="pagination mb-0">

    <!-- Tombol PREV -->
    <li :class="['page-item', page === 1 ? 'disabled' : '']">
      <button class="page-link" @click="goToPage(page - 1)">«</button>
    </li>

    <!-- HANYA 1 ANGKA SAJA -->
    <li class="page-item active">
      <span class="page-link">{{ page }}</span>
    </li>

    <!-- Tombol NEXT -->
    <li :class="['page-item', page === totalPages ? 'disabled' : '']">
      <button class="page-link" @click="goToPage(page + 1)">»</button>
    </li>

  </ul>
</nav>

    </div>

    <!-- ========================
         MODAL: Form tambah/edit kas masuk
    ======================== -->
    <div
      class="modal fade"
      tabindex="-1"
      :class="{ show: showAddModal }"
      style="display: block;"
      v-if="showAddModal">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Tambah Data Kas Masuk</h5>
            <button class="btn-close" @click="closeAddModal"></button>
          </div>

          <div class="modal-body">
            <!-- INPUT: Nama Pelanggan -->
            <div class="mb-3">
              <label>Nama Pelanggan</label>
              <input v-model="form.nama_pelanggan" type="text" class="form-control" />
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

            <!-- INPUT: Keterangan -->
            <div class="mb-3">
              <label>Keterangan</label>
              <textarea v-model="form.keterangan_kas" class="form-control"></textarea>
            </div>

            <!-- INPUT: Tanggal -->
            <div class="mb-3">
              <label>Tanggal</label>
              <input v-model="form.tanggal" type="date" class="form-control" />
            </div>
          </div>

          <!-- FOOTER MODAL: Tombol Batal & Simpan -->
          <div class="modal-footer">
            <button class="btn btn-secondary" @click="closeAddModal">Batal</button>
            <button class="btn btn-primary" @click="saveKasMasuk">Simpan</button>
          </div>

        </div>
      </div>
    </div>

  </div>
</template>

<script>
import Swal from "sweetalert2";
import axios from "axios";

export default {
  data() {
    return {
      // ========================
      // DATA STATE
      // ========================
      kas: [],               // Array data kas masuk
      search: "",            // Keyword search
      perPage: 10,           // Jumlah data per halaman
      page: 1,               // Halaman saat ini

      showAddModal: false,   // Kontrol tampil/tidaknya modal

      // FORM MODEL
      form: {
        nama_pelanggan: "",
        jumlah: "",
        keterangan_kas: "",
        tanggal: "",
      },
    };
  },

  computed: {
    // ========================
    // FILTERED: Data hasil pencarian
    // ========================
    filtered() {
      const s = this.search.toLowerCase();
      return this.kas.filter(
        (k) =>
          (k.nama_pelanggan || "").toLowerCase().includes(s) ||
          (k.keterangan_kas || "").toLowerCase().includes(s)
      );
    },

    // ========================
    // TOTAL PAGES: Hitung jumlah total halaman
    // ========================
    totalPages() {
      return Math.ceil(this.filtered.length / this.perPage);
    },

    // ========================
    // PAGINATED: Data yang tampil per halaman
    // ========================
    paginated() {
      const start = (this.page - 1) * this.perPage;
      return this.filtered.slice(start, start + this.perPage);
    },

    // ========================
    // START ENTRY & END ENTRY
    // ========================
    startEntry() {
      return this.filtered.length === 0
        ? 0
        : (this.page - 1) * this.perPage + 1;
    },

    endEntry() {
      return Math.min(this.page * this.perPage, this.filtered.length);
    },
  },

  methods: {
    // ========================
    // LOAD KAS: Ambil data kas masuk dari API
    // ========================
    async loadKas() {
      const token = localStorage.getItem("token");

      const res = await axios.get("http://localhost:8000/api/kas_masuks", {
        headers: { Authorization:  `Bearer ${token} ` },
      });

      this.kas = res.data;
    },

    goToPage(number) {
  if (number < 1 || number > this.totalPages) return;
  this.page = number;
},


    // ========================
    // FORMAT CURRENCY: Format angka menjadi Rp 1.000,00
    // ========================
    formatCurrency(value) {
      return new Intl.NumberFormat("id-ID").format(value);
    },

    // ========================
    // FORMAT DATE: Format tanggal menjadi dd-mm-yyyy
    // ========================
    formatDate(date) {
      const d = new Date(date);
      const day = String(d.getDate()).padStart(2, "0");
      const month = String(d.getMonth() + 1).padStart(2, "0");
      const year = d.getFullYear();
      return  `${day}-${month}-${year} `;
    },

    // ========================
    // FORMAT INPUT NOMINAL: Memformat input saat mengetik
    formatInputNominal() {
      let num = this.form.jumlah.replace(/[^\d]/g, "");
      this.form.jumlah = new Intl.NumberFormat("id-ID").format(num);
    },

    // ========================
    // CLEAR NUMBER: Hapus format sebelum dikirim ke backend
    // ========================
    clearNumber(str) {
      return Number(str.replace(/[^\d]/g, ""));
    },

    // ========================
    // CLOSE MODAL: Tutup modal tambah/edit
    // ========================
    closeAddModal() {
      this.showAddModal = false;
    },

    // ========================
    // SAVE KAS MASUK: Simpan data baru & tampilkan SweetAlert sukses
    // ========================
    async saveKasMasuk() {
      const token = localStorage.getItem("token");

      const payload = {
        nama_pelanggan: this.form.nama_pelanggan,
        jumlah: this.clearNumber(this.form.jumlah),
        keterangan_kas: this.form.keterangan_kas,
        tanggal: this.form.tanggal,
      };

      await axios.post("http://localhost:8000/api/kas_masuks", payload, {
        headers: { Authorization:  `Bearer ${token} ` },
      });

      this.closeAddModal();
      this.loadKas();

      Swal.fire({
        icon: "success",
        title: "Berhasil!",
        text: "Data kas masuk berhasil disimpan.",
        timer: 1500,
        showConfirmButton: false,
      });
    },

    // ========================
    // HAPUS KAS MASUK: Hapus data & konfirmasi SweetAlert
    // ========================
    async hapus(id) {
      Swal.fire({
        title: "Yakin ingin menghapus?",
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal",
      }).then(async (result) => {
        if (result.isConfirmed) {
          const token = localStorage.getItem("token");

          await axios.delete( `http://localhost:8000/api/kas_masuks/${id} `, {
            headers: { Authorization:  `Bearer ${token} ` },
          });

          this.loadKas();

          Swal.fire({
            icon: "success",
            title: "Terhapus!",
            text: "Data kas masuk sudah dihapus.",
            timer: 1500,
            showConfirmButton: false,
          });
        }
      });
    },
  },

  // ========================
  // MOUNTED: Load data kas masuk saat component pertama kali dijalankan
  // ========================
  mounted() {
    this.loadKas();
  },
};
</script>

<style scoped>
/* ========================
   STYLE TABLE
======================== */
.table {
  border-radius: 10px;
  overflow: hidden;
}

td, th {
  vertical-align: middle !important;
  padding-top: 12px !important;
  padding-bottom: 12px !important;
}

/* ========================
   MODAL BACKGROUND
======================== */
.modal {
  background: rgba(0, 0, 0, 0.5);
}

/* ========================
   PAGINATION STYLE
======================== */
.pagination .page-item.active .page-link {
  background-color: #0d6efd;
}

.pagination .page-link {
  cursor: pointer;
}
</style>
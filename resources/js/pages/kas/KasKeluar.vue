<template>
  <div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="text-primary fw-bold">Kas Keluar</h3>

      <div>
       <button class="btn btn-outline-primary btn-sm" @click="showAddModal = true">
  <i class="bi bi-plus"></i> Tambah Data
</button>
      </div>
    </div>

    <!-- TOOLS: SHOW ENTRIES & SEARCH -->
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

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table table-hover shadow-sm rounded">
      <thead class="table-light">
       <tr>
        <th class="text-center" style="width: 50px;">No</th>
        <th class="text-center">Nama Penerima</th>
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
          {{ kas.nama_penerima }}
        </td>

        <td class="text-center">
          Rp {{ formatCurrency(kas.jumlah) }}
        </td>

        <td class="text-center">
           {{ kas.keterangan }}
        </td>

        <td class="text-center">
           {{ formatDate(kas.tanggal) }}
        </td>

        <td class="text-center">
        <button class="btn btn-outline-danger btn-sm" @click="hapus(kas.id)">
          Hapus
        </button>
       </td>
      </tr>
   </tbody>
  </table>
   </div>

    <!-- FOOTER -->
    <div class="d-flex justify-content-between align-items-center mt-3">
      <span class="text-muted">
        Showing {{ startEntry }} to {{ endEntry }} of {{ filtered.length }} entries
      </span>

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

    <!-- MODAL -->
    <div
      class="modal fade"
      tabindex="-1"
      :class="{ show: showAddModal }"
      style="display: block;"
      v-if="showAddModal">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Tambah Data Kas Keluar</h5>
            <button class="btn-close" @click="closeAddModal"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <label>Nama Penerima</label>
              <input v-model="form.nama_penerima" type="text" class="form-control" />
            </div>

            <div class="mb-3">
              <label>Nominal</label>
              <input
                v-model="form.jumlah"
                @input="formatInputNominal"
                type="text"
                class="form-control"/>
            </div>

            <div class="mb-3">
              <label>Keterangan</label>
              <textarea v-model="form.keterangan" class="form-control"></textarea>
            </div>

            <div class="mb-3">
              <label>Tanggal</label>
              <input v-model="form.tanggal" type="date" class="form-control" />
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="closeAddModal">Batal</button>
            <button class="btn btn-primary" @click="saveKasKeluar">Simpan</button>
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
      kas: [],
      search: "",
      perPage: 10,
      page: 1,

      showAddModal: false,

      form: {
        nama_penerima: "",
        jumlah: "",
        keterangan: "",
        tanggal: "",
      },
    };
  },

  computed: {
    filtered() {
      const s = this.search.toLowerCase();
      return this.kas.filter(
        (k) =>
          (k.nama_penerima || "").toLowerCase().includes(s) ||
          (k.keterangan || "").toLowerCase().includes(s)
      );
    },

    totalPages() {
      return Math.ceil(this.filtered.length / this.perPage);
    },

    paginated() {
      const start = (this.page - 1) * this.perPage;
      return this.filtered.slice(start, start + this.perPage);
    },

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
    async loadKas() {
      const token = localStorage.getItem("token");

      const res = await axios.get("http://localhost:8000/api/kas_keluars", {
        headers: { Authorization: `Bearer ${token}` },
      });

      this.kas = res.data;
    },

    goToPage(number) {
  if (number < 1 || number > this.totalPages) return;
  this.page = number;
},

    formatCurrency(value) {
      return new Intl.NumberFormat("id-ID").format(value);
    },

    formatDate(date) {
      const d = new Date(date);
      const day = String(d.getDate()).padStart(2, "0");
      const month = String(d.getMonth() + 1).padStart(2, "0");
      const year = d.getFullYear();
      return `${day}-${month}-${year}`;
    },

    formatInputNominal() {
      let num = this.form.jumlah.replace(/[^\d]/g, "");
      this.form.jumlah = new Intl.NumberFormat("id-ID").format(num);
    },

    clearNumber(str) {
      return Number(str.replace(/[^\d]/g, ""));
    },

    closeAddModal() {
      this.showAddModal = false;
    },

    // SIMPAN + SWEETALERT SUKSES
    async saveKasKeluar() {
      const token = localStorage.getItem("token");

      const payload = {
        nama_penerima: this.form.nama_penerima,
        jumlah: this.clearNumber(this.form.jumlah),
        keterangan: this.form.keterangan,
        tanggal: this.form.tanggal,
      };

      await axios.post("http://localhost:8000/api/kas_keluars", payload, {
        headers: { Authorization: `Bearer ${token}` },
      });

      this.closeAddModal();
      this.loadKas();

      Swal.fire({
        icon: "success",
        title: "Berhasil!",
        text: "Data kas keluar berhasil disimpan.",
        timer: 1500,
        showConfirmButton: false,
      });
    },

    // HAPUS + SWEETALERT KONFIRMASI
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

          await axios.delete(`http://localhost:8000/api/kas_keluars/${id}`, {
            headers: { Authorization: `Bearer ${token}` },
          });

          this.loadKas();

          Swal.fire({
            icon: "success",
            title: "Terhapus!",
            text: "Data kas keluar sudah dihapus.",
            timer: 1500,
            showConfirmButton: false,
          });
        }
      });
    },
  },

  mounted() {
    this.loadKas();
  },
};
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

.modal {
  background: rgba(0, 0, 0, 0.5);
}

.pagination .page-item.active .page-link {
  background-color: #0d6efd;
}

.pagination .page-link {
  cursor: pointer;
}
</style>
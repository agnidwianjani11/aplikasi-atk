<template>
  <div class="container mt-4">
    <h3 class="fw-bold text-primary mb-3">User Management</h3>

    <button class="btn btn-primary mb-3" @click="openAddModal">
      Tambah User
    </button>

    <!-- SEARCH & PER PAGE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="d-flex align-items-center gap-2">
        <label class="mb-0">Tampil:</label>
        <select v-model.number="perPage" @change="handlePerPageChange" class="form-select form-select-sm" style="width:80px">
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
        </select>
      </div>

      <input
        v-model="search"
        type="text"
        placeholder="Cari user..."
        class="form-control form-control-sm"
        style="width: 250px"
        @input="handleSearch"
      />
    </div>

<table class="table table-custom">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>

  <tbody>
    <tr v-for="(u, i) in users.data" :key="u.id">
      <td class="col-number">
        {{ i + 1 + (users.current_page - 1) * users.per_page }}
      </td>

      <td>{{ u.name }}</td>
      <td>{{ u.email }}</td>

      <td>
        <span class="badge bg-info">{{ u.role }}</span>
      </td>

      <td>
        <span
          class="badge"
          :class="{
            'bg-secondary': u.status === 'pending',
            'bg-success': u.status === 'active',
            'bg-danger': u.status === 'inactive'
          }"
        >
          {{ u.status }}
        </span>
      </td>

<td>
  <div class="action-buttons">
   <button
  v-if="u.status === 'pending'"
  class="btn btn-primary btn-sm btn-status"
  @click="approve(u.id)"
>Approve</button>

<button
  v-if="u.status === 'active'"
  class="btn btn-warning btn-sm btn-status"
  @click="deactivate(u.id)"
>Nonaktifkan</button>

    <button class="btn btn-outline-primary btn-sm" @click="openEditModal(u)">Edit</button>

    <button class="btn btn-outline-danger btn-sm" @click="remove(u.id)">Hapus</button>
  </div>
</td>

    </tr>
  </tbody>
</table>


    <!-- NUMERIC PAGINATION -->
    <div class="mt-3 d-flex justify-content-center align-items-center gap-1">
      <button class="btn btn-sm btn-secondary" :disabled="users.current_page === 1" @click="goPage(users.current_page - 1)">Prev</button>

      <button
        v-for="page in pageNumbers"
        :key="page"
        class="btn btn-sm"
        :class="page === users.current_page ? 'btn-primary' : 'btn-outline-secondary'"
        @click="goPage(page)"
      >
        {{ page }}
      </button>

      <button class="btn btn-sm btn-secondary" :disabled="users.current_page === users.last_page" @click="goPage(users.current_page + 1)">Next</button>
    </div>

    <!-- MODAL -->
    <div v-if="showModal" class="modal-backdrop">
  <div class="modal-box">

    <h5>{{ editMode ? "Edit User" : "Tambah User" }}</h5>

    <input class="form-control mb-3" placeholder="Nama" v-model="form.name" />
    <input class="form-control mb-3" placeholder="Email" v-model="form.email" />
    <input class="form-control mb-3" type="password" placeholder="Password" v-model="form.password" />

    <select class="form-control mb-3" v-model="form.role">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>

    <select class="form-control mb-3" v-model="form.status">
      <option value="pending">Pending</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
    </select>

    <div class="modal-actions">
      <button class="btn btn-secondary" @click="closeModal">Batal</button>
      <button class="btn btn-primary" @click="save">Simpan</button>
    </div>

  </div>
</div>

  </div>
</template>

<script>
import axios from "axios";
import Swal from "sweetalert2";


axios.defaults.baseURL = "http://localhost:8000/api";
axios.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

export default {
  data() {
    return {
      users: { data: [], current_page: 1, last_page: 1, per_page: 10 },
      perPage: 10,
      search: "",
      showModal: false,
      editMode: false,
      form: { id: null, name: "", email: "", password: "", role: "user", status: "pending" },
    };
  },

  computed: {
    pageNumbers() {
      const pages = [];
      const start = Math.max(this.users.current_page - 2, 1);
      const end = Math.min(start + 4, this.users.last_page);
      for (let i = start; i <= end; i++) pages.push(i);
      return pages;
    }
  },

  mounted() {
    this.loadUsers();
  },

  methods: {
    async loadUsers(page = 1) {
      const res = await axios.get(`/users?page=${page}&per_page=${this.perPage}&search=${this.search}`);
      this.users = res.data;
    },

    goPage(page) {
      this.loadUsers(page);
    },

    handlePerPageChange() {
      this.loadUsers(1); // reset ke page 1 saat ganti perPage
    },

    handleSearch() {
      this.loadUsers(1); // reset ke page 1 saat search
    },

async approve(id) {
  await axios.patch(`/users/${id}/status`, { status: "active" });
  this.loadUsers();

  Swal.fire({
    icon: "success",
    title: "Berhasil!",
    text: "User berhasil di-approve.",
    timer: 1500,
    showConfirmButton: false
  });
},

async deactivate(id) {
  await axios.patch(`/users/${id}/status`, { status: "inactive" });
  this.loadUsers();

  Swal.fire({
    icon: "warning",
    title: "Dinonaktifkan",
    text: "User berhasil dinonaktifkan.",
    timer: 1500,
    showConfirmButton: false
  });
},


async remove(id) {
  const result = await Swal.fire({
    title: "Yakin ingin menghapus?",
    text: "Data user akan dihapus permanen.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    confirmButtonText: "Hapus",
    cancelButtonText: "Batal"
  });

  if (!result.isConfirmed) return;

  await axios.delete(`/users/${id}`);
  this.loadUsers();

  Swal.fire({
    icon: "success",
    title: "Terhapus!",
    text: "User berhasil dihapus.",
    timer: 1500,
    showConfirmButton: false
  });
},

    openAddModal() {
      this.editMode = false;
      this.showModal = true;
      this.form = { id: null, name: "", email: "", password: "", role: "user", status: "pending" };
    },

    openEditModal(u) {
      this.editMode = true;
      this.showModal = true;
      this.form = { id: u.id, name: u.name, email: u.email, password: "", role: u.role, status: u.status };
    },

async save() {
  if (!this.editMode) {
    await axios.post("/users", this.form);

    Swal.fire({
      icon: "success",
      title: "Berhasil!",
      text: "User berhasil ditambahkan.",
      timer: 1500,
      showConfirmButton: false
    });
  } else {
    await axios.put(`/users/${this.form.id}`, this.form);

    Swal.fire({
      icon: "success",
      title: "Berhasil!",
      text: "User berhasil diperbarui.",
      timer: 1500,
      showConfirmButton: false
    });
  }

  this.closeModal();
  this.loadUsers();
},

    closeModal() {
      this.showModal = false;
    },
  },
};
</script>

<style>
.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  align-items: center;
  backdrop-filter: blur(2px);
  animation: fadeIn 0.2s ease-out;
}

.modal-box {
  background: #ffffff;
  width: 420px;
  padding: 22px 24px;
  border-radius: 14px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.15);
  animation: popIn 0.25s ease-out;
}

.modal-box h5 {
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 18px;
  font-size: 20px;
  text-align: center;
}

.modal-box .form-control,
.modal-box select {
  border-radius: 8px;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
}

.modal-box .form-control:focus,
.modal-box select:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 15px;
}

.modal-actions .btn {
  padding: 8px 16px;
  height: 38px;
  font-size: 14px;
  border-radius: 8px;
}

/* Animations */
@keyframes popIn {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}


/* TABEL DASAR */
.table-custom {
  border-collapse: separate;
  border-spacing: 0 8px;
  width: 100%;
  table-layout: fixed; /* FIX UTAMA BIAR KOLOM RAPI */
}

/* HEADER */
.table-custom thead th {
  background: #f1f5f9;
  color: #334155;
  font-weight: 600;
  padding: 12px;
  border: none;
}

/* ROW */
.table-custom tbody tr {
  background: #ffffff;
  box-shadow: 0 1px 3px rgba(0,0,0,0.07);
}

/* CELL */
.table-custom tbody td {
  padding: 12px;
  border: none !important;
  vertical-align: middle;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* KOLOM WIDTH */
.table-custom th:nth-child(1),
.table-custom td:nth-child(1) {
  width: 50px;
  text-align: center;
}

.table-custom th:nth-child(2),
.table-custom td:nth-child(2) {
  width: 200px;
  text-align: left;
}

.table-custom th:nth-child(3),
.table-custom td:nth-child(3) {
  width: 250px;
  text-align: left;
}

.table-custom th:nth-child(4),
.table-custom td:nth-child(4),
.table-custom th:nth-child(5),
.table-custom td:nth-child(5) {
  width: 120px;
  text-align: center;
}

.table-custom th:nth-child(6),
.table-custom td:nth-child(6) {
  width: 230px; /* FIX PALING PAS UNTUK BUTTON */
  text-align: center;
}

/* KOLOM NUMBER */
.col-number {
  background: #f8fafc;
  font-weight: 600;
  color: #475569;
  border-radius: 6px 0 0 6px;
}

/* ACTION BUTTONS */
.action-buttons {
  display: flex;
  justify-content: center;
  gap: 8px;
  flex-wrap: nowrap;
}


.action-buttons .btn {
  height: 32px;       /* tinggi seragam */
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 12px;    /* kiri–kanan konsisten */
  font-size: 13px;
  line-height: 1;     /* biar teks tidak turun */
  border-radius: 6px;
}

.btn-status {
  min-width: 120px;   /* samakan lebar */
  text-align: center;
}



</style>

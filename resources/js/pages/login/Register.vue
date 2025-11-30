<template>
  <div class="register-wrapper">
    <div class="register-card shadow-sm p-4">
      <h3 class="text-center mb-4 fw-bold">Register</h3>

      <form @submit.prevent="handleRegister">

        <div class="mb-3">
          <label class="form-label fw-semibold">Nama</label>
          <input
            v-model="name"
            type="text"
            class="form-control"
            required
          />
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Email</label>
          <input
            v-model="email"
            type="email"
            class="form-control"
            required
          />
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Password</label>
          <input
            v-model="password"
            type="password"
            class="form-control"
            required
          />
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Konfirmasi Password</label>
          <input
            v-model="password_confirmation"
            type="password"
            class="form-control"
            required
          />
        </div>

        <button type="submit" class="btn btn-dark w-100 mt-2">
          Register
        </button>
      </form>

      <div class="text-center mt-4">
        <p class="mb-1">Sudah punya akun?</p>
        <button
          class="btn btn-link p-0 text-decoration-none fw-semibold"
          @click="goToLogin"
        >
          Login di sini
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import Swal from 'sweetalert2'


const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const router = useRouter()

const handleRegister = async () => {
  try {
    await axios.post('/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    })

    await Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Register berhasil! Akun kamu menunggu persetujuan admin.',
      confirmButtonColor: '#000',
    })

    router.push('/login')

  } catch (e) {
    console.log('REGISTER ERROR:', e.response)

    Swal.fire({
      icon: 'error',
      title: 'Gagal!',
      text: e.response?.data?.message || 'Register gagal!',
      confirmButtonColor: '#d33',
    })
  }

}

const goToLogin = () => {
  router.push('/login')
}
</script>

<style scoped>
.register-wrapper {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f7f7f7;
}

.register-card {
  width: 100%;
  max-width: 380px;
  background: #ffffff;
  border: 1px solid #e4e4e4;
  border-radius: 12px;
}

.form-control {
  border-radius: 6px;
  border: 1px solid #cfcfcf;
}

.btn-dark {
  border-radius: 6px;
  font-weight: 600;
}

.btn-link {
  color: #333;
}
.btn-link:hover {
  text-decoration: underline;
}
</style>

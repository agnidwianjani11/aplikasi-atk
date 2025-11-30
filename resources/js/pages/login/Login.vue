<template>
  <div class="login-wrapper">
    <div class="login-card shadow-sm p-4">
      <h3 class="text-center mb-4 fw-bold">Login</h3>

      <form @submit.prevent="handleLogin">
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

        <button type="submit" class="btn btn-dark w-100 mt-2">
          Login
        </button>
      </form>

      <div class="text-center mt-4">
        <p class="mb-1">Belum punya akun?</p>
        <button
          class="btn btn-link p-0 text-decoration-none fw-semibold"
          @click="goToRegister"
        >
          Daftar di sini
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

axios.defaults.baseURL = 'http://localhost:8000/api';

const email = ref('')
const password = ref('')
const router = useRouter()

const handleLogin = async () => {
  try {
    const res = await axios.post('/login', {
      email: email.value,
      password: password.value
    })

    localStorage.setItem('token', res.data.token)
    localStorage.setItem('role', res.data.role)

    if (res.data.role === 'admin') {
      router.push('/admin/dashboard')
    } else {
      router.push('/user/dashboard')
    }
  } catch (e) {
  if (e.response && e.response.data && e.response.data.message) {
    alert(e.response.data.message)
  } else {
    alert('Login gagal!')
  }
}

}

const goToRegister = () => {
  router.push('/register')
}
</script>

<style scoped>
.login-wrapper {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f7f7f7;
}

.login-card {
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

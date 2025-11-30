<template>
  <div class="container mt-4">
    <h3>{{ isEdit ? 'Edit Saldo Akhir' : 'Tambah Saldo Akhir' }}</h3>
    <div class="card p-3">
      <form @submit.prevent="saveSaldoAkhir">
        <div class="mb-3">
          <label>Tanggal</label>
          <input type="date" v-model="form.tanggal" class="form-control" required />
        </div>

        <div class="mb-3">
          <label>Keterangan</label>
          <input type="text" v-model="form.keterangan" class="form-control" />
        </div>

        <div class="mb-3">
          <label>Jumlah</label>
          <input type="number" v-model="form.jumlah" class="form-control" required />
        </div>

        <div class="d-flex justify-content-start gap-2">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" @click="goBack" class="btn btn-secondary">Kembali</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

axios.defaults.baseURL = 'http://localhost:8000'

const route = useRoute()
const router = useRouter()

const form = ref({ tanggal: '', keterangan: '', jumlah: '' })
const isEdit = ref(false)

onMounted(async () => {
  if (route.params.id) {
    isEdit.value = true
    const data = await axios.get(`/api/saldo_akhirs/${route.params.id}`)
    form.value = data.data
  }
})

const saveSaldoAkhir = async () => {
  try {
    if (isEdit.value) {
      await axios.put(`/api/saldo_akhirs/${route.params.id}`, form.value)
    } else {
      await axios.post('/api/saldo_akhirs', form.value)
    }
    alert('Data saldo akhir berhasil disimpan!')
    router.push({ name: 'SaldoAkhir' })
  } catch (error) {
    alert('Data saldo akhir gagal disimpan!')
    console.error(error)
  }
}

const goBack = () => {
  router.push({ name: 'SaldoAkhir' })
}
</script>
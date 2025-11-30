<template>
  <div>
    <!-- Kalau belum login atau sedang di halaman login/register -->
    <router-view v-if="isAuthPage"></router-view>

    <!-- Kalau sudah login -->
    <DashboardLayout v-else :role="role" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import DashboardLayout from './layouts/DashboardLayout.vue'

const route = useRoute()
const isLoggedIn = computed(() => !!localStorage.getItem('token'))
const role = localStorage.getItem('role')

// Login & Register selalu tampil sendiri
const isAuthPage = computed(() => {
  return route.path === '/login' || route.path === '/register' || !isLoggedIn.value
})
</script>

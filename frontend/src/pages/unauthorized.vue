<template>
  <v-container class="d-flex flex-column align-center justify-center text-center" style="height: 100vh;">
    <v-card class="pa-6" elevation="10" max-width="400">
          <img
            :src="logo"
            alt="Logo"
            style="height: 50px"
          />
      <h2 class="text-h5 font-weight-bold mb-2">Akses Ditolak</h2>
      <p class="mb-4">
        Anda tidak memiliki izin untuk mengakses halaman ini.
      </p>
      <v-btn color="primary" @click="backto">Kembali ke Dashboard</v-btn>
    </v-card>
  </v-container>
</template>

<script setup>
import logo from '@images/eCommerce/unauthorized.png'
import { useRouter } from 'vue-router'

const router = useRouter()
const backto = () => {
  router.push('/dashboard')
}

</script>

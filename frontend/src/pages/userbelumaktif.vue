<template>
  <v-container class="d-flex flex-column align-center justify-center text-center" style="height: 100vh;">
    <v-card class="pa-6" elevation="10" max-width="400">
          <img
            :src="logo"
            alt="Logo"
            style="height: 50px"
          />
      <h2 class="text-h5 font-weight-bold mb-2">Akun Belum Aktif</h2>
      <p class="mb-4">
        Akun Anda belum aktif. Silakan hubungi admin atau tunggu verifikasi.
      </p>
      <v-btn color="primary" @click="handleBackToLogin">Kembali ke Login</v-btn>
    </v-card>
  </v-container>
</template>

<script setup>
import { useRouter } from 'vue-router'
import logo from '@images/eCommerce/user-unfollow-line.png'
import { useLogout } from '@/services/logout'

const router = useRouter()
const { logout } = useLogout()

const handleBackToLogin = async () => {
  await logout()
  router.push('/login')
}
</script>

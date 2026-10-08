<script setup>
import { ref, computed, onMounted } from 'vue'
import { useTheme } from 'vuetify'
import logo from '@images/logo.png'
import authV1MaskDark from '@images/pages/auth-v1-mask-dark.png'
import authV1MaskLight from '@images/pages/auth-v1-mask-light.png'
import axios from 'axios'
import { useRouter } from 'vue-router'
import { useToast } from 'vue-toast-notification'
import Cookies from 'js-cookie'

const router = useRouter()
const toast = useToast()
const vuetifyTheme = useTheme()

const API_URL = import.meta.env.VITE_API_URL

const form = ref({
  email: '',
  password: '',
  remember: false,
})

const isPasswordVisible = ref(false)
const isLoading = ref(false)

const authThemeMask = computed(() => {
  return vuetifyTheme.global.name.value === 'light' ? authV1MaskLight : authV1MaskDark
})

// Fungsi login
const login = async () => {
  isLoading.value = true

  try {
    const response = await axios.post(`${API_URL}/auth/login`, {
      email: form.value.email,
      password: form.value.password,
    })

    const token = response.data.token
    const user = response.data.user

    // Simpan token dan user di cookie
    Cookies.set('auth_token', token, { expires: form.value.remember ? 7 : null })
    Cookies.set('user_data', JSON.stringify(user), { expires: form.value.remember ? 7 : null })

    const status = user.status_user

    // Redirect sesuai status
    if (status === 'aktif') {
      toast.clear()
      toast.success('Login berhasil!')
      setTimeout(() => {
        router.push({ name: 'dashboard' })
      }, 100)
    } else {
      toast.clear()
      toast.warning('Akun belum aktif.')
      setTimeout(() => {
        router.push({ name: 'user-belum-aktif' })
      }, 100)
    }
  } catch (error) {
    toast.clear()

    if (error.response?.status === 401) {
      toast.error('Email atau password salah.')
    } else {
      toast.error('Gagal login. Silakan coba lagi nanti.')
    }
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <VCard class="auth-card pa-4 pt-7" max-width="448">
      <!-- Logo dan Judul -->
      <VCardItem class="justify-center">
        <RouterLink to="/" class="d-flex align-center gap-3">
          <img :src="logo" alt="Logo" style="height: 32px" />
          <h2 class="font-weight-medium text-2xl text-uppercase">Rumah Cerdas</h2>
        </RouterLink>
      </VCardItem>

      <VCardText class="pt-2">
        <p class="mb-0">Silakan masuk ke akun Anda</p>
      </VCardText>

      <VCardText>
        <VForm @submit.prevent="login">
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.email" label="Email" type="email" required />
            </VCol>

            <VCol cols="12">
              <VTextField
                v-model="form.password"
                label="Password"
                placeholder="········"
                :type="isPasswordVisible ? 'text' : 'password'"
                autocomplete="current-password"
                :append-inner-icon="isPasswordVisible ? 'ri-eye-off-line' : 'ri-eye-line'"
                @click:append-inner="isPasswordVisible = !isPasswordVisible"
                required />
            </VCol>

            <VCol cols="12">
              <div class="d-flex align-center justify-space-between flex-wrap my-6">
                <a class="text-primary" href="javascript:void(0)"> </a>
              </div>

              <VBtn block type="submit" :loading="isLoading" :disabled="isLoading"> Login </VBtn>
            </VCol>

            <VCol cols="12" class="d-flex align-center">
              <VDivider />
            </VCol>
          </VRow>
        </VForm>

        <VBtn
          block
          class="mt-3"
          variant="tonal"
          color="info"
          prepend-icon="ri-global-line"
          href="https://home.rumahcerdasbojonegoro.my.id"
          target="_blank">
          Website Resmi Rumah Cerdas
        </VBtn>
      </VCardText>
    </VCard>

    <!-- Mask Background -->
  </div>
</template>

<style lang="scss">
@use '@core/scss/template/pages/page-auth';
</style>

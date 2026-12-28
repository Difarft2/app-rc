
<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'
import { useRouter } from 'vue-router'

import AnalyticsTransactions from '@/views/dashboard/AnalyticsTransactions.vue'
import AnalyticsPendaftaran from '@/views/dashboard/AnalyticsPendaftaran.vue'

import DashboardHeader from '@/views/dashboard/DashboardHeader.vue'
import AbsensiMasuk from '@/views/dashboard/AbsensiMasuk.vue'
import AbsensiPulang from '@/views/dashboard/AbsensiPulang.vue'

const router = useRouter()

const API_URL = import.meta.env.VITE_API_URL
const URL_CRON = import.meta.env.VITE_URL_CRON
const token = Cookies.get('auth_token')

const userDataRaw = Cookies.get('user_data')
const userData = userDataRaw ? JSON.parse(userDataRaw) : null

const userRole = ref(userData?.role || null)
const userName = ref(userData?.username || userData?.email || 'Pengguna')
const greeting = ref('')

const hasDataDiri = ref(true)
const loadingDataDiri = ref(false)

const modePendaftaran = ref(
  Cookies.get('modePendaftaran') === 'true'
)

const getGreeting = () => {
  const hour = new Date().getHours()

  if (hour >= 4 && hour < 11) return 'Selamat pagi'
  if (hour >= 11 && hour < 15) return 'Selamat siang'
  if (hour >= 15 && hour < 18) return 'Selamat sore'

  return 'Selamat malam'
}

const checkDataDiriGuru = async () => {
  loadingDataDiri.value = true

  try {
    const dataDiriCookie = Cookies.get('guru_data_diri')

    if (dataDiriCookie) {
      const parsedData = JSON.parse(dataDiriCookie)

      if (parsedData?.id) {
        hasDataDiri.value = true
        return
      }
    }

    const response = await axios.get(
      `${API_URL}/guru/data-diri/get-data-diri`,
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    )

    const data = response.data?.data

    if (!data) {
      hasDataDiri.value = false

      await Swal.fire({
        icon: 'warning',
        title: 'Data Diri Belum Lengkap',
        text: 'Silakan lengkapi data diri Anda terlebih dahulu.',
        confirmButtonText: 'Isi Sekarang',
      })

      router.push('/account-settings')
      return
    }

    hasDataDiri.value = true

    Cookies.set('guru_data_diri', JSON.stringify(data), {
      expires: 7,
    })
  } catch (error) {
    console.error('Gagal cek data diri:', error)

    hasDataDiri.value = false

    await Swal.fire({
      icon: 'warning',
      title: 'Data Diri Belum Lengkap',
      text: 'Silakan lengkapi data diri Anda terlebih dahulu.',
    })

    router.push('/account-settings')
  } finally {
    loadingDataDiri.value = false
  }
}

const toggleDashboard = (newMode) => {
  modePendaftaran.value = newMode
}

onMounted(async () => {
  greeting.value = getGreeting()

  if (userRole.value !== 'guru') return

  await checkDataDiriGuru()

  if (!hasDataDiri.value) return

  try {
    Swal.fire({
      title: 'Memperbarui status absensi...',
      toast: true,
      position: 'top-end',
      icon: 'info',
      showConfirmButton: false,
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    })

    await axios.get(URL_CRON)
  } catch (error) {
    console.error('Gagal memperbarui status:', error)
  } finally {
    Swal.close()
  }
})
</script>

<template>
  <DashboardHeader
    :user-role="userRole"
    :user-name="userName"
    :greeting="greeting"
    :mode-pendaftaran="modePendaftaran"
    @toggle-dashboard="toggleDashboard"
  />

  <VRow>
    <!-- ADMIN -->
    <template v-if="userRole === 'admin'">
      <VCol v-if="!modePendaftaran" cols="12">
        <AnalyticsTransactions />
      </VCol>

      <VCol v-else cols="12">
        <AnalyticsPendaftaran />
      </VCol>
    </template>

    <!-- GURU -->
    <template v-else-if="userRole === 'guru'">
      <VCol v-if="loadingDataDiri" cols="12">
        <VCard class="pa-6 text-center">
          Memeriksa data diri...
        </VCard>
      </VCol>

      <template v-else-if="hasDataDiri">
        <VCol cols="12">
          <VCardTitle class="text-h4 font-weight-bold text-center">
            Jadwal Absensi Guru Hari Ini
          </VCardTitle>
        </VCol>

        <AbsensiMasuk />

        <AbsensiPulang />
      </template>
    </template>
  </VRow>
</template>

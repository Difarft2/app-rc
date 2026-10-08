<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
const API_URL = import.meta.env.VITE_API_URL
import Cookies from 'js-cookie'

const token = Cookies.get('auth_token')

// Ref untuk statistik pengguna
const statistics = ref([
  { title: 'Admin Aktif', stats: 0, icon: 'ri-admin-line', color: 'primary' },
  { title: 'Admin Non-Aktif', stats: 0, icon: 'ri-user-unfollow-line', color: 'success' },
  { title: 'Guru Aktif', stats: 0, icon: 'ri-user-3-line', color: 'warning' },
  { title: 'Guru Non-Aktif', stats: 0, icon: 'ri-user-unfollow-line', color: 'info' },
])

const totalUsers = ref(0)

// Fungsi untuk mengambil data statistik pengguna
const fetchUserStats = async () => {
  try {
    const response = await axios.get(`${API_URL}/admin/dashboard/kalkulasi-users`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
      withCredentials: true,
    })

    const data = response.data

    totalUsers.value = data.total_users

    // Update statistik
    statistics.value[0].stats = data.admin_aktif
    statistics.value[1].stats = data.admin_non_aktif
    statistics.value[2].stats = data.guru_aktif
    statistics.value[3].stats = data.guru_non_aktif
  } catch (error) {
    console.error('Gagal mengambil data statistik pengguna:', error)
  }
}

// Jalankan saat komponen mount
onMounted(() => {
  fetchUserStats()
})
</script>

<template>
  <VCard title="Users">
    <template #subtitle>
      <p class="text-body-1 mb-0">
        <span class="d-inline-block font-weight-medium text-high-emphasis"> Total Users: {{ totalUsers }} </span>
      </p>
    </template>

    <VCardText class="pt-10">
      <VRow>
        <VCol
          v-for="item in statistics"
          :key="item.title"
          cols="12"
          sm="6"
          md="3"
        >
          <div class="d-flex align-center gap-x-3">
            <VAvatar
              :color="item.color"
              rounded
              size="40"
              class="elevation-2"
            >
              <VIcon
                size="24"
                :icon="item.icon"
              />
            </VAvatar>

            <div class="d-flex flex-column ms-4">
              <div class="text-body-1">{{ item.title }}</div>
              <h5 class="text-h5">{{ item.stats }}</h5>
            </div>
          </div>
        </VCol>
      </VRow>
    </VCardText>
  </VCard>
</template>

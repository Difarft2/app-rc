<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

// ambil data diri dari cookie
const dataDiri = Cookies.get('guru_data_diri')
const id = dataDiri ? JSON.parse(dataDiri).id : null

const loadingAbsensi = ref(false)
const absensiList = ref([])

// Ambil absensi berdasarkan ID data diri
const fetchAbsensi = async () => {
  if (!id) {
    console.error('Data diri ID tidak ditemukan di cookie')
    return
  }
  loadingAbsensi.value = true
  try {
    const res = await axios.get(`${API_URL}/guru/get-data/kal-absensi/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    absensiList.value = res.data.data || []
  } catch (error) {
    console.error('Gagal ambil absensi:', error)
  } finally {
    loadingAbsensi.value = false
  }
}

onMounted(() => {
  fetchAbsensi()
})
</script>

<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Absensi">
      <div v-if="loadingAbsensi" class="text-center my-6">Loading...</div>
      <div v-else>
        <VTable dense class="rounded-lg">
          <thead>
            <tr>
              <th class="text-center">Periode</th>
              <th class="text-center">Terlambat</th>
              <th class="text-center">Tepat Waktu</th>
              <th class="text-center">Libur Per Sesi</th>
              <th class="text-center">Uang Makan</th>
              <th class="text-center">Uang Transport</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="absensiList.length === 0">
              <td colspan="5" class="text-center py-4 text-muted">
                Tidak ada data ditemukan.
              </td>
            </tr>
            <tr v-for="(item, index) in absensiList" :key="index">
              <td class="text-center">{{ item.periode?.nama_periode }}</td>
              <td class="text-center">{{ item.terlambat }}</td>
              <td class="text-center">{{ item.tepat_waktu }}</td>
              <td class="text-center">{{ item.libur }}</td>
              <td class="text-center">{{ item.uang_makan }}</td>
              <td class="text-center">{{ item.uang_transport }}</td>
            </tr>
          </tbody>
        </VTable>
      </div>
    </VCard>
  </VCol>
</template>

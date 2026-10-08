<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const loading = ref(false)
const searchQuery = ref('')
const absensis = ref([])

const currentPage = ref(1)
const lastPage = ref(1)
const totalData = ref(0)
const perPage = ref(10)

const fetchAbsensi = async (page = 1) => {
  loading.value = true

  try {
    const res = await axios.get(`${API_URL}/guru/log-absensi`, {
      params: {
        page,
        search: searchQuery.value,
      },
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    absensis.value = res.data.data
    currentPage.value = res.data.meta.current_page
    lastPage.value = res.data.meta.last_page
    totalData.value = res.data.meta.total
    perPage.value = res.data.meta.per_page
  } catch (error) {
    console.error('Gagal mengambil log absensi:', error)
  } finally {
    loading.value = false
  }
}

const changePage = page => {
  if (page === currentPage.value)
    return

  fetchAbsensi(page)
}

const formatDateTime = value => {
  if (!value)
    return '-'

  return new Date(value).toLocaleString('id-ID')
}

const startData = () => {
  if (totalData.value === 0)
    return 0

  return (currentPage.value - 1) * perPage.value + 1
}

const endData = () => {
  return Math.min(
    currentPage.value * perPage.value,
    totalData.value,
  )
}

watch(searchQuery, () => {
  fetchAbsensi(1)
})

const lihatLokasi = (item) => {
  const latitude = item.posisi_gl
  const longitude = item.posisi_gb

  const googleMapsUrl = `https://www.google.com/maps?q=${latitude},${longitude}`

  Swal.fire({
    title: 'Lokasi Absensi',
    html: `
      <div style="text-align:left;">
        <div style="
          padding:12px;
          border-radius:8px;
          background:#f8f9fa;
          margin-bottom:15px;
        ">
          <div style="font-weight:600;margin-bottom:5px;">
            Alamat
          </div>

          <div style="font-size:14px;line-height:1.6;">
            ${item.lokasi_absen || '-'}
          </div>
        </div>

        <div style="
          padding:12px;
          border-radius:8px;
          background:#f8f9fa;
          margin-bottom:15px;
        ">
          <div style="font-weight:600;margin-bottom:5px;">
            Koordinat
          </div>

          <div style="font-size:14px;">
            Latitude: ${latitude || '-'}<br>
            Longitude: ${longitude || '-'}
          </div>
        </div>

        ${
          latitude && longitude
            ? `
              <a
                href="${googleMapsUrl}"
                target="_blank"
                rel="noopener noreferrer"
                style="
                  display:inline-block;
                  padding:10px 16px;
                  background:#7367f0;
                  color:white;
                  border-radius:6px;
                  text-decoration:none;
                  font-weight:500;
                "
              >
                Buka Google Maps
              </a>
            `
            : ''
        }
      </div>
    `,
    showConfirmButton: true,
    confirmButtonText: 'Tutup',
    width: '500px',
  })
}


onMounted(() => {
  fetchAbsensi()
})
</script>

<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Log Absensi Guru">

      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="searchQuery"
          placeholder="Cari periode, hari, sesi..."
          density="compact"
          variant="outlined"
          clearable
          style="max-width: 300px"
        />
      </div>

      <div v-if="loading" class="text-center my-6">
        Loading...
      </div>

      <div v-else>
        <VTable>
          <thead>
            <tr>
              <th>Periode</th>
              <th>Sesi Ke</th>
              <th>Waktu Absen</th>
              <th>Lokasi Absen</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="absensis.length === 0">
              <td colspan="5" class="text-center">
                Tidak ada data
              </td>
            </tr>

            <tr
              v-for="item in absensis"
              :key="item.id"
            >
              <td>
                {{ item.periode?.nama_periode || '-' }}
              </td>

              <td>
                {{ item.sesi?.urutan_sesi || '-' }}
              </td>

              <td>
                {{ formatDateTime(item.waktu_absen) }}
              </td>

              <td>
                <VBtn
                  v-if="item.lokasi_absen"
                  size="small"
                  variant="tonal"
                  color=""
                  prepend-icon="ri-map-pin-line"
                  @click="lihatLokasi(item)"
                >
                  Lihat Lokasi
                </VBtn>
                <span v-else>-</span>
              </td>
            </tr>
          </tbody>
        </VTable>

        <div
          class="d-flex justify-space-between align-center flex-wrap ga-4 mt-4"
        >
          <div>
            Menampilkan {{ startData() }} - {{ endData() }}
            dari {{ totalData }} data
          </div>

          <VPagination
            v-if="lastPage > 1"
            :model-value="currentPage"
            :length="lastPage"
            :total-visible="5"
            rounded="circle"
            @update:model-value="changePage"
          />
        </div>
      </div>
    </VCard>
  </VCol>
</template>

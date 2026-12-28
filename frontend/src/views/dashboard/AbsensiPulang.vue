
<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'
import { getCurrentCoordinates } from '@/utils/location'

const API_URL = import.meta.env.VITE_API_URL
const token = Cookies.get('auth_token')

const dataDiri = Cookies.get('guru_data_diri')
const id = dataDiri ? JSON.parse(dataDiri).id : null

const jadwalPulangList = ref([])
const logPulangList = ref([])
const loadingJadwal = ref(false)
const loadingLog = ref(false)

const ambilJadwalPulang = async () => {
  loadingJadwal.value = true

  try {
    const response = await axios.get(`${API_URL}/guru/jadwal-pulang`, {
      headers: { Authorization: `Bearer ${token}` },
    })

    jadwalPulangList.value = response.data.data || []
  } catch (error) {
    console.error('Gagal mengambil jadwal pulang:', error)

    Swal.fire({
      icon: 'error',
      title: 'Gagal mengambil jadwal pulang',
      text: error.response?.data?.message || 'Silakan coba lagi.',
    })
  } finally {
    loadingJadwal.value = false
  }
}

const fetchStatusAbsenPulang = async () => {
  if (!id) {
    console.error('Data diri ID tidak ditemukan di cookie')
    return
  }

  loadingLog.value = true

  try {
    const response = await axios.get(
      `${API_URL}/guru/jadwal-pulang/absen/${id}`,
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    )

    logPulangList.value = response.data.data || []
  } catch (error) {
    console.error('Gagal mengambil status absensi pulang:', error)
  } finally {
    loadingLog.value = false
  }
}

const getStatusAbsenPulang = (jadwalId) => {
  const log = logPulangList.value.find(
    (item) => Number(item.jadwal_pulang_id) === Number(jadwalId)
  )

  return log ? log.status_absen : 'belum_absen'
}

const isAbsenPulangDisabled = (jadwal) => {
  return jadwal.status_jadwal !== 'dimulai' ||
    getStatusAbsenPulang(jadwal.id) === 'absen'
}

const absenPulang = async (jadwal) => {
  const sesi = jadwal.sesi_pulang

  const konfirmasi = await Swal.fire({
    title: 'Konfirmasi Absen Pulang',
    text: `Apakah Anda yakin ingin absen pulang untuk jadwal ${sesi?.jam_mulai?.slice(0, 5) || ''}?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Absen Pulang',
    cancelButtonText: 'Batal',
  })

  if (!konfirmasi.isConfirmed) return

  try {
    Swal.fire({
      title: 'Mengambil lokasi...',
      text: 'Mohon tunggu sebentar',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    })

    const coords = await getCurrentCoordinates()

    const konfirmasiLokasi = await Swal.fire({
      title: 'Konfirmasi Lokasi',
      icon: 'info',
      width: 550,
      html: `
        <div style="text-align:left">
          <div style="background:#f8f9fa;border-radius:10px;padding:15px;margin-bottom:15px">
            <p style="margin:6px 0"><b>Latitude</b><br>${coords.latitude}</p>
            <p style="margin:6px 0"><b>Longitude</b><br>${coords.longitude}</p>
            <p style="margin:6px 0"><b>Akurasi GPS</b><br>± ${Math.round(coords.accuracy)} Meter</p>
            <p style="margin:6px 0"><b>Lokasi</b><br>${coords.address}</p>
          </div>
          <small style="color:#666">
            Pastikan lokasi sudah sesuai sebelum mengirim absensi pulang.
          </small>
        </div>
      `,
      showCancelButton: true,
      confirmButtonText: 'Kirim Absen Pulang',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#2563eb',
    })

    if (!konfirmasiLokasi.isConfirmed) return

    const response = await axios.post(
      `${API_URL}/guru/absensi-pulang/absen`,
      {
        jadwal_pulang_id: jadwal.id,
        token: jadwal.token,
        posisi_gl: coords.latitude,
        posisi_gb: coords.longitude,
        accuracy: coords.accuracy,
        address: coords.address,
      },
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    )

    await Swal.fire({
      icon: 'success',
      title: 'Absen Pulang Berhasil',
      text: response.data.message || 'Absensi pulang berhasil disimpan.',
      confirmButtonText: 'OK',
    })

    await fetchStatusAbsenPulang()
  } catch (error) {
    const message = error.response?.data?.message ||
      error.response?.data?.error ||
      (error.request
        ? 'Tidak dapat terhubung ke server.'
        : error.message || 'Absen pulang gagal dikirim.')

    Swal.fire('Gagal', message, 'error')
  }
}

const statusJadwal = (status) => {
  switch (status) {
    case 'belum_mulai':
      return { text: 'Belum Dimulai', color: 'grey', icon: 'ri-time-line' }
    case 'dimulai':
      return { text: 'Sedang Berlangsung', color: 'primary', icon: 'ri-play-circle-line' }
    case 'selesai':
      return { text: 'Selesai', color: 'error', icon: 'ri-checkbox-circle-line' }
    default:
      return { text: status, color: 'grey', icon: 'ri-information-line' }
  }
}

const statusAbsen = (status) => {
  switch (status) {
    case 'absen':
      return { text: 'Sudah Absen', color: 'success', icon: 'ri-check-double-line' }
    case 'tidak_absen':
      return { text: 'Tidak Absen', color: 'error', icon: 'ri-user-unfollow-line' }
    default:
      return { text: 'Belum Absen', color: 'grey', icon: 'ri-close-circle-line' }
  }
}

onMounted(async () => {
  await ambilJadwalPulang()
  await fetchStatusAbsenPulang()
})
</script>

<template>
  <VCol cols="12">
    <VCard class="pa-4">
      <VCardTitle class="text-h5 font-weight-bold text-center">
        Absensi Pulang
      </VCardTitle>

      <div v-if="loadingJadwal" class="pa-4">
        <VSkeletonLoader type="card" />
      </div>

      <VRow v-else-if="jadwalPulangList.length" class="pa-2">
        <VCol
          v-for="jadwal in jadwalPulangList"
          :key="jadwal.id"
          cols="12"
          sm="6"
          md="4"
        >
          <VCard class="pa-4 h-100" elevation="2">
            <VCardTitle class="text-center">
              Jadwal Pulang
            </VCardTitle>

            <VDivider class="mb-4" />

            <div class="d-flex justify-space-between mb-3">
              <span>Jam Mulai</span>
              <strong>
                {{ jadwal.sesi_pulang?.jam_mulai?.slice(0, 5) || '-' }}
              </strong>
            </div>

            <div class="d-flex justify-space-between mb-3">
              <span>Hari</span>
              <strong>{{ jadwal.sesi_pulang?.hari || '-' }}</strong>
            </div>

            <VDivider class="my-3" />

            <div class="d-flex justify-space-between align-center mb-3">
              <span>Status Jadwal</span>
              <VChip
                :color="statusJadwal(jadwal.status_jadwal).color"
                :prepend-icon="statusJadwal(jadwal.status_jadwal).icon"
                size="small"
              >
                {{ statusJadwal(jadwal.status_jadwal).text }}
              </VChip>
            </div>

            <div class="d-flex justify-space-between align-center">
              <span>Status Absen</span>
              <VChip
                :color="statusAbsen(getStatusAbsenPulang(jadwal.id)).color"
                :prepend-icon="statusAbsen(getStatusAbsenPulang(jadwal.id)).icon"
                size="small"
              >
                {{ statusAbsen(getStatusAbsenPulang(jadwal.id)).text }}
              </VChip>
            </div>

            <VCardActions class="mt-5">
              <VBtn
                block
                color="primary"
                variant="elevated"
                :loading="loadingLog"
                :disabled="isAbsenPulangDisabled(jadwal)"
                @click="absenPulang(jadwal)"
              >
                {{
                  jadwal.status_jadwal !== 'dimulai'
                    ? statusJadwal(jadwal.status_jadwal).text
                    : getStatusAbsenPulang(jadwal.id) === 'absen'
                      ? 'Sudah Absen Pulang'
                      : 'Absen Pulang'
                }}
              </VBtn>
            </VCardActions>
          </VCard>
        </VCol>
      </VRow>

      <VCardText v-else class="text-center pa-6">
        Tidak ada jadwal pulang untuk hari ini.
      </VCardText>
    </VCard>
  </VCol>
</template>

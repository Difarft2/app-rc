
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

const jadwalList = ref([])
const logList = ref([])
const loadingJadwal = ref(false)
const loadingLog = ref(false)

const ambilJadwalGuru = async () => {
  loadingJadwal.value = true

  try {
    const response = await axios.get(`${API_URL}/guru/jadwal`, {
      headers: { Authorization: `Bearer ${token}` },
    })

    jadwalList.value = (response.data.data || []).sort(
      (a, b) => a.sesi.urutan_sesi - b.sesi.urutan_sesi
    )
  } catch (error) {
    console.error('Gagal mengambil jadwal masuk:', error)

    Swal.fire({
      icon: 'error',
      title: 'Gagal mengambil jadwal',
      text: error.response?.data?.message || 'Silakan coba lagi.',
    })
  } finally {
    loadingJadwal.value = false
  }
}

const fetchStatusAbsen = async () => {
  if (!id) {
    console.error('Data diri ID tidak ditemukan di cookie')
    return
  }

  loadingLog.value = true

  try {
    const res = await axios.get(`${API_URL}/guru/jadwal/absen/${id}`, {
      headers: { Authorization: `Bearer ${token}` },
    })

    logList.value = res.data.data || []
  } catch (error) {
    console.error('Gagal mengambil status absensi masuk:', error)
  } finally {
    loadingLog.value = false
  }
}

const getStatusAbsenByJadwal = (jadwalId) => {
  const log = logList.value.find(
    (item) => Number(item.jadwal_id) === Number(jadwalId)
  )

  return log ? log.status_absen : 'belum_absen'
}

const isAbsenDisabled = (jadwal) => {
  const status = getStatusAbsenByJadwal(jadwal.id)

  return jadwal.status_jadwal !== 'dimulai' ||
    status === 'tepat_waktu' ||
    status === 'terlambat'
}

const absen = async (jadwal) => {
  const konfirmasi = await Swal.fire({
    title: 'Konfirmasi Absen Masuk',
    text: `Apakah Anda yakin ingin absen untuk jadwal ${jadwal.sesi.jam_mulai}?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Absen',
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

    const confirmAbsensi = await Swal.fire({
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
            Pastikan lokasi sudah sesuai sebelum mengirim absensi.
          </small>
        </div>
      `,
      showCancelButton: true,
      confirmButtonText: 'Kirim Absen',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#16a34a',
    })

    if (!confirmAbsensi.isConfirmed) return

    const res = await axios.post(
      `${API_URL}/guru/absen`,
      {
        jadwal_id: jadwal.id,
        posisi_gl: coords.latitude,
        posisi_gb: coords.longitude,
        accuracy: coords.accuracy,
        address: coords.address,
        token: jadwal.token,
      },
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    )

    const { message, status, keterlambatan } = res.data
    const keterlambatanValue = Number(keterlambatan ?? 0)

    await Swal.fire({
      icon: status === 'terlambat' ? 'warning' : 'success',
      title: 'Absen Masuk Berhasil',
      html: `
        <div style="text-align:left">
          <p><b>Status:</b>
            <span style="color:${status === 'terlambat' ? '#FB8C00' : '#43A047'}">
              ${status === 'terlambat' ? 'Terlambat' : 'Tepat Waktu'}
            </span>
          </p>
          ${status === 'terlambat'
            ? `<p><b>Keterlambatan:</b> ${keterlambatanValue} menit</p>`
            : ''}
          <p>${message}</p>
        </div>
      `,
      confirmButtonText: 'OK',
    })

    await fetchStatusAbsen()
  } catch (error) {
    const message = error.response?.data?.message ||
      error.response?.data?.error ||
      (error.request
        ? 'Tidak dapat terhubung ke server.'
        : error.message || 'Absen gagal dikirim.')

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
    case 'tepat_waktu':
      return { text: 'Tepat Waktu', color: 'success', icon: 'ri-check-double-line' }
    case 'terlambat':
      return { text: 'Terlambat', color: 'warning', icon: 'ri-alarm-warning-line' }
    case 'tidak_absen':
      return { text: 'Tidak Absen', color: 'error', icon: 'ri-user-unfollow-line' }
    default:
      return { text: 'Belum Absen', color: 'grey', icon: 'ri-close-circle-line' }
  }
}

onMounted(async () => {
  await ambilJadwalGuru()
  await fetchStatusAbsen()
})
</script>

<template>
  <VCol cols="12">
    <VCard class="pa-4">
      <VCardTitle class="text-h5 font-weight-bold text-center">
        Absensi Masuk
      </VCardTitle>

      <div v-if="loadingJadwal" class="pa-4">
        <VSkeletonLoader type="card" />
      </div>

      <VRow v-else-if="jadwalList.length" class="pa-2">
        <VCol
          v-for="jadwal in jadwalList"
          :key="jadwal.id"
          cols="12"
          sm="6"
          md="4"
        >
          <VCard class="pa-4 h-100" elevation="2">
            <VCardTitle class="text-center">
              Sesi {{ jadwal.sesi.urutan_sesi }}
            </VCardTitle>

            <VDivider class="mb-4" />

            <div class="d-flex justify-space-between mb-3">
              <span>Jam Mulai</span>
              <strong>{{ jadwal.sesi.jam_mulai.slice(0, 5) }}</strong>
            </div>

            <div class="d-flex justify-space-between mb-3">
              <span>Lama Sesi</span>
              <strong>{{ jadwal.sesi.lama_sesi }} Menit</strong>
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
                :color="statusAbsen(getStatusAbsenByJadwal(jadwal.id)).color"
                :prepend-icon="statusAbsen(getStatusAbsenByJadwal(jadwal.id)).icon"
                size="small"
              >
                {{ statusAbsen(getStatusAbsenByJadwal(jadwal.id)).text }}
              </VChip>
            </div>

            <VCardActions class="mt-5">
              <VBtn
                block
                variant="elevated"
                :color="getStatusAbsenByJadwal(jadwal.id) === 'terlambat'
                  ? 'warning'
                  : getStatusAbsenByJadwal(jadwal.id) === 'tepat_waktu'
                    ? 'success'
                    : 'primary'"
                :loading="loadingLog"
                :disabled="isAbsenDisabled(jadwal)"
                @click="absen(jadwal)"
              >
                {{
                  jadwal.status_jadwal !== 'dimulai'
                    ? statusJadwal(jadwal.status_jadwal).text
                    : ['tepat_waktu', 'terlambat'].includes(getStatusAbsenByJadwal(jadwal.id))
                      ? 'Sudah Absen'
                      : 'Absen Masuk'
                }}
              </VBtn>
            </VCardActions>
          </VCard>
        </VCol>
      </VRow>

      <VCardText v-else class="text-center pa-6">
        Tidak ada jadwal masuk untuk hari ini.
      </VCardText>
    </VCard>
  </VCol>
</template>

<style scoped>
.custom-disabled-btn.v-btn--disabled {
  opacity: 1 !important;
  pointer-events: none;
}
</style>

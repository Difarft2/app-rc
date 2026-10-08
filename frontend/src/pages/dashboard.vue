<script setup>
import { ref, onMounted, getCurrentInstance } from 'vue'
import AnalyticsTransactions from '@/views/dashboard/AnalyticsTransactions.vue'
import Cookies from 'js-cookie'
import axios from 'axios'
import Swal from 'sweetalert2'
import { useRouter } from 'vue-router'
import { getCurrentCoordinates } from '@/utils/location'
import AnalyticsPendaftaran from '@/views/dashboard/AnalyticsPendaftaran.vue'

const router = useRouter()

// Ambil instance Vue untuk akses globalProperties.$getLocation
const { appContext } = getCurrentInstance()
const $getLocation = appContext.config.globalProperties.$getLocation

const userRole = ref(null)
const userName = ref('Pengguna')
const jadwalList = ref([])
const greeting = ref('')
const hasDataDiri = ref(true)
const loadingDataDiri = ref(false)

const logList = ref([]) // ✅ Tambah state log absensi
const loadingLog = ref(false) // ✅ Tambah state loading log
const loadingJadwal = ref(false)

const userDataRaw = Cookies.get('user_data')

// ambil data diri dari cookie
const dataDiri = Cookies.get('guru_data_diri')
const id = dataDiri ? JSON.parse(dataDiri).id : null

const modePendaftaran = ref(Cookies.get('modePendaftaran') === 'true')

const API_URL = import.meta.env.VITE_API_URL
const URL_CRON = import.meta.env.VITE_URL_CRON
const token = Cookies.get('auth_token')

const getGreeting = () => {
  const hour = new Date().getHours()
  if (hour >= 4 && hour < 11) return 'Selamat pagi'
  if (hour >= 11 && hour < 15) return 'Selamat siang'
  if (hour >= 15 && hour < 18) return 'Selamat sore'
  return 'Selamat malam'
}

// Cek data diri guru
const checkDataDiriGuru = async () => {
  loadingDataDiri.value = true

  try {
    // 🔹 Cek dari cookie dulu
    const dataDiriCookie = Cookies.get('guru_data_diri')
    if (dataDiriCookie) {
      const parsedData = JSON.parse(dataDiriCookie)
      if (parsedData && parsedData.id) {
        hasDataDiri.value = true
        loadingDataDiri.value = false
        return
      }
    }

    // 🔹 Kalau cookie tidak ada → ambil dari API
    const response = await axios.get(`${API_URL}/guru/data-diri/get-data-diri`, {
      headers: { Authorization: `Bearer ${token}` },
    })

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
    } else {
      hasDataDiri.value = true
      Cookies.set('guru_data_diri', JSON.stringify(data), { expires: 7 })
    }
  } catch (err) {
    console.error('Gagal cek data diri:', err.message)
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

// Ambil jadwal guru
const ambilJadwalGuru = async () => {
  loadingJadwal.value = true

  try {
    const response = await axios.get(`${API_URL}/guru/jadwal`, {
      headers: { Authorization: `Bearer ${token}` },
    })

    jadwalList.value = response.data.data.sort((a, b) => a.sesi.urutan_sesi - b.sesi.urutan_sesi)
  } catch (error) {
    console.error('Error:', error.response ? error.response.data.message : error.message)

    Swal.fire({
      icon: 'error',
      title: 'Gagal mengambil jadwal',
      text: 'Silakan coba lagi.',
    })
  } finally {
    loadingJadwal.value = false
  }
}

// Warna status
const statusColor = (status) => {
  switch (status) {
    case 'belum_mulai':
      return 'blue'
    case 'dimulai':
      return 'green'
    case 'hadir':
      return 'green'
    default:
      return 'grey'
  }
}

// Fungsi absen dengan deteksi lokasi
const absen = async (jadwal) => {
  const konfirmasi = await Swal.fire({
    title: 'Konfirmasi Absen',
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

    Swal.fire({
      title: 'Konfirmasi Lokasi',
      icon: 'info',
      width: 550,
      html: `
        <div style="text-align:left">

          <div style="
            background:#f8f9fa;
            border-radius:10px;
            padding:15px;
            margin-bottom:15px;
          ">

            <p style="margin:6px 0">
              <b>Latitude</b><br>
              ${coords.latitude}
            </p>

            <p style="margin:6px 0">
              <b>Longitude</b><br>
              ${coords.longitude}
            </p>

            <p style="margin:6px 0">
              <b>Akurasi GPS</b><br>
              ± ${Math.round(coords.accuracy)} Meter
            </p>

            <p style="margin:6px 0">
              <b>Lokasi</b><br>
              ${coords.address}
            </p>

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
    }).then(async (confirmAbsensi) => {
      if (confirmAbsensi.isConfirmed) {
        try {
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
            { headers: { Authorization: `Bearer ${token}` } }
          )

          const { message, status, keterlambatan } = res.data

          const keterlambatanValue = Number(keterlambatan ?? 0)

          Swal.fire({
            icon: status === 'terlambat' ? 'warning' : 'success',
            title: 'Absen Berhasil',
            html: `
                <div style="text-align:left">
                  <p><b>Status :</b>
                    <span style="color:${status === 'terlambat' ? '#FB8C00' : '#43A047'}">
                      ${status === 'terlambat' ? 'Terlambat' : 'Tepat Waktu'}
                    </span>
                  </p>

                  ${status === 'terlambat' ? `<p><b>Keterlambatan :</b> ${keterlambatanValue} menit</p>` : ''}

                  <p>${message}</p>
                </div>
              `,
            confirmButtonText: 'OK',
          })

          await fetchStatusAbsen()
        } catch (error) {
          if (error.response) {
            const message = error.response.data?.message || error.response.data?.error || 'Absen gagal dikirim.'
            Swal.fire(`Gagal`, message, 'error')
          } else if (error.request) {
            Swal.fire('Gagal', 'Tidak dapat terhubung ke server.', 'error')
          } else {
            Swal.fire('Gagal', error.message, 'error')
          }
        }
      }
    })
  } catch (err) {
    Swal.fire('Error', err.message || 'Gagal mengambil lokasi.', 'error')
    console.error(err)
  }
}

//Fungsi untuk mengambil status absen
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
    console.log('Respon Log Absen:', res.data)
  } catch (error) {
    console.error(error)
  } finally {
    loadingLog.value = false
  }
}

// Fungsi untuk mendapatkan status absen berdasarkan jadwal ID
const getStatusAbsenByJadwal = (jadwalId) => {
  const log = logList.value.find((l) => Number(l.jadwal_id) === Number(jadwalId))
  return log ? log.status_absen : 'belum_absen'
}

const isAbsenDisabled = (jadwal) => {
  const status = getStatusAbsenByJadwal(jadwal.id)

  return jadwal.status_jadwal !== 'dimulai' || status === 'tepat_waktu' || status === 'terlambat'
}

onMounted(async () => {
  const parsed = userDataRaw ? JSON.parse(userDataRaw) : null
  userRole.value = parsed?.role || null
  userName.value = parsed?.username || parsed?.email || 'Pengguna'
  greeting.value = getGreeting()

  if (userRole.value === 'guru') {
    await checkDataDiriGuru()

    if (hasDataDiri.value) {
      try {
        Swal.fire({
          title: 'Memperbarui status absensi...',
          toast: true,
          position: 'top-end',
          icon: 'info',
          showConfirmButton: false,
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading()
          },
        })

        // Cron eksternal
        await axios.get(URL_CRON)
      } catch (error) {
        console.error('Gagal memperbarui status:', error)
      }

      Swal.close()

      // Tetap ambil data jadwal dan status absensi
      await ambilJadwalGuru()
      await fetchStatusAbsen()
    }
  }
})

const formatTanggal = (tanggal) => {
  return new Date(tanggal).toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  })
}

const bukaDashboardPendaftaran = () => {
  Cookies.set('modePendaftaran', 'true', { expires: 7 })
  modePendaftaran.value = true

  window.location.reload()
}

const bukaDashboardAbsensi = () => {
  Cookies.set('modePendaftaran', 'false', { expires: 7 })
  modePendaftaran.value = false

  window.location.reload()
}

const statusJadwal = (status) => {
  switch (status) {
    case 'belum_mulai':
      return {
        text: 'Belum Dimulai',
        color: 'grey',
        icon: 'ri-time-line',
      }

    case 'dimulai':
      return {
        text: 'Sedang Berlangsung',
        color: 'primary',
        icon: 'ri-play-circle-line',
      }

    case 'selesai':
      return {
        text: 'Selesai',
        color: 'error',
        icon: 'ri-checkbox-circle-line',
      }

    default:
      return {
        text: status,
        color: 'grey',
        icon: 'ri-information-line',
      }
  }
}

const statusAbsen = (status) => {
  switch (status) {
    case 'tepat_waktu':
      return {
        text: 'Tepat Waktu',
        color: 'success',
        icon: 'ri-check-double-line',
      }

    case 'terlambat':
      return {
        text: 'Terlambat',
        color: 'warning',
        icon: 'ri-alarm-warning-line',
      }

    case 'tidak_absen':
      return {
        text: 'Tidak Absen',
        color: 'error',
        icon: 'ri-user-unfollow-line',
      }

    case 'belum_absen':
      return {
        text: 'Belum Absen',
        color: 'grey',
        icon: 'ri-close-circle-line',
      }

    default:
      return {
        text: 'Belum Absen',
        color: 'grey',
        icon: 'ri-information-line',
      }
  }
}
</script>

<template>
  <VRow class="mb-4">
    <VCol cols="12">
      <VCard class="pa-5">
        <div class="d-flex flex-column flex-md-row justify-space-between align-md-center gap-4">
          <div class="flex-grow-1">
            <div class="text-h4 font-weight-bold">{{ greeting }}, {{ userName }}!</div>

            <div class="mt-2 text-body-1">
              {{
                modePendaftaran
                  ? 'Selamat datang di dashboard Pendaftaran Rumah Cerdas.'
                  : 'Selamat datang di dashboard Absensi Rumah Cerdas.'
              }}
            </div>
          </div>

          <VBtn
            v-if="userRole === 'admin'"
            color="primary"
            prepend-icon="ri-dashboard-line"
            class="align-self-start align-self-md-center"
            @click="modePendaftaran ? bukaDashboardAbsensi() : bukaDashboardPendaftaran()">
            {{ modePendaftaran ? 'Dashboard Absensi' : 'Dashboard Pendaftaran' }}
          </VBtn>
        </div>
      </VCard>
    </VCol>
  </VRow>

  <VRow>
    <!-- ADMIN -->
    <template v-if="userRole === 'admin'">
      <VCol cols="12" v-if="!modePendaftaran">
        <AnalyticsTransactions />
      </VCol>
      <VCol cols="12" v-if="modePendaftaran">
        <AnalyticsPendaftaran />
      </VCol>
    </template>

    <!-- GURU -->
    <template v-else-if="userRole === 'guru' && hasDataDiri">
      <VCol cols="12">
        <VCardTitle class="text-h4 font-weight-bold justify-content-center text-center">
          Jadwal Guru Hari Ini
        </VCardTitle>
      </VCol>

      <!-- LOADING -->
      <VRow v-if="loadingJadwal" class="gy-4 gx-4">
        <VCol v-for="n in 6" :key="n" cols="12" sm="6" md="4" lg="4">
          <VCard class="pa-4">
            <VSkeletonLoader type="card" />
          </VCard>
        </VCol>
      </VRow>

      <!-- DATA ADA -->
      <VRow v-else-if="jadwalList.length > 0" class="gy-4 gx-4">
        <VCol v-for="(jadwal, index) in jadwalList" :key="index" cols="12" sm="6" md="4" lg="4">
          <VCard class="pa-4 h-100" elevation="2">
            <VCardItem>
              <VCardTitle class="text-h6 font-weight-bold mb-3 text-center">
                Sesi {{ jadwal.sesi.urutan_sesi }}
              </VCardTitle>

              <VDivider class="mb-4" />

              <div class="d-flex justify-space-between mb-3">
                <span> Jam Mulai</span>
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
                  variant="flat">
                  {{ statusJadwal(jadwal.status_jadwal).text }}
                </VChip>
              </div>

              <div class="d-flex justify-space-between align-center">
                <span>Status Absen</span>

                <VChip
                  :color="statusAbsen(getStatusAbsenByJadwal(jadwal.id)).color"
                  :prepend-icon="statusAbsen(getStatusAbsenByJadwal(jadwal.id)).icon"
                  size="small"
                  variant="flat">
                  {{ statusAbsen(getStatusAbsenByJadwal(jadwal.id)).text }}
                </VChip>
              </div>
            </VCardItem>

            <VCardActions class="mt-5">
              <VBtn
                :color="
                  jadwal.status_jadwal === 'belum_mulai'
                    ? 'grey'
                    : getStatusAbsenByJadwal(jadwal.id) === 'tepat_waktu'
                      ? 'success'
                      : getStatusAbsenByJadwal(jadwal.id) === 'terlambat'
                        ? 'warning'
                        : getStatusAbsenByJadwal(jadwal.id) === 'tidak_absen'
                          ? 'error'
                          : 'primary'
                "
                :prepend-icon="
                  jadwal.status_jadwal === 'belum_mulai'
                    ? 'ri-time-line'
                    : getStatusAbsenByJadwal(jadwal.id) === 'tepat_waktu'
                      ? 'ri-check-line'
                      : getStatusAbsenByJadwal(jadwal.id) === 'terlambat'
                        ? 'ri-alarm-warning-line'
                        : getStatusAbsenByJadwal(jadwal.id) === 'tidak_absen'
                          ? 'ri-user-unfollow-line'
                          : 'ri-fingerprint-line'
                "
                variant="elevated"
                block
                :loading="loadingLog"
                :disabled="isAbsenDisabled(jadwal)"
                class="custom-disabled-btn"
                @click="absen(jadwal)">
                {{
                  jadwal.status_jadwal === 'belum_mulai'
                    ? 'Belum Dimulai'
                    : getStatusAbsenByJadwal(jadwal.id) === 'tepat_waktu'
                      ? 'Sudah Absen'
                      : getStatusAbsenByJadwal(jadwal.id) === 'terlambat'
                        ? 'Sudah Absen (Terlambat)'
                        : getStatusAbsenByJadwal(jadwal.id) === 'tidak_absen'
                          ? 'Tidak Absen'
                          : 'Absen Sekarang'
                }}
              </VBtn>
            </VCardActions>
          </VCard>
        </VCol>
      </VRow>

      <!-- TIDAK ADA DATA -->
      <VRow v-else>
        <VCol cols="12">
          <VCard class="pa-6">
            <VCardText class="text-h6 text-center"> Tidak ada jadwal untuk hari ini. </VCardText>
          </VCard>
        </VCol>
      </VRow>
    </template>
  </VRow>
</template>

<style>
.custom-disabled-btn.v-btn--disabled {
  opacity: 1 !important;
  pointer-events: none;
}
</style>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'
import QRCode from 'qrcode'

const linkPendaftaran = 'https://rumahcerdasbojonegoro.my.id/pendaftaran'

const qrCode = ref('')

const API_URL = import.meta.env.VITE_API_URL
const token = Cookies.get('auth_token')

const totalDataDiri = ref(0)

const rekapKategori = ref([])
const loadingRekapKategori = ref(false)

const dataSiswaStatistics = ref({
  pendaftar: 0,
  siswaAktif: 0,
  siswaNonaktif: 0,
  totalSiswa: 0,
})

const fetchDataSiswa = async () => {
  try {
    const response = await axios.get(`${API_URL}/admin/dashboard/kalkulasi-data-siswa`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    const data = response.data

    const siswaAktif = Number(data.siswa?.aktif || 0)
    const siswaNonaktif = Number(data.siswa?.nonaktif || 0)

    dataSiswaStatistics.value = {
      pendaftar: Number(data.pendaftar || 0),
      siswaAktif,
      siswaNonaktif,

      // Total siswa = aktif + nonaktif
      totalSiswa: siswaAktif + siswaNonaktif,
    }
  } catch (error) {
    console.error('Gagal mengambil rekap data siswa:', error)
  }
}

const fetchRekapKategori = async () => {
  loadingRekapKategori.value = true

  try {
    const res = await axios.get(`${API_URL}/admin/dashboard/rekap-kategori`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    rekapKategori.value = res.data.data || []
  } catch (error) {
    console.error('Gagal mengambil rekap kategori:', error)

    rekapKategori.value = []
  } finally {
    loadingRekapKategori.value = false
  }
}

const formatKategori = (kategori) => {
  if (!kategori) return '-'

  return kategori
    .replace(/[-_]/g, ' ')
    .replace(/\s+/g, ' ')
    .trim()
    .replace(/\b\w/g, (char) => char.toUpperCase())
}

const generateQR = async () => {
  qrCode.value = await QRCode.toDataURL(linkPendaftaran, {
    width: 250,
    margin: 2,
  })
}

const downloadQR = () => {
  if (!qrCode.value) return

  const a = document.createElement('a')
  a.href = qrCode.value
  a.download = 'qr-pendaftaran.png'
  a.click()
}

const statusPendaftaran = ref(false)
const loadingStatus = ref(false)

const getStatusPendaftaran = async () => {
  try {
    const res = await axios.get(`${API_URL}/admin/pengaturan/status-pendaftaran`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    statusPendaftaran.value =
      res.data.pendaftaran_dibuka === true || res.data.pendaftaran_dibuka === 1 || res.data.pendaftaran_dibuka === '1'
  } catch (err) {
    console.error(err)
  }
}

const updateStatusPendaftaran = async () => {
  const oldStatus = statusPendaftaran.value

  const result = await Swal.fire({
    title: 'Konfirmasi',
    text: oldStatus ? 'Tutup pendaftaran sekarang?' : 'Buka pendaftaran sekarang?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#16a34a',
  })

  if (!result.isConfirmed) return

  loadingStatus.value = true

  try {
    const newStatus = !oldStatus

    await axios.put(
      `${API_URL}/admin/pengaturan/update-status`,
      {
        pendaftaran_dibuka: newStatus,
      },
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    statusPendaftaran.value = newStatus

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: newStatus ? 'Pendaftaran berhasil dibuka' : 'Pendaftaran berhasil ditutup',
      timer: 1500,
      showConfirmButton: false,
    })
  } catch (err) {
    console.error(err)

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: 'Tidak dapat mengubah status pendaftaran',
    })
  } finally {
    loadingStatus.value = false
  }
}

onMounted(() => {
  getStatusPendaftaran()
  fetchRekapKategori()
  fetchDataSiswa()
})
</script>

<template>
  <!-- Rekap Data -->
  <VCard class="mt-4">
    <VCardItem>
      <template #prepend>
        <VAvatar color="primary" rounded>
          <VIcon icon="ri-bar-chart-grouped-line" />
        </VAvatar>
      </template>

      <VCardTitle>Rekap Data</VCardTitle>

      <VCardSubtitle> Jumlah pendaftar dan siswa </VCardSubtitle>
    </VCardItem>

    <VDivider />

    <VCardText>
      <VRow>
        <!-- Pendaftar -->
        <VCol cols="12" sm="6" md="3">
          <VCard variant="tonal" color="success" class="h-100">
            <VCardText>
              <div class="d-flex align-center justify-space-between">
                <div>
                  <div class="text-body-1 font-weight-medium">Pendaftar</div>

                  <div class="text-caption text-medium-emphasis mt-1">Total calon siswa</div>
                </div>

                <VAvatar color="success" size="48" rounded>
                  <VIcon icon="ri-user-add-line" size="26" />
                </VAvatar>
              </div>

              <div class="text-h3 font-weight-bold mt-5">
                {{ dataSiswaStatistics.pendaftar }}
              </div>
            </VCardText>
          </VCard>
        </VCol>

        <!-- Total Siswa -->
        <VCol cols="12" sm="6" md="3">
          <VCard variant="tonal" color="primary" class="h-100">
            <VCardText>
              <div class="d-flex align-center justify-space-between">
                <div>
                  <div class="text-body-1 font-weight-medium">Total Siswa</div>

                  <div class="text-caption text-medium-emphasis mt-1">Aktif + Nonaktif</div>
                </div>

                <VAvatar color="primary" size="48" rounded>
                  <VIcon icon="ri-group-line" size="26" />
                </VAvatar>
              </div>

              <div class="text-h3 font-weight-bold mt-5">
                {{ dataSiswaStatistics.totalSiswa }}
              </div>
            </VCardText>
          </VCard>
        </VCol>

        <!-- Siswa Aktif -->
        <VCol cols="12" sm="6" md="3">
          <VCard variant="tonal" color="success" class="h-100">
            <VCardText>
              <div class="d-flex align-center justify-space-between">
                <div>
                  <div class="text-body-1 font-weight-medium">Siswa Aktif</div>

                  <div class="text-caption text-medium-emphasis mt-1">Tahun ajaran aktif</div>
                </div>

                <VAvatar color="success" size="48" rounded>
                  <VIcon icon="ri-user-follow-line" size="26" />
                </VAvatar>
              </div>

              <div class="text-h3 font-weight-bold mt-5">
                {{ dataSiswaStatistics.siswaAktif }}
              </div>
            </VCardText>
          </VCard>
        </VCol>

        <!-- Siswa Nonaktif -->
        <VCol cols="12" sm="6" md="3">
          <VCard variant="tonal" color="secondary" class="h-100">
            <VCardText>
              <div class="d-flex align-center justify-space-between">
                <div>
                  <div class="text-body-1 font-weight-medium">Siswa Nonaktif</div>

                  <div class="text-caption text-medium-emphasis mt-1">Tahun ajaran nonaktif</div>
                </div>

                <VAvatar color="secondary" size="48" rounded>
                  <VIcon icon="ri-user-unfollow-line" size="26" />
                </VAvatar>
              </div>

              <div class="text-h3 font-weight-bold mt-5">
                {{ dataSiswaStatistics.siswaNonaktif }}
              </div>
            </VCardText>
          </VCard>
        </VCol>
      </VRow>
    </VCardText>
  </VCard>

  <!-- Rekap Kategori Siswa -->
  <VCard class="mt-4 rekap-card">
    <VCardItem>
      <VCardTitle class="text-h6">Program Siswa </VCardTitle>

      <VCardSubtitle>Siswa berstatus valid dan tahun ajaran aktif </VCardSubtitle>
    </VCardItem>

    <VDivider />

    <VCardText class="pa-4">
      <!-- Loading -->
      <div v-if="loadingRekapKategori" class="d-flex justify-center align-center py-10">
        <VProgressCircular indeterminate color="primary" size="32" />
      </div>

      <!-- Kosong -->
      <div v-else-if="rekapKategori.length === 0" class="empty-rekap">
        <VIcon icon="ri-bar-chart-box-line" size="40" class="mb-2" />

        <div class="text-body-1 font-weight-medium">Belum ada data rekap</div>

        <div class="text-caption">Data siswa valid belum tersedia.</div>
      </div>

      <!-- Data -->
      <div v-else class="rekap-grid">
        <div v-for="item in rekapKategori" :key="item.id" class="rekap-item">
          <div class="rekap-icon">
            <VIcon icon="ri-book-open-line" size="21" />
          </div>

          <div class="rekap-info">
            <div class="rekap-title">
              {{ formatKategori(item.kategori) }}
            </div>
          </div>

          <div class="rekap-count">
            {{ item.jumlah }}
          </div>
        </div>
      </div>
    </VCardText>
  </VCard>

  <!-- Status Pendaftaran -->
  <VCard class="mt-4">
    <VCardItem>
      <template #prepend>
        <VAvatar :color="statusPendaftaran ? 'success' : 'error'" rounded>
          <VIcon :icon="statusPendaftaran ? 'ri-lock-unlock-line' : 'ri-lock-line'" />
        </VAvatar>
      </template>

      <VCardTitle> Status Pendaftaran </VCardTitle>

      <VCardSubtitle>
        {{ statusPendaftaran ? 'Pendaftaran sedang dibuka' : 'Pendaftaran sedang ditutup' }}
      </VCardSubtitle>
    </VCardItem>

    <VDivider />

    <VCardText>
      <div class="d-flex align-center justify-space-between">
        <div>
          <div class="text-body-1 font-weight-medium">
            {{ statusPendaftaran ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
          </div>

          <div class="text-caption text-medium-emphasis">
            {{
              statusPendaftaran
                ? 'Calon siswa dapat melakukan pendaftaran'
                : 'Calon siswa tidak dapat mengirim formulir'
            }}
          </div>
        </div>

        <VSwitch
          :model-value="statusPendaftaran"
          :loading="loadingStatus"
          color="success"
          inset
          @click="updateStatusPendaftaran" />
      </div>
    </VCardText>
  </VCard>

  <VCard title="QR Code Pendaftaran" class="mt-4">
    <VCardText>
      <VRow align="center">
        <!-- Preview QR -->
        <VCol cols="12" md="5" class="text-center">
          <VSheet border rounded="lg" class="pa-4 d-inline-block" min-width="260">
            <img v-if="qrCode" :src="qrCode" width="220" />

            <div v-else class="text-medium-emphasis py-10">QR Code belum dibuat</div>
          </VSheet>
        </VCol>

        <!-- Informasi -->
        <VCol cols="12" md="7">
          <div class="text-h6 mb-2">QR Code Pendaftaran Rumah Cerdas</div>

          <div class="text-body-2 text-medium-emphasis mb-4">
            Scan QR Code berikut untuk membuka halaman pendaftaran siswa baru.
          </div>

          <VTextField
            :model-value="linkPendaftaran"
            label="Link Pendaftaran"
            readonly
            prepend-inner-icon="tabler-link" />

          <div class="d-flex flex-wrap ga-3 mt-4">
            <VBtn color="primary" @click="generateQR">
              <template #prepend>
                <VIcon icon="ri-qr-code-line" />
              </template>
              Generate QR
            </VBtn>

            <VBtn color="success" :disabled="!qrCode" @click="downloadQR">
              <template #prepend>
                <VIcon icon="ri-download-line" />
              </template>
              Download
            </VBtn>
          </div>
        </VCol>
      </VRow>
    </VCardText>
  </VCard>
</template>

<style scoped>
.rekap-card {
  overflow: hidden;
}

.rekap-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;

  max-height: 420px;
  overflow-y: auto;

  padding-right: 4px;
}

/* Item kategori */
.rekap-item {
  min-height: 72px;

  display: flex;
  align-items: center;

  gap: 12px;

  padding: 12px 14px;

  border: 1px solid rgba(var(--v-border-color), 0.12);
  border-radius: 12px;

  background: rgba(var(--v-theme-on-surface), 0.02);

  transition:
    transform 0.2s ease,
    background-color 0.2s ease,
    border-color 0.2s ease;
}

.rekap-item:hover {
  transform: translateY(-2px);

  background: rgba(var(--v-theme-primary), 0.05);

  border-color: rgba(var(--v-theme-primary), 0.25);
}

/* Icon */
.rekap-count {
  min-width: 48px;
  height: 48px;

  padding: 0 10px;

  display: flex;
  align-items: center;
  justify-content: center;

  border-radius: 12px;

  font-size: 18px;
  font-weight: 700;

  /* color: rgb(var(--v-theme-primary)); */

  background: rgba(var(--v-theme-primary), 0.12);

  border: 1px solid rgba(var(--v-theme-primary), 0.18);
}

/* Informasi */
.rekap-info {
  flex: 1;
  min-width: 0;
}

.rekap-title {
  font-size: 14px;
  font-weight: 600;

  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.rekap-subtitle {
  margin-top: 3px;

  font-size: 12px;

  color: rgba(var(--v-theme-on-surface), 0.6);
}

/* Jumlah */
.rekap-count {
  min-width: 36px;
  height: 36px;

  padding: 0 9px;

  display: flex;
  align-items: center;
  justify-content: center;

  border-radius: 10px;

  font-size: 14px;
  font-weight: 700;

  /* color: rgb(var(--v-theme-primary)); */

  background: rgba(var(--v-theme-primary), 0.12);
}

/* Empty */
.empty-rekap {
  min-height: 180px;

  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;

  text-align: center;

  color: rgba(var(--v-theme-on-surface), 0.55);
}

/* Scrollbar */
.rekap-grid::-webkit-scrollbar {
  width: 5px;
}

.rekap-grid::-webkit-scrollbar-track {
  background: transparent;
}

.rekap-grid::-webkit-scrollbar-thumb {
  border-radius: 10px;
  background: rgba(var(--v-theme-on-surface), 0.2);
}

/* Tablet / mobile */
@media (max-width: 700px) {
  .rekap-grid {
    grid-template-columns: 1fr;
    max-height: 450px;
  }
}
</style>

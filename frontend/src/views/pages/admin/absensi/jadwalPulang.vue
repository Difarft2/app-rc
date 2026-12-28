
<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Daftar Jadwal Pulang">
      <!-- Search -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="search"
          placeholder="Cari nama guru..."
          variant="outlined"
          density="compact"
          style="max-width: 300px"
          clearable
        />
      </div>

      <!-- Tombol & Per Page -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VMenu offset-y>
          <template #activator="{ props }">
            <VBtn color="primary" v-bind="props">
              Aksi Jadwal
            </VBtn>
          </template>

          <VList bg-color="white" elevation="2">
            <VListItem>
              <VBtn
                @click="buatJadwal"
                color="success"
                block
              >
                Buat Jadwal
              </VBtn>
            </VListItem>

            <VListItem>
              <VBtn
                @click="hapusJadwal"
                color="error"
                block
              >
                Hapus Jadwal
              </VBtn>
            </VListItem>
          </VList>
        </VMenu>

        <VSelect
          v-model="perPage"
          :items="[5, 10, 15, 20]"
          label="Per Page"
          density="compact"
          hide-details
          style="max-width: 120px"
          variant="outlined"
        />
      </div>

      <!-- Loading -->
      <div
        v-if="loading"
        class="d-flex justify-center align-center py-6"
      >
        <VProgressCircular
          indeterminate
          color="primary"
          size="48"
        />
      </div>

      <!-- Panel per Guru -->
      <VExpansionPanels
        v-else-if="paginatedGroups.length > 0"
        multiple
      >
        <VExpansionPanel
          v-for="group in paginatedGroups"
          :key="group.data_diri_id"
        >
          <VExpansionPanelTitle>
            <div class="text-subtitle-1 font-weight-medium">
              {{ group.nama_guru }}
            </div>
          </VExpansionPanelTitle>

          <VExpansionPanelText>
            <VTable dense class="rounded-lg">
              <thead>
                <tr>
                  <th class="text-center">Hari</th>
                  <th class="text-center">Jam Mulai Pulang</th>
                  <th class="text-center">Durasi</th>
                  <th class="text-center">Status Jadwal</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>

              <tbody>
                <tr
                  v-for="jadwal in group.jadwal"
                  :key="jadwal.id"
                >
                  <td class="text-center">
                    {{ jadwal.hari }}
                  </td>

                  <td class="text-center">
                    {{ jadwal.jam_mulai?.slice(0, 5) }}
                  </td>

                  <td class="text-center">{{ jadwal.lama_sesi }} menit</td>

                  <td class="text-center">
                    <VChip
                      :color="getStatusColor(jadwal.status_jadwal)"
                      size="small"
                      variant="tonal"
                    >
                      {{ getStatusLabel(jadwal.status_jadwal) }}
                    </VChip>
                  </td>

                  <td class="text-center">
                    <VBtn
                      color="primary"
                      size="small"
                      variant="tonal"
                      prepend-icon="ri-edit-line"
                      @click="editStatusJadwal(jadwal)"
                    >
                      Edit Status
                    </VBtn>
                  </td>
                </tr>
              </tbody>
            </VTable>
          </VExpansionPanelText>
        </VExpansionPanel>
      </VExpansionPanels>

      <!-- Tidak Ada Data -->
      <div
        v-else
        class="text-center text-grey mt-6"
      >
        Tidak ada data jadwal pulang tersedia.
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-space-between align-center mt-4">
        <span class="text-body-2">
          Menampilkan {{ paginatedGroups.length }}
          dari {{ filteredGroups.length }} guru
        </span>

        <div
          class="d-flex align-center"
          style="gap: 24px"
        >
          <VBtn
            size="small"
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
          >
            Prev
          </VBtn>

          <span class="text-caption">
            Halaman {{ currentPage }} dari {{ totalPages }}
          </span>

          <VBtn
            size="small"
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
          >
            Next
          </VBtn>
        </div>
      </div>
    </VCard>
  </VCol>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'
import Cookies from 'js-cookie'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const jadwalData = ref([])
const perPage = ref(5)
const currentPage = ref(1)
const search = ref('')
const loading = ref(false)

const headers = {
  Authorization: `Bearer ${token}`,
}

// ========================================
// URUTAN HARI
// ========================================

const hariUrut = [
  'Senin',
  'Selasa',
  'Rabu',
  'Kamis',
  'Jumat',
  'Sabtu',
  'Minggu',
]

// ========================================
// GROUPING JADWAL BERDASARKAN GURU
// ========================================

const groupedJadwals = computed(() => {
  const grouped = {}

  jadwalData.value.forEach(item => {
    const sesi = item.sesi_pulang
    const id = sesi?.data_diri_id
    const namaGuru =
      sesi?.data_diri?.nama_guru || 'Tidak diketahui'

    if (!grouped[id]) {
      grouped[id] = {
        data_diri_id: id,
        nama_guru: namaGuru,
        jadwal: [],
      }
    }

    grouped[id].jadwal.push({
      id: item.id,
      hari: sesi?.hari,
      jam_mulai: sesi?.jam_mulai,
      lama_sesi: sesi?.lama_sesi,
      status_jadwal: item.status_jadwal,
    })
  })

  // Sorting berdasarkan hari dan jam
  Object.values(grouped).forEach(group => {
    group.jadwal.sort((a, b) => {
      const hariA = hariUrut.indexOf(a.hari)
      const hariB = hariUrut.indexOf(b.hari)

      if (hariA !== hariB) {
        return hariA - hariB
      }

      return (a.jam_mulai || '').localeCompare(
        b.jam_mulai || '',
      )
    })
  })

  return Object.values(grouped)
})

// ========================================
// FILTER PENCARIAN
// ========================================

const filteredGroups = computed(() => {
  if (!search.value) {
    return groupedJadwals.value
  }

  return groupedJadwals.value.filter(group =>
    group.nama_guru
      .toLowerCase()
      .includes(search.value.toLowerCase()),
  )
})

// ========================================
// PAGINATION
// ========================================

const totalPages = computed(() =>
  Math.ceil(filteredGroups.value.length / perPage.value) || 1,
)

const paginatedGroups = computed(() => {
  const start = (currentPage.value - 1) * perPage.value

  return filteredGroups.value.slice(
    start,
    start + perPage.value,
  )
})

watch([search, perPage], () => {
  currentPage.value = 1
})

const goToPage = page => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

// ========================================
// FETCH DATA JADWAL PULANG
// ========================================

const fetchJadwalData = async () => {
  try {
    loading.value = true

    const res = await axios.get(
      `${API_URL}/admin/jadwal-pulang/get-all`,
      {
        headers,
        withCredentials: true,
      },
    )

    jadwalData.value = res.data.data
  } catch (err) {
    console.error('Gagal fetch jadwal pulang:', err)

    Swal.fire(
      'Gagal',
      err.response?.data?.message ||
        'Tidak dapat mengambil data jadwal pulang.',
      'error',
    )
  } finally {
    loading.value = false
  }
}

// ========================================
// BUAT JADWAL PULANG
// ========================================

const buatJadwal = async () => {
  try {
    const konfirmasi = await Swal.fire({
      title: 'Buat Jadwal Pulang',
      text: 'Apakah Anda yakin ingin membuat jadwal pulang berdasarkan sesi hari ini?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Buat Jadwal',
      cancelButtonText: 'Batal',
    })

    if (!konfirmasi.isConfirmed) return

    const res = await axios.get(
      `${API_URL}/admin/jadwal-pulang/buat-jadwal-hari-ini`,
      {
        headers,
        withCredentials: true,
      },
    )

    await Swal.fire(
      'Berhasil',
      res.data.message || 'Jadwal pulang berhasil dibuat.',
      'success',
    )

    await fetchJadwalData()
  } catch (error) {
    console.error('Gagal membuat jadwal pulang:', error)

    if (error.response?.status === 401) {
      Swal.fire(
        'Gagal',
        'Token tidak valid atau sudah kedaluwarsa. Silakan login ulang.',
        'error',
      )
    } else if (error.response?.status === 404) {
      Swal.fire(
        'Info',
        'Tidak ada sesi pulang untuk hari ini.',
        'info',
      )
    } else {
      Swal.fire(
        'Gagal',
        error.response?.data?.message ||
          'Gagal membuat jadwal pulang.',
        'error',
      )
    }
  }
}

// ========================================
// HAPUS JADWAL PULANG
// ========================================

const hapusJadwal = async () => {
  const result = await Swal.fire({
    title: 'Hapus Jadwal Pulang Hari Ini',
    text: 'Jadwal hari ini yang belum dimulai akan dihapus. Riwayat dan jadwal yang sudah dimulai tidak akan dihapus.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Tidak',
  })

  if (!result.isConfirmed) return

  try {
    const res = await axios.get(
      `${API_URL}/admin/jadwal-pulang/hapus-jadwal`,
      {
        headers,
        withCredentials: true,
      },
    )

    await Swal.fire(
      'Berhasil',
      res.data.message || 'Jadwal pulang hari ini berhasil dibersihkan.',
      'success',
    )

    await fetchJadwalData()
  } catch (error) {
    console.error('Gagal menghapus jadwal pulang:', error)

    Swal.fire(
      'Gagal',
      error.response?.data?.message ||
        'Gagal menghapus jadwal pulang.',
      'error',
    )
  }
}

// ========================================
// EDIT STATUS JADWAL
// ========================================

const editStatusJadwal = async jadwal => {
  // Tahap 1: Pilih status
  const result = await Swal.fire({
    title: 'Edit Status Jadwal Pulang',
    text: `Pilih status untuk jadwal ${jadwal.hari} pukul ${jadwal.jam_mulai?.slice(0, 5)}`,
    input: 'select',
    inputOptions: {
      belum_mulai: 'Belum Mulai',
      dimulai: 'Dimulai',
      selesai: 'Selesai',
    },
    inputValue: jadwal.status_jadwal,
    showCancelButton: true,
    confirmButtonText: 'Lanjutkan',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#7367F0',
    inputValidator: value => {
      if (!value) {
        return 'Silakan pilih status'
      }
    },
  })

  if (!result.isConfirmed) return

  const statusBaru = result.value

  if (statusBaru === jadwal.status_jadwal) {
    await Swal.fire({
      icon: 'info',
      title: 'Tidak Ada Perubahan',
      text: 'Status yang dipilih sama dengan status saat ini.',
      confirmButtonText: 'OK',
    })

    return
  }

  // Tahap 2: Konfirmasi
  const konfirmasi = await Swal.fire({
    icon: 'warning',
    title: 'Konfirmasi Perubahan',
    html: `
      <div style="text-align: center;">
        <p>
          Apakah Anda yakin ingin mengubah status jadwal pulang ini?
        </p>

        <div style="
          margin-top: 15px;
          padding: 12px;
          border-radius: 8px;
          background: #f8f9fa;
          font-size: 14px;
        ">
          <strong>${jadwal.hari}</strong>
          <br>
          Jam ${jadwal.jam_mulai?.slice(0, 5)}
          <br><br>

          <span>
            Status saat ini:
            <strong>${getStatusLabel(jadwal.status_jadwal)}</strong>
          </span>

          <br>

          <span>
            Menjadi:
            <strong>${getStatusLabel(statusBaru)}</strong>
          </span>
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Ya, Ubah Status',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#7367F0',
    cancelButtonColor: '#6c757d',
  })

  if (!konfirmasi.isConfirmed) return

  try {
    await axios.put(
      `${API_URL}/admin/jadwal-pulang/edit-status/${jadwal.id}/${statusBaru}`,
      {},
      {
        headers,
        withCredentials: true,
      },
    )

    await fetchJadwalData()

    await Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Status jadwal pulang berhasil diubah.',
      timer: 1500,
      showConfirmButton: false,
    })
  } catch (error) {
    console.error('Gagal mengubah status:', error)

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text:
        error.response?.data?.message ||
        'Gagal mengubah status jadwal pulang.',
    })
  }
}

// ========================================
// STATUS JADWAL
// ========================================

const getStatusColor = status => {
  switch (status) {
    case 'belum_mulai':
      return 'warning'

    case 'dimulai':
      return 'success'

    case 'selesai':
      return 'info'

    default:
      return 'secondary'
  }
}

const getStatusLabel = status => {
  switch (status) {
    case 'belum_mulai':
      return 'Belum Mulai'

    case 'dimulai':
      return 'Dimulai'

    case 'selesai':
      return 'Selesai'

    default:
      return status
  }
}

// ========================================
// INITIALIZATION
// ========================================

onMounted(() => {
  fetchJadwalData()
})
</script>

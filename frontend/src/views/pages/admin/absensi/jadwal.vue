<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Daftar Jadwal Guru">
      <!-- Search -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="search"
          placeholder="Cari nama guru..."
          variant="outlined"
          density="compact"
          style="max-width: 300px"
          clearable />
      </div>

      <!-- Tombol & Per Page -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VMenu offset-y>
          <template #activator="{ props }">
            <VBtn color="primary" v-bind="props"> Aksi Jadwal </VBtn>
          </template>

          <VList bg-color="white" elevation="2">
            <VListItem>
              <VBtn @click="buatJadwal" color="success" block> Buat Jadwal </VBtn>
            </VListItem>

            <VListItem>
              <VBtn @click="hapusJadwal" color="error" block> Hapus Jadwal </VBtn>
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
          variant="outlined" />
      </div>

      <!-- Panel per Guru -->
      <VExpansionPanels multiple>
        <VExpansionPanel v-for="(group, index) in paginatedGroups" :key="index">
          <VExpansionPanelTitle>
            <div class="text-subtitle-1 font-weight-medium">{{ group.nama_guru }}</div>
          </VExpansionPanelTitle>

          <VExpansionPanelText>
            <VTable dense class="rounded-lg">
              <thead>
                <tr>
                  <th class="text-center">Hari</th>
                  <th class="text-center">Jam Mulai</th>
                  <th class="text-center">Urutan Sesi</th>
                  <th class="text-center">Status Jadwal</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(jadwal, idx) in group.jadwal" :key="idx">
                  <td class="text-center">
                    {{ jadwal.hari }}
                  </td>

                  <td class="text-center">
                    {{ jadwal.jam_mulai?.slice(0, 5) }}
                  </td>

                  <td class="text-center">
                    {{ jadwal.urutan_sesi }}
                  </td>

                  <!-- Status -->
                  <td class="text-center">
                    <VChip :color="getStatusColor(jadwal.status_jadwal)" size="small" variant="tonal">
                      {{ getStatusLabel(jadwal.status_jadwal) }}
                    </VChip>
                  </td>

                  <!-- Aksi -->
                  <td class="text-center">
                    <VBtn
                      color="primary"
                      size="small"
                      variant="tonal"
                      prepend-icon="ri-edit-line"
                      @click="editStatusJadwal(jadwal)">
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
      <div v-if="paginatedGroups.length === 0" class="text-center text-grey mt-6">Tidak ada data jadwal tersedia.</div>

      <!-- Pagination -->
      <div class="d-flex justify-space-between align-center mt-4">
        <span class="text-body-2">
          Menampilkan {{ paginatedGroups.length }} dari {{ filteredGroups.length }} guru
        </span>
        <div class="d-flex align-center" style="gap: 24px">
          <VBtn size="small" @click="goToPage(currentPage - 1)" :disabled="currentPage === 1">Prev</VBtn>
          <span class="text-caption">Halaman {{ currentPage }} dari {{ totalPages }}</span>
          <VBtn size="small" @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages">Next</VBtn>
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

// Urutan hari
const hariUrut = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']

// Grouping jadwal berdasarkan guru
const groupedJadwals = computed(() => {
  const grouped = {}

  jadwalData.value.forEach((item) => {
    const id = item.sesi?.data_diri_id
    const namaGuru = item.sesi?.data_diri?.nama_guru || 'Tidak diketahui'

    if (!grouped[id]) {
      grouped[id] = { nama_guru: namaGuru, jadwal: [] }
    }

    grouped[id].jadwal.push({
      id: item.id,
      hari: item.sesi?.hari,
      jam_mulai: item.sesi?.jam_mulai,
      urutan_sesi: item.sesi?.urutan_sesi,
      status_jadwal: item.status_jadwal,
    })
  })

  // Sorting
  for (const key in grouped) {
    grouped[key].jadwal.sort((a, b) => {
      const hariA = hariUrut.indexOf(a.hari)
      const hariB = hariUrut.indexOf(b.hari)
      if (hariA !== hariB) return hariA - hariB
      return a.urutan_sesi - b.urutan_sesi
    })
  }

  return Object.values(grouped)
})

// Filter berdasarkan pencarian
const filteredGroups = computed(() => {
  if (!search.value) return groupedJadwals.value
  return groupedJadwals.value.filter((group) => group.nama_guru.toLowerCase().includes(search.value.toLowerCase()))
})

// Total halaman
const totalPages = computed(() => Math.ceil(filteredGroups.value.length / perPage.value) || 1)

// Data per halaman
const paginatedGroups = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return filteredGroups.value.slice(start, end)
})

// Reset ke halaman 1 saat search berubah
watch(search, () => {
  currentPage.value = 1
})

// Pindah halaman
const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

// Fetch data dari API
const fetchJadwalData = async () => {
  try {
    const res = await axios.get(`${API_URL}/admin/jadwal/get-alljadwal`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    jadwalData.value = res.data.data
  } catch (err) {
    console.error('Gagal fetch jadwal:', err)
  }
}

onMounted(() => {
  fetchJadwalData()
})

// Fungsi tombol (placeholder)
const buatJadwal = async () => {
  try {
    await axios.get(`${API_URL}/admin/jadwal/buat-jadwal-hari-ini`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    Swal.fire('Berhasil', 'Jadwal berhasil dibuat.', 'success')
    fetchJadwalData()
  } catch (error) {
    console.error('Gagal membuat jadwal:', error)
    if (error.response?.status === 401) {
      Swal.fire('Gagal', 'Token tidak valid atau sudah kedaluwarsa. Silakan login ulang.', 'error')
    } else if (error.response?.status === 404) {
      Swal.fire('Info', 'Tidak ada sesi untuk hari ini.', 'info')
    } else {
      Swal.fire('Gagal', 'Gagal membuat jadwal.', 'error')
    }
  }
}

// Fungsi tombol hapus jadwal
const hapusJadwal = async () => {
  const result = await Swal.fire({
    title: 'Hapus Semua Jadwal',
    text: 'Apakah Anda yakin ingin menghapus semua jadwal?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Tidak',
  })

  if (!result.isConfirmed) return

  try {
    await axios.get(`${API_URL}/admin/jadwal/hapus-jadwal`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
      withCredentials: true,
    })
    Swal.fire('Berhasil', 'Semua jadwal berhasil dihapus.', 'success')
    fetchJadwalData()
  } catch (error) {
    console.error('Gagal trigger hapus jadwal:', error)
  }
}

const editStatusJadwal = async (jadwal) => {
  // Tahap 1: Pilih status
  const result = await Swal.fire({
    title: 'Edit Status Jadwal',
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
    inputValidator: (value) => {
      if (!value) {
        return 'Silakan pilih status'
      }
    },
  })

  if (!result.isConfirmed) return

  const statusBaru = result.value

  // Cek apakah status memang berubah
  if (statusBaru === jadwal.status_jadwal) {
    await Swal.fire({
      icon: 'info',
      title: 'Tidak Ada Perubahan',
      text: 'Status yang dipilih sama dengan status saat ini.',
      confirmButtonText: 'OK',
    })

    return
  }

  // Tahap 2: Konfirmasi sebelum dikirim ke backend
  const konfirmasi = await Swal.fire({
    icon: 'warning',
    title: 'Konfirmasi Perubahan',
    html: `
      <div style="text-align: center;">
        <p>
          Apakah Anda yakin ingin mengubah status jadwal ini?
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

  // User batal
  if (!konfirmasi.isConfirmed) return

  // Kirim ke backend
  try {
    await axios.get(`${API_URL}/admin/jadwal/edit-status/${jadwal.id}/${statusBaru}`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
      withCredentials: true,
    })

    // Update data di tabel
    jadwal.status_jadwal = statusBaru

    await Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Status jadwal berhasil diubah.',
      timer: 1500,
      showConfirmButton: false,
    })
  } catch (error) {
    console.error('Gagal mengubah status:', error)

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: error.response?.data?.message || 'Gagal mengubah status jadwal.',
    })
  }
}

const getStatusColor = (status) => {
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

const getStatusLabel = (status) => {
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
</script>

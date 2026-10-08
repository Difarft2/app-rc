<template>
  <VCol cols="12">
    <VCard
      class="pa-4"
      title="Daftar Sesi Guru"
    >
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

      <!-- Tombol Tambah & Per Page -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VBtn
          color="success"
          @click="openAddModal"
          >+ Tambah Sesi</VBtn
        >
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

      <!-- Loading State -->
      <div
        v-if="loadingSesi"
        class="d-flex justify-center align-center py-6"
      >
        <VProgressCircular
          indeterminate
          color="primary"
          size="48"
        />
      </div>

      <!-- Jika Tidak Ada Data -->
      <div
        v-else-if="paginatedGroups.length === 0"
        class="text-center text-grey mt-6"
      >
        Tidak ada data sesi tersedia.
      </div>

      <!-- Daftar Sesi per Guru -->
      <VExpansionPanels
        v-else
        multiple
      >
        <VExpansionPanel
          v-for="(group, index) in paginatedGroups"
          :key="index"
        >
          <VExpansionPanelTitle>
            <div class="text-subtitle-1 font-weight-medium">{{ group.nama_guru }}</div>
          </VExpansionPanelTitle>

          <VExpansionPanelText>
            <VTable
              dense
              class="rounded-lg"
            >
              <thead>
                <tr>
                  <th class="text-center">Hari</th>
                  <th class="text-center">Jam Mulai</th>
                  <th class="text-center">Lama Sesi (menit)</th>
                  <th class="text-center">Urutan Sesi</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(sesi, idx) in group.sesi"
                  :key="idx"
                >
                  <td class="text-center">{{ sesi.hari }}</td>
                  <td class="text-center">{{ sesi.jam_mulai.slice(0, 5) }}</td>
                  <td class="text-center">{{ sesi.lama_sesi }}</td>
                  <td class="text-center">{{ sesi.urutan_sesi }}</td>
                  <td>
                    <div
                      class="d-flex justify-center align-center"
                      style="gap: 20px"
                    >
                      <VBtn
                        color="primary"
                        size="small"
                        @click="() => openEditModal(sesi)"
                      >
                        <i class="ri-edit-box-line"></i>
                      </VBtn>
                      <VBtn
                        color="error"
                        size="small"
                        @click="() => deleteSesi(sesi.id)"
                      >
                        <i class="ri-delete-bin-2-line"></i>
                      </VBtn>
                    </div>
                  </td>
                </tr>
              </tbody>
            </VTable>
          </VExpansionPanelText>
        </VExpansionPanel>
      </VExpansionPanels>

      <!-- Pagination -->
      <div class="d-flex justify-space-between align-center mt-4">
        <span class="text-body-2"> Menampilkan {{ paginatedGroups.length }} dari {{ totalPages }} guru </span>
        <div
          class="d-flex align-center"
          style="gap: 24px"
        >
          <VBtn
            size="small"
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            >Prev</VBtn
          >
          <span class="text-caption">Halaman {{ currentPage }} dari {{ totalPages }}</span>
          <VBtn
            size="small"
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            >Next</VBtn
          >
        </div>
      </div>
    </VCard>

    <!-- Modal Tambah -->
    <VDialog
      v-model="showAddModal"
      max-width="500px"
    >
      <VCard>
        <VCardTitle>Tambah Sesi</VCardTitle>
        <VCardText>
          <VForm>
            <VSelect
              v-model="newSesi.data_diri_id"
              :items="guruOptions"
              item-title="nama"
              item-value="id"
              label="Nama Guru"
              variant="outlined"
              density="compact"
              class="mb-3"
              :loading="loadingGuru"
            />

            <VSelect
              v-model="newSesi.hari"
              :items="['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']"
              label="Hari"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="newSesi.jam_mulai"
              label="Jam Mulai"
              variant="outlined"
              density="compact"
              class="mb-3"
              type="time"
            />
            <VTextField
              v-model="newSesi.lama_sesi"
              label="Lama Sesi (menit)"
              type="number"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="newSesi.urutan_sesi"
              label="Urutan Sesi"
              type="number"
              variant="outlined"
              density="compact"
            />
          </VForm>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn
            text
            @click="closeAddModal"
            >Batal</VBtn
          >
          <VBtn
            color="success"
            @click="addSesi"
            >Tambah</VBtn
          >
        </VCardActions>
      </VCard>
    </VDialog>

    <!-- Modal Edit -->
    <VDialog
      v-model="showEditModal"
      max-width="500px"
    >
      <VCard>
        <VCardTitle>Edit Sesi</VCardTitle>
        <VCardText>
          <VForm>
            <VSelect
              v-model="editedSesi.data_diri_id"
              :items="guruOptions"
              item-title="nama"
              item-value="id"
              label="Nama Guru"
              variant="outlined"
              density="compact"
              class="mb-3"
              :loading="loadingGuru"
              disabled
            />

            <VSelect
              v-model="editedSesi.hari"
              :items="['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']"
              label="Hari"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="editedSesi.jam_mulai"
              label="Jam Mulai"
              variant="outlined"
              density="compact"
              class="mb-3"
              type="time"
            />
            <VTextField
              v-model="editedSesi.lama_sesi"
              label="Lama Sesi (menit)"
              type="number"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="editedSesi.urutan_sesi"
              label="Urutan Sesi"
              type="number"
              variant="outlined"
              density="compact"
            />
          </VForm>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn
            text
            @click="closeEditModal"
            >Batal</VBtn
          >
          <VBtn
            color="success"
            @click="editSesi"
            >Simpan</VBtn
          >
        </VCardActions>
      </VCard>
    </VDialog>
  </VCol>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'
import Cookies from 'js-cookie'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const showAddModal = ref(false)
const guruOptions = ref([])
const loadingGuru = ref(false)
const sesiData = ref([])
const perPage = ref(5)
const currentPage = ref(1)
const showEditModal = ref(false)
const loadingSesi = ref(false)

const newSesi = ref({
  data_diri_id: '',
  hari: '',
  jam_mulai: '',
  lama_sesi: '',
  urutan_sesi: '',
})

const editedSesi = ref({
  id: null,
  data_diri_id: '',
  hari: '',
  jam_mulai: '',
  lama_sesi: '',
  urutan_sesi: '',
})

const search = ref('') //Untuk menampung input pencarian

// Filter berdasarkan pencarian
const filteredGroups = computed(() => {
  if (!search.value) return groupedSessions.value
  return groupedSessions.value.filter(group => group.nama_guru.toLowerCase().includes(search.value.toLowerCase()))
})

const totalPages = computed(() => Math.ceil(filteredGroups.value.length / perPage.value))

// Data sesi yang sudah dipaginasi
const paginatedGroups = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return filteredGroups.value.slice(start, end)
})

// Membuka modal edit dan mengisi data sesi yang akan diedit
const openEditModal = sesi => {
  editedSesi.value = { ...sesi }
  editedSesi.value.jam_mulai = sesi.jam_mulai.substring(0, 5)
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  editedSesi.value = {
    id: null,
    data_diri_id: '',
    hari: '',
    jam_mulai: '',
    lama_sesi: '',
    urutan_sesi: '',
  }
}

// Menghapus sesi
const deleteSesi = async id => {
  const confirm = await Swal.fire({
    title: 'Yakin ingin menghapus sesi ini?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })

  if (confirm.isConfirmed) {
    try {
      const res = await axios.delete(`${API_URL}/admin/sesi/delete-sesi/${id}`, {
        headers: { Authorization: `Bearer ${token}` },
        withCredentials: true,
      })

      Swal.fire('Berhasil', res.data.message, 'success')
      fetchSesiData()
    } catch (err) {
      console.error('Gagal hapus sesi:', err)
      Swal.fire('Gagal', 'Terjadi kesalahan saat menghapus sesi.', 'error')
    }
  }
}

// Mengedit sesi
const editSesi = async () => {
  try {
    const res = await axios.put(`${API_URL}/admin/sesi/update-sesi/${editedSesi.value.id}`, editedSesi.value, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })

    Swal.fire('Berhasil', res.data.message, 'success')
    showEditModal.value = false
    fetchSesiData()
  } catch (err) {
    console.log('Gagal edit sesi:', err.response.data)
  }
}

// Mengelompokkan sesi berdasarkan guru
const groupedSessions = computed(() => {
  const grouped = {}

  sesiData.value.forEach(item => {
    const id = item.data_diri_id
    const namaGuru = item.data_diri?.nama_guru || 'Tidak diketahui'

    if (!grouped[id]) {
      grouped[id] = {
        nama_guru: namaGuru,
        sesi: [],
      }
    }

    grouped[id].sesi.push(item)
  })

  const hariUrut = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']

  // Urutkan sesi berdasarkan hari dan urutan_sesi
  for (const key in grouped) {
    grouped[key].sesi.sort((a, b) => {
      const hariA = hariUrut.indexOf(a.hari)
      const hariB = hariUrut.indexOf(b.hari)

      if (hariA !== hariB) return hariA - hariB
      return a.urutan_sesi - b.urutan_sesi
    })
  }

  return Object.values(grouped)
})

// Navigasi halaman
const goToPage = page => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

//Modals
const openAddModal = () => (showAddModal.value = true)
const closeAddModal = () => (showAddModal.value = false)

// Fetch daftar guru untuk dropdown
const fetchGuruOptions = async () => {
  try {
    loadingGuru.value = true
    const res = await axios.get(`${API_URL}/admin/sesi/list-namaguru`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })

    const uniqueGuruMap = new Map()
    res.data.data.forEach(item => {
      if (!uniqueGuruMap.has(item.data_diri_id)) {
        uniqueGuruMap.set(item.data_diri_id, item.nama_guru)
      }
    })

    guruOptions.value = res.data.data.map(item => ({
      id: item.id,
      nama: item.nama_guru,
    }))
  } catch (err) {
    console.error('Gagal fetch guru:', err)
  } finally {
    loadingGuru.value = false
  }
}

// Fetch data sesi dari API
const fetchSesiData = async () => {
  try {
    const res = await axios.get(`${API_URL}/admin/sesi/get-allsesi`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    sesiData.value = res.data.data
  } catch (err) {
    console.error('Gagal fetch sesi:', err)
    loadingSesi.value = false
  }
}

// Menambahkan sesi baru
const addSesi = async () => {
  try {
    const res = await axios.post(`${API_URL}/admin/sesi/create-sesi`, newSesi.value, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    Swal.fire('Berhasil', res.data.message, 'success')
    showAddModal.value = false
    newSesi.value = {
      data_diri_id: '',
      hari: '',
      jam_mulai: '',
      lama_sesi: '',
      urutan_sesi: '',
    }
    fetchSesiData()
  } catch (err) {
    console.error('Gagal tambah sesi:', err)
    Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan sesi.', 'error')
  }
}

onMounted(() => {
  fetchGuruOptions()
  fetchSesiData()
})
</script>

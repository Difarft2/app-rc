
<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Daftar Sesi Pulang">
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
        <VBtn color="success" @click="openAddModal">
          + Tambah Sesi Pulang
        </VBtn>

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
        v-if="loadingSesi"
        class="d-flex justify-center align-center py-6"
      >
        <VProgressCircular
          indeterminate
          color="primary"
          size="48"
        />
      </div>

      <!-- Data Kosong -->
      <div
        v-else-if="paginatedGroups.length === 0"
        class="text-center text-grey mt-6"
      >
        Tidak ada data sesi pulang tersedia.
      </div>

      <!-- Daftar Sesi per Guru -->
      <VExpansionPanels v-else multiple>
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
            <VTable class="rounded-lg">
              <thead>
                <tr>
                  <th class="text-center">Hari</th>
                  <th class="text-center">Jam Mulai Pulang</th>
                  <th class="text-center">Lama Sesi (Menit)</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>

              <tbody>
                <tr
                  v-for="sesi in group.sesi"
                  :key="sesi.id"
                >
                  <td class="text-center">
                    {{ sesi.hari }}
                  </td>

                  <td class="text-center">
                    {{ sesi.jam_mulai?.slice(0, 5) }}
                  </td>

                  <td class="text-center">{{ Number(sesi.lama_sesi ?? 60) }} menit</td>

                  <td>
                    <div
                      class="d-flex justify-center align-center"
                      style="gap: 20px"
                    >
                      <VBtn
                        color="primary"
                        size="small"
                        @click="openEditModal(sesi)"
                      >
                        <i class="ri-edit-box-line"></i>
                      </VBtn>

                      <VBtn
                        color="error"
                        size="small"
                        @click="deleteSesi(sesi.id)"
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
            :disabled="currentPage <= 1"
          >
            Prev
          </VBtn>

          <span class="text-caption">
            Halaman {{ currentPage }} dari {{ totalPages }}
          </span>

          <VBtn
            size="small"
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage >= totalPages"
          >
            Next
          </VBtn>
        </div>
      </div>
    </VCard>

    <!-- Modal Tambah -->
    <VDialog
      v-model="showAddModal"
      max-width="500px"
    >
      <VCard>
        <VCardTitle>Tambah Sesi Pulang</VCardTitle>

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
              :disabled="loadingGuru"
            />

            <VSelect
              v-model="newSesi.hari"
              :items="hariOptions"
              label="Hari"
              variant="outlined"
              density="compact"
              class="mb-3"
            />

            <VTextField
              v-model="newSesi.jam_mulai"
              label="Jam Mulai Pulang"
              variant="outlined"
              density="compact"
              class="mb-3"
              type="time"
            />

            <VTextField
              v-model.number="newSesi.lama_sesi"
              label="Lama Sesi (menit)"
              type="number"
              min="1"
              max="1440"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
          </VForm>
        </VCardText>

        <VCardActions class="justify-end">
          <VBtn
            @click="closeAddModal"
          >
            Batal
          </VBtn>

          <VBtn
            color="success"
            :loading="saving"
            :disabled="saving"
            @click="addSesi"
          >
            Tambah
          </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <!-- Modal Edit -->
    <VDialog
      v-model="showEditModal"
      max-width="500px"
    >
      <VCard>
        <VCardTitle>Edit Sesi Pulang</VCardTitle>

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
              :items="hariOptions"
              label="Hari"
              variant="outlined"
              density="compact"
              class="mb-3"
            />

            <VTextField
              v-model="editedSesi.jam_mulai"
              label="Jam Mulai Pulang"
              variant="outlined"
              density="compact"
              class="mb-3"
              type="time"
            />

            <VTextField
              v-model.number="editedSesi.lama_sesi"
              label="Lama Sesi (menit)"
              type="number"
              min="1"
              max="1440"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
          </VForm>
        </VCardText>

        <VCardActions class="justify-end">
          <VBtn @click="closeEditModal">
            Batal
          </VBtn>

          <VBtn
            color="success"
            :loading="saving"
            :disabled="saving"
            @click="editSesi"
          >
            Simpan
          </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
  </VCol>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'
import Cookies from 'js-cookie'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const hariOptions = [
  'Senin',
  'Selasa',
  'Rabu',
  'Kamis',
  'Jumat',
  'Sabtu',
  'Minggu',
]

const showAddModal = ref(false)
const showEditModal = ref(false)

const guruOptions = ref([])
const sesiData = ref([])

const loadingGuru = ref(false)
const loadingSesi = ref(false)
const saving = ref(false)

const perPage = ref(5)
const currentPage = ref(1)
const search = ref('')

const newSesi = ref({
  data_diri_id: '',
  hari: '',
  jam_mulai: '',
  lama_sesi: 60,
})

const editedSesi = ref({
  id: null,
  data_diri_id: '',
  hari: '',
  jam_mulai: '',
  lama_sesi: 60,
})

const headers = {
  Authorization: `Bearer ${token}`,
}

// ========================================
// GROUPING DATA SESI BERDASARKAN GURU
// ========================================

const groupedSessions = computed(() => {
  const grouped = {}

  sesiData.value.forEach(item => {
    const id = item.data_diri_id
    const namaGuru = item.data_diri?.nama_guru || 'Tidak diketahui'

    if (!grouped[id]) {
      grouped[id] = {
        data_diri_id: id,
        nama_guru: namaGuru,
        sesi: [],
      }
    }

    grouped[id].sesi.push(item)
  })

  const hariUrut = [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu',
  ]

  Object.values(grouped).forEach(group => {
    group.sesi.sort((a, b) => {
      const hariA = hariUrut.indexOf(a.hari)
      const hariB = hariUrut.indexOf(b.hari)

      if (hariA !== hariB) {
        return hariA - hariB
      }

      return a.jam_mulai.localeCompare(b.jam_mulai)
    })
  })

  return Object.values(grouped)
})

// ========================================
// SEARCH
// ========================================

const filteredGroups = computed(() => {
  if (!search.value) {
    return groupedSessions.value
  }

  const keyword = search.value.toLowerCase()

  return groupedSessions.value.filter(group =>
    group.nama_guru.toLowerCase().includes(keyword),
  )
})

// ========================================
// PAGINATION
// ========================================

const totalPages = computed(() =>
  Math.max(1, Math.ceil(filteredGroups.value.length / perPage.value)),
)

const paginatedGroups = computed(() => {
  const start = (currentPage.value - 1) * perPage.value

  return filteredGroups.value.slice(
    start,
    start + perPage.value,
  )
})

const goToPage = page => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

watch([search, perPage], () => {
  currentPage.value = 1
})

// ========================================
// FETCH DAFTAR GURU
// ========================================

const fetchGuruOptions = async () => {
  try {
    loadingGuru.value = true

    // Menggunakan endpoint daftar guru yang sudah tersedia.
    const res = await axios.get(
      `${API_URL}/admin/sesi/list-namaguru`,
      {
        headers,
        withCredentials: true,
      },
    )

    guruOptions.value = res.data.data.map(item => ({
      id: item.id,
      nama: item.nama_guru,
    }))
  } catch (err) {
    console.error('Gagal fetch guru:', err)

    Swal.fire(
      'Gagal',
      'Tidak dapat mengambil daftar guru.',
      'error',
    )
  } finally {
    loadingGuru.value = false
  }
}

// ========================================
// FETCH DATA SESI PULANG
// ========================================

const fetchSesiData = async () => {
  try {
    loadingSesi.value = true

    const res = await axios.get(
      `${API_URL}/admin/sesi-pulang/get-all`,
      {
        headers,
        withCredentials: true,
      },
    )

    sesiData.value = res.data.data
  } catch (err) {
    console.error('Gagal fetch sesi pulang:', err)

    Swal.fire(
      'Gagal',
      'Tidak dapat mengambil data sesi pulang.',
      'error',
    )
  } finally {
    loadingSesi.value = false
  }
}

// ========================================
// MODAL TAMBAH
// ========================================

const openAddModal = () => {
  newSesi.value = {
    data_diri_id: '',
    hari: '',
    jam_mulai: '',
    lama_sesi: 60,
  }

  showAddModal.value = true
}

const closeAddModal = () => {
  showAddModal.value = false
}

const addSesi = async () => {
  if (
    !newSesi.value.data_diri_id ||
    !newSesi.value.hari ||
    !newSesi.value.jam_mulai ||
    !Number.isInteger(newSesi.value.lama_sesi) ||
    newSesi.value.lama_sesi < 1 ||
    newSesi.value.lama_sesi > 1440
  ) {
    Swal.fire(
      'Perhatian',
      'Semua field wajib diisi.',
      'warning',
    )

    return
  }

  try {
    saving.value = true

    const res = await axios.post(
      `${API_URL}/admin/sesi-pulang/create`,
      newSesi.value,
      {
        headers,
        withCredentials: true,
      },
    )

    Swal.fire(
      'Berhasil',
      res.data.message || 'Sesi pulang berhasil ditambahkan.',
      'success',
    )

    closeAddModal()
    await fetchSesiData()
  } catch (err) {
    console.error('Gagal tambah sesi pulang:', err)

    const message =
      err.response?.data?.message ||
      'Terjadi kesalahan saat menambahkan sesi pulang.'

    Swal.fire('Gagal', message, 'error')
  } finally {
    saving.value = false
  }
}

// ========================================
// MODAL EDIT
// ========================================

const openEditModal = sesi => {
  editedSesi.value = {
    id: sesi.id,
    data_diri_id: sesi.data_diri_id,
    hari: sesi.hari,
    jam_mulai: sesi.jam_mulai?.substring(0, 5) || '',
    lama_sesi: sesi.lama_sesi || 60,
  }

  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false

  editedSesi.value = {
    id: null,
    data_diri_id: '',
    hari: '',
    jam_mulai: '',
    lama_sesi: 60,
  }
}

const editSesi = async () => {
  if (
    !editedSesi.value.hari ||
    !editedSesi.value.jam_mulai ||
    !Number.isInteger(editedSesi.value.lama_sesi) ||
    editedSesi.value.lama_sesi < 1 ||
    editedSesi.value.lama_sesi > 1440
  ) {
    Swal.fire(
      'Perhatian',
      'Hari dan jam mulai wajib diisi.',
      'warning',
    )

    return
  }

  try {
    saving.value = true

    const payload = {
      hari: editedSesi.value.hari,
      jam_mulai: editedSesi.value.jam_mulai,
      lama_sesi: editedSesi.value.lama_sesi,
    }

    const res = await axios.put(
      `${API_URL}/admin/sesi-pulang/update/${editedSesi.value.id}`,
      payload,
      {
        headers,
        withCredentials: true,
      },
    )

    Swal.fire(
      'Berhasil',
      res.data.message || 'Sesi pulang berhasil diperbarui.',
      'success',
    )

    closeEditModal()
    await fetchSesiData()
  } catch (err) {
    console.error('Gagal edit sesi pulang:', err)

    const message =
      err.response?.data?.message ||
      'Terjadi kesalahan saat memperbarui sesi pulang.'

    Swal.fire('Gagal', message, 'error')
  } finally {
    saving.value = false
  }
}

// ========================================
// HAPUS SESI
// ========================================

const deleteSesi = async id => {
  const confirm = await Swal.fire({
    title: 'Yakin ingin menghapus sesi pulang ini?',
    text: 'Pastikan sesi ini tidak sedang digunakan oleh jadwal atau data absensi.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })

  if (!confirm.isConfirmed) {
    return
  }

  try {
    const res = await axios.delete(
      `${API_URL}/admin/sesi-pulang/delete/${id}`,
      {
        headers,
        withCredentials: true,
      },
    )

    Swal.fire(
      'Berhasil',
      res.data.message || 'Sesi pulang berhasil dihapus.',
      'success',
    )

    await fetchSesiData()
  } catch (err) {
    console.error('Gagal hapus sesi pulang:', err)

    const message =
      err.response?.data?.message ||
      'Terjadi kesalahan saat menghapus sesi pulang.'

    Swal.fire('Gagal', message, 'error')
  }
}

// ========================================
// INITIALIZATION
// ========================================

onMounted(() => {
  fetchGuruOptions()
  fetchSesiData()
})
</script>

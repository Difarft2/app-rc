<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const API_URL = import.meta.env.VITE_API_URL
const token = Cookies.get('auth_token')

const tahunAjaran = ref([])
const loading = ref(false)

const search = ref('')

const currentPage = ref(1)

const perPage = ref(10)

const perPageOptions = [5, 10, 15, 20]

const showAddModal = ref(false)
const showEditModal = ref(false)

const form = ref({
  tahun: '',
})

const editedItem = ref({})

const fetchData = async () => {
  loading.value = true

  try {
    const res = await axios.get(
      `${API_URL}/admin/tahun-ajaran/get-all-2`,

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    tahunAjaran.value = res.data.data
  } catch {
    Swal.fire('Gagal', 'Tidak dapat mengambil data', 'error')
  } finally {
    loading.value = false
  }
}

const tambahData = async () => {
  try {
    await axios.post(
      `${API_URL}/admin/tahun-ajaran/create`,

      form.value,

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    Swal.fire('Berhasil', 'Data berhasil ditambahkan', 'success')

    form.value = {
      tahun: '',
    }

    showAddModal.value = false

    fetchData()
  } catch (err) {
    Swal.fire(
      'Gagal',

      err.response?.data?.message || 'Terjadi kesalahan',

      'error'
    )
  }
}

const openEdit = (item) => {
  editedItem.value = { ...item }

  showEditModal.value = true
}

const updateData = async () => {
  try {
    await axios.put(
      `${API_URL}/admin/tahun-ajaran/update/${editedItem.value.id}`,

      editedItem.value,

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    Swal.fire('Berhasil', 'Data berhasil diubah', 'success')

    showEditModal.value = false

    fetchData()
  } catch {
    Swal.fire('Gagal', 'Terjadi kesalahan', 'error')
  }
}

const hapusData = async (id) => {
  const result = await Swal.fire({
    title: 'Hapus Tahun Ajaran?',

    html: `
      <div style="text-align:left">
        <p>
          Menghapus tahun ajaran akan menghapus seluruh
          data siswa yang terkait dengan tahun ajaran ini.
        </p>

        <p>
          <b>Tindakan ini tidak dapat dibatalkan.</b>
        </p>
      </div>
    `,

    icon: 'warning',

    showCancelButton: true,

    confirmButtonText: 'Lanjutkan',

    cancelButtonText: 'Batal',

    confirmButtonColor: '#f59e0b',
  })

  if (!result.isConfirmed) return

  const secondConfirm = await Swal.fire({
    title: 'Konfirmasi Terakhir',

    html: `
      <div style="text-align:left">

        <p>
          Anda akan menghapus:
        </p>

        <ul style="text-align:left">

          <li>Tahun ajaran</li>

          <li>Seluruh data siswa pada tahun tersebut</li>

        </ul>

        <br>

        <b>
          Apakah Anda benar-benar yakin?
        </b>

      </div>
    `,

    icon: 'error',

    showCancelButton: true,

    confirmButtonText: 'Ya, Hapus Semua',

    cancelButtonText: 'Batal',

    confirmButtonColor: '#dc2626',
  })

  if (!secondConfirm.isConfirmed) return

  try {
    await axios.delete(
      `${API_URL}/admin/tahun-ajaran/delete/${id}`,

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    Swal.fire(
      'Berhasil',

      'Tahun ajaran beserta seluruh data terkait berhasil dihapus.',

      'success'
    )

    fetchData()
  } catch (err) {
    Swal.fire(
      'Gagal',

      err.response?.data?.message || 'Terjadi kesalahan',

      'error'
    )
  }
}

const filteredData = computed(() => {
  const keyword = search.value.toLowerCase()

  return tahunAjaran.value.filter((item) => item.tahun?.toLowerCase().includes(keyword))
})

const totalPages = computed(() =>
  Math.max(
    1,

    Math.ceil(filteredData.value.length / perPage.value)
  )
)

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * perPage.value

  return filteredData.value.slice(
    start,

    start + perPage.value
  )
})

const toggleAktif = async (item) => {
  const akanDiaktifkan = !item.aktif

  const result = await Swal.fire({
    title: akanDiaktifkan ? 'Aktifkan Tahun Ajaran?' : 'Nonaktifkan Tahun Ajaran?',

    html: akanDiaktifkan
      ? `
    <div style="text-align:left">
      <p>
        Anda akan mengaktifkan tahun ajaran:
      </p>

      <p style="font-size:18px; font-weight:bold; text-align:center">
        ${item.tahun}
      </p>

      <p>
        Data yang terkait dengan tahun ajaran ini akan kembali
        tersedia dan dapat ditampilkan di sistem.
      </p>

      <p>
        Apakah Anda yakin ingin mengaktifkan tahun ajaran ini?
      </p>
    </div>
  `
      : `
    <div style="text-align:left">
      <p>
        Anda akan menonaktifkan tahun ajaran:
      </p>

      <p style="font-size:18px; font-weight:bold; text-align:center">
        ${item.tahun}
      </p>

      <p>
        Setelah dinonaktifkan, data yang terkait dengan tahun ajaran ini
        <b>tidak akan ditampilkan atau tersedia</b> pada sistem.
      </p>

      <p>
        Data tidak akan dihapus dan dapat ditampilkan kembali
        jika tahun ajaran ini diaktifkan kembali.
      </p>

      <p>
        <b>Apakah Anda yakin ingin menonaktifkan tahun ajaran ini?</b>
      </p>
    </div>
  `,

    icon: 'warning',

    showCancelButton: true,

    confirmButtonText: akanDiaktifkan ? 'Ya, Aktifkan' : 'Ya, Nonaktifkan',

    cancelButtonText: 'Batal',

    confirmButtonColor: akanDiaktifkan ? '#16a34a' : '#dc2626',
  })

  if (!result.isConfirmed) return

  try {
    await axios.patch(
      `${API_URL}/admin/tahun-ajaran/${item.id}/toggle-aktif`,
      {},
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    await fetchData()

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: akanDiaktifkan
        ? `Tahun ajaran ${item.tahun} berhasil diaktifkan`
        : `Tahun ajaran ${item.tahun} berhasil dinonaktifkan`,
      timer: 1500,
      showConfirmButton: false,
    })
  } catch (err) {
    Swal.fire('Gagal', err.response?.data?.message || 'Gagal mengubah status tahun ajaran', 'error')
  }
}

watch(
  [search, perPage],

  () => {
    currentPage.value = 1
  }
)

onMounted(fetchData)
</script>

<template>
  <VCard class="pa-4" title="Tahun Ajaran">
    <div class="d-flex align-center mb-4" style="gap: 15px">
      <VTextField
        v-model="search"
        label="Cari Tahun Ajaran"
        prepend-inner-icon="ri-search-line"
        density="compact"
        variant="outlined" />

      <VSpacer />

      <VBtn color="primary" @click="showAddModal = true"> Tambah </VBtn>
    </div>

    <VTable>
      <thead>
        <tr>
          <th>Tahun Ajaran</th>

          <th>Status</th>

          <th>Aksi</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="item in paginatedData" :key="item.id">
          <td>
            {{ item.tahun }}
          </td>

          <td>
            <VChip :size="'small'" :color="item.aktif ? 'success' : 'error'">
              {{ item.aktif ? 'Aktif' : 'Tidak Aktif' }}
            </VChip>
          </td>

          <td>
            <div class="d-flex" style="gap: 10px">
              <!-- Tombol Aktif / Nonaktif -->
              <VBtn icon size="small" :color="item.aktif ? 'warning' : 'success'" @click="toggleAktif(item)">
                <VIcon>
                  {{ item.aktif ? 'ri-toggle-line' : 'ri-checkbox-circle-line' }}
                </VIcon>

                <VTooltip activator="parent" location="top">
                  {{ item.aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                </VTooltip>
              </VBtn>

              <!-- Edit -->
              <VBtn icon size="small" color="primary" @click="openEdit(item)">
                <VIcon> ri-edit-line </VIcon>

                <VTooltip activator="parent" location="top"> Edit </VTooltip>
              </VBtn>

              <!-- Hapus -->
              <VBtn icon size="small" color="error" @click="hapusData(item.id)">
                <VIcon> ri-delete-bin-line </VIcon>

                <VTooltip activator="parent" location="top"> Hapus </VTooltip>
              </VBtn>
            </div>
          </td>
        </tr>
      </tbody>
    </VTable>
  </VCard>

  <VDialog v-model="showAddModal" max-width="500">
    <VCard>
      <VCardTitle> Tambah Tahun Ajaran </VCardTitle>

      <VCardText>
        <VTextField v-model="form.tahun" label="Tahun Ajaran" placeholder="2025/2026" />
      </VCardText>

      <VCardActions>
        <VSpacer />

        <VBtn text @click="showAddModal = false"> Batal </VBtn>

        <VBtn color="success" @click="tambahData"> Simpan </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>

  <VDialog v-model="showEditModal" max-width="500">
    <VCard>
      <VCardTitle> Edit Tahun Ajaran </VCardTitle>

      <VCardText>
        <VTextField v-model="editedItem.tahun" label="Tahun Ajaran" />
      </VCardText>

      <VCardActions>
        <VSpacer />

        <VBtn text @click="showEditModal = false"> Batal </VBtn>

        <VBtn color="success" @click="updateData"> Update </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>
</template>

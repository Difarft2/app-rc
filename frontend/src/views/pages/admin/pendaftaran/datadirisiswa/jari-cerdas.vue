<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const API_URL = import.meta.env.VITE_API_URL
const token = Cookies.get('auth_token')

const siswa = ref([])
const loading = ref(false)

const search = ref('')

const currentPage = ref(1)

const perPage = ref(10)

const perPageOptions = [5, 10, 15, 20]

const loadingCetak = ref(false)

const showEditModal = ref(false)
const showViewModal = ref(false)

const editedUser = ref({})
const detailSiswa = ref({})

const showCetakModal = ref(false)
const selectedTahunAjaran = ref(null)

const jenjangOptions = [
  { title: 'TK', value: 'TK' },
  { title: 'Pendampingan SD', value: 'SD' },
  { title: 'SMP', value: 'SMP' },
  { title: 'Calistung', value: 'calistung' },
  { title: 'English Kidz', value: 'english-kidz' },
  { title: 'Jari-Jari CCerdas', value: 'jari-cerdas' },
  { title: 'Baca Cepat 32 Jam (Roudhoh)', value: 'baca-cepat' },
  { title: 'Mengaji', value: 'mengaji' },
  { title: 'Informatika', value: 'informatika' },
]

const getJenjangLabel = (jenjang) => {
  if (!Array.isArray(jenjang)) {
    return jenjang || '-'
  }

  return jenjang
    .map((value) => {
      const item = jenjangOptions.find((option) => option.value === value)

      return item?.title || value
    })
    .join(', ')
}

const openCetakModal = async () => {
  selectedTahunAjaran.value = null

  await fetchTahunAjaran()

  showCetakModal.value = true
}

const getGedungLabel = (unit) => {
  switch (unit) {
    case 'gedung_1':
      return 'Gedung 1 - Jl. Kapten Martono No.11'

    case 'gedung_2':
      return 'Gedung 2 - Jl. Ade Irma Suryani'

    default:
      return '-'
  }
}

const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

const closeViewModal = () => {
  showViewModal.value = false
}

const fetchDataSiswa = async () => {
  loading.value = true

  try {
    const params = {}

    if (selectedTahunAjaran.value) {
      params.tahun_ajaran_id = selectedTahunAjaran.value
    }

    const res = await axios.get(`${API_URL}/admin/data-diri-siswa/jari-cerdas`, {
      params,

      headers: {
        Authorization: `Bearer ${token}`,
      },

      withCredentials: true,
    })

    siswa.value = res.data.data
  } catch {
    Swal.fire('Gagal', 'Tidak dapat mengambil data', 'error')
  } finally {
    loading.value = false
  }
}

const openEditModal = (item) => {
  editedUser.value = { ...item }

  showEditModal.value = true
}

const closeEditModal = () => {
  editedUser.value = {}
  showEditModal.value = false
}

const openViewModal = (item) => {
  detailSiswa.value = { ...item }
  showViewModal.value = true
}

const updateSiswa = async () => {
  try {
    await axios.put(
      `${API_URL}/admin/data-diri-siswa/update/${editedUser.value.id}`,

      editedUser.value,

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },

        withCredentials: true,
      }
    )

    Swal.fire(
      'Berhasil',

      'Data berhasil diperbarui',

      'success'
    )

    showEditModal.value = false

    fetchDataSiswa()
  } catch (err) {
    Swal.fire(
      'Gagal',

      err.response?.data?.message || 'Terjadi kesalahan',

      'error'
    )
  }
}

const deleteSiswa = async (id) => {
  const result = await Swal.fire({
    title: 'Hapus data?',

    text: 'Data tidak dapat dikembalikan',

    icon: 'warning',

    showCancelButton: true,

    confirmButtonText: 'Ya',

    cancelButtonText: 'Batal',
  })

  if (!result.isConfirmed) return

  try {
    await axios.delete(
      `${API_URL}/admin/data-diri-siswa/delete/${id}`,

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },

        withCredentials: true,
      }
    )

    Swal.fire(
      'Berhasil',

      'Data berhasil dihapus',

      'success'
    )

    fetchDataSiswa()
  } catch {
    Swal.fire(
      'Gagal',

      'Terjadi kesalahan',

      'error'
    )
  }
}

const filteredSiswa = computed(() => {
  const keyword = search.value.toLowerCase()

  return siswa.value.filter(
    (item) =>
      item.nama_lengkap?.toLowerCase().includes(keyword) ||
      item.nama_panggilan?.toLowerCase().includes(keyword) ||
      item.sekolah?.toLowerCase().includes(keyword) ||
      item.kelas?.toLowerCase().includes(keyword) ||
      item.tahun_ajaran?.tahun?.toLowerCase().includes(keyword)
  )
})

const paginatedSiswa = computed(() => {
  const start = (currentPage.value - 1) * perPage.value

  return filteredSiswa.value.slice(
    start,

    start + perPage.value
  )
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredSiswa.value.length / perPage.value)))

watch([search, perPage], () => {
  currentPage.value = 1
})

const kembalikanPendaftar = async (id) => {
  const result = await Swal.fire({
    title: 'Kembalikan ke pendaftar?',

    text: 'Data siswa akan dipindahkan kembali',

    icon: 'question',

    showCancelButton: true,

    confirmButtonText: 'Ya',

    cancelButtonText: 'Batal',
  })

  if (!result.isConfirmed) return

  try {
    await axios.post(
      `${API_URL}/admin/data-diri-siswa/kembalikan/${id}`,

      {},

      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    Swal.fire(
      'Berhasil',

      'Data berhasil dikembalikan',

      'success'
    )

    fetchDataSiswa()
  } catch (err) {
    Swal.fire(
      'Gagal',

      err.response?.data?.message || 'Terjadi kesalahan',

      'error'
    )
  }
}

const tahunAjaran = ref([])

const fetchTahunAjaran = async () => {
  const res = await axios.get(
    `${API_URL}/admin/tahun-ajaran/get-all`,

    {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    }
  )

  tahunAjaran.value = res.data.data
}

const cetakDataDiri = async (id, nama) => {
  loadingCetak.value = true

  Swal.fire({
    title: 'Sedang Membuat PDF',
    text: 'Mohon tunggu, data sedang diproses...',
    allowOutsideClick: false,
    allowEscapeKey: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading()
    },
  })

  try {
    const response = await axios.get(`${API_URL}/admin/data-diri-siswa/cetak-pdf/${id}`, {
      responseType: 'blob',
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    const blob = new Blob([response.data], {
      type: 'application/pdf',
    })

    const url = window.URL.createObjectURL(blob)

    const link = document.createElement('a')

    link.href = url
    link.download = `Data_Diri_${nama.replace(/\s+/g, '_')}.pdf`

    document.body.appendChild(link)
    link.click()
    link.remove()

    window.URL.revokeObjectURL(url)

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Data diri berhasil diunduh.',
      timer: 2000,
      showConfirmButton: false,
    })
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: error.message || 'Terjadi kesalahan saat mengunduh data diri.',
    })
  } finally {
    loadingCetak.value = false
  }
}

const cetakBanyak = async () => {
  if (!selectedTahunAjaran.value) {
    Swal.fire({
      icon: 'warning',
      title: 'Pilih Tahun Ajaran',
      text: 'Silakan pilih tahun ajaran terlebih dahulu.',
    })

    return
  }

  loadingCetak.value = true

  Swal.fire({
    title: 'Sedang Membuat File',
    html: `
      <p>Mohon tunggu...</p>
      <small>Sistem sedang membuat PDF dan ZIP.</small>
    `,
    allowOutsideClick: false,
    allowEscapeKey: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading()
    },
  })

  try {
    const response = await axios.post(
      `${API_URL}/admin/data-diri-siswa/cetak-banyak`,
      {
        tahun_ajaran_id: selectedTahunAjaran.value,
      },
      {
        responseType: 'blob',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    const blob = new Blob([response.data], {
      type: 'application/zip',
    })

    const url = window.URL.createObjectURL(blob)

    const link = document.createElement('a')

    link.href = url
    link.download = 'Data-Diri.zip'

    document.body.appendChild(link)
    link.click()
    link.remove()

    window.URL.revokeObjectURL(url)

    showCetakModal.value = false

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'File ZIP berhasil dibuat dan diunduh.',
    })
  } catch (error) {
    console.error(error)

    let message = 'Terjadi kesalahan saat membuat file.'

    if (error.response?.data instanceof Blob) {
      try {
        const text = await error.response.data.text()
        const json = JSON.parse(text)

        message = json.message || message
      } catch {}
    }

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: message,
    })
  } finally {
    loadingCetak.value = false
  }
}

onMounted(() => {
  fetchDataSiswa()
  fetchTahunAjaran()
})
</script>
<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Data Diri Siswa Jari-Jari CCerdas">
      <div class="d-flex align-center mb-4" style="gap: 16px; flex-wrap: wrap">
        <VTextField
          v-model="search"
          placeholder="Cari nama, sekolah, kelas, tahun ajaran..."
          prepend-inner-icon="ri-search-line"
          variant="outlined"
          density="compact"
          clearable
          style="max-width: 300px" />

        <VSpacer />

        <VBtn color="primary" @click="openCetakModal"> Cetak Banyak </VBtn>

        <VSelect
          v-model="selectedTahunAjaran"
          :items="tahunAjaran"
          item-title="tahun"
          item-value="id"
          label="Filter Tahun Ajaran"
          clearable
          variant="outlined"
          density="compact"
          style="max-width: 220px"
          @update:model-value="fetchDataSiswa" />

        <VSelect
          v-model="perPage"
          :items="perPageOptions"
          label="Per Page"
          density="compact"
          variant="outlined"
          hide-details
          style="max-width: 120px" />
      </div>

      <div v-if="loading" class="text-center my-5">Loading...</div>

      <div v-else>
        <VTable>
          <thead>
            <tr>
              <th>Nama</th>

              <th>Gedung</th>

              <th>Sekolah</th>

              <th>Kelas</th>

              <th>Program</th>

              <th>Tahun Ajaran</th>

              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="item in paginatedSiswa" :key="item.id">
              <td>
                {{ item.nama_lengkap }}
              </td>

              <td>
                {{ getGedungLabel(item.nama_unit) }}
              </td>

              <td>
                {{ item.sekolah }}
              </td>

              <td>
                {{ item.kelas }}
              </td>

              <td>
                {{ getJenjangLabel(item.jenjang) }}
              </td>

              <td>
                {{ item.tahun_ajaran?.tahun || '-' }}
              </td>

              <td>
                <div class="d-flex" style="gap: 10px">
                  <VBtn icon size="small" color="info" @click="openViewModal(item)">
                    <VIcon> ri-eye-line </VIcon>
                  </VBtn>

                  <VBtn icon size="small" color="warning" @click="kembalikanPendaftar(item.id)">
                    <VIcon> ri-close-line </VIcon>
                  </VBtn>

                  <VBtn icon size="small" color="primary" @click="openEditModal(item)">
                    <VIcon> ri-edit-box-line </VIcon>
                  </VBtn>

                  <VBtn color="success" size="small" icon @click="cetakDataDiri(item.id, item.nama_lengkap)">
                    <VIcon icon="ri-printer-line" />
                  </VBtn>

                  <VBtn icon size="small" color="error" @click="deleteSiswa(item.id)">
                    <VIcon> ri-delete-bin-line </VIcon>
                  </VBtn>
                </div>
              </td>
            </tr>
          </tbody>
        </VTable>

        <div class="d-flex justify-space-between align-center mt-4">
          <span>
            {{ filteredSiswa.length }}

            data
          </span>

          <div class="d-flex align-center" style="gap: 15px">
            <VBtn size="small" :disabled="currentPage === 1" @click="goToPage(currentPage - 1)"> Prev </VBtn>

            <span>
              {{ currentPage }}

              /

              {{ totalPages }}
            </span>

            <VBtn size="small" :disabled="currentPage === totalPages" @click="goToPage(currentPage + 1)"> Next </VBtn>
          </div>
        </div>
      </div>
    </VCard>

    <VDialog v-model="showViewModal" max-width="950">
      <VCard>
        <VCardText class="pa-6">
          <VCard variant="outlined" class="mb-4">
            <VCardTitle> Data Pribadi </VCardTitle>

            <VCardText>
              <VRow>
                <VCol cols="12" md="6">
                  <strong>Nama Lengkap</strong>

                  <p>
                    {{ detailSiswa.nama_lengkap }}
                  </p>
                </VCol>

                <VCol cols="12" md="6">
                  <strong>Nama Panggilan</strong>

                  <p>
                    {{ detailSiswa.nama_panggilan }}
                  </p>
                </VCol>

                <VCol cols="12" md="6">
                  <strong>Gedung</strong>

                  <p>
                    {{ getGedungLabel(detailSiswa.nama_unit) }}
                  </p>
                </VCol>

                <VCol cols="12" md="6">
                  <strong>Telepon</strong>

                  <p>
                    {{ detailSiswa.telepon }}
                  </p>
                </VCol>

                <VCol cols="12">
                  <strong>Alamat</strong>

                  <p>
                    {{ detailSiswa.alamat }}
                  </p>
                </VCol>
              </VRow>
            </VCardText>
          </VCard>

          <VCard variant="outlined" class="mb-4">
            <VCardTitle> Data Akademik </VCardTitle>

            <VCardText>
              <VRow>
                <VCol cols="12" md="3">
                  <strong>Kelas</strong>

                  <p>
                    {{ detailSiswa.kelas }}
                  </p>
                </VCol>

                <VCol cols="12" md="3">
                  <strong>Program</strong>

                  <p>
                    {{ getJenjangLabel(detailSiswa.jenjang) }}
                  </p>
                </VCol>

                <VCol cols="12" md="3">
                  <strong>Usia</strong>

                  <p>
                    {{ detailSiswa.usia }}

                    Tahun
                  </p>
                </VCol>

                <VCol cols="12" md="3">
                  <strong>Anak Ke</strong>

                  <p>
                    {{ detailSiswa.anak_ke }}
                  </p>
                </VCol>

                <VCol cols="12" md="3">
                  <strong>Tahun Ajaran</strong>

                  <p>
                    {{ detailSiswa.tahun_ajaran?.tahun || '-' }}
                  </p>
                </VCol>

                <VCol cols="12" md="3">
                  <strong>Sekolah</strong>

                  <p>
                    {{ detailSiswa.sekolah }}
                  </p>
                </VCol>
              </VRow>
            </VCardText>
          </VCard>

          <VCard variant="outlined" class="mb-4">
            <VCardTitle> Data Orang Tua </VCardTitle>

            <VCardText>
              <VRow>
                <VCol cols="12" md="6">
                  <strong>Nama Ayah</strong>

                  <p>
                    {{ detailSiswa.nama_ayah }}
                  </p>
                </VCol>

                <VCol cols="12" md="6">
                  <strong>Pekerjaan Ayah</strong>

                  <p>
                    {{ detailSiswa.pekerjaan_ayah }}
                  </p>
                </VCol>

                <VCol cols="12" md="6">
                  <strong>Nama Ibu</strong>

                  <p>
                    {{ detailSiswa.nama_ibu }}
                  </p>
                </VCol>

                <VCol cols="12" md="6">
                  <strong>Pekerjaan Ibu</strong>

                  <p>
                    {{ detailSiswa.pekerjaan_ibu }}
                  </p>
                </VCol>
              </VRow>
            </VCardText>
          </VCard>

          <VCard variant="outlined">
            <VCardTitle> Informasi Tambahan </VCardTitle>

            <VCardText>
              <div class="mb-4">
                <strong> Kursus Yang Pernah Diikuti </strong>

                <p>
                  {{ detailSiswa.kursus_yang_pernah_diikuti || '-' }}
                </p>
              </div>

              <div class="mb-4">
                <strong> Kesulitan Belajar </strong>

                <p>
                  {{ detailSiswa.kesulitan_belajar_anak || '-' }}
                </p>
              </div>

              <div>
                <strong> Gaya Belajar </strong>

                <p>
                  {{ detailSiswa.gaya_belajar_anak || '-' }}
                </p>
              </div>
            </VCardText>
          </VCard>
        </VCardText>

        <VCardActions>
          <VSpacer />

          <VBtn color="primary" variant="flat" @click="closeViewModal"> Tutup </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VDialog v-model="showEditModal" max-width="900">
      <VCard>
        <VCardTitle> Edit Data Siswa </VCardTitle>

        <VCardText>
          <VRow>
            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.nama_lengkap" label="Nama Lengkap" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.nama_panggilan" label="Nama Panggilan" />
            </VCol>

            <VCol cols="12" md="6">
              <VSelect
                v-model="editedUser.nama_unit"
                label="Gedung"
                :items="[
                  {
                    title: 'Gedung 1',

                    value: 'gedung_1',
                  },

                  {
                    title: 'Gedung 2',

                    value: 'gedung_2',
                  },
                ]"
                item-title="title"
                item-value="value" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.telepon" label="Telepon" />
            </VCol>

            <VCol cols="12">
              <VTextarea v-model="editedUser.alamat" label="Alamat" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField v-model="editedUser.kelas" label="Kelas" />
            </VCol>

            <VCol cols="12" md="4">
              <VSelect
                v-model="editedUser.jenjang"
                label="Program"
                :items="jenjangOptions"
                item-title="title"
                item-value="value"
                variant="outlined"
                multiple
                chips
                closable-chips />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField v-model="editedUser.usia" label="Usia" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField v-model="editedUser.anak_ke" label="Anak Ke" />
            </VCol>

            <VCol cols="12" md="4">
              <VSelect
                v-model="editedUser.tahun_ajaran_id"
                label="Tahun Ajaran"
                :items="tahunAjaran"
                item-title="tahun"
                item-value="id"
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VTextField v-model="editedUser.sekolah" label="Sekolah" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.nama_ayah" label="Nama Ayah" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.pekerjaan_ayah" label="Pekerjaan Ayah" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.nama_ibu" label="Nama Ibu" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="editedUser.pekerjaan_ibu" label="Pekerjaan Ibu" />
            </VCol>

            <VCol cols="12">
              <VTextarea v-model="editedUser.kursus_yang_pernah_diikuti" label="Kursus" />
            </VCol>

            <VCol cols="12">
              <VTextarea v-model="editedUser.kesulitan_belajar_anak" label="Kesulitan Belajar" />
            </VCol>

            <VCol cols="12">
              <VTextarea v-model="editedUser.gaya_belajar_anak" label="Gaya Belajar" />
            </VCol>
          </VRow>
        </VCardText>

        <VCardActions>
          <VSpacer />

          <VBtn text @click="closeEditModal"> Batal </VBtn>

          <VBtn color="success" @click="updateSiswa"> Simpan </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VDialog v-model="showCetakModal" max-width="500">
      <VCard>
        <VCardTitle class="d-flex align-center justify-space-between">
          <span>Cetak Data Diri</span>

          <VBtn icon="mdi-close" variant="text" @click="showCetakModal = false" />
        </VCardTitle>

        <VDivider />

        <VCardText class="pt-4">
          <VRow>
            <VCol cols="12">
              <VSelect
                v-model="selectedTahunAjaran"
                :items="tahunAjaran"
                item-title="tahun"
                item-value="id"
                label="Tahun Ajaran"
                variant="outlined"
                density="comfortable" />
            </VCol>
          </VRow>
        </VCardText>

        <VDivider />

        <VCardActions class="justify-end">
          <VBtn color="error" variant="text" @click="showCetakModal = false"> Batal </VBtn>

          <VBtn
            color="success"
            prepend-icon="mdi-printer"
            :loading="loadingCetak"
            :disabled="loadingCetak"
            @click="cetakBanyak">
            {{ loadingCetak ? 'Sedang Membuat...' : 'Cetak' }}
          </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
  </VCol>
</template>

<style scoped>
.text-center {
  text-align: center;
}
</style>

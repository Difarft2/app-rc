<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const loading = ref(false)
const searchQuery = ref('')

const slipGajis = ref([])

const currentPage = ref(1)
const lastPage = ref(1)
const totalData = ref(0)

const dialogTambah = ref(false)
const saving = ref(false)

const dialogDetail = ref(false)
const dialogEdit = ref(false)

const loadingDetail = ref(false)
const savingEdit = ref(false)

const detailData = ref({})

const form = ref({
  bulan: null,

  uang_makan: 0,
  uang_makan_malam: 0,
  uang_transport_tunjangan: 0,

  pembuatan_soal_kelas_6_jumlah: 0,
  pembuatan_soal_kelas_6_nominal: 0,

  pembuatan_soal_kelas_1_5_jumlah: 0,
  pembuatan_soal_kelas_1_5_nominal: 0,

  tambahan_anak_jumlah: 0,
  tambahan_anak_nominal: 0,

  tunjangan_lain: 0,
  honor_rapat: 0,

  gaji_pokok_jumlah: 0,
  gaji_pokok_nominal: 0,
  gaji_pokok_malam: 0,
  gaji_mengaji: 0,

  ganti_guru_jumlah: 0,
  ganti_guru_nominal: 0,

  pendapatan_lain_1_nominal: 0,
  pendapatan_lain_1_keterangan: '',

  pendapatan_lain_2_nominal: 0,
  pendapatan_lain_2_keterangan: '',

  pendapatan_lain_3_nominal: 0,
  pendapatan_lain_3_keterangan: '',

  pendapatan_lain_4_nominal: 0,
  pendapatan_lain_4_keterangan: '',

  izin_jumlah: 0,
  izin_nominal: 0,

  mengaji_umi_jumlah: 0,
  mengaji_umi_nominal: 0,

  taawun_nominal: 0,
  taawun_keterangan: '',

  transport_tunjangan_izin: 0,

  potongan_lain_nominal: 0,
  potongan_lain_keterangan: '',
})

const formEdit = ref({
  id: null,
  bulan: null,

  uang_makan: 0,
  uang_makan_malam: 0,
  uang_transport_tunjangan: 0,

  pembuatan_soal_kelas_6_jumlah: 0,
  pembuatan_soal_kelas_6_nominal: 0,

  pembuatan_soal_kelas_1_5_jumlah: 0,
  pembuatan_soal_kelas_1_5_nominal: 0,

  tambahan_anak_jumlah: 0,
  tambahan_anak_nominal: 0,

  tunjangan_lain: 0,
  honor_rapat: 0,

  gaji_pokok_jumlah: 0,
  gaji_pokok_nominal: 0,
  gaji_pokok_malam: 0,
  gaji_mengaji: 0,

  ganti_guru_jumlah: 0,
  ganti_guru_nominal: 0,

  pendapatan_lain_1_nominal: 0,
  pendapatan_lain_1_keterangan: '',

  pendapatan_lain_2_nominal: 0,
  pendapatan_lain_2_keterangan: '',

  pendapatan_lain_3_nominal: 0,
  pendapatan_lain_3_keterangan: '',

  pendapatan_lain_4_nominal: 0,
  pendapatan_lain_4_keterangan: '',

  izin_jumlah: 0,
  izin_nominal: 0,

  mengaji_umi_jumlah: 0,
  mengaji_umi_nominal: 0,

  taawun_nominal: 0,
  taawun_keterangan: '',

  transport_tunjangan_izin: 0,

  potongan_lain_nominal: 0,
  potongan_lain_keterangan: '',
})

const namaBulan = (bulan) => {
  const bulanList = [
    '',
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
  ]

  return bulanList[bulan] || '-'
}

const bulanItems = [
  { title: 'Januari', value: 1 },
  { title: 'Februari', value: 2 },
  { title: 'Maret', value: 3 },
  { title: 'April', value: 4 },
  { title: 'Mei', value: 5 },
  { title: 'Juni', value: 6 },
  { title: 'Juli', value: 7 },
  { title: 'Agustus', value: 8 },
  { title: 'September', value: 9 },
  { title: 'Oktober', value: 10 },
  { title: 'November', value: 11 },
  { title: 'Desember', value: 12 },
]

const filteredData = computed(() => {
  if (!searchQuery.value) return slipGajis.value

  const keyword = searchQuery.value.toLowerCase()

  return slipGajis.value.filter((item) => {
    return (
      namaBulan(item.bulan).toLowerCase().includes(keyword) ||
      String(item.tahun).includes(keyword) ||
      item.status.toLowerCase().includes(keyword)
    )
  })
})

const fetchSlipGaji = async (page = 1) => {
  loading.value = true

  try {
    const res = await axios.get(`${API_URL}/guru/slip-gaji`, {
      params: {
        page,
        search: searchQuery.value,
      },
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    slipGajis.value = res.data.data
    currentPage.value = res.data.meta.current_page
    lastPage.value = res.data.meta.last_page
    totalData.value = res.data.meta.total
  } finally {
    loading.value = false
  }
}

const formatRupiah = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(value || 0)
}

const resetForm = () => {
  form.value = {
    bulan: null,

    uang_makan: 0,
    uang_makan_malam: 0,
    uang_transport_tunjangan: 0,

    pembuatan_soal_kelas_6_jumlah: 0,
    pembuatan_soal_kelas_6_nominal: 0,

    pembuatan_soal_kelas_1_5_jumlah: 0,
    pembuatan_soal_kelas_1_5_nominal: 0,

    tambahan_anak_jumlah: 0,
    tambahan_anak_nominal: 0,

    tunjangan_lain: 0,
    honor_rapat: 0,

    gaji_pokok_jumlah: 0,
    gaji_pokok_nominal: 0,
    gaji_pokok_malam: 0,
    gaji_mengaji: 0,

    ganti_guru_jumlah: 0,
    ganti_guru_nominal: 0,

    pendapatan_lain_1_nominal: 0,
    pendapatan_lain_1_keterangan: '',

    pendapatan_lain_2_nominal: 0,
    pendapatan_lain_2_keterangan: '',

    izin_jumlah: 0,
    izin_nominal: 0,

    mengaji_umi_jumlah: 0,
    mengaji_umi_nominal: 0,

    taawun_nominal: 0,
    taawun_keterangan: '',

    transport_tunjangan_izin: 0,

    potongan_lain_nominal: 0,
    potongan_lain_keterangan: '',
  }
}

const bukaTambah = () => {
  resetForm()
  dialogTambah.value = true
}

const simpanData = async () => {
  saving.value = true

  try {
    await axios.post(`${API_URL}/guru/slip-gaji/create`, form.value, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Slip gaji berhasil ditambahkan.',
      timer: 1500,
      showConfirmButton: false,
    })

    dialogTambah.value = false

    fetchSlipGaji()
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || 'Terjadi kesalahan.',
    })
  } finally {
    saving.value = false
  }
}

const lihatDetail = async (item) => {
  loadingDetail.value = true

  try {
    const res = await axios.get(`${API_URL}/guru/slip-gaji/${item.id}`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    detailData.value = res.data.data
    dialogDetail.value = true
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || 'Gagal mengambil data.',
    })
  } finally {
    loadingDetail.value = false
  }
}

const editSlip = async (item) => {
  loadingDetail.value = true

  try {
    const res = await axios.get(`${API_URL}/guru/slip-gaji/${item.id}`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    const data = res.data.data

    formEdit.value = {
      id: data.id,
      bulan: data.bulan,

      // Tunjangan
      uang_makan: data.uang_makan ?? 0,
      uang_makan_malam: data.uang_makan_malam ?? 0,
      uang_transport_tunjangan: data.uang_transport_tunjangan ?? 0,

      pembuatan_soal_kelas_6_jumlah: data.pembuatan_soal_kelas_6_jumlah ?? 0,

      pembuatan_soal_kelas_6_nominal: data.pembuatan_soal_kelas_6_nominal ?? 0,

      pembuatan_soal_kelas_1_5_jumlah: data.pembuatan_soal_kelas_1_5_jumlah ?? 0,

      pembuatan_soal_kelas_1_5_nominal: data.pembuatan_soal_kelas_1_5_nominal ?? 0,

      tambahan_anak_jumlah: data.tambahan_anak_jumlah ?? 0,

      tambahan_anak_nominal: data.tambahan_anak_nominal ?? 0,

      tunjangan_lain: data.tunjangan_lain ?? 0,
      honor_rapat: data.honor_rapat ?? 0,

      // Gaji pokok
      gaji_pokok_jumlah: data.gaji_pokok_jumlah ?? 0,

      gaji_pokok_nominal: data.gaji_pokok_nominal ?? 0,

      gaji_pokok_malam: data.gaji_pokok_malam ?? 0,

      gaji_mengaji: data.gaji_mengaji ?? 0,

      ganti_guru_jumlah: data.ganti_guru_jumlah ?? 0,

      ganti_guru_nominal: data.ganti_guru_nominal ?? 0,

      // Pendapatan lain
      pendapatan_lain_1_nominal: data.pendapatan_lain_1_nominal ?? 0,

      pendapatan_lain_1_keterangan: data.pendapatan_lain_1_keterangan ?? '',

      pendapatan_lain_2_nominal: data.pendapatan_lain_2_nominal ?? 0,

      pendapatan_lain_2_keterangan: data.pendapatan_lain_2_keterangan ?? '',

      pendapatan_lain_3_nominal: data.pendapatan_lain_3_nominal ?? 0,

      pendapatan_lain_3_keterangan: data.pendapatan_lain_3_keterangan ?? '',

      pendapatan_lain_4_nominal: data.pendapatan_lain_4_nominal ?? 0,

      pendapatan_lain_4_keterangan: data.pendapatan_lain_4_keterangan ?? '',

      // Potongan
      izin_jumlah: data.izin_jumlah ?? 0,

      izin_nominal: data.izin_nominal ?? 0,

      mengaji_umi_jumlah: data.mengaji_umi_jumlah ?? 0,

      mengaji_umi_nominal: data.mengaji_umi_nominal ?? 0,

      taawun_nominal: data.taawun_nominal ?? 0,

      taawun_keterangan: data.taawun_keterangan ?? '',

      transport_tunjangan_izin: data.transport_tunjangan_izin ?? 0,

      potongan_lain_nominal: data.potongan_lain_nominal ?? 0,

      potongan_lain_keterangan: data.potongan_lain_keterangan ?? '',
    }

    dialogEdit.value = true
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || 'Gagal mengambil data.',
    })
  } finally {
    loadingDetail.value = false
  }
}

const updateSlip = async () => {
  savingEdit.value = true

  try {
    await axios.put(`${API_URL}/guru/slip-gaji/update/${formEdit.value.id}`, formEdit.value, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Slip gaji berhasil diperbarui.',
      timer: 1500,
      showConfirmButton: false,
    })

    dialogEdit.value = false

    fetchSlipGaji(currentPage.value)
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || 'Gagal memperbarui data.',
    })
  } finally {
    savingEdit.value = false
  }
}

const hapusSlip = async (item) => {
  const result = await Swal.fire({
    title: 'Hapus Slip Gaji?',
    text: 'Data yang dihapus tidak dapat dikembalikan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })

  if (!result.isConfirmed) return

  try {
    await axios.delete(`${API_URL}/guru/slip-gaji/delete/${item.id}`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Slip gaji berhasil dihapus.',
      timer: 1500,
      showConfirmButton: false,
    })

    fetchSlipGaji(currentPage.value)
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || 'Gagal menghapus data.',
    })
  }
}

const cetakSlip = async (item) => {
  const result = await Swal.fire({
    title: 'Pilih Ukuran Kertas',
    text: 'Pilih ukuran kertas untuk slip gaji.',
    icon: 'question',

    input: 'select',

    inputOptions: {
      a4: 'A4',
      a5: 'A5',
      b5: 'B5',
    },

    inputPlaceholder: 'Pilih ukuran kertas',

    showCancelButton: true,

    confirmButtonText: 'Cetak',
    cancelButtonText: 'Batal',

    inputValidator: (value) => {
      if (!value) {
        return 'Silakan pilih ukuran kertas.'
      }
    },
  })

  // Kalau user klik Batal
  if (!result.isConfirmed) {
    return
  }

  const paper = result.value

  Swal.fire({
    title: 'Sedang menyiapkan slip gaji...',
    text: `Membuat slip gaji ukuran ${paper.toUpperCase()}.`,
    allowOutsideClick: false,
    allowEscapeKey: false,

    didOpen: () => {
      Swal.showLoading()
    },
  })

  try {
    const response = await axios.get(`${API_URL}/guru/slip-gaji/${item.id}/cetak`, {
      params: {
        paper: paper,
      },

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

    link.download =
      `Slip_Gaji_` +
      `${item.data_diri?.nama_guru ?? 'Guru'}_` +
      `${namaBulan(item.bulan)}_` +
      `${item.tahun}_` +
      `${paper.toUpperCase()}.pdf`

    document.body.appendChild(link)

    link.click()

    link.remove()

    window.URL.revokeObjectURL(url)

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: `Slip gaji ukuran ${paper.toUpperCase()} berhasil diunduh.`,
      timer: 1500,
      showConfirmButton: false,
    })
  } catch (error) {
    console.error(error)

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: error.response?.data?.message || 'Tidak dapat mencetak slip gaji.',
    })
  }
}

onMounted(() => {
  fetchSlipGaji()
})

watch(searchQuery, () => {
  currentPage.value = 1
  fetchSlipGaji(1)
})
</script>

<template>
  <VCol cols="12">
    <VCard title="Slip Gaji" class="pa-4">
      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="searchQuery"
          placeholder="Cari bulan, tahun, status..."
          density="compact"
          variant="outlined"
          clearable
          style="max-width: 300px" />

        <VBtn color="primary" @click="bukaTambah"> Tambah Slip Gaji </VBtn>
      </div>

      <div v-if="loading" class="text-center py-10">Loading...</div>

      <div v-else>
        <VTable>
          <thead>
            <tr>
              <th>Bulan</th>
              <th>Tahun</th>
              <th>Total Tunjangan</th>
              <th>Total Gaji Pokok</th>
              <th>Total Potongan</th>
              <th>Gaji Bersih</th>
              <th>Status</th>
              <th width="170">Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="filteredData.length === 0">
              <td colspan="8" class="text-center">Tidak ada data</td>
            </tr>

            <tr v-for="item in filteredData" :key="item.id">
              <td>
                {{ namaBulan(item.bulan) }}
              </td>

              <td>
                {{ item.tahun }}
              </td>

              <td>
                {{ formatRupiah(item.total_gaji_tunjangan) }}
              </td>

              <td>
                {{ formatRupiah(item.total_gaji_pokok) }}
              </td>

              <td>
                {{ formatRupiah(item.total_potongan) }}
              </td>

              <td>
                <strong>
                  {{ formatRupiah(item.gaji_bersih) }}
                </strong>
              </td>

              <td>
                <VChip :color="item.status === 'disetujui' ? 'success' : 'warning'" size="small">
                  {{ item.status }}
                </VChip>
              </td>

              <td>
                <div class="d-flex" style="gap: 8px">
                  <!-- Detail -->
                  <VBtn icon variant="text" color="info" @click="lihatDetail(item)">
                    <VIcon>ri-eye-line</VIcon>
                  </VBtn>

                  <!-- Edit -->
                  <VBtn v-if="item.status !== 'disetujui'" icon variant="text" color="warning" @click="editSlip(item)">
                    <VIcon>ri-edit-box-line</VIcon>
                  </VBtn>

                  <!-- Hapus -->
                  <VBtn v-if="item.status !== 'disetujui'" icon variant="text" color="error" @click="hapusSlip(item)">
                    <VIcon>ri-delete-bin-line</VIcon>
                  </VBtn>

                  <!-- Cetak -->
                  <VBtn v-if="item.status === 'disetujui'" icon variant="text" color="primary" @click="cetakSlip(item)">
                    <VIcon>ri-printer-line</VIcon>
                  </VBtn>
                </div>
              </td>
            </tr>
          </tbody>
        </VTable>

        <div class="d-flex justify-space-between align-center mt-4">
          <span> Menampilkan {{ filteredData.length }} dari {{ totalData }} data </span>

          <VPagination
            v-if="lastPage > 1"
            v-model="currentPage"
            :length="lastPage"
            @update:model-value="fetchSlipGaji" />
        </div>
      </div>
    </VCard>

    <VDialog v-model="dialogTambah" max-width="1000" persistent>
      <VCard>
        <VCardTitle>Tambah Slip Gaji</VCardTitle>

        <VCardText>
          <VRow>
            <!-- Periode -->
            <VCol cols="12">
              <h4>Periode</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VSelect
                v-model="form.bulan"
                :items="bulanItems"
                item-title="title"
                item-value="value"
                label="Bulan"
                variant="outlined" />
            </VCol>

            <!-- Tunjangan -->
            <VCol cols="12">
              <h4>Tunjangan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.uang_makan" label="Uang Makan" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.uang_makan_malam"
                label="Uang Makan Malam"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.uang_transport_tunjangan"
                label="Uang Transport & Tunjangan"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <h5>Pembuatan Soal Kelas 6</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pembuatan_soal_kelas_6_jumlah"
                label="Jumlah"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pembuatan_soal_kelas_6_nominal"
                label="Nominal"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <h5>Pembuatan Soal Kelas 1-5</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pembuatan_soal_kelas_1_5_jumlah"
                label="Jumlah"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pembuatan_soal_kelas_1_5_nominal"
                label="Nominal"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <h5>Tambahan Anak</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.tambahan_anak_jumlah"
                label="Jumlah Anak"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.tambahan_anak_nominal"
                label="Nominal per Anak"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.tunjangan_lain"
                label="Tunjangan Lain"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.honor_rapat" label="Honor Rapat" type="number" variant="outlined" />
            </VCol>

            <!-- Gaji Pokok -->
            <VCol cols="12">
              <h4>Gaji Pokok</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12">
              <h5>Gaji Pokok</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.gaji_pokok_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.gaji_pokok_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.gaji_pokok_malam"
                label="Gaji Pokok Malam"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.gaji_mengaji" label="Gaji Mengaji" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12">
              <h5>Ganti Guru</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.ganti_guru_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.ganti_guru_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <!-- Pendapatan Lain -->
            <VCol cols="12">
              <h4>Pendapatan Lain</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pendapatan_lain_1_nominal"
                label="Pendapatan Lain 1"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="form.pendapatan_lain_1_keterangan"
                label="Keterangan Pendapatan 1"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pendapatan_lain_2_nominal"
                label="Pendapatan Lain 2"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="form.pendapatan_lain_2_keterangan"
                label="Keterangan Pendapatan 2"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pendapatan_lain_3_nominal"
                label="Pendapatan Lain 3"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="form.pendapatan_lain_3_keterangan"
                label="Keterangan Pendapatan 3"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.pendapatan_lain_4_nominal"
                label="Pendapatan Lain 4"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="form.pendapatan_lain_4_keterangan"
                label="Keterangan Pendapatan 4"
                variant="outlined" />
            </VCol>

            <!-- Potongan -->
            <VCol cols="12">
              <h4>Potongan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12">
              <h5>Izin</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.izin_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.izin_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12">
              <h5>Mengaji Umi</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.mengaji_umi_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.mengaji_umi_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="form.taawun_nominal" label="Taawun" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="form.taawun_keterangan" label="Keterangan Taawun" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.transport_tunjangan_izin"
                label="Transport & Tunjangan (Izin)"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="form.potongan_lain_nominal"
                label="Potongan Lain"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VTextField v-model="form.potongan_lain_keterangan" label="Keterangan Potongan Lain" variant="outlined" />
            </VCol>
          </VRow>
        </VCardText>

        <VCardActions>
          <VSpacer />

          <VBtn color="secondary" variant="outlined" @click="dialogTambah = false"> Batal </VBtn>

          <VBtn color="primary" :loading="saving" @click="simpanData"> Simpan </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VDialog v-model="dialogDetail" max-width="1000">
      <VCard>
        <VCardTitle>Detail Slip Gaji</VCardTitle>

        <VCardText>
          <VRow>
            <!-- Periode -->
            <VCol cols="12">
              <h4>Periode</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField :model-value="namaBulan(detailData.bulan)" label="Bulan" readonly variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField :model-value="detailData.tahun" label="Tahun" readonly variant="outlined" />
            </VCol>

            <!-- Tunjangan -->
            <VCol cols="12">
              <VDivider class="my-2" />
              <h4>Tunjangan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.uang_makan)"
                label="Uang Makan"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.uang_makan_malam)"
                label="Uang Makan Malam"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.uang_transport_tunjangan)"
                label="Uang Transport & Tunjangan"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Pembuatan Soal Kelas 6 -->
            <VCol cols="12">
              <h5>Pembuatan Soal Kelas 6</h5>
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.pembuatan_soal_kelas_6_jumlah"
                label="Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_6_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_6_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Pembuatan Soal Kelas 1-5 -->
            <VCol cols="12">
              <h5>Pembuatan Soal Kelas 1-5</h5>
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.pembuatan_soal_kelas_1_5_jumlah"
                label="Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_1_5_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_1_5_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Tambahan Anak -->
            <VCol cols="12">
              <h5>Tambahan Anak</h5>
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.tambahan_anak_jumlah"
                label="Jumlah Anak"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.tambahan_anak_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.tambahan_anak_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.tunjangan_lain)"
                label="Tunjangan Lain"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.honor_rapat)"
                label="Honor Rapat"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Total Tunjangan -->
            <VCol cols="12">
              <VTextField
                :model-value="formatRupiah(detailData.total_gaji_tunjangan)"
                label="Total Gaji Tunjangan"
                readonly
                variant="outlined"
                class="font-weight-bold" />
            </VCol>

            <!-- Gaji Pokok -->
            <VCol cols="12">
              <VDivider class="my-2" />
              <h4>Gaji Pokok</h4>
              <VDivider class="mb-4" />
            </VCol>

            <!-- Gaji Pokok -->
            <VCol cols="12" md="4">
              <VTextField :model-value="detailData.gaji_pokok_jumlah" label="Jumlah" readonly variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.gaji_pokok_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.gaji_pokok_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.gaji_pokok_malam)"
                label="Gaji Pokok Malam"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.gaji_mengaji)"
                label="Gaji Mengaji"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Ganti Guru -->
            <VCol cols="12">
              <h5>Ganti Guru</h5>
            </VCol>

            <VCol cols="12" md="4">
              <VTextField :model-value="detailData.ganti_guru_jumlah" label="Jumlah" readonly variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.ganti_guru_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.ganti_guru_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Total Gaji Pokok -->
            <VCol cols="12">
              <VTextField
                :model-value="formatRupiah(detailData.total_gaji_pokok)"
                label="Total Gaji Pokok"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Pendapatan Lain -->
            <VCol cols="12">
              <VDivider class="my-2" />
              <h4>Pendapatan Lain</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.pendapatan_lain_1_nominal)"
                label="Pendapatan Lain 1"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="detailData.pendapatan_lain_1_keterangan || '-'"
                label="Keterangan Pendapatan 1"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.pendapatan_lain_2_nominal)"
                label="Pendapatan Lain 2"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="detailData.pendapatan_lain_2_keterangan || '-'"
                label="Keterangan Pendapatan 2"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.pendapatan_lain_3_nominal)"
                label="Pendapatan Lain 3"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="detailData.pendapatan_lain_3_keterangan || '-'"
                label="Keterangan Pendapatan 3"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.pendapatan_lain_4_nominal)"
                label="Pendapatan Lain 4"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="detailData.pendapatan_lain_4_keterangan || '-'"
                label="Keterangan Pendapatan 4"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VTextField
                :model-value="formatRupiah(detailData.total_pendapatan_lain)"
                label="Total Pendapatan Lain"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Potongan -->
            <VCol cols="12">
              <VDivider class="my-2" />
              <h4>Potongan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <!-- Izin -->
            <VCol cols="12">
              <h5>Izin</h5>
            </VCol>

            <VCol cols="12" md="4">
              <VTextField :model-value="detailData.izin_jumlah" label="Jumlah" readonly variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.izin_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.izin_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Mengaji Umi -->
            <VCol cols="12">
              <h5>Mengaji Umi</h5>
            </VCol>

            <VCol cols="12" md="4">
              <VTextField :model-value="detailData.mengaji_umi_jumlah" label="Jumlah" readonly variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.mengaji_umi_nominal)"
                label="Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.mengaji_umi_total)"
                label="Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Potongan lainnya -->
            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.taawun_nominal)"
                label="Taawun"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="detailData.taawun_keterangan || '-'"
                label="Keterangan Taawun"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.transport_tunjangan_izin)"
                label="Transport & Tunjangan (Izin)"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.potongan_lain_nominal)"
                label="Potongan Lain"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VTextField
                :model-value="detailData.potongan_lain_keterangan || '-'"
                label="Keterangan Potongan Lain"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Total Potongan -->
            <VCol cols="12">
              <VTextField
                :model-value="formatRupiah(detailData.total_potongan)"
                label="Total Potongan"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Hasil Akhir -->
            <VCol cols="12">
              <VDivider class="my-2" />
              <h4>Ringkasan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.total_gaji_tunjangan)"
                label="Total Gaji Tunjangan"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.total_gaji_pokok)"
                label="Total Gaji Pokok"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.total_pendapatan_lain)"
                label="Total Pendapatan Lain"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.total_potongan)"
                label="Total Potongan"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VTextField
                :model-value="formatRupiah(detailData.gaji_bersih)"
                label="Gaji Bersih"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VChip :color="detailData.status === 'disetujui' ? 'success' : 'warning'" size="large">
                {{ detailData.status }}
              </VChip>
            </VCol>
          </VRow>
        </VCardText>

        <VCardActions>
          <VSpacer />

          <VBtn color="primary" @click="dialogDetail = false"> Tutup </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VDialog v-model="dialogEdit" max-width="1000" persistent>
      <VCard>
        <VCardTitle>Edit Slip Gaji</VCardTitle>

        <VCardText>
          <VRow>
            <!-- PERIODE -->
            <VCol cols="12">
              <h4 class="text-h6 mb-2">Periode</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VSelect
                v-model="formEdit.bulan"
                :items="bulanItems"
                item-title="title"
                item-value="value"
                label="Bulan"
                variant="outlined" />
            </VCol>

            <!-- TUNJANGAN -->
            <VCol cols="12">
              <h4 class="text-h6 mb-2">Tunjangan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.uang_makan" label="Uang Makan" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.uang_makan_malam"
                label="Uang Makan Malam"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.uang_transport_tunjangan"
                label="Uang Transport & Tunjangan"
                type="number"
                variant="outlined" />
            </VCol>

            <!-- PEMBUATAN SOAL KELAS 6 -->
            <VCol cols="12">
              <h5 class="text-subtitle-1 mb-2">Pembuatan Soal Kelas 6</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pembuatan_soal_kelas_6_jumlah"
                label="Jumlah"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pembuatan_soal_kelas_6_nominal"
                label="Nominal"
                type="number"
                variant="outlined" />
            </VCol>

            <!-- PEMBUATAN SOAL KELAS 1-5 -->
            <VCol cols="12">
              <h5 class="text-subtitle-1 mb-2">Pembuatan Soal Kelas 1-5</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pembuatan_soal_kelas_1_5_jumlah"
                label="Jumlah"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pembuatan_soal_kelas_1_5_nominal"
                label="Nominal"
                type="number"
                variant="outlined" />
            </VCol>

            <!-- TAMBAHAN ANAK -->
            <VCol cols="12">
              <h5 class="text-subtitle-1 mb-2">Tambahan Anak</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.tambahan_anak_jumlah"
                label="Jumlah Anak"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.tambahan_anak_nominal"
                label="Nominal per Anak"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.tunjangan_lain" label="Tunjangan Lain" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.honor_rapat" label="Honor Rapat" type="number" variant="outlined" />
            </VCol>

            <!-- GAJI POKOK -->
            <VCol cols="12">
              <h4 class="text-h6 mb-2">Gaji Pokok</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.gaji_pokok_jumlah"
                label="Jumlah Gaji Pokok"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.gaji_pokok_nominal"
                label="Nominal Gaji Pokok"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.gaji_pokok_malam"
                label="Gaji Pokok Malam"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.gaji_mengaji" label="Gaji Mengaji" type="number" variant="outlined" />
            </VCol>

            <!-- GANTI GURU -->
            <VCol cols="12">
              <h5 class="text-subtitle-1 mb-2">Ganti Guru</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.ganti_guru_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.ganti_guru_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <!-- PENDAPATAN LAIN -->
            <VCol cols="12">
              <h4 class="text-h6 mb-2">Pendapatan Lain</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_1_nominal"
                label="Pendapatan Lain 1"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_1_keterangan"
                label="Keterangan Pendapatan 1"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_2_nominal"
                label="Pendapatan Lain 2"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_2_keterangan"
                label="Keterangan Pendapatan 2"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_3_nominal"
                label="Pendapatan Lain 3"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_3_keterangan"
                label="Keterangan Pendapatan 3"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_4_nominal"
                label="Pendapatan Lain 4"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_4_keterangan"
                label="Keterangan Pendapatan 4"
                variant="outlined" />
            </VCol>

            <!-- POTONGAN -->
            <VCol cols="12">
              <h4 class="text-h6 mb-2">Potongan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <!-- IZIN -->
            <VCol cols="12">
              <h5 class="text-subtitle-1 mb-2">Izin</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.izin_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.izin_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <!-- MENGAJI UMI -->
            <VCol cols="12">
              <h5 class="text-subtitle-1 mb-2">Mengaji Umi</h5>
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.mengaji_umi_jumlah" label="Jumlah" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.mengaji_umi_nominal" label="Nominal" type="number" variant="outlined" />
            </VCol>

            <!-- TAAWUN -->
            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.taawun_nominal" label="Taawun" type="number" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.taawun_keterangan" label="Keterangan Taawun" variant="outlined" />
            </VCol>

            <!-- TRANSPORT IZIN -->
            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.transport_tunjangan_izin"
                label="Transport & Tunjangan (Izin)"
                type="number"
                variant="outlined" />
            </VCol>

            <!-- POTONGAN LAIN -->
            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.potongan_lain_nominal"
                label="Potongan Lain"
                type="number"
                variant="outlined" />
            </VCol>

            <VCol cols="12">
              <VTextField
                v-model="formEdit.potongan_lain_keterangan"
                label="Keterangan Potongan Lain"
                variant="outlined" />
            </VCol>
          </VRow>
        </VCardText>

        <VCardActions>
          <VSpacer />

          <VBtn variant="outlined" @click="dialogEdit = false"> Batal </VBtn>

          <VBtn color="primary" :loading="savingEdit" @click="updateSlip"> Simpan Perubahan </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
  </VCol>
</template>

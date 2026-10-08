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

const dialogDetail = ref(false)
const dialogEdit = ref(false)

const loadingDetail = ref(false)
const savingEdit = ref(false)

const detailData = ref({})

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

const filteredData = computed(() => slipGajis.value)

const fetchSlipGaji = async (page = 1) => {
  loading.value = true

  try {
    const res = await axios.get(`${API_URL}/admin/slip-gaji`, {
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
  } catch (err) {
    console.error(err)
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

const editSlip = async (item) => {
  loadingDetail.value = true

  try {
    const res = await axios.get(`${API_URL}/admin/slip-gaji/${item.id}`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    const data = res.data.data ?? res.data

    formEdit.value = {
      id: data.id,
      bulan: data.bulan,

      uang_makan: Number(data.uang_makan ?? 0),
      uang_makan_malam: Number(data.uang_makan_malam ?? 0),
      uang_transport_tunjangan: Number(data.uang_transport_tunjangan ?? 0),

      pembuatan_soal_kelas_6_jumlah: Number(data.pembuatan_soal_kelas_6_jumlah ?? 0),
      pembuatan_soal_kelas_6_nominal: Number(data.pembuatan_soal_kelas_6_nominal ?? 0),

      pembuatan_soal_kelas_1_5_jumlah: Number(data.pembuatan_soal_kelas_1_5_jumlah ?? 0),
      pembuatan_soal_kelas_1_5_nominal: Number(data.pembuatan_soal_kelas_1_5_nominal ?? 0),

      tambahan_anak_jumlah: Number(data.tambahan_anak_jumlah ?? 0),
      tambahan_anak_nominal: Number(data.tambahan_anak_nominal ?? 0),

      tunjangan_lain: Number(data.tunjangan_lain ?? 0),
      honor_rapat: Number(data.honor_rapat ?? 0),

      gaji_pokok_jumlah: Number(data.gaji_pokok_jumlah ?? 0),
      gaji_pokok_nominal: Number(data.gaji_pokok_nominal ?? 0),
      gaji_pokok_malam: Number(data.gaji_pokok_malam ?? 0),
      gaji_mengaji: Number(data.gaji_mengaji ?? 0),

      ganti_guru_jumlah: Number(data.ganti_guru_jumlah ?? 0),
      ganti_guru_nominal: Number(data.ganti_guru_nominal ?? 0),

      pendapatan_lain_1_nominal: Number(data.pendapatan_lain_1_nominal ?? 0),
      pendapatan_lain_1_keterangan: data.pendapatan_lain_1_keterangan ?? '',

      pendapatan_lain_2_nominal: Number(data.pendapatan_lain_2_nominal ?? 0),
      pendapatan_lain_2_keterangan: data.pendapatan_lain_2_keterangan ?? '',

      pendapatan_lain_3_nominal: Number(data.pendapatan_lain_3_nominal ?? 0),
      pendapatan_lain_3_keterangan: data.pendapatan_lain_3_keterangan ?? '',

      pendapatan_lain_4_nominal: Number(data.pendapatan_lain_4_nominal ?? 0),
      pendapatan_lain_4_keterangan: data.pendapatan_lain_4_keterangan ?? '',

      izin_jumlah: Number(data.izin_jumlah ?? 0),
      izin_nominal: Number(data.izin_nominal ?? 0),

      mengaji_umi_jumlah: Number(data.mengaji_umi_jumlah ?? 0),
      mengaji_umi_nominal: Number(data.mengaji_umi_nominal ?? 0),

      taawun_nominal: Number(data.taawun_nominal ?? 0),
      taawun_keterangan: data.taawun_keterangan ?? '',

      transport_tunjangan_izin: Number(data.transport_tunjangan_izin ?? 0),

      potongan_lain_nominal: Number(data.potongan_lain_nominal ?? 0),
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

const lihatDetail = async (item) => {
  loadingDetail.value = true

  try {
    const res = await axios.get(`${API_URL}/admin/slip-gaji/${item.id}`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    detailData.value = res.data.data ?? res.data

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

const updateSlip = async () => {
  savingEdit.value = true

  try {
    const res = await axios.put(`${API_URL}/admin/slip-gaji/update/${formEdit.value.id}`, formEdit.value, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: res.data.message || 'Slip gaji berhasil diperbarui.',
      timer: 1500,
      showConfirmButton: false,
    })

    dialogEdit.value = false

    await fetchSlipGaji(currentPage.value)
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

const updateStatus = async (item) => {
  const statusBaru = item.status === 'disetujui' ? 'dilaporkan' : 'disetujui'

  const result = await Swal.fire({
    title: statusBaru === 'disetujui' ? 'Setujui Slip Gaji?' : 'Kembalikan Slip Gaji?',
    text:
      statusBaru === 'disetujui' ? 'Slip gaji akan disetujui.' : 'Status slip akan dikembalikan menjadi dilaporkan.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya',
    cancelButtonText: 'Batal',
  })

  if (!result.isConfirmed) return

  try {
    await axios.patch(
      `${API_URL}/admin/slip-gaji/status/${item.id}`,
      {
        status: statusBaru,
      },
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Status berhasil diperbarui.',
      timer: 1500,
      showConfirmButton: false,
    })

    fetchSlipGaji(currentPage.value)
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || 'Terjadi kesalahan.',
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

  // Kalau batal
  if (!result.isConfirmed) return

  const paper = result.value

  Swal.fire({
    title: 'Sedang menyiapkan slip gaji...',
    text: `Menyiapkan slip gaji dalam ukuran ${paper.toUpperCase()}.`,
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => {
      Swal.showLoading()
    },
  })

  try {
    const response = await axios.get(
      `${API_URL}/admin/slip-gaji/${item.id}/cetak`,
      {
        params: {
          paper: paper,
        },
        responseType: 'blob',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      },
    )

    const blob = new Blob([response.data], {
      type: 'application/pdf',
    })

    const url = window.URL.createObjectURL(blob)

    const link = document.createElement('a')

    link.href = url

    link.download =
      `Slip_Gaji_` +
      `${item.data_diri?.nama_guru || 'Guru'}_` +
      `${namaBulan(item.bulan)}_` +
      `${item.tahun}_` +
      `${paper.toUpperCase()}.pdf`

    document.body.appendChild(link)

    link.click()

    link.remove()

    window.URL.revokeObjectURL(url)

    Swal.close()
  }
  catch (error) {
    console.error(error)

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text:
        error.response?.data?.message ||
        'Tidak dapat mencetak slip gaji.',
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
          placeholder="Cari Guru, bulan, tahun, status..."
          density="compact"
          variant="outlined"
          clearable
          style="max-width: 300px" />
      </div>

      <div v-if="loading" class="text-center py-10">Loading...</div>

      <div v-else>
        <VTable>
          <thead>
            <tr>
              <th>Guru</th>
              <th>Bulan</th>
              <th>Tahun</th>
              <th>Total Gaji Pokok</th>
              <th>Total Tunjangan</th>
              <th>Total Pendapatan Lain</th>
              <th>Total Potongan</th>
              <th>Gaji Bersih</th>
              <th>Status</th>
              <th width="190">Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="filteredData.length === 0">
              <td colspan="10" class="text-center">Tidak ada data</td>
            </tr>

            <tr v-for="item in filteredData" :key="item.id">
              <!-- Guru -->
              <td>
                {{ item.data_diri?.nama_guru || '-' }}
              </td>

              <!-- Periode -->
              <td>
                {{ namaBulan(item.bulan) }}
              </td>

              <td>
                {{ item.tahun }}
              </td>

              <!-- Total Gaji Pokok -->
              <td>
                {{ formatRupiah(item.total_gaji_pokok) }}
              </td>

              <!-- Total Tunjangan -->
              <td>
                {{ formatRupiah(item.total_gaji_tunjangan) }}
              </td>

              <!-- Total Pendapatan Lain -->
              <td>
                {{ formatRupiah(item.total_pendapatan_lain) }}
              </td>

              <!-- Total Potongan -->
              <td>
                {{ formatRupiah(item.total_potongan) }}
              </td>

              <!-- Gaji Bersih -->
              <td>
                <strong>
                  {{ formatRupiah(item.gaji_bersih) }}
                </strong>
              </td>

              <!-- Status -->
              <td>
                <VChip :color="item.status === 'disetujui' ? 'success' : 'warning'" size="small">
                  {{ item.status }}
                </VChip>
              </td>

              <!-- Aksi -->
              <td>
                <div class="d-flex" style="gap: 8px">
                  <!-- Detail -->
                  <VBtn icon variant="text" color="info" @click="lihatDetail(item)">
                    <VIcon>ri-eye-line</VIcon>
                  </VBtn>

                  <!-- Edit -->
                  <VBtn icon variant="text" color="warning" @click="editSlip(item)">
                    <VIcon>ri-edit-box-line</VIcon>
                  </VBtn>

                  <!-- Approve / Kembalikan -->
                  <VBtn
                    icon
                    variant="text"
                    :color="item.status === 'disetujui' ? 'warning' : 'success'"
                    @click="updateStatus(item)">
                    <VIcon>
                      {{ item.status === 'disetujui' ? 'ri-arrow-go-back-line' : 'ri-check-line' }}
                    </VIcon>
                  </VBtn>

                  <!-- Cetak -->
                  <VBtn v-if="item.status === 'disetujui'" icon variant="text" color="primary" @click="cetakSlip(item)">
                    <VIcon>ri-printer-line</VIcon>
                  </VBtn>

                  <!-- Hapus -->
                  <VBtn icon variant="text" color="error" @click="hapusSlip(item)">
                    <VIcon>ri-delete-bin-line</VIcon>
                  </VBtn>
                </div>
              </td>
            </tr>
          </tbody>
        </VTable>

        <!-- Pagination -->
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

    <VDialog v-model="dialogDetail" max-width="1000">
      <VCard>
        <VCardTitle class="text-h5"> Detail Slip Gaji </VCardTitle>

        <VCardText>
          <VRow>
            <!-- ========================= -->
            <!-- INFORMASI SLIP -->
            <!-- ========================= -->

            <VCol cols="12">
              <h4 class="text-h6">Informasi Slip</h4>
              <VDivider class="mt-2" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                :model-value="detailData.data_diri?.nama_guru || '-'"
                label="Guru"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="3">
              <VTextField :model-value="namaBulan(detailData.bulan)" label="Bulan" readonly variant="outlined" />
            </VCol>

            <VCol cols="12" md="3">
              <VTextField :model-value="detailData.tahun || '-'" label="Tahun" readonly variant="outlined" />
            </VCol>

            <!-- ========================= -->
            <!-- GAJI POKOK -->
            <!-- ========================= -->

            <VCol cols="12" class="mt-2">
              <h4 class="text-h6">Gaji Pokok</h4>
              <VDivider class="mt-2" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField :model-value="detailData.gaji_pokok_jumlah ?? 0" label="Jumlah" readonly variant="outlined" />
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
                label="Total Gaji Pokok"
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

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.ganti_guru_jumlah ?? 0"
                label="Ganti Guru - Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.ganti_guru_nominal)"
                label="Ganti Guru - Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.ganti_guru_total)"
                label="Ganti Guru - Total"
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

            <!-- ========================= -->
            <!-- TUNJANGAN -->
            <!-- ========================= -->

            <VCol cols="12" class="mt-2">
              <h4 class="text-h6">Tunjangan</h4>
              <VDivider class="mt-2" />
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
                label="Uang Transport + Tunjangan Guru"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Pembuatan Soal Kelas 6 -->

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.pembuatan_soal_kelas_6_jumlah ?? 0"
                label="Soal Kelas 6 - Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_6_nominal)"
                label="Soal Kelas 6 - Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_6_total)"
                label="Soal Kelas 6 - Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Pembuatan Soal Kelas 1-5 -->

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.pembuatan_soal_kelas_1_5_jumlah ?? 0"
                label="Soal Kelas 1-5 - Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_1_5_nominal)"
                label="Soal Kelas 1-5 - Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.pembuatan_soal_kelas_1_5_total)"
                label="Soal Kelas 1-5 - Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Tambahan Anak -->

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.tambahan_anak_jumlah ?? 0"
                label="Tambahan Anak - Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.tambahan_anak_nominal)"
                label="Tambahan Anak - Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.tambahan_anak_total)"
                label="Tambahan Anak - Total"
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

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.total_gaji_tunjangan)"
                label="Total Tunjangan"
                readonly
                variant="outlined" />
            </VCol>

            <!-- ========================= -->
            <!-- PENDAPATAN LAIN -->
            <!-- ========================= -->

            <VCol cols="12" class="mt-2">
              <h4 class="text-h6">Pendapatan Lain</h4>
              <VDivider class="mt-2" />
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
                :model-value="formatRupiah(detailData.pendapatan_lain_1_nominal)"
                label="Nominal Pendapatan 1"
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
                :model-value="formatRupiah(detailData.pendapatan_lain_2_nominal)"
                label="Nominal Pendapatan 2"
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
                :model-value="formatRupiah(detailData.pendapatan_lain_3_nominal)"
                label="Nominal Pendapatan 3"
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

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.pendapatan_lain_4_nominal)"
                label="Nominal Pendapatan 4"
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

            <!-- ========================= -->
            <!-- POTONGAN -->
            <!-- ========================= -->

            <VCol cols="12" class="mt-2">
              <h4 class="text-h6">Potongan</h4>
              <VDivider class="mt-2" />
            </VCol>

            <!-- Izin -->

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.izin_jumlah ?? 0"
                label="Izin - Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.izin_nominal)"
                label="Izin - Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.izin_total)"
                label="Izin - Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Mengaji Umi -->

            <VCol cols="12" md="4">
              <VTextField
                :model-value="detailData.mengaji_umi_jumlah ?? 0"
                label="Mengaji Umi - Jumlah"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.mengaji_umi_nominal)"
                label="Mengaji Umi - Nominal"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="4">
              <VTextField
                :model-value="formatRupiah(detailData.mengaji_umi_total)"
                label="Mengaji Umi - Total"
                readonly
                variant="outlined" />
            </VCol>

            <!-- Taawun -->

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
                label="Transport Tunjangan Izin"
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

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.total_potongan)"
                label="Total Potongan"
                readonly
                variant="outlined" />
            </VCol>

            <!-- ========================= -->
            <!-- RINGKASAN -->
            <!-- ========================= -->

            <VCol cols="12" class="mt-2">
              <h4 class="text-h6">Ringkasan</h4>
              <VDivider class="mt-2" />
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
                :model-value="formatRupiah(detailData.total_gaji_tunjangan)"
                label="Total Tunjangan"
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

            <VCol cols="12" md="6">
              <VTextField
                :model-value="formatRupiah(detailData.gaji_bersih)"
                label="Gaji Bersih"
                readonly
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField :model-value="detailData.status || '-'" label="Status" readonly variant="outlined" />
            </VCol>
          </VRow>
        </VCardText>

        <VCardActions>
          <VSpacer />

          <VBtn color="primary" @click="dialogDetail = false"> Tutup </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VDialog v-model="dialogEdit" max-width="900" persistent>
      <VCard>
        <VCardTitle> Edit Slip Gaji </VCardTitle>

        <VCardText>
          <VRow>
            <!-- ===================== -->
            <!-- Periode -->
            <!-- ===================== -->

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

            <!-- ===================== -->
            <!-- Tunjangan -->
            <!-- ===================== -->

            <VCol cols="12">
              <h4 class="text-h6 mb-2">Tunjangan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="formEdit.uang_makan" type="number" label="Uang Makan" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.uang_makan_malam"
                type="number"
                label="Uang Makan Malam"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.uang_transport_tunjangan"
                type="number"
                label="Uang Transport + Tunjangan"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.tunjangan_lain"
                type="number"
                label="Tunjangan Lain"
                variant="outlined" />
            </VCol>

            <!-- Pembuatan Soal Kelas 6 -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.pembuatan_soal_kelas_6_jumlah"
                type="number"
                label="Pembuatan Soal Kelas 6 - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.pembuatan_soal_kelas_6_nominal"
                type="number"
                label="Pembuatan Soal Kelas 6 - Nominal"
                variant="outlined" />
            </VCol>

            <!-- Pembuatan Soal Kelas 1-5 -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.pembuatan_soal_kelas_1_5_jumlah"
                type="number"
                label="Pembuatan Soal Kelas 1-5 - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.pembuatan_soal_kelas_1_5_nominal"
                type="number"
                label="Pembuatan Soal Kelas 1-5 - Nominal"
                variant="outlined" />
            </VCol>

            <!-- Tambahan Anak -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.tambahan_anak_jumlah"
                type="number"
                label="Tambahan Anak - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.tambahan_anak_nominal"
                type="number"
                label="Tambahan Anak - Nominal"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model.number="formEdit.honor_rapat" type="number" label="Honor Rapat" variant="outlined" />
            </VCol>

            <!-- ===================== -->
            <!-- Gaji Pokok -->
            <!-- ===================== -->

            <VCol cols="12">
              <h4 class="text-h6 mb-2">Gaji Pokok</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.gaji_pokok_jumlah"
                type="number"
                label="Gaji Pokok - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.gaji_pokok_nominal"
                type="number"
                label="Gaji Pokok - Nominal"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.gaji_pokok_malam"
                type="number"
                label="Gaji Pokok Malam"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.gaji_mengaji"
                type="number"
                label="Gaji Mengaji"
                variant="outlined" />
            </VCol>

            <!-- Ganti Guru -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.ganti_guru_jumlah"
                type="number"
                label="Ganti Guru - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.ganti_guru_nominal"
                type="number"
                label="Ganti Guru - Nominal"
                variant="outlined" />
            </VCol>

            <!-- ===================== -->
            <!-- Pendapatan Lain -->
            <!-- ===================== -->

            <VCol cols="12">
              <h4 class="text-h6 mb-2">Pendapatan Lain</h4>
              <VDivider class="mb-4" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_1_keterangan"
                label="Keterangan Pendapatan 1"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.pendapatan_lain_1_nominal"
                type="number"
                label="Nominal Pendapatan 1"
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
                v-model.number="formEdit.pendapatan_lain_2_nominal"
                type="number"
                label="Nominal Pendapatan 2"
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
                v-model.number="formEdit.pendapatan_lain_3_nominal"
                type="number"
                label="Nominal Pendapatan 3"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model="formEdit.pendapatan_lain_4_keterangan"
                label="Keterangan Pendapatan 4"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.pendapatan_lain_4_nominal"
                type="number"
                label="Nominal Pendapatan 4"
                variant="outlined" />
            </VCol>

            <!-- ===================== -->
            <!-- Potongan -->
            <!-- ===================== -->

            <VCol cols="12">
              <h4 class="text-h6 mb-2">Potongan</h4>
              <VDivider class="mb-4" />
            </VCol>

            <!-- Izin -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.izin_jumlah"
                type="number"
                label="Izin - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.izin_nominal"
                type="number"
                label="Izin - Nominal"
                variant="outlined" />
            </VCol>

            <!-- Mengaji Umi -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.mengaji_umi_jumlah"
                type="number"
                label="Mengaji Umi - Jumlah"
                variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.mengaji_umi_nominal"
                type="number"
                label="Mengaji Umi - Nominal"
                variant="outlined" />
            </VCol>

            <!-- Taawun -->

            <VCol cols="12" md="6">
              <VTextField v-model.number="formEdit.taawun_nominal" type="number" label="Taawun" variant="outlined" />
            </VCol>

            <VCol cols="12" md="6">
              <VTextField v-model="formEdit.taawun_keterangan" label="Keterangan Taawun" variant="outlined" />
            </VCol>

            <!-- Transport Tunjangan Izin -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.transport_tunjangan_izin"
                type="number"
                label="Transport Tunjangan Izin"
                variant="outlined" />
            </VCol>

            <!-- Potongan Lain -->

            <VCol cols="12" md="6">
              <VTextField
                v-model.number="formEdit.potongan_lain_nominal"
                type="number"
                label="Potongan Lain"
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

          <VBtn variant="outlined" :disabled="savingEdit" @click="dialogEdit = false"> Batal </VBtn>

          <VBtn color="primary" :loading="savingEdit" @click="updateSlip"> Simpan Perubahan </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
  </VCol>
</template>

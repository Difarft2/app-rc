```vue
<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const loading = ref(false)
const searchQuery = ref('')
const absensis = ref([])

const currentPage = ref(1)
const lastPage = ref(1)
const totalData = ref(0)
const perPage = ref(20)

const filteredAbsensi = computed(() => {
  const data = absensis.value || []

  if (!searchQuery.value) return data

  const keyword = searchQuery.value.toLowerCase()

  return data.filter((item) => {
    const namaGuru = item.data_diri?.nama_guru?.toLowerCase() || ''
    const periode = item.periode?.nama_periode?.toLowerCase() || ''
    const hari = item.sesi_pulang?.hari?.toLowerCase() || ''
    const jam = item.sesi_pulang?.jam_mulai?.toLowerCase() || ''
    const status = item.status_absen?.toLowerCase() || ''
    const tokenJadwal = item.jadwal_pulang?.token?.toLowerCase() || ''

    return (
      namaGuru.includes(keyword) ||
      periode.includes(keyword) ||
      hari.includes(keyword) ||
      jam.includes(keyword) ||
      status.includes(keyword) ||
      tokenJadwal.includes(keyword)
    )
  })
})

const fetchAbsensi = async (page = 1) => {
  loading.value = true

  try {
    const res = await axios.get(
      `${API_URL}/admin/absensi-pulang/get-all?page=${page}`,
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      },
    )

    absensis.value = res.data.data.data
    currentPage.value = res.data.data.current_page
    lastPage.value = res.data.data.last_page
    totalData.value = res.data.data.total
    perPage.value = res.data.data.per_page
  } catch (err) {
    console.error(err)
  } finally {
    loading.value = false
  }
}

const formatDateTime = (value) => {
  if (!value) return '-'

  return new Date(value).toLocaleString('id-ID')
}

const formatJam = (value) => {
  if (!value) return '-'

  return value.substring(0, 5)
}

const cetakRekapAbsensi = async () => {
  const { value: tanggal } = await Swal.fire({
    title: 'Cetak Rekap Absensi Pulang',
    html: `
      <div style="text-align:left;margin-top:10px;">
        <label
          for="tanggal"
          style="display:block;margin-bottom:8px;font-weight:600;"
        >
          Pilih tanggal absensi pulang
        </label>

        <input
          type="date"
          id="tanggal"
          class="swal2-input"
          style="width:100%;margin:0;"
        >

        <div style="
          margin-top:15px;
          padding:12px;
          border-radius:8px;
          background:#f8f9fa;
          border-left:4px solid #3085d6;
          font-size:14px;
          line-height:1.6;
        ">
          <b>Informasi:</b><br>
          • Pilih tanggal untuk mencetak rekap pada tanggal tertentu.<br>
          • Biarkan tanggal kosong untuk mencetak rekap hari ini.
        </div>
      </div>
    `,
    confirmButtonText: 'Cetak PDF',
    cancelButtonText: 'Batal',
    showCancelButton: true,
    focusConfirm: false,
    preConfirm: () => {
      return document.getElementById('tanggal').value
    },
  })

  if (tanggal === undefined) return

  try {
    Swal.fire({
      title: 'Sedang Membuat PDF',
      text: 'Mohon tunggu...',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    })

    const response = await axios.get(
      `${API_URL}/admin/absensi-pulang/cetak`,
      {
        params: {
          tanggal: tanggal || null,
        },
        responseType: 'blob',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      },
    )

    const fileName = `rekap-absensi-pulang-${tanggal || new Date().toISOString().split('T')[0]}.pdf`

    const blob = new Blob([response.data], {
      type: 'application/pdf',
    })

    const url = window.URL.createObjectURL(blob)

    const link = document.createElement('a')
    link.href = url
    link.download = fileName
    document.body.appendChild(link)
    link.click()
    link.remove()

    window.URL.revokeObjectURL(url)

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'PDF berhasil dibuat.',
      timer: 1500,
      showConfirmButton: false,
    })
  } catch (err) {
    console.error(err)

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: 'Terjadi kesalahan saat membuat PDF.',
    })
  }
}

const lihatLokasi = (item) => {
  const latitude = item.posisi_gl
  const longitude = item.posisi_gb

  const googleMapsUrl = `https://www.google.com/maps?q=${latitude},${longitude}`

  Swal.fire({
    title: 'Lokasi Absensi Pulang',
    html: `
      <div style="text-align:left;">
        <div style="
          padding:12px;
          border-radius:8px;
          background:#f8f9fa;
          margin-bottom:15px;
        ">
          <div style="font-weight:600;margin-bottom:5px;">
            Alamat
          </div>

          <div style="font-size:14px;line-height:1.6;">
            ${item.lokasi_absen || '-'}
          </div>
        </div>

        <div style="
          padding:12px;
          border-radius:8px;
          background:#f8f9fa;
          margin-bottom:15px;
        ">
          <div style="font-weight:600;margin-bottom:5px;">
            Koordinat
          </div>

          <div style="font-size:14px;">
            Latitude: ${latitude || '-'}<br>
            Longitude: ${longitude || '-'}
          </div>
        </div>

        ${
          latitude && longitude
            ? `
              <a
                href="${googleMapsUrl}"
                target="_blank"
                rel="noopener noreferrer"
                style="
                  display:inline-block;
                  padding:10px 16px;
                  background:#7367f0;
                  color:white;
                  border-radius:6px;
                  text-decoration:none;
                  font-weight:500;
                "
              >
                Buka Google Maps
              </a>
            `
            : ''
        }
      </div>
    `,
    showConfirmButton: true,
    confirmButtonText: 'Tutup',
    width: '500px',
  })
}

onMounted(() => {
  fetchAbsensi()
})
</script>

<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Log Absensi Pulang Guru">
      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="searchQuery"
          placeholder="Cari guru, periode, hari..."
          density="compact"
          variant="outlined"
          clearable
          style="max-width: 300px"
        />

        <VBtn color="success" @click="cetakRekapAbsensi">
          Rekap Absensi Pulang
        </VBtn>
      </div>

      <div v-if="loading" class="text-center my-6">
        Loading...
      </div>

      <div v-else>
        <VTable>
          <thead>
            <tr>
              <th>Guru</th>
              <th>Periode</th>
              <th>Hari</th>
              <th>Jam Mulai</th>
              <th>Waktu Absen Pulang</th>
              <th>Status</th>
              <th>Lokasi Absen</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="!filteredAbsensi || filteredAbsensi.length === 0">
              <td colspan="7" class="text-center">
                Tidak ada data
              </td>
            </tr>

            <tr v-for="item in filteredAbsensi" :key="item.id">
              <td>
                {{ item.data_diri?.nama_guru || '-' }}
              </td>

              <td>
                {{ item.periode?.nama_periode || '-' }}
              </td>

              <td>
                {{ item.sesi_pulang?.hari || '-' }}
              </td>

              <td>
                {{ formatJam(item.sesi_pulang?.jam_mulai) }}
              </td>

              <td>
                {{ formatDateTime(item.waktu_absen) }}
              </td>

              <td>
                <VChip
                  :color="item.status_absen === 'absen' ? 'success' : 'error'"
                  size="small"
                >
                  {{ item.status_absen === 'absen' ? 'Absen' : 'Tidak Absen' }}
                </VChip>
              </td>

              <td>
                <VBtn
                  v-if="item.lokasi_absen"
                  size="small"
                  variant="tonal"
                  prepend-icon="ri-map-pin-line"
                  @click="lihatLokasi(item)"
                >
                  Lihat Lokasi
                </VBtn>
                <span v-else>-</span>
              </td>
            </tr>
          </tbody>
        </VTable>

        <div class="d-flex justify-space-between align-center mt-4">
          <div>
            Menampilkan {{ absensis.length }} dari {{ totalData }} data
          </div>

          <VPagination
            v-if="lastPage > 1"
            v-model="currentPage"
            :length="lastPage"
            rounded="circle"
            @update:model-value="fetchAbsensi"
          />
        </div>
      </div>
    </VCard>
  </VCol>
</template>
```

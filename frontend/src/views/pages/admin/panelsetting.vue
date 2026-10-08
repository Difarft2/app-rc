<template>
  <VCard title="Pengaturan Global Absen">
    <VDivider />

    <VCardText>
      <VForm class="mt-6">
        <VRow>
          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.jam_masuk"
              label="Jam Masuk"
              type="time"
              disabled="true"
            />
          </VCol>

          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.toleransi_terlambat"
              label="Toleransi Terlambat (menit)"
              type="number"
              disabled="true"
            />
          </VCol>

          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.toleransi_awal"
              label="Toleransi Awal (menit)"
              type="number"
              disabled="true"
            />
          </VCol>

          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.radius_absen"
              label="Radius Absen (meter)"
              type="number"
            />
          </VCol>

          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.latitude"
              label="Latitude (kapten martono)"
              type="text"
            />
          </VCol>

          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.longitude"
              label="Longitude"
              type="text"
            />
          </VCol>

                    <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.latitude_2"
              label="Latitude_2 (ade irma)"
              type="text"
            />
          </VCol>

          <VCol
            cols="12"
            md="6"
          >
            <VTextField
              v-model="form.longitude_2"
              label="Longitude_2"
              type="text"
            />
          </VCol>

          <VCol cols="12">
            <div class="d-flex flex-wrap gap-3">
              <VBtn
                color="primary"
                @click="updateData"
                >Simpan Perubahan</VBtn
              >
            </div>
          </VCol>
        </VRow>
      </VForm>
    </VCardText>
  </VCard>
</template>

<script setup>
import Cookies from 'js-cookie'
import { ref, onMounted } from 'vue'
import Swal from 'sweetalert2'
import axios from 'axios'

const userDataRaw = Cookies.get('user_data')
const api = import.meta.env.VITE_API_URL

const form = ref({
  jam_masuk: '',
  toleransi_terlambat: '',
  toleransi_awal: '',
  radius_absen: '',
  latitude: '',
  longitude: '',
  latitude_2: '',
  longitude_2: '',
})

// Batasi input jam_masuk hanya 5 karakter (HH:MM)
watch(() => form.value.jam_masuk, (val) => {
  if (val?.length > 5) {
    form.value.jam_masuk = val.substring(0, 5)
  }
})

// Ambil data pengaturan dari server
const getData = async () => {
  try {
    const response = await axios.get(`${api}/admin/panel`, {
      headers: {
        Authorization: `Bearer ${Cookies.get('auth_token')}`,
      },
      withCredentials: true,
    })
    if (response.data.success) {
      form.value = { ...response.data.data }
    }
  } catch (error) {
    console.error('Gagal mengambil data:', error)
  }
}

// Simpan perubahan data ke server
const updateData = async () => {
  try {
    const response = await axios.put(`${api}/admin/panel/update-settings/${userDataRaw.id}`, form.value, {
      headers: {
        Authorization: `Bearer ${Cookies.get('auth_token')}`,
      },
      withCredentials: true,
    })

    if (response.data.success) {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: response.data.message || 'Pengaturan berhasil disimpan.',
      })
    }
  } catch (error) {
    console.error('Gagal menyimpan data:', error)
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: error.response?.data?.message || 'Terjadi kesalahan saat menyimpan data.',
    })
  }
}

onMounted(() => {
  getData()
})
</script>

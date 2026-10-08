<script setup>
import { ref, watch, onMounted, nextTick } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

const API_URL = import.meta.env.VITE_API_URL

const loading = ref(false)

const pendaftaranDibuka = ref(true)
const checkingStatus = ref(true)

const jenjangOptions = [
  // { title: 'TK', value: 'TK' },
  { title: 'Pendampingan SD', value: 'SD' },
  { title: 'SMP', value: 'SMP' },
  { title: 'Calistung', value: 'calistung' },
  { title: 'English Kidz', value: 'english-kidz' },
  { title: 'Jari-Jari CCerdas', value: 'jari-cerdas' },
  { title: 'Baca Cepat 32 Jam (Roudhoh)', value: 'baca-cepat' },
  { title: 'Mengaji', value: 'mengaji' },
  { title: 'Informatika', value: 'informatika' },
]

const defaultForm = {
  nama_unit: '',
  nama_lengkap: '',
  nama_panggilan: '',
  alamat: '',
  telepon: '',
  kelas: '',
  jenjang: [],
  usia: '',
  sekolah: '',
  anak_ke: '',
  nama_ayah: '',
  pekerjaan_ayah: '',
  nama_ibu: '',
  pekerjaan_ibu: '',
  kursus_yang_pernah_diikuti: '',
  kesulitan_belajar_anak: '',
  gaya_belajar_anak: '',
}

const form = ref({ ...defaultForm })

const resetForm = () => {
  form.value = { ...defaultForm }
}

/*
|--------------------------------------------------------------------------
| VALIDATION RULES
|--------------------------------------------------------------------------
*/

const required = (value) => !!String(value || '').trim() || 'Field ini wajib diisi'

const phoneRule = (value) => {
  if (!value) return 'Nomor telepon wajib diisi'

  const phone = value.replace(/\D/g, '')

  if (phone.length < 10) return 'Nomor telepon minimal 10 digit'

  if (phone.length > 15) return 'Nomor telepon maksimal 15 digit'

  return true
}

const ageRule = (value) => {
  if (!value) return 'Usia wajib diisi'

  const age = Number(value)

  if (age < 3) return 'Usia minimal 3 tahun'

  if (age > 30) return 'Usia tidak valid'

  return true
}

const childRule = (value) => {
  if (!value) return 'Anak ke wajib diisi'

  if (Number(value) < 1) return 'Minimal anak ke-1'

  return true
}

/*
|--------------------------------------------------------------------------
| WATCH
|--------------------------------------------------------------------------
*/

// otomatis hanya angka

watch(
  () => form.value.telepon,
  (value) => {
    if (value == null) return

    form.value.telepon = value.replace(/\D/g, '')
  }
)

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

const validateForm = () => {
  if (!form.value.nama_unit) return 'Silakan pilih gedung.'

  if (!form.value.nama_lengkap.trim()) return 'Nama lengkap wajib diisi.'

  if (!form.value.nama_panggilan.trim()) return 'Nama panggilan wajib diisi.'

  if (!form.value.telepon.trim()) return 'Nomor telepon wajib diisi.'

  if (phoneRule(form.value.telepon) !== true) return phoneRule(form.value.telepon)

  if (!form.value.alamat.trim()) return 'Alamat wajib diisi.'

  if (!form.value.kelas.trim()) return 'Kelas wajib diisi.'

  if (!Array.isArray(form.value.jenjang) || form.value.jenjang.length === 0) {
    return 'Pilih minimal satu program.'
  }

  if (ageRule(form.value.usia) !== true) return ageRule(form.value.usia)

  if (!form.value.sekolah.trim()) return 'Sekolah wajib diisi.'

  if (childRule(form.value.anak_ke) !== true) return childRule(form.value.anak_ke)

  if (!form.value.nama_ayah.trim()) return 'Nama ayah wajib diisi.'

  if (!form.value.pekerjaan_ayah.trim()) return 'Pekerjaan ayah wajib diisi.'

  if (!form.value.nama_ibu.trim()) return 'Nama ibu wajib diisi.'

  if (!form.value.pekerjaan_ibu.trim()) return 'Pekerjaan ibu wajib diisi.'

  return null
}

/*
|--------------------------------------------------------------------------
| SUBMIT
|--------------------------------------------------------------------------
*/

const submitForm = async () => {
  if (loading.value) return

  const error = validateForm()

  if (error) {
    return Swal.fire({
      icon: 'warning',
      title: 'Perhatian',
      text: error,
    })
  }

  loading.value = true

  try {
    const payload = {
      ...form.value,

      usia: form.value.usia === '' || form.value.usia == null ? null : Number(form.value.usia),

      anak_ke: form.value.anak_ke === '' || form.value.anak_ke == null ? null : Number(form.value.anak_ke),
    }

    console.log(payload)

    await axios.post(`${API_URL}/pendaftaran-siswa`, payload)

    await Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Pendaftaran berhasil dikirim.',
      confirmButtonText: 'OK',
    })

    resetForm()

    window.scrollTo({
      top: 0,
      behavior: 'smooth',
    })
  } catch (err) {
    if (err.response?.status === 429) {
      return Swal.fire({
        icon: 'warning',
        title: 'Terlalu Banyak Percobaan',
        text: 'Anda telah melakukan pendaftaran terlalu sering. Silakan coba lagi beberapa menit lagi.',
        confirmButtonText: 'Mengerti',
      })
    }

    if (err.response?.status === 422) {
      console.log(err.response.data) // sementara untuk debugging

      const errors = err.response.data.errors

      if (errors) {
        const message = Object.values(errors).flat().join('<br>')

        return Swal.fire({
          icon: 'error',
          title: 'Validasi Gagal',
          html: message,
        })
      }
    }

    await Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: err.response?.data?.message || err.message || 'Terjadi kesalahan.',
    })
  } finally {
    loading.value = false
  }
}

const getStatusPendaftaran = async () => {
  try {
    const res = await axios.get(`${API_URL}/status-pendaftaran`)

    pendaftaranDibuka.value = Number(res.data.pendaftaran_dibuka) === 1
  } catch (err) {
    console.error(err)

    pendaftaranDibuka.value = false
  } finally {
    checkingStatus.value = false
  }
}

onMounted(() => {
  getStatusPendaftaran()
})
</script>

<template>
  <VContainer fluid class="py-8">
    <template v-if="checkingStatus">
      <VRow justify="center">
        <VCol cols="12" md="6">
          <VCard class="pa-10 text-center" rounded="xl">
            <VProgressCircular indeterminate color="primary" size="60" />

            <div class="mt-4">Memeriksa status pendaftaran...</div>
          </VCard>
        </VCol>
      </VRow>
    </template>

    <template v-else-if="!pendaftaranDibuka">
      <VRow justify="center">
        <VCol cols="12" md="7" lg="6">
          <VCard rounded="xl" elevation="8" class="pa-8 text-center">
            <VAvatar size="90" color="error" class="mb-4">
              <VIcon size="48" icon="ri-lock-line" />
            </VAvatar>

            <h2 class="text-h4 font-weight-bold mb-3">Pendaftaran Ditutup</h2>

            <p class="text-medium-emphasis mb-6">
              Mohon maaf, saat ini pendaftaran siswa baru sedang ditutup. Silakan hubungi admin untuk informasi lebih
              lanjut.
            </p>

            <VBtn
              color="success"
              prepend-icon="ri-whatsapp-line"
              href="https://wa.me/6289676053325"
              target="_blank"
              class="me-2">
              Hubungi Admin
            </VBtn>

            <VBtn variant="outlined" prepend-icon="ri-home-line" href="https://home.rumahcerdasbojonegoro.my.id/">
              Kembali ke Beranda
            </VBtn>
          </VCard>
        </VCol>
      </VRow>
    </template>

    <template v-else>
      <VRow justify="center">
        <VCol cols="12" sm="12" md="10" lg="9" xl="8">
          <!-- HEADER -->

          <VCard rounded="xl" elevation="8" class="pa-6">
            <div class="text-center mb-8">
              <VAvatar color="primary" size="70" class="mb-4">
                <VIcon size="38" icon="ri-graduation-cap-fill" />
              </VAvatar>

              <h1 class="text-h4 font-weight-bold mb-2">Formulir Pendaftaran</h1>

              <p class="text-medium-emphasis">Rumah Cerdas Bojonegoro</p>
            </div>

            <!-- PILIH LOKASI -->

            <VCard variant="tonal" rounded="lg" class="mb-6">
              <VCardTitle class="d-flex align-center"> Pilihan Lokasi Belajar </VCardTitle>

              <VCardText>
                <VRow>
                  <VCol cols="12" md="6">
                    <VSheet rounded="lg" border class="pa-4 h-100">
                      <div class="text-h6 font-weight-bold">Gedung 1</div>

                      <div class="text-medium-emphasis mt-2">
                        Jl. Kapten Martono No.11

                        <br />

                        Klangon - Bojonegoro
                      </div>
                    </VSheet>
                  </VCol>

                  <VCol cols="12" md="6">
                    <VSheet rounded="lg" border class="pa-4 h-100">
                      <div class="text-h6 font-weight-bold">Gedung 2</div>

                      <div class="text-medium-emphasis mt-2">
                        Jl. Ade Irma Suryani

                        <br />

                        Perum GPA Blok 4 No.7

                        <br />

                        Klangon - Bojonegoro
                      </div>
                    </VSheet>
                  </VCol>
                </VRow>
              </VCardText>
            </VCard>

            <!-- DATA SISWA -->

            <VCard variant="outlined" rounded="lg" class="mb-6">
              <VCardTitle class="d-flex align-center"> Data Siswa </VCardTitle>

              <VCardText>
                <VRow>
                  <VCol cols="12" md="6">
                    <VSelect
                      v-model="form.nama_unit"
                      label="Pilih Gedung"
                      placeholder="Pilih lokasi belajar"
                      prepend-inner-icon="ri-building-2-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      required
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
                    <VTextField
                      v-model="form.nama_lengkap"
                      label="Nama Lengkap"
                      prepend-inner-icon="ri-user-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      required
                      maxlength="100"
                      counter />
                  </VCol>

                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.nama_panggilan"
                      label="Nama Panggilan"
                      prepend-inner-icon="ri-user-smile-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="50"
                      counter />
                  </VCol>

                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.telepon"
                      label="Nomor Telepon"
                      prepend-inner-icon="ri-phone-fill"
                      type="tel"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="15"
                      counter />
                  </VCol>

                  <VCol cols="12">
                    <VTextarea
                      v-model="form.alamat"
                      label="Alamat Lengkap"
                      prepend-inner-icon="ri-home-4-fill"
                      variant="outlined"
                      rows="3"
                      auto-grow
                      clearable
                      maxlength="250"
                      counter />
                  </VCol>
                </VRow>
              </VCardText>
            </VCard>

            <!-- DATA AKADEMIK -->

            <VCard variant="outlined" rounded="lg" class="mb-6">
              <VCardTitle class="d-flex align-center"> Data Akademik </VCardTitle>

              <VCardText>
                <VRow>
                  <VCol cols="12" md="4">
                    <VTextField
                      v-model="form.kelas"
                      label="Kelas"
                      prepend-inner-icon="ri-bookmark-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="20"
                      counter />
                  </VCol>

                  <VCol cols="12" md="3">
                    <VSelect
                      v-model="form.jenjang"
                      label="Program"
                      prepend-inner-icon="ri-graduation-cap-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      multiple
                      chips
                      closable-chips
                      :items="jenjangOptions"
                      item-title="title"
                      item-value="value" />
                  </VCol>

                  <VCol cols="12" md="4">
                    <VTextField
                      v-model.number="form.usia"
                      label="Usia"
                      prepend-inner-icon="ri-cake-3-fill"
                      type="number"
                      min="3"
                      max="25"
                      step="1"
                      inputmode="numeric"
                      variant="outlined"
                      density="comfortable"
                      suffix="Tahun" />
                  </VCol>

                  <VCol cols="12" md="4">
                    <VTextField
                      v-model.number="form.anak_ke"
                      label="Anak Ke"
                      prepend-inner-icon="ri-group-fill"
                      type="number"
                      min="1"
                      max="20"
                      step="1"
                      inputmode="numeric"
                      variant="outlined"
                      density="comfortable" />
                  </VCol>

                  <VCol cols="12">
                    <VTextField
                      v-model="form.sekolah"
                      label="Nama Sekolah"
                      prepend-inner-icon="ri-school-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="120"
                      counter />
                  </VCol>
                </VRow>
              </VCardText>
            </VCard>

            <!-- DATA ORANG TUA -->

            <VCard variant="outlined" rounded="lg" class="mb-6">
              <VCardTitle class="d-flex align-center"> Data Orang Tua </VCardTitle>

              <VCardText>
                <VRow>
                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.nama_ayah"
                      label="Nama Ayah"
                      prepend-inner-icon="ri-user-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="100"
                      counter />
                  </VCol>

                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.pekerjaan_ayah"
                      label="Pekerjaan Ayah"
                      prepend-inner-icon="ri-briefcase-4-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="100"
                      counter />
                  </VCol>

                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.nama_ibu"
                      label="Nama Ibu"
                      prepend-inner-icon="ri-user-heart-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="100"
                      counter />
                  </VCol>

                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.pekerjaan_ibu"
                      label="Pekerjaan Ibu"
                      prepend-inner-icon="ri-briefcase-4-fill"
                      variant="outlined"
                      density="comfortable"
                      clearable
                      maxlength="100"
                      counter />
                  </VCol>
                </VRow>
              </VCardText>
            </VCard>

            <!-- INFORMASI TAMBAHAN -->

            <VCard variant="outlined" rounded="lg" class="mb-8">
              <VCardTitle class="d-flex align-center"> Informasi Tambahan </VCardTitle>

              <VCardText>
                <VTextarea
                  v-model="form.kursus_yang_pernah_diikuti"
                  label="Kursus Yang Pernah Diikuti"
                  prepend-inner-icon="ri-book-2-fill"
                  variant="outlined"
                  rows="3"
                  auto-grow
                  clearable
                  maxlength="500"
                  counter
                  class="mb-5" />

                <VTextarea
                  v-model="form.kesulitan_belajar_anak"
                  label="Kesulitan Belajar Anak"
                  prepend-inner-icon="ri-error-warning-fill"
                  variant="outlined"
                  rows="3"
                  auto-grow
                  clearable
                  maxlength="500"
                  counter
                  class="mb-5" />

                <VTextarea
                  v-model="form.gaya_belajar_anak"
                  label="Gaya Belajar Anak"
                  prepend-inner-icon="ri-lightbulb-fill"
                  variant="outlined"
                  rows="3"
                  auto-grow
                  clearable
                  maxlength="500"
                  counter />
              </VCardText>
            </VCard>

            <VRow class="mt-2">
              <VCol cols="12" md="6">
                <VBtn
                  block
                  size="x-large"
                  rounded="lg"
                  color="primary"
                  prepend-icon="ri-send-plane-fill"
                  :loading="loading"
                  :disabled="loading"
                  @click="submitForm">
                  {{ loading ? 'Mengirim Pendaftaran...' : 'Kirim Pendaftaran' }}
                </VBtn>
              </VCol>

              <VCol cols="12" md="6">
                <VBtn
                  block
                  size="x-large"
                  rounded="lg"
                  variant="outlined"
                  prepend-icon="ri-home-line"
                  href="https://home.rumahcerdasbojonegoro.my.id/">
                  Kembali ke Beranda
                </VBtn>
              </VCol>
            </VRow>
          </VCard>
        </VCol>
      </VRow>
    </template>
  </VContainer>
</template>

<style scoped>
.v-card {
  transition: all 0.25s ease;
}

@media (hover: hover) {
  .v-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  }
}
</style>

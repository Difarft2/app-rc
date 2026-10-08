<script setup>
import avatar1 from '@images/avatars/avatar-1.png'
import Cookies from 'js-cookie'
import { ref, onMounted } from 'vue'
import Swal from 'sweetalert2'
import axios from 'axios'

// Ambil data user dari cookie
const userDataRaw = Cookies.get('user_data')
let userData = null

try {
  userData = userDataRaw ? JSON.parse(userDataRaw) : null
} catch (e) {
  console.error('Gagal parse user_data dari cookie:', e)
}

const isGuru = userData?.role?.trim() === 'guru'
const isDataGuruAda = ref(false)
const isLoading = ref(false)

// Data akun
const accountData = {
  firstName: userData?.username || '',
  email: userData?.email || '',
  role: userData?.role || '',
}

const accountDataLocal = ref(structuredClone(accountData))

const resetForm = () => {
  accountDataLocal.value = structuredClone(accountData)
}

// Fungsi untuk mengupdate data akun
const updateAccountData = async () => {
  try {
    const token = Cookies.get('auth_token')

    const response = await fetch(`${import.meta.env.VITE_API_URL}/account-update`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify(accountDataLocal.value),
    })

    const result = await response.json()

    if (!response.ok) {
      throw new Error(result.message || 'Gagal mengupdate data')
    }

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Data akun berhasil diperbarui!',
    })
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: error.message,
    })
  }
}

// Data diri guru
const dataDiriGuru = ref({
  nama_guru: '',
  alamat: '',
  no_hp: '',
  jenis_kelamin: '',
  gaji_awal: '',
  jenis_guru: '',
})

// Fungsi untuk fetch data diri guru
const fetchDataGuru = async () => {
  if (!isGuru) return

  isLoading.value = true

  try {
    const token = Cookies.get('auth_token')
    if (!token) {
      throw new Error('Token tidak ditemukan. Silakan login kembali.')
    }

    const res = await axios.get(`${import.meta.env.VITE_API_URL}/guru/data-diri/get-data-diri`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    const data = res.data.data

    if (data && Object.keys(data).length > 0) {
      isDataGuruAda.value = true
      dataDiriGuru.value = {
        nama_guru: data.nama_guru || '',
        alamat: data.alamat || '',
        no_hp: data.no_hp || '',
        jenis_kelamin: data.jenis_kelamin || '',
        jenis_guru: data.jenis_guru || '',
        gaji_awal: data.gaji_awal || '',
      }
    } else {
      isDataGuruAda.value = false
    }
  } catch (err) {
    console.error(err)
  } finally {
    isLoading.value = false
  }
}

// Fungsi untuk membuat data diri guru
const buatDataGuru = async () => {
  const { nama_guru, alamat, no_hp, jenis_kelamin } = dataDiriGuru.value

  // Validasi input
  if (!nama_guru || !alamat || !no_hp || !jenis_kelamin) {
    Swal.fire({
      icon: 'warning',
      title: 'Form belum lengkap',
      text: 'Silakan lengkapi semua kolom yang wajib diisi.',
    })
    return
  }

  try {
    const token = Cookies.get('auth_token')

    const response = await axios.post(
      `${import.meta.env.VITE_API_URL}/guru/data-diri/create-data-diri`,
      dataDiriGuru.value,
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      },
    )

    // Tampilkan notifikasi sukses
    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Data diri berhasil disimpan!',
    })

    isDataGuruAda.value = true
  } catch (err) {
    console.error(err)

    const message = err.response?.data?.message || 'Terjadi kesalahan saat menyimpan data.'

    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: message,
    })
  }
}


// Fungsi untuk mengupdate data diri guru
const handleUpdateDataDiri = async () => {
  try {
    const token = Cookies.get('auth_token')

    const response = await axios.put(`${import.meta.env.VITE_API_URL}/guru/data-diri/update`, dataDiriGuru.value, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    // Simpan data ke cookie setelah update berhasil
    Cookies.set('guru_data_diri', JSON.stringify(dataDiriGuru.value), { expires: 7 })

    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: 'Data diri berhasil diperbarui!',
    })
  } catch (err) {
    console.error(err)

    const message = err.response?.data?.message || 'Terjadi kesalahan saat memperbarui data.'
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: message,
    })
  }
}

onMounted(() => {
  fetchDataGuru()
})
</script>

<template>
  <VRow>
    <VCol cols="12">
      <VCard title="Account Details">
        <VDivider />

        <VCardText>
          <!-- From data Akun -->
          <VForm class="mt-6">
            <VRow>
              <VCol
                md="6"
                cols="12"
              >
                <VTextField
                  v-model="accountDataLocal.firstName"
                  placeholder="John"
                  label="Username"
                />
              </VCol>

              <VCol
                md="6"
                cols="12"
              >
                <VTextField
                  v-model="accountDataLocal.email"
                  label="E-mail"
                  placeholder="johndoe@gmail.com"
                  type="email"
                />
              </VCol>

              <VCol
                md="6"
                cols="12"
              >
                <VTextField
                  v-model="accountDataLocal.role"
                  label="Role"
                  type="text"
                  :disabled="true"
                />
              </VCol>

              <VCol cols="12">
                <div class="d-flex flex-wrap">
                  <VBtn
                    color="primary"
                    @click="updateAccountData"
                    >Save changes</VBtn
                  >
                </div>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>

      <br />

      <div v-if="userData?.role?.trim() === 'guru'">
        <VCard title="Data Diri Guru">
          <VDivider />

          <VCardText>
            <!-- From Data Diri -->
            <VForm class="mt-6">
              <VRow>
                <VCol
                  md="6"
                  cols="12"
                >
                  <VTextField
                    v-model="dataDiriGuru.nama_guru"
                    placeholder="John"
                    label="Nama Guru"
                  />
                </VCol>

                <VCol
                  md="6"
                  cols="12"
                >
                  <VTextField
                    v-model="dataDiriGuru.alamat"
                    label="Alamat"
                    placeholder="Jl. Contoh, Jakarta"
                  />
                </VCol>

                <VCol
                  md="6"
                  cols="12"
                >
                  <VTextField
                    v-model="dataDiriGuru.no_hp"
                    label="Nomor HP"
                    placeholder="0812-3456-7890"
                  />
                </VCol>

                <VCol
                  md="6"
                  cols="12"
                >
                  <VSelect
                    v-model="dataDiriGuru.jenis_kelamin"
                    :items="[
                      { text: 'Laki-laki', value: 'lk' },
                      { text: 'Perempuan', value: 'pr' },
                    ]"
                    item-title="text"
                    item-value="value"
                    label="Jenis Kelamin"
                    placeholder="Pilih jenis kelamin"
                  />
                </VCol>

                <!-- <VCol
                  md="6"
                  cols="12"
                >
                  <VTextField
                    v-model="dataDiriGuru.gaji_awal"
                    label="Gaji per Sesi (Rp)"
                    type="number"
                    :disabled="true"
                  />
                </VCol> -->

                <VCol
                  md="6"
                  cols="12"
                >
                  <VTextField
                    v-model="dataDiriGuru.jenis_guru"
                    label="Jenis Guru"
                    :disabled="true"
                  />
                </VCol>

                <VCol
                  cols="12"
                  class="d-flex flex-wrap gap-4"
                >
                  <!-- Tombol Simpan Data Diri (buat pertama kali) -->
                  <VBtn
                    v-if="!isDataGuruAda"
                    color="primary"
                    @click="buatDataGuru"
                  >
                    Simpan Data Diri
                  </VBtn>

                  <VBtn
                    v-else
                    color="primary"
                    @click="handleUpdateDataDiri"
                  >
                    Save Changes
                  </VBtn>
                </VCol>
              </VRow>
            </VForm>
          </VCardText>
        </VCard>
      </div>
    </VCol>
  </VRow>
</template>

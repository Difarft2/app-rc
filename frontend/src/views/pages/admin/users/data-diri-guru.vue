<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const users = ref([])
const search = ref('')
const currentPage = ref(1)
const perPage = ref(10)
const perPageOptions = [5, 10, 15, 20]
const loading = ref(false)

// Modal Tambah
const showAddModal = ref(false)
const newUser = ref({})
const userOptions = ref([])

// Modal Edit
const showEditModal = ref(false)
const editedUser = ref({})

// Fetch semua data diri guru
const fetchdataGuru = async () => {
  loading.value = true
  try {
    const res = await axios.get(`${API_URL}/admin/data-diri/getall-data-diri`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    users.value = res.data.data
  } catch (err) {
    console.error('Error:', err)
    Swal.fire('Gagal', err.response?.data?.message || 'Terjadi kesalahan', 'error')
  } finally {
    loading.value = false
  }
}

// Fetch user yang belum punya data diri (hanya guru)
const fetchUserOptions = async () => {
  try {
    const res = await axios.get(`${API_URL}/admin/users/get-username`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    userOptions.value = res.data.data
  } catch (err) {
    console.error('Error fetching usernames:', err)
  }
}

// Tambah data
const openAddModal = async () => {
  newUser.value = {
    user_id: '',
    nama_guru: '',
    alamat: '',
    no_hp: '',
    jenis_kelamin: '',
    gaji_awal: '',
    jenis_guru: '',
  }
  await fetchUserOptions()
  showAddModal.value = true
}
const closeAddModal = () => (showAddModal.value = false)

// Simpan data baru
const createUser = async () => {
  if (!newUser.value.nama_guru || !newUser.value.user_id) {
    return Swal.fire('Gagal', 'Nama guru dan username wajib diisi', 'warning')
  }
  try {
    await axios.post(`${API_URL}/admin/data-diri/create-data`, newUser.value, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    Swal.fire({
      toast: true,
      icon: 'success',
      title: 'Data berhasil ditambahkan',
      position: 'top-end',
      showConfirmButton: false,
      timer: 2000,
    })
    closeAddModal()
    await fetchdataGuru()
  } catch (err) {
    Swal.fire('Gagal', err.response?.data?.message || 'Terjadi kesalahan', 'error')
  }
}

// Edit data
const openEditModal = user => {
  editedUser.value = { ...user }
  showEditModal.value = true
}
const closeEditModal = () => (showEditModal.value = false)

// Update data
const updateUser = async () => {
  if (!editedUser.value.nama_guru) {
    return Swal.fire('Gagal', 'Nama guru wajib diisi', 'warning')
  }
  try {
    await axios.put(`${API_URL}/admin/data-diri/update-data/${editedUser.value.id}`, editedUser.value, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    Swal.fire('Berhasil', 'Data berhasil diupdate', 'success')
    closeEditModal()
    await fetchdataGuru()
  } catch (err) {
    Swal.fire('Gagal', err.response?.data?.message || 'Terjadi kesalahan', 'error')
  }
}

// Hapus data
const deleteUser = async id => {
  const confirm = await Swal.fire({
    title: 'Hapus data ini?',
    text: 'Data yang dihapus tidak bisa dikembalikan!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus',
    cancelButtonText: 'Batal',
  })
  if (!confirm.isConfirmed) return

  try {
    await axios.delete(`${API_URL}/admin/data-diri/delete/${id}`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    Swal.fire('Berhasil', 'Data berhasil dihapus', 'success')
    await fetchdataGuru()
  } catch (err) {
    Swal.fire('Gagal', err.response?.data?.message || 'Terjadi kesalahan', 'error')
  }
}

// Search & Pagination
const filteredUsers = computed(() => {
  const keyword = search.value.toLowerCase()
  return users.value.filter(
    u =>
      u.nama_guru?.toLowerCase().includes(keyword) ||
      u.jenis_guru?.toLowerCase().includes(keyword) ||
      u.jenis_kelamin?.toLowerCase().includes(keyword),
  )
})

// Data untuk halaman saat ini
const paginatedUsers = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  return filteredUsers.value.slice(start, start + perPage.value)
})
const totalPages = computed(() => Math.ceil(filteredUsers.value.length / perPage.value))
const goToPage = page => {
  if (page >= 1 && page <= totalPages.value) currentPage.value = page
}

// Label jenis kelamin
const getJenisKelaminLabel = jk => {
  if (jk === 'lk') return 'Laki-laki'
  if (jk === 'pr') return 'Perempuan'
  return '-'
}

// Reset halaman ke 1 kalau search atau perPage berubah
watch([search, perPage], () => {
  currentPage.value = 1
})

onMounted(fetchdataGuru)
</script>

<template>
  <VCol cols="12">
    <VCard
      class="pa-4"
      title="Daftar Data Diri Guru"
    >
      <!-- Filter dan Tambah -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="search"
          placeholder="Cari nama atau jenis guru..."
          variant="outlined"
          density="compact"
          style="max-width: 300px"
          clearable
        />
        <VSelect
          v-model="perPage"
          :items="perPageOptions"
          label="Per Page"
          density="compact"
          hide-details
          style="max-width: 120px"
          variant="outlined"
        />
      </div>
      <VBtn
        color="success"
        @click="openAddModal"
        >+ Tambah Data</VBtn
      >

      <!-- Table -->
      <div
        v-if="loading"
        class="text-center my-6"
      >
        Loading...
      </div>
      <div v-else>
        <VTable
          dense
          class="rounded-lg"
        >
          <thead>
            <tr>
              <th>Nama</th>
              <th class="text-center">Alamat</th>
              <th class="text-center">No HP</th>
              <th class="text-center">Jenis Kelamin</th>
              <th class="text-center">Gaji Awal</th>
              <th class="text-center">Jenis Guru</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="user in paginatedUsers"
              :key="user.id"
            >
              <td>{{ user.nama_guru }}</td>
              <td class="text-center">{{ user.alamat || '-' }}</td>
              <td class="text-center">{{ user.no_hp || '-' }}</td>
              <td class="text-center">{{ getJenisKelaminLabel(user.jenis_kelamin) }}</td>
              <td class="text-center">Rp {{ Number(user.gaji_awal || 0).toLocaleString() }}</td>
              <td class="text-center">{{ user.jenis_guru || '-' }}</td>
              <td class="text-center">
                <div
                  class="d-flex justify-center align-center"
                  style="gap: 20px"
                >
                  <VBtn
                    color="primary"
                    size="small"
                    @click="openEditModal(user)"
                  >
                    <i class="ri-edit-box-line"></i>
                  </VBtn>
                  <VBtn
                    color="error"
                    size="small"
                    @click="deleteUser(user.id)"
                  >
                    <i class="ri-delete-bin-2-line"></i>
                  </VBtn>
                </div>
              </td>
            </tr>
            <tr v-if="paginatedUsers.length === 0">
              <td
                colspan="7"
                class="text-center py-4 text-muted"
              >
                Tidak ada data ditemukan.
              </td>
            </tr>
          </tbody>
        </VTable>

        <!-- Pagination -->
        <div class="d-flex justify-space-between align-center mt-4">
          <span class="text-body-2">Menampilkan {{ paginatedUsers.length }} dari {{ filteredUsers.length }} guru</span>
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
      </div>
    </VCard>

    <!-- Modal Tambah -->
    <VDialog
      v-model="showAddModal"
      max-width="600px"
    >
      <VCard>
        <VCardTitle>Tambah Data Diri Guru</VCardTitle>
        <VCardText>
          <VForm>
            <VSelect
              v-model="newUser.user_id"
              :items="userOptions"
              item-title="username"
              item-value="id"
              label="Pilih Username"
              variant="outlined"
              class="mb-3"
              density="compact"
              :disabled="userOptions.length === 0"
            />
            <VTextField
              v-model="newUser.nama_guru"
              label="Nama"
              variant="outlined"
              class="mb-3"
              density="compact"
              placeholder="Nama lengkap guru"
            />
            <VTextField
              v-model="newUser.alamat"
              label="Alamat"
              variant="outlined"
              class="mb-3"
              density="compact"
              placeholder="Alamat lengkap"
            />
            <VTextField
              v-model="newUser.no_hp"
              label="Nomor HP"
              variant="outlined"
              class="mb-3"
              density="compact"
              placeholder="089500000"
            />
            <VSelect
              v-model="newUser.jenis_kelamin"
              :items="[
                { title: 'Laki-laki', value: 'lk' },
                { title: 'Perempuan', value: 'pr' },
              ]"
              label="Jenis Kelamin"
              variant="outlined"
              class="mb-3"
              density="compact"
            />
            <VTextField
              v-model="newUser.gaji_awal"
              label="Gaji Awal"
              type="number"
              variant="outlined"
              class="mb-3"
              density="compact"
              placeholder="contoh: 5000000"
            />
            <VSelect
              v-model="newUser.jenis_guru"
              :items="['SD', 'SMP', 'SMA']"
              label="Jenis Guru"
              variant="outlined"
              class="mb-3"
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
            @click="createUser"
            >Simpan</VBtn
          >
        </VCardActions>
      </VCard>
    </VDialog>

    <!-- Modal Edit -->
    <VDialog
      v-model="showEditModal"
      max-width="600px"
    >
      <VCard>
        <VCardTitle>Edit Data Diri Guru</VCardTitle>
        <VCardText>
          <VForm>
            <VTextField
              v-model="editedUser.nama_guru"
              label="Nama"
              variant="outlined"
              class="mb-3"
            />
            <VTextField
              v-model="editedUser.alamat"
              label="Alamat"
              variant="outlined"
              class="mb-3"
            />
            <VTextField
              v-model="editedUser.no_hp"
              label="No HP"
              variant="outlined"
              class="mb-3"
            />
            <VSelect
              v-model="editedUser.jenis_kelamin"
              :items="[
                { title: 'Laki-laki', value: 'lk' },
                { title: 'Perempuan', value: 'pr' },
              ]"
              label="Jenis Kelamin"
              variant="outlined"
              class="mb-3"
            />
            <VTextField
              v-model="editedUser.gaji_awal"
              label="Gaji Awal"
              type="number"
              variant="outlined"
              class="mb-3"
            />
            <VSelect
              v-model="editedUser.jenis_guru"
              :items="['SD', 'SMP', 'SMA']"
              label="Jenis Guru"
              variant="outlined"
              class="mb-3"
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
            @click="updateUser"
            >Simpan</VBtn
          >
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

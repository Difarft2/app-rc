<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const users = ref([])
const search = ref('')
const currentPage = ref(1)
const perPage = ref(5)
const perPageOptions = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50]
const loading = ref(false)
const error = ref('')

// Modal Edit
const showEditModal = ref(false)
const editedUser = ref({
  id: null,
  username: '',
  email: '',
  role: '',
  status_user: '',
})

// Modal Tambah
const showAddModal = ref(false)
const newUser = ref({
  username: '',
  email: '',
  password: '',
  role: 'guru',
  status_user: 'aktif',
})

// Fetch Data
const fetchAdminUsers = async () => {
  loading.value = true
  try {
    const res = await axios.get(`${API_URL}/admin/users/get-users`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
      params: { role: 'guru' },
    })
    users.value = res.data.data
  } catch (err) {
    error.value = 'Gagal memuat data admin'
  } finally {
    loading.value = false
  }
}
onMounted(fetchAdminUsers)

// Edit Modal
const openEditModal = user => {
  editedUser.value = { ...user }
  showEditModal.value = true
}
const closeEditModal = () => (showEditModal.value = false)

// Update User
const updateUser = async () => {
  try {
    await axios.put(`${API_URL}/admin/users/update-user/${editedUser.value.id}`, editedUser.value, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    await fetchAdminUsers()
    showEditModal.value = false
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: 'User diperbarui',
      showConfirmButton: false,
      timer: 2000,
    })
  } catch (err) {
    let message = 'Terjadi kesalahan saat memperbarui user'
    if (err.response?.status === 422) {
      const errors = err.response.data.errors
      message = Object.values(errors)[0][0]
    }
    Swal.fire({ icon: 'error', title: 'Gagal', text: message })
  }
}

// Delete
const deleteUser = async id => {
  const confirm = await Swal.fire({
    title: 'Yakin hapus user ini?',
    text: 'Data tidak bisa dikembalikan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal',
  })
  if (!confirm.isConfirmed) return

  try {
    await axios.delete(`${API_URL}/admin/users/delete-user/${id}`, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    await fetchAdminUsers()
    Swal.fire({
      toast: true,
      icon: 'success',
      title: 'User dihapus',
      position: 'top-end',
      showConfirmButton: false,
      timer: 2000,
    })
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal menghapus user',
      text: err.response?.data?.message || 'Terjadi kesalahan.',
    })
  }
}

// Add User
const openAddModal = () => {
  newUser.value = {
    username: '',
    email: '',
    password: '',
    role: 'guru',
    status_user: 'aktif',
  }
  showAddModal.value = true
}
const closeAddModal = () => (showAddModal.value = false)

// Create User
const createUser = async () => {
  try {
    await axios.post(`${API_URL}/admin/users/create-user`, newUser.value, {
      headers: { Authorization: `Bearer ${token}` },
      withCredentials: true,
    })
    await fetchAdminUsers()
    showAddModal.value = false
    Swal.fire({
      toast: true,
      icon: 'success',
      title: 'User berhasil dibuat',
      position: 'top-end',
      showConfirmButton: false,
      timer: 2000,
    })
  } catch (err) {
    let message = 'Gagal menambahkan user'
    if (err.response?.status === 422) {
      const errors = err.response.data.errors
      message = Object.values(errors)[0][0]
    }
    Swal.fire({ icon: 'error', title: 'Gagal', text: message })
  }
}

// Util
const getStatusClass = status => {
  switch (status) {
    case 'aktif':
      return 'status-pill bg-green'
    case 'tidak_aktif':
      return 'status-pill bg-red'
    case 'pending':
      return 'status-pill bg-yellow'
    default:
      return 'status-pill bg-gray'
  }
}

// Search & Pagination
const filteredUsers = computed(() => {
  const keyword = search.value.toLowerCase()
  return users.value.filter(
    user =>
      user.username.toLowerCase().includes(keyword) ||
      user.email.toLowerCase().includes(keyword) ||
      user.status_user.toLowerCase().includes(keyword),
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
</script>

<template>
  <VCol cols="12">
    <VCard
      class="pa-4"
      title="Daftar Akun Guru"
    >
      <!-- Filter dan Tambah -->
      <div class="d-flex flex-wrap justify-space-between align-center mb-4">
        <VTextField
          v-model="search"
          placeholder="Cari username atau email..."
          hide-details
          density="compact"
          class="me-4"
          style="max-width: 300px"
          variant="outlined"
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
        >+ Tambah User</VBtn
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
              <th>Username</th>
              <th class="text-center">Email</th>
              <th class="text-center">Status</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="user in paginatedUsers"
              :key="user.id"
            >
              <td>{{ user.username }}</td>
              <td class="text-center">{{ user.email }}</td>
              <td class="text-center">
                <span :class="getStatusClass(user.status_user)">
                  {{ user.status_user }}
                </span>
              </td>
              <td class="text-center">
                <div
                  class="d-flex justify-center align-center"
                  style="gap: 20px"
                >
                  <VBtn
                    color="primary"
                    size="small"
                    @click="() => openEditModal(user)"
                  >
                    <i class="ri-edit-box-line"></i>
                  </VBtn>
                  <VBtn
                    color="error"
                    size="small"
                    @click="() => deleteUser(user.id)"
                  >
                    <i class="ri-delete-bin-2-line"></i>
                  </VBtn>
                </div>
              </td>
            </tr>
            <tr v-if="paginatedUsers.length === 0">
              <td
                colspan="4"
                class="text-center py-4 text-muted"
              >
                Tidak ada data ditemukan.
              </td>
            </tr>
          </tbody>
        </VTable>

        <!-- Pagination -->
        <div class="d-flex justify-space-between align-center mt-4">
          <span class="text-body-2">
            Menampilkan {{ paginatedUsers.length }} dari {{ filteredUsers.length }} pengguna
          </span>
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

    <!-- Modal Edit -->
    <VDialog
      v-model="showEditModal"
      max-width="500px"
    >
      <VCard>
        <VCardTitle>Edit Data User</VCardTitle>
        <VCardText>
          <VForm>
            <VTextField
              v-model="editedUser.username"
              label="Username"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="editedUser.email"
              label="Email"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VSelect
              v-model="editedUser.role"
              :items="['admin', 'guru']"
              label="Role"
              variant="outlined"
              density="compact"
              class="mb-3"
              disabled
            />
            <VSelect
              v-model="editedUser.status_user"
              :items="['aktif', 'tidak_aktif']"
              label="Status"
              variant="outlined"
              density="compact"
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

    <!-- Modal Tambah -->
    <VDialog
      v-model="showAddModal"
      max-width="500px"
    >
      <VCard>
        <VCardTitle>Tambah Guru Baru</VCardTitle>
        <VCardText>
          <VForm>
            <VTextField
              v-model="newUser.username"
              label="Username"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="newUser.email"
              label="Email"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VTextField
              v-model="newUser.password"
              label="Password"
              type="password"
              variant="outlined"
              density="compact"
              class="mb-3"
            />
            <VSelect
              v-model="newUser.status_user"
              :items="['aktif', 'tidak_aktif']"
              label="Status"
              variant="outlined"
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
            >Tambah</VBtn
          >
        </VCardActions>
      </VCard>
    </VDialog>
  </VCol>
</template>

<style scoped>
.status-pill {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 500;
  color: white;
  text-transform: capitalize;
}
.bg-green {
  background-color: #4caf50;
}
.bg-red {
  background-color: #f44336;
}
.bg-yellow {
  background-color: #ff9800;
}
.bg-gray {
  background-color: #9e9e9e;
}
</style>

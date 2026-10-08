<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import Cookies from 'js-cookie'
import Swal from 'sweetalert2'

const token = Cookies.get('auth_token')
const API_URL = import.meta.env.VITE_API_URL

const periodes = ref([])
const loading = ref(false)

const searchQuery = ref('')

const currentPage = ref(1)
const itemsPerPage = ref(10)

const form = ref({
  nama_periode: '',
  tanggal_mulai: '',
  tanggal_akhir: '',
})

// ================= FETCH DATA =================
const fetchPeriode = async () => {
  loading.value = true
  try {
    const res = await axios.get(`${API_URL}/admin/periode/get-all`, {
      headers: { Authorization: `Bearer ${token}` },
    })

    periodes.value = res.data.data || res.data || []
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

// ================= MODAL =================
const resetForm = () => {
  form.value = {
    nama_periode: '',
    tanggal_mulai: '',
    tanggal_akhir: '',
  }
}

const openAddModal = () => {
  resetForm()
  isEditMode.value = false
  editId.value = null
  showModal.value = true
}

const openEditModal = (item) => {
  isEditMode.value = true
  editId.value = item.id
  form.value = {
    nama_periode: item.nama_periode,
    tanggal_mulai: item.tanggal_mulai,
    tanggal_akhir: item.tanggal_akhir,
  }
  showModal.value = true
}

// ================= HELPER =================
const formatDate = (date) => {
  if (!date) return '-'

  const d = new Date(date)
  if (isNaN(d)) return '-'

  return d.toLocaleDateString('id-ID')
}

onMounted(() => {
  fetchPeriode()
})

const filteredPeriodes = computed(() => {
  if (!searchQuery.value) return periodes.value

  return periodes.value.filter((item) => item.nama_periode?.toLowerCase().includes(searchQuery.value.toLowerCase()))
})

const totalPages = computed(() => Math.ceil(filteredPeriodes.value.length / itemsPerPage.value))

const paginatedPeriodes = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value

  return filteredPeriodes.value.slice(start, start + itemsPerPage.value)
})
</script>

<template>
  <VCol cols="12">
    <VCard class="pa-4" title="Manajemen Periode">
      <!-- Search + Tambah -->
      <div class="d-flex justify-space-between align-center mb-4">
        <VTextField
          v-model="searchQuery"
          placeholder="Cari periode..."
          density="compact"
          style="max-width: 300px"
          variant="outlined"
          clearable />
      </div>

      <!-- Table -->
      <div v-if="loading" class="text-center my-6">Loading...</div>

      <div v-else>
        <VTable class="rounded-lg">
          <thead>
            <tr>
              <th>Nama Periode</th>
              <th class="text-center">Tanggal Mulai</th>
              <th class="text-center">Tanggal Akhir</th>
              <th class="text-center">Status</th>
            </tr>
          </thead>

          <tbody>
            <template v-if="filteredPeriodes.length === 0">
              <tr v-if="filteredPeriodes.length === 0">
                <td colspan="5" class="text-center py-4">Tidak ada data periode</td>
              </tr>
            </template>

            <tr v-for="item in paginatedPeriodes" :key="item.id">
              <td>{{ item.nama_periode }}</td>

              <td class="text-center">
                {{ formatDate(item.tanggal_mulai) }}
              </td>

              <td class="text-center">
                {{ formatDate(item.tanggal_akhir) }}
              </td>

              <td class="text-center">
                <VChip :color="item.is_auto ? 'warning' : 'success'" size="small">
                  {{ item.is_auto ? 'Auto' : 'Manual' }}
                </VChip>
              </td>
            </tr>
          </tbody>
        </VTable>
        <div class="d-flex justify-space-between align-center mt-4">
          <div>
            Menampilkan
            {{ paginatedPeriodes.length }}
            dari
            {{ filteredPeriodes.length }}
            data
          </div>

          <VPagination v-model="currentPage" :length="totalPages" rounded="circle" />
        </div>
      </div>
    </VCard>
  </VCol>
</template>

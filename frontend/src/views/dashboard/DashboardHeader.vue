
<script setup>
import { computed } from 'vue'
import Cookies from 'js-cookie'

const props = defineProps({
  userRole: {
    type: String,
    default: null,
  },
  userName: {
    type: String,
    default: 'Pengguna',
  },
  greeting: {
    type: String,
    default: '',
  },
  modePendaftaran: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['toggle-dashboard'])

const welcomeMessage = computed(() =>
  props.modePendaftaran
    ? 'Selamat datang di dashboard Pendaftaran Rumah Cerdas.'
    : 'Selamat datang di dashboard Absensi Rumah Cerdas.'
)

const toggleDashboard = () => {
  const newMode = !props.modePendaftaran

  Cookies.set('modePendaftaran', String(newMode), { expires: 7 })
  emit('toggle-dashboard', newMode)
}
</script>

<template>
  <VRow class="mb-4">
    <VCol cols="12">
      <VCard class="pa-5">
        <div class="d-flex flex-column flex-md-row justify-space-between align-md-center gap-4">
          <div class="flex-grow-1">
            <div class="text-h4 font-weight-bold">
              {{ greeting }}, {{ userName }}!
            </div>

            <div class="mt-2 text-body-1">
              {{ welcomeMessage }}
            </div>
          </div>

          <VBtn
            v-if="userRole === 'admin'"
            color="primary"
            prepend-icon="ri-dashboard-line"
            class="align-self-start align-self-md-center"
            @click="toggleDashboard"
          >
            {{ modePendaftaran ? 'Dashboard Absensi' : 'Dashboard Pendaftaran' }}
          </VBtn>
        </div>
      </VCard>
    </VCol>
  </VRow>
</template>

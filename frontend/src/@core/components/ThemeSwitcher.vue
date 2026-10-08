<script setup>
import { useTheme } from 'vuetify'
import { ref, watch, onMounted } from 'vue'

const props = defineProps({
  themes: {
    type: Array,
    required: true,
  },
})

const {
  name: themeName,
  global: globalTheme,
} = useTheme()

const LOCAL_STORAGE_KEY = 'selected-theme'

// Ambil nama-nama tema dari props
const themeNames = props.themes.map(t => t.name)

// Inisialisasi current theme dengan nama awal dari Vuetify
const currentThemeName = ref(themeName.value)
const currentThemeIndex = ref(themeNames.indexOf(themeName.value))

// Fungsi untuk mengganti ke tema berikutnya
const changeTheme = () => {
  const nextIndex = (currentThemeIndex.value + 1) % themeNames.length
  const nextTheme = themeNames[nextIndex]

  globalTheme.name.value = nextTheme
  currentThemeName.value = nextTheme
  currentThemeIndex.value = nextIndex

  // Simpan ke localStorage
  localStorage.setItem(LOCAL_STORAGE_KEY, nextTheme)
}

// Saat tema berubah dari luar (misal dari layout lain), sinkronkan icon dan index
watch(() => globalTheme.name.value, val => {
  currentThemeName.value = val
  currentThemeIndex.value = themeNames.indexOf(val)
})

// Saat komponen dimuat, baca localStorage
onMounted(() => {
  const savedTheme = localStorage.getItem(LOCAL_STORAGE_KEY)
  if (savedTheme && themeNames.includes(savedTheme)) {
    globalTheme.name.value = savedTheme
    currentThemeName.value = savedTheme
    currentThemeIndex.value = themeNames.indexOf(savedTheme)
  }
})
</script>

<template>
  <IconBtn @click="changeTheme">
    <VIcon :icon="props.themes[currentThemeIndex].icon" />
    <VTooltip
      activator="parent"
      open-delay="1000"
      scroll-strategy="close"
    >
      <span class="text-capitalize">{{ currentThemeName }}</span>
    </VTooltip>
  </IconBtn>
</template>

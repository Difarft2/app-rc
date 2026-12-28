<script setup>
import { ref } from 'vue'
import VerticalNavLink from '@layouts/components/VerticalNavLink.vue'
import VerticalNavGroup from '@layouts/components/VerticalNavGroup.vue'
import VerticalNavSectionTitle from '@layouts/components/VerticalNavSectionTitle.vue'
import Cookies from 'js-cookie'

const userDataRaw = Cookies.get('user_data')
const modePendaftaran = ref(Cookies.get('modePendaftaran') === 'true')
let userData = null

try {
  userData = userDataRaw ? JSON.parse(userDataRaw) : null
} catch (e) {
  console.error('Gagal parse user_data dari cookie:', e)
}

const userRole = userData.role
</script>

<template>
  <!-- Menu umum -->
  <VerticalNavLink
    :item="{
      title: 'Dashboard',
      to: '/dashboard',
      icon: 'ri-home-smile-line',
    }" />

  <!-- Hanya tampil jika admin -->
  <template v-if="userRole === 'admin'">
    <div v-if="modePendaftaran">
      <VerticalNavSectionTitle
        :item="{
          heading: 'Pendaftaran',
        }" />
      <VerticalNavLink
        :item="{
          title: 'Data Diri Pendaftar',
          to: '/admin/data-diri-pendaftar',
          icon: 'ri-user-line',
        }" />
      <VerticalNavGroup :item="{ title: 'Data Diri Siswa', icon: 'ri-graduation-cap-line' }">
        <VerticalNavLink
          :item="{
            title: 'TK',
            to: '/admin/data-diri-siswa-tk',
            icon: 'ri-bear-smile-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'SD',
            to: '/admin/data-diri-siswa-sd',
            icon: 'ri-book-open-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'SMP',
            to: '/admin/data-diri-siswa-smp',
            icon: 'ri-graduation-cap-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'Baca Cepat',
            to: '/admin/data-diri-siswa-baca-cepat',
            icon: 'ri-speed-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'Calistung',
            to: '/admin/data-diri-siswa-calistung',
            icon: 'ri-pencil-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'English Kidz',
            to: '/admin/data-diri-siswa-english-kidz',
            icon: 'ri-english-input',
          }" />

        <VerticalNavLink
          :item="{
            title: 'Jari Cerdas',
            to: '/admin/data-diri-siswa-jari-cerdas',
            icon: 'ri-calculator-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'Mengaji',
            to: '/admin/data-diri-siswa-mengaji',
            icon: 'ri-book-open-line',
          }" />

        <VerticalNavLink
          :item="{
            title: 'Informatika',
            to: '/admin/data-diri-siswa-informatika',
            icon: 'ri-computer-line',
          }" />
      </VerticalNavGroup>
      <VerticalNavLink
        :item="{
          title: 'Tahun Ajaran',
          to: '/admin/tahun-ajaran',
          icon: 'ri-calendar-2-line',
        }" />
    </div>
    <div v-if="!modePendaftaran">
      <VerticalNavSectionTitle
        :item="{
          heading: 'User Data',
        }" />
      <VerticalNavGroup :item="{ title: 'Users Management', icon: 'ri-user-settings-line' }">
        <VerticalNavLink
          :item="{
            title: 'Admin',
            to: '/admin/admin-accounts',
            icon: 'ri-admin-line',
          }" />
        <VerticalNavLink
          :item="{
            title: 'Guru',
            to: '/admin/guru-accounts',
            icon: 'ri-graduation-cap-line',
          }" />
      </VerticalNavGroup>
      <VerticalNavLink
        :item="{
          title: 'Data Diri Guru',
          to: '/admin/data-diri-guru',
          icon: 'ri-user-line',
        }" />
      <VerticalNavSectionTitle
        :item="{
          heading: 'Absensi',
        }" />
      <VerticalNavGroup :item="{ title: 'Jadwal Management', icon: 'ri-calendar-line' }">
        <VerticalNavSectionTitle
          :item="{
            heading: 'Sesi Masuk',
          }" />
        <VerticalNavLink
          :item="{
            title: 'Sesi Guru',
            to: '/admin/sesi-guru',
            icon: 'ri-time-line',
          }" />
        <VerticalNavLink
          :item="{
            title: 'Jadwal Guru',
            to: '/admin/jadwal-guru',
            icon: 'ri-calendar-line',
          }" />
        <!-- <VerticalNavSectionTitle
          :item="{
            heading: 'Sesi Pulang',
          }" /> -->
        <!-- <VerticalNavLink
          :item="{
            title: 'Sesi Pulang Guru',
            to: '/admin/sesi-pulang-guru',
            icon: 'ri-time-line',
          }" /> -->
        <!-- <VerticalNavLink
          :item="{
            title: 'Jadwal Pulang Guru',
            to: '/admin/jadwal-pulang-guru',
            icon: 'ri-calendar-line',
          }" /> -->
      </VerticalNavGroup>
      <VerticalNavGroup :item="{ title: 'Log Absensi', icon: 'ri-check-double-line' }">
        <VerticalNavLink
          :item="{
            title: 'Absensi Masuk',
            to: '/admin/log-absensi',
          }" />
        <!-- <VerticalNavLink
          :item="{
            title: 'Absensi Pulang',
            to: '/admin/log-absensi-pulang',
          }" /> -->
      </VerticalNavGroup>
      <VerticalNavLink
        :item="{
          title: 'Periode',
          to: '/admin/periode',
          icon: 'ri-calendar-2-line',
        }" />
      <VerticalNavSectionTitle
        :item="{
          heading: 'Gaji',
        }" />
      <VerticalNavLink
        :item="{
          title: 'Slip Gaji',
          to: '/admin/slip-gaji',
          icon: 'ri-file-text-line',
        }" />
      <VerticalNavSectionTitle
        :item="{
          heading: 'Apps',
        }" />
      <VerticalNavLink
        :item="{
          title: 'App Settings',
          to: '/admin/app-settings',
          icon: 'ri-settings-line',
        }" />
    </div>
  </template>

  <!-- Hanya tampil jika guru -->
  <template v-if="userRole === 'guru'">
    <VerticalNavSectionTitle
      :item="{
        heading: 'Absensi',
      }" />
    <VerticalNavLink
      :item="{
        title: 'Log Absensi',
        to: '/guru/log-absensi-guru',
        icon: 'ri-check-double-line',
      }" />
    <VerticalNavSectionTitle
      :item="{
        heading: 'Gaji',
      }" />
    <VerticalNavLink
      :item="{
        title: 'Slip Gaji',
        to: '/guru/slip-gaji-guru',
        icon: 'ri-file-text-line',
      }" />
  </template>

  <!-- Versi Aplikasi -->
  <div class="app-version-container">
    <div class="app-version">App ver 4.0.6</div>
  </div>
</template>

<style>
.app-version-container {
  padding-top: 30px;
  display: flex;
  justify-content: center;
  /* Tengah horizontal */
  align-items: center;
  /* Tengah vertikal */
  /* Gunakan tinggi penuh layar */
}

/* ====== Gaya badge versi ====== */
.app-version {
  display: inline-block;
  padding: 0.4rem 1rem;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  color: #ffffff;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(232, 244, 255, 0.9));
  border-radius: 12px;
  border: 1px solid rgba(15, 23, 42, 0.1);
  box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
  backdrop-filter: blur(6px);
  transition:
    transform 0.25s ease,
    box-shadow 0.25s ease;
  user-select: none;
}

.app-version:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12);
}

.app-version {
  display: inline-block;
  padding: 0.35rem 0.85rem;
  font-size: 0.875rem;
  /* 14px */
  font-weight: 600;
  color: #fcfdfe;
  /* slate-900 */
  background: linear-gradient(135deg, rgba(128, 118, 220, 0.9), rgba(0, 132, 255, 0.9));
  border-radius: 10px;
  border: 1px solid rgba(15, 23, 42, 0.06);
  box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  transition:
    transform 220ms cubic-bezier(0.2, 0.9, 0.2, 1),
    box-shadow 220ms;
  cursor: default;
  user-select: none;
  white-space: nowrap;
  line-height: 1;
}

/* Hover/Focus lift (works on desktop + keyboard focus) */
.app-version:hover,
.app-version:focus {
  transform: translateY(-3px);
  box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12);
  outline: none;
}

/* Small muted style if you want less emphasis */
.app-version--muted {
  color: #374151;
  /* slate-700 */
  border-color: rgba(55, 65, 81, 0.06);
  box-shadow: 0 4px 10px rgba(15, 23, 42, 0.04);
}

/* Accent style (blue) */
.app-version--accent {
  color: #ffffff;
  background: linear-gradient(135deg, #2563eb, #60a5fa);
  border: 1px solid rgba(37, 99, 235, 0.18);
  box-shadow: 0 8px 22px rgba(37, 99, 235, 0.12);
}

/* Optional "new" pulse indicator (use data-new="true") */
.app-version[data-new='true'] {
  position: relative;
  animation: app-version-pulse 2.4s infinite;
}

@keyframes app-version-pulse {
  0% {
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.06);
  }

  50% {
    box-shadow: 0 18px 46px rgba(37, 99, 235, 0.09);
  }

  100% {
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.06);
  }
}

/* Responsive tweaks */
@media (min-width: 768px) {
  .app-version {
    font-size: 0.95rem;
    padding: 0.45rem 1rem;
  }
}

/* Accessibility: high contrast fallback */
@media (prefers-contrast: more) {
  .app-version {
    border: 2px solid rgba(15, 23, 42, 0.14);
    box-shadow: none;
  }
}
</style>

export const routes = [
  {
    path: '/',
    redirect: '/dashboard',
  },
  // Route untuk admin
  {
    path: '/admin/',
    component: () => import('@/layouts/default.vue'),
    children: [
      {
        path: 'admin-accounts',
        name: 'admin-accounts',
        component: () => import('@/views/pages/admin/users/admin-accounts.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'guru-accounts',
        name: 'guru-accounts',
        component: () => import('@/views/pages/admin/users/guru-accounts.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-guru',
        name: 'data-diri-guru',
        component: () => import('@/views/pages/admin/users/data-diri-guru.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'sesi-guru',
        name: 'sesi-guru',
        component: () => import('@/views/pages/admin/absensi/sesi.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'sesi-pulang-guru',
        name: 'sesi-pulang-guru',
        component: () => import('@/views/pages/admin/absensi/sesiPulang.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'jadwal-pulang-guru',
        name: 'jadwal-pulang-guru',
        component: () => import('@/views/pages/admin/absensi/jadwalPulang.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'app-settings',
        name: 'app-settings',
        component: () => import('@/views/pages/admin/panelsetting.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'periode',
        name: 'periode',
        component: () => import('@/views/pages/admin/absensi/periode.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'jadwal-guru',
        name: 'jadwal-guru',
        component: () => import('@/views/pages/admin/absensi/jadwal.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'log-absensi',
        name: 'log-absensi',
        component: () => import('@/views/pages/admin/absensi/logAbsensi.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'log-absensi-pulang',
        name: 'log-absensi-pulang',
        component: () => import('@/views/pages/admin/absensi/logAbsensiPulang.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-tk',
        name: 'data-diri-siswa-tk',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/tk.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-sd',
        name: 'data-diri-siswa-sd',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/sd.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-smp',
        name: 'data-diri-siswa-smp',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/smp.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-baca-cepat',
        name: 'data-diri-siswa-baca-cepat',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/baca-cepat.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-calistung',
        name: 'data-diri-siswa-calistung',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/calistung.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-english-kidz',
        name: 'data-diri-siswa-english-kidz',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/english-kidz.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-jari-cerdas',
        name: 'data-diri-siswa-jari-cerdas',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/jari-cerdas.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-mengaji',
        name: 'data-diri-siswa-mengaji',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/mengaji.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-siswa-informatika',
        name: 'data-diri-siswa-informatika',
        component: () => import('@/views/pages/admin/pendaftaran/datadirisiswa/informatika.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'data-diri-pendaftar',
        name: 'data-diri-pendaftar',
        component: () => import('@/views/pages/admin/pendaftaran/datadiripendaftar.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'tahun-ajaran',
        name: 'tahun-ajaran',
        component: () => import('@/views/pages/admin/pendaftaran/tahunajaran.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
      {
        path: 'slip-gaji',
        name: 'slip-gaji',
        component: () => import('@/views/pages/admin/slipGaji.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin'],
        },
      },
    ],
  },
  // Route untuk guru
  {
    path: '/guru/',
    component: () => import('@/layouts/default.vue'),
    children: [
      {
        path: 'log-absensi-guru',
        name: 'log-absensi-guru',
        component: () => import('@/views/pages/guru/logAbsensiGuru.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['guru'],
        },
      },
      {
        path: 'slip-gaji-guru',
        name: 'slip-gaji-guru',
        component: () => import('@/views/pages/guru/gaji.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['guru'],
        },
      },
    ],
  },
  {
    path: '/',
    component: () => import('@/layouts/default.vue'),
    children: [
      {
        path: 'dashboard',
        name: 'dashboard',
        component: () => import('@/pages/dashboard.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['admin', 'guru'],
        },
      },
      {
        path: 'account-settings',
        name: 'account-settings',
        component: () => import('@/pages/account-settings.vue'),
        meta: {
          requiresAuth: true,
          allowedRoles: ['guru', 'admin'],
        },
      },
    ],
  },
  // Route untuk halaman lain
  {
    path: '/',
    component: () => import('@/layouts/blank.vue'),
    children: [
      {
        path: 'login',
        name: 'login',
        component: () => import('@/pages/login.vue'),
      },
      {
        path: 'user-belum-aktif',
        name: 'user-belum-aktif',
        component: () => import('@/pages/userbelumaktif.vue'),
      },
      {
        path: '/:pathMatch(.*)*',
        component: () => import('@/pages/[...error].vue'),
      },
      {
        path: 'unauthorized',
        name: 'Unauthorized',
        component: () => import('@/pages/unauthorized.vue'),
      },
      {
        path: 'pendaftaran',
        name: 'Pendaftaran',
        component: () => import('@/pages/pendaftaran.vue'),
      },
    ],
  },
]

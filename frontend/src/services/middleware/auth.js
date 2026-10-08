import Cookies from 'js-cookie'

export default function authMiddleware(to, from, next) {
  const token = Cookies.get('auth_token') || null
  const userDataRaw = Cookies.get('user_data') || null

  let userRole = null

  // --- Parse user_data aman & anti-crash ---
  if (userDataRaw) {
    try {
      const parsed = JSON.parse(userDataRaw)
      if (parsed && typeof parsed === 'object') {
        userRole = parsed.role ?? null
      }
    } catch (err) {
      console.warn('Cookie user_data corrupt, menghapus cookie...')
      Cookies.remove('user_data')
      userRole = null
    }
  }

  const requiresAuth = !!to.meta.requiresAuth
  const allowedRoles = Array.isArray(to.meta.allowedRoles)
    ? to.meta.allowedRoles
    : []

  // --- Belum login tapi masuk route yang butuh auth ---
  if (requiresAuth && !token) {
    return next({
      path: '/login',
      query: { redirect: to.fullPath },
    })
  }

  // --- Sudah login tapi masuk /login ---
  if (to.path === '/login' && token) {
    return next('/dashboard')
  }

  // --- Cek role ---
  if (requiresAuth && allowedRoles.length > 0) {
    if (!userRole || !allowedRoles.includes(userRole)) {
      return next('/unauthorized')
    }
  }

  return next()
}

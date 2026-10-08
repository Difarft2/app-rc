export default function setupRouteGuard(router) {
  router.beforeEach((to, from, next) => {
    const token = Cookies.get('auth_token')
    const user = JSON.parse(localStorage.getItem('user'))

    if (to.meta.requiresAuth) {
      if (!token || !user) {
        return next({ name: 'Login' })
      }

      // Periksa role
      if (to.meta.allowedRoles) {
        const allowed = to.meta.allowedRoles.includes(user.role)
        if (!allowed) {
          return next({ name: 'Unauthorized' })
        }
      }
    }

    next()
  })
}

import { createRouter, createWebHistory } from 'vue-router'
import { routes } from './routes'
import authMiddleware from '@/services/middleware/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})
// Gunakan middleware global
router.beforeEach(authMiddleware)

export default router

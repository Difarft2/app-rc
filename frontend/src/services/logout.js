import axios from 'axios'
import { useRouter } from 'vue-router'
import { useToast } from 'vue-toast-notification'
import Cookies from 'js-cookie'

const API_URL = import.meta.env.VITE_API_URL

export function useLogout() {
  const router = useRouter()
  const toast = useToast()

  const clearAuthData = () => {
    Cookies.remove('auth_token')
    Cookies.remove('user_data')
    Cookies.remove('guru_data_diri')
    Cookies.remove('modePendaftaran')
    
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user_data')
  }

  const logout = async () => {
    const token = Cookies.get('auth_token')

    try {
      // Kalau ada token, hit API logout
      if (token) {
        await axios.post(
          `${API_URL}/logout`,
          {},
          {
            headers: {
              Authorization: `Bearer ${token}`,
            },
            withCredentials: true,
          }
        )
      }
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      // Tetap logout meskipun token tidak ada / request gagal
      clearAuthData()

      toast.success('Berhasil logout.')

      router.push('/login')
    }
  }

  return {
    logout,
  }
}

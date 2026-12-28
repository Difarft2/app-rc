import Swal from 'sweetalert2'

const NOMINATIM_URL = 'https://nominatim.openstreetmap.org/reverse'

const getAddressFromCoordsNominatim = async (lat, lon) => {
  const controller = new AbortController()
  const timeout = setTimeout(() => controller.abort(), 8000)

  try {
    const params = new URLSearchParams({
      format: 'jsonv2',
      lat: String(lat),
      lon: String(lon),
      zoom: '18',
      addressdetails: '1',
      'accept-language': 'id',
    })

    const response = await fetch(`${NOMINATIM_URL}?${params}`, {
      signal: controller.signal,
      headers: {
        Accept: 'application/json',
      },
    })

    if (!response.ok) {
      throw new Error(`Nominatim HTTP ${response.status}`)
    }

    const data = await response.json()

    if (!data?.address) {
      return 'Alamat tidak ditemukan'
    }

    const address = data.address

    const parts = [
      address.road,
      address.neighbourhood,
      address.village ||
        address.town ||
        address.city_district ||
        address.suburb,
      address.municipality,
      address.city || address.county,
      address.state,
    ].filter(Boolean)

    const uniqueParts = [...new Set(parts)]

    return uniqueParts.length > 0
      ? uniqueParts.join(', ')
      : data.display_name || 'Alamat tidak ditemukan'
  } catch (error) {
    if (error.name === 'AbortError') {
      console.warn('Reverse geocoding timeout')
    } else {
      console.warn('Reverse geocoding gagal:', error)
    }

    return 'Alamat tidak tersedia'
  } finally {
    clearTimeout(timeout)
  }
}

export const getCurrentCoordinates = async () => {
  Swal.fire({
    title: 'Mengambil lokasi...',
    text: 'Mohon tunggu sebentar',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading(),
  })

  const startTime = Date.now()

  return new Promise((resolve, reject) => {
    if (!navigator.geolocation) {
      Swal.close()
      reject(new Error('Geolocation tidak didukung browser.'))
      return
    }

    navigator.geolocation.getCurrentPosition(
      async position => {
        try {
          const elapsed = Date.now() - startTime
          const minDelay = 1500
          const waitTime = elapsed < minDelay
            ? minDelay - elapsed
            : 0

          await new Promise(resolve => setTimeout(resolve, waitTime))

          const latitude = position.coords.latitude
          const longitude = position.coords.longitude
          const accuracy = position.coords.accuracy

          console.log('Lokasi GPS:', {
            latitude,
            longitude,
            accuracy,
          })

          const address = await getAddressFromCoordsNominatim(
            latitude,
            longitude
          )

          Swal.close()

          resolve({
            latitude,
            longitude,
            accuracy,
            address,
          })
        } catch (error) {
          Swal.close()
          reject(error)
        }
      },
      error => {
        Swal.close()

        let message = 'Gagal mendapatkan lokasi.'

        switch (error.code) {
          case error.PERMISSION_DENIED:
            message = 'Izin lokasi ditolak. Silakan aktifkan izin lokasi.'
            break

          case error.POSITION_UNAVAILABLE:
            message = 'Lokasi tidak tersedia. Pastikan GPS aktif.'
            break

          case error.TIMEOUT:
            message = 'Pengambilan lokasi terlalu lama. Silakan coba lagi.'
            break
        }

        reject(new Error(message))
      },
      {
        enableHighAccuracy: true,
        timeout: 15000,
        maximumAge: 0,
      }
    )
  })
}

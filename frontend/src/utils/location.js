import Swal from 'sweetalert2';

const getAddressFromCoordsNominatim = async (lat, lon) => {
  try {
    const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1&accept-language=id`;
    const res = await fetch(url, {
      headers: {
        'User-Agent': 'apps/1.0',
      }
    });
    const data = await res.json();

    if (data && data.display_name) {
      return data.display_name;
    } else {
      return 'Alamat tidak ditemukan';
    }
  } catch (error) {
    console.error('Gagal mendapatkan alamat:', error);
    return 'Alamat tidak ditemukan';
  }
};

export const getCurrentCoordinates = async () => {
  Swal.fire({
    title: 'Mengambil lokasi...',
    text: 'Mohon tunggu sebentar',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading(),
  });

  const startTime = Date.now();

  return new Promise((resolve, reject) => {
    if (!navigator.geolocation) {
      Swal.close();
      return reject(new Error('Geolocation tidak didukung browser.'));
    }

    navigator.geolocation.getCurrentPosition(
      async position => {
        const elapsed = Date.now() - startTime;
        const minDelay = 1500; // Minimal 1,5 detik biar spinner sempat muncul
        const waitTime = elapsed < minDelay ? minDelay - elapsed : 0;

        setTimeout(async () => {
          Swal.close();

          const latitude = position.coords.latitude?.toFixed(6);
          const longitude = position.coords.longitude?.toFixed(6);
          const accuracy = position.coords.accuracy?.toFixed(2);

          // Ambil alamat dari Nominatim
          const address = await getAddressFromCoordsNominatim(latitude, longitude);

          resolve({ latitude, longitude, accuracy, address });
        }, waitTime);
      },
      error => {
        Swal.close();
        reject(new Error(error.message || 'Gagal mendapatkan lokasi.'));
      },
      {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0,
      }
    );
  });
};

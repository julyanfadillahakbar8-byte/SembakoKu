/**
 * API SERVICE CLIENT - SEMBAKOKU
 * Digunakan untuk menangani semua request fetch ke backend Laravel API.
 */

const API_BASE_URL = '/api';

async function apiFetch(endpoint, options = {}) {
  // Ambil token dari localStorage
  const token = localStorage.getItem('sembakoku_token');
  
  // Ambil atau buat guest session id
  let sessionId = localStorage.getItem('sembakoku_session_id');
  if (!sessionId) {
      sessionId = 'guest_' + Math.random().toString(36).substring(2) + Date.now().toString(36);
      localStorage.setItem('sembakoku_session_id', sessionId);
  }
  
  // Set default headers
  const headers = {
    'Accept': 'application/json',
    'X-Session-Id': sessionId,
    ...(options.headers || {})
  };

  // Jangan set Content-Type jika body berupa FormData (browser otomatis set Content-Type dengan boundary)
  if (!(options.body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
  }

  if (token) {
    headers['Authorization'] = `Bearer ${token}`;
  }

  headers['Accept-Language'] = localStorage.getItem('sembakoku_lang') || 'id';

  const fetchOptions = {
    ...options,
    headers
  };

  try {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, fetchOptions);
    const data = await response.json();

    if (!response.ok) {
      // Tangani unauthenticated (401)
      if (response.status === 401) {
        localStorage.removeItem('sembakoku_token');
        localStorage.removeItem('sembakoku_user');
        localStorage.removeItem('sembakoku_wishlist_count');
        localStorage.removeItem('sembakoku_notif_unread_count');
        window.location.href = '/login';
        return Promise.reject(new Error('Sesi berakhir. Silakan login kembali.'));
      }
      
      // Kembalikan error response dari Laravel API
      const errorMsg = data.message || 'Terjadi kesalahan pada server.';
      return Promise.reject({ status: response.status, message: errorMsg, errors: data.errors });
    }

    return data;
  } catch (error) {
    if (error.status) {
      return Promise.reject(error);
    }
    console.error('API Fetch Error:', error);
    return Promise.reject({ status: 500, message: 'Gagal menghubungi server. Periksa koneksi internet Anda.' });
  }
}

// Helper untuk logout
async function apiLogout() {
  try {
    await apiFetch('/logout', { method: 'POST' });
  } catch(e) {
    // Ignore error on logout
  } finally {
    localStorage.removeItem('sembakoku_token');
    localStorage.removeItem('sembakoku_user');
    localStorage.removeItem('sembakoku_wishlist_count');
    localStorage.removeItem('sembakoku_cart_count');
    localStorage.removeItem('sembakoku_notif_unread_count');
    window.location.href = '/login';
  }
}

window.apiFetch = apiFetch;
window.apiLogout = apiLogout;

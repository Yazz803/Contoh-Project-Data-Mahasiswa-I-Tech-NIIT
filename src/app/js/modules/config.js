/**
 * Modul Konfigurasi & State Global
 * ---------------------------------
 * Menyimpan daftar peminatan resmi per program studi, state filter/paginasi
 * aplikasi, serta helper untuk membaca CSRF token dari tag <meta>.
 */

export const PEMINATAN_MAP = {
    'Teknik Informatika': ['Networking', 'Mobile Application'],
    'Sistem Informasi': ['Enterprise Information System', 'Multimedia'],
};

export const state = {
    page: 1,
    perPage: 10,
    search: '',
    program_studi: '',
    jenis_kelas: '',
    angkatan: '',
    status: '',
    sort_by: '',
    sort_dir: '',
    deleteTargetId: null,
    searchTimer: null,
};

export function getCsrfToken() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    return csrfMeta ? csrfMeta.getAttribute('content') || '' : '';
}

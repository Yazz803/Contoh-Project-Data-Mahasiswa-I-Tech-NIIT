/**
 * Modul Utilitas Antarmuka (UI)
 * ----------------------------
 * Kumpulan fungsi bantu kecil yang dipakai ulang di berbagai modul:
 * proteksi XSS (escapeHtml), notifikasi toast, kontrol modal, dan badge status.
 */

export function escapeHtml(value) {
    const str = String(value ?? '');
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

export function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3500);
}

export function openModal(modalId) {
    const el = document.getElementById(modalId);
    if (el) el.classList.add('open');
}

export function closeModal(modalId) {
    const el = document.getElementById(modalId);
    if (el) el.classList.remove('open');
}

export function getStatusBadgeClass(status) {
    switch (status) {
        case 'Aktif':
            return 'badge-aktif';
        case 'Cuti':
            return 'badge-cuti';
        case 'Lulus':
            return 'badge-lulus';
        default:
            return 'badge-nonaktif';
    }
}

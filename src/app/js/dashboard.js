/**
 * Entry Point Dashboard JavaScript (ES Module)
 * ---------------------------------------------
 * Menghubungkan seluruh modul (config, utils, api, table, modal)
 * dan memasang event listener untuk interaksi pengguna di halaman dashboard.
 */

import { state } from './modules/config.js';
import { showToast, closeModal } from './modules/utils.js';
import {
    fetchMahasiswaList,
    saveMahasiswa,
    deleteMahasiswa,
    buildExportUrl,
} from './modules/api.js';
import {
    renderStats,
    renderAngkatanOptions,
    renderTable,
    updateSortIndicators,
} from './modules/table.js';
import {
    updatePeminatanOptions,
    openAddModal,
    openEditModal,
    openDetailModal,
    openDeleteModal,
} from './modules/modal.js';

// Elemen DOM utama
const tbody = document.getElementById('mahasiswaTableBody');
const searchInput = document.getElementById('searchInput');
const filterProdi = document.getElementById('filterProdi');
const filterKelas = document.getElementById('filterKelas');
const filterAngkatan = document.getElementById('filterAngkatan');
const filterStatus = document.getElementById('filterStatus');
const prevPageBtn = document.getElementById('prevPageBtn');
const nextPageBtn = document.getElementById('nextPageBtn');
const paginationInfo = document.getElementById('paginationInfo');
const pageIndicator = document.getElementById('pageIndicator');

const mahasiswaForm = document.getElementById('mahasiswaForm');
const formErrorBox = document.getElementById('formErrorBox');
const mhsProdi = document.getElementById('mhsProdi');
const mhsPeminatan = document.getElementById('mhsPeminatan');
const saveMhsBtn = document.getElementById('saveMhsBtn');

/**
 * Memuat ulang statistik, opsi angkatan, dan tabel mahasiswa dari API.
 */
async function loadMahasiswa() {
    try {
        const json = await fetchMahasiswaList();
        if (!json) return;

        if (!json.success) {
            showToast(json.message || 'Gagal memuat data mahasiswa.', 'error');
            return;
        }

        renderStats(json.stats);
        renderAngkatanOptions(json.angkatan_options, filterAngkatan);
        renderTable(json.data, json.pagination, {
            tbody,
            paginationInfo,
            pageIndicator,
            prevPageBtn,
            nextPageBtn,
        });
    } catch (err) {
        showToast('Koneksi bermasalah. Gagal memuat data mahasiswa.', 'error');
    }
}

// 1. Filter, Pencarian, & Paginasi
mhsProdi.addEventListener('change', () => {
    updatePeminatanOptions(mhsProdi.value);
});

searchInput.addEventListener('input', () => {
    clearTimeout(state.searchTimer);
    state.searchTimer = setTimeout(() => {
        state.search = searchInput.value.trim();
        state.page = 1;
        loadMahasiswa();
    }, 300);
});

[filterProdi, filterKelas, filterAngkatan, filterStatus].forEach((selectEl) => {
    selectEl.addEventListener('change', () => {
        state.program_studi = filterProdi.value;
        state.jenis_kelas = filterKelas.value;
        state.angkatan = filterAngkatan.value;
        state.status = filterStatus.value;
        state.page = 1;
        loadMahasiswa();
    });
});

prevPageBtn.addEventListener('click', () => {
    if (state.page > 1) {
        state.page -= 1;
        loadMahasiswa();
    }
});

nextPageBtn.addEventListener('click', () => {
    state.page += 1;
    loadMahasiswa();
});

// 2. Tombol Aksi Toolbar & Sorting Tabel
document.getElementById('addMahasiswaBtn').addEventListener('click', openAddModal);
document.getElementById('exportCsvBtn').addEventListener('click', () => {
    window.location.href = buildExportUrl();
});

const sortButtons = document.querySelectorAll('.th-sort-btn[data-sort]');
sortButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const col = btn.getAttribute('data-sort') || '';
        if (!col) return;

        if (state.sort_by === col) {
            state.sort_dir = state.sort_dir === 'asc' ? 'desc' : 'asc';
        } else {
            state.sort_by = col;
            state.sort_dir = 'asc';
        }
        state.page = 1;
        updateSortIndicators(sortButtons);
        loadMahasiswa();
    });
});

// 3. Navigasi Sidebar & Menu Mobile
const mahasiswaView = document.getElementById('mahasiswaView');
const profileView = document.getElementById('profileView');
const navDashboardBtn = document.getElementById('navDashboardBtn');
const navProfileBtn = document.getElementById('navProfileBtn');
const topbarTitle = document.querySelector('.topbar-title');
const sidebar = document.getElementById('sidebar');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

function switchView(viewName) {
    if (!mahasiswaView || !profileView) return;
    const isProfile = viewName === 'profile';

    mahasiswaView.style.display = isProfile ? 'none' : 'grid';
    profileView.style.display = isProfile ? 'block' : 'none';
    if (navDashboardBtn) navDashboardBtn.classList.toggle('active', !isProfile);
    if (navProfileBtn) navProfileBtn.classList.toggle('active', isProfile);
    if (topbarTitle) {
        topbarTitle.textContent = isProfile ? 'Profile Admin' : 'Dashboard Data Mahasiswa';
    }
    if (sidebar && sidebar.classList.contains('open')) {
        sidebar.classList.remove('open');
    }
}

if (navDashboardBtn) navDashboardBtn.addEventListener('click', () => switchView('mahasiswa'));
if (navProfileBtn) navProfileBtn.addEventListener('click', () => switchView('profile'));
if (mobileMenuBtn && sidebar) {
    mobileMenuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
}

// 4. Modal, Aksi Baris Tabel, Submit Form, & Hapus Data
document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
        closeModal(btn.getAttribute('data-close-modal'));
    });
});

tbody.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;

    const action = btn.getAttribute('data-action');
    const id = Number(btn.getAttribute('data-id'));
    if (action === 'detail') openDetailModal(id);
    if (action === 'edit') openEditModal(id);
    if (action === 'delete') openDeleteModal(id, btn.getAttribute('data-nama') || '');
});

mahasiswaForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    formErrorBox.style.display = 'none';
    saveMhsBtn.disabled = true;

    const idVal = document.getElementById('mhsId').value;
    const isEdit = idVal !== '';
    const payload = {
        id: isEdit ? Number(idVal) : undefined,
        nim: document.getElementById('mhsNim').value.trim(),
        nama_lengkap: document.getElementById('mhsNama').value.trim(),
        email: document.getElementById('mhsEmail').value.trim(),
        no_hp: document.getElementById('mhsNoHp').value.trim(),
        jenis_kelamin: document.getElementById('mhsJk').value,
        angkatan: Number(document.getElementById('mhsAngkatan').value),
        program_studi: mhsProdi.value,
        peminatan: mhsPeminatan.value,
        jenis_kelas: document.getElementById('mhsKelas').value,
        status: document.getElementById('mhsStatus').value,
        alamat: document.getElementById('mhsAlamat').value.trim(),
    };

    try {
        const json = await saveMahasiswa(payload, isEdit);
        if (!json.success) {
            const detailErr = json.errors ? Object.values(json.errors).join(' ') : '';
            formErrorBox.textContent = detailErr || json.message || 'Gagal menyimpan data.';
            formErrorBox.style.display = 'block';
            return;
        }

        closeModal('formModal');
        showToast(json.message || 'Data berhasil disimpan.', 'success');
        loadMahasiswa();
    } catch (err) {
        formErrorBox.textContent = 'Koneksi bermasalah. Data belum tersimpan.';
        formErrorBox.style.display = 'block';
    } finally {
        saveMhsBtn.disabled = false;
    }
});

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    if (!state.deleteTargetId) return;

    try {
        const json = await deleteMahasiswa(state.deleteTargetId);
        closeModal('deleteModal');
        if (!json.success) {
            showToast(json.message || 'Gagal menghapus data.', 'error');
            return;
        }

        showToast(json.message || 'Data mahasiswa dihapus.', 'success');
        loadMahasiswa();
    } catch (err) {
        showToast('Koneksi bermasalah. Data belum terhapus.', 'error');
    } finally {
        state.deleteTargetId = null;
    }
});

// 5. Inisialisasi Awal
updatePeminatanOptions(mhsProdi.value);
loadMahasiswa();

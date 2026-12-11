/**
 * Modul Modal Mahasiswa (Tambah, Ubah, Detail, Hapus)
 * ----------------------------------------------------
 * Mengatur pengisian form modal, dropdown peminatan dinamis sesuai prodi,
 * tampilan detail mahasiswa, dan dialog konfirmasi hapus.
 */

import { PEMINATAN_MAP, state } from './config.js';
import { escapeHtml, showToast, openModal, getStatusBadgeClass } from './utils.js';
import { fetchMahasiswaDetail } from './api.js';

export function updatePeminatanOptions(prodi, selectedValue = '') {
    const mhsPeminatan = document.getElementById('mhsPeminatan');
    const options = PEMINATAN_MAP[prodi] || [];
    mhsPeminatan.innerHTML = '';

    options.forEach((opt) => {
        const optionEl = document.createElement('option');
        optionEl.value = opt;
        optionEl.textContent = opt;
        if (opt === selectedValue) {
            optionEl.selected = true;
        }
        mhsPeminatan.appendChild(optionEl);
    });
}

export function openAddModal() {
    const mahasiswaForm = document.getElementById('mahasiswaForm');
    const formErrorBox = document.getElementById('formErrorBox');
    const formModalTitle = document.getElementById('formModalTitle');
    const mhsProdi = document.getElementById('mhsProdi');

    mahasiswaForm.reset();
    document.getElementById('mhsId').value = '';
    document.getElementById('mhsAngkatan').value = '2025';
    formErrorBox.style.display = 'none';
    formModalTitle.textContent = 'Tambah Mahasiswa';
    updatePeminatanOptions(mhsProdi.value);
    openModal('formModal');
}

export async function openEditModal(id) {
    const formErrorBox = document.getElementById('formErrorBox');
    const formModalTitle = document.getElementById('formModalTitle');
    const mhsProdi = document.getElementById('mhsProdi');

    try {
        const json = await fetchMahasiswaDetail(id);
        if (!json.success || !json.data) {
            showToast(json.message || 'Data tidak ditemukan.', 'error');
            return;
        }

        const d = json.data;
        document.getElementById('mhsId').value = String(d.id);
        document.getElementById('mhsNim').value = d.nim || '';
        document.getElementById('mhsNama').value = d.nama_lengkap || '';
        document.getElementById('mhsEmail').value = d.email || '';
        document.getElementById('mhsNoHp').value = d.no_hp || '';
        document.getElementById('mhsJk').value = d.jenis_kelamin || 'L';
        document.getElementById('mhsAngkatan').value = String(d.angkatan || 2025);
        mhsProdi.value = d.program_studi || 'Teknik Informatika';
        updatePeminatanOptions(mhsProdi.value, d.peminatan || '');
        document.getElementById('mhsKelas').value = d.jenis_kelas || 'Reguler/Hybrid';
        document.getElementById('mhsStatus').value = d.status || 'Aktif';
        document.getElementById('mhsAlamat').value = d.alamat || '';

        formErrorBox.style.display = 'none';
        formModalTitle.textContent = 'Ubah Data Mahasiswa';
        openModal('formModal');
    } catch (err) {
        showToast('Gagal mengambil data mahasiswa.', 'error');
    }
}

export async function openDetailModal(id) {
    try {
        const json = await fetchMahasiswaDetail(id);
        if (!json.success || !json.data) {
            showToast(json.message || 'Data tidak ditemukan.', 'error');
            return;
        }

        const d = json.data;
        const jkText = d.jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki';
        document.getElementById('detailModalBody').innerHTML = `
            <div class="detail-list">
                <div class="detail-label">NIM</div><div><span class="nim-code">${escapeHtml(d.nim)}</span></div>
                <div class="detail-label">Nama Lengkap</div><div>${escapeHtml(d.nama_lengkap)}</div>
                <div class="detail-label">Email</div><div>${escapeHtml(d.email)}</div>
                <div class="detail-label">No. HP</div><div>${escapeHtml(d.no_hp)}</div>
                <div class="detail-label">Jenis Kelamin</div><div>${jkText}</div>
                <div class="detail-label">Program Studi</div><div>${escapeHtml(d.program_studi)}</div>
                <div class="detail-label">Peminatan</div><div>${escapeHtml(d.peminatan)}</div>
                <div class="detail-label">Jenis Kelas</div><div>${escapeHtml(d.jenis_kelas)}</div>
                <div class="detail-label">Angkatan</div><div>${escapeHtml(d.angkatan)}</div>
                <div class="detail-label">Status</div><div><span class="badge ${getStatusBadgeClass(d.status)}">${escapeHtml(d.status)}</span></div>
                <div class="detail-label">Alamat</div><div>${escapeHtml(d.alamat || '-')}</div>
            </div>
        `;
        openModal('detailModal');
    } catch (err) {
        showToast('Gagal memuat detail mahasiswa.', 'error');
    }
}

export function openDeleteModal(id, nama) {
    state.deleteTargetId = id;
    document.getElementById('deleteConfirmText').textContent =
        `Hapus data "${nama}"? Data yang sudah dihapus tidak bisa dikembalikan.`;
    openModal('deleteModal');
}

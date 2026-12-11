/**
 * Modul Render Statistik, Filter Angkatan, & Tabel Mahasiswa
 * ----------------------------------------------------------
 * Bertanggung jawab menampilkan data JSON dari API ke dalam kartu statistik,
 * dropdown filter angkatan, baris tabel mahasiswa, paginasi, dan indikator sort.
 */

import { state } from './config.js';
import { escapeHtml, getStatusBadgeClass } from './utils.js';
import { updateCharts } from './charts.js';

export function renderStats(stats) {
    if (!stats) return;
    const total = stats.total || 0;

    document.getElementById('statTotal').textContent = String(total);
    document.getElementById('statAktif').textContent = String(stats.aktif || 0);
    document.getElementById('statCuti').textContent = String(stats.cuti || 0);
    document.getElementById('statLulus').textContent = String(stats.lulus || 0);

    const ti = stats.by_prodi?.['Teknik Informatika'] || 0;
    const si = stats.by_prodi?.['Sistem Informasi'] || 0;
    const tiPct = total > 0 ? Math.round((ti / total) * 100) : 0;
    const siPct = total > 0 ? Math.round((si / total) * 100) : 0;

    document.getElementById('prodiTiCount').textContent = `${ti} (${tiPct}%)`;
    document.getElementById('prodiSiCount').textContent = `${si} (${siPct}%)`;

    const reg = stats.by_kelas?.['Reguler/Hybrid'] || 0;
    const kar = stats.by_kelas?.['Karyawan'] || 0;
    const regPct = total > 0 ? Math.round((reg / total) * 100) : 0;
    const karPct = total > 0 ? Math.round((kar / total) * 100) : 0;

    document.getElementById('kelasRegCount').textContent = `${reg} (${regPct}%)`;
    document.getElementById('kelasKarCount').textContent = `${kar} (${karPct}%)`;

    updateCharts(ti, si, reg, kar);
}

export function renderAngkatanOptions(options, filterAngkatan) {
    if (!Array.isArray(options) || !filterAngkatan) return;

    const currentVal = filterAngkatan.value;
    filterAngkatan.innerHTML = '<option value="">Semua Angkatan</option>';

    options.forEach((year) => {
        const opt = document.createElement('option');
        opt.value = String(year);
        opt.textContent = String(year);
        if (String(year) === currentVal) {
            opt.selected = true;
        }
        filterAngkatan.appendChild(opt);
    });
}

export function renderTable(rows, pagination, elements) {
    const { tbody, paginationInfo, pageIndicator, prevPageBtn, nextPageBtn } = elements;

    if (!Array.isArray(rows) || rows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="empty-state">Tidak ada data yang cocok dengan pencarian atau filter ini.</td></tr>';
    } else {
        tbody.innerHTML = rows.map((row) => `
            <tr>
                <td><span class="nim-code">${escapeHtml(row.nim)}</span></td>
                <td>
                    <div class="student-name">${escapeHtml(row.nama_lengkap)}</div>
                    <div class="student-email">${escapeHtml(row.email)}</div>
                </td>
                <td>
                    <div>${escapeHtml(row.program_studi)}</div>
                    <div class="student-email">${escapeHtml(row.peminatan)}</div>
                </td>
                <td>${escapeHtml(row.jenis_kelas)}</td>
                <td>${escapeHtml(row.angkatan)}</td>
                <td><span class="badge ${getStatusBadgeClass(row.status)}">${escapeHtml(row.status)}</span></td>
                <td>
                    <div class="row-actions">
                        <button type="button" class="btn-icon btn-icon--view" data-action="detail" data-id="${Number(row.id)}" title="Lihat Detail" aria-label="Lihat detail ${escapeHtml(row.nama_lengkap)}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                        <button type="button" class="btn-icon btn-icon--edit" data-action="edit" data-id="${Number(row.id)}" title="Ubah Data" aria-label="Ubah data ${escapeHtml(row.nama_lengkap)}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button type="button" class="btn-icon btn-icon--delete" data-action="delete" data-id="${Number(row.id)}" data-nama="${escapeHtml(row.nama_lengkap)}" title="Hapus Data" aria-label="Hapus data ${escapeHtml(row.nama_lengkap)}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    const total = pagination?.total ?? 0;
    const page = pagination?.page ?? 1;
    const totalPages = pagination?.total_pages ?? 1;
    state.page = page;

    paginationInfo.textContent = total === 0
        ? 'Belum ada data'
        : `Menampilkan ${rows.length} dari ${total} mahasiswa`;
    pageIndicator.textContent = `Halaman ${page} dari ${totalPages}`;
    prevPageBtn.disabled = page <= 1;
    nextPageBtn.disabled = page >= totalPages;
}

export function updateSortIndicators(sortButtons) {
    sortButtons.forEach((btn) => {
        const col = btn.getAttribute('data-sort');
        const th = btn.closest('th');
        const isActive = state.sort_by === col;
        btn.classList.toggle('is-asc', isActive && state.sort_dir === 'asc');
        btn.classList.toggle('is-desc', isActive && state.sort_dir === 'desc');
        if (th) {
            th.setAttribute(
                'aria-sort',
                isActive ? (state.sort_dir === 'desc' ? 'descending' : 'ascending') : 'none'
            );
        }
    });
}

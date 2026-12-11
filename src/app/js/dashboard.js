(function () {
    'use strict';

    const PEMINATAN_MAP = {
        'Teknik Informatika': ['Networking', 'Mobile Application'],
        'Sistem Informasi': ['Enterprise Information System', 'Multimedia'],
    };

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    const state = {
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

    let prodiChartInstance = null;
    let kelasChartInstance = null;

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
    const formModalTitle = document.getElementById('formModalTitle');
    const mhsProdi = document.getElementById('mhsProdi');
    const mhsPeminatan = document.getElementById('mhsPeminatan');
    const saveMhsBtn = document.getElementById('saveMhsBtn');

    function escapeHtml(value) {
        const str = String(value ?? '');
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showToast(message, type = 'success') {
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

    function openModal(modalId) {
        const el = document.getElementById(modalId);
        if (el) el.classList.add('open');
    }

    function closeModal(modalId) {
        const el = document.getElementById(modalId);
        if (el) el.classList.remove('open');
    }

    function updatePeminatanOptions(prodi, selectedValue = '') {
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

    function buildQueryParams() {
        const params = new URLSearchParams();
        params.set('page', String(state.page));
        params.set('per_page', String(state.perPage));
        if (state.search) params.set('search', state.search);
        if (state.program_studi) params.set('program_studi', state.program_studi);
        if (state.jenis_kelas) params.set('jenis_kelas', state.jenis_kelas);
        if (state.angkatan) params.set('angkatan', state.angkatan);
        if (state.status) params.set('status', state.status);
        if (state.sort_by) {
            params.set('sort_by', state.sort_by);
            params.set('sort_dir', state.sort_dir || 'asc');
        }
        return params;
    }

    function updateCharts(ti, si, reg, kar) {
        if (typeof Chart === 'undefined') return;

        const prodiCanvas = document.getElementById('prodiChart');
        if (prodiCanvas) {
            if (prodiChartInstance) {
                prodiChartInstance.data.datasets[0].data = [ti, si];
                prodiChartInstance.update();
            } else {
                prodiChartInstance = new Chart(prodiCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['S1 Teknik Informatika', 'S1 Sistem Informasi'],
                        datasets: [{
                            data: [ti, si],
                            backgroundColor: ['#2563eb', '#60a5fa'],
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 4,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                padding: 10,
                                cornerRadius: 8,
                            },
                        },
                    },
                });
            }
        }

        const kelasCanvas = document.getElementById('kelasChart');
        if (kelasCanvas) {
            if (kelasChartInstance) {
                kelasChartInstance.data.datasets[0].data = [reg, kar];
                kelasChartInstance.update();
            } else {
                kelasChartInstance = new Chart(kelasCanvas, {
                    type: 'bar',
                    data: {
                        labels: ['Reguler / Hybrid', 'Karyawan'],
                        datasets: [{
                            label: 'Jumlah Mahasiswa',
                            data: [reg, kar],
                            backgroundColor: ['#2563eb', '#8b5cf6'],
                            borderRadius: 8,
                            borderSkipped: false,
                            maxBarThickness: 56,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                padding: 10,
                                cornerRadius: 8,
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                                ticks: {
                                    color: '#64748b',
                                    font: { size: 12, weight: '600' },
                                },
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: '#eef2f7' },
                                ticks: {
                                    precision: 0,
                                    color: '#64748b',
                                    font: { size: 11 },
                                },
                            },
                        },
                    },
                });
            }
        }
    }

    function renderStats(stats) {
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

    function renderAngkatanOptions(options) {
        if (!Array.isArray(options)) return;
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

    function getStatusBadgeClass(status) {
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

    function renderTable(rows, pagination) {
        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-state">Tidak ada data mahasiswa yang sesuai dengan filter.</td></tr>';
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
            ? 'Menampilkan 0 data'
            : `Menampilkan ${rows.length} dari ${total} data mahasiswa`;
        pageIndicator.textContent = `Halaman ${page} dari ${totalPages}`;
        prevPageBtn.disabled = page <= 1;
        nextPageBtn.disabled = page >= totalPages;
    }

    async function loadMahasiswa() {
        try {
            const params = buildQueryParams();
            const res = await fetch(`api/mahasiswa.php?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });

            if (res.status === 401) {
                window.location.href = 'login.php';
                return;
            }

            const json = await res.json();
            if (!json.success) {
                showToast(json.message || 'Gagal memuat data mahasiswa.', 'error');
                return;
            }

            renderStats(json.stats);
            renderAngkatanOptions(json.angkatan_options);
            renderTable(json.data, json.pagination);
        } catch (err) {
            showToast('Terjadi gangguan jaringan saat memuat data.', 'error');
        }
    }

    function openAddModal() {
        mahasiswaForm.reset();
        document.getElementById('mhsId').value = '';
        document.getElementById('mhsAngkatan').value = '2025';
        formErrorBox.style.display = 'none';
        formModalTitle.textContent = 'Tambah Mahasiswa';
        updatePeminatanOptions(mhsProdi.value);
        openModal('formModal');
    }

    async function openEditModal(id) {
        try {
            const res = await fetch(`api/mahasiswa.php?action=detail&id=${id}`);
            const json = await res.json();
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

    async function openDetailModal(id) {
        try {
            const res = await fetch(`api/mahasiswa.php?action=detail&id=${id}`);
            const json = await res.json();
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

    function openDeleteModal(id, nama) {
        state.deleteTargetId = id;
        document.getElementById('deleteConfirmText').textContent =
            `Apakah Anda yakin ingin menghapus data mahasiswa "${nama}"? Tindakan ini tidak dapat dibatalkan.`;
        openModal('deleteModal');
    }

    function exportCsv() {
        const params = buildQueryParams();
        params.delete('page');
        params.delete('per_page');
        params.set('action', 'export');
        window.location.href = `api/mahasiswa.php?${params.toString()}`;
    }

    // Event Listeners
    mhsProdi.addEventListener('change', function () {
        updatePeminatanOptions(this.value);
    });

    searchInput.addEventListener('input', function () {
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

    document.getElementById('addMahasiswaBtn').addEventListener('click', openAddModal);
    document.getElementById('exportCsvBtn').addEventListener('click', exportCsv);

    const sortButtons = document.querySelectorAll('.th-sort-btn[data-sort]');
    function updateSortIndicators() {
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
            updateSortIndicators();
            loadMahasiswa();
        });
    });

    const mahasiswaView = document.getElementById('mahasiswaView');
    const profileView = document.getElementById('profileView');
    const navDashboardBtn = document.getElementById('navDashboardBtn');
    const navProfileBtn = document.getElementById('navProfileBtn');
    const topbarTitle = document.querySelector('.topbar-title');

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

    if (navDashboardBtn) {
        navDashboardBtn.addEventListener('click', () => switchView('mahasiswa'));
    }
    if (navProfileBtn) {
        navProfileBtn.addEventListener('click', () => switchView('profile'));
    }

    const sidebar = document.getElementById('sidebar');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    if (mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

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
            const res = await fetch('api/mahasiswa.php', {
                method: isEdit ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                body: JSON.stringify(payload),
            });

            const json = await res.json();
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
            formErrorBox.textContent = 'Terjadi kesalahan jaringan saat menyimpan data.';
            formErrorBox.style.display = 'block';
        } finally {
            saveMhsBtn.disabled = false;
        }
    });

    document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
        if (!state.deleteTargetId) return;

        try {
            const res = await fetch('api/mahasiswa.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                body: JSON.stringify({ id: state.deleteTargetId }),
            });

            const json = await res.json();
            closeModal('deleteModal');
            if (!json.success) {
                showToast(json.message || 'Gagal menghapus data.', 'error');
                return;
            }

            showToast(json.message || 'Data mahasiswa dihapus.', 'success');
            loadMahasiswa();
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat menghapus data.', 'error');
        } finally {
            state.deleteTargetId = null;
        }
    });

    // Inisialisasi awal
    updatePeminatanOptions(mhsProdi.value);
    loadMahasiswa();
})();

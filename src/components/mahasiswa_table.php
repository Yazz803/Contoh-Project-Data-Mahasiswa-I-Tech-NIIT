<!-- Panel Tabel Data Mahasiswa (Toolbar Filter, Tabel, Paginasi) -->
<section class="table-panel" aria-label="Daftar Data Mahasiswa">
    <div class="table-toolbar">
        <div class="table-toolbar-top">
            <h2 class="table-toolbar-title">Daftar Mahasiswa</h2>
            <div class="toolbar-actions">
                <button type="button" class="btn btn-secondary" id="exportCsvBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    <span>Ekspor CSV</span>
                </button>
                <button type="button" class="btn btn-primary" id="addMahasiswaBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Tambah Mahasiswa</span>
                </button>
            </div>
        </div>

        <div class="toolbar-filters">
            <div class="search-input-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="text"
                    id="searchInput"
                    class="search-input"
                    placeholder="Cari NIM, nama, atau email..."
                    aria-label="Cari mahasiswa"
                >
            </div>
            <select id="filterProdi" aria-label="Filter Program Studi">
                <option value="">Semua Prodi</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
            </select>
            <select id="filterKelas" aria-label="Filter Jenis Kelas">
                <option value="">Semua Kelas</option>
                <option value="Reguler/Hybrid">Reguler/Hybrid</option>
                <option value="Karyawan">Karyawan</option>
            </select>
            <select id="filterAngkatan" aria-label="Filter Angkatan">
                <option value="">Semua Angkatan</option>
            </select>
            <select id="filterStatus" aria-label="Filter Status">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Cuti">Cuti</option>
                <option value="Lulus">Lulus</option>
                <option value="Non-Aktif">Non-Aktif</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th aria-sort="none">
                        <button type="button" class="th-sort-btn" data-sort="nim">
                            <span>NIM</span>
                            <svg class="sort-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="sort-up" d="M8 9l4-4 4 4"/>
                                <path class="sort-down" d="M8 15l4 4 4-4"/>
                            </svg>
                        </button>
                    </th>
                    <th aria-sort="none">
                        <button type="button" class="th-sort-btn" data-sort="nama_lengkap">
                            <span>Nama Mahasiswa</span>
                            <svg class="sort-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="sort-up" d="M8 9l4-4 4 4"/>
                                <path class="sort-down" d="M8 15l4 4 4-4"/>
                            </svg>
                        </button>
                    </th>
                    <th aria-sort="none">
                        <button type="button" class="th-sort-btn" data-sort="program_studi">
                            <span>Program Studi &amp; Peminatan</span>
                            <svg class="sort-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="sort-up" d="M8 9l4-4 4 4"/>
                                <path class="sort-down" d="M8 15l4 4 4-4"/>
                            </svg>
                        </button>
                    </th>
                    <th aria-sort="none">
                        <button type="button" class="th-sort-btn" data-sort="jenis_kelas">
                            <span>Kelas</span>
                            <svg class="sort-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="sort-up" d="M8 9l4-4 4 4"/>
                                <path class="sort-down" d="M8 15l4 4 4-4"/>
                            </svg>
                        </button>
                    </th>
                    <th aria-sort="none">
                        <button type="button" class="th-sort-btn" data-sort="angkatan">
                            <span>Angkatan</span>
                            <svg class="sort-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="sort-up" d="M8 9l4-4 4 4"/>
                                <path class="sort-down" d="M8 15l4 4 4-4"/>
                            </svg>
                        </button>
                    </th>
                    <th aria-sort="none">
                        <button type="button" class="th-sort-btn" data-sort="status">
                            <span>Status</span>
                            <svg class="sort-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="sort-up" d="M8 9l4-4 4 4"/>
                                <path class="sort-down" d="M8 15l4 4 4-4"/>
                            </svg>
                        </button>
                    </th>
                    <th class="th-actions">Aksi</th>
                </tr>
            </thead>
            <tbody id="mahasiswaTableBody">
                <tr>
                    <td colspan="7" class="empty-state">Sedang memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div id="paginationInfo">Belum ada data</div>
        <div class="pagination-controls">
            <button type="button" class="btn btn-secondary btn-sm" id="prevPageBtn" disabled>Sebelumnya</button>
            <span id="pageIndicator">Halaman 1 dari 1</span>
            <button type="button" class="btn btn-secondary btn-sm" id="nextPageBtn" disabled>Berikutnya</button>
        </div>
    </div>
</section>

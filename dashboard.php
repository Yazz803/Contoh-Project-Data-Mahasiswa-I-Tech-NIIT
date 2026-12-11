<?php
declare(strict_types=1);

require_once __DIR__ . '/src/utils/db.php';
require_once __DIR__ . '/src/utils/auth.php';

requireAdminAuth(false);
$csrfToken = getCsrfToken();

$adminProfile = [
    'nama_lengkap' => (string) ($_SESSION['admin_nama'] ?? 'Administrator'),
    'username' => (string) ($_SESSION['admin_username'] ?? '-'),
    'email' => (string) ($_SESSION['admin_email'] ?? '-'),
    'role' => (string) ($_SESSION['admin_role'] ?? 'admin'),
    'last_login' => '-',
    'created_at' => '-',
];

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT nama_lengkap, username, email, role, last_login, created_at FROM admins WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) ($_SESSION['admin_id'] ?? 0)]);
    $row = $stmt->fetch();
    if (is_array($row)) {
        $adminProfile = [
            'nama_lengkap' => (string) $row['nama_lengkap'],
            'username' => (string) $row['username'],
            'email' => (string) $row['email'],
            'role' => (string) $row['role'],
            'last_login' => $row['last_login'] ? (string) $row['last_login'] : 'Baru pertama kali login',
            'created_at' => (string) $row['created_at'],
        ];
    }
} catch (Throwable $e) {
    // Fallback menggunakan data session jika query profil gagal
}

$avatarInitial = strtoupper(mb_substr($adminProfile['nama_lengkap'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <title>Dashboard Admin — STTI NIIT I-Tech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="src/app/css/style.css">
</head>
<body>
    <div class="app-layout">
        <?php require __DIR__ . '/src/components/sidebar.php'; ?>

        <div class="main-area">
            <?php require __DIR__ . '/src/components/topbar.php'; ?>

            <main class="content-wrap">
                <div id="mahasiswaView" style="display: grid; gap: 20px;">
                <!-- Banner Sambutan Operasional -->
                <section class="welcome-banner" aria-label="Sambutan Admin">
                    <div>
                        <h2 class="welcome-title">Selamat datang, <?php echo htmlspecialchars($adminProfile['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?>!</h2>
                        <p class="welcome-subtitle">Kelola data induk mahasiswa S1 Teknik Informatika dan S1 Sistem Informasi STTI NIIT I-Tech secara terpusat.</p>
                    </div>
                    <div class="welcome-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                        <span>BAAK &bull; STTI NIIT I-Tech</span>
                    </div>
                </section>

                <!-- Kartu Ringkasan Statistik -->
                <section class="stats-grid" aria-label="Ringkasan Statistik Mahasiswa">
                    <article class="stat-card stat-card--blue">
                        <div class="stat-head">
                            <div>
                                <div class="stat-label">Total Mahasiswa</div>
                                <div class="stat-value" id="statTotal">0</div>
                            </div>
                            <div class="stat-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-note">Seluruh data terdaftar</div>
                    </article>
                    <article class="stat-card stat-card--mint">
                        <div class="stat-head">
                            <div>
                                <div class="stat-label">Mahasiswa Aktif</div>
                                <div class="stat-value" id="statAktif">0</div>
                            </div>
                            <div class="stat-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-note">Mengikuti perkuliahan</div>
                    </article>
                    <article class="stat-card stat-card--amber">
                        <div class="stat-head">
                            <div>
                                <div class="stat-label">Mahasiswa Cuti</div>
                                <div class="stat-value" id="statCuti">0</div>
                            </div>
                            <div class="stat-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-note">Sedang cuti akademik</div>
                    </article>
                    <article class="stat-card stat-card--lavender">
                        <div class="stat-head">
                            <div>
                                <div class="stat-label">Alumni / Lulus</div>
                                <div class="stat-value" id="statLulus">0</div>
                            </div>
                            <div class="stat-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-note">Telah menyelesaikan studi</div>
                    </article>
                </section>

                <!-- Sebaran Program Studi & Jenis Kelas (Chart.js) -->
                <section class="breakdown-grid" aria-label="Sebaran Mahasiswa">
                    <article class="panel-card chart-card">
                        <div class="chart-card-head">
                            <h2 class="panel-title">Sebaran Program Studi</h2>
                            <span class="chart-subtitle">Persentase per Prodi</span>
                        </div>
                        <div class="chart-canvas-wrap chart-canvas-wrap--doughnut">
                            <canvas id="prodiChart" aria-label="Grafik Sebaran Program Studi"></canvas>
                        </div>
                        <div class="chart-legend-list">
                            <div class="chart-legend-item">
                                <span class="legend-dot legend-dot--cobalt" aria-hidden="true"></span>
                                <span class="legend-label">S1 Teknik Informatika</span>
                                <strong class="legend-value" id="prodiTiCount">0 (0%)</strong>
                            </div>
                            <div class="chart-legend-item">
                                <span class="legend-dot legend-dot--sky" aria-hidden="true"></span>
                                <span class="legend-label">S1 Sistem Informasi</span>
                                <strong class="legend-value" id="prodiSiCount">0 (0%)</strong>
                            </div>
                        </div>
                    </article>

                    <article class="panel-card chart-card">
                        <div class="chart-card-head">
                            <h2 class="panel-title">Sebaran Jenis Kelas</h2>
                            <span class="chart-subtitle">Perbandingan Jumlah Mahasiswa</span>
                        </div>
                        <div class="chart-canvas-wrap">
                            <canvas id="kelasChart" aria-label="Grafik Sebaran Jenis Kelas"></canvas>
                        </div>
                        <div class="chart-legend-list">
                            <div class="chart-legend-item">
                                <span class="legend-dot legend-dot--cobalt" aria-hidden="true"></span>
                                <span class="legend-label">Kelas Reguler / Hybrid</span>
                                <strong class="legend-value" id="kelasRegCount">0 (0%)</strong>
                            </div>
                            <div class="chart-legend-item">
                                <span class="legend-dot legend-dot--lavender" aria-hidden="true"></span>
                                <span class="legend-label">Kelas Karyawan</span>
                                <strong class="legend-value" id="kelasKarCount">0 (0%)</strong>
                            </div>
                        </div>
                    </article>
                </section>

                <!-- Tabel Data Mahasiswa -->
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
                                    <td colspan="7" class="empty-state">Memuat data mahasiswa...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        <div id="paginationInfo">Menampilkan 0 data</div>
                        <div class="pagination-controls">
                            <button type="button" class="btn btn-secondary btn-sm" id="prevPageBtn" disabled>Sebelumnya</button>
                            <span id="pageIndicator">Halaman 1 dari 1</span>
                            <button type="button" class="btn btn-secondary btn-sm" id="nextPageBtn" disabled>Berikutnya</button>
                        </div>
                    </div>
                </section>
                </div>

                <!-- Halaman Profile Admin -->
                <section id="profileView" class="panel-card" style="display: none;" aria-label="Profil Admin">
                    <div class="profile-header-box">
                        <div class="profile-avatar" aria-hidden="true">
                            <?php echo htmlspecialchars($avatarInitial, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div>
                            <h2 style="margin: 0 0 4px; font-size: 18px;">
                                <?php echo htmlspecialchars($adminProfile['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?>
                            </h2>
                            <span class="badge badge-lulus" style="text-transform: capitalize;">
                                <?php echo htmlspecialchars($adminProfile['role'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>
                    </div>

                    <div class="profile-grid">
                        <div>
                            <div class="profile-field-label">Nama Lengkap</div>
                            <div class="profile-field-value"><?php echo htmlspecialchars($adminProfile['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div>
                            <div class="profile-field-label">Username</div>
                            <div class="profile-field-value"><?php echo htmlspecialchars($adminProfile['username'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div>
                            <div class="profile-field-label">Email Resmi</div>
                            <div class="profile-field-value"><?php echo htmlspecialchars($adminProfile['email'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div>
                            <div class="profile-field-label">Peran / Role</div>
                            <div class="profile-field-value" style="text-transform: capitalize;"><?php echo htmlspecialchars($adminProfile['role'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div>
                            <div class="profile-field-label">Login Terakhir</div>
                            <div class="profile-field-value"><?php echo htmlspecialchars($adminProfile['last_login'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div>
                            <div class="profile-field-label">Akun Terdaftar Sejak</div>
                            <div class="profile-field-value"><?php echo htmlspecialchars($adminProfile['created_at'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <?php require __DIR__ . '/src/components/modal_mahasiswa.php'; ?>

    <div class="toast-container" id="toastContainer" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="src/app/js/dashboard.js"></script>
</body>
</html>

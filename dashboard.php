<?php
declare(strict_types=1);

/**
 * Halaman Utama Dashboard Admin
 * -----------------------------
 * Halaman ini bertindak sebagai kerangka tata letak utama yang menggabungkan
 * komponen sidebar, topbar, kartu statistik, grafik, tabel mahasiswa,
 * profil admin, dan modal form.
 */

require_once __DIR__ . '/src/utils/db.php';
require_once __DIR__ . '/src/utils/auth.php';
require_once __DIR__ . '/src/models/admin_model.php';

requireAdminAuth(false);
$csrfToken = getCsrfToken();

$adminProfile = getAdminProfile(
    getDbConnection(),
    (int) ($_SESSION['admin_id'] ?? 0),
    $_SESSION
);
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
                            <h2 class="welcome-title">Halo, <?php echo htmlspecialchars($adminProfile['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p class="welcome-subtitle">Berikut ringkasan data mahasiswa S1 Teknik Informatika dan S1 Sistem Informasi.</p>
                        </div>
                        <div class="welcome-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                            <span>BAAK &bull; STTI NIIT I-Tech</span>
                        </div>
                    </section>

                    <?php require __DIR__ . '/src/components/stats_cards.php'; ?>
                    <?php require __DIR__ . '/src/components/charts_section.php'; ?>
                    <?php require __DIR__ . '/src/components/mahasiswa_table.php'; ?>
                </div>

                <?php require __DIR__ . '/src/components/profile_view.php'; ?>
            </main>
        </div>
    </div>

    <?php require __DIR__ . '/src/components/modal_mahasiswa.php'; ?>

    <div class="toast-container" id="toastContainer" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script type="module" src="src/app/js/dashboard.js"></script>
</body>
</html>

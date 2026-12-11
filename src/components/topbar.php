<?php
declare(strict_types=1);

$adminNama = (string) ($_SESSION['admin_nama'] ?? 'Administrator');
$adminRole = (string) ($_SESSION['admin_role'] ?? 'admin');
$topbarInitial = strtoupper(mb_substr($adminNama, 0, 1));
?>
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <div>
            <h1 class="topbar-title">Dashboard Data Mahasiswa</h1>
            <p class="topbar-subtitle">Sekolah Tinggi Teknologi Informasi NIIT (I-Tech)</p>
        </div>
    </div>

    <div class="topbar-right">
        <div class="topbar-user-chip">
            <div class="topbar-avatar" aria-hidden="true"><?php echo htmlspecialchars($topbarInitial, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="admin-chip">
                <div class="admin-name"><?php echo htmlspecialchars($adminNama, ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="admin-role"><?php echo htmlspecialchars($adminRole, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        </div>
        <a href="logout.php" class="btn btn-secondary btn-sm">Keluar</a>
    </div>
</header>

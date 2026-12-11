<?php
declare(strict_types=1);
?>
<aside class="sidebar" id="sidebar" aria-label="Navigasi Admin">
    <div>
        <div class="sidebar-brand">
            <div class="sidebar-logo-wrap">
                <img src="src/app/img/logo-itech.png" alt="Logo STTI NIIT I-Tech" class="sidebar-logo-img">
            </div>
        </div>

        <nav class="sidebar-nav">
            <button type="button" class="nav-item active" id="navDashboardBtn" data-view="mahasiswa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <span>Data Mahasiswa</span>
            </button>
            <button type="button" class="nav-item" id="navProfileBtn" data-view="profile">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span>Profil Admin</span>
            </button>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div><strong>STTI NIIT I-Tech</strong></div>
        <div>Jl. Asem 2 No. 22, Cipete, Jakarta Selatan</div>
        <div style="margin-top: 6px;">
            <a href="https://www.i-tech.ac.id/" target="_blank" rel="noopener noreferrer">www.i-tech.ac.id</a>
        </div>
    </div>
</aside>

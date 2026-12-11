<!-- Halaman Profil Admin -->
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

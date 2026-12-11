<?php
declare(strict_types=1);

require_once __DIR__ . '/src/utils/db.php';
require_once __DIR__ . '/src/utils/auth.php';

startSecureSession();

if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errorMsg = '';
$identity = '';

try {
    $pdo = getDbConnection();
    ensureInitialAdmin($pdo);
} catch (Throwable $e) {
    $pdo = null;
    $errorMsg = 'Tidak dapat terhubung ke database kampus. Pastikan MySQL XAMPP aktif.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo instanceof PDO) {
    $csrf = $_POST['csrf_token'] ?? null;
    $identity = sanitizeString($_POST['identity'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!verifyCsrfToken(is_string($csrf) ? $csrf : null)) {
        $errorMsg = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } elseif ($identity === '' || $password === '') {
        $errorMsg = 'Username/email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, nama_lengkap, username, email, password_hash, role
             FROM admins
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $stmt->execute([
            ':username' => $identity,
            ':email' => $identity,
        ]);
        $admin = $stmt->fetch();

        if (is_array($admin) && password_verify($password, (string) $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_nama'] = (string) $admin['nama_lengkap'];
            $_SESSION['admin_username'] = (string) $admin['username'];
            $_SESSION['admin_email'] = (string) $admin['email'];
            $_SESSION['admin_role'] = (string) $admin['role'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $updateStmt = $pdo->prepare('UPDATE admins SET last_login = NOW() WHERE id = :id');
            $updateStmt->execute([':id' => (int) $admin['id']]);

            header('Location: dashboard.php');
            exit;
        }

        $errorMsg = 'Username/email atau password salah.';
    }
}

$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — STTI NIIT I-Tech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="src/app/css/style.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-brand-panel" aria-label="Informasi Kampus I-Tech NIIT">
            <div class="login-logo-wrap">
                <img src="src/app/img/logo-itech.png" alt="Logo STTI NIIT I-Tech" class="login-logo-img">
            </div>
            <h1>Portal Administrasi<br>Data Mahasiswa</h1>
            <p class="brand-desc">
                Sistem pengelolaan data induk mahasiswa Sekolah Tinggi Teknologi Informasi NIIT (I-Tech)
                untuk program studi S1 Teknik Informatika dan S1 Sistem Informasi.
            </p>
            <ul class="brand-highlights">
                <li>Manajemen profil &amp; status akademik mahasiswa terpusat</li>
                <li>Pencarian, filter prodi/peminatan, dan pelaporan data</li>
                <li>Akses khusus administrator terverifikasi</li>
            </ul>
            <footer class="brand-footer">
                <p>Jl. Asem 2 No. 22, Cipete, Cilandak, Jakarta Selatan</p>
                <a href="https://www.i-tech.ac.id/" target="_blank" rel="noopener noreferrer">www.i-tech.ac.id</a>
            </footer>
        </section>

        <section class="login-form-panel" aria-label="Formulir Login Admin">
            <div class="login-card">
                <div class="login-card-header">
                    <span class="login-pill">Akses Khusus Admin</span>
                    <h2>Masuk ke Dashboard</h2>
                    <p>Gunakan akun administrator I-Tech NIIT Anda.</p>
                </div>

                <?php if ($errorMsg !== ''): ?>
                    <div class="alert alert-error" role="alert">
                        <?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php" class="login-form" autocomplete="on" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="form-group">
                        <label for="identity">Username atau Email</label>
                        <input
                            type="text"
                            id="identity"
                            name="identity"
                            value="<?php echo htmlspecialchars($identity, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Contoh: admin atau admin@i-tech.ac.id"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password admin"
                                required
                            >
                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan atau sembunyikan password"
                            >
                                Tampilkan
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="login-hint">
                    <strong>Akun Demo Awal:</strong> Username <code>admin</code> (atau <code>admin@i-tech.ac.id</code>) &bull; Password <code>AdminItech2026!</code>
                </div>
            </div>
        </section>
    </main>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            if (!passwordInput || !toggleBtn) return;

            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleBtn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
            });
        })();
    </script>
</body>
</html>

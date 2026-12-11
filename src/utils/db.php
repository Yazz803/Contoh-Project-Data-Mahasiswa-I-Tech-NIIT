<?php
declare(strict_types=1);

/**
 * Memuat konfigurasi database dari file .env (jika tersedia) atau default XAMPP.
 */
function getDbConfig(): array
{
    $config = [
        'host' => '127.0.0.1',
        'port' => '3306',
        'dbname' => 'db_mahasiswa_itech',
        'user' => 'root',
        'pass' => '',
    ];

    $envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
    if (is_file($envPath) && is_readable($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (is_array($lines)) {
            $envMap = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                    continue;
                }
                [$key, $val] = explode('=', $trimmed, 2);
                $envMap[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
            }
            $config['host'] = $envMap['DB_HOST'] ?? $config['host'];
            $config['port'] = $envMap['DB_PORT'] ?? $config['port'];
            $config['dbname'] = $envMap['DB_NAME'] ?? $config['dbname'];
            $config['user'] = $envMap['DB_USER'] ?? $config['user'];
            $config['pass'] = $envMap['DB_PASS'] ?? $config['pass'];
        }
    }

    return $config;
}

/**
 * Mengembalikan koneksi PDO ke database db_mahasiswa_itech.
 */
function getDbConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $cfg = getDbConfig();
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $cfg['host'],
        $cfg['port'],
        $cfg['dbname']
    );

    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

/**
 * Memastikan akun admin awal I-Tech NIIT tersedia jika tabel admins masih kosong.
 */
function ensureInitialAdmin(PDO $pdo): void
{
    $count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($count > 0) {
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO admins (nama_lengkap, username, email, password_hash, role)
         VALUES (:nama_lengkap, :username, :email, :password_hash, :role)'
    );
    $stmt->execute([
        ':nama_lengkap' => 'Administrator I-Tech NIIT',
        ':username' => 'admin',
        ':email' => 'admin@i-tech.ac.id',
        ':password_hash' => password_hash('AdminItech2026!', PASSWORD_DEFAULT),
        ':role' => 'superadmin',
    ]);
}

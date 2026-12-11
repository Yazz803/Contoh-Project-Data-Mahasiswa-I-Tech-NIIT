<?php
declare(strict_types=1);

/**
 * Model Admin
 * -----------
 * Berisi fungsi query database yang berkaitan dengan data akun admin.
 */

/**
 * Mengambil profil admin berdasarkan ID, dengan fallback dari data session jika query gagal.
 *
 * @return array<string, string>
 */
function getAdminProfile(PDO $pdo, int $adminId, array $sessionFallback): array
{
    $profile = [
        'nama_lengkap' => (string) ($sessionFallback['admin_nama'] ?? 'Administrator'),
        'username' => (string) ($sessionFallback['admin_username'] ?? '-'),
        'email' => (string) ($sessionFallback['admin_email'] ?? '-'),
        'role' => (string) ($sessionFallback['admin_role'] ?? 'admin'),
        'last_login' => '-',
        'created_at' => '-',
    ];

    try {
        $stmt = $pdo->prepare(
            'SELECT nama_lengkap, username, email, role, last_login, created_at
             FROM admins
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $adminId]);
        $row = $stmt->fetch();

        if (is_array($row)) {
            $profile = [
                'nama_lengkap' => (string) $row['nama_lengkap'],
                'username' => (string) $row['username'],
                'email' => (string) $row['email'],
                'role' => (string) $row['role'],
                'last_login' => $row['last_login'] ? (string) $row['last_login'] : 'Baru pertama kali login',
                'created_at' => (string) $row['created_at'],
            ];
        }
    } catch (Throwable $e) {
        // Tetap gunakan data fallback session jika query gagal
    }

    return $profile;
}

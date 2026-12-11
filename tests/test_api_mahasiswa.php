<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$baseUrl = 'http://localhost/database-mahasiswa-i-tech-niit';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'itech_test_cookies.txt';
if (is_file($cookieFile)) {
    unlink($cookieFile);
}

function httpRequest(string $url, string $method = 'GET', ?string $body = null, array $headers = [], ?string $cookieFile = null): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    if ($cookieFile !== null) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }
    if ($headers !== []) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => is_string($raw) ? $raw : ''];
}

function assertTrue(bool $cond, string $label): void
{
    if (!$cond) {
        fwrite(STDERR, "FAIL: {$label}\n");
        exit(1);
    }
    echo "PASS: {$label}\n";
}

// 1. Unauthenticated access to API must return 401
$res = httpRequest($baseUrl . '/api/mahasiswa.php', 'GET');
assertTrue($res['status'] === 401, 'Unauthenticated GET /api/mahasiswa.php returns 401 (got ' . $res['status'] . ')');

// 2. Fetch login page to get CSRF token
$loginPage = httpRequest($baseUrl . '/login.php', 'GET', null, [], $cookieFile);
assertTrue($loginPage['status'] === 200, 'GET /login.php returns 200');
preg_match('/name="csrf_token"\s+value="([^"]+)"/', $loginPage['body'], $m);
$loginCsrf = $m[1] ?? '';
assertTrue($loginCsrf !== '', 'Login CSRF token extracted');

// 3. Login with wrong password stays on login.php (200)
$badLogin = httpRequest(
    $baseUrl . '/login.php',
    'POST',
    http_build_query(['csrf_token' => $loginCsrf, 'identity' => 'admin', 'password' => 'SalahPassword']),
    ['Content-Type: application/x-www-form-urlencoded'],
    $cookieFile
);
assertTrue($badLogin['status'] === 200 && str_contains($badLogin['body'], 'salah'), 'Invalid password rejected with Indonesian message');

// 4. Login with valid admin credentials redirects to dashboard.php (302)
$goodLogin = httpRequest(
    $baseUrl . '/login.php',
    'POST',
    http_build_query(['csrf_token' => $loginCsrf, 'identity' => 'admin', 'password' => 'AdminItech2026!']),
    ['Content-Type: application/x-www-form-urlencoded'],
    $cookieFile
);
assertTrue($goodLogin['status'] === 302, 'Valid admin login returns 302 redirect (got ' . $goodLogin['status'] . ')');

// 5. GET list + stats + csrf_token from API
$listRes = httpRequest($baseUrl . '/api/mahasiswa.php?per_page=5', 'GET', null, [], $cookieFile);
assertTrue($listRes['status'] === 200, 'Authenticated GET /api/mahasiswa.php returns 200');
$listJson = json_decode($listRes['body'], true);
assertTrue(is_array($listJson) && ($listJson['success'] ?? false) === true, 'List response success=true');
assertTrue(($listJson['stats']['total'] ?? 0) >= 10, 'Stats total >= 10');

// Get fresh CSRF token from /api/mahasiswa.php?action=csrf or dashboard
$csrfRes = httpRequest($baseUrl . '/api/mahasiswa.php?action=csrf', 'GET', null, [], $cookieFile);
$csrfJson = json_decode($csrfRes['body'], true);
$apiCsrf = $csrfJson['csrf_token'] ?? '';
assertTrue($apiCsrf !== '', 'API CSRF token retrieved');

// 6. POST without CSRF token returns 403
$noCsrfPost = httpRequest(
    $baseUrl . '/api/mahasiswa.php',
    'POST',
    json_encode(['nim' => '202699999']),
    ['Content-Type: application/json'],
    $cookieFile
);
assertTrue($noCsrfPost['status'] === 403, 'POST without CSRF returns 403 (got ' . $noCsrfPost['status'] . ')');

// 7. POST invalid prodi-peminatan pair returns 422
$badPair = httpRequest(
    $baseUrl . '/api/mahasiswa.php',
    'POST',
    json_encode([
        'nim' => '202699001',
        'nama_lengkap' => 'Uji Validasi',
        'email' => 'uji.validasi@student.i-tech.ac.id',
        'no_hp' => '081299998888',
        'jenis_kelamin' => 'L',
        'program_studi' => 'Teknik Informatika',
        'peminatan' => 'Multimedia',
        'jenis_kelas' => 'Reguler/Hybrid',
        'angkatan' => 2026,
        'status' => 'Aktif',
    ]),
    ['Content-Type: application/json', 'X-CSRF-Token: ' . $apiCsrf],
    $cookieFile
);
assertTrue($badPair['status'] === 422, 'Mismatched prodi-peminatan returns 422 (got ' . $badPair['status'] . ')');

// 8. POST valid student returns 201
$testNim = '202699' . random_int(100, 999);
$createRes = httpRequest(
    $baseUrl . '/api/mahasiswa.php',
    'POST',
    json_encode([
        'nim' => $testNim,
        'nama_lengkap' => '=SUM(A1:A2) Uji Mahasiswa',
        'email' => "uji.{$testNim}@student.i-tech.ac.id",
        'no_hp' => '081299990001',
        'jenis_kelamin' => 'P',
        'program_studi' => 'Sistem Informasi',
        'peminatan' => 'Multimedia',
        'jenis_kelas' => 'Reguler/Hybrid',
        'angkatan' => 2026,
        'status' => 'Aktif',
        'alamat' => 'Jl. Cipete Raya No. 1',
    ]),
    ['Content-Type: application/json', 'X-CSRF-Token: ' . $apiCsrf],
    $cookieFile
);
assertTrue($createRes['status'] === 201, 'Valid POST returns 201 (got ' . $createRes['status'] . ')');
$createdJson = json_decode($createRes['body'], true);
$createdId = (int) ($createdJson['id'] ?? 0);
assertTrue($createdId > 0, 'Created student ID returned');

// 9. Duplicate NIM returns 409
$dupRes = httpRequest(
    $baseUrl . '/api/mahasiswa.php',
    'POST',
    json_encode([
        'nim' => $testNim,
        'nama_lengkap' => 'Duplikat NIM',
        'email' => "unik.{$testNim}@student.i-tech.ac.id",
        'no_hp' => '081299990002',
        'jenis_kelamin' => 'L',
        'program_studi' => 'Teknik Informatika',
        'peminatan' => 'Networking',
        'jenis_kelas' => 'Karyawan',
        'angkatan' => 2026,
        'status' => 'Aktif',
    ]),
    ['Content-Type: application/json', 'X-CSRF-Token: ' . $apiCsrf],
    $cookieFile
);
assertTrue($dupRes['status'] === 409, 'Duplicate NIM returns 409 (got ' . $dupRes['status'] . ')');

// 10. PUT update student returns 200
$updateRes = httpRequest(
    $baseUrl . '/api/mahasiswa.php',
    'PUT',
    json_encode([
        'id' => $createdId,
        'nim' => $testNim,
        'nama_lengkap' => '=SUM(A1:A2) Uji Mahasiswa Updated',
        'email' => "uji.{$testNim}@student.i-tech.ac.id",
        'no_hp' => '081299990001',
        'jenis_kelamin' => 'P',
        'program_studi' => 'Sistem Informasi',
        'peminatan' => 'Enterprise Information System',
        'jenis_kelas' => 'Karyawan',
        'angkatan' => 2026,
        'status' => 'Cuti',
        'alamat' => 'Jl. Cipete Raya No. 2',
    ]),
    ['Content-Type: application/json', 'X-CSRF-Token: ' . $apiCsrf],
    $cookieFile
);
assertTrue($updateRes['status'] === 200, 'Valid PUT returns 200 (got ' . $updateRes['status'] . ')');

// 11. Export CSV neutralizes formula injection
$csvRes = httpRequest($baseUrl . '/api/mahasiswa.php?action=export&search=' . urlencode($testNim), 'GET', null, [], $cookieFile);
assertTrue($csvRes['status'] === 200 && str_contains($csvRes['body'], "'=SUM(A1:A2)"), 'CSV export neutralizes formula prefix with single quote');

// 12. DELETE student returns 200
$delRes = httpRequest(
    $baseUrl . '/api/mahasiswa.php',
    'DELETE',
    json_encode(['id' => $createdId]),
    ['Content-Type: application/json', 'X-CSRF-Token: ' . $apiCsrf],
    $cookieFile
);
assertTrue($delRes['status'] === 200, 'Valid DELETE returns 200 (got ' . $delRes['status'] . ')');

if (is_file($cookieFile)) {
    unlink($cookieFile);
}
echo "ALL API TESTS PASSED\n";

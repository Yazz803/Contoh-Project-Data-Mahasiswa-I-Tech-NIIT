<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/utils/db.php';
require_once dirname(__DIR__) . '/src/utils/auth.php';
require_once dirname(__DIR__) . '/src/utils/response.php';

requireAdminAuth(true);

$pdo = getDbConnection();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

/**
 * Membangun klausa WHERE dan parameter binding dari query filter.
 *
 * @return array{whereSql: string, params: array<string, mixed>}
 */
function buildFilterClause(array $query): array
{
    $conditions = [];
    $params = [];

    $search = sanitizeString($query['search'] ?? '');
    if ($search !== '') {
        $conditions[] = '(nim LIKE :search_nim OR nama_lengkap LIKE :search_nama OR email LIKE :search_email)';
        $like = '%' . $search . '%';
        $params[':search_nim'] = $like;
        $params[':search_nama'] = $like;
        $params[':search_email'] = $like;
    }

    $prodi = sanitizeString($query['program_studi'] ?? '');
    if ($prodi !== '') {
        $conditions[] = 'program_studi = :program_studi';
        $params[':program_studi'] = $prodi;
    }

    $kelas = sanitizeString($query['jenis_kelas'] ?? '');
    if ($kelas !== '') {
        $conditions[] = 'jenis_kelas = :jenis_kelas';
        $params[':jenis_kelas'] = $kelas;
    }

    $angkatan = sanitizeString($query['angkatan'] ?? '');
    if ($angkatan !== '' && ctype_digit($angkatan)) {
        $conditions[] = 'angkatan = :angkatan';
        $params[':angkatan'] = (int) $angkatan;
    }

    $status = sanitizeString($query['status'] ?? '');
    if ($status !== '') {
        $conditions[] = 'status = :status';
        $params[':status'] = $status;
    }

    $whereSql = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';
    return ['whereSql' => $whereSql, 'params' => $params];
}

/**
 * Membangun klausa ORDER BY yang aman menggunakan allowlist kolom dan arah sort.
 */
function buildOrderByClause(array $query, string $defaultOrder = 'created_at DESC, id DESC'): string
{
    $allowedColumns = [
        'nim' => 'nim',
        'nama_lengkap' => 'nama_lengkap',
        'program_studi' => 'program_studi',
        'jenis_kelas' => 'jenis_kelas',
        'angkatan' => 'angkatan',
        'status' => 'status',
    ];

    $sortBy = sanitizeString($query['sort_by'] ?? '');
    if ($sortBy === '' || !isset($allowedColumns[$sortBy])) {
        return $defaultOrder;
    }

    $sortDir = strtolower(sanitizeString($query['sort_dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';
    return "{$allowedColumns[$sortBy]} {$sortDir}, id DESC";
}

/**
 * Menetralkan potensi formula injection untuk sel CSV.
 */
function escapeCsvCell(?string $value): string
{
    $str = (string) ($value ?? '');
    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $str;
    }
    return $str;
}

/**
 * Mengambil statistik ringkas seluruh mahasiswa di database.
 */
function fetchDashboardStats(PDO $pdo): array
{
    $row = $pdo->query(
        "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'Aktif' THEN 1 ELSE 0 END) AS aktif,
            SUM(CASE WHEN status = 'Cuti' THEN 1 ELSE 0 END) AS cuti,
            SUM(CASE WHEN status = 'Lulus' THEN 1 ELSE 0 END) AS lulus,
            SUM(CASE WHEN status = 'Non-Aktif' THEN 1 ELSE 0 END) AS non_aktif,
            SUM(CASE WHEN program_studi = 'Teknik Informatika' THEN 1 ELSE 0 END) AS ti,
            SUM(CASE WHEN program_studi = 'Sistem Informasi' THEN 1 ELSE 0 END) AS si,
            SUM(CASE WHEN jenis_kelas = 'Reguler/Hybrid' THEN 1 ELSE 0 END) AS reguler,
            SUM(CASE WHEN jenis_kelas = 'Karyawan' THEN 1 ELSE 0 END) AS karyawan
         FROM mahasiswa"
    )->fetch();

    return [
        'total' => (int) ($row['total'] ?? 0),
        'aktif' => (int) ($row['aktif'] ?? 0),
        'cuti' => (int) ($row['cuti'] ?? 0),
        'lulus' => (int) ($row['lulus'] ?? 0),
        'non_aktif' => (int) ($row['non_aktif'] ?? 0),
        'by_prodi' => [
            'Teknik Informatika' => (int) ($row['ti'] ?? 0),
            'Sistem Informasi' => (int) ($row['si'] ?? 0),
        ],
        'by_kelas' => [
            'Reguler/Hybrid' => (int) ($row['reguler'] ?? 0),
            'Karyawan' => (int) ($row['karyawan'] ?? 0),
        ],
    ];
}

if ($method === 'GET') {
    $action = sanitizeString($_GET['action'] ?? '');

    if ($action === 'csrf') {
        jsonResponse([
            'success' => true,
            'csrf_token' => getCsrfToken(),
        ]);
    }

    if ($action === 'detail') {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            jsonResponse(['success' => false, 'message' => 'ID mahasiswa tidak valid.'], 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM mahasiswa WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        if (!$student) {
            jsonResponse(['success' => false, 'message' => 'Data mahasiswa tidak ditemukan.'], 404);
        }

        jsonResponse(['success' => true, 'data' => $student]);
    }

    if ($action === 'export') {
        $filter = buildFilterClause($_GET);
        $orderBySql = buildOrderByClause($_GET, 'angkatan DESC, nama_lengkap ASC');
        $sql = "SELECT nim, nama_lengkap, email, no_hp, jenis_kelamin, program_studi, peminatan, jenis_kelas, angkatan, status, alamat
                FROM mahasiswa {$filter['whereSql']}
                ORDER BY {$orderBySql}";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($filter['params']);
        $rows = $stmt->fetchAll();

        $filename = 'data-mahasiswa-itech-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'wb');
        if ($out !== false) {
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'NIM',
                'Nama Lengkap',
                'Email',
                'No HP',
                'Jenis Kelamin',
                'Program Studi',
                'Peminatan',
                'Jenis Kelas',
                'Angkatan',
                'Status',
                'Alamat',
            ]);
            foreach ($rows as $row) {
                fputcsv($out, [
                    escapeCsvCell((string) $row['nim']),
                    escapeCsvCell((string) $row['nama_lengkap']),
                    escapeCsvCell((string) $row['email']),
                    escapeCsvCell((string) $row['no_hp']),
                    escapeCsvCell((string) $row['jenis_kelamin']),
                    escapeCsvCell((string) $row['program_studi']),
                    escapeCsvCell((string) $row['peminatan']),
                    escapeCsvCell((string) $row['jenis_kelas']),
                    escapeCsvCell((string) $row['angkatan']),
                    escapeCsvCell((string) $row['status']),
                    escapeCsvCell((string) ($row['alamat'] ?? '')),
                ]);
            }
            fclose($out);
        }
        exit;
    }

    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = (int) ($_GET['per_page'] ?? 10);
    if ($perPage < 1 || $perPage > 50) {
        $perPage = 10;
    }

    $filter = buildFilterClause($_GET);

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM mahasiswa {$filter['whereSql']}");
    $countStmt->execute($filter['params']);
    $totalFiltered = (int) $countStmt->fetchColumn();

    $totalPages = $totalFiltered > 0 ? (int) ceil($totalFiltered / $perPage) : 1;
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $orderBySql = buildOrderByClause($_GET);
    $listSql = "SELECT * FROM mahasiswa {$filter['whereSql']}
                ORDER BY {$orderBySql}
                LIMIT :limit OFFSET :offset";
    $listStmt = $pdo->prepare($listSql);
    foreach ($filter['params'] as $key => $val) {
        $listStmt->bindValue($key, $val);
    }
    $listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listStmt->execute();
    $rows = $listStmt->fetchAll();

    $angkatanRows = $pdo->query('SELECT DISTINCT angkatan FROM mahasiswa ORDER BY angkatan DESC')->fetchAll(PDO::FETCH_COLUMN);

    jsonResponse([
        'success' => true,
        'data' => $rows,
        'pagination' => [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $totalFiltered,
            'total_pages' => $totalPages,
        ],
        'stats' => fetchDashboardStats($pdo),
        'angkatan_options' => array_map('intval', $angkatanRows),
    ]);
}

// Semua metode mutasi wajib menyertakan X-CSRF-Token yang valid
$csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
if (!verifyCsrfToken(is_string($csrfHeader) ? $csrfHeader : null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Token keamanan (CSRF) tidak valid. Muat ulang halaman lalu coba lagi.',
    ], 403);
}

$rawBody = file_get_contents('php://input');
$payload = json_decode(is_string($rawBody) ? $rawBody : '', true);
if (!is_array($payload)) {
    jsonResponse(['success' => false, 'message' => 'Format data JSON tidak valid.'], 400);
}

if ($method === 'POST') {
    $validation = validateMahasiswaInput($payload);
    if (!$validation['valid']) {
        jsonResponse([
            'success' => false,
            'message' => 'Periksa kembali isian formulir mahasiswa.',
            'errors' => $validation['errors'],
        ], 422);
    }

    $data = $validation['data'];
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO mahasiswa
             (nim, nama_lengkap, email, no_hp, jenis_kelamin, program_studi, peminatan, jenis_kelas, angkatan, status, alamat)
             VALUES (:nim, :nama_lengkap, :email, :no_hp, :jenis_kelamin, :program_studi, :peminatan, :jenis_kelas, :angkatan, :status, :alamat)'
        );
        $stmt->execute([
            ':nim' => $data['nim'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':email' => $data['email'],
            ':no_hp' => $data['no_hp'],
            ':jenis_kelamin' => $data['jenis_kelamin'],
            ':program_studi' => $data['program_studi'],
            ':peminatan' => $data['peminatan'],
            ':jenis_kelas' => $data['jenis_kelas'],
            ':angkatan' => $data['angkatan'],
            ':status' => $data['status'],
            ':alamat' => $data['alamat'],
        ]);

        jsonResponse([
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditambahkan.',
            'id' => (int) $pdo->lastInsertId(),
        ], 201);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            jsonResponse([
                'success' => false,
                'message' => 'NIM atau email sudah terdaftar pada mahasiswa lain.',
            ], 409);
        }
        throw $e;
    }
}

if ($method === 'PUT') {
    $id = filter_var($payload['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0) {
        jsonResponse(['success' => false, 'message' => 'ID mahasiswa tidak valid.'], 400);
    }

    $validation = validateMahasiswaInput($payload);
    if (!$validation['valid']) {
        jsonResponse([
            'success' => false,
            'message' => 'Periksa kembali isian formulir mahasiswa.',
            'errors' => $validation['errors'],
        ], 422);
    }

    $data = $validation['data'];
    try {
        $checkStmt = $pdo->prepare('SELECT id FROM mahasiswa WHERE id = :id LIMIT 1');
        $checkStmt->execute([':id' => $id]);
        if (!$checkStmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Data mahasiswa tidak ditemukan.'], 404);
        }

        $stmt = $pdo->prepare(
            'UPDATE mahasiswa
             SET nim = :nim,
                 nama_lengkap = :nama_lengkap,
                 email = :email,
                 no_hp = :no_hp,
                 jenis_kelamin = :jenis_kelamin,
                 program_studi = :program_studi,
                 peminatan = :peminatan,
                 jenis_kelas = :jenis_kelas,
                 angkatan = :angkatan,
                 status = :status,
                 alamat = :alamat
             WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $id,
            ':nim' => $data['nim'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':email' => $data['email'],
            ':no_hp' => $data['no_hp'],
            ':jenis_kelamin' => $data['jenis_kelamin'],
            ':program_studi' => $data['program_studi'],
            ':peminatan' => $data['peminatan'],
            ':jenis_kelas' => $data['jenis_kelas'],
            ':angkatan' => $data['angkatan'],
            ':status' => $data['status'],
            ':alamat' => $data['alamat'],
        ]);

        jsonResponse([
            'success' => true,
            'message' => 'Data mahasiswa berhasil diperbarui.',
        ]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            jsonResponse([
                'success' => false,
                'message' => 'NIM atau email sudah terdaftar pada mahasiswa lain.',
            ], 409);
        }
        throw $e;
    }
}

if ($method === 'DELETE') {
    $id = filter_var($payload['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0) {
        jsonResponse(['success' => false, 'message' => 'ID mahasiswa tidak valid.'], 400);
    }

    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
    $stmt->execute([':id' => $id]);
    if ($stmt->rowCount() === 0) {
        jsonResponse(['success' => false, 'message' => 'Data mahasiswa tidak ditemukan.'], 404);
    }

    jsonResponse([
        'success' => true,
        'message' => 'Data mahasiswa berhasil dihapus.',
    ]);
}

jsonResponse(['success' => false, 'message' => 'Metode HTTP tidak didukung.'], 405);

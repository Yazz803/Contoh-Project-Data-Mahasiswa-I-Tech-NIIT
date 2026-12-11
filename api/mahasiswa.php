<?php
declare(strict_types=1);

/**
 * Controller API Mahasiswa
 * ------------------------
 * Mengatur alur request HTTP (GET, POST, PUT, DELETE) untuk data mahasiswa.
 * Logika query database berada di `src/models/mahasiswa_model.php`,
 * validasi input di `src/utils/validator.php`, dan ekspor CSV di `src/utils/csv.php`.
 */

require_once dirname(__DIR__) . '/src/utils/db.php';
require_once dirname(__DIR__) . '/src/utils/auth.php';
require_once dirname(__DIR__) . '/src/utils/response.php';
require_once dirname(__DIR__) . '/src/utils/validator.php';
require_once dirname(__DIR__) . '/src/utils/csv.php';
require_once dirname(__DIR__) . '/src/models/mahasiswa_model.php';

// Semua endpoint API wajib diakses oleh admin yang sudah login
requireAdminAuth(true);

$pdo = getDbConnection();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// =========================================================================
// 1. HANDLER GET (Ambil CSRF token, Detail, Ekspor CSV, atau Daftar Tabel)
// =========================================================================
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

        $student = fetchMahasiswaById($pdo, $id);
        if ($student === null) {
            jsonResponse(['success' => false, 'message' => 'Data mahasiswa tidak ditemukan.'], 404);
        }

        jsonResponse(['success' => true, 'data' => $student]);
    }

    if ($action === 'export') {
        $rows = fetchMahasiswaExportRows($pdo, $_GET);
        streamMahasiswaCsv($rows);
    }

    // Default GET: daftar mahasiswa dengan filter, sorting, paginasi, dan statistik
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = (int) ($_GET['per_page'] ?? 10);
    if ($perPage < 1 || $perPage > 50) {
        $perPage = 10;
    }

    $result = fetchMahasiswaList($pdo, $_GET, $page, $perPage);

    jsonResponse([
        'success' => true,
        'data' => $result['rows'],
        'pagination' => $result['pagination'],
        'stats' => fetchMahasiswaStats($pdo),
        'angkatan_options' => fetchAngkatanOptions($pdo),
    ]);
}

// =========================================================================
// 2. KEAMANAN MUTASI (Semua POST / PUT / DELETE wajib CSRF Token & JSON)
// =========================================================================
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

// =========================================================================
// 3. HANDLER POST (Tambah Mahasiswa Baru)
// =========================================================================
if ($method === 'POST') {
    $validation = validateMahasiswaInput($payload);
    if (!$validation['valid']) {
        jsonResponse([
            'success' => false,
            'message' => 'Periksa kembali isian formulir mahasiswa.',
            'errors' => $validation['errors'],
        ], 422);
    }

    try {
        $newId = createMahasiswa($pdo, $validation['data']);
        jsonResponse([
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditambahkan.',
            'id' => $newId,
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

// =========================================================================
// 4. HANDLER PUT (Ubah Data Mahasiswa)
// =========================================================================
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

    try {
        $updated = updateMahasiswa($pdo, $id, $validation['data']);
        if (!$updated) {
            jsonResponse(['success' => false, 'message' => 'Data mahasiswa tidak ditemukan.'], 404);
        }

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

// =========================================================================
// 5. HANDLER DELETE (Hapus Data Mahasiswa)
// =========================================================================
if ($method === 'DELETE') {
    $id = filter_var($payload['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0) {
        jsonResponse(['success' => false, 'message' => 'ID mahasiswa tidak valid.'], 400);
    }

    if (!deleteMahasiswa($pdo, $id)) {
        jsonResponse(['success' => false, 'message' => 'Data mahasiswa tidak ditemukan.'], 404);
    }

    jsonResponse([
        'success' => true,
        'message' => 'Data mahasiswa berhasil dihapus.',
    ]);
}

jsonResponse(['success' => false, 'message' => 'Metode HTTP tidak didukung.'], 405);

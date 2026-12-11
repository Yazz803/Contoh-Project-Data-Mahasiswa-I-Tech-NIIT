<?php
declare(strict_types=1);

/**
 * Model Mahasiswa
 * ---------------
 * Berisi seluruh operasi query database (CRUD, filter, sorting, statistik)
 * untuk tabel `mahasiswa`. Menggunakan PDO prepared statements agar aman dari SQL Injection.
 */

/**
 * Membangun klausa WHERE dan parameter binding dari query filter.
 *
 * @return array{whereSql: string, params: array<string, mixed>}
 */
function buildMahasiswaFilterClause(array $query): array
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
function buildMahasiswaOrderByClause(array $query, string $defaultOrder = 'created_at DESC, id DESC'): string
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
 * Mengambil ringkasan statistik mahasiswa (total, per status, per prodi, per kelas).
 *
 * @return array<string, mixed>
 */
function fetchMahasiswaStats(PDO $pdo): array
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

/**
 * Mengambil satu data mahasiswa berdasarkan ID.
 *
 * @return array<string, mixed>|null
 */
function fetchMahasiswaById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM mahasiswa WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch();

    return is_array($student) ? $student : null;
}

/**
 * Mengambil seluruh data mahasiswa terfilter untuk keperluan ekspor CSV.
 *
 * @return array<int, array<string, mixed>>
 */
function fetchMahasiswaExportRows(PDO $pdo, array $query): array
{
    $filter = buildMahasiswaFilterClause($query);
    $orderBySql = buildMahasiswaOrderByClause($query, 'angkatan DESC, nama_lengkap ASC');

    $sql = "SELECT nim, nama_lengkap, email, no_hp, jenis_kelamin, program_studi, peminatan, jenis_kelas, angkatan, status, alamat
            FROM mahasiswa {$filter['whereSql']}
            ORDER BY {$orderBySql}";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($filter['params']);

    return $stmt->fetchAll();
}

/**
 * Mengambil daftar mahasiswa beserta metadata paginasi.
 *
 * @return array{rows: array<int, array<string, mixed>>, pagination: array<string, int>}
 */
function fetchMahasiswaList(PDO $pdo, array $query, int $page, int $perPage): array
{
    $filter = buildMahasiswaFilterClause($query);

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM mahasiswa {$filter['whereSql']}");
    $countStmt->execute($filter['params']);
    $totalFiltered = (int) $countStmt->fetchColumn();

    $totalPages = $totalFiltered > 0 ? (int) ceil($totalFiltered / $perPage) : 1;
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $orderBySql = buildMahasiswaOrderByClause($query);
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

    return [
        'rows' => $listStmt->fetchAll(),
        'pagination' => [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $totalFiltered,
            'total_pages' => $totalPages,
        ],
    ];
}

/**
 * Mengambil daftar tahun angkatan unik yang tersedia di database.
 *
 * @return list<int>
 */
function fetchAngkatanOptions(PDO $pdo): array
{
    $rows = $pdo->query('SELECT DISTINCT angkatan FROM mahasiswa ORDER BY angkatan DESC')
        ->fetchAll(PDO::FETCH_COLUMN);

    return array_map('intval', $rows);
}

/**
 * Menyimpan data mahasiswa baru ke database dan mengembalikan ID baru.
 */
function createMahasiswa(PDO $pdo, array $data): int
{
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

    return (int) $pdo->lastInsertId();
}

/**
 * Memperbarui data mahasiswa berdasarkan ID. Mengembalikan false jika ID tidak ditemukan.
 */
function updateMahasiswa(PDO $pdo, int $id, array $data): bool
{
    $existing = fetchMahasiswaById($pdo, $id);
    if ($existing === null) {
        return false;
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

    return true;
}

/**
 * Menghapus data mahasiswa berdasarkan ID. Mengembalikan false jika ID tidak ditemukan.
 */
function deleteMahasiswa(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount() > 0;
}

<?php
declare(strict_types=1);

/**
 * Mengirimkan respons JSON terstandar dan menghentikan eksekusi.
 */
function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Membersihkan input string dari spasi berlebih.
 */
function sanitizeString(?string $value): string
{
    if ($value === null) {
        return '';
    }
    return trim($value);
}

/**
 * Peta Program Studi resmi STTI NIIT I-Tech beserta Peminatan yang valid.
 */
function getAllowedPeminatanMap(): array
{
    return [
        'Teknik Informatika' => ['Networking', 'Mobile Application'],
        'Sistem Informasi' => ['Enterprise Information System', 'Multimedia'],
    ];
}

/**
 * Memvalidasi input data mahasiswa dan mengembalikan hasil terstruktur.
 *
 * @return array{valid: bool, errors: array<string, string>, data: array<string, mixed>}
 */
function validateMahasiswaInput(array $input): array
{
    $nim = sanitizeString($input['nim'] ?? '');
    $nama = sanitizeString($input['nama_lengkap'] ?? '');
    $email = sanitizeString($input['email'] ?? '');
    $noHp = sanitizeString($input['no_hp'] ?? '');
    $jk = sanitizeString($input['jenis_kelamin'] ?? '');
    $prodi = sanitizeString($input['program_studi'] ?? '');
    $peminatan = sanitizeString($input['peminatan'] ?? '');
    $kelas = sanitizeString($input['jenis_kelas'] ?? '');
    $angkatanRaw = sanitizeString((string) ($input['angkatan'] ?? ''));
    $status = sanitizeString($input['status'] ?? '');
    $alamat = sanitizeString($input['alamat'] ?? '');

    $errors = [];

    if ($nim === '' || !preg_match('/^[A-Za-z0-9.-]{5,20}$/', $nim)) {
        $errors['nim'] = 'NIM wajib diisi (5-20 karakter huruf/angka).';
    }

    if ($nama === '' || mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
        $errors['nama_lengkap'] = 'Nama lengkap wajib diisi (3-120 karakter).';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if ($noHp === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $noHp)) {
        $errors['no_hp'] = 'Nomor HP wajib diisi (8-20 digit).';
    }

    if (!in_array($jk, ['L', 'P'], true)) {
        $errors['jenis_kelamin'] = 'Jenis kelamin harus Laki-laki (L) atau Perempuan (P).';
    }

    $peminatanMap = getAllowedPeminatanMap();
    if (!array_key_exists($prodi, $peminatanMap)) {
        $errors['program_studi'] = 'Program studi tidak valid.';
    } elseif (!in_array($peminatan, $peminatanMap[$prodi], true)) {
        $errors['peminatan'] = 'Peminatan tidak sesuai dengan program studi yang dipilih.';
    }

    if (!in_array($kelas, ['Reguler/Hybrid', 'Karyawan'], true)) {
        $errors['jenis_kelas'] = 'Jenis kelas harus Reguler/Hybrid atau Karyawan.';
    }

    $angkatan = filter_var($angkatanRaw, FILTER_VALIDATE_INT);
    if ($angkatan === false || $angkatan < 2015 || $angkatan > 2030) {
        $errors['angkatan'] = 'Tahun angkatan harus antara 2015 sampai 2030.';
    }

    if (!in_array($status, ['Aktif', 'Cuti', 'Lulus', 'Non-Aktif'], true)) {
        $errors['status'] = 'Status kemahasiswaan tidak valid.';
    }

    return [
        'valid' => count($errors) === 0,
        'errors' => $errors,
        'data' => [
            'nim' => $nim,
            'nama_lengkap' => $nama,
            'email' => $email,
            'no_hp' => $noHp,
            'jenis_kelamin' => $jk,
            'program_studi' => $prodi,
            'peminatan' => $peminatan,
            'jenis_kelas' => $kelas,
            'angkatan' => (int) $angkatan,
            'status' => $status,
            'alamat' => $alamat !== '' ? $alamat : null,
        ],
    ];
}

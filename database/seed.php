<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Akses ditolak. Skrip ini hanya boleh dijalankan melalui CLI.');
}

require_once dirname(__DIR__) . '/src/utils/db.php';

$cfg = getDbConfig();
$rootDsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $cfg['host'], $cfg['port']);
$rootPdo = new PDO($rootDsn, $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$schemaSql = file_get_contents(__DIR__ . '/schema.sql');
if ($schemaSql === false) {
    fwrite(STDERR, "Gagal membaca schema.sql\n");
    exit(1);
}

$rootPdo->exec($schemaSql);

$pdo = getDbConnection();
ensureInitialAdmin($pdo);

$sampleMahasiswa = [
    ['202401001', 'Rizky Pratama Putra', 'rizky.pratama@student.i-tech.ac.id', '081234567801', 'L', 'Teknik Informatika', 'Mobile Application', 'Reguler/Hybrid', 2024, 'Aktif', 'Jl. Kemang Raya No. 14, Jakarta Selatan'],
    ['202401002', 'Siti Nurhaliza Rahma', 'siti.nurhaliza@student.i-tech.ac.id', '081234567802', 'P', 'Sistem Informasi', 'Enterprise Information System', 'Reguler/Hybrid', 2024, 'Aktif', 'Jl. Cipete Selatan No. 8, Jakarta Selatan'],
    ['202301003', 'Bagas Aditya Nugroho', 'bagas.aditya@student.i-tech.ac.id', '081234567803', 'L', 'Teknik Informatika', 'Networking', 'Karyawan', 2023, 'Aktif', 'Jl. Fatmawati No. 45, Jakarta Selatan'],
    ['202302004', 'Dinda Ayu Lestari', 'dinda.ayu@student.i-tech.ac.id', '081234567804', 'P', 'Sistem Informasi', 'Multimedia', 'Reguler/Hybrid', 2023, 'Cuti', 'Jl. Radio Dalam No. 21, Jakarta Selatan'],
    ['202201005', 'Fajar Ramadhan Wijaya', 'fajar.ramadhan@student.i-tech.ac.id', '081234567805', 'L', 'Teknik Informatika', 'Mobile Application', 'Karyawan', 2022, 'Aktif', 'Jl. TB Simatupang No. 99, Jakarta Selatan'],
    ['202101006', 'Nadia Putri Kusuma', 'nadia.putri@student.i-tech.ac.id', '081234567806', 'P', 'Teknik Informatika', 'Networking', 'Reguler/Hybrid', 2021, 'Lulus', 'Jl. Panglima Polim No. 12, Jakarta Selatan'],
    ['202102007', 'Arif Hidayatullah', 'arif.hidayat@student.i-tech.ac.id', '081234567807', 'L', 'Sistem Informasi', 'Enterprise Information System', 'Karyawan', 2021, 'Lulus', 'Jl. Pasar Minggu No. 30, Jakarta Selatan'],
    ['202501008', 'Clara Angelica Tan', 'clara.angelica@student.i-tech.ac.id', '081234567808', 'P', 'Teknik Informatika', 'Mobile Application', 'Reguler/Hybrid', 2025, 'Aktif', 'Jl. Pondok Indah No. 7, Jakarta Selatan'],
    ['202502009', 'Dimas Prasetyo Utomo', 'dimas.prasetyo@student.i-tech.ac.id', '081234567809', 'L', 'Sistem Informasi', 'Multimedia', 'Reguler/Hybrid', 2025, 'Aktif', 'Jl. Antasari No. 19, Jakarta Selatan'],
    ['202202010', 'Maya Safitri Dewi', 'maya.safitri@student.i-tech.ac.id', '081234567810', 'P', 'Sistem Informasi', 'Enterprise Information System', 'Karyawan', 2022, 'Non-Aktif', 'Jl. Lenteng Agung No. 55, Jakarta Selatan'],
];

$stmt = $pdo->prepare(
    'INSERT IGNORE INTO mahasiswa
     (nim, nama_lengkap, email, no_hp, jenis_kelamin, program_studi, peminatan, jenis_kelas, angkatan, status, alamat)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

$inserted = 0;
foreach ($sampleMahasiswa as $row) {
    $stmt->execute($row);
    $inserted += $stmt->rowCount();
}

$totalAdmins = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$totalMhs = (int) $pdo->query('SELECT COUNT(*) FROM mahasiswa')->fetchColumn();

echo "Inisialisasi database db_mahasiswa_itech selesai.\n";
echo "Total admin di database: {$totalAdmins}\n";
echo "Mahasiswa baru ditambahkan: {$inserted}, total mahasiswa: {$totalMhs}\n";

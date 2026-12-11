<?php
declare(strict_types=1);

/**
 * Modul Ekspor CSV
 * ----------------
 * Menangani pembuatan file CSV yang aman (mencegah formula injection di Excel)
 * dan langsung mengirimkannya sebagai file unduhan ke browser.
 */

/**
 * Menetralkan karakter awal berbahaya (=, +, -, @, tab, CR) agar tidak dieksekusi sebagai rumus di Excel.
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
 * Mengirimkan daftar data mahasiswa sebagai file CSV ke browser lalu menghentikan skrip.
 *
 * @param array<int, array<string, mixed>> $rows
 */
function streamMahasiswaCsv(array $rows): never
{
    $filename = 'data-mahasiswa-itech-' . date('Ymd-His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $out = fopen('php://output', 'wb');
    if ($out !== false) {
        // Tambahkan BOM UTF-8 agar huruf & karakter terbaca rapi saat dibuka di Microsoft Excel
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

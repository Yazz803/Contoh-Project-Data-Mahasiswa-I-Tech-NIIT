<?php
declare(strict_types=1);

/**
 * Modul Helper Respons & Sanitasi Dasar
 * -------------------------------------
 * Menyediakan fungsi untuk mengirim respons JSON terstandar
 * dan membersihkan input string dasar.
 */

/**
 * Mengirimkan respons JSON terstandar dan menghentikan eksekusi skrip.
 */
function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Membersihkan input string dari spasi berlebih di awal dan akhir.
 */
function sanitizeString(?string $value): string
{
    if ($value === null) {
        return '';
    }
    return trim($value);
}

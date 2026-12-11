/**
 * Modul Komunikasi API (`api/mahasiswa.php`)
 * ----------------------------------------
 * Mengelola seluruh permintaan HTTP (GET, POST, PUT, DELETE) ke backend PHP
 * menggunakan Fetch API dan menyertakan CSRF token untuk operasi mutasi.
 */

import { state, getCsrfToken } from './config.js';

export function buildQueryParams() {
    const params = new URLSearchParams();
    params.set('page', String(state.page));
    params.set('per_page', String(state.perPage));
    if (state.search) params.set('search', state.search);
    if (state.program_studi) params.set('program_studi', state.program_studi);
    if (state.jenis_kelas) params.set('jenis_kelas', state.jenis_kelas);
    if (state.angkatan) params.set('angkatan', state.angkatan);
    if (state.status) params.set('status', state.status);
    if (state.sort_by) {
        params.set('sort_by', state.sort_by);
        params.set('sort_dir', state.sort_dir || 'asc');
    }
    return params;
}

export function buildExportUrl() {
    const params = buildQueryParams();
    params.delete('page');
    params.delete('per_page');
    params.set('action', 'export');
    return `api/mahasiswa.php?${params.toString()}`;
}

export async function fetchMahasiswaList() {
    const params = buildQueryParams();
    const res = await fetch(`api/mahasiswa.php?${params.toString()}`, {
        headers: { Accept: 'application/json' },
    });

    if (res.status === 401) {
        window.location.href = 'login.php';
        return null;
    }

    return res.json();
}

export async function fetchMahasiswaDetail(id) {
    const res = await fetch(`api/mahasiswa.php?action=detail&id=${id}`);
    return res.json();
}

export async function saveMahasiswa(payload, isEdit) {
    const res = await fetch('api/mahasiswa.php', {
        method: isEdit ? 'PUT' : 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': getCsrfToken(),
        },
        body: JSON.stringify(payload),
    });

    return res.json();
}

export async function deleteMahasiswa(id) {
    const res = await fetch('api/mahasiswa.php', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': getCsrfToken(),
        },
        body: JSON.stringify({ id }),
    });

    return res.json();
}

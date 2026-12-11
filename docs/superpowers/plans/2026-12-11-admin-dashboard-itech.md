# Dashboard Admin Kampus I-Tech NIIT — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun halaman login khusus admin kampus I-Tech NIIT, menyimpan akun admin awal ke database MySQL `db_mahasiswa_itech`, dan membangun dashboard admin pengelolaan data mahasiswa berbahasa Indonesia.

**Architecture:** Menggunakan pendekatan Hybrid PHP + Fetch API. PHP native menangani autentikasi session, proteksi CSRF, dan rendering kerangka halaman (`login.php`, `dashboard.php`), sedangkan endpoint JSON `api/mahasiswa.php` (PDO MySQL) melayani statistik, pencarian, filter, paginasi, CRUD mahasiswa, dan ekspor CSV untuk dikonsumsi oleh `src/app/js/dashboard.js`.

**Tech Stack:** Native PHP 8.x, MySQL (XAMPP port 3306, `db_mahasiswa_itech`), PDO, HTML5, CSS3, Vanilla JavaScript (ES6+).

**Spec:** [2026-12-11-admin-dashboard-itech-design.md](file:///c:/xampp/htdocs/database-mahasiswa-i-tech-niit/docs/superpowers/specs/2026-12-11-admin-dashboard-itech-design.md)

## Global Constraints

- Native PHP, CSS, dan JavaScript tanpa framework atau library eksternal (tanpa Laravel, Bootstrap, Tailwind CDN, jQuery, atau React).
- Seluruh antarmuka, label, validasi, dan pesan error menggunakan Bahasa Indonesia.
- Database menggunakan MySQL XAMPP (port 3306) dengan nama database `db_mahasiswa_itech`.
- Wajib menggunakan PDO prepared statements untuk seluruh query SQL, `password_hash()` / `password_verify()` untuk password, session regeneration saat login, CSRF token untuk mutasi, dan output escaping (HTML/DOM) untuk mencegah XSS.
- Struktur kode mengikuti direktori `src/app`, `src/components`, `src/utils`, `database/`, dan `api/`.

## Review Focus

1. **Duplikasi NIM atau Email saat Tambah/Edit Mahasiswa** — Endpoint `api/mahasiswa.php` harus mengembalikan HTTP `409` dengan pesan Bahasa Indonesia (`NIM atau email sudah terdaftar`), bukan error SQL mentah.
2. **Ketidaksesuaian Program Studi dan Peminatan** — Validasi server-side harus memastikan `peminatan` sesuai dengan `program_studi` (*Teknik Informatika* → *Networking* / *Mobile Application*; *Sistem Informasi* → *Enterprise Information System* / *Multimedia*), menolak pasangan tidak valid dengan HTTP `422`.
3. **Akses API Tanpa Session atau CSRF Token Invalid** — Request tanpa login ke `api/mahasiswa.php` harus mengembalikan `401`, dan mutasi (`POST`/`PUT`/`DELETE`) tanpa header `X-CSRF-Token` yang valid harus mengembalikan `403`.
4. **Hasil Pencarian/Filter Kosong & Paginasi** — Ketika filter menghasilkan 0 data, UI harus menampilkan empty state yang jelas dan paginasi tidak boleh error/membagi dengan nol.
5. **CSV Injection & Escaping saat Ekspor CSV** — Ekspor CSV harus menetralkan awalan formula (`=`, `+`, `-`, `@`) dan men-quote field dengan benar agar aman dibuka di Excel.

---

### Task 1: Database Schema, Seeder, & Core Utilities

**Files:**
- Create: `database/.htaccess`
- Create: `database/schema.sql`
- Create: `database/seed.php`
- Create: `src/utils/db.php`
- Create: `src/utils/auth.php`
- Create: `src/utils/response.php`

**Interfaces:**
- Produces in `src/utils/db.php`:
  - `getDbConfig(): array`
  - `getDbConnection(): PDO`
  - `ensureInitialAdmin(PDO $pdo): void`
- Produces in `src/utils/auth.php`:
  - `startSecureSession(): void`
  - `isAdminLoggedIn(): bool`
  - `requireAdminAuth(bool $isApi = false): void`
  - `getCsrfToken(): string`
  - `verifyCsrfToken(?string $token): bool`
- Produces in `src/utils/response.php`:
  - `jsonResponse(array $data, int $status = 200): never`
  - `sanitizeString(?string $value): string`
  - `getAllowedPeminatanMap(): array`
  - `validateMahasiswaInput(array $input): array` (mengembalikan `['valid' => bool, 'errors' => array, 'data' => array]`)

- [ ] **Step 1: Buat `database/.htaccess` dan `database/schema.sql`**
  - `database/.htaccess`: isi `Require all denied` (fallback `Deny from all` untuk Apache 2.2) agar skrip database tidak dapat diakses langsung lewat browser.
  - `database/schema.sql`: buat database `db_mahasiswa_itech` (`utf8mb4_unicode_ci`) serta tabel `admins` dan `mahasiswa` sesuai kolom dan tipe pada dokumen desain.

- [ ] **Step 2: Buat `src/utils/db.php`**
  - Implementasikan `getDbConfig(): array` yang membaca `.env` (jika ada) dengan default XAMPP (`host=127.0.0.1`, `port=3306`, `dbname=db_mahasiswa_itech`, `user=root`, `pass=''`).
  - Implementasikan `getDbConnection(): PDO` dengan `PDO::ERRMODE_EXCEPTION` dan `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`.
  - Implementasikan `ensureInitialAdmin(PDO $pdo): void`: cek `SELECT COUNT(*) FROM admins`; jika `0`, masukkan akun default (`username='admin'`, `email='admin@i-tech.ac.id'`, `nama_lengkap='Administrator I-Tech NIIT'`, `role='superadmin'`, `password_hash=password_hash('AdminItech2026!', PASSWORD_DEFAULT)`).

- [ ] **Step 3: Buat `src/utils/auth.php` dan `src/utils/response.php`**
  - `auth.php`: implementasikan `startSecureSession()`, `isAdminLoggedIn()`, `requireAdminAuth(bool $isApi = false)`, `getCsrfToken()`, `verifyCsrfToken(?string $token)` (`hash_equals`).
  - `response.php`: implementasikan `jsonResponse()`, `sanitizeString()`, `getAllowedPeminatanMap()`, dan `validateMahasiswaInput(array $input)` yang memvalidasi NIM, nama, email, no_hp, jenis_kelamin (`L`/`P`), program_studi (`Teknik Informatika`/`Sistem Informasi`), kesesuaian peminatan, jenis_kelas (`Reguler/Hybrid`/`Karyawan`), angkatan (2015–2030), dan status (`Aktif`/`Cuti`/`Lulus`/`Non-Aktif`).

- [ ] **Step 4: Buat `database/seed.php`**
  - Skrip CLI-only (`if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }`) yang membuat database `db_mahasiswa_itech` jika belum ada, mengeksekusi DDL dari `schema.sql`, memanggil `ensureInitialAdmin($pdo)`, dan menyisipkan 10 data mahasiswa sampel I-Tech NIIT secara idempoten (`INSERT IGNORE` berdasarkan `nim`).

- [ ] **Step 5: Verifikasi sintaks & jalankan seeder**
  - Jalankan `php -l` pada semua file PHP di `database/` dan `src/utils/`.
  - Jalankan `php database/seed.php` dan verifikasi output bahwa akun admin dan 10 data mahasiswa sampel berhasil tersimpan di `db_mahasiswa_itech`.

---

### Task 2: Halaman Login Admin, Logout, & Entry Point

**Files:**
- Modify: `index.php`
- Create: `login.php`
- Create: `logout.php`
- Create: `src/app/css/style.css` (bagian base variables & halaman login)

**Interfaces:**
- Consumes from Task 1: `getDbConnection()`, `ensureInitialAdmin()`, `startSecureSession()`, `isAdminLoggedIn()`, `getCsrfToken()`, `verifyCsrfToken()`.

- [ ] **Step 1: Update `index.php`**
  - Panggil `startSecureSession()`; jika `isAdminLoggedIn()` true redirect ke `dashboard.php`, selain itu redirect ke `login.php`.

- [ ] **Step 2: Buat `login.php` dan `logout.php`**
  - `login.php`: jika sudah login, redirect ke `dashboard.php`. Pada `POST`, verifikasi CSRF token, cari admin di tabel `admins` berdasarkan `username` atau `email` menggunakan prepared statement, verifikasi password dengan `password_verify()`, lalu panggil `session_regenerate_id(true)`, simpan `admin_id`, `admin_nama`, `admin_username`, `admin_role` di `$_SESSION`, update `last_login = NOW()`, dan redirect ke `dashboard.php`. Jika gagal, tampilkan pesan error Bahasa Indonesia tanpa membocorkan apakah username atau password yang salah.
  - Tampilan `login.php`: branding **STTI NIIT I-Tech**, subjudul *Portal Administrasi Data Mahasiswa*, input username/email, input password dengan toggle lihat/sembunyikan password (vanilla JS), dan footer alamat kampus (`Jl. Asem 2 No. 22, Cipete, Jakarta Selatan`).
  - `logout.php`: hapus seluruh data `$_SESSION`, hapus cookie session, hancurkan session, lalu redirect ke `login.php`.

- [ ] **Step 3: Buat dasar `src/app/css/style.css`**
  - Definisikan CSS custom properties (tema biru/navy akademik I-Tech NIIT, tipografi sistem bersih, shadow & radius modern) serta styling lengkap halaman login yang responsif.

- [ ] **Step 4: Verifikasi sintaks & alur login**
  - Jalankan `php -l index.php login.php logout.php`.
  - Uji login melalui HTTP request/browser: pastikan kredensial salah ditolak dengan pesan Bahasa Indonesia, dan kredensial default (`admin` / `AdminItech2026!`) berhasil masuk dan membuat session.

---

### Task 3: API Manajemen Mahasiswa & Ekspor CSV (`api/mahasiswa.php`)

**Files:**
- Create: `api/mahasiswa.php`
- Create: `tests/test_api_mahasiswa.php` (skrip verifikasi CLI/HTTP sementara atau test runner)

**Interfaces:**
- Consumes from Task 1: `getDbConnection()`, `requireAdminAuth(true)`, `verifyCsrfToken()`, `jsonResponse()`, `sanitizeString()`, `validateMahasiswaInput()`.
- Produces HTTP JSON/CSV endpoints at `api/mahasiswa.php`:
  - `GET /api/mahasiswa.php` (list + filter + search + paginasi + `stats`)
  - `GET /api/mahasiswa.php?action=detail&id={id}`
  - `GET /api/mahasiswa.php?action=export` (CSV UTF-8 BOM)
  - `POST /api/mahasiswa.php` (create, header `X-CSRF-Token`)
  - `PUT /api/mahasiswa.php` (update, header `X-CSRF-Token`)
  - `DELETE /api/mahasiswa.php` (delete, header `X-CSRF-Token`)

- [ ] **Step 1: Tulis skrip verifikasi `tests/test_api_mahasiswa.php`**
  - Uji akses tanpa session -> `401`.
  - Uji mutasi tanpa CSRF token -> `403`.
  - Uji `POST` valid -> `201`, data tersimpan.
  - Uji `POST` NIM duplikat -> `409`.
  - Uji `POST` kombinasi prodi-peminatan tidak cocok -> `422`.
  - Uji `GET` dengan `search`, filter `program_studi`, `status`, dan `page` -> hasil & statistik sesuai.
  - Uji `PUT` update data -> `200`, data berubah.
  - Uji `GET action=export` -> header `text/csv`, formula `=CMD` dinetralkan dengan prefix `'`.
  - Uji `DELETE` -> `200`, data terhapus.

- [ ] **Step 2: Implementasikan `api/mahasiswa.php`**
  - Panggil `requireAdminAuth(true)` di awal.
  - Untuk `POST`, `PUT`, `DELETE`, wajibkan `verifyCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)` (`403` jika gagal).
  - Implementasikan query filter dinamis dengan prepared statement (parameter binding penuh), hitung statistik agregat (`total`, `aktif`, `cuti`, `lulus`, `non_aktif`, sebaran prodi, sebaran kelas), tangkap `PDOException` kode `23000` (duplicate entry) menjadi HTTP `409`, dan implementasikan fungsi `escapeCsvCell()` untuk ekspor CSV.

- [ ] **Step 3: Jalankan verifikasi `api/mahasiswa.php`**
  - Jalankan `php -l api/mahasiswa.php` dan jalankan skrip uji untuk memastikan seluruh skenario (401, 403, 409, 422, CRUD, filter, CSV) lulus.

---

### Task 4: Dashboard Admin UI, Komponen, & Interaksi JavaScript

**Files:**
- Create: `dashboard.php`
- Create: `src/components/sidebar.php`
- Create: `src/components/topbar.php`
- Create: `src/components/modal_mahasiswa.php`
- Modify: `src/app/css/style.css` (tambahkan styling dashboard, sidebar, stat cards, tabel, modal, toast, responsif)
- Create: `src/app/js/dashboard.js`

**Interfaces:**
- Consumes from Task 1: `requireAdminAuth(false)`, `getCsrfToken()`.
- Consumes from Task 3: `api/mahasiswa.php` endpoints.

- [ ] **Step 1: Buat komponen UI (`sidebar.php`, `topbar.php`, `modal_mahasiswa.php`)**
  - `sidebar.php`: branding I-Tech NIIT, menu navigasi (*Ringkasan & Data Mahasiswa*, *Tambah Mahasiswa*, *Ekspor CSV*), dan info kampus.
  - `topbar.php`: judul halaman, nama & role admin dari `$_SESSION`, serta tombol *Keluar* (`logout.php`).
  - `modal_mahasiswa.php`: modal Form Tambah/Edit Mahasiswa (field lengkap + dropdown *Peminatan* yang berubah otomatis sesuai *Program Studi*), modal Detail Mahasiswa, dan modal Konfirmasi Hapus.

- [ ] **Step 2: Buat `dashboard.php`**
  - Panggil `requireAdminAuth(false)` di paling atas.
  - Render layout sidebar + topbar, 4 kartu statistik (Total Mahasiswa, Aktif, Cuti, Lulus), ringkasan sebaran Program Studi & Jenis Kelas, toolbar pencarian & filter (Prodi, Kelas, Angkatan, Status, tombol Tambah & Ekspor CSV), tabel data mahasiswa, area paginasi, container toast notifikasi, serta menyisipkan CSRF token via `<meta name="csrf-token" ...>`.

- [ ] **Step 3: Lengkapi `src/app/css/style.css` dan buat `src/app/js/dashboard.js`**
  - `style.css`: tata letak dashboard grid/flex, sidebar responsif (collapsible di mobile), badge status berwarna (Aktif hijau, Cuti kuning, Lulus biru, Non-Aktif abu), modal backdrop, dan toast.
  - `dashboard.js`:
    - Helper `escapeHtml()` untuk mencegah XSS saat merender baris tabel & modal detail.
    - Fetch `api/mahasiswa.php` saat load, pencarian (debounce 300ms), perubahan filter, dan klik paginasi.
    - Handler form Tambah/Edit (`POST`/`PUT` dengan header `X-CSRF-Token`), update opsi `peminatan` dinamis berdasarkan `program_studi`, handler Detail, handler Hapus (`DELETE`), handler Ekspor CSV (membawa query filter aktif), dan toast feedback Bahasa Indonesia.

- [ ] **Step 4: Verifikasi menyeluruh (Sintaks, Fungsionalitas, & Browser)**
  - Jalankan `php -l` pada semua file PHP.
  - Uji end-to-end di browser pada `http://localhost/database-mahasiswa-i-tech-niit/`: login dengan `admin` / `AdminItech2026!`, cek statistik & tabel, tambah mahasiswa baru, cari & filter, edit mahasiswa, lihat detail, hapus mahasiswa, ekspor CSV, dan logout.

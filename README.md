# Sistem Admin Data Induk Mahasiswa — STTI NIIT I-Tech

Portal administrasi internal berbahasa Indonesia untuk mengelola data induk mahasiswa **Sekolah Tinggi Teknologi Informasi NIIT (STTI NIIT I-Tech)**. Dibangun menggunakan native PHP, CSS, JavaScript, MySQL, serta Chart.js untuk visualisasi statistik dashboard.

---

## Prasyarat

Pastikan perangkat lokal sudah terpasang:

- **XAMPP** (dengan **Apache**, **MySQL**, dan **PHP 8.x**)
- **Web browser** modern (Chrome, Edge, Firefox, dll.)
- **Git** (opsional, jika mengambil project melalui clone repository)

---

## Cara Setup & Menjalankan di Laptop Lokal

### 1. Letakkan Project di Folder `htdocs`

Clone atau salin folder project ke dalam direktori `htdocs` milik XAMPP.

Contoh path di Windows:
```text
C:\xampp\htdocs\database-mahasiswa-i-tech-niit
```

### 2. Jalankan Apache & MySQL

1. Buka **XAMPP Control Panel**.
2. Klik **Start** pada modul **Apache** dan **MySQL** (pastikan MySQL berjalan di port default `3306`).

### 3. Konfigurasi `.env` (Opsional)

Secara default (`src/utils/db.php`), aplikasi terhubung ke MySQL XAMPP dengan konfigurasi berikut:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=db_mahasiswa_itech
DB_USER=root
DB_PASS=
```

Jika pengaturan MySQL di laptop Anda berbeda (misalnya menggunakan password root atau port lain), isi file `.env` di root project dengan variabel di atas sesuai konfigurasi lokal Anda.

### 4. Inisialisasi Database & Data Awal

Pilih salah satu cara berikut:

#### Cara A: Menggunakan CLI PHP (Direkomendasikan)

Buka terminal/Command Prompt/PowerShell di folder root project, lalu jalankan:

```bash
php database/seed.php
```

Skrip ini akan otomatis:
- Membuat database `db_mahasiswa_itech` dan tabel `admins` serta `mahasiswa` dari `database/schema.sql`.
- Membuat akun admin awal.
- Mengisi 10 data sampel mahasiswa.

> Catatan: Jika perintah `php` belum dikenali di terminal Windows, gunakan path PHP dari XAMPP, misalnya `C:\xampp\php\php.exe database/seed.php`.

#### Cara B: Manual melalui phpMyAdmin

1. Buka `http://localhost/phpmyadmin` di browser.
2. Import file `database/schema.sql` untuk membuat database `db_mahasiswa_itech` beserta tabelnya.
3. Akun admin awal akan dibuat otomatis saat halaman login pertama kali dibuka.

### 5. Buka Aplikasi di Browser

Akses alamat berikut:

```text
http://localhost/database-mahasiswa-i-tech-niit/
```

### 6. Masuk dengan Akun Admin Awal

Gunakan kredensial default berikut pada halaman login:

- **Username / Email:** `admin` atau `admin@i-tech.ac.id`
- **Password:** `AdminItech2026!`

---

## Menjalankan Pengujian API (Opsional)

Untuk memverifikasi endpoint API mahasiswa (`api/mahasiswa.php`), pastikan **Apache** dan **MySQL** dalam kondisi aktif serta database sudah diinisialisasi, lalu jalankan:

```bash
php tests/test_api_mahasiswa.php
```

---

## Struktur Singkat Project

- `index.php`, `login.php`, `dashboard.php`, `logout.php` — Halaman utama aplikasi dan autentikasi admin.
- `api/mahasiswa.php` — Controller API JSON untuk routing request `GET`, `POST`, `PUT`, dan `DELETE`.
- `database/schema.sql` & `database/seed.php` — Skema tabel MySQL dan seeder data awal.
- `src/models/` — Query database terpisah per entitas (`mahasiswa_model.php`, `admin_model.php`).
- `src/utils/` — Utilitas backend: koneksi DB (`db.php`), autentikasi & CSRF (`auth.php`), respons JSON (`response.php`), validasi input (`validator.php`), dan ekspor CSV (`csv.php`).
- `src/components/` — Komponen tampilan PHP modular (`sidebar.php`, `topbar.php`, `stats_cards.php`, `charts_section.php`, `mahasiswa_table.php`, `profile_view.php`, `modal_mahasiswa.php`).
- `src/app/` — Asset CSS (`css/style.css`), gambar (`img/logo-itech.png`), dan JavaScript ES Modules (`js/dashboard.js` beserta modul di `js/modules/`: `config.js`, `utils.js`, `api.js`, `charts.js`, `table.js`, `modal.js`).
- `tests/test_api_mahasiswa.php` — Pengujian otomatis endpoint API mahasiswa.

# Desain Sistem Admin Kampus I-Tech NIIT — Manajemen Data Mahasiswa

Tanggal: 2026-12-11
Status: Draft (Menunggu Review & Persetujuan)

## 1. Tujuan & Konteks

Membangun portal admin khusus kampus **STTI NIIT I-Tech** (`https://www.i-tech.ac.id/`) berbahasa Indonesia untuk kebutuhan operasional admin dalam **mengelola data pokok mahasiswa** secara terpusat.

Aplikasi dibangun menggunakan **native PHP, CSS, JavaScript**, dan **MySQL (`db_mahasiswa_itech`)** di lingkungan XAMPP (`http://localhost/database-mahasiswa-i-tech-niit/`).

## 2. Goals, Non-Goals, dan Anti-Goals

### Goals
1. **Halaman Login Khusus Admin I-Tech NIIT**: Autentikasi aman berbasis `password_hash()` / `password_verify()`, PHP session (`session_regenerate_id`), dan proteksi CSRF.
2. **Akun Admin di Database**: Tabel `admins` di `db_mahasiswa_itech` beserta akun admin awal yang otomatis/mudah dimasukkan ke database (`admin@i-tech.ac.id`).
3. **Dashboard Admin Data Mahasiswa**:
   - Ringkasan statistik kampus (Total Mahasiswa, Mahasiswa Aktif, Cuti, Lulus) serta sebaran per Program Studi (*Teknik Informatika* & *Sistem Informasi*) dan Jenis Kelas (*Reguler/Hybrid* & *Karyawan*).
   - Tabel data mahasiswa dengan pencarian real-time (NIM/nama/email), filter (Program Studi, Jenis Kelas, Angkatan, Status), dan paginasi.
   - Operasi CRUD penuh: Tambah, Detail, Ubah (via modal), dan Hapus (dengan konfirmasi).
   - Ekspor data mahasiswa terfilter ke format CSV.
4. **Identitas Kampus I-Tech NIIT**: Tampilan profesional dengan identitas STTI NIIT I-Tech (Jakarta Selatan), mendukung dua prodi S1 resmi (*Teknik Informatika* dengan peminatan *Networking* / *Mobile Application*; *Sistem Informasi* dengan peminatan *Enterprise Information System* / *Multimedia*).

### Non-Goals
- Tidak mencakup modul nilai/KHS, KRS, jadwal perkuliahan, atau pembayaran kuliah/UKT.
- Tidak mencakup portal login mahasiswa atau dosen.
- Tidak menggunakan framework/library eksternal (tanpa Laravel, Bootstrap, Tailwind CDN, jQuery, atau React).

### Anti-Goals
- Menyimpan password dalam bentuk plain-text, MD5, atau SHA1.
- Menyusun query SQL dengan konkatenasi string langsung dari input user (wajib PDO prepared statements).
- Membiarkan halaman dashboard atau endpoint API mahasiswa dapat diakses tanpa session admin yang terautentikasi.
- Merender input user ke HTML/DOM tanpa escaping (risiko XSS).

## 3. Batasan Teknis (Constraints)
- **Server & Runtime**: XAMPP (Apache + PHP 8.x, MySQL port 3306).
- **Database**: `db_mahasiswa_itech` (koneksi via `.env` atau konfigurasi fallback lokal yang aman).
- **Bahasa**: Seluruh antarmuka, label, validasi, dan pesan sistem menggunakan Bahasa Indonesia.
- **Struktur Direktori**: Memanfaatkan folder `src/` yang sudah ada (`src/app`, `src/components`, `src/utils`), ditambah `database/` dan `api/`.

## 4. Pendekatan Arsitektur (Approaches)

Dua pendekatan yang dipertimbangkan:
1. **Pendekatan A — PHP Multi-Halaman Klasik**: Semua halaman (`login`, `dashboard`, `tambah`, `edit`, `hapus`) di-render penuh oleh PHP dengan form submit tradisional dan reload halaman di setiap aksi.
   - *Trade-off*: Struktur paling sederhana, namun pengalaman admin kurang responsif karena halaman selalu reload saat mencari, memfilter, atau mengubah data.
2. **Pendekatan B — Hybrid PHP + Fetch API (Dipilih)**:
   - Login, proteksi session, dan kerangka halaman di-render oleh PHP (`src/app`, `src/components`, `src/utils`).
   - Interaksi data mahasiswa di dashboard (pencarian, filter, paginasi, tambah/edit lewat modal, hapus, dan statistik) berjalan lewat `fetch()` JavaScript ke endpoint JSON PHP (`api/mahasiswa.php`) menggunakan PDO MySQL.
   - *Trade-off*: Memisahkan layer tampilan dan endpoint API, tetapi memberikan pengalaman admin yang jauh lebih cepat, modern, dan tetap 100% native PHP/CSS/JS.

## 5. Desain Database (`db_mahasiswa_itech`)

### Tabel `admins`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik admin |
| `nama_lengkap` | `VARCHAR(100) NOT NULL` | Nama admin |
| `username` | `VARCHAR(50) NOT NULL UNIQUE` | Username login |
| `email` | `VARCHAR(100) NOT NULL UNIQUE` | Email resmi admin |
| `password_hash` | `VARCHAR(255) NOT NULL` | Hash bcrypt/argon2 dari `password_hash()` |
| `role` | `ENUM('superadmin','admin') DEFAULT 'admin'` | Peran admin |
| `last_login` | `DATETIME NULL` | Waktu login terakhir |
| `created_at` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | Waktu dibuat |

**Akun Admin Awal (Seeder):**
- Username: `admin`
- Email: `admin@i-tech.ac.id`
- Role: `superadmin` (catatan keputusan arsitektur: kolom `role` disimpan untuk informasi profil & kesiapan ekspansi di masa depan; pada versi ini seluruh admin yang login memiliki akses penuh ke manajemen data mahasiswa tanpa halaman manajemen multi-admin terpisah).
- Password default: `AdminItech2026!` (di-hash via PHP `password_hash()` saat inisialisasi/seeding)

### Tabel `mahasiswa`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik record |
| `nim` | `VARCHAR(20) NOT NULL UNIQUE` | Nomor Induk Mahasiswa |
| `nama_lengkap` | `VARCHAR(120) NOT NULL` | Nama lengkap mahasiswa |
| `email` | `VARCHAR(100) NOT NULL UNIQUE` | Email mahasiswa |
| `no_hp` | `VARCHAR(20) NOT NULL` | Nomor telepon/WhatsApp |
| `jenis_kelamin` | `ENUM('L','P') NOT NULL` | Laki-laki / Perempuan |
| `program_studi` | `ENUM('Teknik Informatika','Sistem Informasi') NOT NULL` | Prodi resmi I-Tech NIIT |
| `peminatan` | `VARCHAR(60) NOT NULL` | Peminatan sesuai prodi |
| `jenis_kelas` | `ENUM('Reguler/Hybrid','Karyawan') NOT NULL` | Jenis kelas |
| `angkatan` | `SMALLINT UNSIGNED NOT NULL` | Tahun masuk (misal 2023, 2024, 2025) |
| `status` | `ENUM('Aktif','Cuti','Lulus','Non-Aktif') NOT NULL DEFAULT 'Aktif'` | Status kemahasiswaan |
| `alamat` | `TEXT NULL` | Alamat domisili |
| `created_at` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Waktu terakhir diubah |

**Data Sampel Awal**: 10 data mahasiswa contoh lintas program studi, peminatan, kelas, angkatan, dan status agar dashboard langsung menampilkan statistik dan tabel yang hidup saat pertama kali dibuka.

## 6. Rancangan Struktur & Alur Aplikasi

```text
database-mahasiswa-i-tech-niit/
├── index.php                  # Entry point: redirect ke dashboard.php (jika login) atau login.php
├── login.php                  # Halaman login khusus Admin I-Tech NIIT
├── logout.php                 # Hapus session & redirect ke login.php
├── dashboard.php              # Halaman utama dashboard admin data mahasiswa
├── database/
│   ├── schema.sql             # DDL tabel admins & mahasiswa
│   └── seed.php               # Skrip PHP idempoten untuk setup DB, akun admin, & data sampel
├── api/
│   └── mahasiswa.php          # Endpoint JSON (GET list/detail/stats/csv, POST, PUT, DELETE)
└── src/
    ├── utils/
    │   ├── db.php             # Koneksi PDO MySQL (baca .env / default XAMPP)
    │   ├── auth.php           # Helper session, login check, CSRF token
    │   └── response.php       # Helper JSON response & sanitasi/validasi
    ├── components/
    │   ├── sidebar.php        # Sidebar navigasi dashboard
    │   ├── topbar.php         # Header profil admin & tombol logout
    │   └── modal_mahasiswa.php# Modal Tambah/Edit, Modal Detail, & Modal Konfirmasi Hapus
    └── app/
        ├── css/
        │   └── style.css      # Styling login & dashboard (tema biru/navy I-Tech NIIT)
        └── js/
            └── dashboard.js   # Fetch API, filter/search live, modal CRUD, toast notifikasi
```

### Alur Keamanan & Interaksi
1. **Inisialisasi Database**:
   - `database/schema.sql` berisi DDL pembuatan database `db_mahasiswa_itech` serta tabel `admins` dan `mahasiswa`.
   - `database/seed.php` dijalankan via CLI (`php database/seed.php`) saat proses setup untuk membuat database/tabel (jika belum ada) dan memasukkan akun admin default + 10 mahasiswa sampel secara idempoten. Folder `database/` dilindungi dengan `.htaccess` (`Require all denied`) agar tidak bisa diakses langsung lewat browser. Selain itu, saat aplikasi pertama kali dijalankan (`db.php` / `login.php`), jika tabel `admins` masih kosong, aplikasi akan melakukan inisialisasi akun admin default secara otomatis satu kali sebagai pengaman tambahan.
2. **Autentikasi (`login.php`)**: Form menerima username/email dan password + CSRF token. Server memverifikasi lewat `password_verify()`, melakukan `session_regenerate_id(true)`, menyimpan `admin_id`, `admin_nama`, `admin_role` di `$_SESSION`, mencatat `last_login`, lalu mengarahkan ke `dashboard.php`.
3. **Proteksi Halaman & API**: `dashboard.php` dan `api/mahasiswa.php` memanggil `requireAdminAuth()`. Jika tidak terautentikasi, `dashboard.php` me-redirect ke `login.php` dan `api/mahasiswa.php` mengembalikan HTTP `401 Unauthorized`. Semua mutasi (`POST`, `PUT`, `DELETE`) di `api/mahasiswa.php` wajib menyertakan header `X-CSRF-Token` yang valid.
4. **Manajemen Data Mahasiswa (`dashboard.php` + `dashboard.js`)**:
   - Memuat statistik ringkas + data mahasiswa lewat `GET api/mahasiswa.php`.
   - Pencarian (debounced) + filter multi-kriteria (Prodi, Kelas, Angkatan, Status) + paginasi.
   - Modal Tambah/Edit secara otomatis menyesuaikan opsi *Peminatan* ketika admin memilih *Program Studi* (*Teknik Informatika* → *Networking*, *Mobile Application*; *Sistem Informasi* → *Enterprise Information System*, *Multimedia*).
   - Tombol **Ekspor CSV** mengunduh data mahasiswa sesuai filter aktif melalui `api/mahasiswa.php?action=export`.

## 7. Keputusan yang Diserahkan ke Implementor (Builder)
- Palet warna spesifik, tipografi, dan tata letak responsif di `style.css` (selama mempertahankan nuansa akademik modern I-Tech NIIT biru/navy).
- Jumlah baris per halaman untuk paginasi (disarankan 10 baris/halaman).
- Detail pesan toast/validasi UI di `dashboard.js` dan format nama file ekspor CSV.

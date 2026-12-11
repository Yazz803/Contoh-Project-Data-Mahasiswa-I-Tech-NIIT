# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Staf administrasi / BAAK internal Sekolah Tinggi Teknologi Informasi NIIT (STTI NIIT I-Tech) yang bertugas mengelola data induk mahasiswa secara terpusat. Portal mahasiswa, portal dosen, serta pembedaan fitur operasional antar-peran admin belum termasuk dalam cakupan saat ini (seluruh admin terautentikasi memiliki akses penuh manajemen data mahasiswa).

## Product Purpose

Menyediakan portal administrasi internal berbahasa Indonesia untuk mengelola data induk mahasiswa STTI NIIT I-Tech secara akurat, cepat, dan aman. Keberhasilan diukur dari kemudahan staf admin memverifikasi sebaran mahasiswa per program studi dan jenis kelas, mencari serta menyaring data secara langsung, melakukan operasi CRUD (tambah, lihat detail, ubah, hapus) tanpa reload halaman penuh, dan mengekspor data terfilter ke CSV.

## Positioning

Portal data induk mahasiswa internal khusus STTI NIIT I-Tech yang berjalan ringan di lingkungan XAMPP menggunakan native PHP, CSS, JavaScript, MySQL, serta library eksternal **Chart.js** untuk visualisasi grafik dashboard, dengan alur kerja hybrid (halaman utama PHP terproteksi session + interaksi dashboard berbasis Fetch API JSON).

## Operating Context

- **Lingkungan Utama:** Desktop kantor administrasi kampus sebagai perangkat utama, dengan dukungan responsif untuk tablet dan ponsel saat dibutuhkan.
- **Server & Runtime:** XAMPP lokal (`http://localhost/database-mahasiswa-i-tech-niit/`) dengan PHP 8.x dan MySQL `db_mahasiswa_itech` (port 3306).
- **Alur Kerja Admin:** Login admin terverifikasi -> ringkasan statistik kampus & sebaran prodi/kelas -> pencarian/filter/paginasi tabel mahasiswa -> detail/tambah/ubah lewat modal atau hapus dengan konfirmasi -> ekspor CSV terfilter.

## Capabilities and Constraints

- **Kapabilitas Inti:**
  - Autentikasi admin berbasis `password_hash()` / `password_verify()`, regenerasi session ID, dan proteksi CSRF.
  - Ringkasan statistik kampus (Total, Aktif, Cuti, Lulus) serta sebaran Program Studi (*Teknik Informatika* & *Sistem Informasi*) dan Jenis Kelas (*Reguler/Hybrid* & *Karyawan*).
  - Tabel mahasiswa dengan pencarian (NIM, nama, email), filter (Program Studi, Jenis Kelas, Angkatan, Status), paginasi, CRUD penuh via modal, dan ekspor CSV terfilter.
- **Batasan Teknis & Arsitektur:**
  - Menggunakan native PHP, CSS, dan JavaScript tanpa framework (tanpa Laravel, Bootstrap, Tailwind, jQuery, atau React), dengan pengecualian library eksternal **Chart.js** untuk visualisasi grafik pada halaman dashboard.
  - Wajib PDO prepared statements dan output escaping untuk mencegah SQL injection dan XSS; endpoint API dan dashboard wajib terproteksi session admin.
  - Seluruh antarmuka, label, validasi, dan pesan sistem menggunakan Bahasa Indonesia.
- **Di Luar Cakupan (Non-Goals):**
  - Tidak mencakup modul nilai/KHS, KRS, jadwal perkuliahan, atau pembayaran kuliah/UKT.
  - Tidak mencakup portal login mahasiswa atau dosen.

## Brand Commitments

- **Identitas Resmi (Mengikat):** Sekolah Tinggi Teknologi Informasi NIIT (STTI NIIT I-Tech), Cipete, Cilandak, Jakarta Selatan (`https://www.i-tech.ac.id/`).
- **Struktur Akademik Resmi:** Dua program studi S1 (*Teknik Informatika* dengan peminatan *Networking* / *Mobile Application*; *Sistem Informasi* dengan peminatan *Enterprise Information System* / *Multimedia*) dan dua jenis kelas (*Reguler/Hybrid* dan *Karyawan*).
- **Bahasa:** Bahasa Indonesia di seluruh antarmuka dan pesan sistem.
- **Aset Resmi:** Logo kampus pada `src/app/img/logo-itech.png`.

## Evidence on Hand

- `database/schema.sql` & `database/seed.php` — skema tabel `admins` dan `mahasiswa` beserta 10 data sampel mahasiswa dan akun admin awal (`admin@i-tech.ac.id`).
- `src/app/img/logo-itech.png` — aset logo resmi STTI NIIT I-Tech.
- `docs/superpowers/specs/2026-12-11-admin-dashboard-itech-design.md` — spesifikasi arsitektur, keamanan, dan cakupan sistem.
- `tests/test_api_mahasiswa.php` — pengujian endpoint API mahasiswa.
- **Ketiadaan Data:** Tidak ada testimoni publik, metrik pemasaran, atau data mahasiswa produksi sungguhan di repositori; seluruh angka statistik berasal dari database MySQL lokal dan tidak boleh dipalsukan di antarmuka.

## Product Principles

1. **Keamanan & Integritas Data Terlebih Dahulu:** Autentikasi session, proteksi CSRF, prepared statements, dan validasi input tidak boleh dilewati demi kenyamanan.
2. **Operasional Cepat & Terpusat:** Pencarian, filter, paginasi, dan CRUD data mahasiswa berjalan responsif tanpa memaksa admin berpindah-pindah halaman.
3. **Kesesuaian Identitas Kampus:** Terminologi akademik, program studi, peminatan, dan alamat selalu merujuk pada standar resmi STTI NIIT I-Tech dalam Bahasa Indonesia.
4. **Kesederhanaan Native Stack:** Tetap ringan, mudah dipelihara, dan berjalan langsung di XAMPP tanpa build step (library eksternal dibatasi hanya pada Chart.js).

## Accessibility & Inclusion

- Antarmuka harus tetap dapat digunakan dengan nyaman di layar desktop kantor maupun secara responsif di tablet/ponsel.
- Pertahankan struktur semantik HTML, label formulir/filter yang jelas (`aria-label`), kontras teks yang terbaca, serta dukungan navigasi keyboard untuk formulir login, tabel, dan modal.

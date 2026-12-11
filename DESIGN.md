---
name: STTI NIIT I-Tech — Portal Data Mahasiswa
description: Sistem desain terang, bersih, dan ramah operasional bergaya Soft Daylight EdTech untuk portal administrasi data induk mahasiswa STTI NIIT I-Tech.
colors:
  electric-cobalt: "#2563eb"
  cobalt-deep: "#1d4ed8"
  cobalt-soft: "#eff6ff"
  sky-mist: "#e0ecff"
  daylight-canvas: "#f5f7fb"
  pure-surface: "#ffffff"
  subtle-surface: "#f8fafc"
  ink-slate: "#0f172a"
  body-slate: "#334155"
  muted-slate: "#64748b"
  hairline-border: "#e2e8f0"
  soft-border: "#eef2f7"
  mint-tint: "#ecfdf5"
  mint-ink: "#15803d"
  lavender-tint: "#f5f3ff"
  lavender-ink: "#6d28d9"
  amber-tint: "#fffbeb"
  amber-ink: "#b45309"
  crimson-tint: "#fef2f2"
  crimson-ink: "#b91c1c"
typography:
  display:
    fontFamily: "'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif"
    fontSize: "1.75rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.02em"
  headline:
    fontFamily: "'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.3
    letterSpacing: "-0.015em"
  title:
    fontFamily: "'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "-0.01em"
  body:
    fontFamily: "'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0em"
  label:
    fontFamily: "'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.35
    letterSpacing: "0.01em"
rounded:
  sm: "8px"
  md: "12px"
  lg: "16px"
  pill: "9999px"
spacing:
  xs: "6px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
components:
  button-primary:
    backgroundColor: "{colors.electric-cobalt}"
    textColor: "{colors.pure-surface}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "10px 18px"
  button-primary-hover:
    backgroundColor: "{colors.cobalt-deep}"
    textColor: "{colors.pure-surface}"
  button-secondary:
    backgroundColor: "{colors.pure-surface}"
    textColor: "{colors.body-slate}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "10px 16px"
  button-danger:
    backgroundColor: "{colors.crimson-ink}"
    textColor: "{colors.pure-surface}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "10px 16px"
  card-surface:
    backgroundColor: "{colors.pure-surface}"
    textColor: "{colors.ink-slate}"
    rounded: "{rounded.lg}"
    padding: "20px"
  input-field:
    backgroundColor: "{colors.pure-surface}"
    textColor: "{colors.ink-slate}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "10px 12px"
  nav-item:
    backgroundColor: "{colors.pure-surface}"
    textColor: "{colors.muted-slate}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "10px 14px"
  nav-item-active:
    backgroundColor: "{colors.electric-cobalt}"
    textColor: "{colors.pure-surface}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "10px 14px"
  badge-aktif:
    backgroundColor: "{colors.mint-tint}"
    textColor: "{colors.mint-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
  badge-cuti:
    backgroundColor: "{colors.amber-tint}"
    textColor: "{colors.amber-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
  badge-lulus:
    backgroundColor: "{colors.cobalt-soft}"
    textColor: "{colors.cobalt-deep}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
  badge-nonaktif:
    backgroundColor: "{colors.subtle-surface}"
    textColor: "{colors.muted-slate}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
---

# Design System: STTI NIIT I-Tech — Portal Data Mahasiswa

## Overview

**Creative North Star: "The Daylight Campus Desk"**

Antarmuka portal administrasi STTI NIIT I-Tech mengadopsi estetika SaaS akademik modern yang terang, lapang, dan terstruktur—terinspirasi oleh ruang kerja pagi yang rapi dan bebas beban visual. Alih-alih sidebar gelap yang berat atau panel penuh garis tegas, seluruh kanvas menggunakan latar abu-abu sejuk lembut (`daylight-canvas`) dengan kartu-kartu putih bersih (`pure-surface`), sudut membulat ramah, dan sentuhan warna pastel terukur untuk membedakan kategori metrik sekilas pandang.

Sistem ini dirancang khusus untuk mode **Operate**: staf BAAK dan admin kampus menghabiskan berjam-jam memindai NIM, menyaring angkatan, memperbarui status mahasiswa, dan mengekspor laporan CSV. Kejelasan hierarki, keterbacaan tabel, dan konsistensi kontrol jauh lebih diutamakan daripada ornamen dekoratif. Warna biru kobalt elektrik (`electric-cobalt`) berperan sebagai jangkar aksi utama dan penanda navigasi aktif, sementara nuansa pastel (biru langit, mint, lavender, dan amber hangat) memberi sinyal semantik yang tenang tanpa melelahkan mata.

**Key Characteristics:**
- **Bright White Chrome:** Sidebar dan topbar menggunakan permukaan putih bersih dengan pembatas tipis (`soft-border`), menggantikan blok warna gelap penuh.
- **Pastel-Tinted KPI Cards:** Kartu ringkasan statistik memakai sapuan latar pastel halus dan lencana ikon membulat agar 4 metrik utama langsung terbaca dalam satu lirikan.
- **Crisp Data Workspace:** Panel tabel mahasiswa dan sebaran prodi berdiri di atas kartu putih beradius `16px` dengan spasi bernapas dan kontras teks tinggi.
- **Native Zero-Build Simplicity:** Seluruh token CSS custom properties dan komponen ditulis dalam native CSS tanpa framework eksternal, ringan di XAMPP.

## Colors

Palet warna berpusat pada biru kobalt akademik sebagai aksen tunggal yang tegas, ditopang oleh netral sejuk yang bersih serta empat tint pastel lembut untuk status dan kartu metrik.

### Primary
- **Electric Cobalt** (`#2563eb`): Warna aksi utama pada tombol primer, item navigasi aktif, tautan interaktif, dan bilah progres utama.
- **Cobalt Deep** (`#1d4ed8`): Status hover untuk tombol primer serta teks kontras tinggi pada lencana status *Lulus*.
- **Cobalt Soft** (`#eff6ff`): Latar lembut untuk kartu selamat datang/banner ringkas, lencana status *Lulus*, dan sorotan filter aktif.
- **Sky Mist** (`#e0ecff`): Gradasi pendamping banner sambutan dan lencana ikon kartu metrik *Total Mahasiswa*.

### Secondary
- **Mint Tint** (`#ecfdf5`) & **Mint Ink** (`#15803d`): Digunakan pada kartu metrik mahasiswa *Aktif* dan pill status `Aktif`.
- **Lavender Tint** (`#f5f3ff`) & **Lavender Ink** (`#6d28d9`): Digunakan pada aksen kartu metrik *Program Studi / Kelas* dan ikon penunjang analitik.
- **Amber Tint** (`#fffbeb`) & **Amber Ink** (`#b45309`): Digunakan pada kartu metrik mahasiswa *Cuti* dan pill status `Cuti`.
- **Crimson Tint** (`#fef2f2`) & **Crimson Ink** (`#b91c1c`): Khusus untuk tombol aksi destruktif (`Hapus`), pesan error validasi, dan peringatan konfirmasi.

### Neutral
- **Daylight Canvas** (`#f5f7fb`): Latar belakang utama area konten dashboard agar kartu putih tampak terangkat secara alami.
- **Pure Surface** (`#ffffff`): Permukaan kartu, sidebar, topbar, modal dialog, dan input formulir.
- **Subtle Surface** (`#f8fafc`): Latar header tabel, footer paginasi, kolom profil read-only, dan pill status `Nonaktif`.
- **Ink Slate** (`#0f172a`): Teks utama (judul halaman, angka KPI, nama mahasiswa, nilai NIM).
- **Body Slate** (`#334155`): Label formulir, teks isi tabel, dan tombol sekunder.
- **Muted Slate** (`#64748b`): Subjudul topbar, teks sekunder (email mahasiswa, catatan KPI), dan ikon navigasi tidak aktif.
- **Hairline Border** (`#e2e8f0`) & **Soft Border** (`#eef2f7`): Garis tepi input, pembatas kartu, dan pemisah baris tabel yang nyaris tak terasa.

### Named Rules
- **The One-Accent Anchor Rule.** Biru kobalt (`electric-cobalt`) dipakai ≤15% pada satu layar—hanya untuk tombol CTA utama, menu aktif, dan indikator progres kunci agar fokus admin tidak terpecah.
- **The Tinted-Metric Rule.** Warna pastel (mint, lavender, amber) hanya boleh hadir sebagai latar lembut kartu KPI, lencana ikon, atau pill status; jangan pernah menjadikannya latar belakang seluruh halaman atau tabel.

## Typography

**Display Font:** `'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif`
**Body Font:** `'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif`
**Label/Mono Font:** `Consolas, Monaco, 'Courier New', monospace` (khusus kode NIM)

**Character:** Bersih, geometris-humanis, dan sangat terbaca pada ukuran kecil di tabel padat. Ketebalan ekstra (`700`) dipakai selektif pada angka KPI dan judul panel, sementara bobot reguler-medium menjaga ritme pemindaian data tetap ringan.

### Hierarchy
- **Display** (`700`, `1.75rem` / `28px`, `1.2`): Angka statistik utama pada kartu KPI dan judul panel sambutan.
- **Headline** (`700`, `1.25rem` / `20px`, `1.3`): Judul halaman di topbar (`Dashboard Data Mahasiswa`) dan judul kartu login.
- **Title** (`700`, `0.9375rem` / `15px`, `1.4`): Judul panel kartu (`Sebaran Program Studi`, `Daftar Mahasiswa`) dan header modal.
- **Body** (`400`, `0.875rem` / `14px`, `1.5`): Teks sel tabel, label navigasi, input formulir, dan deskripsi ringkas.
- **Label** (`600`, `0.75rem` / `12px`, `1.35`): Header kolom tabel, pill status, catatan kaki KPI, dan teks bantuan.

### Named Rules
- **The Tabular-NIM Rule.** Seluruh kode NIM dan angka statistik di dalam tabel maupun kartu KPI wajib konsisten sejajar (gunakan `font-variant-numeric: tabular-nums` dan font monospace untuk NIM).

## Layout

Aplikasi menggunakan struktur **Two-Zone App Shell** dengan sidebar kiri tetap selebar `260px` dan area utama fleksibel (`1fr`):
- **Sidebar (`260px`):** Latar putih bersih dengan garis pemisah kanan `1px solid #eef2f7`, logo resmi STTI NIIT I-Tech di bagian atas, daftar navigasi berjarak `6px`, dan identitas alamat kampus di bagian bawah. Pada viewport `≤960px`, sidebar berubah menjadi drawer geser yang dipicu tombol menu mobile.
- **Topbar (`sticky`, `padding: 14px 28px`):** Berisi judul halaman di kiri serta chip profil admin (avatar inisial + nama + peran + tombol `Keluar`) di kanan.
- **Content Grid (`padding: 24px 28px 40px`, `gap: 20px`):**
  1. **Welcome / Quick Context Banner** (opsional/ringkas): Salam operasional dan ringkasan cepat kampus.
  2. **KPI Stats Grid:** 4 kolom sama rata (`repeat(4, minmax(0, 1fr))`, `gap: 16px`) untuk *Total Mahasiswa*, *Aktif*, *Cuti*, dan *Lulus*; turun menjadi 2 kolom di tablet (`≤960px`) dan 1 kolom di ponsel (`≤600px`).
  3. **Breakdown Grid:** 2 kolom sejajar (`repeat(2, minmax(0, 1fr))`) untuk *Sebaran Program Studi* dan *Sebaran Jenis Kelas*.
  4. **Data Table Panel:** Lebar penuh (`100%`) dengan toolbar pencarian + 4 filter dropdown + tombol aksi (`Ekspor CSV`, `+ Tambah Mahasiswa`), tabel responsif horizontal, dan footer paginasi.

## Elevation & Depth

Sistem ini memakai pendekatan **Soft-Layered Hybrid**: kedalaman dibangun melalui kontras antara kanvas abu-abu sejuk (`#f5f7fb`) dan permukaan kartu putih (`#ffffff`), diperkuat oleh garis tepi tipis `1px` dan bayangan ambient yang sangat halus. Kartu tidak mengambang agresif; bayangan hanya meningkat saat interaksi hover atau pada modal dialog.

### Shadow Vocabulary
- **Card Ambient** (`box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04)`): Bayangan default pada kartu statistik, panel grafik sebaran, dan panel tabel.
- **Card Hover** (`box-shadow: 0 8px 24px rgba(37, 99, 235, 0.08)`): Bayangan lembut saat pointer melintasi kartu interaktif atau baris aksi cepat.
- **Modal Overlay** (`box-shadow: 0 20px 45px rgba(15, 23, 42, 0.16)`): Kedalaman tinggi khusus untuk modal form mahasiswa, modal detail, konfirmasi hapus, dan toast notifikasi.

### Named Rules
- **The Whisper-Border Rule.** Setiap kartu putih wajib memiliki garis tepi tipis (`1px solid #eef2f7`) alih-alih bayangan gelap pekat, menjaga kesan ringan dan bersih di layar kantor.

## Shapes

Bahasa bentuk mengutamakan **Friendly Precision**—sudut membulat yang terasa modern dan bersahabat tanpa kehilangan ketegasan struktur tabel data:
- **Large Cards & Panels (`16px`):** Kontainer utama (kartu statistik, panel sebaran, panel tabel, shell login) menggunakan radius `16px`.
- **Navigation Pills & Modals (`12px`):** Item menu sidebar aktif, lencana ikon di dalam kartu KPI, dan dialog modal menggunakan radius `12px`.
- **Controls & Inputs (`8px`):** Tombol aksi, kotak input teks, dropdown filter, dan kotak detail profil menggunakan radius `8px`.
- **Status Badges (`9999px`):** Seluruh pill status mahasiswa (*Aktif*, *Cuti*, *Lulus*, *Nonaktif*) dan chip penghitung berbentuk kapsul penuh.

## Components

### Buttons
- **Shape:** Sudut membulat halus (`8px`).
- **Primary:** Latar `electric-cobalt` (`#2563eb`), teks putih (`#ffffff`), padding `10px 18px`, bobot `600`.
- **Hover / Focus:** Bergeser ke `cobalt-deep` (`#1d4ed8`) dengan ring fokus `0 0 0 3px rgba(37, 99, 235, 0.18)`.
- **Secondary / Danger:** Tombol sekunder berlatar putih dengan border `hairline-border` (`#e2e8f0`) dan teks `body-slate`; tombol hapus memakai `crimson-ink` (`#b91c1c`) dengan teks putih.

### Chips (Status Badges)
- **Style:** Kapsul penuh (`9999px`), padding `4px 10px`, ukuran teks `12px` bobot `600`, tanpa border keras.
- **State:** `Aktif` (`mint-tint` + `mint-ink`), `Cuti` (`amber-tint` + `amber-ink`), `Lulus` (`cobalt-soft` + `cobalt-deep`), `Nonaktif` (`subtle-surface` + `muted-slate`).

### Cards / Containers
- **Corner Style:** `16px` (`rounded.lg`).
- **Background:** `pure-surface` (`#ffffff`), atau sapuan gradasi pastel lembut khusus pada 4 kartu KPI (`cobalt-soft`, `mint-tint`, `lavender-tint`, `amber-tint`).
- **Shadow Strategy:** `Card Ambient` pada kondisi diam, `Card Hover` saat tersorot.
- **Border:** `1px solid #eef2f7`.
- **Internal Padding:** `20px` untuk kartu standar, `18px 20px` untuk kartu KPI.

### Inputs / Fields
- **Style:** Latar putih (`#ffffff`), border `1px solid #e2e8f0`, radius `8px`, padding `10px 12px`, tinggi nyaman disentuh (`~40px`).
- **Focus:** Border berubah ke `electric-cobalt` dengan halo lembut `rgba(37, 99, 235, 0.15)`.
- **Error / Disabled:** Border merah `crimson-ink` dengan latar `crimson-tint` ringan pada pesan error di bawah field.

### Navigation
- **Style:** Sidebar putih (`#ffffff`) dengan item navigasi beradius `12px`, ikon `18px` di kiri teks, dan padding `10px 14px`.
- **States:** Item default memakai teks `muted-slate` (`#64748b`); saat hover muncul latar `subtle-surface` (`#f8fafc`); item aktif menggunakan pill penuh `electric-cobalt` (`#2563eb`) dengan teks putih dan bayangan biru halus.

### Data Table & Modal
- **Data Table:** Header berlatar `subtle-surface` (`#f8fafc`) dengan teks `muted-slate` (`12px`, `700`), sel berjarak lega (`13px 16px`), hover baris lembut (`#f8fafc`), dan footer paginasi terintegrasi.
- **Modal:** Backdrop gelap transparan (`rgba(15, 23, 42, 0.48)`), dialog putih beradius `16px`, grid formulir 2 kolom (`14px` gap), dan footer aksi kanan (`Batal` + `Simpan`).

## Do's and Don'ts

### Do:
- **Do** pertahankan sidebar berlatar putih bersih dengan item aktif biru kobalt pill (`#2563eb`) agar konsisten dengan gaya *Daylight Campus Desk*.
- **Do** gunakan sapuan pastel berbeda (biru, mint, lavender, amber) pada 4 kartu KPI beserta lencana ikon membulat untuk membedakan status sekilas pandang.
- **Do** jaga seluruh label, placeholder, validasi, dan status tetap dalam Bahasa Indonesia sesuai identitas resmi STTI NIIT I-Tech.
- **Do** gunakan `1px solid #eef2f7` dan bayangan ambient ringan alih-alih garis pemisah tabel yang tebal atau gelap.

### Don't:
- **Don't** kembalikan sidebar atau latar halaman menjadi navy gelap pekat yang membuat ruang kerja terasa berat.
- **Don't** tambahkan modul fiktif di luar cakupan `PRODUCT.md` (seperti jadwal kuliah, kuis AI, tagihan UKT, atau kalender dosen) hanya demi meniru contoh visual.
- **Don't** gunakan framework CSS eksternal (Bootstrap/Tailwind) atau pustaka ikon pihak ketiga; pertahankan native CSS dan SVG inline yang ringan.

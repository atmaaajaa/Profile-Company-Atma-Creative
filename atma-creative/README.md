# Atma Creative — Website Company Profile & CMS Admin (PHP Native + MySQL)

Aplikasi web **Company Profile & Content Management System (CMS)** terpadu untuk **Atma Creative** (Agensi Konsultasi *UI/UX Design & IT Architecture*), dibangun menggunakan **PHP 8 Native (PDO + Prepared Statements)**, **MySQL / MariaDB (`utf8mb4`)**, **CSS3 Responsif**, dan animasi **GSAP 3 + ScrollTrigger** dengan tema visual hangat-minimalis (*warm off-white, soft peach, & terracotta*).

Proyek ini disusun untuk memenuhi ketentuan **Ujian Akhir Semester (UAS) Pemrograman Web Dasar**.

---

## Identitas Proyek & Pengembang

| Keterangan | Detail |
| :--- | :--- |
| **Nama Aplikasi** | Atma Creative — Company Profile & CMS Admin |
| **Mata Kuliah** | Pemrograman Web Dasar (UAS) |
| **Institusi** | Program Studi Informatika / Sistem Informasi |
| **Tim Pengembang** | Tim Atma Creative Dev (Arya Wicaksono, Dian Permatasari, Bima Satria Nugraha, Nadia Safitri) |
| **Stack Backend** | PHP 8.x Native, PDO (`utf8mb4`, `ATTR_EMULATE_PREPARES = false`), PHP Sessions, Password Hashing (`bcrypt`) |
| **Database** | MySQL 8.0+ / MariaDB 10.4+ (`atma_creative_db`) |
| **Frontend & Animasi** | Semantic HTML5, CSS3 Grid & Flexbox, Vanilla ES6+, GSAP + ScrollTrigger, Reusable `ImageUploadDropzone` |

---

## Fitur Utama

### 1. Halaman Publik (`index.php`, `tentang.php`, `layanan.php`, `portofolio.php`, `tim.php`, `kontak.php`)
- **Beranda (`index.php`):**
  - **Hero Banner:** Headline *Visi Kami — Menjadi Mitra Digital Terpercaya*, mockup interaktif 3D laptop Space Gray, 4 kartu *floating*, dan animasi *mouse parallax* GSAP.
  - **Tech Stack Bento Grid:** Ringkasan kapabilitas teknologi *Cloud-Native, Design Systems, Zero-Trust API,* dan *High-Throughput Data*.
  - **Portofolio Pilihan:** Menampilkan 3 proyek terbaru langsung dari database beserta foto/mockup asli hasil upload CMS dan metrik dampak.
  - **Testimoni Klien:** Menampilkan ulasan, foto profil klien, instansi, dan rating bintang `1–5` dari database.
- **Tentang Kami (`tentang.php`):**
  - Hero asimetris dengan foto tim miring (*slanted*), kartu metrik animasi *count-up*, section **Visi & Misi**, dan **Prinsip Kerja Kami** (4 kartu dengan animasi ScrollTrigger).
- **Layanan Kami (`layanan.php`):**
  - Halaman khusus berisi kartu layanan dinamis dari MySQL (lengkap dengan visual layanan, badge skema harga *"Konsultasi Gratis"* atau *"Mulai dari ...: Rp ..."*, dan poin cakupan layanan).
- **Portofolio (`portofolio.php`):**
  - Galeri proyek dengan filter kategori tanpa *reload* halaman dan modal popup rincian studi kasus (`?project=<id>`).
- **Tim Kami (`tim.php`):**
  - Grid 4 kolom responsif dengan foto profil bulat, nama, jabatan, dan *skill pills* vertikal rata tengah dari tabel `teams`.
- **Kontak & Konsultasi (`kontak.php`):**
  - Formulir konsultasi dengan validasi JavaScript real-time + proteksi CSRF & PDO `INSERT` ke tabel `messages`, lengkap dengan kartu kontak, peta lokasi Google Maps, dan tombol WhatsApp.

### 2. Panel Admin CMS (`admin/`)
- **Autentikasi & Keamanan (`admin/login.php`, `admin/logout.php`, `admin/ganti-password.php`):**
  - Verifikasi login berbasis sesi PHP dan `password_verify()` terhadap hash `bcrypt` di tabel `users`, serta proteksi token CSRF pada seluruh aksi POST.
- **Dashboard Overview (`admin/dashboard.php`):**
  - Ringkasan jumlah pesan baru, total layanan, portofolio, anggota tim, bar distribusi status pesan masuk, dan tabel 5 pesan terbaru.
- **Kelola Profil & Kontak (`admin/profil.php`):**
  - Pengelolaan informasi brand, sejarah, visi, kontak, alamat studio, peta **Google Maps** (embed URL/`<iframe>` & link *"Buka di Maps"*), media sosial, serta upload **Logo Utama**, **Foto Hero**, dan **Favicon**.
- **Kelola Layanan (`admin/layanan.php`):**
  - CRUD penuh layanan agensi lengkap dengan **Skema Harga** (*Layanan Berbayar* dengan format Rupiah & satuan paket, atau *Konsultasi Gratis*), urutan tampil, poin cakupan, dan upload visual layanan.
- **Kelola Portofolio (`admin/portofolio.php`):**
  - CRUD proyek & studi kasus dengan validasi unggah gambar/mockup (*drag & drop* `ImageUploadDropzone`) dan sinkronisasi otomatis ke halaman Beranda & `/portofolio.php`.
- **Kelola Tim & Testimoni (`admin/tim.php`):**
  - CRUD anggota tim inti (foto profil bulat + 4 *skill pills*) dan CRUD ulasan testimoni klien (foto klien bulat, rating bintang `1–5`, instansi, kutipan).
- **Pesan Masuk / Inbox (`admin/pesan.php`):**
  - Filter pesan (`Semua`, `Baru`, `Dibaca`, `Selesai`), pencarian kata kunci, modal rincian pesan, pembaruan status, dan tombol balas langsung via WhatsApp.

---

## Struktur Direktori Proyek

```text
Profile Company UTS/
├── admin/                        # Halaman & proses CMS Admin (PHP PDO + Session Guard)
│   ├── includes/
│   │   ├── auth_guard.php        # Proteksi sesi login admin & hitungan badge pesan baru
│   │   ├── layout_start.php      # Sidebar & header shell terpadu CMS
│   │   └── layout_end.php        # Penutup layout & script loader CMS
│   ├── index.php                 # Redirect otomatis ke dashboard / login
│   ├── login.php                 # Halaman autentikasi admin
│   ├── logout.php                # Proses penghancuran sesi logout
│   ├── dashboard.php             # Ringkasan statistik & pesan terbaru
│   ├── profil.php                # Manajemen profil, aset visual brand, & kontak
│   ├── layanan.php               # CRUD layanan, urutan, visual, & skema harga
│   ├── portofolio.php            # CRUD proyek portofolio & upload mockup
│   ├── tim.php                   # CRUD anggota tim inti & testimoni klien
│   ├── pesan.php                 # Manajemen inbox pesan konsultasi
│   └── ganti-password.php        # Pengaturan ubah kata sandi admin
│
├── assets/                       # Aset frontend statis (CSS, JS, Vendor GSAP, Gambar)
│   ├── css/
│   │   ├── globals.css           # Reset, token warna, tombol, navbar, pre-footer & footer
│   │   ├── public.css            # Styling section publik, background kanvas, & responsivitas
│   │   └── admin.css             # Styling dashboard CMS, dropzone upload, & modal
│   ├── js/
│   │   ├── vendor/               # GSAP core & ScrollTrigger plugin
│   │   ├── animations.js         # Timeline & ScrollTrigger seluruh halaman publik
│   │   ├── main.js               # Menu mobile, active state navigasi, & kanvas global
│   │   ├── portfolio.js          # Filter kategori portofolio & modal detail studi kasus
│   │   ├── contact.js            # Validasi real-time form konsultasi kontak
│   │   ├── image-upload.js       # Komponen reusable ImageUploadDropzone (drag & drop)
│   │   └── admin.js              # Interaksi sidebar mobile, modal, & toast CMS
│   └── images/                   # Logo, favicon, foto tim, & mockup bawaan
│
├── config/                       # Konfigurasi & koneksi database
│   ├── database.php              # Koneksi PDO utf8mb4 + loader aman berkas .env
│   ├── database.example.php      # Contoh konfigurasi PDO yang aman tanpa kredensial asli
│   └── app.php                   # Session, CSRF, sanitasi HTML, helper upload & query DB
│
├── database/
│   └── database.sql              # Skrip DDL 8 tabel & data awal (seed) MySQL/MariaDB
│
├── includes/                     # Komponen partial halaman publik
│   ├── header.php                # Navbar global konsisten (Beranda, Tentang, Layanan, Portofolio, Tim, Kontak)
│   └── footer.php                # Footer hangat 4 kolom
│
├── public/
│   ├── favicon.ico
│   ├── logo.svg
│   └── uploads/                  # Penyimpanan file upload admin (dilindungi .htaccess)
│       ├── .htaccess             # Memblokir eksekusi PHP di folder uploads
│       ├── brand/
│       ├── portfolio/
│       ├── services/
│       ├── team/
│       └── testimonials/
│
├── screenshots/                  # Direktori tangkapan layar aplikasi di browser (min. 3 file)
├── index.php                     # Halaman utama (Hero, Tech Stack, Portofolio, Testimoni)
├── tentang.php                   # Halaman Tentang Kami (Hero, Visi & Misi, Prinsip Kerja)
├── layanan.php                   # Halaman Layanan Kami (kartu layanan dinamis & skema harga)
├── portofolio.php                # Halaman Galeri Portofolio & Studi Kasus
├── tim.php                       # Halaman Tim Kami
├── kontak.php                    # Halaman Kontak & Form Konsultasi
├── .env.example                  # Template variabel lingkungan database & aplikasi
├── .gitignore                    # Pengecualian .env, file sensitif, & media upload
└── README.md                     # Dokumentasi proyek
```

---

## Cara Instalasi & Menjalankan Secara Lokal

### Prasyarat
- **Laragon** / **XAMPP** / **Apache + PHP 8.1+** (ekstensi `pdo_mysql` dan `fileinfo` aktif)
- **MySQL 8.0+** atau **MariaDB 10.4+**

### Langkah Setup
1. **Salin proyek ke web root** (misal `D:\Laragon\www\atma-creative` atau `C:\xampp\htdocs\atma-creative`).
2. **Buat konfigurasi `.env`:**
   Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial MySQL lokal Anda:
   ```ini
   APP_NAME="Atma Creative"
   APP_ENV=local
   APP_URL=http://localhost/atma-creative

   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=atma_creative_db
   DB_USER=root
   DB_PASSWORD=
   DB_CHARSET=utf8mb4
   ```
3. **Impor Database:**
   Buka **phpMyAdmin** / **HeidiSQL** / **MySQL CLI**, lalu impor berkas `database/database.sql`:
   ```sql
   SOURCE database/database.sql;
   ```
   Skrip ini otomatis membuat database `atma_creative_db`, 8 tabel (`users`, `site_profiles`, `services`, `portfolios`, `teams`, `testimonials`, `clients`, `messages`), dan data awal.
4. **Jalankan Server & Akses Browser:**
   - **Melalui Laragon / Apache:** Buka `http://localhost/atma-creative/index.php`
   - **Atau via PHP Built-in Server (untuk pengujian cepat):**
     ```bash
     php -S 127.0.0.1:8000
     ```
     Akses publik di `http://127.0.0.1:8000/index.php` dan panel CMS di `http://127.0.0.1:8000/admin/login.php`.

---

## Kredensial Login CMS Admin (Data Seed Awal)

- **URL Login:** `admin/login.php`
- **Email:** `admin@atmacreative.com`
- **Password:** `admin123`

> Setelah berhasil masuk, segera ganti kata sandi melalui menu **Ganti Password** (`admin/ganti-password.php`).

---

## Ketentuan Upload Media & Keamanan

- **Validasi Upload:** Hanya menerima format `PNG`, `JPG`, `JPEG`, dan `WEBP` dengan pemeriksaan *MIME type* asli (`finfo`) dan batas ukuran maksimal `5 MB`.
- **Keamanan Direktori:** Folder `public/uploads/` dilengkapi `.htaccess` untuk mencegah eksekusi file skrip PHP/CGI.
- **Perlindungan Query & Form:** Seluruh query database menggunakan **PDO Prepared Statements** serta token **CSRF** pada setiap pengiriman formulir admin dan kontak.

---

## Screenshot Aplikasi

Simpan minimal **3 tangkapan layar** aplikasi saat berjalan di browser ke dalam folder `screenshots/` (misalnya `01-beranda-layanan.png`, `02-portofolio-tim.png`, dan `03-admin-cms.png`) sebelum melakukan *push* final ke repositori GitHub.

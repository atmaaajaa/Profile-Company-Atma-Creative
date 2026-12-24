# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Maulana JayaKusuma Atmaja
- NIM: 2405101060
- Kelas: 5D
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027

## Deskripsi Aplikasi

Atma Creative adalah aplikasi web company profile dinamis yang menampilkan identitas agensi, visi dan misi, layanan, portofolio, profil tim, testimoni klien, serta informasi kontak. Aplikasi ini dilengkapi dengan panel admin (CMS) untuk mengelola konten dan mengunggah aset gambar secara langsung ke database.

## Teknologi yang Digunakan

- Frontend: HTML, CSS, JavaScript, GSAP
- Backend: PHP Native (PDO dengan Prepared Statements)
- Database: MySQL / MariaDB
- Tools: Visual Studio Code, Laragon, Git & GitHub

## Fitur yang Diimplementasikan

1. Halaman Utama (Company Profile) dengan tampilan minimalis bernuansa hangat dan animasi GSAP.
2. Manajemen Layanan (Services) yang tersimpan di database.
3. Portofolio & Karya untuk menampilkan galeri proyek agensi.
4. Profil Tim beserta daftar keahlian masing-masing anggota.
5. Testimoni Klien dari proyek yang telah diselesaikan.
6. Informasi Kontak untuk kolaborasi atau pemesanan layanan.
7. Panel Admin (CMS) untuk mengelola data serta mengunggah dan memperbarui gambar (portofolio, tim, testimoni, dan layanan) dengan validasi tipe file dan ukuran.
8. Keamanan dasar database menggunakan PDO (`utf8mb4`), prepared statements, dan pemisahan file kredensial.

## Struktur Folder

```text
atma-creative/
├── admin/                  # Halaman & proses panel admin (CMS)
├── assets/
│   ├── css/                # File stylesheet
│   ├── js/                 # File JavaScript & animasi GSAP
│   └── img/                # Aset gambar statis
├── config/                 # Konfigurasi koneksi database
├── database/
│   └── database.sql        # File dump struktur & data awal database
├── screenshots/            # Screenshot hasil implementasi aplikasi
├── uploads/                # Direktori penyimpanan gambar upload admin
├── index.php               # Halaman utama company profile
├── .gitignore              # Mengabaikan file sensitif
└── README.md               # Dokumentasi proyek

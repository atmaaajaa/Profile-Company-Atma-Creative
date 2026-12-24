-- =============================================================================
-- ATMA CREATIVE — DATABASE SCHEMA & INITIAL SEED DATA
-- Target RDBMS: MySQL 8.0+ / MariaDB 10.4+ (Charset: utf8mb4_unicode_ci)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `atma_creative_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `atma_creative_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Table: users (Admin CMS Authentication)
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'superadmin') DEFAULT 'superadmin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Table: site_profiles (Identitas Brand, Visi, Misi, Aset Visual, & Kontak)
DROP TABLE IF EXISTS `site_profiles`;
CREATE TABLE `site_profiles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `brand_name` VARCHAR(100) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `short_bio` TEXT,
  `history` TEXT NOT NULL,
  `vision` TEXT NOT NULL,
  `mission` JSON,
  `core_values` JSON,
  `logo_url` VARCHAR(255) DEFAULT 'assets/images/logo-atma.png',
  `hero_photo_url` VARCHAR(255) DEFAULT 'assets/images/team/team-hero.jpg',
  `favicon_url` VARCHAR(255) DEFAULT 'assets/images/favicon.png',
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `whatsapp` VARCHAR(50) NOT NULL,
  `address` TEXT NOT NULL,
  `map_embed_url` TEXT,
  `map_link_url` VARCHAR(500),
  `instagram_url` VARCHAR(255),
  `linkedin_url` VARCHAR(255),
  `github_url` VARCHAR(255),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Table: services (Layanan Agensi + Skema Harga + Visual)
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(50) DEFAULT 'palette',
  `image_url` VARCHAR(255) DEFAULT 'assets/images/portfolio/port-banking.svg',
  `pricing_type` ENUM('paid', 'free') NOT NULL DEFAULT 'paid',
  `price` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `price_unit` VARCHAR(100) NOT NULL DEFAULT 'Mulai dari / proyek',
  `short_desc` TEXT NOT NULL,
  `description` LONGTEXT,
  `scope` JSON,
  `workflow` JSON,
  `display_order` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Table: portfolios (Portofolio & Studi Kasus Proyek)
DROP TABLE IF EXISTS `portfolios`;
CREATE TABLE `portfolios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `client_name` VARCHAR(150) NOT NULL,
  `year` VARCHAR(10) NOT NULL,
  `image_url` VARCHAR(255) NOT NULL DEFAULT 'assets/images/portfolio/port-banking.svg',
  `summary` TEXT NOT NULL,
  `background` TEXT,
  `agency_role` VARCHAR(150),
  `methodology` TEXT,
  `metrics` TEXT NOT NULL,
  `client_quote` TEXT,
  `client_person` VARCHAR(150),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Table: teams (Anggota Tim Inti)
DROP TABLE IF EXISTS `teams`;
CREATE TABLE `teams` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `role_title` VARCHAR(150) NOT NULL,
  `avatar_url` VARCHAR(255) NOT NULL DEFAULT 'assets/images/team/team-arya.jpg',
  `skill_tags` VARCHAR(255) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Table: testimonials (Ulasan & Testimoni Klien)
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_name` VARCHAR(150) NOT NULL,
  `company_title` VARCHAR(150) NOT NULL,
  `avatar_url` VARCHAR(255) DEFAULT 'assets/images/team/team-arya.jpg',
  `quote` TEXT NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Table: clients (Daftar Mitra Industri)
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `label` VARCHAR(150) NOT NULL,
  `logo_url` VARCHAR(255),
  `display_order` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Table: messages (Pesan Konsultasi Masuk dari Form Publik)
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `service_interest` VARCHAR(150) NOT NULL,
  `message_body` TEXT NOT NULL,
  `status` ENUM('Baru', 'Dibaca', 'Selesai') NOT NULL DEFAULT 'Baru',
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================================
-- SEED DATA AWAL (INITIAL SETUP)
-- =============================================================================

-- Default Administrator: Email admin@atmacreative.com | Password: admin123
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@atmacreative.com', '$2y$10$wqKIRQpsdqrxevNVvDgtDub9l3.I5IRWSzBBhxBEWb812szGtb4Za', 'superadmin');

-- Company Profile & Visual Assets
INSERT INTO `site_profiles` (
  `brand_name`, `tagline`, `short_bio`, `history`, `vision`, `mission`, `core_values`,
  `logo_url`, `hero_photo_url`, `favicon_url`,
  `email`, `phone`, `whatsapp`, `address`, `map_embed_url`, `map_link_url`, `instagram_url`, `linkedin_url`, `github_url`
) VALUES (
  'Atma Creative',
  'UI/UX Design & IT Consulting Agency',
  'Studio UI/UX Design & IT Consulting modern yang berdedikasi membangun pengalaman digital humanis dan arsitektur teknologi berdaya saing tinggi.',
  'Didirikan dengan semangat memberdayakan transformasi digital bisnis di Indonesia, Atma Creative telah bertumbuh dari konsultan desain antarmuka butik menjadi mitra teknologi terpercaya bagi puluhan startup dan korporasi terkemuka.',
  'Menjadi agensi konsultan UI/UX dan arsitektur TI terdepan di Indonesia yang menginspirasi inovasi digital berdampak tinggi, berkesinambungan, dan berpusat pada manusia.',
  JSON_ARRAY(
    'Menghadirkan solusi desain pengalaman pengguna (UI/UX) yang estetis, teruji, dan mendorong konversi bisnis yang terukur.',
    'Menyediakan konsultasi strategi dan arsitektur teknologi informasi modern yang aman, andal, dan siap berkembang tanpa batas.',
    'Menjadi mitra kolaboratif jangka panjang yang mengedepankan integritas, transparansi biaya, dan ketepatan jadwal eksekusi.'
  ),
  JSON_ARRAY(
    JSON_OBJECT('title', 'User-Centric Empathy', 'desc', 'Setiap keputusan desain dan teknologi berakar pada pemahaman mendalam tentang kebutuhan dan friksi pengguna akhir.'),
    JSON_OBJECT('title', 'Scalable Architecture', 'desc', 'Kami merancang sistem teknologi yang tahan masa depan, modular, dan siap mendukung pertumbuhan volume transaksi tinggi.'),
    JSON_OBJECT('title', 'Radical Transparency', 'desc', 'Komunikasi terbuka, dokumentasi kode & aset yang menyeluruh, serta estimasi biaya yang jelas tanpa biaya tersembunyi.'),
    JSON_OBJECT('title', 'Impactful Innovation', 'desc', 'Fokus pada metrik bisnis terukur dan hasil konkret di lapangan, bukan sekadar mengikuti tren teknologi sesaat.')
  ),
  'assets/images/logo-atma.png',
  'assets/images/team/team-hero.jpg',
  'assets/images/favicon.png',
  'halo@atmacreative.com',
  '+62 857-3244-7542',
  '6285732447542',
  'Jl. Gajah Mada, Ds. Kembangan, Kec. Sukomoro, Kab. Magetan, Jawa Timur 63391, Indonesia',
  'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d511.49205232907406!2d111.3997499451896!3d-7.605372062379156!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sid!2sid!4v1793655951529!5m2!1sid!2sid',
  'https://www.google.com/maps/search/?api=1&query=-7.605372,111.399750',
  'https://instagram.com/atmacreative',
  'https://linkedin.com/company/atmacreative',
  'https://github.com/atmacreative'
);

-- Services (Terhubung ke Section #layanan di Halaman Utama)
INSERT INTO `services` (
  `title`, `category`, `icon`, `image_url`, `pricing_type`, `price`, `price_unit`, `short_desc`, `description`, `scope`, `workflow`, `display_order`
) VALUES
(
  'UI/UX Design & Product Strategy',
  'UI/UX Design',
  'palette',
  'assets/images/portfolio/port-banking.svg',
  'paid',
  8500000,
  'Mulai dari / proyek',
  'Riset pengguna & uji usability, antarmuka responsif, dan strategi desain berbasis Design System modular untuk aplikasi web dan mobile.',
  'Layanan UI/UX kami mencakup audit kegunaan, riset persona, arsitektur informasi, kawat kerja (wireframing), perancangan sistem desain modular, dan uji usability untuk aplikasi web maupun mobile.',
  JSON_ARRAY(
    'Riset Pengguna & Uji Usability Nyata',
    'Interactive High-Fidelity Prototyping',
    'Design System Modular & Token Standar'
  ),
  JSON_ARRAY(
    JSON_OBJECT('step', '01', 'title', 'Discovery & Research', 'desc', 'Wawancara stakeholder, audit produk eksisting, dan riset persona target pengguna.'),
    JSON_OBJECT('step', '02', 'title', 'Information Architecture', 'desc', 'Pemetaan alur pengguna (user journey), sitemap terstruktur, dan wireframe presisi.'),
    JSON_OBJECT('step', '03', 'title', 'Hi-Fi UI & Design System', 'desc', 'Desain visual berkelas, konsistensi token warna & tipografi, serta prototype interaktif.'),
    JSON_OBJECT('step', '04', 'title', 'Testing & Handoff', 'desc', 'Pengujian pengguna langsung dan penyerahan aset desain siap koding kepada tim developer.')
  ),
  1
),
(
  'IT Consulting & Cloud Architecture',
  'IT Consulting',
  'server',
  'assets/images/portfolio/port-cloud.svg',
  'free',
  0,
  'Konsultasi Gratis',
  'Konsultasi arsitektur cloud AWS/GCP, modernisasi sistem warisan (legacy) ke microservices, audit keamanan data, dan optimasi performa backend.',
  'Kami mendampingi korporasi dan perusahaan rintisan dalam merancang roadmap teknologi, audit kode & performa, modernisasi arsitektur monolith ke microservices, serta strategi CI/CD terotomasi.',
  JSON_ARRAY(
    'Enterprise Cloud Architecture (AWS, GCP, Azure)',
    'Modernisasi Microservices & API Integration',
    'Audit Keamanan Kode & FinOps Cloud Saving'
  ),
  JSON_ARRAY(
    JSON_OBJECT('step', '01', 'title', 'Technical Audit', 'desc', 'Evaluasi infrastruktur TI, profil performa database, dan celah keamanan saat ini.'),
    JSON_OBJECT('step', '02', 'title', 'Blueprint Architecture', 'desc', 'Penyusunan arsitektur sistem baru yang modular, berbiaya efisien, dan elastis.'),
    JSON_OBJECT('step', '03', 'title', 'Proof-of-Concept & Pilot', 'desc', 'Uji coba implementasi skala kecil untuk memvalidasi performa dan integrasi sistem.'),
    JSON_OBJECT('step', '04', 'title', 'Rollout & Maintenance Guide', 'desc', 'Transisi bertahap tanpa downtime beserta SOP pemeliharaan sistem terpadu.')
  ),
  2
);

-- Portfolios (6 Studi Kasus Pilihan)
INSERT INTO `portfolios` (
  `title`, `category`, `client_name`, `year`, `image_url`, `summary`, `background`, `agency_role`, `methodology`, `metrics`, `client_quote`, `client_person`
) VALUES
(
  'OmniChannel Retail API & Microservice Modernization',
  'IT Consulting',
  'Retailindo Mega Store',
  '2022',
  'assets/images/portfolio/port-retail.svg',
  'Integrasi API terpadu antara kasir POS toko fisik dan sistem toko online e-commerce.',
  'Stok barang di toko fisik sering tidak sinkron dengan toko daring sehingga terjadi pesanan ganda.',
  'Systems Integration Consultant',
  'RESTful & GraphQL Hybrid API, Real-time Webhooks, Distributed Database Locking.',
  'Akurasi sinkronisasi stok 99.98% realtime | Mengurangi pembatalan order akibat overstock hingga 95%.',
  '"Solusi integrasi yang sangat handal dan kokoh, menjadi pondasi omni-channel kami."',
  'Bambang Sudibyo - Head of Retail Ops'
),
(
  'EduKarier: AI-Powered Edutech Portal',
  'UI/UX Design',
  'Yayasan Insan Cerdas',
  '2023',
  'assets/images/portfolio/port-edu.svg',
  'Platform pembelajaran digital interaktif dengan sistem rekomendasi kursus berbasis minat bakat.',
  'Tingkat penyelesaian kursus online rendah (hanya 14%) karena antarmuka kaku dan minim gamifikasi.',
  'UI Designer & Gamification Consultant',
  'Gamification UX, Interactive Micro-interactions, A/B Testing Onboarding Flow.',
  'Tingkat penyelesaian kursus melonjak hingga 64% | Retensi pengguna mingguan naik 78%.',
  '"Hasil desain Atma Creative berhasil meningkatkan keterlibatan siswa secara drastis."',
  'Siti Nurhaliza - Head of Curriculum & Tech'
),
(
  'Cloud FinOps & Infrastructure Automation',
  'IT Consulting',
  'Fintech Maju Bersama',
  '2023',
  'assets/images/portfolio/port-cloud.svg',
  'Optimasi biaya komputasi awan dan otomasi pipeline CI/CD Kubernetes.',
  'Biaya cloud bulanan melonjak tajam tanpa visibilitas alokasi beban kerja yang jelas.',
  'DevOps & Cloud FinOps Consultant',
  'Terraform Infrastructure as Code, Kubernetes HPA, FinOps Observability Dashboard.',
  'Penghematan Biaya Cloud sebesar 38% per Bulan | Waktu rilis fitur dipercepat dari 2 minggu ke 2 hari.',
  '"Rekomendasi arsitektur Atma Creative langsung menghemat ratusan juta rupiah per bulan tanpa kompromi performa."',
  'Kevin Gunawan - Chief Technology Officer'
),
(
  'MedikaGo: Integrated Telemedicine Ecosystem',
  'UI/UX Design',
  'Medika Hospital Group',
  '2023',
  'assets/images/portfolio/port-health.svg',
  'Platform konsultasi dokter spesialis, resep obat instan, dan integrasi riwayat medis rekam medik elektronik.',
  'Pasien membutuhkan proses temu dokter yang cepat tanpa antrean fisik dan dokter memerlukan interface rekam medik yang ringkas.',
  'Senior UI/UX Designer & Accessibility Specialist',
  'WCAG 2.1 AA Compliance, Rapid Interactive Prototyping, Card Sorting, Accessibility Testing.',
  '350.000+ Sesi Telekonsultasi Sukses | 92% Kepuasan Pasien Lansia | Sertifikasi Aksesibilitas Nasional.',
  '"Desain yang humanis dan ramah pengguna membuat pasien dari berbagai rentang usia sangat nyaman menggunakannya."',
  'dr. Ratna Wulandari - Direktur Pelayanan Medis'
),
(
  'AgriLogistics: Smart Supply Chain ERP',
  'IT Consulting',
  'PT Agro Nusantara Logistik',
  '2024',
  'assets/images/portfolio/port-logistics.svg',
  'Modernisasi sistem manajemen armada dan pergudangan dengan arsitektur microservices.',
  'Sistem lama sering mengalami kegagalan sinkronisasi inventaris antar cabang dan lambat menangani lebih dari 10.000 pesanan serentak.',
  'Enterprise Solutions Architect & Tech Lead',
  'Domain-Driven Design (DDD), Event-Driven Architecture via Apache Kafka & Redis Caching.',
  'Zero Downtime selama Peak Season | Latensi API terpangkas dari 1.8s menjadi 120ms | Efisiensi rute armada hemat 22% BBM.',
  '"Arsitektur yang dibangun Atma Creative memberi kestabilan luar biasa saat ekspansi ke 14 provinsi baru."',
  'Hendro Prasetyo - VP of Technology'
),
(
  'Bank Syariah Digital: Mobile Banking Experience',
  'UI/UX Design',
  'Bank Syariah Mandiri Digital',
  '2024',
  'assets/images/portfolio/port-banking.svg',
  'Perancangan ulang end-to-end aplikasi perbankan digital untuk meningkatkan adopsi generasi muda.',
  'Klien menghadapi angka drop-off sebesar 58% saat proses pembukaan rekening online dan rating aplikasi yang stagnan di 3.2.',
  'Lead UI/UX Designer & Product Researcher',
  'Design Thinking, Double Diamond Framework, Heatmap Analysis, Lab Usability Testing.',
  '+145% Peningkatan Registrasi Akun Baru | Rating App Store naik ke 4.8 | Waktu transaksi 40% lebih cepat.',
  '"Atma Creative mengubah platform digital kami menjadi sangat intuitif dan elegan, melipatgandakan kepuasan nasabah kami."',
  'Ahmad Fauzi - Head of Digital Products'
);

-- Team Members (4 Anggota Tim Inti)
INSERT INTO `teams` (`name`, `role_title`, `avatar_url`, `skill_tags`, `display_order`) VALUES
('Arya Wicaksono, M. Sc.', 'Director of UI/UX Designer', 'assets/images/team/team-arya.jpg', 'Design Thinking, Figma Specialist, User Research, Product Strategy', 1),
('Dian Permatasari, S. Kom.', 'Senior Solutions & Cloud Architect', 'assets/images/team/team-dian.jpg', 'AWS / GCP Cloud, Microservices, Enterprise Security, PostgreSQL', 2),
('Bima Satria Nugraha', 'Lead Frontend & Creative Engineer', 'assets/images/team/team-bima.jpg', 'Frontend Architecture, Design Systems, Web & Mobile Dev, UI/UX Optimization', 3),
('Nadia Safitri, B. Des.', 'Senior Interaction & Visual Designer', 'assets/images/team/team-nadia.jpg', 'Interaction Design, Design Tokens, Prototyping, Usability Testing', 4);

-- Testimonials
INSERT INTO `testimonials` (`client_name`, `company_title`, `avatar_url`, `quote`, `rating`) VALUES
('Ahmad Fauzi', 'Bank Syariah Mandiri Digital', 'assets/images/team/team-arya.jpg', 'Atma Creative benar-benar memahami perpaduan antara keindahan visual dan kenyamanan transaksi finansial. Konversi nasabah baru kami melonjak 145% sejak peluncuran desain baru.', 5),
('Hendro Prasetyo', 'PT Agro Nusantara Logistik', 'assets/images/team/team-bima.jpg', 'Konsultasi IT dan arsitektur microservices yang dirancang tim Atma Creative memberi kestabilan tanpa celah selama periode peak season bisnis kami. Sangat profesional!', 5),
('dr. Ratna Wulandari', 'Medika Hospital Group', 'assets/images/team/team-nadia.jpg', 'Pasien kami dari berbagai kalangan usia merasa aplikasi kami sekarang sangat mudah dimengerti. Komunikasi tim Atma Creative juga sangat transparan dan tepat waktu.', 5);

-- Partner Clients
INSERT INTO `clients` (`name`, `label`, `display_order`) VALUES
('Bank Nusantara', 'BANK NUSANTARA', 1),
('AgriTech Asia', 'AGRITECH ASIA', 2),
('Medika Healthcare', 'MEDIKA HEALTH', 3),
('LogistikGo', 'LOGISTIK GO', 4),
('Edukasi Pintar', 'EDUKASI PINTAR', 5);

-- Initial Consultation Messages
INSERT INTO `messages` (`full_name`, `email`, `phone`, `service_interest`, `message_body`, `status`) VALUES
(
  'Reza Pratama',
  'reza.pratama@techinvest.co.id',
  '081298765432',
  'UI/UX Design',
  'Halo tim Atma Creative, kami sedang merencanakan perancangan ulang aplikasi B2B Procurement kami. Bisakah kami menjadwalkan sesi konsultasi daring minggu ini?',
  'Baru'
),
(
  'Siti Rahmawati',
  'siti@karyalogistik.com',
  '085712348899',
  'IT Consulting',
  'Kami memerlukan audit arsitektur database dan konsultasi migrasi sistem ke AWS Cloud. Mohon informasi paket konsultasi dan estimasi timeline.',
  'Dibaca'
),
(
  'Budi Santoso',
  'budi@primamedika.org',
  '081377889900',
  'UI/UX Design',
  'Terima kasih atas proposal yang telah dikirimkan. Kami ingin melanjutkan ke tahap penandatanganan NDA dan kick-off meeting.',
  'Selesai'
);

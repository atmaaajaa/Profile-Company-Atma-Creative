<?php
/**
 * Helper Inti Aplikasi PHP Native — Atma Creative
 * Menyediakan: Session, CSRF Guard, Sanitasi Output, Format Rupiah,
 * Upload Gambar Aman (MIME + Ukuran <= 5MB), dan Query Data Publik.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

define('ATMA_ROOT_PATH', dirname(__DIR__));
define('ATMA_UPLOAD_DIR', ATMA_ROOT_PATH . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads');
define('ATMA_MAX_UPLOAD_BYTES', 5 * 1024 * 1024); // 5 MB
define(
    'ATMA_DEFAULT_MAP_EMBED_URL',
    'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d511.49205232907406!2d111.3997499451896!3d-7.605372062379156!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sid!2sid!4v1793655951529!5m2!1sid!2sid'
);

/**
 * Escape HTML untuk mencegah XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format angka ke mata uang Rupiah.
 */
function format_rupiah(int|float|string $amount): string
{
    $num = (float) $amount;
    return 'Rp ' . number_format($num, 0, ',', '.');
}

/**
 * Menghasilkan / mengambil token CSRF sesi aktif.
 */
function csrf_token(): string
{
    if (empty($_SESSION['atma_csrf_token'])) {
        $_SESSION['atma_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['atma_csrf_token'];
}

/**
 * Validasi token CSRF dari request POST.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['atma_csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['atma_csrf_token'], $token);
}

/**
 * Set & ambil Flash Message untuk notifikasi satu kali.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['atma_flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (empty($_SESSION['atma_flash'])) {
        return null;
    }
    $flash = $_SESSION['atma_flash'];
    unset($_SESSION['atma_flash']);
    return $flash;
}

/**
 * Sinkronisasi kolom media/fitur baru secara aman jika database lama sudah ter-import.
 * Berjalan sekali per sesi dan tidak mengubah atau menghapus data yang sudah ada.
 */
function ensure_media_schema(?PDO $pdo = null): void
{
    static $checkedInRequest = false;
    if ($checkedInRequest || !empty($_SESSION['atma_media_schema_v3'])) {
        return;
    }
    $checkedInRequest = true;

    try {
        $db = $pdo ?? getDB();
        $requiredColumns = [
            'services' => [
                'image_url'     => "VARCHAR(255) DEFAULT 'assets/images/portfolio/port-banking.svg' AFTER `icon`",
                'pricing_type'  => "ENUM('paid', 'free') NOT NULL DEFAULT 'paid' AFTER `image_url`",
                'price'         => "BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER `pricing_type`",
                'price_unit'    => "VARCHAR(100) NOT NULL DEFAULT 'Mulai dari / proyek' AFTER `price`",
                'display_order' => "INT NOT NULL DEFAULT 1 AFTER `workflow`",
            ],
            'site_profiles' => [
                'short_bio'      => "TEXT AFTER `tagline`",
                'logo_url'       => "VARCHAR(255) DEFAULT 'assets/images/logo-atma.png' AFTER `core_values`",
                'hero_photo_url' => "VARCHAR(255) DEFAULT 'assets/images/team/team-hero.jpg' AFTER `logo_url`",
                'favicon_url'    => "VARCHAR(255) DEFAULT 'assets/images/favicon.png' AFTER `hero_photo_url`",
                'map_embed_url'  => "TEXT AFTER `address`",
                'map_link_url'   => "VARCHAR(500) AFTER `map_embed_url`",
            ],
            'portfolios' => [
                'image_url' => "VARCHAR(255) NOT NULL DEFAULT 'assets/images/portfolio/port-banking.svg' AFTER `year`",
            ],
            'teams' => [
                'avatar_url'    => "VARCHAR(255) NOT NULL DEFAULT 'assets/images/team/team-arya.jpg' AFTER `role_title`",
                'display_order' => "INT NOT NULL DEFAULT 1 AFTER `skill_tags`",
            ],
            'testimonials' => [
                'avatar_url' => "VARCHAR(255) DEFAULT 'assets/images/team/team-arya.jpg' AFTER `company_title`",
                'rating'     => "TINYINT UNSIGNED NOT NULL DEFAULT 5 AFTER `quote`",
            ],
        ];

        $colStmt = $db->prepare(
            'SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name'
        );

        foreach ($requiredColumns as $table => $columns) {
            $colStmt->execute([':table_name' => $table]);
            $existing = array_flip($colStmt->fetchAll(PDO::FETCH_COLUMN));
            if (empty($existing)) {
                continue;
            }
            foreach ($columns as $col => $definition) {
                if (!isset($existing[$col])) {
                    $db->exec("ALTER TABLE `{$table}` ADD COLUMN `{$col}` {$definition}");
                }
            }
        }

        $_SESSION['atma_media_schema_v3'] = true;
    } catch (Throwable $e) {
        error_log('[Atma Creative Schema Check] ' . $e->getMessage());
    }
}

/**
 * Mengekstrak & memvalidasi URL embed Google Maps dari input URL maupun kode <iframe> utuh.
 * Mengembalikan ['valid' => bool, 'url' => string, 'error' => string].
 */
function sanitize_google_maps_embed(?string $raw): array
{
    $input = trim((string) ($raw ?? ''));
    if ($input === '') {
        return ['valid' => true, 'url' => '', 'error' => ''];
    }

    if (preg_match('/<iframe\b[^>]*\bsrc\s*=\s*(["\'])(.*?)\1/is', $input, $matches)) {
        $candidate = html_entity_decode(trim($matches[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    } elseif (str_contains($input, '<') || str_contains($input, '>')) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'Format embed tidak valid. Tempelkan URL embed Google Maps atau tag <iframe> Google Maps yang valid.',
        ];
    } else {
        $candidate = html_entity_decode($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    if ($candidate === '' || preg_match('/^\s*(javascript|vbscript|data):/i', $candidate)) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'URL embed Google Maps mengandung skema yang tidak diizinkan.',
        ];
    }

    if (!filter_var($candidate, FILTER_VALIDATE_URL)) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'URL embed Google Maps tidak valid. Pastikan dimulai dengan https://www.google.com/maps/embed?...',
        ];
    }

    $parts = parse_url($candidate);
    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    $host = strtolower((string) ($parts['host'] ?? ''));
    $path = (string) ($parts['path'] ?? '');
    $query = (string) ($parts['query'] ?? '');

    if ($scheme !== 'https' && $scheme !== 'http') {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'URL embed Google Maps harus menggunakan protokol HTTPS.',
        ];
    }

    $isGoogleDomain = (bool) preg_match('/^(?:www\.|maps\.)?google\.(?:com|co\.id)$/i', $host);
    $isEmbedEndpoint = str_starts_with($path, '/maps/embed')
        || str_starts_with($path, '/maps/d/embed')
        || str_contains($query, 'output=embed');

    if (!$isGoogleDomain || !$isEmbedEndpoint) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'Gunakan URL Embed resmi dari Google Maps (contoh: https://www.google.com/maps/embed?pb=...).',
        ];
    }

    if ($scheme === 'http') {
        $candidate = 'https://' . substr($candidate, 7);
    }

    return ['valid' => true, 'url' => $candidate, 'error' => ''];
}

/**
 * Memvalidasi tautan "Buka di Maps" (Google Maps share / search URL).
 */
function sanitize_google_maps_link(?string $raw): array
{
    $input = trim((string) ($raw ?? ''));
    if ($input === '') {
        return ['valid' => true, 'url' => '', 'error' => ''];
    }

    $candidate = html_entity_decode($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (str_contains($candidate, '<') || str_contains($candidate, '>') || preg_match('/^\s*(javascript|vbscript|data):/i', $candidate)) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'Tautan "Buka di Maps" mengandung karakter atau skema berbahaya.',
        ];
    }

    if (!filter_var($candidate, FILTER_VALIDATE_URL)) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'Format tautan "Buka di Maps" tidak valid.',
        ];
    }

    $parts = parse_url($candidate);
    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    $host = strtolower((string) ($parts['host'] ?? ''));

    if ($scheme !== 'https' && $scheme !== 'http') {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'Tautan Google Maps harus menggunakan protokol HTTP/HTTPS.',
        ];
    }

    $allowedHost = (bool) preg_match('/^(?:(?:www\.|maps\.)?google\.(?:com|co\.id)|maps\.app\.goo\.gl|goo\.gl)$/i', $host);
    if (!$allowedHost) {
        return [
            'valid' => false,
            'url'   => '',
            'error' => 'Gunakan tautan Google Maps resmi (google.com/maps, maps.google.com, atau maps.app.goo.gl).',
        ];
    }

    if ($scheme === 'http') {
        $candidate = 'https://' . substr($candidate, 7);
    }

    return ['valid' => true, 'url' => $candidate, 'error' => ''];
}

/**
 * Mengembalikan URL "Buka di Maps" yang valid atau fallback berdasarkan alamat studio.
 */
function resolve_maps_link(?string $storedLink, string $addressText = ''): string
{
    $parsed = sanitize_google_maps_link($storedLink);
    if ($parsed['valid'] && $parsed['url'] !== '') {
        return $parsed['url'];
    }
    $query = trim($addressText) !== '' ? trim($addressText) : 'Atma Creative Studio';
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
}

/**
 * Mengatasi path aset gambar agar valid dari root maupun folder /admin
 * serta memberi fallback aman bila path kosong atau file upload tidak ditemukan.
 */
function resolve_asset_url(?string $path, string $fallback = 'assets/images/portfolio/port-banking.svg', bool $fromAdmin = false): string
{
    $clean = trim((string) ($path ?? ''));
    $clean = str_replace('\\', '/', $clean);
    if ($clean !== '' && !preg_match('#^(https?://|data:|blob:)#i', $clean)) {
        $clean = ltrim(preg_replace('#^(\./|\.\./)+#', '', $clean), '/');
        if (str_starts_with($clean, 'public/uploads/')) {
            $diskPath = ATMA_ROOT_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
            if (!is_file($diskPath)) {
                $clean = '';
            }
        }
    }

    if ($clean === '') {
        $clean = ltrim(preg_replace('#^(\./|\.\./)+#', '', str_replace('\\', '/', $fallback)), '/');
    }

    if (preg_match('#^(https?://|data:|blob:)#i', $clean)) {
        return $clean;
    }

    return $fromAdmin ? '../' . $clean : $clean;
}

/**
 * Menghapus file gambar lama hasil upload secara aman (hanya di dalam public/uploads/).
 */
function delete_uploaded_file(?string $relativePath): bool
{
    $clean = str_replace('\\', '/', trim((string) ($relativePath ?? '')));
    $clean = ltrim(preg_replace('#^(\./|\.\./)+#', '', $clean), '/');
    if ($clean === '' || !str_starts_with($clean, 'public/uploads/')) {
        return false;
    }

    $uploadRoot = realpath(ATMA_UPLOAD_DIR);
    if ($uploadRoot === false) {
        return false;
    }

    $targetPath = ATMA_ROOT_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    $realTarget = realpath($targetPath);
    if ($realTarget === false || !is_file($realTarget)) {
        return false;
    }

    $normalizedRoot = rtrim($uploadRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if (!str_starts_with($realTarget, $normalizedRoot)) {
        return false;
    }

    return @unlink($realTarget);
}

/**
 * Memvalidasi & menyimpan file gambar upload dari form admin.
 * Validasi mencakup ekstensi nama file, tipe MIME asli (finfo), signature gambar, dan batas 5 MB.
 * Mengembalikan array ['success' => bool, 'path' => string, 'error' => string].
 */
function handle_image_upload(array $file, string $subDir = 'misc'): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'path' => '', 'error' => 'NO_FILE'];
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return ['success' => false, 'path' => '', 'error' => 'Ukuran file melebihi batas maksimal 5 MB.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => '', 'error' => 'Gagal mengunggah berkas (kode error: ' . (int) $file['error'] . ').'];
    }

    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > ATMA_MAX_UPLOAD_BYTES) {
        return ['success' => false, 'path' => '', 'error' => 'Ukuran file harus di antara 1 byte hingga maksimal 5 MB.'];
    }

    $originalExt = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($originalExt, $allowedExtensions, true)) {
        return ['success' => false, 'path' => '', 'error' => 'Ekstensi file harus .png, .jpg, .jpeg, atau .webp.'];
    }

    $tmpName = $file['tmp_name'] ?? '';
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return ['success' => false, 'path' => '', 'error' => 'Berkas unggahan tidak valid.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpName);

    $allowedMimeMap = [
        'image/png'  => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimeMap[$mime]) || @getimagesize($tmpName) === false) {
        return ['success' => false, 'path' => '', 'error' => 'File bukan gambar asli (PNG, JPG, JPEG, atau WEBP).'];
    }

    $safeDir = preg_replace('/[^a-z0-9_-]/i', '', $subDir) ?: 'misc';
    $targetFolder = ATMA_UPLOAD_DIR . DIRECTORY_SEPARATOR . $safeDir;
    if (!is_dir($targetFolder) && !mkdir($targetFolder, 0755, true) && !is_dir($targetFolder)) {
        return ['success' => false, 'path' => '', 'error' => 'Gagal menyiapkan direktori unggahan server.'];
    }

    $ext = $allowedMimeMap[$mime];
    $filename = $safeDir . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destination = $targetFolder . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($tmpName, $destination)) {
        return ['success' => false, 'path' => '', 'error' => 'Gagal memindahkan file ke direktori penyimpanan.'];
    }

    return [
        'success' => true,
        'path'    => 'public/uploads/' . $safeDir . '/' . $filename,
        'error'   => '',
    ];
}

/**
 * Mengambil profil agensi & aset visual dari database (dengan fallback aman).
 */
function fetch_site_profile(): array
{
    $fallback = [
        'brand_name'     => 'Atma Creative',
        'tagline'        => 'UI/UX Design & IT Consulting Agency',
        'short_bio'      => 'Studio UI/UX Design & IT Consulting modern yang berdedikasi membangun pengalaman digital humanis dan arsitektur teknologi berdaya saing tinggi.',
        'history'        => 'Didirikan dengan semangat memberdayakan transformasi digital bisnis di Indonesia, Atma Creative telah bertumbuh dari konsultan desain antarmuka butik menjadi mitra teknologi terpercaya bagi puluhan startup dan korporasi terkemuka.',
        'vision'         => 'Menjadi agensi konsultan UI/UX dan arsitektur TI terdepan di Indonesia yang menginspirasi inovasi digital berdampak tinggi, berkesinambungan, dan berpusat pada manusia.',
        'mission'        => [
            'Menghadirkan solusi desain pengalaman pengguna (UI/UX) yang estetis, teruji, dan mendorong konversi bisnis yang terukur.',
            'Menyediakan konsultasi strategi dan arsitektur teknologi informasi modern yang aman, andal, dan siap berkembang tanpa batas.',
            'Menjadi mitra kolaboratif jangka panjang yang mengedepankan integritas, transparansi biaya, dan ketepatan jadwal eksekusi.',
        ],
        'email'          => 'halo@atmacreative.com',
        'phone'          => '+62 857-3244-7542',
        'whatsapp'       => '6285732447542',
        'address'        => 'Jl. Gajah Mada, Ds. Kembangan, Kec. Sukomoro, Kab. Magetan, Jawa Timur 63391, Indonesia',
        'map_embed_url'  => ATMA_DEFAULT_MAP_EMBED_URL,
        'map_link_url'   => 'https://www.google.com/maps/search/?api=1&query=-7.605372,111.399750',
        'instagram_url'  => 'https://instagram.com/atmacreative',
        'linkedin_url'   => 'https://linkedin.com/company/atmacreative',
        'github_url'     => 'https://github.com/atmacreative',
        'logo_url'       => 'assets/images/logo-atma.png',
        'hero_photo_url' => 'assets/images/team/team-hero.jpg',
        'favicon_url'    => 'assets/images/favicon.png',
    ];

    try {
        $pdo = getDB();
        ensure_media_schema($pdo);
        $stmt = $pdo->prepare('SELECT * FROM site_profiles ORDER BY id ASC LIMIT 1');
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row) {
            return $fallback;
        }
        $row['mission'] = json_decode((string) ($row['mission'] ?? '[]'), true) ?: $fallback['mission'];
        return array_merge($fallback, array_filter($row, static fn($v) => $v !== null && $v !== ''));
    } catch (Throwable $e) {
        error_log('[Atma Creative Query Error] fetch_site_profile: ' . $e->getMessage());
        return $fallback;
    }
}

/**
 * Mengambil seluruh daftar layanan terurut.
 */
function fetch_services(): array
{
    try {
        $pdo = getDB();
        ensure_media_schema($pdo);
        $stmt = $pdo->prepare('SELECT * FROM services ORDER BY display_order ASC, id ASC');
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['scope'] = json_decode((string) ($r['scope'] ?? '[]'), true) ?: [];
            $r['workflow'] = json_decode((string) ($r['workflow'] ?? '[]'), true) ?: [];
        }
        return $rows;
    } catch (Throwable $e) {
        error_log('[Atma Creative Query Error] fetch_services: ' . $e->getMessage());
        return [];
    }
}

/**
 * Mengambil daftar portofolio (terbaru di atas).
 */
function fetch_portfolios(?int $limit = null): array
{
    try {
        $pdo = getDB();
        ensure_media_schema($pdo);
        $sql = 'SELECT * FROM portfolios ORDER BY id DESC';
        if ($limit !== null && $limit > 0) {
            $stmt = $pdo->prepare($sql . ' LIMIT :lim');
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        error_log('[Atma Creative Query Error] fetch_portfolios: ' . $e->getMessage());
        return [];
    }
}

/**
 * Mengambil daftar anggota tim inti terurut.
 */
function fetch_team_members(): array
{
    try {
        $pdo = getDB();
        ensure_media_schema($pdo);
        $stmt = $pdo->prepare('SELECT * FROM teams ORDER BY display_order ASC, id ASC');
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $tags = array_filter(array_map('trim', explode(',', (string) ($r['skill_tags'] ?? ''))));
            $r['skills'] = array_values($tags);
        }
        return $rows;
    } catch (Throwable $e) {
        error_log('[Atma Creative Query Error] fetch_team_members: ' . $e->getMessage());
        return [];
    }
}

/**
 * Mengambil daftar testimoni klien.
 */
function fetch_testimonials(): array
{
    try {
        $pdo = getDB();
        ensure_media_schema($pdo);
        $stmt = $pdo->prepare('SELECT * FROM testimonials ORDER BY id DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        error_log('[Atma Creative Query Error] fetch_testimonials: ' . $e->getMessage());
        return [];
    }
}

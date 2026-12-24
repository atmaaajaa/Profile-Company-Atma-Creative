<?php
require_once __DIR__ . '/config/app.php';

$siteProfile = fetch_site_profile();
$servicesList = fetch_services();

$formAlert = get_flash();
$oldInput = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'service' => trim((string) ($_GET['layanan'] ?? '')),
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldInput['name']    = trim((string) ($_POST['name'] ?? ''));
    $oldInput['email']   = trim((string) ($_POST['email'] ?? ''));
    $oldInput['phone']   = trim((string) ($_POST['phone'] ?? ''));
    $oldInput['service'] = trim((string) ($_POST['service'] ?? ''));
    $oldInput['message'] = trim((string) ($_POST['message'] ?? ''));

    $errors = [];
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    }
    if (mb_strlen($oldInput['name']) < 3) {
        $errors[] = 'Nama lengkap minimal terdiri dari 3 karakter.';
    }
    if (!filter_var($oldInput['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format alamat email tidak valid.';
    }
    $cleanPhone = preg_replace('/[\s-]+/', '', $oldInput['phone']);
    if (!preg_match('/^(08|628|\+628)[0-9]{8,12}$/', (string) $cleanPhone)) {
        $errors[] = 'Nomor HP/WhatsApp tidak valid. Gunakan format 08xxxxxxxxxx.';
    }
    if ($oldInput['service'] === '') {
        $errors[] = 'Silakan pilih layanan yang diminati.';
    }
    if (mb_strlen($oldInput['message']) < 10) {
        $errors[] = 'Pesan konsultasi minimal terdiri dari 10 karakter.';
    }

    if (empty($errors)) {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare(
                'INSERT INTO messages (full_name, email, phone, service_interest, message_body, status) VALUES (:name, :email, :phone, :service, :message, :status)'
            );
            $stmt->execute([
                ':name'    => $oldInput['name'],
                ':email'   => $oldInput['email'],
                ':phone'   => $oldInput['phone'],
                ':service' => $oldInput['service'],
                ':message' => $oldInput['message'],
                ':status'  => 'Baru',
            ]);

            set_flash(
                'success',
                'Notifikasi berhasil terkirim! Terima kasih telah menghubungi Atma Creative. Konsultan kami akan segera merespons ke email atau WhatsApp Anda dalam 1x24 jam kerja.'
            );
            header('Location: kontak.php');
            exit;
        } catch (Throwable $e) {
            $formAlert = ['type' => 'danger', 'message' => 'Terjadi kendala saat menyimpan pesan. Pastikan database aktif dan coba kembali.'];
        }
    } else {
        $formAlert = ['type' => 'danger', 'message' => implode(' ', $errors)];
    }
}

$pageTitle = 'Kontak & Konsultasi Proyek — ' . ($siteProfile['brand_name'] ?? 'Atma Creative');
$activeNav = 'kontak';
$extraScripts = ['assets/js/contact.js'];

$emailAddr = $siteProfile['email'] ?? 'halo@atmacreative.com';
$phoneDisplay = $siteProfile['phone'] ?? '+62 857-3244-7542';
$waDigits = preg_replace('/[^0-9]/', '', (string) ($siteProfile['whatsapp'] ?? '6285732447542')) ?: '6285732447542';
$addressText = $siteProfile['address'] ?? 'Jl. Gajah Mada, Ds. Kembangan, Kec. Sukomoro, Kab. Magetan, Jawa Timur 63391, Indonesia';
$mapEmbedCheck = sanitize_google_maps_embed($siteProfile['map_embed_url'] ?? '');
$mapUrl = ($mapEmbedCheck['valid'] && $mapEmbedCheck['url'] !== '') ? $mapEmbedCheck['url'] : ATMA_DEFAULT_MAP_EMBED_URL;
$mapLinkUrl = resolve_maps_link($siteProfile['map_link_url'] ?? '', $addressText);
$instagramUrl = $siteProfile['instagram_url'] ?? 'https://instagram.com/atmacreative';
$linkedinUrl = $siteProfile['linkedin_url'] ?? 'https://linkedin.com/company/atmacreative';

require __DIR__ . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-hero" style="padding: 4.5rem 0 3rem;">
    <div class="container">
      <div class="section-header" style="margin-bottom: 0;">
        <div class="section-tag">Mulai Kolaborasi</div>
        <h1 class="section-title">Kontak &amp; Konsultasi Proyek</h1>
        <p class="section-subtitle">
          Ceritakan visi atau kendala teknologi bisnis Anda. Tim kami siap memberikan pandangan strategis dan solusi yang relevan.
        </p>
      </div>
    </div>
  </section>

  <!-- Contact & Consultation Form Two-Column Section -->
  <section class="contact-section">
    <div class="container">
      <div id="form-alert-container">
        <?php if ($formAlert): ?>
          <div class="alert alert-<?= $formAlert['type'] === 'success' ? 'success' : 'danger' ?>" role="alert" style="margin-bottom: 1.5rem;">
            <div>
              <strong><?= $formAlert['type'] === 'success' ? 'Notifikasi berhasil terkirim!' : 'Periksa kembali data formulir' ?></strong>
              <p style="margin: 0.25rem 0 0; font-size: 0.88rem;"><?= e($formAlert['message']) ?></p>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="contact-grid">
        <!-- Left Side: Form Konsultasi (PHP POST -> PDO MySQL) -->
        <div class="contact-card-box">
          <h2 style="font-size: 1.65rem; margin-bottom: 0.5rem;">Formulir Konsultasi</h2>
          <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 2rem;">
            Isi rincian di bawah ini untuk menjadwalkan sesi konsultasi daring atau pertemuan langsung bersama konsultan kami.
          </p>

          <form id="consultation-form" method="POST" action="kontak.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
              <label for="input-name" class="form-label">Nama Lengkap <span class="required">*</span></label>
              <input type="text" id="input-name" name="name" class="form-control" value="<?= e($oldInput['name']) ?>" placeholder="Contoh: Budi Pratama" required>
              <div id="name-feedback" class="invalid-feedback"></div>
            </div>

            <div class="form-group">
              <label for="input-email" class="form-label">Alamat Email Perusahaan / Pribadi <span class="required">*</span></label>
              <input type="email" id="input-email" name="email" class="form-control" value="<?= e($oldInput['email']) ?>" placeholder="name@company.com" required>
              <div id="email-feedback" class="invalid-feedback"></div>
            </div>

            <div class="form-group">
              <label for="input-phone" class="form-label">Nomor HP / WhatsApp Aktif <span class="required">*</span></label>
              <input type="tel" id="input-phone" name="phone" class="form-control" value="<?= e($oldInput['phone']) ?>" placeholder="08xxxxxxxxxx" required>
              <div id="phone-feedback" class="invalid-feedback"></div>
            </div>

            <div class="form-group">
              <label for="input-service" class="form-label">Layanan Yang Diminati <span class="required">*</span></label>
              <select id="input-service" name="service" class="form-control" required>
                <option value="">-- Pilih Kategori Layanan --</option>
                <?php
                  $seenCategories = [];
                  foreach ($servicesList as $sOpt):
                    $cat = $sOpt['category'] ?? '';
                    if ($cat !== '' && !in_array($cat, $seenCategories, true)):
                      $seenCategories[] = $cat;
                ?>
                  <option value="<?= e($cat) ?>"<?= $oldInput['service'] === $cat ? ' selected' : '' ?>><?= e($sOpt['title']) ?></option>
                <?php
                    endif;
                  endforeach;
                ?>
                <option value="UI/UX &amp; IT Consulting (Full Package)"<?= $oldInput['service'] === 'UI/UX & IT Consulting (Full Package)' ? ' selected' : '' ?>>UI/UX &amp; IT Consulting (Full Package)</option>
                <option value="Audit Sistem &amp; Desain"<?= $oldInput['service'] === 'Audit Sistem & Desain' ? ' selected' : '' ?>>Audit Sistem Eksisting &amp; Usability</option>
              </select>
              <div id="service-feedback" class="invalid-feedback"></div>
            </div>

            <div class="form-group">
              <label for="input-message" class="form-label">Pesan Konsultasi / Gambaran Proyek <span class="required">*</span></label>
              <textarea id="input-message" name="message" rows="5" class="form-control" placeholder="Jelaskan secara singkat latar belakang proyek, estimasi waktu, atau target yang ingin dicapai..." required><?= e($oldInput['message']) ?></textarea>
              <div id="message-feedback" class="invalid-feedback"></div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.9rem;">
              Kirim Pesan Konsultasi
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
          </form>
        </div>

        <!-- Right Side: Info & Map -->
        <div>
          <div class="info-cards-list">
            <div class="info-card-item">
              <div class="info-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
              </div>
              <div class="info-card-content">
                <h4>Kirimkan Email</h4>
                <a href="mailto:<?= e($emailAddr) ?>"><?= e($emailAddr) ?></a>
              </div>
            </div>

            <div class="info-card-item">
              <div class="info-card-icon" style="background-color: #ECFDF5; color: #10B981;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
              </div>
              <div class="info-card-content">
                <h4>Telepon / WhatsApp</h4>
                <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer"><?= e($phoneDisplay) ?> (Respon Cepat)</a>
              </div>
            </div>

            <div class="info-card-item">
              <div class="info-card-icon" style="background-color: var(--secondary-light); color: var(--secondary);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              </div>
              <div class="info-card-content">
                <h4>Alamat Studio</h4>
                <p style="margin: 0;"><?= e($addressText) ?></p>
              </div>
            </div>
          </div>

          <div class="map-card-wrap">
            <div class="map-box">
              <iframe
                src="<?= e($mapUrl) ?>"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                title="Lokasi Studio <?= e($siteProfile['brand_name']) ?>">
              </iframe>
            </div>
            <div class="map-card-footer">
              <span class="map-card-label">Lokasi Studio <?= e($siteProfile['brand_name']) ?></span>
              <a href="<?= e($mapLinkUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm map-open-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Buka di Maps</span>
              </a>
            </div>
          </div>

          <div class="card" style="padding: 1.5rem; background: var(--bg-surface); text-align: center;">
            <h4 style="font-size: 0.95rem; margin-bottom: 0.75rem;">Terhubung di Media Sosial</h4>
            <div style="display: flex; justify-content: center; gap: 0.75rem;">
              <a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">Instagram</a>
              <a href="<?= e($linkedinUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">LinkedIn</a>
              <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="background-color: #25D366; border-color: #25D366;">WhatsApp Chat</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

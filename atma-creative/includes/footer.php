<?php
/**
 * Global Warm Footer Partial — Atma Creative
 */
if (!isset($siteProfile) || !is_array($siteProfile)) {
    $siteProfile = fetch_site_profile();
}

$logoSrc = resolve_asset_url($siteProfile['logo_url'] ?? 'assets/images/logo-atma.png', 'assets/images/logo-atma.png');
$brandName = $siteProfile['brand_name'] ?? 'Atma Creative';
$shortBio = $siteProfile['short_bio'] ?? 'Studio UI/UX Design & IT Consulting modern yang berdedikasi membangun pengalaman digital humanis dan arsitektur teknologi berdaya saing tinggi.';
$address = $siteProfile['address'] ?? 'Jl. Gajah Mada, Ds. Kembangan, Kec. Sukomoro, Kab. Magetan, Jawa Timur 63391, Indonesia';
$phone = $siteProfile['phone'] ?? '+62 857-3244-7542';
$waDigits = preg_replace('/[^0-9]/', '', (string) ($siteProfile['whatsapp'] ?? '6285732447542')) ?: '6285732447542';
$instagramUrl = $siteProfile['instagram_url'] ?? 'https://instagram.com/atmacreative';
$linkedinUrl = $siteProfile['linkedin_url'] ?? 'https://linkedin.com/company/atmacreative';
$footerServicesHref = 'layanan.php';
$extraScripts = $extraScripts ?? [];
?>
  <!-- Global Warm Footer -->
  <footer class="site-footer">
    <svg class="footer-bg-curve" viewBox="0 0 340 230" fill="none" aria-hidden="true">
      <circle cx="275" cy="185" r="145" stroke="#F5D0B5" stroke-width="1.4" stroke-opacity="0.65"/>
      <circle cx="275" cy="185" r="105" stroke="#FDECE2" stroke-width="24" stroke-opacity="0.85"/>
      <path d="M340 230V78C250 90 190 148 182 230H340Z" fill="#FADAC7" fill-opacity="0.38"/>
    </svg>

    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          <div class="footer-logo-wrap">
            <img src="<?= e($logoSrc) ?>" alt="<?= e($brandName) ?> — UI/UX &amp; IT Consulting" onerror="this.onerror=null;this.src='assets/images/logo-atma.png';">
          </div>
          <p><?= e($shortBio) ?></p>
          <div class="social-links">
            <a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Instagram">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </a>
            <a href="<?= e($linkedinUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="LinkedIn">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
            </a>
            <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="WhatsApp">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
            </a>
          </div>
        </div>

        <div>
          <h4 class="footer-title">Navigasi Utama</h4>
          <ul class="footer-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="<?= e($footerServicesHref) ?>">Layanan Agensi</a></li>
            <li><a href="portofolio.php">Galeri Portofolio</a></li>
            <li><a href="tim.php">Tim Kami</a></li>
            <li><a href="kontak.php">Kontak &amp; Konsultasi</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-title">Layanan</h4>
          <ul class="footer-links">
            <li><a href="<?= e($footerServicesHref) ?>">UI/UX Design</a></li>
            <li><a href="<?= e($footerServicesHref) ?>">Design System</a></li>
            <li><a href="<?= e($footerServicesHref) ?>">IT Cloud Architecture</a></li>
            <li><a href="<?= e($footerServicesHref) ?>">Microservices Modernization</a></li>
            <li><a href="<?= e($footerServicesHref) ?>">Security Code Audit</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-title">Kantor Studio</h4>
          <div class="footer-address-row">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <span><?= e($address) ?></span>
          </div>
          <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer" class="footer-wa-pill">
            <span class="footer-wa-dot" aria-hidden="true"></span>
            <span>WhatsApp: <?= e($phone) ?></span>
          </a>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          &copy; <span id="current-year"><?= date('Y') ?></span> <?= e($brandName) ?>. Hak Cipta Dilindungi Undang-Undang.
        </div>
        <div>
          <a href="admin/login.php" class="footer-admin-link">Panel Masuk CMS Admin &rarr;</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="assets/js/vendor/gsap.min.js"></script>
  <script src="assets/js/vendor/ScrollTrigger.min.js"></script>
  <script src="assets/js/main.js"></script>
  <?php foreach ($extraScripts as $scriptPath): ?>
  <script src="<?= e($scriptPath) ?>"></script>
  <?php endforeach; ?>
  <script src="assets/js/animations.js"></script>
</body>
</html>

<?php
/**
 * Header & Global Navigation Partial — Atma Creative
 * Variabel opsional dari halaman pemanggil:
 * - $pageTitle (string)
 * - $activeNav ('beranda'|'tentang'|'layanan'|'portofolio'|'tim'|'kontak')
 * - $bodyClass (string)
 * - $siteProfile (array)
 */
if (!isset($siteProfile) || !is_array($siteProfile)) {
    $siteProfile = fetch_site_profile();
}
$pageTitle = $pageTitle ?? ($siteProfile['brand_name'] . ' — UI/UX Design & IT Consulting Agency');
$activeNav = $activeNav ?? 'beranda';
$bodyClass = $bodyClass ?? '';

$logoSrc = resolve_asset_url($siteProfile['logo_url'] ?? 'assets/images/logo-atma.png', 'assets/images/logo-atma.png');
$faviconSrc = resolve_asset_url($siteProfile['favicon_url'] ?? 'assets/images/favicon.png', 'assets/images/favicon.png');
$brandName = $siteProfile['brand_name'] ?? 'Atma Creative';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" type="image/png" href="<?= e($faviconSrc) ?>">
  <link rel="stylesheet" href="assets/css/globals.css">
  <link rel="stylesheet" href="assets/css/public.css">
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>

  <!-- Global Header / Navbar -->
  <header class="site-header">
    <div class="container">
      <nav class="navbar">
        <a href="index.php" class="navbar-brand">
          <img src="<?= e($logoSrc) ?>" alt="<?= e($brandName) ?> — UI/UX &amp; IT Consulting" onerror="this.onerror=null;this.src='assets/images/logo-atma.png';">
        </a>

        <ul class="nav-links">
          <li><a href="index.php" class="nav-link<?= $activeNav === 'beranda' ? ' active' : '' ?>">Beranda</a></li>
          <li><a href="tentang.php" class="nav-link<?= $activeNav === 'tentang' ? ' active' : '' ?>">Tentang Kami</a></li>
          <li><a href="layanan.php" class="nav-link<?= $activeNav === 'layanan' ? ' active' : '' ?>">Layanan</a></li>
          <li><a href="portofolio.php" class="nav-link<?= $activeNav === 'portofolio' ? ' active' : '' ?>">Portofolio</a></li>
          <li><a href="tim.php" class="nav-link<?= $activeNav === 'tim' ? ' active' : '' ?>">Tim</a></li>
          <li><a href="kontak.php" class="nav-link<?= $activeNav === 'kontak' ? ' active' : '' ?>">Kontak</a></li>
        </ul>

        <div class="nav-actions">
          <a href="kontak.php" class="btn-nav-cta">
            <span>Konsultasi Sekarang</span>
            <span class="cta-arrow" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </span>
          </a>
          <button class="menu-toggle" aria-label="Buka Menu Navigasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
        </div>
      </nav>
    </div>
  </header>

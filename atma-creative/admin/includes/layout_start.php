<?php
/**
 * Shared Admin CMS Sidebar & Header Shell (Top)
 */
$adminPageTitle = $adminPageTitle ?? 'CMS Admin — Atma Creative';
$adminActiveMenu = $adminActiveMenu ?? 'dashboard';
$adminHeading = $adminHeading ?? 'Dashboard';
$adminSubheading = $adminSubheading ?? '';
$adminHeaderActionsHtml = $adminHeaderActionsHtml ?? '';

$siteProfile = $siteProfile ?? fetch_site_profile();
$adminUser = current_admin_user();
$unreadBadgeCount = get_unread_messages_count();
$admLogoSrc = resolve_asset_url($siteProfile['logo_url'] ?? 'assets/images/logo-atma.png', 'assets/images/logo-atma.png', true);
$admFaviconSrc = resolve_asset_url($siteProfile['favicon_url'] ?? 'assets/images/favicon.png', 'assets/images/favicon.png', true);
$adminInitial = strtoupper(substr((string) ($adminUser['name'] ?? 'A'), 0, 1)) ?: 'A';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminPageTitle) ?></title>
  <link rel="icon" type="image/png" href="<?= e($admFaviconSrc) ?>">
  <link rel="stylesheet" href="../assets/css/globals.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

  <div class="admin-layout">
    <!-- Clean Minimalist Sidebar -->
    <aside class="admin-sidebar">
      <div class="sidebar-brand">
        <div class="sidebar-logo-wrap">
          <img src="<?= e($admLogoSrc) ?>" alt="<?= e($siteProfile['brand_name'] ?? 'Atma Creative') ?>" onerror="this.onerror=null;this.src='../assets/images/logo-atma.png';">
        </div>
        <span class="sidebar-brand-badge">CMS</span>
      </div>

      <nav class="sidebar-menu">
        <span class="menu-label">Utama</span>
        <a href="dashboard.php" class="sidebar-link<?= $adminActiveMenu === 'dashboard' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect></svg>
            <span>Dashboard</span>
          </div>
        </a>

        <a href="pesan.php" class="sidebar-link<?= $adminActiveMenu === 'pesan' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            <span>Pesan Masuk</span>
          </div>
          <?php if ($unreadBadgeCount > 0): ?>
            <span id="sidebar-unread-count" class="badge badge-new"><?= $unreadBadgeCount ?></span>
          <?php endif; ?>
        </a>

        <span class="menu-label">Kelola Konten</span>
        <a href="profil.php" class="sidebar-link<?= $adminActiveMenu === 'profil' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Profil &amp; Kontak</span>
          </div>
        </a>

        <a href="layanan.php" class="sidebar-link<?= $adminActiveMenu === 'layanan' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            <span>Layanan</span>
          </div>
        </a>

        <a href="portofolio.php" class="sidebar-link<?= $adminActiveMenu === 'portofolio' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
            <span>Portofolio</span>
          </div>
        </a>

        <a href="tim.php" class="sidebar-link<?= $adminActiveMenu === 'tim' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Tim &amp; Testimoni</span>
          </div>
        </a>

        <span class="menu-label">Pengaturan</span>
        <a href="ganti-password.php" class="sidebar-link<?= $adminActiveMenu === 'password' ? ' active' : '' ?>">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <span>Ganti Password</span>
          </div>
        </a>

        <a href="../index.php" target="_blank" class="sidebar-link sidebar-link--external">
          <div class="sidebar-link-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            <span>Lihat Web Publik</span>
          </div>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="user-profile-summary">
          <div class="user-avatar-mini"><?= e($adminInitial) ?></div>
          <div class="user-info-text">
            <strong id="admin-user-name"><?= e($adminUser['name'] ?? 'Administrator') ?></strong>
            <span>Lead Admin</span>
          </div>
        </div>
        <a href="logout.php" class="logout-btn" title="Keluar" onclick="return confirm('Apakah Anda yakin ingin keluar dari panel admin?');">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
        </a>
      </div>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main">
      <header class="admin-header">
        <div class="admin-header-left">
          <button id="admin-mobile-toggle" class="admin-mobile-toggle" aria-label="Toggle Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
          <div class="admin-header-title">
            <h1><?= e($adminHeading) ?></h1>
            <?php if ($adminSubheading !== ''): ?>
              <p class="admin-header-subtitle"><?= e($adminSubheading) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($adminHeaderActionsHtml !== ''): ?>
          <div class="admin-header-actions">
            <?= $adminHeaderActionsHtml ?>
          </div>
        <?php endif; ?>
      </header>

      <div class="admin-body">
        <?php
          $admFlash = get_flash();
          if ($admFlash):
        ?>
          <div class="alert alert-<?= $admFlash['type'] === 'success' ? 'success' : 'danger' ?>" role="alert" style="margin-bottom: 1.25rem;">
            <span><?= e($admFlash['message']) ?></span>
          </div>
        <?php endif; ?>

<?php
require_once __DIR__ . '/config/app.php';

$siteProfile = fetch_site_profile();
$portfolios = fetch_portfolios();
$categories = [];
foreach ($portfolios as $p) {
    $cat = trim((string) ($p['category'] ?? ''));
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}

$pageTitle = 'Galeri Portofolio & Studi Kasus — ' . ($siteProfile['brand_name'] ?? 'Atma Creative');
$activeNav = 'portofolio';
$extraScripts = ['assets/js/portfolio.js'];

require __DIR__ . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-hero" style="padding: 4.5rem 0 3rem;">
    <div class="container">
      <div class="section-header" style="margin-bottom: 0;">
        <div class="section-tag">Karya &amp; Rekam Jejak</div>
        <h1 class="section-title">Portofolio &amp; Studi Kasus Produk Digital</h1>
        <p class="section-subtitle">
          Eksplorasi proyek-proyek terpilih yang membuktikan kekuatan sinergi desain estetis dan stabilitas teknologi.
        </p>
      </div>
    </div>
  </section>

  <!-- Portfolio Section with Dynamic Filtering -->
  <section class="portfolio-section">
    <div class="container">
      <div class="portfolio-filter-tabs">
        <button class="filter-btn active" data-category="Semua">Semua Kategori</button>
        <?php foreach ($categories as $cat): ?>
          <button class="filter-btn" data-category="<?= e($cat) ?>"><?= e($cat) ?></button>
        <?php endforeach; ?>
      </div>

      <!-- Dynamic Portfolio Grid Container -->
      <div id="portfolio-grid-container" class="portfolio-grid">
        <?php foreach ($portfolios as $item): ?>
          <?php
            $imgSrc = resolve_asset_url($item['image_url'] ?? '', 'assets/images/portfolio/port-banking.svg');
            $badgeClass = (($item['category'] ?? '') === 'UI/UX Design') ? 'badge-primary' : 'badge-secondary';
          ?>
          <div class="card portfolio-card" data-id="<?= e($item['id']) ?>" data-category="<?= e($item['category']) ?>">
            <div class="portfolio-img-wrapper">
              <img src="<?= e($imgSrc) ?>" alt="<?= e($item['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/images/portfolio/port-banking.svg';">
              <div class="portfolio-overlay">
                <button class="btn btn-primary btn-sm view-detail-btn" data-id="<?= e($item['id']) ?>">Lihat Studi Kasus</button>
              </div>
            </div>
            <div class="portfolio-body">
              <div class="portfolio-meta">
                <span class="badge <?= $badgeClass ?>"><?= e($item['category']) ?></span>
                <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;"><?= e($item['year'] ?? '2024') ?></span>
              </div>
              <h3><?= e($item['title']) ?></h3>
              <p><?= e($item['summary'] ?? '') ?></p>
              <?php if (!empty($item['metrics'])): ?>
                <div class="portfolio-metric-pill"><?= e($item['metrics']) ?></div>
              <?php endif; ?>
              <div class="portfolio-footer-link view-detail-btn" data-id="<?= e($item['id']) ?>" style="cursor: pointer;">
                <span>Eksplorasi Detail</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Project Detail Modal -->
  <div id="portfolio-detail-modal" class="modal-overlay" aria-hidden="true">
    <div class="modal-container" style="max-width: 760px;">
      <div class="modal-header">
        <span class="modal-title" style="font-size: 1.15rem; color: var(--text-muted);">Studi Kasus Proyek</span>
        <button id="modal-close-btn" class="modal-close" aria-label="Tutup">&times;</button>
      </div>
      <div id="modal-project-content" class="modal-body"></div>
    </div>
  </div>

  <script>
    window.ATMA_PORTFOLIOS = <?= json_encode($portfolios, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
  </script>

<?php require __DIR__ . '/includes/footer.php'; ?>

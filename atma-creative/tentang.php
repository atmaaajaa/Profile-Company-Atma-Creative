<?php
require_once __DIR__ . '/config/app.php';

$siteProfile = fetch_site_profile();
$pageTitle = 'Tentang Kami — ' . ($siteProfile['brand_name'] ?? 'Atma Creative');
$activeNav = 'tentang';
$bodyClass = 'about-page';

$heroPhotoSrc = resolve_asset_url($siteProfile['hero_photo_url'] ?? 'assets/images/team/team-hero.jpg', 'assets/images/team/team-hero.jpg');
$historyText = $siteProfile['history'] ?? '';
$visionText = $siteProfile['vision'] ?? '';
$missionList = is_array($siteProfile['mission'] ?? null) ? $siteProfile['mission'] : [];

require __DIR__ . '/includes/header.php';
?>

  <!-- About Hero Section (Asymmetric Layout + Floating Metrics) -->
  <section class="about-hero">
    <div class="about-hero-container">
      <div class="about-hero-grid">
        <div class="about-hero-left">
          <div class="about-accent-pill" aria-hidden="true"></div>

          <h1 class="about-hero-title">
            <span class="about-title-line-mask">
              <span class="about-title-line">Dari Studio Desain Butik Hingga</span>
            </span>
            <span class="about-title-line-mask">
              <span class="about-title-line about-title-accent">Mitra Konsultasi Terpadu</span>
            </span>
          </h1>

          <p class="about-hero-desc"><?= e($historyText) ?></p>

          <a href="#visi-misi" class="about-outline-cta">
            <span>Tentang Kami</span>
            <span class="cta-arrow" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </span>
          </a>
        </div>

        <div class="about-hero-visual">
          <div class="about-photo-stage">
            <div class="about-photo-parallax">
              <div class="about-photo-backdrop" aria-hidden="true"></div>
              <div class="about-photo-skew">
                <div class="about-photo-wipe">
                  <div class="about-photo-unskew">
                    <img src="<?= e($heroPhotoSrc) ?>" width="519" height="331" alt="Tim Inti Atma Creative" class="about-photo-img" onerror="this.onerror=null;this.src='assets/images/team/team-hero.jpg';">
                  </div>
                </div>
              </div>
            </div>

            <div class="about-metrics-parallax">
              <div class="about-metrics-card">
                <div class="about-metric-item">
                  <div class="about-metric-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                  </div>
                  <div class="about-metric-num" data-count-target="45" data-count-suffix="+">45+</div>
                  <p class="about-metric-label">Proyek Selesai</p>
                </div>

                <div class="about-metric-item">
                  <div class="about-metric-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M15 11V5l-3-3-3 3v2H3v14h18V11h-6zm-8 8H5v-2h2v2zm0-4H5v-2h2v2zm0-4H5V9h2v2zm6 8h-2v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V9h2v2zm0-4h-2V5h2v2zm6 12h-2v-2h2v2zm0-4h-2v-2h2v2z"/>
                    </svg>
                  </div>
                  <div class="about-metric-num" data-count-target="30" data-count-suffix="+">30+</div>
                  <p class="about-metric-label">Mitra Korporasi</p>
                </div>

                <div class="about-metric-item">
                  <div class="about-metric-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                    </svg>
                  </div>
                  <div class="about-metric-num" data-count-target="99.4" data-count-decimals="1" data-count-suffix="%">99.4%</div>
                  <p class="about-metric-label">Kepuasan Klien</p>
                </div>

                <div class="about-metric-item">
                  <div class="about-metric-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/>
                    </svg>
                  </div>
                  <div class="about-metric-num" data-count-target="5" data-count-suffix="+ Th">5+ Th</div>
                  <p class="about-metric-label">Pengalaman Industri</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Vision & Mission Section (Slanted Photo Cards) -->
  <section id="visi-misi" class="vm-section">
    <div class="vm-container">
      <div class="vm-header">
        <div class="vm-accent-pill" aria-hidden="true"></div>
        <div class="vm-eyebrow">ARAH &amp; KOMITMEN</div>
        <h2 class="vm-title">Visi &amp; Misi <span class="vm-title-accent"><?= e($siteProfile['brand_name']) ?></span></h2>
        <p class="vm-subtitle">
          Kompas strategis yang memandu setiap langkah kami dalam berkarya dan berinovasi.
        </p>
      </div>

      <div class="vm-grid">
        <!-- Left Card: Visi Perusahaan -->
        <article class="vm-card">
          <div class="vm-card-body">
            <div class="vm-icon-badge" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </div>
            <h3 class="vm-card-title">Visi Perusahaan</h3>
            <div class="vm-card-line" aria-hidden="true"></div>
            <p class="vm-quote">&ldquo;<?= e($visionText) ?>&rdquo;</p>
          </div>

          <div class="vm-card-media">
            <div class="vm-media-skew">
              <div class="vm-media-wipe">
                <div class="vm-media-unskew">
                  <img src="assets/images/vision-skyscraper.jpg" alt="Arsitektur pencakar langit kaca modern mencerminkan visi ke depan" class="vm-card-img" loading="lazy">
                </div>
              </div>
            </div>
          </div>
        </article>

        <!-- Right Card: Misi Strategis -->
        <article class="vm-card">
          <div class="vm-card-body">
            <div class="vm-icon-badge" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <circle cx="12" cy="12" r="5"/>
                <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                <path d="M19.5 4.5 13 11"/>
                <path d="M16 4h4v4"/>
              </svg>
            </div>
            <h3 class="vm-card-title">Misi Strategis</h3>
            <div class="vm-card-line" aria-hidden="true"></div>
            <ul class="vm-mission-list">
              <?php foreach ($missionList as $missionItem): ?>
              <li class="vm-mission-item">
                <span class="vm-bullet-dot" aria-hidden="true"></span>
                <span><?= e($missionItem) ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="vm-card-media">
            <div class="vm-media-skew">
              <div class="vm-media-wipe">
                <div class="vm-media-unskew">
                  <img src="assets/images/mission-workspace.jpg" alt="Meja kerja minimalis modern dengan laptop dan tanaman hijau" class="vm-card-img" loading="lazy">
                </div>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Prinsip Kerja Kami Section (4-Column Principle Cards) -->
  <section class="prinsip-section" aria-labelledby="prinsip-heading">
    <div class="prinsip-container">
      <header class="prinsip-header">
        <div class="prinsip-accent-pill" aria-hidden="true"></div>
        <div class="prinsip-eyebrow">NILAI &amp; PRINSIP</div>
        <h2 class="prinsip-title" id="prinsip-heading">Prinsip Kerja Kami</h2>
        <p class="prinsip-subtitle">
          Nilai-nilai dasar yang dipegang teguh oleh setiap anggota tim dalam setiap fase kerja.
        </p>
      </header>

      <div class="prinsip-grid">
        <article class="prinsip-card">
          <div class="prinsip-icon-wrap" aria-hidden="true">
            <svg class="prinsip-icon-blob" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M34.5 4.2C47.8 2.8 60.4 12.1 62.6 25.4C64.8 38.7 56.2 54.6 43.2 59.8C30.2 65 13.8 60.4 6.6 48.2C-0.6 36 2.8 18.6 13.8 10.4C20.2 5.6 26.8 5 34.5 4.2Z" fill="#FDECE2" />
            </svg>
            <svg class="prinsip-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="8.5" r="3" />
              <path d="M7.5 19v-1.2a4.5 4.5 0 0 1 9 0V19" />
              <circle cx="5.75" cy="10.25" r="2.25" />
              <path d="M2.5 18.5v-.8a3.25 3.25 0 0 1 3.75-3.2" />
              <circle cx="18.25" cy="10.25" r="2.25" />
              <path d="M21.5 18.5v-.8a3.25 3.25 0 0 0-3.75-3.2" />
            </svg>
          </div>
          <h3 class="prinsip-card-title">User-Centric Empathy</h3>
          <p class="prinsip-card-desc">
            Setiap keputusan desain dan teknologi berakar pada pemahaman mendalam tentang kebutuhan dan friksi pengguna akhir.
          </p>
          <span class="prinsip-card-bar" aria-hidden="true"></span>
        </article>

        <article class="prinsip-card">
          <div class="prinsip-icon-wrap" aria-hidden="true">
            <svg class="prinsip-icon-blob" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M31.2 5.4C44.9 3.2 58.6 11.4 61.5 24.8C64.4 38.2 56.1 53.9 42.8 59.4C29.5 64.9 13.2 58.7 6.8 46.1C0.4 33.5 4.2 16.8 15.6 9.8C20.8 6.6 25.4 6.3 31.2 5.4Z" fill="#FDECE2" />
            </svg>
            <svg class="prinsip-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="12 3.5 20.5 8 12 12.5 3.5 8 12 3.5" />
              <polyline points="3.5 12 12 16.5 20.5 12" />
              <polyline points="3.5 16 12 20.5 20.5 16" />
            </svg>
          </div>
          <h3 class="prinsip-card-title">Scalable Architecture</h3>
          <p class="prinsip-card-desc">
            Kami merancang sistem teknologi yang tahan masa depan, modular, dan siap mendukung pertumbuhan volume transaksi tinggi.
          </p>
          <span class="prinsip-card-bar" aria-hidden="true"></span>
        </article>

        <article class="prinsip-card">
          <div class="prinsip-icon-wrap" aria-hidden="true">
            <svg class="prinsip-icon-blob" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M33.4 4.8C46.5 4.2 59.2 13.5 61.4 26.8C63.6 40.1 54.5 55.2 41.2 59.8C27.9 64.4 12.2 58.1 6.4 45.4C0.6 32.7 5.2 16.5 16.8 9.6C22.2 6.4 27.6 5.1 33.4 4.8Z" fill="#FDECE2" />
            </svg>
            <svg class="prinsip-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3.2l7 2.8v5.2c0 4.8-3.2 8.7-7 10.1-3.8-1.4-7-5.3-7-10.1V6l7-2.8z" />
              <polyline points="9.2 12.2 11.2 14.2 15.2 10.2" />
            </svg>
          </div>
          <h3 class="prinsip-card-title">Radical Transparency</h3>
          <p class="prinsip-card-desc">
            Komunikasi terbuka, dokumentasi kode &amp; aset yang menyeluruh, serta estimasi biaya yang jelas tanpa biaya tersembunyi.
          </p>
          <span class="prinsip-card-bar" aria-hidden="true"></span>
        </article>

        <article class="prinsip-card">
          <div class="prinsip-icon-wrap" aria-hidden="true">
            <svg class="prinsip-icon-blob" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M35.2 5.1C48.4 6.2 60.1 15.6 61.8 28.9C63.5 42.2 53.8 56.1 40.4 60.2C27 64.3 11.8 57.5 6.5 44.6C1.2 31.7 6.1 15.4 17.8 9.1C23.5 6 29.2 4.6 35.2 5.1Z" fill="#FDECE2" />
            </svg>
            <svg class="prinsip-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9.5 17.5h5" />
              <path d="M10.5 20.5h3" />
              <path d="M14.7 14.5c.2-.9.6-1.6 1.3-2.3A4.5 4.5 0 0 0 17.2 9a5.2 5.2 0 1 0-10.4 0c0 1.2.4 2.3 1.2 3.2.7.7 1.1 1.4 1.3 2.3h5.4z" />
              <line x1="12" y1="1.8" x2="12" y2="2.6" />
              <line x1="4.8" y1="4.8" x2="5.4" y2="5.4" />
              <line x1="19.2" y1="4.8" x2="18.6" y2="5.4" />
              <line x1="2.8" y1="9.5" x2="3.7" y2="9.5" />
              <line x1="20.3" y1="9.5" x2="21.2" y2="9.5" />
            </svg>
          </div>
          <h3 class="prinsip-card-title">Impactful Innovation</h3>
          <p class="prinsip-card-desc">
            Fokus pada metrik bisnis terukur dan hasil konkret di lapangan, bukan sekadar mengikuti tren teknologi sesaat.
          </p>
          <span class="prinsip-card-corner-wave" aria-hidden="true"></span>
          <span class="prinsip-card-bar" aria-hidden="true"></span>
        </article>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

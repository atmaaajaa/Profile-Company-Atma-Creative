<?php
require_once __DIR__ . '/config/app.php';

$siteProfile = fetch_site_profile();
$featuredPortfolios = fetch_portfolios(3);
$testimonials = fetch_testimonials();

$pageTitle = ($siteProfile['brand_name'] ?? 'Atma Creative') . ' — UI/UX Design & IT Consulting Agency';
$activeNav = 'beranda';
$logoSrc = resolve_asset_url($siteProfile['logo_url'] ?? 'assets/images/logo-atma.png', 'assets/images/logo-atma.png');

require __DIR__ . '/includes/header.php';
?>

  <!-- Hero Banner (Asymmetric 50/50 Layout) -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-grid">
        <!-- Left Column (50%) -->
        <div class="hero-content">
          <div class="hero-badge"></div>

          <h1 class="hero-title">
            Visi Kami
            <span class="hero-title-accent">Menjadi Mitra Digital<br>Terpercaya</span>
          </h1>

          <p class="hero-subtitle">
            Kami berkomitmen untuk menghadirkan solusi teknologi terbaik yang membantu bisnis berkembang di era digital.
          </p>
        </div>

        <!-- Right Column (50%: Realistic Laptop + Orbit + 4 Floating Cards) -->
        <div class="hero-visual">
          <div class="hero-showcase">
            <!-- Thin Orange Orbit Arcs -->
            <svg class="hero-orbit-svg" viewBox="0 0 600 460" fill="none" aria-hidden="true">
              <ellipse cx="320" cy="240" rx="235" ry="155" transform="rotate(-14 320 240)" stroke="rgba(224, 90, 43, 0.34)" stroke-width="1.25"/>
              <circle cx="290" cy="230" r="245" stroke="rgba(224, 90, 43, 0.14)" stroke-width="1" stroke-dasharray="5 6"/>
            </svg>

            <!-- Laptop Mockup Parallax Layer -->
            <div class="hero-parallax-laptop">
              <div class="laptop-stage">
                <svg viewBox="0 0 600 430" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Mockup MacBook Space Gray menampilkan logo Atma Creative">
                  <defs>
                    <linearGradient id="lidOuter" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#4A4E54"/>
                      <stop offset="50%" stop-color="#2E3136"/>
                      <stop offset="100%" stop-color="#1E2023"/>
                    </linearGradient>
                    <linearGradient id="deckTop" x1="0" y1="0" x2="1" y2="0.8">
                      <stop offset="0%" stop-color="#A8ACB3"/>
                      <stop offset="50%" stop-color="#8B9098"/>
                      <stop offset="100%" stop-color="#6F747C"/>
                    </linearGradient>
                    <linearGradient id="deckSide" x1="0" y1="0" x2="1" y2="0">
                      <stop offset="0%" stop-color="#767B83"/>
                      <stop offset="50%" stop-color="#585C63"/>
                      <stop offset="100%" stop-color="#3E4147"/>
                    </linearGradient>
                    <linearGradient id="screenBg" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#FFFFFF"/>
                      <stop offset="100%" stop-color="#FFF7F0"/>
                    </linearGradient>
                    <linearGradient id="blobOrange" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#F59E56"/>
                      <stop offset="100%" stop-color="#E05A2B"/>
                    </linearGradient>
                    <radialGradient id="floorShadow" cx="50%" cy="50%" r="50%">
                      <stop offset="0%" stop-color="#1E1E1E" stop-opacity="0.22"/>
                      <stop offset="65%" stop-color="#1E1E1E" stop-opacity="0.08"/>
                      <stop offset="100%" stop-color="#1E1E1E" stop-opacity="0"/>
                    </radialGradient>
                    <clipPath id="screenClip">
                      <rect x="0" y="0" width="340" height="198" rx="4"/>
                    </clipPath>
                  </defs>

                  <ellipse cx="278" cy="366" rx="235" ry="44" transform="rotate(4 278 366)" fill="url(#floorShadow)"/>
                  <path d="M138 282 L494 316 L394 378 C390 381 384 382 378 381 L38 345 C32 344 30 340 35 336 Z" fill="url(#deckTop)"/>
                  <path d="M32 342 C32 344 35 346 39 346 L378 382 C384 383 391 381 395 378 L494 316 L494 322 L395 384 C390 388 384 389 377 388 L39 352 C34 351 32 348 32 345 Z" fill="url(#deckSide)"/>
                  <path d="M180 356 L224 361 L220 365 L176 360 Z" fill="#464A50" opacity="0.65"/>

                  <g transform="matrix(1.0, 0.095, -0.78, 0.45, 138, 284)">
                    <rect x="26" y="10" width="306" height="66" rx="4" fill="#3B3F46" stroke="#5A5F68" stroke-width="0.8"/>
                    <g fill="#1D1F23">
                      <rect x="31" y="14" width="296" height="7" rx="1.2"/>
                      <rect x="31" y="24" width="20" height="8.5" rx="1.2"/><rect x="53" y="24" width="18" height="8.5" rx="1.2"/><rect x="73" y="24" width="18" height="8.5" rx="1.2"/><rect x="93" y="24" width="18" height="8.5" rx="1.2"/><rect x="113" y="24" width="18" height="8.5" rx="1.2"/><rect x="133" y="24" width="18" height="8.5" rx="1.2"/><rect x="153" y="24" width="18" height="8.5" rx="1.2"/><rect x="173" y="24" width="18" height="8.5" rx="1.2"/><rect x="193" y="24" width="18" height="8.5" rx="1.2"/><rect x="213" y="24" width="18" height="8.5" rx="1.2"/><rect x="233" y="24" width="18" height="8.5" rx="1.2"/><rect x="253" y="24" width="18" height="8.5" rx="1.2"/><rect x="273" y="24" width="18" height="8.5" rx="1.2"/><rect x="293" y="24" width="34" height="8.5" rx="1.2"/>
                      <rect x="31" y="34.5" width="28" height="8.5" rx="1.2"/><rect x="61" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="81" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="101" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="121" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="141" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="161" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="181" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="201" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="221" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="241" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="261" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="281" y="34.5" width="18" height="8.5" rx="1.2"/><rect x="301" y="34.5" width="26" height="8.5" rx="1.2"/>
                      <rect x="31" y="45" width="34" height="8.5" rx="1.2"/><rect x="67" y="45" width="18" height="8.5" rx="1.2"/><rect x="87" y="45" width="18" height="8.5" rx="1.2"/><rect x="107" y="45" width="18" height="8.5" rx="1.2"/><rect x="127" y="45" width="18" height="8.5" rx="1.2"/><rect x="147" y="45" width="18" height="8.5" rx="1.2"/><rect x="167" y="45" width="18" height="8.5" rx="1.2"/><rect x="187" y="45" width="18" height="8.5" rx="1.2"/><rect x="207" y="45" width="18" height="8.5" rx="1.2"/><rect x="227" y="45" width="18" height="8.5" rx="1.2"/><rect x="247" y="45" width="18" height="8.5" rx="1.2"/><rect x="267" y="45" width="18" height="8.5" rx="1.2"/><rect x="287" y="45" width="40" height="8.5" rx="1.2"/>
                      <rect x="31" y="55.5" width="22" height="8.5" rx="1.2"/><rect x="55" y="55.5" width="22" height="8.5" rx="1.2"/><rect x="79" y="55.5" width="24" height="8.5" rx="1.2"/><rect x="105" y="55.5" width="118" height="8.5" rx="1.2"/><rect x="225" y="55.5" width="24" height="8.5" rx="1.2"/><rect x="251" y="55.5" width="22" height="8.5" rx="1.2"/><rect x="275" y="55.5" width="52" height="8.5" rx="1.2"/>
                    </g>
                    <rect x="112" y="83" width="134" height="44" rx="5" fill="#7D828A" stroke="#5F646C" stroke-width="0.9"/>
                  </g>

                  <path d="M160 278 L492 308 L488 315 L154 284 Z" fill="#1C1E22"/>

                  <g transform="matrix(0.988, 0.082, -0.212, 0.960, 196, 78)">
                    <rect x="-13" y="-15" width="366" height="226" rx="13" fill="#6D727A"/>
                    <rect x="-10" y="-12" width="360" height="220" rx="11" fill="url(#lidOuter)"/>
                    <circle cx="170" cy="-6" r="2.2" fill="#3A3E45"/>
                    <circle cx="170" cy="-6" r="1" fill="#15181C"/>
                    <g clip-path="url(#screenClip)">
                      <rect x="0" y="0" width="340" height="198" fill="url(#screenBg)"/>
                      <path d="M242 -10 C255 24 298 42 350 38 L350 -10 Z" fill="url(#blobOrange)" opacity="0.92"/>
                      <circle cx="294" cy="18" r="26" fill="#F7A05B" opacity="0.55"/>
                      <path d="M-10 144 C36 140 76 164 88 208 L-10 208 Z" fill="url(#blobOrange)" opacity="0.92"/>
                      <circle cx="28" cy="182" r="28" fill="#F7A05B" opacity="0.45"/>
                      <image href="<?= e($logoSrc) ?>" x="62" y="64" width="216" height="72" preserveAspectRatio="xMidYMid meet"/>
                    </g>
                    <path d="M0 0 L150 0 L60 198 L0 198 Z" fill="#FFFFFF" opacity="0.06"/>
                  </g>
                </svg>
              </div>
            </div>

            <!-- 4 Floating Icon Cards Parallax Layer -->
            <div class="hero-parallax-cards">
              <div class="floating-card-slot floating-card-slot--1">
                <div class="floating-card-float">
                  <div class="floating-card floating-card--pen" title="UI/UX Design &amp; Vector Prototyping">
                    <svg width="42" height="42" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                      <path d="M8 24C11 13 37 13 40 24" stroke="#E05A2B" stroke-width="2" stroke-linecap="round"/>
                      <circle cx="8" cy="24" r="2.5" fill="#FFFFFF" stroke="#E05A2B" stroke-width="2"/>
                      <circle cx="40" cy="24" r="2.5" fill="#FFFFFF" stroke="#E05A2B" stroke-width="2"/>
                      <line x1="24" y1="10" x2="24" y2="16" stroke="#E05A2B" stroke-width="1.8" stroke-dasharray="2 2"/>
                      <rect x="21.5" y="13.5" width="5" height="5" rx="1" fill="#FFFFFF" stroke="#E05A2B" stroke-width="1.8"/>
                      <path d="M24 19L30.5 31.5L26.5 35.5H21.5L17.5 31.5L24 19Z" stroke="#E05A2B" stroke-width="2.1" stroke-linejoin="round" fill="#FFF7F2"/>
                      <line x1="24" y1="19" x2="24" y2="27.5" stroke="#E05A2B" stroke-width="1.8"/>
                      <circle cx="24" cy="28.5" r="1.8" fill="#E05A2B"/>
                    </svg>
                  </div>
                </div>
              </div>

              <div class="floating-card-slot floating-card-slot--2">
                <div class="floating-card-float">
                  <div class="floating-card floating-card--wireframe" title="Web Architecture &amp; Wireframe">
                    <svg width="94" height="62" viewBox="0 0 94 62" fill="none" aria-hidden="true">
                      <rect x="1" y="1" width="92" height="60" rx="8" fill="#FFFDFB" stroke="#F0ECE8" stroke-width="1.5"/>
                      <circle cx="11" cy="11" r="2.6" fill="#EF4444"/>
                      <circle cx="19" cy="11" r="2.6" fill="#F59E0B"/>
                      <circle cx="27" cy="11" r="2.6" fill="#10B981"/>
                      <line x1="6" y1="19" x2="88" y2="19" stroke="#F1EBE4" stroke-width="1.2"/>
                      <rect x="9" y="25" width="24" height="4.5" rx="2" fill="#E5E0DA"/>
                      <rect x="9" y="33" width="32" height="4.5" rx="2" fill="#E5E0DA"/>
                      <rect x="9" y="41" width="20" height="4.5" rx="2" fill="#E5E0DA"/>
                      <rect x="9" y="49" width="28" height="4.5" rx="2" fill="#E5E0DA"/>
                      <rect x="49" y="24" width="36" height="30" rx="5" fill="#FCE8DC"/>
                      <circle cx="75" cy="32" r="3" fill="#E05A2B"/>
                      <path d="M53 50L62 39L69 46L75 41L81 50H53Z" fill="#E05A2B"/>
                    </svg>
                  </div>
                </div>
              </div>

              <div class="floating-card-slot floating-card-slot--3">
                <div class="floating-card-float">
                  <div class="floating-card floating-card--code" title="Full-Stack &amp; Cloud Engineering">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#E05A2B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="8 7 3 12 8 17"/>
                      <polyline points="16 7 21 12 16 17"/>
                      <line x1="13.5" y1="5" x2="10.5" y2="19"/>
                    </svg>
                  </div>
                </div>
              </div>

              <div class="floating-card-slot floating-card-slot--4">
                <div class="floating-card-float">
                  <div class="floating-card floating-card--chart" title="Growth Analytics &amp; Performance">
                    <svg width="40" height="40" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                      <rect x="4" y="21" width="5.5" height="10" rx="1.5" fill="#F5A67E"/>
                      <rect x="12" y="15" width="5.5" height="16" rx="1.5" fill="#EE8252"/>
                      <rect x="20" y="9" width="5.5" height="22" rx="1.5" fill="#E05A2B"/>
                      <rect x="28" y="4" width="5.5" height="27" rx="1.5" fill="#D95B26"/>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tech Stack Bento Grid -->
  <section class="tech-bento-section">
    <div class="container">
      <div class="section-header">
        <div class="section-tag">Tech Stack &amp; Arsitektur</div>
        <h2 class="section-title">Ekosistem Teknologi Terkurasi untuk Keandalan Skala Enterprise</h2>
        <p class="section-subtitle">Kami memadukan standar desain produk modern dengan stack rekayasa backend yang cepat, aman, dan mudah diobservasi.</p>
      </div>

      <div class="bento-grid">
        <div class="bento-card bento-card--wide">
          <div>
            <div class="bento-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>
            </div>
            <h3>Cloud-Native Infrastructure &amp; Kubernetes</h3>
            <p>Merancang klaster kontainer elastis dengan Infrastructure-as-Code (Terraform), auto-scaling nol-downtime, serta pemantauan biaya FinOps secara real-time.</p>
          </div>
          <div class="bento-tags">
            <span class="bento-tag">AWS EKS</span>
            <span class="bento-tag">Google Cloud Run</span>
            <span class="bento-tag">Kubernetes</span>
            <span class="bento-tag">Terraform</span>
            <span class="bento-tag">GitHub Actions CI/CD</span>
          </div>
        </div>

        <div class="bento-card">
          <div>
            <div class="bento-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </div>
            <h3>Design Systems &amp; Figma</h3>
            <p>Token desain modular, aksesibilitas WCAG 2.1 AA, dan prototipe interaktif siap handoff.</p>
          </div>
          <div class="bento-tags">
            <span class="bento-tag">Figma Variables</span>
            <span class="bento-tag">WCAG 2.1</span>
            <span class="bento-tag">Prototyping</span>
          </div>
        </div>

        <div class="bento-card">
          <div>
            <div class="bento-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>Security &amp; Zero-Trust API</h3>
            <p>Audit kerentanan OWASP, enkripsi end-to-end, dan manajemen identitas JWT / OAuth 2.0.</p>
          </div>
          <div class="bento-tags">
            <span class="bento-tag">OWASP Audit</span>
            <span class="bento-tag">OAuth 2.0</span>
            <span class="bento-tag">Rate Limiting</span>
          </div>
        </div>

        <div class="bento-card bento-card--wide">
          <div>
            <div class="bento-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
            </div>
            <h3>High-Throughput Data &amp; Event Streaming</h3>
            <p>Optimasi skema relasional MySQL/PostgreSQL, Redis distributed caching, dan arsitektur event-driven Apache Kafka untuk transaksi ribuan request per detik.</p>
          </div>
          <div class="bento-tags">
            <span class="bento-tag">PostgreSQL</span>
            <span class="bento-tag">MySQL 8.4</span>
            <span class="bento-tag">Redis Cache</span>
            <span class="bento-tag">Apache Kafka</span>
            <span class="bento-tag">GraphQL / REST</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Portfolio Grid Preview (Connected to MySQL Portfolios) -->
  <section class="portfolio-section">
    <div class="container">
      <div class="section-header">
        <div class="section-tag">Portofolio Pilihan</div>
        <h2 class="section-title">Karya Unggulan yang Menghadirkan Dampak Nyata</h2>
        <p class="section-subtitle">Bukti komitmen kami dalam menghadirkan solusi fungsional yang terukur bagi berbagai skala industri.</p>
      </div>

      <div id="home-featured-portfolio" class="portfolio-grid">
        <?php if (empty($featuredPortfolios)): ?>
          <div style="grid-column: 1 / -1; text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
            Belum ada proyek portofolio yang diterbitkan.
          </div>
        <?php else: ?>
          <?php foreach ($featuredPortfolios as $item): ?>
            <?php
              $imgSrc = resolve_asset_url($item['image_url'] ?? '', 'assets/images/portfolio/port-banking.svg');
              $badgeClass = (($item['category'] ?? '') === 'UI/UX Design') ? 'badge-primary' : 'badge-secondary';
              $detailUrl = 'portofolio.php?project=' . urlencode((string) $item['id']);
            ?>
            <article class="card portfolio-card" data-id="<?= e($item['id']) ?>">
              <div class="portfolio-img-wrapper">
                <img src="<?= e($imgSrc) ?>" alt="<?= e($item['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/images/portfolio/port-banking.svg';">
                <div class="portfolio-overlay">
                  <a href="<?= e($detailUrl) ?>" class="btn btn-primary btn-sm">Lihat Studi Kasus</a>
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
                <a href="<?= e($detailUrl) ?>" class="portfolio-footer-link">
                  <span>Pelajari Studi Kasus</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div style="text-align: center; margin-top: 3rem;">
        <a href="portofolio.php" class="btn btn-secondary">Eksplorasi Seluruh Portofolio Kami</a>
      </div>
    </div>
  </section>

  <!-- Testimonials Section (Connected to MySQL Testimonials) -->
  <section class="testimonials-section">
    <div class="container">
      <div class="section-header">
        <div class="section-tag">Testimoni Klien</div>
        <h2 class="section-title">Apa Kata Mitra Bisnis yang Berkolaborasi Bersama Kami</h2>
        <p class="section-subtitle">Kepuasan dan dampak pertumbuhan nyata bagi klien adalah tolak ukur keberhasilan utama kami.</p>
      </div>

      <div class="testimonials-grid">
        <?php foreach ($testimonials as $tst): ?>
          <?php
            $rating = max(1, min(5, (int) ($tst['rating'] ?? 5)));
            $avatarSrc = resolve_asset_url($tst['avatar_url'] ?? '', 'assets/images/team/team-arya.jpg');
          ?>
          <div class="card testimonial-card">
            <div class="testimonial-stars" aria-label="Rating <?= $rating ?> dari 5">
              <?= str_repeat('&#9733;', $rating) ?><span style="color: #CBD5E1;"><?= str_repeat('&#9733;', 5 - $rating) ?></span>
            </div>
            <div class="testimonial-quote">&ldquo;<?= e($tst['quote']) ?>&rdquo;</div>
            <div class="testimonial-author">
              <img src="<?= e($avatarSrc) ?>" alt="<?= e($tst['client_name']) ?>" class="author-avatar" onerror="this.onerror=null;this.src='assets/images/team/team-arya.jpg';">
              <div class="author-info">
                <h4><?= e($tst['client_name']) ?></h4>
                <span><?= e($tst['company_title']) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

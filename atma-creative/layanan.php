<?php
require_once __DIR__ . '/config/app.php';

$siteProfile = fetch_site_profile();
$services = fetch_services();

$pageTitle = 'Layanan Kami — ' . ($siteProfile['brand_name'] ?? 'Atma Creative');
$activeNav = 'layanan';
$bodyClass = 'services-page';

require __DIR__ . '/includes/header.php';
?>

  <!-- Dedicated Services Page ("Layanan Kami" — Connected to MySQL via PDO) -->
  <section class="services-section services-section--page" id="layanan">
    <div class="services-container">
      <!-- Centered Section Header -->
      <div class="services-header">
        <div class="services-pill-badge">
          <span class="services-pill-dot" aria-hidden="true"></span>
          <span>Layanan Kami</span>
        </div>

        <h1 class="services-headline">
          Kombinasi Sempurna <span class="services-headline-accent">Desain Estetis &amp;</span><br>
          Fondasi Rekayasa TI
        </h1>

        <p class="services-subtext">
          Dari eksplorasi riset antarmuka awal hingga penyusunan infrastruktur komputasi awan yang elastis dan aman.
        </p>

        <div class="services-accent-divider" aria-hidden="true"></div>
      </div>

      <!-- Dynamic Service Cards Grid from Database -->
      <div class="service-grid">
        <?php if (empty($services)): ?>
          <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
            Belum ada data layanan yang diterbitkan.
          </div>
        <?php else: ?>
          <?php foreach ($services as $idx => $srv): ?>
            <?php
              $srvTitle = $srv['title'] ?? 'Layanan Agensi';
              $srvCat = $srv['category'] ?? 'UI/UX Design';
              $srvDesc = $srv['short_desc'] ?? '';
              $srvScope = is_array($srv['scope'] ?? null) ? $srv['scope'] : [];
              $isFree = ($srv['pricing_type'] ?? 'paid') === 'free';
              $priceText = $isFree
                ? 'Konsultasi Gratis'
                : (($srv['price_unit'] ?? 'Mulai dari / proyek') . ': ' . format_rupiah($srv['price'] ?? 0));
              $imgUrl = $srv['image_url'] ?? '';
              $hasCustomImage = $imgUrl !== '' && !str_starts_with($imgUrl, 'assets/images/portfolio/');
            ?>
            <article class="srv-card">
              <div class="srv-card-spotlight" aria-hidden="true"></div>
              <div class="srv-card-peach-blob" aria-hidden="true"></div>

              <div class="srv-card-inner">
                <div class="srv-top-row">
                  <div class="srv-icon-box" aria-hidden="true">
                    <?php if (($srv['icon'] ?? '') === 'server' || stripos($srvCat, 'IT') !== false): ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M17.5 19H9a6.5 6.5 0 1 1 5.95-9.1A4.5 4.5 0 1 1 17.5 19Z" fill="#FFEDD5"/>
                      <path d="M12 12v5"/>
                      <path d="m9.5 14.5 2.5-2.5 2.5 2.5"/>
                    </svg>
                    <?php else: ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M12 19l7-7 3 3-7 7-3-3z" fill="#FFEDD5"/>
                      <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/>
                      <path d="M2 2l7.586 7.586"/>
                      <circle cx="11" cy="11" r="2" fill="#EA580C"/>
                    </svg>
                    <?php endif; ?>
                  </div>

                  <div class="srv-text-col">
                    <span class="srv-pricing-badge <?= $isFree ? 'srv-pricing-badge--free' : 'srv-pricing-badge--paid' ?>">
                      <?= $isFree ? '&#10003; ' : '' ?><?= e($priceText) ?>
                    </span>
                    <h2 class="srv-title"><?= e($srvTitle) ?></h2>
                    <p class="srv-desc"><?= e($srvDesc) ?></p>
                  </div>

                  <div class="srv-3d-wrap" aria-hidden="true">
                    <?php if ($hasCustomImage || $idx >= 2): ?>
                      <div class="srv-dynamic-visual">
                        <img src="<?= e(resolve_asset_url($imgUrl, 'assets/images/portfolio/port-banking.svg')) ?>" alt="<?= e($srvTitle) ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/images/portfolio/port-banking.svg';">
                      </div>
                    <?php elseif ($idx === 0): ?>
                      <div class="srv-3d-hover-scale">
                        <div class="srv-3d-illustration">
                          <svg viewBox="0 0 260 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                              <filter id="srvSoftShadow1" x="-15%" y="-15%" width="140%" height="145%">
                                <feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#1E1E1E" flood-opacity="0.09"/>
                              </filter>
                              <linearGradient id="srvOrangeHeader" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#FB923C"/>
                                <stop offset="100%" stop-color="#EA580C"/>
                              </linearGradient>
                              <linearGradient id="srvCursorGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#FB923C"/>
                                <stop offset="100%" stop-color="#EA580C"/>
                              </linearGradient>
                            </defs>
                            <g transform="translate(24, 16) rotate(-5)" filter="url(#srvSoftShadow1)">
                              <rect x="0" y="0" width="166" height="118" rx="14" fill="#FFFFFF" stroke="#F1ECE7" stroke-width="1.2"/>
                              <rect x="0" y="0" width="166" height="24" rx="14" fill="#F9FAFB"/>
                              <rect x="0" y="14" width="166" height="10" fill="#F9FAFB"/>
                              <circle cx="14" cy="12" r="2.8" fill="#FCA5A5"/>
                              <circle cx="24" cy="12" r="2.8" fill="#FCD34D"/>
                              <circle cx="34" cy="12" r="2.8" fill="#6EE7B7"/>
                              <rect x="64" y="8" width="90" height="8" rx="4" fill="url(#srvOrangeHeader)" opacity="0.85"/>
                              <rect x="14" y="38" width="52" height="6" rx="3" fill="#E5E7EB"/>
                              <rect x="14" y="50" width="40" height="6" rx="3" fill="#F3F4F6"/>
                            </g>
                            <g transform="translate(52, 54)" filter="url(#srvSoftShadow1)">
                              <rect x="0" y="0" width="176" height="116" rx="16" fill="#FFFFFF" stroke="#EDE8E3" stroke-width="1.2"/>
                              <rect x="14" y="16" width="70" height="62" rx="10" fill="#FFF1E6"/>
                              <circle cx="64" cy="31" r="6" fill="#FB923C"/>
                              <path d="M20 68 L36 47 L48 60 L58 51 L78 68 H20 Z" fill="#EA580C" opacity="0.88"/>
                              <rect x="96" y="19" width="62" height="8" rx="4" fill="#D1D5DB"/>
                              <rect x="96" y="34" width="52" height="7" rx="3.5" fill="#E5E7EB"/>
                              <rect x="96" y="48" width="60" height="7" rx="3.5" fill="#E5E7EB"/>
                              <rect x="96" y="62" width="44" height="7" rx="3.5" fill="#F3F4F6"/>
                              <rect x="14" y="90" width="84" height="10" rx="5" fill="#F3F4F6"/>
                              <rect x="108" y="90" width="50" height="10" rx="5" fill="#FFEDD5"/>
                            </g>
                            <g class="srv-3d-bob" filter="url(#srvSoftShadow1)">
                              <path d="M190 134 L232 162 L211 168 L205 189 L190 134 Z" fill="url(#srvCursorGrad)" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                            </g>
                          </svg>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="srv-3d-hover-scale">
                        <div class="srv-3d-illustration srv-3d-illustration--delay">
                          <svg viewBox="0 0 260 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                              <filter id="srvSoftShadow2" x="-15%" y="-15%" width="140%" height="145%">
                                <feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#1E1E1E" flood-opacity="0.1"/>
                              </filter>
                              <linearGradient id="cloudMatte" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#FFFFFF"/>
                                <stop offset="70%" stop-color="#F8FAFC"/>
                                <stop offset="100%" stop-color="#E5E7EB"/>
                              </linearGradient>
                              <linearGradient id="rackTop" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#6B7280"/>
                                <stop offset="100%" stop-color="#4B5563"/>
                              </linearGradient>
                              <linearGradient id="rackFront" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#374151"/>
                                <stop offset="100%" stop-color="#1F2937"/>
                              </linearGradient>
                            </defs>
                            <g filter="url(#srvSoftShadow2)">
                              <g transform="translate(0, 44)">
                                <polygon points="74,126 150,118 202,129 126,138" fill="url(#rackTop)"/>
                                <polygon points="74,126 126,138 126,154 74,142" fill="#4B5563"/>
                                <polygon points="126,138 202,129 202,145 126,154" fill="url(#rackFront)"/>
                                <circle cx="86" cy="136" r="2.1" fill="#34D399"/><circle cx="94" cy="138" r="2.1" fill="#FB923C"/>
                              </g>
                              <g transform="translate(0, 22)">
                                <polygon points="74,126 150,118 202,129 126,138" fill="url(#rackTop)"/>
                                <polygon points="74,126 126,138 126,154 74,142" fill="#4B5563"/>
                                <polygon points="126,138 202,129 202,145 126,154" fill="url(#rackFront)"/>
                                <circle cx="86" cy="136" r="2.1" fill="#38BDF8"/><circle cx="94" cy="138" r="2.1" fill="#34D399"/>
                              </g>
                              <g transform="translate(0, 0)">
                                <polygon points="74,126 150,118 202,129 126,138" fill="url(#rackTop)"/>
                                <polygon points="74,126 126,138 126,154 74,142" fill="#4B5563"/>
                                <polygon points="126,138 202,129 202,145 126,154" fill="url(#rackFront)"/>
                                <circle cx="86" cy="136" r="2.1" fill="#34D399"/><circle cx="94" cy="138" r="2.1" fill="#38BDF8"/>
                              </g>
                            </g>
                            <g filter="url(#srvSoftShadow2)">
                              <path d="M84 108 H194 C211 108 224 95 224 79 C224 65 214 53 200 50 C197 30 179 16 158 16 C141 16 126 25 119 39 C114 36 108 35 102 35 C84 35 70 49 70 67 C56 70 46 81 46 95 C46 103 53 108 84 108 Z" fill="url(#cloudMatte)"/>
                            </g>
                            <g class="srv-3d-bob">
                              <path d="M138 42 L159 64 H147 V86 H129 V64 H117 L138 42 Z" fill="#C2410C" transform="translate(2, 3)" opacity="0.28"/>
                              <path d="M138 42 L159 64 H147 V86 H129 V64 H117 L138 42 Z" fill="#EA580C" stroke="#FFFFFF" stroke-width="1.5" stroke-linejoin="round"/>
                            </g>
                          </svg>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <?php if (!empty($srvScope)): ?>
                <ul class="srv-checklist">
                  <?php foreach (array_slice($srvScope, 0, 4) as $feat): ?>
                  <li class="srv-checklist-item">
                    <span class="srv-check-dot" aria-hidden="true">
                      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                    <span><?= e($feat) ?></span>
                  </li>
                  <?php endforeach; ?>
                </ul>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

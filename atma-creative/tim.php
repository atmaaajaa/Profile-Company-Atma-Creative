<?php
require_once __DIR__ . '/config/app.php';

$siteProfile = fetch_site_profile();
$teamMembers = fetch_team_members();
$pageTitle = 'Tim Kami — ' . ($siteProfile['brand_name'] ?? 'Atma Creative');
$activeNav = 'tim';

require __DIR__ . '/includes/header.php';
?>

  <!-- Tim Kami Hero / Landing Section (Connected to MySQL via PDO) -->
  <section class="team-hero-section" aria-labelledby="team-hero-heading">
    <div class="team-hero-container">
      <header class="team-hero-header">
        <h1 class="team-hero-title" id="team-hero-heading">Tim kami</h1>
        <p class="team-hero-subtitle">
          Temui para desainer berpengalaman dan arsitek teknologi yang berdedikasi menciptakan dampak bermakna bagi setiap produk digital klien kami.
        </p>
        <div class="team-hero-accent-line" aria-hidden="true"></div>
      </header>

      <div class="team-cards-grid">
        <?php foreach ($teamMembers as $member): ?>
          <?php
            $avatarSrc = resolve_asset_url($member['avatar_url'] ?? '', 'assets/images/team/team-arya.jpg');
            $skills = is_array($member['skills'] ?? null) ? $member['skills'] : [];
          ?>
          <article class="team-member-card">
            <div class="team-avatar-ring">
              <img class="team-avatar-img" src="<?= e($avatarSrc) ?>" alt="<?= e($member['name']) ?>" onerror="this.onerror=null;this.src='assets/images/team/team-arya.jpg';">
            </div>
            <h2 class="team-member-name"><?= e($member['name']) ?></h2>
            <div class="team-member-role"><?= e($member['role_title']) ?></div>
            <div class="team-skill-list">
              <?php foreach ($skills as $skill): ?>
                <span class="team-skill-badge"><?= e($skill) ?></span>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

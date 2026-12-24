<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();

$stmtServices = $pdo->prepare('SELECT COUNT(*) FROM services');
$stmtServices->execute();
$totalServices = (int) $stmtServices->fetchColumn();

$stmtPort = $pdo->prepare('SELECT COUNT(*) FROM portfolios');
$stmtPort->execute();
$totalPortfolios = (int) $stmtPort->fetchColumn();

$stmtTeam = $pdo->prepare('SELECT COUNT(*) FROM teams');
$stmtTeam->execute();
$totalTeam = (int) $stmtTeam->fetchColumn();

$stmtCountByStatus = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE status = :status');
$stmtCountByStatus->execute([':status' => 'Baru']);
$unreadCount = (int) $stmtCountByStatus->fetchColumn();

$stmtCountByStatus->execute([':status' => 'Dibaca']);
$readCount = (int) $stmtCountByStatus->fetchColumn();

$stmtCountByStatus->execute([':status' => 'Selesai']);
$doneCount = (int) $stmtCountByStatus->fetchColumn();

$totalMessages = max(1, $unreadCount + $readCount + $doneCount);

$stmtRecent = $pdo->prepare('SELECT * FROM messages ORDER BY submitted_at DESC, id DESC LIMIT 5');
$stmtRecent->execute();
$recentMessages = $stmtRecent->fetchAll();

$adminPageTitle = 'Dashboard Overview — CMS Admin Atma Creative';
$adminActiveMenu = 'dashboard';
$adminHeading = 'Dashboard Overview';
$adminSubheading = 'Ringkasan performa konten & aktivitas konsultasi';
$adminHeaderActionsHtml = '
  <a href="../index.php" target="_blank" class="btn btn-secondary btn-sm">Preview Web</a>
  <a href="pesan.php" class="btn btn-primary btn-sm">Buka Kotak Masuk</a>
';

function dashboard_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    if (!$parts || count($parts) === 0) return '?';
    if (count($parts) === 1) return strtoupper(substr($parts[0], 0, 2));
    return strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
}

require __DIR__ . '/includes/layout_start.php';
?>

  <!-- Bento Stat Widgets -->
  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-label">Pesan Baru</span>
        <div class="stat-icon blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
        </div>
      </div>
      <div class="stat-card-bottom">
        <h2><?= $unreadCount ?></h2>
        <span class="stat-hint" style="color: #2563EB;">Menunggu respon</span>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-label">Total Layanan</span>
        <div class="stat-icon primary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>
      </div>
      <div class="stat-card-bottom">
        <h2><?= $totalServices ?></h2>
        <span class="stat-hint">Tampil di halaman Layanan</span>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-label">Total Portofolio</span>
        <div class="stat-icon secondary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
        </div>
      </div>
      <div class="stat-card-bottom">
        <h2><?= $totalPortfolios ?></h2>
        <span class="stat-hint">Studi kasus terbit</span>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-label">Anggota Tim</span>
        <div class="stat-icon green">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
        </div>
      </div>
      <div class="stat-card-bottom">
        <h2><?= $totalTeam ?></h2>
        <span class="stat-hint">Spesialis inti</span>
      </div>
    </div>
  </div>

  <!-- 2-Column Bento Workspace -->
  <div class="dashboard-workspace">
    <!-- Recent Incoming Messages Table -->
    <div class="table-card">
      <div class="table-header">
        <div>
          <h3>Pesan Konsultasi Terbaru</h3>
          <p>Permohonan masuk dari formulir konsultasi publik</p>
        </div>
        <a href="pesan.php" class="btn btn-secondary btn-sm">Semua Pesan &rarr;</a>
      </div>

      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>Pengirim</th>
              <th>Layanan</th>
              <th>Waktu</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recentMessages)): ?>
              <tr><td colspan="5" style="text-align: center; color: var(--adm-text-muted); padding: 2.5rem;">Belum ada pesan masuk.</td></tr>
            <?php else: ?>
              <?php foreach ($recentMessages as $m): ?>
                <?php
                  $st = $m['status'] ?? 'Baru';
                  $stClass = $st === 'Baru' ? 'badge-new' : ($st === 'Dibaca' ? 'badge-read' : 'badge-done');
                ?>
                <tr>
                  <td>
                    <div class="table-sender">
                      <span class="sender-avatar"><?= e(dashboard_initials($m['full_name'])) ?></span>
                      <div>
                        <strong style="color: var(--adm-text-main);"><?= e($m['full_name']) ?></strong><br>
                        <span style="font-size: 0.78rem; color: var(--adm-text-muted);"><?= e($m['email']) ?></span>
                      </div>
                    </div>
                  </td>
                  <td><span class="badge <?= str_contains((string) $m['service_interest'], 'UI/UX') ? 'badge-primary' : 'badge-secondary' ?>"><?= e($m['service_interest']) ?></span></td>
                  <td style="font-size: 0.82rem; color: var(--adm-text-muted);"><?= e(substr((string) $m['submitted_at'], 0, 16)) ?></td>
                  <td><span class="badge <?= $stClass ?>"><?= e($st) ?></span></td>
                  <td><a href="pesan.php?id=<?= e($m['id']) ?>" class="btn btn-secondary btn-sm">Buka</a></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right Column: Inbox Health & Quick Actions -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
      <div class="table-card" style="padding: 1.5rem;">
        <h3 style="font-size: 1rem; margin-bottom: 0.25rem; color: var(--adm-text-main);">Status Kotak Masuk</h3>
        <p style="font-size: 0.82rem; color: var(--adm-text-muted); margin-bottom: 0;">Distribusi pesan konsultasi berdasarkan status</p>
        <div class="health-bar">
          <div class="health-seg-new" style="width: <?= round(($unreadCount / $totalMessages) * 100, 1) ?>%;"></div>
          <div class="health-seg-read" style="width: <?= round(($readCount / $totalMessages) * 100, 1) ?>%;"></div>
          <div class="health-seg-done" style="width: <?= round(($doneCount / $totalMessages) * 100, 1) ?>%;"></div>
        </div>
        <div class="health-legend">
          <span><i class="legend-dot" style="background: #3B82F6;"></i> Baru (<?= $unreadCount ?>)</span>
          <span><i class="legend-dot" style="background: #F59E0B;"></i> Dibaca (<?= $readCount ?>)</span>
          <span><i class="legend-dot" style="background: #10B981;"></i> Selesai (<?= $doneCount ?>)</span>
        </div>
      </div>

      <div class="table-card" style="padding: 1.5rem;">
        <h3 style="font-size: 1rem; margin-bottom: 0.25rem; color: var(--adm-text-main);">Aksi Cepat Konten</h3>
        <p style="font-size: 0.82rem; color: var(--adm-text-muted); margin-bottom: 0;">Kelola langsung modul utama website</p>
        <div class="quick-action-list">
          <a href="layanan.php" class="quick-action-item">
            <div class="quick-action-left">
              <div class="quick-action-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
              </div>
              <div class="quick-action-text">
                <strong>Kelola Layanan &amp; Harga</strong>
                <span>Halaman Layanan (layanan.php)</span>
              </div>
            </div>
            <span>&rarr;</span>
          </a>
          <a href="portofolio.php" class="quick-action-item">
            <div class="quick-action-left">
              <div class="quick-action-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
              </div>
              <div class="quick-action-text">
                <strong>Tambah Proyek Portofolio</strong>
                <span>Upload mockup &amp; metrik studi kasus</span>
              </div>
            </div>
            <span>&rarr;</span>
          </a>
          <a href="tim.php" class="quick-action-item">
            <div class="quick-action-left">
              <div class="quick-action-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
              </div>
              <div class="quick-action-text">
                <strong>Tim &amp; Testimoni Klien</strong>
                <span>Foto profil, skill pills, &amp; ulasan</span>
              </div>
            </div>
            <span>&rarr;</span>
          </a>
        </div>
      </div>
    </div>
  </div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

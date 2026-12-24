<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Token keamanan tidak valid.');
        header('Location: pesan.php');
        exit;
    }

    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'update_status' && $id > 0) {
        $newStatus = $_POST['status'] ?? 'Dibaca';
        if (in_array($newStatus, ['Baru', 'Dibaca', 'Selesai'], true)) {
            $stmt = $pdo->prepare('UPDATE messages SET status = :status WHERE id = :id');
            $stmt->execute([':status' => $newStatus, ':id' => $id]);
            set_flash('success', "Status pesan diperbarui ke '{$newStatus}'.");
        }
    } elseif ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = :id');
        $stmt->execute([':id' => $id]);
        set_flash('success', 'Pesan berhasil dihapus.');
    }

    header('Location: pesan.php');
    exit;
}

// Auto-mark message as Dibaca if opened via ?id=
$inspectId = (int) ($_GET['id'] ?? 0);
if ($inspectId > 0) {
    $markStmt = $pdo->prepare("UPDATE messages SET status = 'Dibaca' WHERE id = :id AND status = 'Baru'");
    $markStmt->execute([':id' => $inspectId]);
}

$filterStatus = $_GET['status'] ?? 'Semua';
$searchQuery = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT * FROM messages WHERE 1=1';
$params = [];
if (in_array($filterStatus, ['Baru', 'Dibaca', 'Selesai'], true)) {
    $sql .= ' AND status = :status';
    $params[':status'] = $filterStatus;
}
if ($searchQuery !== '') {
    $sql .= ' AND (full_name LIKE :q1 OR email LIKE :q2 OR service_interest LIKE :q3 OR message_body LIKE :q4)';
    $like = '%' . $searchQuery . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
    $params[':q4'] = $like;
}
$sql .= ' ORDER BY submitted_at DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

$inspectedMsg = null;
if ($inspectId > 0) {
    $sOne = $pdo->prepare('SELECT * FROM messages WHERE id = :id LIMIT 1');
    $sOne->execute([':id' => $inspectId]);
    $inspectedMsg = $sOne->fetch() ?: null;
}

$adminPageTitle = 'Pesan Masuk (Inbox) — CMS Admin Atma Creative';
$adminActiveMenu = 'pesan';
$adminHeading = 'Pesan Masuk';
$adminSubheading = 'Kelola permohonan konsultasi dari formulir publik';
$adminHeaderActionsHtml = '<a href="dashboard.php" class="btn btn-secondary btn-sm">&larr; Dashboard</a>';

function msg_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    if (!$parts) return '?';
    if (count($parts) === 1) return strtoupper(substr($parts[0], 0, 2));
    return strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
}

require __DIR__ . '/includes/layout_start.php';
?>

  <div class="table-card">
    <div class="table-header">
      <div>
        <h3>Kotak Masuk Konsultasi</h3>
        <p>Filter berdasarkan status atau cari nama pengirim</p>
      </div>

      <div class="table-toolbar">
        <div class="filter-pills" role="group" aria-label="Filter Status Pesan">
          <?php foreach (['Semua', 'Baru', 'Dibaca', 'Selesai'] as $stOpt): ?>
            <a href="pesan.php?status=<?= urlencode($stOpt) ?><?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>"
               class="filter-pill-btn<?= $filterStatus === $stOpt ? ' active' : '' ?>">
              <?= e($stOpt) ?>
            </a>
          <?php endforeach; ?>
        </div>

        <form method="GET" action="pesan.php" class="search-wrap">
          <input type="hidden" name="status" value="<?= e($filterStatus) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" name="q" value="<?= e($searchQuery) ?>" class="admin-search-input" placeholder="Cari pengirim / pesan...">
        </form>
      </div>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Pengirim &amp; Kontak</th>
            <th>Layanan</th>
            <th>Ringkasan Pesan</th>
            <th style="width: 100px;">Status</th>
            <th style="width: 150px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($messages)): ?>
            <tr><td colspan="6" style="text-align: center; color: var(--adm-text-muted); padding: 3rem;">Tidak ada pesan yang sesuai filter.</td></tr>
          <?php else: ?>
            <?php foreach ($messages as $idx => $m): ?>
              <?php
                $st = $m['status'] ?? 'Baru';
                $stClass = $st === 'Baru' ? 'badge-new' : ($st === 'Dibaca' ? 'badge-read' : 'badge-done');
                $msgPayload = json_encode($m, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
              ?>
              <tr>
                <td style="color: var(--adm-text-muted); font-weight: 600;"><?= $idx + 1 ?></td>
                <td>
                  <div class="table-sender">
                    <span class="sender-avatar"><?= e(msg_initials($m['full_name'])) ?></span>
                    <div>
                      <strong style="color: var(--adm-text-main);"><?= e($m['full_name']) ?></strong><br>
                      <span style="font-size: 0.78rem; color: var(--adm-text-muted);"><?= e($m['email']) ?> • <?= e($m['phone']) ?></span>
                    </div>
                  </div>
                </td>
                <td><span class="badge <?= str_contains((string) $m['service_interest'], 'UI/UX') ? 'badge-primary' : 'badge-secondary' ?>"><?= e($m['service_interest']) ?></span></td>
                <td style="max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e($m['message_body']) ?></td>
                <td><span class="badge <?= $stClass ?>"><?= e($st) ?></span></td>
                <td>
                  <div class="table-actions">
                    <button type="button" class="btn btn-secondary btn-sm view-msg-btn" data-msg='<?= $msgPayload ?>'>Detail</button>
                    <form method="POST" action="pesan.php" style="display: inline;" onsubmit="return confirm('Hapus pesan ini secara permanen?');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                      <button type="submit" class="btn btn-outline btn-sm" style="color: #DC2626; border-color: #FECACA;">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Message Detail Modal Popup -->
  <div id="message-detail-modal" class="modal-overlay<?= $inspectedMsg ? ' active' : '' ?>">
    <div class="modal-container port-modal-dialog" style="max-width: 620px;">
      <div class="port-modal-header">
        <div>
          <h3 class="port-modal-title">Rincian Pesan Konsultasi</h3>
          <p class="port-modal-subtitle">Detail pengirim, layanan diminati, dan pembaruan status</p>
        </div>
        <button type="button" class="port-modal-close modal-close-trigger" aria-label="Tutup">&times;</button>
      </div>
      <div id="message-modal-body" class="port-modal-body"></div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('message-detail-modal');
      const bodyEl = document.getElementById('message-modal-body');
      const csrfToken = <?= json_encode(csrf_token()) ?>;

      function esc(t) {
        return String(t || '')
          .replace(/&/g, '&amp;').replace(/</g, '&lt;')
          .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }

      function renderDetail(msg) {
        const waPhone = String(msg.phone || '').replace(/[^0-9]/g, '').replace(/^0/, '62');
        const st = msg.status || 'Baru';
        const badgeCls = st === 'Baru' ? 'badge-new' : (st === 'Dibaca' ? 'badge-read' : 'badge-done');

        bodyEl.innerHTML = `
          <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem; gap: 1rem;">
            <div>
              <h3 style="font-size: 1.15rem; margin-bottom: 0.25rem; color: var(--adm-text-main);">${esc(msg.full_name)}</h3>
              <p style="font-size: 0.84rem; color: var(--adm-text-muted); margin: 0;">
                <a href="mailto:${esc(msg.email)}" style="color: var(--adm-accent);">${esc(msg.email)}</a> •
                <span style="color: #059669; font-weight: 600;">${esc(msg.phone)}</span>
              </p>
            </div>
            <span class="badge ${badgeCls}">${esc(st)}</span>
          </div>

          <div style="background: var(--adm-surface-subtle); padding: 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; border: 1px solid var(--adm-border);">
            <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--adm-text-muted); margin-bottom: 0.35rem;">Layanan Yang Diminati</div>
            <div style="font-weight: 600; color: var(--adm-text-main); margin-bottom: 1rem;">${esc(msg.service_interest)}</div>
            <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--adm-text-muted); margin-bottom: 0.35rem;">Isi Pesan Konsultasi</div>
            <div style="color: var(--adm-text-body); line-height: 1.65; white-space: pre-line;">${esc(msg.message_body)}</div>
          </div>

          <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <form method="POST" action="pesan.php" style="display: flex; align-items: center; gap: 0.6rem;">
              <input type="hidden" name="csrf_token" value="${esc(csrfToken)}">
              <input type="hidden" name="action" value="update_status">
              <input type="hidden" name="id" value="${esc(msg.id)}">
              <label style="font-size: 0.85rem; font-weight: 600; color: var(--adm-text-main);">Status:</label>
              <select name="status" class="form-control" style="width: auto; padding: 0.42rem 0.9rem; font-size: 0.84rem; border-radius: 9999px;">
                <option value="Baru" ${st === 'Baru' ? 'selected' : ''}>Baru</option>
                <option value="Dibaca" ${st === 'Dibaca' ? 'selected' : ''}>Dibaca</option>
                <option value="Selesai" ${st === 'Selesai' ? 'selected' : ''}>Selesai</option>
              </select>
              <button type="submit" class="btn btn-secondary btn-sm">Simpan Status</button>
            </form>

            <a href="https://wa.me/${esc(waPhone)}?text=Halo%20${encodeURIComponent(msg.full_name || '')},%20terima%20kasih%20telah%20menghubungi%20Atma%20Creative." target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="background-color: #16A34A; border-color: #16A34A;">
              Balas via WhatsApp
            </a>
          </div>
        `;
        modal.classList.add('active');
      }

      document.querySelectorAll('.view-msg-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const msg = JSON.parse(btn.dataset.msg || '{}');
          renderDetail(msg);
        });
      });

      <?php if ($inspectedMsg): ?>
      renderDetail(<?= json_encode($inspectedMsg, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>);
      <?php endif; ?>
    });
  </script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

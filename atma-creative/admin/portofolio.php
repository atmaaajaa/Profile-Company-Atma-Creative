<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Token keamanan tidak valid.');
        header('Location: portofolio.php');
        exit;
    }

    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $delId = (int) ($_POST['id'] ?? 0);
        if ($delId > 0) {
            $oldStmt = $pdo->prepare('SELECT image_url FROM portfolios WHERE id = :id LIMIT 1');
            $oldStmt->execute([':id' => $delId]);
            $oldImg = $oldStmt->fetchColumn();

            $stmt = $pdo->prepare('DELETE FROM portfolios WHERE id = :id');
            $stmt->execute([':id' => $delId]);
            if ($oldImg) {
                delete_uploaded_file((string) $oldImg);
            }
            set_flash('success', 'Proyek portofolio dihapus dari database.');
        }
        header('Location: portofolio.php');
        exit;
    }

    $id = (int) ($_POST['id'] ?? 0);
    $title = trim((string) ($_POST['title'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? 'UI/UX Design'));
    $clientName = trim((string) ($_POST['client_name'] ?? '')) ?: 'Klien Korporasi';
    $year = trim((string) ($_POST['year'] ?? '')) ?: date('Y');
    $metrics = trim((string) ($_POST['metrics'] ?? ''));
    $summary = trim((string) ($_POST['summary'] ?? ''));
    if ($summary === '') {
        $summary = "Studi kasus {$category} bersama {$clientName} ({$year}) dengan dampak {$metrics}.";
    }
    $background = trim((string) ($_POST['background'] ?? ''));
    $agencyRole = trim((string) ($_POST['agency_role'] ?? '')) ?: $category;
    $methodology = trim((string) ($_POST['methodology'] ?? ''));

    if ($title === '' || $metrics === '') {
        set_flash('danger', 'Judul proyek dan metrik hasil wajib diisi.');
        header('Location: portofolio.php');
        exit;
    }

    $oldImageUrl = '';
    if ($id > 0) {
        $oldStmt = $pdo->prepare('SELECT image_url FROM portfolios WHERE id = :id LIMIT 1');
        $oldStmt->execute([':id' => $id]);
        $oldImageUrl = (string) ($oldStmt->fetchColumn() ?: '');
    }

    $imageUrl = trim((string) ($_POST['existing_image'] ?? ''));
    $uploadedNewImage = false;
    if (!empty($_FILES['portfolio_image_file']['name'])) {
        $up = handle_image_upload($_FILES['portfolio_image_file'], 'portfolio');
        if ($up['success']) {
            $imageUrl = $up['path'];
            $uploadedNewImage = true;
        } elseif ($up['error'] !== 'NO_FILE') {
            set_flash('danger', $up['error']);
            header('Location: portofolio.php');
            exit;
        }
    }
    if ($imageUrl === '') {
        set_flash('danger', 'Mohon unggah foto atau mockup proyek terlebih dahulu.');
        header('Location: portofolio.php');
        exit;
    }

    if ($id > 0) {
        $stmt = $pdo->prepare(
            'UPDATE portfolios
             SET title = :title, category = :category, client_name = :client_name, year = :year,
                 image_url = :image_url, summary = :summary, background = :background,
                 agency_role = :agency_role, methodology = :methodology, metrics = :metrics
             WHERE id = :id'
        );
        $stmt->execute([
            ':title'       => $title,
            ':category'    => $category,
            ':client_name' => $clientName,
            ':year'        => $year,
            ':image_url'   => $imageUrl,
            ':summary'     => $summary,
            ':background'  => $background,
            ':agency_role' => $agencyRole,
            ':methodology' => $methodology,
            ':metrics'     => $metrics,
            ':id'          => $id,
        ]);
        if ($uploadedNewImage && $oldImageUrl !== '' && $oldImageUrl !== $imageUrl) {
            delete_uploaded_file($oldImageUrl);
        }
        set_flash('success', 'Portofolio berhasil diperbarui.');
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO portfolios (title, category, client_name, year, image_url, summary, background, agency_role, methodology, metrics)
             VALUES (:title, :category, :client_name, :year, :image_url, :summary, :background, :agency_role, :methodology, :metrics)'
        );
        $stmt->execute([
            ':title'       => $title,
            ':category'    => $category,
            ':client_name' => $clientName,
            ':year'        => $year,
            ':image_url'   => $imageUrl,
            ':summary'     => $summary,
            ':background'  => $background,
            ':agency_role' => $agencyRole,
            ':methodology' => $methodology,
            ':metrics'     => $metrics,
        ]);
        set_flash('success', 'Proyek portofolio baru berhasil ditambahkan.');
    }

    header('Location: portofolio.php');
    exit;
}

$portfolios = fetch_portfolios();

$adminPageTitle = 'Kelola Portofolio (CRUD) — CMS Admin Atma Creative';
$adminActiveMenu = 'portofolio';
$adminHeading = 'Kelola Portofolio';
$adminSubheading = 'Tambahkan dan perbarui studi kasus proyek pilihan (sinkron ke Beranda & /portofolio)';
$adminHeaderActionsHtml = '
  <button id="add-portfolio-btn" type="button" class="btn btn-primary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
    Tambah Proyek
  </button>
';
$adminScripts = ['../assets/js/image-upload.js'];

require __DIR__ . '/includes/layout_start.php';
?>

  <div class="table-card">
    <div class="table-header">
      <div>
        <h3>Galeri Proyek Portofolio</h3>
        <p>3 proyek terbaru tampil otomatis pada section Portofolio Pilihan di Beranda</p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th style="width: 80px;">Mockup</th>
            <th>Judul Proyek</th>
            <th>Kategori</th>
            <th>Klien &amp; Tahun</th>
            <th>Metrik Hasil</th>
            <th style="width: 145px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($portfolios)): ?>
            <tr><td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--adm-text-muted);">Belum ada proyek portofolio.</td></tr>
          <?php else: ?>
            <?php foreach ($portfolios as $p): ?>
              <?php
                $imgSrc = resolve_asset_url($p['image_url'] ?? '', 'assets/images/portfolio/port-banking.svg', true);
                $catClass = (($p['category'] ?? '') === 'UI/UX Design') ? 'badge-primary' : 'badge-secondary';
                $payload = json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
              ?>
              <tr>
                <td>
                  <img src="<?= e($imgSrc) ?>" alt="<?= e($p['title']) ?>" onerror="this.onerror=null;this.src='../assets/images/portfolio/port-banking.svg';" style="width: 60px; height: 42px; object-fit: cover; border-radius: 8px; border: 1px solid var(--adm-border);">
                </td>
                <td><strong style="color: var(--adm-text-main);"><?= e($p['title']) ?></strong></td>
                <td><span class="badge <?= $catClass ?>"><?= e($p['category']) ?></span></td>
                <td style="font-size: 0.84rem;"><?= e($p['client_name'] ?? '-') ?> <span style="color: var(--adm-text-muted);">(<?= e($p['year'] ?? '2024') ?>)</span></td>
                <td style="max-width: 240px; font-size: 0.82rem; color: #047857; font-weight: 600;"><?= e($p['metrics'] ?? '-') ?></td>
                <td>
                  <div class="table-actions">
                    <button type="button" class="btn btn-secondary btn-sm edit-port-btn" data-portfolio='<?= $payload ?>'>Edit</button>
                    <form method="POST" action="portofolio.php" style="display: inline;" onsubmit="return confirm('Hapus proyek portofolio ini?');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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

  <!-- Modal Tambah / Edit Proyek Baru -->
  <div id="portfolio-modal" class="modal-overlay port-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="portfolio-modal-title">
    <div class="modal-container port-modal-dialog">
      <div class="port-modal-header">
        <div>
          <h3 id="portfolio-modal-title" class="port-modal-title">Tambah Proyek Baru</h3>
          <p class="port-modal-subtitle">Unggah file foto/mockup dan lengkapi detail studi kasus portofolio</p>
        </div>
        <button type="button" class="port-modal-close modal-close-trigger" aria-label="Tutup Modal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="portfolio-form" class="port-modal-form" method="POST" action="portofolio.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" id="port-id" name="id" value="">

        <div class="port-modal-body">
          <div class="port-form-group">
            <label class="port-form-label">Unggah Foto / Mockup Proyek <span class="port-required">*</span></label>
            <div id="port-upload-container"></div>
          </div>

          <div class="port-form-group">
            <label for="port-title" class="port-form-label">Judul Proyek <span class="port-required">*</span></label>
            <input type="text" id="port-title" name="title" class="port-form-control" required placeholder="Contoh: Bank Syariah Digital: Mobile Banking Experience">
          </div>

          <div class="port-form-group">
            <label for="port-category" class="port-form-label">Kategori <span class="port-required">*</span></label>
            <select id="port-category" name="category" class="port-form-control" required>
              <option value="UI/UX Design">UI/UX Design</option>
              <option value="IT Consulting">IT Consulting</option>
              <option value="Web Development">Web Development</option>
              <option value="Branding">Branding</option>
            </select>
          </div>

          <div class="port-two-col port-form-group">
            <div>
              <label for="port-client" class="port-form-label">Klien</label>
              <input type="text" id="port-client" name="client_name" class="port-form-control" placeholder="Bank Syariah Mandiri Digital">
            </div>
            <div>
              <label for="port-year" class="port-form-label">Tahun</label>
              <input type="text" id="port-year" name="year" class="port-form-control" placeholder="2024" value="2024">
            </div>
          </div>

          <div class="port-form-group">
            <label for="port-summary" class="port-form-label">Ringkasan Studi Kasus</label>
            <textarea id="port-summary" name="summary" rows="2" class="port-form-control port-textarea" placeholder="Ringkasan singkat tantangan dan solusi proyek..."></textarea>
          </div>

          <div class="port-form-group">
            <label for="port-metrics" class="port-form-label">Metrik Hasil <span class="port-required">*</span></label>
            <textarea id="port-metrics" name="metrics" rows="3" class="port-form-control port-textarea" required placeholder="Contoh: +145% Peningkatan Registrasi Akun Baru | Rating App Store naik ke 4.8 | Waktu transaksi 40% lebih cepat"></textarea>
          </div>
        </div>

        <div class="port-modal-footer">
          <button type="button" class="port-btn-cancel modal-close-trigger">Batal</button>
          <button type="submit" id="port-submit-btn" class="port-btn-submit">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Simpan Proyek</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('portfolio-modal');
      const form = document.getElementById('portfolio-form');
      const addBtn = document.getElementById('add-portfolio-btn');
      const modalTitle = document.getElementById('portfolio-modal-title');
      const submitBtnLabel = document.querySelector('#port-submit-btn span');

      const portfolioUploader = new ImageUploadDropzone('#port-upload-container', {
        shape: 'rect',
        inputName: 'portfolio_image_file',
        existingName: 'existing_image',
        aspectLabel: 'Rekomendasi rasio 16:9 atau 4:3.'
      });

      addBtn.addEventListener('click', () => {
        form.reset();
        document.getElementById('port-id').value = '';
        document.getElementById('port-category').value = 'UI/UX Design';
        document.getElementById('port-year').value = '2024';
        portfolioUploader.clear();
        portfolioUploader.clearError();
        modalTitle.textContent = 'Tambah Proyek Baru';
        submitBtnLabel.textContent = 'Simpan Proyek';
        modal.classList.add('active');
      });

      document.querySelectorAll('.edit-port-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const item = JSON.parse(btn.dataset.portfolio || '{}');
          document.getElementById('port-id').value = item.id || '';
          document.getElementById('port-title').value = item.title || '';
          document.getElementById('port-category').value = item.category || 'UI/UX Design';
          document.getElementById('port-client').value = item.client_name || '';
          document.getElementById('port-year').value = item.year || '2024';
          document.getElementById('port-summary').value = item.summary || '';
          document.getElementById('port-metrics').value = item.metrics || '';
          portfolioUploader.setValue({ src: item.image_url || 'assets/images/portfolio/port-banking.svg' });
          modalTitle.textContent = 'Edit Portofolio';
          submitBtnLabel.textContent = 'Simpan Perubahan';
          modal.classList.add('active');
        });
      });

      form.addEventListener('submit', (e) => {
        if (!portfolioUploader.getValue()) {
          e.preventDefault();
          portfolioUploader.setError('Mohon unggah foto atau mockup proyek terlebih dahulu.');
        }
      });
    });
  </script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

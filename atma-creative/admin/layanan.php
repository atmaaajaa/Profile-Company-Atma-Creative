<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Token keamanan tidak valid.');
        header('Location: layanan.php');
        exit;
    }

    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $delId = (int) ($_POST['id'] ?? 0);
        if ($delId > 0) {
            $oldStmt = $pdo->prepare('SELECT image_url FROM services WHERE id = :id LIMIT 1');
            $oldStmt->execute([':id' => $delId]);
            $oldImg = $oldStmt->fetchColumn();

            $stmt = $pdo->prepare('DELETE FROM services WHERE id = :id');
            $stmt->execute([':id' => $delId]);
            if ($oldImg) {
                delete_uploaded_file((string) $oldImg);
            }
            set_flash('success', 'Layanan berhasil dihapus dari database.');
        }
        header('Location: layanan.php');
        exit;
    }

    $id = (int) ($_POST['id'] ?? 0);
    $title = trim((string) ($_POST['title'] ?? ''));
    $catSelect = trim((string) ($_POST['category'] ?? ''));
    $catCustom = trim((string) ($_POST['category_custom'] ?? ''));
    $category = ($catSelect === '__custom__') ? $catCustom : $catSelect;
    $order = max(1, (int) ($_POST['display_order'] ?? 1));
    $pricingType = (($_POST['pricing_type'] ?? 'paid') === 'free') ? 'free' : 'paid';
    $rawPrice = preg_replace('/[^\d]/', '', (string) ($_POST['price'] ?? '0'));
    $price = ($pricingType === 'free') ? 0 : (int) $rawPrice;
    $priceUnit = ($pricingType === 'free')
        ? 'Konsultasi Gratis'
        : (trim((string) ($_POST['price_unit'] ?? 'Mulai dari / proyek')) ?: 'Mulai dari / proyek');
    $shortDesc = trim((string) ($_POST['short_desc'] ?? ''));
    $scopeLines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) ($_POST['scope_text'] ?? '')))));

    if ($title === '' || $category === '' || $shortDesc === '') {
        set_flash('danger', 'Judul layanan, kategori, dan deskripsi singkat wajib diisi.');
        header('Location: layanan.php');
        exit;
    }
    if ($pricingType === 'paid' && $price <= 0) {
        set_flash('danger', 'Masukkan nominal harga yang valid untuk layanan berbayar.');
        header('Location: layanan.php');
        exit;
    }

    $oldImageUrl = '';
    if ($id > 0) {
        $oldStmt = $pdo->prepare('SELECT image_url FROM services WHERE id = :id LIMIT 1');
        $oldStmt->execute([':id' => $id]);
        $oldImageUrl = (string) ($oldStmt->fetchColumn() ?: '');
    }

    $imageUrl = trim((string) ($_POST['existing_image'] ?? ''));
    $uploadedNewImage = false;
    if (!empty($_FILES['service_image_file']['name'])) {
        $up = handle_image_upload($_FILES['service_image_file'], 'services');
        if ($up['success']) {
            $imageUrl = $up['path'];
            $uploadedNewImage = true;
        } elseif ($up['error'] !== 'NO_FILE') {
            set_flash('danger', $up['error']);
            header('Location: layanan.php');
            exit;
        }
    }
    if ($imageUrl === '') {
        $imageUrl = (stripos($category, 'IT') !== false)
            ? 'assets/images/portfolio/port-cloud.svg'
            : 'assets/images/portfolio/port-banking.svg';
    }

    $icon = (stripos($category, 'IT') !== false || stripos($category, 'Cloud') !== false) ? 'server' : 'palette';
    $scopeJson = json_encode($scopeLines, JSON_UNESCAPED_UNICODE);

    if ($id > 0) {
        $stmt = $pdo->prepare(
            'UPDATE services
             SET title = :title, category = :category, icon = :icon, image_url = :image_url,
                 pricing_type = :pricing_type, price = :price, price_unit = :price_unit,
                 short_desc = :short_desc, description = :description, scope = :scope, display_order = :display_order
             WHERE id = :id'
        );
        $stmt->execute([
            ':title'         => $title,
            ':category'      => $category,
            ':icon'          => $icon,
            ':image_url'     => $imageUrl,
            ':pricing_type'  => $pricingType,
            ':price'         => $price,
            ':price_unit'    => $priceUnit,
            ':short_desc'    => $shortDesc,
            ':description'   => $shortDesc,
            ':scope'         => $scopeJson,
            ':display_order' => $order,
            ':id'            => $id,
        ]);
        if ($oldImageUrl !== '' && $oldImageUrl !== $imageUrl) {
            delete_uploaded_file($oldImageUrl);
        }
        set_flash('success', 'Layanan berhasil diperbarui.');
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO services (title, category, icon, image_url, pricing_type, price, price_unit, short_desc, description, scope, workflow, display_order)
             VALUES (:title, :category, :icon, :image_url, :pricing_type, :price, :price_unit, :short_desc, :description, :scope, :workflow, :display_order)'
        );
        $stmt->execute([
            ':title'         => $title,
            ':category'      => $category,
            ':icon'          => $icon,
            ':image_url'     => $imageUrl,
            ':pricing_type'  => $pricingType,
            ':price'         => $price,
            ':price_unit'    => $priceUnit,
            ':short_desc'    => $shortDesc,
            ':description'   => $shortDesc,
            ':scope'         => $scopeJson,
            ':workflow'      => json_encode([]),
            ':display_order' => $order,
        ]);
        set_flash('success', 'Layanan baru berhasil ditambahkan.');
    }

    header('Location: layanan.php');
    exit;
}

$services = fetch_services();

$adminPageTitle = 'Kelola Layanan (CRUD) — CMS Admin Atma Creative';
$adminActiveMenu = 'layanan';
$adminHeading = 'Kelola Layanan';
$adminSubheading = 'Atur visual, skema harga, urutan tampil, dan cakupan layanan untuk halaman layanan.php';
$adminHeaderActionsHtml = '
  <button id="add-service-btn" type="button" class="btn btn-primary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
    Tambah Layanan
  </button>
';
$adminScripts = ['../assets/js/image-upload.js'];

require __DIR__ . '/includes/layout_start.php';
?>

  <div class="table-card">
    <div class="table-header">
      <div>
        <h3>Daftar Layanan Agensi</h3>
        <p>Ditampilkan dinamis pada halaman Layanan (layanan.php)</p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th style="width: 72px;">Urutan</th>
            <th style="width: 86px;">Visual</th>
            <th>Nama Layanan &amp; Kategori</th>
            <th style="width: 195px;">Skema Harga</th>
            <th>Deskripsi Singkat</th>
            <th style="width: 145px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($services)): ?>
            <tr><td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--adm-text-muted);">Belum ada data layanan.</td></tr>
          <?php else: ?>
            <?php foreach ($services as $s): ?>
              <?php
                $visSrc = resolve_asset_url($s['image_url'] ?? '', 'assets/images/portfolio/port-banking.svg', true);
                $isFree = ($s['pricing_type'] ?? 'paid') === 'free';
                $catClass = (($s['category'] ?? '') === 'UI/UX Design') ? 'badge-primary' : 'badge-secondary';
                $payload = json_encode($s, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
              ?>
              <tr>
                <td><span class="badge" style="background: #F4F3EF; color: var(--adm-text-main);">#<?= (int) ($s['display_order'] ?? 1) ?></span></td>
                <td>
                  <img src="<?= e($visSrc) ?>" alt="<?= e($s['title']) ?>" onerror="this.onerror=null;this.src='../assets/images/portfolio/port-banking.svg';" style="width: 66px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid var(--adm-border); background: #FAF8F5;">
                </td>
                <td>
                  <strong style="display: block; color: var(--adm-text-main); margin-bottom: 4px;"><?= e($s['title']) ?></strong>
                  <span class="badge <?= $catClass ?>" style="font-size: 0.72rem;"><?= e($s['category']) ?></span>
                </td>
                <td>
                  <?php if ($isFree): ?>
                    <span class="badge-free-consult">&#10003; Konsultasi Gratis</span>
                  <?php else: ?>
                    <div class="price-cell-paid">
                      <strong><?= e(format_rupiah($s['price'] ?? 0)) ?></strong>
                      <span><?= e($s['price_unit'] ?? 'Mulai dari / proyek') ?></span>
                    </div>
                  <?php endif; ?>
                </td>
                <td style="max-width: 300px; color: var(--adm-text-muted); font-size: 0.84rem; line-height: 1.45;"><?= e($s['short_desc'] ?? '') ?></td>
                <td>
                  <div class="table-actions">
                    <button type="button" class="btn btn-secondary btn-sm edit-service-btn" data-service='<?= $payload ?>'>Edit</button>
                    <form method="POST" action="layanan.php" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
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

  <!-- Service Add / Edit Modal -->
  <div id="service-modal" class="modal-overlay port-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="service-modal-title">
    <div class="modal-container port-modal-dialog">
      <div class="port-modal-header">
        <div>
          <h3 id="service-modal-title" class="port-modal-title">Tambah Layanan Baru</h3>
          <p class="port-modal-subtitle">Unggah visual layanan, atur skema harga, dan lengkapi detail cakupan</p>
        </div>
        <button type="button" class="port-modal-close modal-close-trigger" aria-label="Tutup Modal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="service-form" class="port-modal-form" method="POST" action="layanan.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" id="service-id" name="id" value="">

        <div class="port-modal-body">
          <div class="port-form-group">
            <label class="port-form-label">Unggah Visual / Ilustrasi Layanan <span class="port-required">*</span></label>
            <div id="service-upload-container"></div>
          </div>

          <div class="port-form-group">
            <label for="service-title" class="port-form-label">Judul Layanan <span class="port-required">*</span></label>
            <input type="text" id="service-title" name="title" class="port-form-control" required placeholder="Contoh: UI/UX Audit &amp; Product Optimization">
          </div>

          <div class="port-two-col port-form-group">
            <div>
              <label for="service-category" class="port-form-label">Kategori <span class="port-required">*</span></label>
              <select id="service-category" name="category" class="port-form-control" required>
                <option value="UI/UX Design">UI/UX Design</option>
                <option value="IT Consulting">IT Consulting</option>
                <option value="Web &amp; Mobile Dev">Web &amp; Mobile Dev</option>
                <option value="Branding">Branding</option>
                <option value="__custom__">+ Tambah Kategori Baru...</option>
              </select>
              <input type="text" id="service-category-custom" name="category_custom" class="port-form-control" placeholder="Ketik nama kategori baru..." style="display: none; margin-top: 8px;">
            </div>

            <div>
              <label for="service-order" class="port-form-label">Urutan Tampilan <span class="port-required">*</span></label>
              <input type="number" id="service-order" name="display_order" class="port-form-control" value="1" min="1" required>
            </div>
          </div>

          <div class="port-form-group">
            <label class="port-form-label">Skema Harga Layanan <span class="port-required">*</span></label>
            <div class="pricing-scheme-grid" id="pricing-scheme-grid">
              <label class="pricing-radio-card is-selected" data-scheme="paid">
                <input type="radio" name="pricing_type" value="paid" checked>
                <span class="pricing-radio-dot" aria-hidden="true"></span>
                <span class="pricing-radio-text">
                  <strong>Layanan Berbayar</strong>
                  <span>Tampilkan nominal estimasi harga &amp; satuan paket</span>
                </span>
              </label>

              <label class="pricing-radio-card" data-scheme="free">
                <input type="radio" name="pricing_type" value="free">
                <span class="pricing-radio-dot" aria-hidden="true"></span>
                <span class="pricing-radio-text">
                  <strong>Konsultasi Gratis</strong>
                  <span>Status otomatis Rp 0 / Free tanpa nominal harga</span>
                </span>
              </label>
            </div>

            <div id="pricing-paid-fields" class="pricing-paid-fields">
              <div>
                <label for="service-price" class="port-form-label" style="font-size: 0.8rem;">Nominal Harga (Rp)</label>
                <input type="text" id="service-price" name="price" class="port-form-control" placeholder="Rp 5.000.000" inputmode="numeric">
              </div>
              <div>
                <label for="service-price-unit" class="port-form-label" style="font-size: 0.8rem;">Satuan Paket</label>
                <select id="service-price-unit" name="price_unit" class="port-form-control">
                  <option value="Mulai dari / proyek">Mulai dari / proyek</option>
                  <option value="Per paket">Per paket</option>
                  <option value="Per bulan">Per bulan</option>
                  <option value="Per sesi">Per sesi</option>
                </select>
              </div>
            </div>
          </div>

          <div class="port-form-group">
            <label for="service-shortDesc" class="port-form-label">Deskripsi Singkat <span class="port-required">*</span></label>
            <textarea id="service-shortDesc" name="short_desc" rows="3" class="port-form-control port-textarea" required placeholder="Jelaskan ringkasan manfaat dan cakupan utama layanan..."></textarea>
          </div>

          <div class="port-form-group">
            <label for="service-scope" class="port-form-label">Poin Fitur Utama Layanan (1 poin per baris)</label>
            <textarea id="service-scope" name="scope_text" rows="3" class="port-form-control port-textarea" placeholder="User Research &amp; Usability Testing&#10;Wireframing &amp; Interactive Prototyping&#10;Modular Design System"></textarea>
          </div>
        </div>

        <div class="port-modal-footer">
          <button type="button" class="port-btn-cancel modal-close-trigger">Batal</button>
          <button type="submit" id="service-submit-btn" class="port-btn-submit">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Simpan Layanan</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('service-modal');
      const form = document.getElementById('service-form');
      const addBtn = document.getElementById('add-service-btn');
      const modalTitle = document.getElementById('service-modal-title');
      const submitBtnLabel = document.querySelector('#service-submit-btn span');
      const categorySelect = document.getElementById('service-category');
      const customCategoryInput = document.getElementById('service-category-custom');
      const pricingCards = document.querySelectorAll('.pricing-radio-card');
      const pricingPaidFields = document.getElementById('pricing-paid-fields');
      const priceInput = document.getElementById('service-price');
      const priceUnitSelect = document.getElementById('service-price-unit');

      const serviceUploader = new ImageUploadDropzone('#service-upload-container', {
        shape: 'rect',
        inputName: 'service_image_file',
        existingName: 'existing_image',
        aspectLabel: 'Rekomendasi rasio 16:9 atau 4:3.'
      });

      function parseDigits(str) {
        const d = String(str || '').replace(/[^\d]/g, '');
        return d ? parseInt(d, 10) : 0;
      }

      function formatRp(val) {
        const n = parseDigits(val);
        return n ? 'Rp ' + n.toLocaleString('id-ID') : '';
      }

      priceInput.addEventListener('input', () => {
        priceInput.value = formatRp(priceInput.value);
      });

      function setPricingScheme(scheme) {
        pricingCards.forEach((card) => {
          const match = card.dataset.scheme === scheme;
          card.classList.toggle('is-selected', match);
          const radio = card.querySelector('input[type="radio"]');
          if (radio) radio.checked = match;
        });
        pricingPaidFields.classList.toggle('is-hidden', scheme === 'free');
      }

      pricingCards.forEach((card) => {
        card.addEventListener('click', () => setPricingScheme(card.dataset.scheme));
      });

      categorySelect.addEventListener('change', () => {
        const isCustom = categorySelect.value === '__custom__';
        customCategoryInput.style.display = isCustom ? 'block' : 'none';
        if (isCustom) customCategoryInput.focus();
      });

      addBtn.addEventListener('click', () => {
        form.reset();
        document.getElementById('service-id').value = '';
        document.getElementById('service-order').value = <?= count($services) + 1 ?>;
        categorySelect.value = 'UI/UX Design';
        customCategoryInput.style.display = 'none';
        setPricingScheme('paid');
        priceInput.value = '';
        priceUnitSelect.value = 'Mulai dari / proyek';
        serviceUploader.clear();
        serviceUploader.clearError();
        modalTitle.textContent = 'Tambah Layanan Baru';
        submitBtnLabel.textContent = 'Simpan Layanan';
        modal.classList.add('active');
      });

      document.querySelectorAll('.edit-service-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const item = JSON.parse(btn.dataset.service || '{}');
          document.getElementById('service-id').value = item.id || '';
          document.getElementById('service-title').value = item.title || '';
          document.getElementById('service-order').value = item.display_order || 1;
          document.getElementById('service-shortDesc').value = item.short_desc || '';
          document.getElementById('service-scope').value = Array.isArray(item.scope) ? item.scope.join('\n') : '';

          const hasOpt = Array.from(categorySelect.options).some((o) => o.value === item.category);
          if (hasOpt) {
            categorySelect.value = item.category;
            customCategoryInput.style.display = 'none';
            customCategoryInput.value = '';
          } else {
            categorySelect.value = '__custom__';
            customCategoryInput.style.display = 'block';
            customCategoryInput.value = item.category || '';
          }

          const scheme = item.pricing_type === 'free' ? 'free' : 'paid';
          setPricingScheme(scheme);
          priceInput.value = scheme === 'paid' && item.price ? formatRp(item.price) : '';
          if (item.price_unit && Array.from(priceUnitSelect.options).some((o) => o.value === item.price_unit)) {
            priceUnitSelect.value = item.price_unit;
          }

          serviceUploader.setValue({ src: item.image_url || 'assets/images/portfolio/port-banking.svg' });
          modalTitle.textContent = 'Edit Layanan';
          submitBtnLabel.textContent = 'Simpan Perubahan';
          modal.classList.add('active');
        });
      });

      form.addEventListener('submit', (e) => {
        const scheme = document.querySelector('input[name="pricing_type"]:checked')?.value || 'paid';
        if (scheme === 'paid' && parseDigits(priceInput.value) <= 0) {
          e.preventDefault();
          priceInput.focus();
          if (window.showAdminToast) window.showAdminToast('Masukkan nominal harga layanan berbayar.');
        }
      });
    });
  </script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

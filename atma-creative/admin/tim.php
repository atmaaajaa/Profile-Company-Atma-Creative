<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Token keamanan tidak valid.');
        header('Location: tim.php');
        exit;
    }

    $entity = $_POST['entity'] ?? 'team';
    $action = $_POST['action'] ?? 'save';

    if ($entity === 'team') {
        if ($action === 'delete') {
            $delId = (int) ($_POST['id'] ?? 0);
            if ($delId > 0) {
                $oldStmt = $pdo->prepare('SELECT avatar_url FROM teams WHERE id = :id LIMIT 1');
                $oldStmt->execute([':id' => $delId]);
                $oldImg = $oldStmt->fetchColumn();

                $stmt = $pdo->prepare('DELETE FROM teams WHERE id = :id');
                $stmt->execute([':id' => $delId]);
                if ($oldImg) {
                    delete_uploaded_file((string) $oldImg);
                }
                set_flash('success', 'Anggota tim berhasil dihapus.');
            }
            header('Location: tim.php');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $roleTitle = trim((string) ($_POST['role_title'] ?? ''));
        $skills = array_values(array_filter(array_map('trim', [
            $_POST['skill_1'] ?? '',
            $_POST['skill_2'] ?? '',
            $_POST['skill_3'] ?? '',
            $_POST['skill_4'] ?? '',
        ])));
        $skillTags = implode(', ', $skills);

        if ($name === '' || $roleTitle === '' || $skillTags === '') {
            set_flash('danger', 'Nama lengkap, jabatan, dan minimal 1 keahlian wajib diisi.');
            header('Location: tim.php');
            exit;
        }

        $oldAvatarUrl = '';
        if ($id > 0) {
            $oldStmt = $pdo->prepare('SELECT avatar_url FROM teams WHERE id = :id LIMIT 1');
            $oldStmt->execute([':id' => $id]);
            $oldAvatarUrl = (string) ($oldStmt->fetchColumn() ?: '');
        }

        $avatarUrl = trim((string) ($_POST['existing_avatar'] ?? ''));
        $uploadedNewAvatar = false;
        if (!empty($_FILES['team_avatar_file']['name'])) {
            $up = handle_image_upload($_FILES['team_avatar_file'], 'team');
            if ($up['success']) {
                $avatarUrl = $up['path'];
                $uploadedNewAvatar = true;
            } elseif ($up['error'] !== 'NO_FILE') {
                set_flash('danger', $up['error']);
                header('Location: tim.php');
                exit;
            }
        }
        if ($avatarUrl === '') {
            set_flash('danger', 'Mohon unggah foto profil anggota tim terlebih dahulu.');
            header('Location: tim.php');
            exit;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE teams SET name = :name, role_title = :role_title, avatar_url = :avatar_url, skill_tags = :skill_tags WHERE id = :id'
            );
            $stmt->execute([
                ':name'       => $name,
                ':role_title' => $roleTitle,
                ':avatar_url' => $avatarUrl,
                ':skill_tags' => $skillTags,
                ':id'         => $id,
            ]);
            if ($uploadedNewAvatar && $oldAvatarUrl !== '' && $oldAvatarUrl !== $avatarUrl) {
                delete_uploaded_file($oldAvatarUrl);
            }
            set_flash('success', 'Data anggota tim diperbarui.');
        } else {
            $orderStmt = $pdo->prepare('SELECT COALESCE(MAX(display_order), 0) + 1 FROM teams');
            $orderStmt->execute();
            $nextOrder = (int) $orderStmt->fetchColumn();
            $stmt = $pdo->prepare(
                'INSERT INTO teams (name, role_title, avatar_url, skill_tags, display_order) VALUES (:name, :role_title, :avatar_url, :skill_tags, :display_order)'
            );
            $stmt->execute([
                ':name'          => $name,
                ':role_title'    => $roleTitle,
                ':avatar_url'    => $avatarUrl,
                ':skill_tags'    => $skillTags,
                ':display_order' => $nextOrder,
            ]);
            set_flash('success', 'Anggota tim baru berhasil ditambahkan.');
        }

        header('Location: tim.php');
        exit;
    }

    if ($entity === 'testimonial') {
        if ($action === 'delete') {
            $delId = (int) ($_POST['id'] ?? 0);
            if ($delId > 0) {
                $oldStmt = $pdo->prepare('SELECT avatar_url FROM testimonials WHERE id = :id LIMIT 1');
                $oldStmt->execute([':id' => $delId]);
                $oldImg = $oldStmt->fetchColumn();

                $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id = :id');
                $stmt->execute([':id' => $delId]);
                if ($oldImg) {
                    delete_uploaded_file((string) $oldImg);
                }
                set_flash('success', 'Testimoni klien berhasil dihapus.');
            }
            header('Location: tim.php');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $clientName = trim((string) ($_POST['client_name'] ?? ''));
        $companyTitle = trim((string) ($_POST['company_title'] ?? ''));
        $quote = trim((string) ($_POST['quote'] ?? ''));
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));

        if ($clientName === '' || $companyTitle === '' || $quote === '') {
            set_flash('danger', 'Nama klien, instansi, dan kutipan ulasan wajib diisi.');
            header('Location: tim.php');
            exit;
        }

        $oldAvatarUrl = '';
        if ($id > 0) {
            $oldStmt = $pdo->prepare('SELECT avatar_url FROM testimonials WHERE id = :id LIMIT 1');
            $oldStmt->execute([':id' => $id]);
            $oldAvatarUrl = (string) ($oldStmt->fetchColumn() ?: '');
        }

        $avatarUrl = trim((string) ($_POST['existing_avatar'] ?? ''));
        $uploadedNewAvatar = false;
        if (!empty($_FILES['testimonial_avatar_file']['name'])) {
            $up = handle_image_upload($_FILES['testimonial_avatar_file'], 'testimonials');
            if ($up['success']) {
                $avatarUrl = $up['path'];
                $uploadedNewAvatar = true;
            } elseif ($up['error'] !== 'NO_FILE') {
                set_flash('danger', $up['error']);
                header('Location: tim.php');
                exit;
            }
        }
        if ($avatarUrl === '') {
            set_flash('danger', 'Mohon unggah foto profil klien terlebih dahulu.');
            header('Location: tim.php');
            exit;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE testimonials SET client_name = :client_name, company_title = :company_title, avatar_url = :avatar_url, quote = :quote, rating = :rating WHERE id = :id'
            );
            $stmt->execute([
                ':client_name'   => $clientName,
                ':company_title' => $companyTitle,
                ':avatar_url'    => $avatarUrl,
                ':quote'         => $quote,
                ':rating'        => $rating,
                ':id'            => $id,
            ]);
            if ($uploadedNewAvatar && $oldAvatarUrl !== '' && $oldAvatarUrl !== $avatarUrl) {
                delete_uploaded_file($oldAvatarUrl);
            }
            set_flash('success', 'Testimoni klien berhasil diperbarui.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO testimonials (client_name, company_title, avatar_url, quote, rating) VALUES (:client_name, :company_title, :avatar_url, :quote, :rating)'
            );
            $stmt->execute([
                ':client_name'   => $clientName,
                ':company_title' => $companyTitle,
                ':avatar_url'    => $avatarUrl,
                ':quote'         => $quote,
                ':rating'        => $rating,
            ]);
            set_flash('success', 'Testimoni klien baru berhasil ditambahkan.');
        }

        header('Location: tim.php');
        exit;
    }
}

$teamMembers = fetch_team_members();
$testimonials = fetch_testimonials();

$adminPageTitle = 'Kelola Tim & Testimoni — CMS Admin Atma Creative';
$adminActiveMenu = 'tim';
$adminHeading = 'Tim & Testimoni';
$adminSubheading = 'Kelola profil tim spesialis (section Tim kami) dan ulasan klien';
$adminHeaderActionsHtml = '
  <button id="add-team-btn" type="button" class="btn btn-primary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
    Tambah Anggota
  </button>
';
$adminScripts = ['../assets/js/image-upload.js'];

require __DIR__ . '/includes/layout_start.php';
?>

  <!-- Team Members Table -->
  <div class="table-card">
    <div class="table-header">
      <div>
        <h3>Daftar Anggota Tim Inti</h3>
        <p>Nama, jabatan, foto profil, dan tag keahlian spesialis</p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th style="width: 70px;">Avatar</th>
            <th>Nama Lengkap</th>
            <th>Jabatan / Role</th>
            <th>Skill Tags</th>
            <th style="width: 145px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($teamMembers as $t): ?>
            <?php
              $avSrc = resolve_asset_url($t['avatar_url'] ?? '', 'assets/images/team/team-arya.jpg', true);
              $payload = json_encode($t, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
            ?>
            <tr>
              <td>
                <img src="<?= e($avSrc) ?>" alt="<?= e($t['name']) ?>" onerror="this.onerror=null;this.src='../assets/images/team/team-arya.jpg';" style="width: 44px; height: 44px; border-radius: 9999px; object-fit: cover; border: 2px solid var(--adm-border);">
              </td>
              <td><strong style="color: var(--adm-text-main);"><?= e($t['name']) ?></strong></td>
              <td style="color: var(--adm-accent); font-weight: 600;"><?= e($t['role_title']) ?></td>
              <td>
                <div style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
                  <?php foreach (($t['skills'] ?? []) as $sk): ?>
                    <span class="badge" style="background: #F5EFEA; color: #334155; font-size: 0.72rem; border-radius: 9999px;"><?= e($sk) ?></span>
                  <?php endforeach; ?>
                </div>
              </td>
              <td>
                <div class="table-actions">
                  <button type="button" class="btn btn-secondary btn-sm team-edit-btn" data-member='<?= $payload ?>'>Edit</button>
                  <form method="POST" action="tim.php" style="display: inline;" onsubmit="return confirm('Hapus anggota tim ini?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="entity" value="team">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                    <button type="submit" class="btn btn-outline btn-sm" style="color: #DC2626; border-color: #FECACA;">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Testimonials List Table -->
  <div class="table-card">
    <div class="table-header">
      <div>
        <h3>Ulasan &amp; Testimoni Klien</h3>
        <p>Review kepuasan mitra yang ditampilkan pada beranda website</p>
      </div>
      <button type="button" id="add-testimonial-btn" class="port-btn-submit">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Tambah Testimoni</span>
      </button>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th style="width: 70px;">Foto Klien</th>
            <th>Klien &amp; Instansi</th>
            <th>Kutipan Ulasan</th>
            <th style="width: 105px;">Rating</th>
            <th style="width: 145px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($testimonials as $tst): ?>
            <?php
              $tstAvSrc = resolve_asset_url($tst['avatar_url'] ?? '', 'assets/images/team/team-arya.jpg', true);
              $ratingNum = (float) ($tst['rating'] ?? 5);
              $tstPayload = json_encode($tst, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
            ?>
            <tr>
              <td>
                <img src="<?= e($tstAvSrc) ?>" alt="<?= e($tst['client_name']) ?>" onerror="this.onerror=null;this.src='../assets/images/team/team-arya.jpg';" style="width: 44px; height: 44px; border-radius: 9999px; object-fit: cover; border: 2px solid var(--adm-border);">
              </td>
              <td>
                <strong style="color: var(--adm-text-main);"><?= e($tst['client_name']) ?></strong><br>
                <span style="font-size: 0.78rem; color: var(--adm-text-muted);"><?= e($tst['company_title']) ?></span>
              </td>
              <td style="font-style: italic; color: var(--adm-text-body); max-width: 420px;">&ldquo;<?= e($tst['quote']) ?>&rdquo;</td>
              <td><span class="badge badge-read">&#9733; <?= number_format($ratingNum, 1) ?></span></td>
              <td>
                <div class="table-actions">
                  <button type="button" class="btn btn-secondary btn-sm tst-edit-btn" data-testimonial='<?= $tstPayload ?>'>Edit</button>
                  <form method="POST" action="tim.php" style="display: inline;" onsubmit="return confirm('Hapus ulasan testimoni klien ini?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="entity" value="testimonial">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $tst['id'] ?>">
                    <button type="submit" class="btn btn-outline btn-sm" style="color: #DC2626; border-color: #FECACA;">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Team Add / Edit Modal -->
  <div id="team-modal" class="modal-overlay port-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="team-modal-title">
    <div class="modal-container port-modal-dialog">
      <div class="port-modal-header">
        <div>
          <h3 id="team-modal-title" class="port-modal-title">Tambah Anggota Tim</h3>
          <p class="port-modal-subtitle">Unggah foto profil bulat dan lengkapi keahlian spesialis tim</p>
        </div>
        <button type="button" class="port-modal-close modal-close-trigger" aria-label="Tutup Modal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="team-form" class="port-modal-form" method="POST" action="tim.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="entity" value="team">
        <input type="hidden" name="action" value="save">
        <input type="hidden" id="tm-id" name="id" value="">

        <div class="port-modal-body">
          <div class="port-form-group">
            <label class="port-form-label">Unggah Foto Profil Anggota <span class="port-required">*</span></label>
            <div id="team-upload-container"></div>
          </div>

          <div class="port-two-col port-form-group">
            <div>
              <label for="tm-name" class="port-form-label">Nama Lengkap <span class="port-required">*</span></label>
              <input type="text" id="tm-name" name="name" class="port-form-control" required placeholder="Contoh: Arya Wicaksono, M. Sc.">
            </div>

            <div>
              <label for="tm-role" class="port-form-label">Jabatan / Role <span class="port-required">*</span></label>
              <input type="text" id="tm-role" name="role_title" class="port-form-control" required placeholder="Contoh: Director of UI/UX Designer">
            </div>
          </div>

          <div class="port-form-group">
            <label class="port-form-label">Skill Tags (4 Keahlian Pill) <span class="port-required">*</span></label>
            <div class="port-two-col">
              <input type="text" id="tm-skill-1" name="skill_1" class="port-form-control" style="border-radius: 9999px;" required placeholder="Keahlian 1">
              <input type="text" id="tm-skill-2" name="skill_2" class="port-form-control" style="border-radius: 9999px;" required placeholder="Keahlian 2">
              <input type="text" id="tm-skill-3" name="skill_3" class="port-form-control" style="border-radius: 9999px;" required placeholder="Keahlian 3">
              <input type="text" id="tm-skill-4" name="skill_4" class="port-form-control" style="border-radius: 9999px;" required placeholder="Keahlian 4">
            </div>
          </div>
        </div>

        <div class="port-modal-footer">
          <button type="button" class="port-btn-cancel modal-close-trigger">Batal</button>
          <button type="submit" id="team-submit-btn" class="port-btn-submit">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Simpan Anggota</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Testimonial Add / Edit Modal -->
  <div id="testimonial-modal" class="modal-overlay port-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="testimonial-modal-title">
    <div class="modal-container port-modal-dialog">
      <div class="port-modal-header">
        <div>
          <h3 id="testimonial-modal-title" class="port-modal-title">Tambah Testimoni Klien</h3>
          <p class="port-modal-subtitle">Unggah foto profil klien dan masukkan ulasan untuk halaman beranda</p>
        </div>
        <button type="button" class="port-modal-close modal-close-trigger" aria-label="Tutup Modal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="testimonial-form" class="port-modal-form" method="POST" action="tim.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="entity" value="testimonial">
        <input type="hidden" name="action" value="save">
        <input type="hidden" id="tst-id" name="id" value="">

        <div class="port-modal-body">
          <div class="port-form-group">
            <label class="port-form-label">Unggah Foto Profil Klien <span class="port-required">*</span></label>
            <div id="testimonial-upload-container"></div>
          </div>

          <div class="port-two-col port-form-group">
            <div>
              <label for="tst-name" class="port-form-label">Nama Klien <span class="port-required">*</span></label>
              <input type="text" id="tst-name" name="client_name" class="port-form-control" required placeholder="Contoh: Ahmad Fauzi">
            </div>

            <div>
              <label for="tst-company" class="port-form-label">Instansi / Perusahaan <span class="port-required">*</span></label>
              <input type="text" id="tst-company" name="company_title" class="port-form-control" required placeholder="Contoh: Bank Syariah Mandiri Digital">
            </div>
          </div>

          <div class="port-form-group">
            <label class="port-form-label">Rating Bintang (1–5) <span class="port-required">*</span></label>
            <div style="display: flex; align-items: center; gap: 12px;">
              <div id="tst-star-picker" class="star-rating-picker" role="radiogroup" aria-label="Rating Bintang">
                <button type="button" class="star-pick-btn is-active" data-star="1" aria-label="1 Bintang">&#9733;</button>
                <button type="button" class="star-pick-btn is-active" data-star="2" aria-label="2 Bintang">&#9733;</button>
                <button type="button" class="star-pick-btn is-active" data-star="3" aria-label="3 Bintang">&#9733;</button>
                <button type="button" class="star-pick-btn is-active" data-star="4" aria-label="4 Bintang">&#9733;</button>
                <button type="button" class="star-pick-btn is-active" data-star="5" aria-label="5 Bintang">&#9733;</button>
              </div>
              <span id="tst-rating-label" style="font-size: 0.84rem; font-weight: 700; color: #0F172A;">5 / 5 Bintang</span>
              <input type="hidden" id="tst-rating" name="rating" value="5">
            </div>
          </div>

          <div class="port-form-group">
            <label for="tst-text" class="port-form-label">Kutipan Ulasan <span class="port-required">*</span></label>
            <textarea id="tst-text" name="quote" rows="3" class="port-form-control port-textarea" required placeholder="Tuliskan ulasan atau testimoni pengalaman kolaborasi klien..."></textarea>
          </div>
        </div>

        <div class="port-modal-footer">
          <button type="button" class="port-btn-cancel modal-close-trigger">Batal</button>
          <button type="submit" id="tst-submit-btn" class="port-btn-submit">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Simpan Testimoni</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const teamModal = document.getElementById('team-modal');
      const teamForm = document.getElementById('team-form');
      const addTeamBtn = document.getElementById('add-team-btn');
      const teamModalTitle = document.getElementById('team-modal-title');
      const teamSubmitLabel = document.querySelector('#team-submit-btn span');

      const tstModal = document.getElementById('testimonial-modal');
      const tstForm = document.getElementById('testimonial-form');
      const addTstBtn = document.getElementById('add-testimonial-btn');
      const tstModalTitle = document.getElementById('testimonial-modal-title');
      const tstSubmitLabel = document.querySelector('#tst-submit-btn span');
      const starBtns = document.querySelectorAll('#tst-star-picker .star-pick-btn');
      const tstRatingInput = document.getElementById('tst-rating');
      const tstRatingLabel = document.getElementById('tst-rating-label');

      const teamUploader = new ImageUploadDropzone('#team-upload-container', {
        shape: 'round',
        inputName: 'team_avatar_file',
        existingName: 'existing_avatar',
        aspectLabel: 'Rasio 1:1 (Foto Profil bulat).'
      });

      const tstUploader = new ImageUploadDropzone('#testimonial-upload-container', {
        shape: 'round',
        inputName: 'testimonial_avatar_file',
        existingName: 'existing_avatar',
        aspectLabel: 'Rasio 1:1 (Foto Klien bulat).'
      });

      function setStarRating(val) {
        const rating = Math.min(5, Math.max(1, parseInt(val, 10) || 5));
        tstRatingInput.value = rating;
        tstRatingLabel.textContent = `${rating} / 5 Bintang`;
        starBtns.forEach((b) => {
          b.classList.toggle('is-active', parseInt(b.dataset.star, 10) <= rating);
        });
      }

      starBtns.forEach((btn) => btn.addEventListener('click', () => setStarRating(btn.dataset.star)));

      addTeamBtn.addEventListener('click', () => {
        teamForm.reset();
        document.getElementById('tm-id').value = '';
        teamUploader.clear();
        teamUploader.clearError();
        teamModalTitle.textContent = 'Tambah Anggota Tim';
        teamSubmitLabel.textContent = 'Simpan Anggota';
        teamModal.classList.add('active');
      });

      document.querySelectorAll('.team-edit-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const m = JSON.parse(btn.dataset.member || '{}');
          document.getElementById('tm-id').value = m.id || '';
          document.getElementById('tm-name').value = m.name || '';
          document.getElementById('tm-role').value = m.role_title || '';
          const skills = Array.isArray(m.skills) ? m.skills : [];
          document.getElementById('tm-skill-1').value = skills[0] || '';
          document.getElementById('tm-skill-2').value = skills[1] || '';
          document.getElementById('tm-skill-3').value = skills[2] || '';
          document.getElementById('tm-skill-4').value = skills[3] || '';
          teamUploader.setValue({ src: m.avatar_url || 'assets/images/team/team-arya.jpg' });
          teamModalTitle.textContent = 'Edit Anggota Tim';
          teamSubmitLabel.textContent = 'Simpan Perubahan';
          teamModal.classList.add('active');
        });
      });

      teamForm.addEventListener('submit', (e) => {
        if (!teamUploader.getValue()) {
          e.preventDefault();
          teamUploader.setError('Mohon unggah foto profil anggota tim terlebih dahulu.');
        }
      });

      addTstBtn.addEventListener('click', () => {
        tstForm.reset();
        document.getElementById('tst-id').value = '';
        setStarRating(5);
        tstUploader.clear();
        tstUploader.clearError();
        tstModalTitle.textContent = 'Tambah Testimoni Klien';
        tstSubmitLabel.textContent = 'Simpan Testimoni';
        tstModal.classList.add('active');
      });

      document.querySelectorAll('.tst-edit-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const item = JSON.parse(btn.dataset.testimonial || '{}');
          document.getElementById('tst-id').value = item.id || '';
          document.getElementById('tst-name').value = item.client_name || '';
          document.getElementById('tst-company').value = item.company_title || '';
          document.getElementById('tst-text').value = item.quote || '';
          setStarRating(item.rating || 5);
          tstUploader.setValue({ src: item.avatar_url || 'assets/images/team/team-arya.jpg' });
          tstModalTitle.textContent = 'Edit Testimoni Klien';
          tstSubmitLabel.textContent = 'Simpan Perubahan';
          tstModal.classList.add('active');
        });
      });

      tstForm.addEventListener('submit', (e) => {
        if (!tstUploader.getValue()) {
          e.preventDefault();
          tstUploader.setError('Mohon unggah foto profil klien terlebih dahulu.');
        }
      });
    });
  </script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

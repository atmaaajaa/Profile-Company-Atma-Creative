<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();
$profile = fetch_site_profile();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Token keamanan tidak valid. Silakan muat ulang halaman.');
        header('Location: profil.php');
        exit;
    }

    $rowStmt = $pdo->prepare('SELECT id, logo_url, hero_photo_url, favicon_url FROM site_profiles ORDER BY id ASC LIMIT 1');
    $rowStmt->execute();
    $existingRow = $rowStmt->fetch() ?: [];
    $existingId = (int) ($existingRow['id'] ?? 0);

    $defaultLogo = 'assets/images/logo-atma.png';
    $defaultHero = 'assets/images/team/team-hero.jpg';
    $defaultFavicon = 'assets/images/favicon.png';

    $oldLogo = (string) ($existingRow['logo_url'] ?? '');
    $logoUrl = trim((string) ($_POST['existing_logo'] ?? ''));
    if ($logoUrl === '') $logoUrl = $defaultLogo;
    if (!empty($_FILES['logo_file']['name'])) {
        $up = handle_image_upload($_FILES['logo_file'], 'brand');
        if ($up['success']) {
            $logoUrl = $up['path'];
        } elseif ($up['error'] !== 'NO_FILE') {
            set_flash('danger', 'Upload Logo: ' . $up['error']);
            header('Location: profil.php');
            exit;
        }
    }

    $oldHero = (string) ($existingRow['hero_photo_url'] ?? '');
    $heroUrl = trim((string) ($_POST['existing_hero'] ?? ''));
    if ($heroUrl === '') $heroUrl = $defaultHero;
    if (!empty($_FILES['hero_photo_file']['name'])) {
        $up = handle_image_upload($_FILES['hero_photo_file'], 'brand');
        if ($up['success']) {
            $heroUrl = $up['path'];
        } elseif ($up['error'] !== 'NO_FILE') {
            set_flash('danger', 'Upload Foto Hero: ' . $up['error']);
            header('Location: profil.php');
            exit;
        }
    }

    $oldFavicon = (string) ($existingRow['favicon_url'] ?? '');
    $faviconUrl = trim((string) ($_POST['existing_favicon'] ?? ''));
    if ($faviconUrl === '') $faviconUrl = $defaultFavicon;
    if (!empty($_FILES['favicon_file']['name'])) {
        $up = handle_image_upload($_FILES['favicon_file'], 'brand');
        if ($up['success']) {
            $faviconUrl = $up['path'];
        } elseif ($up['error'] !== 'NO_FILE') {
            set_flash('danger', 'Upload Favicon: ' . $up['error']);
            header('Location: profil.php');
            exit;
        }
    }

    $brandName = trim((string) ($_POST['brand_name'] ?? 'Atma Creative'));
    $tagline = trim((string) ($_POST['tagline'] ?? ''));
    $shortBio = trim((string) ($_POST['short_bio'] ?? ($profile['short_bio'] ?? '')));
    $history = trim((string) ($_POST['history'] ?? ''));
    $vision = trim((string) ($_POST['vision'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $whatsapp = preg_replace('/[^0-9]/', '', (string) ($_POST['whatsapp'] ?? $phone)) ?: '6285732447542';
    $address = trim((string) ($_POST['address'] ?? ''));
    $mapEmbedCheck = sanitize_google_maps_embed($_POST['map_embed_url'] ?? '');
    if (!$mapEmbedCheck['valid']) {
        set_flash('danger', $mapEmbedCheck['error']);
        header('Location: profil.php');
        exit;
    }
    $mapEmbedUrl = $mapEmbedCheck['url'] !== '' ? $mapEmbedCheck['url'] : ATMA_DEFAULT_MAP_EMBED_URL;

    $mapLinkCheck = sanitize_google_maps_link($_POST['map_link_url'] ?? '');
    if (!$mapLinkCheck['valid']) {
        set_flash('danger', $mapLinkCheck['error']);
        header('Location: profil.php');
        exit;
    }
    $mapLinkUrl = $mapLinkCheck['url'];

    $instagram = trim((string) ($_POST['instagram_url'] ?? ''));
    $linkedin = trim((string) ($_POST['linkedin_url'] ?? ''));

    if ($existingId > 0) {
        $stmt = $pdo->prepare(
            'UPDATE site_profiles
             SET brand_name = :brand_name, tagline = :tagline, short_bio = :short_bio,
                 history = :history, vision = :vision,
                 logo_url = :logo_url, hero_photo_url = :hero_photo_url, favicon_url = :favicon_url,
                 email = :email, phone = :phone, whatsapp = :whatsapp, address = :address,
                 map_embed_url = :map_embed_url, map_link_url = :map_link_url,
                 instagram_url = :instagram_url, linkedin_url = :linkedin_url
             WHERE id = :id'
        );
        $stmt->execute([
            ':brand_name'     => $brandName,
            ':tagline'        => $tagline,
            ':short_bio'      => $shortBio,
            ':history'        => $history,
            ':vision'         => $vision,
            ':logo_url'       => $logoUrl,
            ':hero_photo_url' => $heroUrl,
            ':favicon_url'    => $faviconUrl,
            ':email'          => $email,
            ':phone'          => $phone,
            ':whatsapp'       => $whatsapp,
            ':address'        => $address,
            ':map_embed_url'  => $mapEmbedUrl,
            ':map_link_url'   => $mapLinkUrl,
            ':instagram_url'  => $instagram,
            ':linkedin_url'   => $linkedin,
            ':id'             => $existingId,
        ]);
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO site_profiles (brand_name, tagline, short_bio, history, vision, logo_url, hero_photo_url, favicon_url, email, phone, whatsapp, address, map_embed_url, map_link_url, instagram_url, linkedin_url)
             VALUES (:brand_name, :tagline, :short_bio, :history, :vision, :logo_url, :hero_photo_url, :favicon_url, :email, :phone, :whatsapp, :address, :map_embed_url, :map_link_url, :instagram_url, :linkedin_url)'
        );
        $stmt->execute([
            ':brand_name'     => $brandName,
            ':tagline'        => $tagline,
            ':short_bio'      => $shortBio,
            ':history'        => $history,
            ':vision'         => $vision,
            ':logo_url'       => $logoUrl,
            ':hero_photo_url' => $heroUrl,
            ':favicon_url'    => $faviconUrl,
            ':email'          => $email,
            ':phone'          => $phone,
            ':whatsapp'       => $whatsapp,
            ':address'        => $address,
            ':map_embed_url'  => $mapEmbedUrl,
            ':map_link_url'   => $mapLinkUrl,
            ':instagram_url'  => $instagram,
            ':linkedin_url'   => $linkedin,
        ]);
    }

    if ($oldLogo !== '' && $oldLogo !== $logoUrl) {
        delete_uploaded_file($oldLogo);
    }
    if ($oldHero !== '' && $oldHero !== $heroUrl) {
        delete_uploaded_file($oldHero);
    }
    if ($oldFavicon !== '' && $oldFavicon !== $faviconUrl) {
        delete_uploaded_file($oldFavicon);
    }

    set_flash('success', 'Profil, aset visual, dan kontak perusahaan berhasil disimpan ke database!');
    header('Location: profil.php');
    exit;
}

$adminPageTitle = 'Kelola Profil & Kontak — CMS Admin Atma Creative';
$adminActiveMenu = 'profil';
$adminHeading = 'Profil & Kontak Perusahaan';
$adminSubheading = 'Perbarui identitas brand, aset visual, visi, riwayat, dan saluran kontak';
$adminScripts = ['../assets/js/image-upload.js'];

require __DIR__ . '/includes/layout_start.php';
?>

  <div class="admin-form-card" style="max-width: 920px;">
    <form method="POST" action="profil.php" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <h3 class="admin-form-section-title">Aset Visual &amp; Identitas Website</h3>
      <div class="cms-assets-grid">
        <div class="cms-asset-box">
          <div class="cms-asset-box-title">Logo Utama Website</div>
          <p class="cms-asset-box-desc">Ditampilkan pada navbar &amp; footer seluruh halaman publik.</p>
          <div id="asset-logo-container"></div>
        </div>

        <div class="cms-asset-box">
          <div class="cms-asset-box-title">Foto Hero / Tentang Kami</div>
          <p class="cms-asset-box-desc">Ditampilkan pada section utama halaman Tentang Kami.</p>
          <div id="asset-hero-container"></div>
        </div>

        <div class="cms-asset-box">
          <div class="cms-asset-box-title">Favicon Website</div>
          <p class="cms-asset-box-desc">Ikon tab browser website publik &amp; panel CMS.</p>
          <div id="asset-favicon-container"></div>
        </div>
      </div>

      <h3 class="admin-form-section-title">Informasi Dasar Brand</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
        <div class="form-group">
          <label for="prof-brandName" class="form-label">Nama Brand</label>
          <input type="text" id="prof-brandName" name="brand_name" class="form-control" value="<?= e($profile['brand_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="prof-tagline" class="form-label">Tagline Perusahaan</label>
          <input type="text" id="prof-tagline" name="tagline" class="form-control" value="<?= e($profile['tagline'] ?? '') ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label for="prof-shortBio" class="form-label">Deskripsi Singkat Studio (Footer &amp; Meta)</label>
        <textarea id="prof-shortBio" name="short_bio" rows="2" class="form-control" required><?= e($profile['short_bio'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="prof-history" class="form-label">Sejarah &amp; Latar Belakang Perusahaan</label>
        <textarea id="prof-history" name="history" rows="3" class="form-control" required><?= e($profile['history'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="prof-vision" class="form-label">Pernyataan Visi</label>
        <textarea id="prof-vision" name="vision" rows="2" class="form-control" required><?= e($profile['vision'] ?? '') ?></textarea>
      </div>

      <h3 class="admin-form-section-title" style="margin-top: 2rem;">Kontak Resmi &amp; Lokasi Studio</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
        <div class="form-group">
          <label for="prof-email" class="form-label">Email Kontak</label>
          <input type="email" id="prof-email" name="email" class="form-control" value="<?= e($profile['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="prof-phone" class="form-label">Nomor WhatsApp / Telepon</label>
          <input type="text" id="prof-phone" name="phone" class="form-control" value="<?= e($profile['phone'] ?? '') ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label for="prof-address" class="form-label">Alamat Kantor Studio</label>
        <input type="text" id="prof-address" name="address" class="form-control" value="<?= e($profile['address'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="prof-mapEmbed" class="form-label">Embed Peta Google Maps (URL atau Tag &lt;iframe&gt;)</label>
        <textarea id="prof-mapEmbed" name="map_embed_url" rows="3" class="form-control" placeholder="Tempelkan URL https://www.google.com/maps/embed?pb=... atau kode <iframe ...> utuh dari Google Maps"><?= e($profile['map_embed_url'] ?? ATMA_DEFAULT_MAP_EMBED_URL) ?></textarea>
        <p style="font-size: 0.78rem; color: var(--adm-text-muted); margin-top: 0.4rem;">
          Kosongkan untuk kembali ke peta studio default. Jika menempel kode <code>&lt;iframe ...&gt;</code> penuh dari Google Maps, URL <code>src</code> akan diekstrak secara otomatis.
        </p>
        <div style="margin-top: 0.85rem; border-radius: 12px; overflow: hidden; border: 1px solid var(--adm-border); aspect-ratio: 16/7; background: #F8FAFC;">
          <?php
            $admMapPreviewCheck = sanitize_google_maps_embed($profile['map_embed_url'] ?? '');
            $admMapPreviewSrc = ($admMapPreviewCheck['valid'] && $admMapPreviewCheck['url'] !== '')
                ? $admMapPreviewCheck['url']
                : ATMA_DEFAULT_MAP_EMBED_URL;
          ?>
          <iframe id="prof-map-preview" src="<?= e($admMapPreviewSrc) ?>" style="width: 100%; height: 100%; border: 0; display: block;" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="Preview Peta Lokasi Studio"></iframe>
        </div>
      </div>

      <div class="form-group">
        <label for="prof-mapLink" class="form-label">Link Tombol &ldquo;Buka di Maps&rdquo; (Opsional)</label>
        <input type="url" id="prof-mapLink" name="map_link_url" class="form-control" value="<?= e($profile['map_link_url'] ?? '') ?>" placeholder="https://maps.app.goo.gl/... atau https://www.google.com/maps/search/?api=1&amp;query=...">
        <p style="font-size: 0.78rem; color: var(--adm-text-muted); margin-top: 0.35rem;">
          Jika dikosongkan, tombol &ldquo;Buka di Maps&rdquo; pada halaman Kontak akan otomatis mengarah ke pencarian alamat studio di Google Maps.
        </p>
      </div>

      <h3 class="admin-form-section-title" style="margin-top: 2rem;">Tautan Media Sosial</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
        <div class="form-group">
          <label for="prof-instagram" class="form-label">Tautan Instagram</label>
          <input type="url" id="prof-instagram" name="instagram_url" class="form-control" value="<?= e($profile['instagram_url'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="prof-linkedin" class="form-label">Tautan LinkedIn</label>
          <input type="url" id="prof-linkedin" name="linkedin_url" class="form-control" value="<?= e($profile['linkedin_url'] ?? '') ?>">
        </div>
      </div>

      <div style="margin-top: 1.75rem; display: flex; justify-content: flex-end;">
        <button type="submit" class="port-btn-submit">Simpan Perubahan</button>
      </div>
    </form>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const logoUploader = new ImageUploadDropzone('#asset-logo-container', {
        shape: 'rect',
        inputName: 'logo_file',
        existingName: 'existing_logo',
        aspectLabel: 'Logo PNG transparan / rasio lebar.',
        compact: true
      });
      logoUploader.setValue({
        src: <?= json_encode($profile['logo_url'] ?? 'assets/images/logo-atma.png') ?>
      });

      const heroUploader = new ImageUploadDropzone('#asset-hero-container', {
        shape: 'rect',
        inputName: 'hero_photo_file',
        existingName: 'existing_hero',
        aspectLabel: 'Rekomendasi rasio 16:9 atau 4:3.',
        compact: true
      });
      heroUploader.setValue({
        src: <?= json_encode($profile['hero_photo_url'] ?? 'assets/images/team/team-hero.jpg') ?>
      });

      const favUploader = new ImageUploadDropzone('#asset-favicon-container', {
        shape: 'rect',
        inputName: 'favicon_file',
        existingName: 'existing_favicon',
        aspectLabel: 'Ikon 1:1 (PNG/WEBP).',
        compact: true
      });
      favUploader.setValue({
        src: <?= json_encode($profile['favicon_url'] ?? 'assets/images/favicon.png') ?>
      });

      const mapInput = document.getElementById('prof-mapEmbed');
      const mapPreview = document.getElementById('prof-map-preview');
      const defaultMapUrl = <?= json_encode(ATMA_DEFAULT_MAP_EMBED_URL) ?>;
      if (mapInput && mapPreview) {
        mapInput.addEventListener('input', () => {
          const raw = mapInput.value.trim();
          if (!raw) {
            mapPreview.src = defaultMapUrl;
            return;
          }
          let candidate = raw;
          const iframeMatch = raw.match(/<iframe\b[^>]*\bsrc\s*=\s*(["'])(.*?)\1/i);
          if (iframeMatch && iframeMatch[2]) {
            candidate = iframeMatch[2].replace(/&amp;/g, '&').trim();
          }
          if (/^https?:\/\/(?:www\.|maps\.)?google\.(?:com|co\.id)\/maps\/(?:d\/)?embed/i.test(candidate)) {
            mapPreview.src = candidate;
          }
        });
      }
    });
  </script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

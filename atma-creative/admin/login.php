<?php
require_once __DIR__ . '/includes/auth_guard.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$siteProfile = fetch_site_profile();
$logoSrc = resolve_asset_url($siteProfile['logo_url'] ?? 'assets/images/logo-atma.png', 'assets/images/logo-atma.png', true);
$faviconSrc = resolve_asset_url($siteProfile['favicon_url'] ?? 'assets/images/favicon.png', 'assets/images/favicon.png', true);

$loginError = '';
$emailVal = 'admin@atmacreative.com';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailVal = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $loginError = 'Sesi login tidak valid. Silakan muat ulang halaman.';
    } elseif ($emailVal === '' || $password === '') {
        $loginError = 'Email dan password wajib diisi.';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $emailVal]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_user'] = [
                    'id'    => (int) $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role'],
                ];
                header('Location: dashboard.php');
                exit;
            }
            $loginError = 'Email atau password yang Anda masukkan salah.';
        } catch (Throwable $e) {
            $loginError = 'Gagal terhubung ke database. Pastikan MySQL/MariaDB aktif dan database.sql telah diimpor.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login CMS Admin — <?= e($siteProfile['brand_name'] ?? 'Atma Creative') ?></title>
  <link rel="icon" type="image/png" href="<?= e($faviconSrc) ?>">
  <link rel="stylesheet" href="../assets/css/globals.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">

  <div class="login-card">
    <div class="login-brand">
      <img src="<?= e($logoSrc) ?>" alt="<?= e($siteProfile['brand_name'] ?? 'Atma Creative') ?>">
      <h2 style="font-size: 1.35rem; font-weight: 800; color: #18181B; margin-bottom: 0.3rem;">Workspace Admin CMS</h2>
      <p style="font-size: 0.86rem; color: #71717A; margin-bottom: 0;">Masuk untuk mengelola konten website dan pesan masuk.</p>
    </div>

    <?php if ($loginError !== ''): ?>
      <div class="alert alert-danger" style="margin-bottom: 1.25rem;"><?= e($loginError) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <div class="form-group">
        <label for="admin-email" class="form-label">Email Administrator</label>
        <input type="email" id="admin-email" name="email" class="form-control" value="<?= e($emailVal) ?>" required placeholder="admin@atmacreative.com">
      </div>

      <div class="form-group">
        <label for="admin-password" class="form-label">Password</label>
        <input type="password" id="admin-password" name="password" class="form-control" required placeholder="••••••••">
      </div>

      <div class="login-demo-box">
        <strong style="color: #E05A2B; display: block; margin-bottom: 0.2rem;">Kredensial Default Seed SQL:</strong>
        <span>Email: <code>admin@atmacreative.com</code> &nbsp;•&nbsp; Pass: <code>admin123</code></span>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; border-radius: 9999px; background-color: #E05A2B; border-color: #E05A2B;">
        <span>Masuk ke Dashboard</span>
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem;">
      <a href="../index.php" style="font-size: 0.84rem; color: #71717A; display: inline-flex; align-items: center; gap: 0.35rem;">
        &larr; Kembali ke Website Publik
      </a>
    </div>
  </div>
</body>
</html>

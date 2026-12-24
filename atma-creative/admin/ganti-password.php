<?php
require_once __DIR__ . '/includes/auth_guard.php';
require_admin_auth();

$pdo = getDB();
$adminUser = current_admin_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Token keamanan tidak valid.');
        header('Location: ganti-password.php');
        exit;
    }

    $oldPass = (string) ($_POST['old_password'] ?? '');
    $newPass = (string) ($_POST['new_password'] ?? '');
    $confirmPass = (string) ($_POST['confirm_password'] ?? '');

    if ($newPass !== $confirmPass) {
        set_flash('danger', 'Konfirmasi password baru tidak cocok.');
        header('Location: ganti-password.php');
        exit;
    }
    if (strlen($newPass) < 6) {
        set_flash('danger', 'Password baru minimal terdiri dari 6 karakter.');
        header('Location: ganti-password.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, password FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) $adminUser['id']]);
    $userRow = $stmt->fetch();

    if (!$userRow || !password_verify($oldPass, $userRow['password'])) {
        set_flash('danger', 'Password lama yang Anda masukkan tidak sesuai.');
        header('Location: ganti-password.php');
        exit;
    }

    $newHash = password_hash($newPass, PASSWORD_BCRYPT);
    $upStmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
    $upStmt->execute([':password' => $newHash, ':id' => (int) $userRow['id']]);

    set_flash('success', 'Password administrator berhasil diperbarui!');
    header('Location: ganti-password.php');
    exit;
}

$adminPageTitle = 'Ganti Password — CMS Admin Atma Creative';
$adminActiveMenu = 'password';
$adminHeading = 'Keamanan Akun';
$adminSubheading = 'Perbarui kata sandi panel CMS administrator';

require __DIR__ . '/includes/layout_start.php';
?>

  <div class="admin-form-card" style="max-width: 520px;">
    <h3 class="admin-form-section-title">Ganti Password Administrator</h3>

    <form method="POST" action="ganti-password.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <div class="form-group">
        <label for="old-password" class="form-label">Password Saat Ini (Lama)</label>
        <input type="password" id="old-password" name="old_password" class="form-control" required placeholder="Masukkan password lama Anda">
      </div>

      <div class="form-group">
        <label for="new-password" class="form-label">Password Baru</label>
        <input type="password" id="new-password" name="new_password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
      </div>

      <div class="form-group">
        <label for="confirm-password" class="form-label">Konfirmasi Password Baru</label>
        <input type="password" id="confirm-password" name="confirm_password" class="form-control" required minlength="6" placeholder="Ulangi password baru">
      </div>

      <button type="submit" class="port-btn-submit" style="width: 100%; justify-content: center; margin-top: 0.75rem;">
        Perbarui Password
      </button>
    </form>
  </div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>

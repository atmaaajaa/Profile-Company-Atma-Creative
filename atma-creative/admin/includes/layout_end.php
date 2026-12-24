      </div>
    </div>
  </div>

  <?php $adminScripts = $adminScripts ?? []; ?>
  <?php foreach ($adminScripts as $src): ?>
  <script src="<?= e($src) ?>"></script>
  <?php endforeach; ?>
  <script src="../assets/js/admin.js"></script>
  <?php if (!empty($admFlash) && ($admFlash['type'] ?? '') === 'success'): ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.showAdminToast) window.showAdminToast(<?= json_encode($admFlash['message']) ?>);
    });
  </script>
  <?php endif; ?>
</body>
</html>

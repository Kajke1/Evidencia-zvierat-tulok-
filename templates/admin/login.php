<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Admin prihlásenie';
$base = '/PROJEKT_PHP';
require __DIR__ . '/../partials/header.php';
?>

<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--cream)">
  <div style="width:100%;max-width:420px;padding:1rem">

    <div style="text-align:center;margin-bottom:2rem">
      <div style="font-size:3rem">🐾</div>
      <h1 style="color:var(--brown);font-size:1.75rem">Admin panel</h1>
      <p style="color:var(--text-sm)">Útulok Labky</p>
    </div>

    <?php if ($flash = \App\Core\Session::getFlash('error')): ?>
    <div class="alert alert-error"><?= Helper::e($flash) ?></div>
    <?php endif; ?>

    <div class="form-card">
      <form method="POST" action="<?= $base ?>/admin/login">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">

        <div class="form-group">
          <label>Používateľské meno</label>
          <input type="text" name="username" class="form-control" required autofocus placeholder="admin">
        </div>

        <div class="form-group">
          <label>Heslo</label>
          <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-primary w-full" style="justify-content:center">
          Prihlásiť sa
        </button>
      </form>
    </div>

    <div style="text-align:center;margin-top:1.5rem">
      <a href="<?= $base ?>/" style="color:var(--text-sm);font-size:.85rem">← Späť na stránku</a>
    </div>

  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
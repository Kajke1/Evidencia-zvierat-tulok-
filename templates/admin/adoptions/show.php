<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Detail žiadosti';
$base = '/PROJEKT_PHP';
require __DIR__ . '/../../partials/header.php';
?>

<div class="admin-wrap">
  <aside class="admin-sidebar">
    <div class="sidebar-brand">🐾 Útulok Labky</div>
    <nav class="sidebar-nav">
      <a href="<?= $base ?>/admin"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="<?= $base ?>/admin/zvierata"><span class="nav-icon">🐾</span> Zvieratá</a>
      <a href="<?= $base ?>/admin/adopcie" class="active"><span class="nav-icon">🤝</span> Adopcie</a>
      <a href="<?= $base ?>/admin/novinky"><span class="nav-icon">📰</span> Novinky</a>
      <hr class="sidebar-divider">
      <a href="<?= $base ?>/admin/logout"><span class="nav-icon">🚪</span> Odhlásiť sa</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <h1>Detail žiadosti</h1>
      <a href="<?= $base ?>/admin/adopcie" class="btn btn-outline btn-sm">← Späť</a>
    </div>
    <div class="admin-content">
      <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert-success"><?= Helper::e($flash) ?></div>
      <?php endif; ?>

      <div class="form-card" style="margin-bottom:1.5rem">
        <h3 style="color:var(--brown);margin-bottom:1rem">Informácie o žiadateľovi</h3>
        <div class="animal-info-grid">
          <div class="info-item"><div class="label">Meno</div><div class="value"><?= Helper::e($adoption['first_name'] . ' ' . $adoption['last_name']) ?></div></div>
          <div class="info-item"><div class="label">Email</div><div class="value"><?= Helper::e($adoption['email']) ?></div></div>
          <div class="info-item"><div class="label">Telefón</div><div class="value"><?= Helper::e($adoption['phone'] ?? '-') ?></div></div>
          <div class="info-item"><div class="label">Adresa</div><div class="value"><?= Helper::e($adoption['address'] ?? '-') ?></div></div>
          <div class="info-item"><div class="label">Zviera</div><div class="value"><?= Helper::e($adoption['animal_name'] ?? '-') ?></div></div>
          <div class="info-item"><div class="label">Status</div><div class="value"><span class="badge badge-<?= $adoption['status'] ?>"><?= Helper::e($adoption['status']) ?></span></div></div>
        </div>
        <?php if ($adoption['message']): ?>
        <div style="margin-top:1rem">
          <div class="label" style="font-size:.78rem;font-weight:600;color:var(--text-sm);text-transform:uppercase;margin-bottom:.5rem">Správa</div>
          <p style="color:var(--text-md);line-height:1.75"><?= Helper::e($adoption['message']) ?></p>
        </div>
        <?php endif; ?>
      </div>

      <div class="form-card">
        <h3 style="color:var(--brown);margin-bottom:1rem">Zmeniť stav žiadosti</h3>
        <form method="POST" action="<?= $base ?>/admin/adopcie/<?= $adoption['id'] ?>/status">
          <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">
          <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center">
            <select name="status" class="form-control" style="max-width:200px">
              <option value="pending" <?= $adoption['status'] === 'pending' ? 'selected' : '' ?>>Čakajúca</option>
              <option value="approved" <?= $adoption['status'] === 'approved' ? 'selected' : '' ?>>Schválená</option>
              <option value="rejected" <?= $adoption['status'] === 'rejected' ? 'selected' : '' ?>>Zamietnutá</option>
              <option value="completed" <?= $adoption['status'] === 'completed' ? 'selected' : '' ?>>Dokončená</option>
            </select>
            <button type="submit" class="btn btn-primary">💾 Uložiť stav</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
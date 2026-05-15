<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Adopcie';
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
      <h1>Žiadosti o adopciu</h1>
    </div>
    <div class="admin-content">
      <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert-success"><?= Helper::e($flash) ?></div>
      <?php endif; ?>

      <div style="margin-bottom:1rem;display:flex;gap:.5rem">
        <a href="<?= $base ?>/admin/adopcie" class="btn btn-sm <?= !$filter ? 'btn-primary' : 'btn-outline' ?>">Všetky</a>
        <a href="<?= $base ?>/admin/adopcie?status=pending" class="btn btn-sm <?= $filter === 'pending' ? 'btn-primary' : 'btn-outline' ?>">Čakajúce</a>
        <a href="<?= $base ?>/admin/adopcie?status=approved" class="btn btn-sm <?= $filter === 'approved' ? 'btn-primary' : 'btn-outline' ?>">Schválené</a>
        <a href="<?= $base ?>/admin/adopcie?status=rejected" class="btn btn-sm <?= $filter === 'rejected' ? 'btn-primary' : 'btn-outline' ?>">Zamietnuté</a>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Meno žiadateľa</th>
            <th>Zviera</th>
            <th>Email</th>
            <th>Status</th>
            <th>Dátum</th>
            <th>Akcie</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($adoptions as $adoption): ?>
          <tr>
            <td><?= Helper::e($adoption['first_name'] . ' ' . $adoption['last_name']) ?></td>
            <td><?= Helper::e($adoption['animal_name'] ?? '') ?></td>
            <td><?= Helper::e($adoption['email']) ?></td>
            <td><span class="badge badge-<?= $adoption['status'] ?>"><?= Helper::e($adoption['status']) ?></span></td>
            <td><?= Helper::formatDate($adoption['created_at']) ?></td>
            <td class="actions-cell">
              <a href="<?= $base ?>/admin/adopcie/<?= $adoption['id'] ?>" class="btn btn-sm btn-outline">👁️ Detail</a>
              <form method="POST" action="<?= $base ?>/admin/adopcie/<?= $adoption['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Naozaj vymazať?')">
                <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">
                <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
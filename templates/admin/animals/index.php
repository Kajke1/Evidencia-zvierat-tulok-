<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Zvieratá';
$base = '/PROJEKT_PHP';
require __DIR__ . '/../../partials/header.php';
?>

<div class="admin-wrap">
  <aside class="admin-sidebar">
    <div class="sidebar-brand">🐾 Útulok Labky</div>
    <nav class="sidebar-nav">
      <a href="<?= $base ?>/admin"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="<?= $base ?>/admin/zvierata" class="active"><span class="nav-icon">🐾</span> Zvieratá</a>
      <a href="<?= $base ?>/admin/adopcie"><span class="nav-icon">🤝</span> Adopcie</a>
      <a href="<?= $base ?>/admin/novinky"><span class="nav-icon">📰</span> Novinky</a>
      <hr class="sidebar-divider">
      <a href="<?= $base ?>/admin/logout"><span class="nav-icon">🚪</span> Odhlásiť sa</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <h1>Zvieratá</h1>
      <a href="<?= $base ?>/admin/zvierata/pridat" class="btn btn-primary btn-sm">+ Pridať zviera</a>
    </div>
    <div class="admin-content">
      <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert-success"><?= Helper::e($flash) ?></div>
      <?php endif; ?>
      <?php if ($flash = \App\Core\Session::getFlash('error')): ?>
        <div class="alert alert-error"><?= Helper::e($flash) ?></div>
      <?php endif; ?>

      <table class="data-table">
        <thead>
          <tr>
            <th>Foto</th>
            <th>Meno</th>
            <th>Druh</th>
            <th>Status</th>
            <th>Dátum príjmu</th>
            <th>Akcie</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($animals as $animal): ?>
          <tr>
            <td>
              <?php if ($animal['photo']): ?>
              <img src="<?= Helper::e($animal['photo']) ?>" class="animal-thumb" alt="">
              <?php else: ?>
              <span style="font-size:2rem">🐾</span>
              <?php endif; ?>
            </td>
            <td><?= Helper::e($animal['name']) ?></td>
            <td><?= Helper::e($animal['species_name'] ?? '') ?></td>
            <td><span class="badge badge-<?= $animal['status'] ?>"><?= Helper::statusLabel($animal['status']) ?></span></td>
            <td><?= Helper::e($animal['intake_date'] ?? '') ?></td>
            <td class="actions-cell">
              <a href="<?= $base ?>/admin/zvierata/<?= $animal['id'] ?>/edit" class="btn btn-sm btn-outline">✏️ Edit</a>
              <form method="POST" action="<?= $base ?>/admin/zvierata/<?= $animal['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Naozaj vymazať?')">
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
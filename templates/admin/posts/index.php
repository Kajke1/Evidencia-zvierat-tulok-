<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Novinky';
$base = '/PROJEKT_PHP';
require __DIR__ . '/../../partials/header.php';
?>

<div class="admin-wrap">
  <aside class="admin-sidebar">
    <div class="sidebar-brand">🐾 Útulok Labky</div>
    <nav class="sidebar-nav">
      <a href="<?= $base ?>/admin"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="<?= $base ?>/admin/zvierata"><span class="nav-icon">🐾</span> Zvieratá</a>
      <a href="<?= $base ?>/admin/adopcie"><span class="nav-icon">🤝</span> Adopcie</a>
      <a href="<?= $base ?>/admin/novinky" class="active"><span class="nav-icon">📰</span> Novinky</a>
      <hr class="sidebar-divider">
      <a href="<?= $base ?>/admin/logout"><span class="nav-icon">🚪</span> Odhlásiť sa</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <h1>Novinky</h1>
      <a href="<?= $base ?>/admin/novinky/pridat" class="btn btn-primary btn-sm">+ Pridať novinka</a>
    </div>
    <div class="admin-content">
      <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert-success"><?= Helper::e($flash) ?></div>
      <?php endif; ?>

      <table class="data-table">
        <thead>
          <tr>
            <th>Nadpis</th>
            <th>Publikovaný</th>
            <th>Dátum</th>
            <th>Akcie</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $post): ?>
          <tr>
            <td><?= Helper::e($post['title']) ?></td>
            <td><?= $post['published'] ? '✅ Áno' : '❌ Nie' ?></td>
            <td><?= Helper::formatDate($post['created_at']) ?></td>
            <td class="actions-cell">
              <a href="<?= $base ?>/admin/novinky/<?= $post['id'] ?>/edit" class="btn btn-sm btn-outline">✏️ Edit</a>
              <form method="POST" action="<?= $base ?>/admin/novinky/<?= $post['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Naozaj vymazať?')">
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
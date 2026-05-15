<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = $post ? 'Upraviť novinka' : 'Pridať novinka';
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
      <h1><?= $post ? 'Upraviť novinka' : 'Pridať novinka' ?></h1>
      <a href="<?= $base ?>/admin/novinky" class="btn btn-outline btn-sm">← Späť</a>
    </div>
    <div class="admin-content">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <ul><?php foreach ($errors as $e): ?><li><?= Helper::e($e) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <div class="form-card">
        <form method="POST" action="<?= $base ?>/admin/novinky/<?= $post ? $post['id'] . '/edit' : 'pridat' ?>">
          <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">

          <div class="form-group">
            <label>Nadpis *</label>
            <input type="text" name="title" class="form-control" required value="<?= Helper::e($post['title'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label>Krátky popis</label>
            <textarea name="excerpt" class="form-control" rows="3"><?= Helper::e($post['excerpt'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label>Obsah *</label>
            <textarea name="content" class="form-control" rows="10"><?= Helper::e($post['content'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label class="check-item">
              <input type="checkbox" name="published" value="1" <?= !empty($post['published']) ? 'checked' : '' ?>>
              Publikovať
            </label>
          </div>

          <button type="submit" class="btn btn-primary"><?= $post ? '💾 Uložiť zmeny' : '➕ Pridať novinka' ?></button>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
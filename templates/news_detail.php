<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = $post['title'];
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>

<section style="padding:4rem 0">
  <div class="container" style="max-width:760px">
    <a href="<?= $base ?>/novinky" style="color:var(--amber);font-weight:600;font-size:.9rem">← Späť na novinky</a>

    <div style="margin:2rem 0">
      <div style="font-size:.85rem;color:var(--text-sm);margin-bottom:.75rem">
        <?= Helper::formatDate($post['created_at']) ?>
      </div>
      <h1 style="color:var(--brown);margin-bottom:1rem"><?= Helper::e($post['title']) ?></h1>
      <?php if ($post['excerpt']): ?>
      <p style="font-size:1.1rem;color:var(--text-md);margin-bottom:2rem;line-height:1.75">
        <?= Helper::e($post['excerpt']) ?>
      </p>
      <?php endif; ?>
      <div style="background:#fff;border-radius:var(--radius-lg);padding:2rem;box-shadow:var(--shadow);line-height:1.85;color:var(--text-md)">
        <?= $post['content'] ?>
      </div>
    </div>

    <div style="margin-top:2rem">
      <a href="<?= $base ?>/novinky" class="btn btn-outline">← Späť na novinky</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
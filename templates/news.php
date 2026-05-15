<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Novinky';
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>
<section style="background:var(--warm-100);padding:3rem 0 2rem">
  <div class="container"><h1 style="color:var(--brown)">Novinky z útulku</h1></div>
</section>
<section class="section">
  <div class="container">
    <?php if (!empty($posts)): ?>
    <div class="grid-3">
      <?php foreach ($posts as $post): ?>
      <a href="<?= $base ?>/novinky/<?= Helper::e($post['slug']) ?>" class="card post-card" style="display:block">
        <div class="card-body">
          <div class="post-date"><?= Helper::formatDate($post['created_at']) ?> · <?= Helper::e($post['author_name'] ?? 'Redakcia') ?></div>
          <h3><?= Helper::e($post['title']) ?></h3>
          <?php if ($post['excerpt']): ?><p><?= Helper::e($post['excerpt']) ?></p><?php endif; ?>
          <div style="margin-top:1rem;color:var(--amber);font-weight:600;font-size:.88rem">Čítať celý článok →</div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="text-center" style="color:var(--text-sm);padding:3rem 0">Zatiaľ neboli pridané žiadne novinky.</p>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

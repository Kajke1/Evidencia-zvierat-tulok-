<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Domov';
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-tag">🐾 Útulok Labky</div>
      <h1>Každé zviera si zaslúži domov a lásku</h1>
      <p>Pomáhame opusteným a zatúlaným zvieratám nájsť milujúce rodiny. Stovky šťastných príbehov – a ďalší čaká práve na vás.</p>
      <div class="hero-actions">
        <a href="<?= $base ?>/zvierata" class="btn btn-primary">🐾 Pozrieť zvieratá</a>
        <a href="<?= $base ?>/novinky" class="btn btn-outline">Čítať novinky</a>
      </div>
    </div>
  </div>
</section>

<div class="stats-bar">
  <div class="container">
    <div class="stats-grid">
      <div>
        <div class="stat-num"><?= (int)($stats['total'] ?? 0) ?></div>
        <div class="stat-label">Zvierat celkom</div>
      </div>
      <div>
        <div class="stat-num"><?= (int)($stats['available'] ?? 0) ?></div>
        <div class="stat-label">Čaká na adopciu</div>
      </div>
      <div>
        <div class="stat-num"><?= (int)($stats['adopted'] ?? 0) ?></div>
        <div class="stat-label">Úspešne adoptovaných</div>
      </div>
      <div>
        <div class="stat-num"><?= count($species ?? []) ?></div>
        <div class="stat-label">Druhy zvierat</div>
      </div>
    </div>
  </div>
</div>

<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-header">
      <div class="eyebrow">Adoptovať teraz</div>
      <h2>Zvieratá hľadajú domov</h2>
      <p>Tieto roztomilé stvorenia čakajú na svoju novú rodinu. Možno je to práve vaša.</p>
    </div>

    <?php if (!empty($featured)): ?>
    <div class="grid-3">
      <?php foreach ($featured as $animal): ?>
      <a href="<?= $base ?>/zviera/<?= (int)$animal['id'] ?>" class="card animal-card" style="display:block">
        <div class="card-img">
          <?php $img = $animal['photo'] ?: 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600'; ?>
          <img src="<?= Helper::e($img) ?>" alt="<?= Helper::e($animal['name']) ?>"
               data-fallback="https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600"
               loading="lazy">
          <div class="status-badge">
            <span class="badge badge-<?= Helper::e($animal['status']) ?>"><?= Helper::statusLabel($animal['status']) ?></span>
          </div>
        </div>
        <div class="card-body">
          <div class="animal-name"><?= Helper::e($animal['name']) ?></div>
          <div class="animal-meta text-sm">
            <?= Helper::e($animal['species_icon']) ?> <?= Helper::e($animal['species_name']) ?>
            <?php if ($animal['breed']): ?> · <?= Helper::e($animal['breed']) ?><?php endif; ?>
          </div>
          <div class="animal-tags">
            <span class="tag"><?= Helper::genderLabel($animal['gender']) ?></span>
            <span class="tag"><?= Helper::formatAge((int)$animal['age_years'], (int)$animal['age_months']) ?></span>
            <?php if ($animal['vaccinated']): ?><span class="tag tag-green">✓ Očkovaný</span><?php endif; ?>
            <?php if ($animal['neutered']): ?><span class="tag tag-blue">✓ Kastrovaný</span><?php endif; ?>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="text-center" style="color:var(--text-sm)">Momentálne nie sú k dispozícii žiadne zvieratá.</p>
    <?php endif; ?>

    <div class="text-center mt-3">
      <a href="<?= $base ?>/zvierata" class="btn btn-outline">Zobraziť všetky zvieratá →</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <div class="eyebrow">Ako to funguje</div>
      <h2>Adopcia v 4 krokoch</h2>
    </div>
    <div class="grid-4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem">
      <?php
      $steps = [
        ['🔍','Nájdite zviera','Prezrite si profily zvierat a vyberte toho, kto vás oslovil.'],
        ['📝','Podajte žiadosť','Vyplňte adopčný formulár online – trvá iba 2 minúty.'],
        ['🤝','Stretnite sa','Navštívte útulok a stretnite sa so zvieraťom osobne.'],
        ['🏠','Nový domov','Po schválení si odnesiete nového kamaráta domov!'],
      ];
      foreach ($steps as $i => $step): ?>
      <div style="text-align:center;padding:1.5rem;background:#fff;border-radius:var(--radius-lg);box-shadow:var(--shadow)">
        <div style="font-size:2.5rem;margin-bottom:.75rem"><?= $step[0] ?></div>
        <div style="background:var(--amber);color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;margin:0 auto .75rem"><?= $i+1 ?></div>
        <h3 style="font-size:1rem;margin-bottom:.4rem"><?= $step[1] ?></h3>
        <p style="font-size:.85rem;color:var(--text-sm)"><?= $step[2] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (!empty($posts)): ?>
<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-header">
      <div class="eyebrow">Novinky</div>
      <h2>Čo sa deje v útulku</h2>
    </div>
    <div class="grid-3">
      <?php foreach ($posts as $post): ?>
      <a href="<?= $base ?>/novinky/<?= Helper::e($post['slug']) ?>" class="card post-card" style="display:block">
        <div class="card-body">
          <div class="post-date"><?= Helper::formatDate($post['created_at']) ?></div>
          <h3><?= Helper::e($post['title']) ?></h3>
          <?php if ($post['excerpt']): ?>
          <p><?= Helper::e(mb_substr($post['excerpt'], 0, 120)) ?>…</p>
          <?php endif; ?>
          <div style="margin-top:1rem;color:var(--amber);font-weight:600;font-size:.88rem">Čítať viac →</div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Zvieratá na adopciu';
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>

<section style="background:var(--warm-100);padding:3rem 0 2rem">
  <div class="container">
    <h1 style="color:var(--brown)">Zvieratá hľadajúce domov</h1>
    <p style="color:var(--text-md);margin-top:.5rem">Spolu <strong><?= $total ?></strong> zvierat v databáze</p>
  </div>
</section>

<section class="section-sm">
  <div class="container">

    <form method="get" action="<?= $base ?>/zvierata" class="filter-bar">
      <div class="filter-group" style="flex:1;min-width:200px">
        <label>🔍 Hľadať</label>
        <input type="text" name="q" value="<?= Helper::e($filters['search'] ?? '') ?>" placeholder="Meno, rasa…">
      </div>
      <div class="filter-group">
        <label>Druh</label>
        <select name="species">
          <option value="">Všetky druhy</option>
          <?php foreach ($species as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= ((int)($filters['species_id'] ?? 0)) === (int)$s['id'] ? 'selected' : '' ?>>
            <?= Helper::e($s['icon']) ?> <?= Helper::e($s['name']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label>Pohlavie</label>
        <select name="gender">
          <option value="">Všetky</option>
          <option value="male"    <?= ($filters['gender'] ?? '') === 'male'    ? 'selected' : '' ?>>Samec</option>
          <option value="female"  <?= ($filters['gender'] ?? '') === 'female'  ? 'selected' : '' ?>>Samica</option>
          <option value="unknown" <?= ($filters['gender'] ?? '') === 'unknown' ? 'selected' : '' ?>>Neznáme</option>
        </select>
      </div>
      <div class="filter-group">
        <label>Stav</label>
        <select name="status">
          <option value="">Všetky stavy</option>
          <option value="available"  <?= ($filters['status'] ?? '') === 'available'  ? 'selected' : '' ?>>Dostupné</option>
          <option value="reserved"   <?= ($filters['status'] ?? '') === 'reserved'   ? 'selected' : '' ?>>Rezervované</option>
          <option value="adopted"    <?= ($filters['status'] ?? '') === 'adopted'    ? 'selected' : '' ?>>Adoptované</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Filtrovať</button>
      <a href="<?= $base ?>/zvierata" class="btn btn-outline btn-sm">Reset</a>
    </form>

    <?php if (!empty($animals)): ?>
    <div class="grid-3">
      <?php foreach ($animals as $animal): ?>
      <a href="<?= $base ?>/zviera/<?= (int)$animal['id'] ?>" class="card animal-card" style="display:block">
        <div class="card-img">
          <?php $img = $animal['photo'] ?: 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600'; ?>
          <img src="<?= Helper::e($img) ?>" alt="<?= Helper::e($animal['name']) ?>"
               data-fallback="https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600" loading="lazy">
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
            <?php if ($animal['vaccinated']): ?><span class="tag tag-green">✓ Očk.</span><?php endif; ?>
            <?php if ($animal['neutered']): ?><span class="tag tag-blue">✓ Kastr.</span><?php endif; ?>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php if ($page > 1): ?>
      <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="page-btn">‹</a>
      <?php endif; ?>
      <?php for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++): ?>
      <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
         class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
      <?php if ($page < $pages): ?>
      <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="page-btn">›</a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <div class="text-center" style="padding:4rem 0">
      <div style="font-size:4rem;margin-bottom:1rem">🐾</div>
      <h3 style="color:var(--text-sm)">Nenašli sa žiadne zvieratá</h3>
      <p style="color:var(--text-sm);margin-top:.5rem">Skúste zmeniť filtre.</p>
      <a href="<?= $base ?>/zvierata" class="btn btn-outline mt-2">Zobraziť všetky</a>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>

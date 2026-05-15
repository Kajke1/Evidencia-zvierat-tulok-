<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = $animal['name'];
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>

<section class="section-sm">
  <div class="container">
    <a href="<?= $base ?>/zvierata" style="color:var(--amber);font-weight:600;font-size:.9rem">← Späť na zoznam</a>
  </div>
</section>

<section style="padding-bottom:5rem">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:start">

      <div>
        <div class="animal-detail-img">
          <?php $img = $animal['photo'] ?: 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=800'; ?>
          <img src="<?= Helper::e($img) ?>" alt="<?= Helper::e($animal['name']) ?>"
               data-fallback="https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=800">
          <div class="status-badge" style="position:absolute;top:1rem;left:1rem">
            <span class="badge badge-<?= Helper::e($animal['status']) ?>" style="font-size:.9rem;padding:.35rem .9rem"><?= Helper::statusLabel($animal['status']) ?></span>
          </div>
        </div>
      </div>

      <div>
        <div class="text-sm" style="margin-bottom:.4rem">
          <?= Helper::e($animal['species_icon']) ?> <?= Helper::e($animal['species_name']) ?>
        </div>
        <h1 style="color:var(--brown);margin-bottom:.5rem"><?= Helper::e($animal['name']) ?></h1>
        <?php if ($animal['breed']): ?>
        <p style="color:var(--text-md);margin-bottom:1.5rem"><?= Helper::e($animal['breed']) ?></p>
        <?php endif; ?>

        <div class="animal-info-grid mb-3">
          <div class="info-item">
            <div class="label">Pohlavie</div>
            <div class="value"><?= Helper::genderLabel($animal['gender']) ?></div>
          </div>
          <div class="info-item">
            <div class="label">Vek</div>
            <div class="value"><?= Helper::formatAge((int)$animal['age_years'], (int)$animal['age_months']) ?></div>
          </div>
          <div class="info-item">
            <div class="label">Veľkosť</div>
            <div class="value"><?= Helper::sizeLabel($animal['size']) ?></div>
          </div>
          <div class="info-item">
            <div class="label">Farba</div>
            <div class="value"><?= $animal['color'] ? Helper::e($animal['color']) : '–' ?></div>
          </div>
          <div class="info-item">
            <div class="label">Zdravotný stav</div>
            <div class="value"><?= Helper::healthLabel($animal['health_status']) ?></div>
          </div>
          <div class="info-item">
            <div class="label">V útulku od</div>
            <div class="value"><?= Helper::formatDate($animal['intake_date']) ?></div>
          </div>
        </div>

        <div class="health-checks mb-3">
          <div class="health-check" style="color:<?= $animal['vaccinated'] ? 'var(--forest)' : 'var(--text-sm)' ?>">
            <span class="icon"><?= $animal['vaccinated'] ? '✅' : '⬜' ?></span>
            Očkovaný
          </div>
          <div class="health-check" style="color:<?= $animal['neutered'] ? 'var(--forest)' : 'var(--text-sm)' ?>">
            <span class="icon"><?= $animal['neutered'] ? '✅' : '⬜' ?></span>
            Kastrovaný
          </div>
          <div class="health-check" style="color:<?= $animal['microchipped'] ? 'var(--forest)' : 'var(--text-sm)' ?>">
            <span class="icon"><?= $animal['microchipped'] ? '✅' : '⬜' ?></span>
            Čipovaný
          </div>
        </div>

        <?php if ($animal['description']): ?>
        <div style="background:var(--warm-50);border-radius:var(--radius);padding:1.25rem;margin-bottom:1.5rem;line-height:1.75">
          <?= nl2br(Helper::e($animal['description'])) ?>
        </div>
        <?php endif; ?>

        <?php if ($animal['status'] === 'available'): ?>
        <a href="<?= $base ?>/zviera/<?= (int)$animal['id'] ?>/adopcia" class="btn btn-primary w-full" style="justify-content:center">
          🐾 Chcem adoptovať <?= Helper::e($animal['name']) ?>
        </a>
        <?php elseif ($animal['status'] === 'reserved'): ?>
        <div class="alert alert-warning">Toto zviera je momentálne rezervované pre iného záujemcu.</div>
        <?php elseif ($animal['status'] === 'adopted'): ?>
        <div class="alert alert-info">🎉 Toto zviera už má nový domov. Pozrite si ďalšie!</div>
        <a href="<?= $base ?>/zvierata" class="btn btn-outline">← Iné zvieratá</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>

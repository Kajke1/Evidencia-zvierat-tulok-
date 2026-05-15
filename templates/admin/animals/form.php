<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = $animal ? 'Upraviť zviera' : 'Pridať zviera';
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
      <h1><?= $animal ? 'Upraviť zviera' : 'Pridať zviera' ?></h1>
      <a href="<?= $base ?>/admin/zvierata" class="btn btn-outline btn-sm">← Späť</a>
    </div>
    <div class="admin-content">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <ul><?php foreach ($errors as $e): ?><li><?= Helper::e($e) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <div class="form-card">
        <form method="POST" action="<?= $base ?>/admin/zvierata/<?= $animal ? $animal['id'] . '/edit' : 'pridat' ?>">
          <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">

          <div class="form-grid-2">
            <div class="form-group">
              <label>Meno *</label>
              <input type="text" name="name" class="form-control" required value="<?= Helper::e($animal['name'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label>Druh *</label>
              <select name="species_id" class="form-control" required>
                <option value="">-- Vybrať --</option>
                <?php foreach ($species as $s): ?>
                <option value="<?= $s['id'] ?>" <?= ($animal['species_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= Helper::e($s['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label>Plemeno</label>
              <input type="text" name="breed" class="form-control" value="<?= Helper::e($animal['breed'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label>Pohlavie</label>
              <select name="gender" class="form-control">
                <option value="male" <?= ($animal['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Samec</option>
                <option value="female" <?= ($animal['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Samica</option>
                <option value="unknown" <?= ($animal['gender'] ?? '') === 'unknown' ? 'selected' : '' ?>>Neznáme</option>
              </select>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label>Vek (roky)</label>
              <input type="number" name="age_years" class="form-control" min="0" value="<?= (int)($animal['age_years'] ?? 0) ?>">
            </div>
            <div class="form-group">
              <label>Vek (mesiace)</label>
              <input type="number" name="age_months" class="form-control" min="0" max="11" value="<?= (int)($animal['age_months'] ?? 0) ?>">
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label>Veľkosť</label>
              <select name="size" class="form-control">
                <option value="small" <?= ($animal['size'] ?? '') === 'small' ? 'selected' : '' ?>>Malý</option>
                <option value="medium" <?= ($animal['size'] ?? '') === 'medium' ? 'selected' : '' ?>>Stredný</option>
                <option value="large" <?= ($animal['size'] ?? '') === 'large' ? 'selected' : '' ?>>Veľký</option>
              </select>
            </div>
            <div class="form-group">
              <label>Farba</label>
              <input type="text" name="color" class="form-control" value="<?= Helper::e($animal['color'] ?? '') ?>">
            </div>
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
              <option value="available" <?= ($animal['status'] ?? '') === 'available' ? 'selected' : '' ?>>Dostupný</option>
              <option value="reserved" <?= ($animal['status'] ?? '') === 'reserved' ? 'selected' : '' ?>>Rezervovaný</option>
              <option value="adopted" <?= ($animal['status'] ?? '') === 'adopted' ? 'selected' : '' ?>>Adoptovaný</option>
              <option value="quarantine" <?= ($animal['status'] ?? '') === 'quarantine' ? 'selected' : '' ?>>Karanténa</option>
            </select>
          </div>

          <div class="form-group">
            <label>Dátum príjmu *</label>
            <input type="date" name="intake_date" class="form-control" required value="<?= Helper::e($animal['intake_date'] ?? date('Y-m-d')) ?>">
          </div>

          <div class="form-group">
            <label>URL fotky</label>
            <input type="text" name="photo" class="form-control" value="<?= Helper::e($animal['photo'] ?? '') ?>" placeholder="https://...">
          </div>

          <div class="form-group">
            <label>Popis</label>
            <textarea name="description" class="form-control" rows="5"><?= Helper::e($animal['description'] ?? '') ?></textarea>
          </div>

          <div class="check-group" style="margin-bottom:1.5rem">
            <label class="check-item">
              <input type="checkbox" name="vaccinated" value="1" <?= !empty($animal['vaccinated']) ? 'checked' : '' ?>>
              Očkovaný
            </label>
            <label class="check-item">
              <input type="checkbox" name="neutered" value="1" <?= !empty($animal['neutered']) ? 'checked' : '' ?>>
              Kastrovaný
            </label>
            <label class="check-item">
              <input type="checkbox" name="microchipped" value="1" <?= !empty($animal['microchipped']) ? 'checked' : '' ?>>
              Čipovaný
            </label>
          </div>

          <button type="submit" class="btn btn-primary"><?= $animal ? '💾 Uložiť zmeny' : '➕ Pridať zviera' ?></button>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
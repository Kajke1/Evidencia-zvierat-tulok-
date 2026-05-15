<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Dashboard';
$base = '/PROJEKT_PHP';
$user = \App\Core\Session::currentUser();
require __DIR__ . '/../partials/header.php';
?>

<div class="admin-wrap">

  <aside class="admin-sidebar">
    <div class="sidebar-brand">🐾 Útulok Labky</div>
    <nav class="sidebar-nav">
      <a href="<?= $base ?>/admin" class="active"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="<?= $base ?>/admin/zvierata"><span class="nav-icon">🐾</span> Zvieratá</a>
      <a href="<?= $base ?>/admin/adopcie"><span class="nav-icon">🤝</span> Adopcie</a>
      <a href="<?= $base ?>/admin/novinky"><span class="nav-icon">📰</span> Novinky</a>
      <hr class="sidebar-divider">
      <a href="<?= $base ?>/admin/logout"><span class="nav-icon">🚪</span> Odhlásiť sa</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <h1>Dashboard</h1>
      <span style="color:var(--text-sm);font-size:.9rem">👤 <?= Helper::e($user['username']) ?></span>
    </div>

    <div class="admin-content">

      <div class="dash-cards">
        <div class="dash-card amber">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
              <div class="dc-num"><?= (int)($stats['total'] ?? 0) ?></div>
              <div class="dc-label">Zvierat celkom</div>
            </div>
            <div class="dc-icon">🐾</div>
          </div>
        </div>
        <div class="dash-card green">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
              <div class="dc-num"><?= (int)($stats['available'] ?? 0) ?></div>
              <div class="dc-label">Čaká na adopciu</div>
            </div>
            <div class="dc-icon">✅</div>
          </div>
        </div>
        <div class="dash-card blue">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
              <div class="dc-num"><?= (int)($stats['adopted'] ?? 0) ?></div>
              <div class="dc-label">Adoptovaných</div>
            </div>
            <div class="dc-icon">🏠</div>
          </div>
        </div>
        <div class="dash-card purple">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
              <div class="dc-num"><?= (int)($adoptionStats['pending'] ?? 0) ?></div>
              <div class="dc-label">Čakajúce žiadosti</div>
            </div>
            <div class="dc-icon">📋</div>
          </div>
        </div>
      </div>

      <div style="background:#fff;border-radius:var(--radius-lg);box-shadow:var(--shadow);margin-bottom:2rem">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
          <h3 style="font-size:1rem;color:var(--brown)">Posledné zvieratá</h3>
          <a href="<?= $base ?>/admin/zvierata/pridat" class="btn btn-primary btn-sm">+ Pridať zviera</a>
        </div>
        <table class="data-table">
          <thead>
            <tr>
              <th>Meno</th>
              <th>Druh</th>
              <th>Status</th>
              <th>Akcie</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentAnimals as $animal): ?>
            <tr>
              <td><?= Helper::e($animal['name']) ?></td>
              <td><?= Helper::e($animal['species_name'] ?? '') ?></td>
              <td><span class="badge badge-<?= $animal['status'] ?>"><?= Helper::statusLabel($animal['status']) ?></span></td>
              <td class="actions-cell">
                <a href="<?= $base ?>/admin/zvierata/<?= $animal['id'] ?>/edit" class="btn btn-sm btn-outline">✏️ Edit</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if (!empty($pendingAdoptions)): ?>
      <div style="background:#fff;border-radius:var(--radius-lg);box-shadow:var(--shadow)">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border)">
          <h3 style="font-size:1rem;color:var(--brown)">Čakajúce žiadosti o adopciu</h3>
        </div>
        <table class="data-table">
          <thead>
            <tr>
              <th>Meno</th>
              <th>Zviera</th>
              <th>Email</th>
              <th>Akcie</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pendingAdoptions as $adoption): ?>
            <tr>
              <td><?= Helper::e($adoption['first_name'] . ' ' . $adoption['last_name']) ?></td>
              <td><?= Helper::e($adoption['animal_name'] ?? '') ?></td>
              <td><?= Helper::e($adoption['email']) ?></td>
              <td class="actions-cell">
                <a href="<?= $base ?>/admin/adopcie/<?= $adoption['id'] ?>" class="btn btn-sm btn-outline">👁️ Detail</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>

    </div>
  </main>

</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
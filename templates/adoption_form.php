<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Žiadosť o adopciu – ' . $animal['name'];
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>

<section style="padding:4rem 0">
  <div class="container" style="max-width:680px">
    <a href="<?= $base ?>/zviera/<?= (int)$animal['id'] ?>" style="color:var(--amber);font-weight:600;font-size:.9rem">← Späť na profil</a>

    <div style="margin:2rem 0 1.5rem;display:flex;align-items:center;gap:1.25rem">
      <?php $img = $animal['photo'] ?: 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=200'; ?>
      <img src="<?= Helper::e($img) ?>" alt="<?= Helper::e($animal['name']) ?>"
           style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--amber)">
      <div>
        <h1 style="font-size:1.75rem;color:var(--brown)">Žiadosť o adopciu</h1>
        <p style="color:var(--text-md)">Zviera: <strong><?= Helper::e($animal['name']) ?></strong> (<?= Helper::e($animal['species_name']) ?>)</p>
      </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <strong>Prosím opravte nasledovné chyby:</strong>
      <ul><?php foreach ($errors as $e): ?><li><?= Helper::e($e) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <div class="form-card">
      <form method="POST" action="<?= $base ?>/zviera/<?= (int)$animal['id'] ?>/adopcia">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">

        <p class="mb-3" style="color:var(--text-md)">Vyplňte kontaktné údaje a my sa vám ozveme do 48 hodín.</p>

        <div class="form-grid-2">
          <div class="form-group">
            <label>Meno *</label>
            <input type="text" name="first_name" class="form-control" required
                   value="<?= Helper::e($_POST['first_name'] ?? '') ?>" placeholder="Ján">
          </div>
          <div class="form-group">
            <label>Priezvisko *</label>
            <input type="text" name="last_name" class="form-control" required
                   value="<?= Helper::e($_POST['last_name'] ?? '') ?>" placeholder="Novák">
          </div>
        </div>

        <div class="form-group">
          <label>E-mailová adresa *</label>
          <input type="email" name="email" class="form-control" required
                 value="<?= Helper::e($_POST['email'] ?? '') ?>" placeholder="jan.novak@email.sk">
        </div>

        <div class="form-group">
          <label>Telefónne číslo</label>
          <input type="tel" name="phone" class="form-control"
                 value="<?= Helper::e($_POST['phone'] ?? '') ?>" placeholder="+421 900 123 456">
        </div>

        <div class="form-group">
          <label>Adresa bydliska</label>
          <input type="text" name="address" class="form-control"
                 value="<?= Helper::e($_POST['address'] ?? '') ?>" placeholder="Hlavná 1, Bratislava">
        </div>

        <div class="form-group">
          <label>Prečo chcete adoptovať <?= Helper::e($animal['name']) ?>?</label>
          <textarea name="message" class="form-control" rows="5" placeholder="Povedzte nám niečo o sebe…"><?= Helper::e($_POST['message'] ?? '') ?></textarea>
        </div>

        <div style="background:var(--warm-50);border-radius:var(--radius);padding:1rem;margin-bottom:1.5rem;font-size:.88rem;color:var(--text-md)">
          ℹ️ Podaním žiadosti súhlasíte s tým, že vás náš tím môže kontaktovať za účelom overenia podmienok adopcie. Adopcia nie je automaticky garantovaná.
        </div>

        <button type="submit" class="btn btn-primary w-full" style="justify-content:center;font-size:1rem">
          🐾 Odoslať žiadosť o adopciu
        </button>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Kontakt';
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="container" style="max-width:700px">
    <h1 style="color:var(--brown);margin-bottom:.5rem">Kontaktujte nás</h1>
    <p style="color:var(--text-md);margin-bottom:3rem">Máte otázky? Radi vám pomôžeme.</p>
    <div class="grid-2" style="margin-bottom:3rem">
      <?php
      $contacts = [
        ['📍','Adresa','Hlavná 1, 811 01 Bratislava'],
        ['📞','Telefón','+421 900 123 456'],
        ['✉️','E-mail','info@utulok.sk'],
        ['🕐','Otváracie hodiny','Po–Pi: 9:00–17:00 | So: 10:00–14:00'],
      ];
      foreach ($contacts as $c): ?>
      <div style="background:#fff;border-radius:var(--radius-lg);padding:1.5rem;box-shadow:var(--shadow)">
        <div style="font-size:2rem;margin-bottom:.5rem"><?= $c[0] ?></div>
        <div style="font-weight:700;color:var(--brown)"><?= $c[1] ?></div>
        <div style="color:var(--text-md);margin-top:.25rem;font-size:.9rem"><?= $c[2] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="background:#fff;border-radius:var(--radius-lg);padding:2rem;box-shadow:var(--shadow)">
      <h2 style="font-size:1.25rem;margin-bottom:1.5rem;color:var(--brown)">Napíšte nám</h2>
      <div class="alert alert-info">Pre adopciu zvieraťa použite prosím <a href="<?= $base ?>/zvierata" style="font-weight:700">adopčný formulár</a>.</div>

      <?php if (!empty($success)): ?>
      <div class="alert alert-success">Ďakujeme za kontakt! Vaša správa bola odoslaná.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
      <div class="alert alert-info">
        <ul style="margin:0;padding-left:1.2rem">
          <?php foreach ($errors as $error): ?>
          <li><?= Helper::e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <form method="POST" action="<?= $base ?>/kontakt">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken() ?>">
        <div class="form-group">
          <label>Meno</label>
          <input type="text" name="name" class="form-control" placeholder="Vaše meno" value="<?= Helper::e($old['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>E-mail</label>
          <input type="email" name="email" class="form-control" placeholder="vas@email.sk" value="<?= Helper::e($old['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Správa</label>
          <textarea name="message" class="form-control" rows="5" placeholder="Vaša správa…"><?= Helper::e($old['message'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Odoslať správu</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
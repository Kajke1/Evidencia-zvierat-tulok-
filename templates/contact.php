<?php
declare(strict_types=1);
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
      <div class="form-group">
        <label>Meno</label><input type="text" class="form-control" placeholder="Vaše meno">
      </div>
      <div class="form-group">
        <label>E-mail</label><input type="email" class="form-control" placeholder="vas@email.sk">
      </div>
      <div class="form-group">
        <label>Správa</label><textarea class="form-control" rows="5" placeholder="Vaša správa…"></textarea>
      </div>
      <button class="btn btn-primary">Odoslať správu</button>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
